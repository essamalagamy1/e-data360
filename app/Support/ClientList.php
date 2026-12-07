<?php

namespace App\Support;

/**
 * Organisations we have delivered work for (from the projects log), with a short name for their ball
 * on the home page and the sector it belongs to. Individuals and internal labels are left out.
 * To hide an organisation, delete its line.
 */
class ClientList
{
    public const ALL = [
        ['وزارة التعليم', 'edu'], ['وزارة الصحة', 'health'], ['وزارة الدفاع', 'gov'], ['وزارة الحج والعمرة', 'gov'],
        ['المياه الوطنية', 'energy'], ['الهلال الأحمر', 'health'], ['إدارة النفايات', 'energy'], ['وزارة الموارد البشرية', 'hr'],
        ['السعودية للطاقة', 'energy'], ['أرامكو السعودية', 'energy'], ['وزارة البيئة والمياه', 'energy'], ['بلدية العين', 'gov'],
        ['سلامة للتأمين', 'business'], ['أمانة الرياض', 'gov'], ['مدينة الملك سعود الطبية', 'health'], ['الغانم للمقاولات', 'realestate'],
        ['الهيئة الملكية للجبيل وينبع', 'gov'], ['جامعة الملك سعود', 'edu'], ['الهيئة العامة للإحصاء', 'gov'], ['وزارة الصناعة', 'industry'],
        ['تجمع تبوك الصحي', 'health'], ['جامعة المجمعة', 'edu'], ['نجوم العاصمة', 'retail'], ['السودة للتطوير', 'realestate'],
        ['المدن الصحية بعسير', 'health'], ['سابك', 'industry'], ['منشآت', 'gov'], ['وزارة الداخلية', 'gov'],
        ['مستشفى حريملاء', 'health'], ['معهد التنمية', 'edu'], ['جامعة الملك عبدالعزيز', 'edu'], ['المسجد الحرام', 'gov'],
        ['خزائن الدار', 'retail'], ['كلية الدراسات التطبيقية', 'edu'], ['تجمع جدة الصحي', 'health'], ['اسمنت ينبع', 'industry'],
        ['مركز وقاء', 'gov'], ['الشركة السعودية للكهرباء', 'energy'], ['تجمع الرياض الصحي', 'health'], ['ركان للتطوير', 'realestate'],
        ['مستشفى الملك عبدالعزيز', 'health'], ['التقويم والتميز المدرسي', 'edu'], ['وزارة المالية', 'gov'], ['الهيئة الملكية للعلا', 'gov'],
        ['هيئة الإذاعة والتلفزيون', 'gov'], ['مستشفى الثغر', 'health'], ['سافولا', 'industry'], ['وزارة النقل', 'gov'],
        ['عبداللطيف جميل', 'business'], ['تكافل الراجحي', 'business'], ['إيجارة للتمويل', 'business'], ['كفاءة الطاقة', 'energy'],
        ['نجيب القابضة', 'business'], ['صندوق النفقة', 'gov'], ['هيئة الموانئ', 'gov'], ['النقل الدولي المشترك', 'industry'],
        ['شركة أمانة', 'business'], ['مدرسة الأندلس', 'edu'], ['متوسطة الجيل الأهلية', 'edu'], ['مطعم اسطار', 'retail'],
    ];

    /**
     * Official logos for the home page strip (public/brand/clients/{key}.webp, 112px tall, trimmed).
     * key => [Arabic name, English name, file width]. Two rows run opposite ways; delete a line to hide a logo.
     */
    public const LOGOS = [
        [
            'aramco' => ['أرامكو السعودية', 'Saudi Aramco', 388], 'moe' => ['وزارة التعليم', 'Ministry of Education', 147],
            'sabic' => ['سابك', 'SABIC', 212], 'moh' => ['وزارة الصحة', 'Ministry of Health', 418],
            'sec' => ['الشركة السعودية للكهرباء', 'Saudi Electricity Company', 360], 'hrsd' => ['وزارة الموارد البشرية', 'Ministry of Human Resources', 365],
            'nwc' => ['المياه الوطنية', 'National Water Company', 153], 'kau' => ['جامعة الملك عبدالعزيز', 'King Abdulaziz University', 475],
            'mewa' => ['وزارة البيئة والمياه والزراعة', 'Ministry of Environment, Water and Agriculture', 457], 'rajhi' => ['تكافل الراجحي', 'Al Rajhi Takaful', 448],
            'riyadh' => ['أمانة منطقة الرياض', 'Riyadh Region Municipality', 405], 'gastat' => ['الهيئة العامة للإحصاء', 'General Authority for Statistics', 332],
            'savola' => ['سافولا', 'Savola', 260],
        ],
        [
            'moi' => ['وزارة الداخلية', 'Ministry of Interior', 82], 'mof' => ['وزارة المالية', 'Ministry of Finance', 331],
            'ksu' => ['جامعة الملك سعود', 'King Saud University', 305], 'mot' => ['وزارة النقل والخدمات اللوجستية', 'Ministry of Transport and Logistic Services', 493],
            'salama' => ['سلامة للتأمين', 'Salama Insurance', 433], 'hgm' => ['الهيئة العامة للعناية بشؤون المسجد الحرام والمسجد النبوي', 'Authority for the Grand Mosque and the Prophet\'s Mosque', 210],
            'monshaat' => ['منشآت', 'Monsha\'at', 160], 'rcu' => ['الهيئة الملكية لمحافظة العلا', 'Royal Commission for AlUla', 538],
            'srca' => ['هيئة الهلال الأحمر السعودي', 'Saudi Red Crescent Authority', 112], 'alj' => ['عبداللطيف جميل', 'Abdul Latif Jameel', 586],
            'mawani' => ['الهيئة العامة للموانئ', 'Mawani', 72], 'sba' => ['هيئة الإذاعة والتلفزيون', 'Saudi Broadcasting Authority', 134],
            'yc' => ['أسمنت ينبع', 'Yanbu Cement', 439],
        ],
    ];

    /**
     * The logo rows, each logo sized by its shape so a square seal and a long wordmark look equally heavy.
     *
     * @return array<int, array<int, array{src: string, name: string, w: int, h: int}>>
     */
    public static function logoRows(string $locale): array
    {
        return array_map(fn ($row) => array_map(function ($key) use ($row, $locale) {
            [$ar, $en, $fileW] = $row[$key];
            $aspect = $fileW / 112;
            $h = (int) round(min(68, 72 * $aspect ** -0.3));
            $w = (int) round(min(230, $h * $aspect));
            $h = (int) round($w / $aspect);

            return ['src' => '/brand/clients/'.$key.'.webp', 'name' => $locale === 'ar' ? $ar : $en, 'w' => $w, 'h' => $h];
        }, array_keys($row)), self::LOGOS);
    }

    /** @return array<int, array{name: string, sector: string}> */
    public static function all(): array
    {
        return array_map(fn ($c) => ['name' => $c[0], 'sector' => $c[1]], self::ALL);
    }
}
