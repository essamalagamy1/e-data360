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
     * The home page strip: every organisation in the projects log (individuals and loose labels left out).
     * [Arabic name, English name, logo key or null, logo file width]. A logo lives in
     * public/brand/clients/{key}.webp (112px tall, trimmed); without one the name is set on the tile.
     * Delete a line to hide an organisation.
     */
    public const STRIP = [
        ['أرامكو السعودية', 'Saudi Aramco', 'aramco', 388], ['وزارة التعليم', 'Ministry of Education', 'moe', 147],
        ['سابك', 'SABIC', 'sabic', 212], ['وزارة الصحة', 'Ministry of Health', 'moh', 418],
        ['الشركة السعودية للكهرباء', 'Saudi Electricity Company', 'sec', 360], ['وزارة الموارد البشرية والتنمية الاجتماعية', 'Ministry of Human Resources', 'hrsd', 365],
        ['شركة المياه الوطنية', 'National Water Company', 'nwc', 153], ['جامعة الملك عبدالعزيز', 'King Abdulaziz University', 'kau', 475],
        ['وزارة البيئة والمياه والزراعة', 'Ministry of Environment, Water and Agriculture', 'mewa', 457], ['تكافل الراجحي', 'Al Rajhi Takaful', 'rajhi', 448],
        ['أمانة منطقة الرياض', 'Riyadh Region Municipality', 'riyadh', 405], ['الهيئة العامة للإحصاء', 'General Authority for Statistics', 'gastat', 332],
        ['سافولا', 'Savola', 'savola', 260], ['وزارة الداخلية', 'Ministry of Interior', 'moi', 82],
        ['وزارة المالية', 'Ministry of Finance', 'mof', 331], ['جامعة الملك سعود', 'King Saud University', 'ksu', 305],
        ['وزارة النقل والخدمات اللوجستية', 'Ministry of Transport and Logistic Services', 'mot', 493], ['سلامة للتأمين', 'Salama Insurance', 'salama', 433],
        ['الهيئة العامة للعناية بشؤون المسجد الحرام والمسجد النبوي', 'Authority for the Grand Mosque and the Prophet\'s Mosque', 'hgm', 210], ['منشآت', 'Monsha\'at', 'monshaat', 160],
        ['الهيئة الملكية لمحافظة العلا', 'Royal Commission for AlUla', 'rcu', 538], ['هيئة الهلال الأحمر السعودي', 'Saudi Red Crescent Authority', 'srca', 112],
        ['عبداللطيف جميل', 'Abdul Latif Jameel', 'alj', 586], ['الهيئة العامة للموانئ', 'Mawani', 'mawani', 72],
        ['هيئة الإذاعة والتلفزيون', 'Saudi Broadcasting Authority', 'sba', 134], ['أسمنت ينبع', 'Yanbu Cement', 'yc', 439],
        ['وزارة البلديات والإسكان', 'Ministry of Municipalities and Housing', 'momah', 413], ['نسك', 'Nusuk', 'nusuk', 266],
        ['هيئة الزكاة والضريبة والجمارك', 'Zakat, Tax and Customs Authority', 'zatca', 497], ['دورش القابضة', 'Dorsch Holding', 'dorsch', 563],

        ['وزارة الدفاع', 'Ministry of Defense', 'mod', 108], ['وزارة الحج والعمرة', 'Ministry of Hajj and Umrah', 'haj', 364],
        ['وزارة الصناعة والثروة المعدنية', 'Ministry of Industry and Mineral Resources', 'mim', 302], ['وزارة الحرس الوطني', 'Ministry of National Guard', 'mng', 112],
        ['المديرية العامة للدفاع المدني', 'General Directorate of Civil Defense', 'cd', 126], ['وزارة الداخلية الإماراتية', 'UAE Ministry of Interior', 'uaemoi', 135],
        ['الهيئة الملكية للجبيل وينبع', 'Royal Commission for Jubail and Yanbu', 'rcjy', 395], ['المركز الوطني لإدارة النفايات', 'National Center for Waste Management', 'mwan', 378],
        ['المركز السعودي لكفاءة الطاقة', 'Saudi Energy Efficiency Center', 'seec', 250], ['مركز وقاء', 'Weqaa Center', 'weqaa', 240],
        ['المركز الوطني للتقويم والتميز المدرسي', 'National Center for School Evaluation and Excellence', 'tqeem', 147], ['صندوق النفقة', 'Alimony Fund', 'nafaqa', 271],
        ['برنامج المدن الصحية بعسير', 'Healthy Cities Program, Asir', 'hcasir', 119], ['المكتب الاستراتيجي لتطوير منطقة جازان', 'Jazan Strategic Development Office', 'jazan', 238],
        ['أمانة منطقة حائل', 'Hail Region Municipality', 'hail', 478], ['أمانة منطقة عسير', 'Asir Region Municipality', 'asir', 210],
        ['بلدية الجبيل', 'Jubail Municipality', null, 0], ['بلدية مدينة العين', 'Al Ain City Municipality', 'alain', 311],
        ['مدينة الملك سعود الطبية', 'King Saud Medical City', 'ksmc', 164], ['تجمع الرياض الصحي الأول', 'Riyadh First Health Cluster', 'rc1', 225],
        ['تجمع الرياض الصحي الثاني', 'Riyadh Second Health Cluster', 'rc2', 439], ['تجمع الرياض الصحي الثالث', 'Riyadh Third Health Cluster', 'rc3', 210],
        ['تجمع جدة الصحي الأول', 'Jeddah First Health Cluster', 'jc1', 372], ['تجمع الطائف الصحي', 'Taif Health Cluster', 'taif', 159],
        ['تجمع تبوك الصحي', 'Tabuk Health Cluster', 'tabuk', 125], ['مستشفى حريملاء العام', 'Huraymila General Hospital', 'huraymila', 133],
        ['مستشفى الثغر العام', 'Al Thagher General Hospital', null, 0], ['مستشفى الملك عبدالعزيز التخصصي بالطائف', 'King Abdulaziz Specialist Hospital, Taif', null, 0],
        ['مستشفى عسير المركزي', 'Asir Central Hospital', 'asirhosp', 117], ['مستشفى الدوادمي العام', 'Dawadmi General Hospital', 'dawadmi', 125],
        ['جامعة المجمعة', 'Majmaah University', 'mu', 174], ['كلية الدراسات التطبيقية', 'College of Applied Studies', null, 0],
        ['تعليم المنطقة الشرقية', 'Eastern Province Education', 'sharqia', 195], ['معهد التنمية والخدمات الاستشارية', 'Institute of Development and Consulting Services', 'idcs', 141],
        ['مدرسة الأندلس', 'Al Andalus School', null, 0], ['متوسطة الجيل الأهلية', 'Al Jeel Private Intermediate School', null, 0],
        ['الثانوية السادسة عشرة بمكة', '16th Secondary School, Makkah', null, 0], ['السعودية للطاقة', 'Saudi Energy', 'saudienergy', 135],
        ['شركة أمانة', 'Amana Company', null, 0], ['الغانم إنترناشيونال للمقاولات', 'Alghanim International Contracting', null, 0],
        ['نجوم العاصمة للتجارة', 'Nujoom Al Asimah Trading', null, 0], ['السودة للتطوير', 'Soudah Development', 'soudah', 158],
        ['ركان للتطوير العقاري', 'Rakan Real Estate Development', 'rakan', 121], ['إيجارة للتمويل', 'Ijara Finance', 'ijara', 168],
        ['نجيب القابضة', 'Najeeb Holding', null, 0], ['النقل الدولي المشترك', 'Joint International Transport', null, 0],
        ['كروت للمقاولات', 'Kroot Contracting', null, 0], ['شركة الألماس', 'Al Almas Company', null, 0],
        ['خير الله للتجارة', 'Khairallah Trading', null, 0], ['سنيف', 'Sneef', null, 0],
        ['أكواع', 'Akwaa', null, 0], ['متيكو', 'Metico', null, 0],
        ['سافيكو', 'Savico', null, 0], ['أسدفكو', 'ASDFCO', null, 0],
        ['بتروكيميا', 'Petrochemia', 'petrochemia', 173], ['خزائن الدار', 'Khazaen Al Dar', 'khazaen', 338],
        ['مكرونو', 'Macrono', null, 0], ['إف إم تك', 'FMTech', 'fmtech', 638],
        ['استثمارات الشيخ صالح الراجحي', 'Sheikh Saleh Al Rajhi Investments', 'srajhi', 191], ['مطعم اسطار', 'Astar Restaurant', null, 0],
        ['مطعم كبابريل', 'Kababril Restaurant', null, 0], ['الصدارة', 'Al Sadara', null, 0],
        ['جسور', 'Jusoor', null, 0], ['نقطة النهوض', 'Nuqtat Al Nuhood', 'nuhood', 108],
    ];

    /**
     * Three rows for the strip. Logos are spread evenly between the name tiles, then the run is cut
     * into rows; each logo is sized by its shape so a square seal and a long wordmark look equally heavy.
     *
     * @return array<int, array<int, array{name: string, src: ?string, w: int, h: int}>>
     */
    public static function stripRows(string $locale, int $rows = 3): array
    {
        $logos = array_values(array_filter(self::STRIP, fn ($c) => $c[2]));
        $names = array_values(array_filter(self::STRIP, fn ($c) => ! $c[2]));
        $mixed = [];
        $every = max(1, count($names) / max(1, count($logos)));
        $n = 0.0;
        foreach ($logos as $logo) {
            $mixed[] = $logo;
            for ($n += $every; count($names) && $n >= 1; $n--) {
                $mixed[] = array_shift($names);
            }
        }
        array_push($mixed, ...$names);

        $per = (int) ceil(count($mixed) / $rows);
        $out = array_fill(0, $rows, []);
        foreach ($mixed as $i => [$ar, $en, $key, $fileW]) {
            $item = ['name' => $locale === 'ar' ? $ar : $en, 'src' => null, 'w' => 0, 'h' => 0];
            if ($key) {
                $aspect = $fileW / 112;
                $h = min(68, 72 * $aspect ** -0.3);
                $w = (int) round(min(230, $h * $aspect));
                $item = ['src' => '/brand/clients/'.$key.'.webp', 'w' => $w, 'h' => (int) round($w / $aspect)] + $item;
            }
            $out[intdiv($i, $per)][] = $item;
        }

        return $out;
    }

    /** How many organisations the strip shows. */
    public static function stripCount(): int
    {
        return count(self::STRIP);
    }

    /** @return array<int, array{name: string, sector: string}> */
    public static function all(): array
    {
        return array_map(fn ($c) => ['name' => $c[0], 'sector' => $c[1]], self::ALL);
    }
}
