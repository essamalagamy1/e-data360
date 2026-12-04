<?php

namespace App\Support;

use App\Models\Testimonial;
use Illuminate\Support\Collection;

/**
 * Groups published testimonials into the sectors shown as bubbles on the home page.
 * A testimonial's sector is guessed from its company and position text; the guess only
 * decides which bubble shows the quote, nothing is stored.
 */
class ClientSectors
{
    /** sector key => words that point to it (checked against company + position, lower-cased) */
    private const RULES = [
        'edu' => ['تعليم', 'مدرس', 'مدرسة', 'school', 'رياض اطفال', 'معلم', 'طالب', 'edu', 'headmaster', 'توجيه'],
        'health' => ['صحة', 'مستشف', 'hospital', 'طبي', 'مختبر', 'صيدل', 'health'],
        'energy' => ['طاقة', 'مياه', 'مياة', 'تحلي', 'energy', 'water', 'fire'],
        'realestate' => ['عقار', 'مقاول', 'تطوير', 'real estate'],
        'retail' => ['مبيعات', 'متجر', 'مطعم', 'صالون', 'تجار', 'retail'],
        'industry' => ['دواجن', 'شافولا', 'سافولا', 'مصنع', 'صناع', 'نقل', 'عمليات', 'operations'],
        'gov' => ['وزار', 'حكوم', 'أمانة', 'امانة', 'بلدي', 'هيئة', 'moh'],
        'hr' => ['موارد بشري', 'موادر بشرية', 'توظيف', 'hr'],
        'business' => ['رجل اعمال', 'صاحب', 'مالي', 'خزينة', 'investment', 'استثمار'],
    ];

    /** Job titles typed carelessly in the review form; '' hides them. */
    private const ROLE_FIX = ['Manger' => 'Manager', 'Dc' => '', '..' => '', 'موادر بشرية' => 'موارد بشرية'];

    /** Companies worth naming inside a bubble: already public in the reviews on the live site. */
    private const NAMED = [
        'وزارة التعليم', 'وزارة الصحة', 'السعودية للطاقة', 'شركة سطار الوطنية', 'مستشفي الدرعية',
        'شركة دواجن الدوحة', 'شركة امانة السعودية', 'صالون سمت', 'شافولا (dso)', 'شركة تطوير عقاري', 'التحليه',
    ];

    public static function build(Collection $testimonials): array
    {
        $sectors = [];
        foreach (array_keys(self::RULES) as $key) {
            $sectors[$key] = ['key' => $key, 'count' => 0, 'names' => [], 'quotes' => []];
        }

        foreach ($testimonials as $t) {
            $hay = mb_strtolower(trim(($t->client_company ?? '').' '.($t->client_position ?? '')));
            $key = self::guess($hay) ?? 'business';
            $sectors[$key]['count']++;

            $company = trim((string) $t->client_company);
            if ($company !== '' && in_array($company, self::NAMED, true)) {
                $sectors[$key]['names'][] = self::pretty($company);
            }

            if (count($sectors[$key]['quotes']) < 4 && mb_strlen((string) $t->testimonial) > 25) {
                $sectors[$key]['quotes'][] = [
                    'text' => self::trimText($t->testimonial, 190),
                    'who' => self::cleanName($t->client_name),
                    'role' => trim(($t->client_position ?? '').($company !== '' && $company !== '…' ? ' · '.$company : ''), ' ·'),
                ];
            }
        }

        // every organisation we worked for counts in its sector, reviewed or not
        foreach (ClientList::all() as $c) {
            if (isset($sectors[$c['sector']])) {
                $sectors[$c['sector']]['clients'] = ($sectors[$c['sector']]['clients'] ?? 0) + 1;
            }
        }

        foreach ($sectors as &$s) {
            $s['names'] = array_values(array_unique($s['names']));
            $s['clients'] ??= 0;
        }

        return array_values(array_filter($sectors, fn ($s) => $s['count'] > 0 || $s['clients'] > 0));
    }

    /**
     * Every published review as a flat list for the home page's sector band and review card.
     * Each one carries its sector and a short label for its ball (the company when it is public, else the role).
     */
    public static function reviews(Collection $testimonials): array
    {
        $out = [];
        foreach ($testimonials as $t) {
            $text = trim((string) $t->testimonial);
            if (mb_strlen($text) < 12) {
                continue;
            }
            $hay = mb_strtolower(trim(($t->client_company ?? '').' '.($t->client_position ?? '')));
            $company = trim((string) $t->client_company);
            $named = $company !== '' && in_array($company, self::NAMED, true) ? self::pretty($company) : '';
            $role = self::ROLE_FIX[trim((string) $t->client_position)] ?? trim((string) $t->client_position);
            $org = preg_match('/\p{L}/u', $company) ? $company : '';
            $out[] = [
                'id' => $t->id,
                'sector' => self::guess($hay) ?? 'business',
                'text' => self::trimText($text, 280),
                'who' => self::cleanName($t->client_name),
                'role' => trim($role.($org !== '' ? ' · '.$org : ''), ' ·'),
                // the ball's label: the company when it is public, else a real job title (no initials or dots)
                'tag' => $named !== '' ? $named : (preg_match_all('/\p{L}/u', $role) >= 4 && mb_strlen($role) <= 22 ? $role : ''),
                'rating' => (int) ($t->rating ?: 5),
            ];
        }

        return $out;
    }

    private static function guess(string $hay): ?string
    {
        foreach (self::RULES as $key => $words) {
            foreach ($words as $w) {
                if ($w !== '' && str_contains($hay, mb_strtolower($w))) {
                    return $key;
                }
            }
        }

        return null;
    }

    private static function pretty(string $company): string
    {
        return match ($company) {
            'مستشفي الدرعية' => 'مستشفى الدرعية',
            'شافولا (dso)' => 'سافولا',
            'التحليه' => 'التحلية',
            'شركة امانة السعودية' => 'أمانة السعودية',
            default => $company,
        };
    }

    public static function cleanName(?string $name): string
    {
        $name = trim((string) $name);
        // Some reviewers left only dots or commas as their name
        return preg_match('/\p{L}/u', $name) && ! in_array($name, ['وهمي', 'test', 'Test'], true) ? $name : '';
    }

    public static function trimText(?string $text, int $max): string
    {
        $text = trim(preg_replace('/\s+/u', ' ', (string) $text));
        return mb_strlen($text) > $max ? rtrim(mb_substr($text, 0, $max - 1)).'…' : $text;
    }
}
