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

    /** @return array<int, array{name: string, sector: string}> */
    public static function all(): array
    {
        return array_map(fn ($c) => ['name' => $c[0], 'sector' => $c[1]], self::ALL);
    }
}
