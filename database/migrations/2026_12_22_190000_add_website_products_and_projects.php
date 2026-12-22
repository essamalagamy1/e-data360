<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Website and software work (2026-12-22): Tawhub first, then the Ishraq projects, all under «مواقع إلكترونية».
 * Pictures live in git under public/brand/projects/ and are copied to the public disk so Thumb can make WebP copies.
 * Only screens without real people's names, phones or emails are used. Flexi was already here: refreshed, not repeated.
 */
return new class extends Migration
{
    private function image(string $name): string
    {
        $path = 'projects/web/'.$name;
        $src = public_path('brand/projects/'.$name);
        if (is_file($src) && ! Storage::disk('public')->exists($path)) {
            Storage::disk('public')->put($path, file_get_contents($src));
        }

        return $path;
    }

    private function list(string $intro, array $points): string
    {
        return '<p>'.$intro.'</p><ul>'.implode('', array_map(
            fn ($t, $d) => "<li><p><strong>{$t}:</strong> {$d}</p></li>", array_keys($points), $points
        )).'</ul>';
    }

    /** Oldest first: the newest id leads its category, so Tawhub comes last here. */
    private function projects(): array
    {
        return [
            [
                'slug' => 'ofoq-school-assessment-platform',
                'title' => 'منصة أفق: التقييم الأسبوعي لطلاب الابتدائي',
                'short' => 'منصة ويب للمدارس الابتدائية: المعلم يعرض السؤال في الفصل ويسجّل الإجابات، وولي الأمر يتابع مستوى ولده كل أسبوع.',
                'url' => 'https://ofoq94.com',
                'body' => $this->list('منصة تفاعلية تدير التقييم الأسبوعي على مدار 12 أسبوع في العلوم والرياضيات واللغة العربية، وتربط المدرسة بولي الأمر.', [
                    'عرض في الفصل' => 'شاشة سؤال مجهّزة لجهاز العرض، والمعلم يسجّل إجابات الطلاب مباشرة.',
                    'بوابة ولي الأمر' => 'بطاقة تقييم أسبوعية لكل ابن، مع اقتراح أسئلة للمعلم.',
                    'أوسمة تحفيزية' => 'برونزي وفضي وذهبي حسب نسب تحددها الإدارة.',
                    'لوحة إدارة' => 'الطلاب والمعلمون وبنك الأسئلة، مع استيراد من Excel.',
                    'التقنية' => 'Laravel وMySQL، وتشتغل على الجوال والتابلت والكمبيوتر.',
                ]),
                'shots' => ['ofoq-1.jpg' => null, 'ofoq-2.jpg' => 'لوحة تحكم الإدارة', 'ofoq-3.jpg' => 'إعداد الأوسمة'],
            ],
            [
                'slug' => 'kaseb-classifieds-platform',
                'title' => 'منصة كاسب: إعلانات مبوّبة للبيع والمقايضة',
                'short' => 'منصة وتطبيق إعلانات مبوّبة: المستخدم يبيع منتجه أو يبدّله، مع باقات اشتراك لتمييز الإعلانات ولوحة إدارة كاملة.',
                'body' => $this->list('منصة إعلانات متكاملة على الويب والجوال، للأفراد والأنشطة التجارية.', [
                    'بيع أو مقايضة' => 'المعلن يحدد سعر البيع، أو المنتج اللي يبغاه بداله.',
                    'باقات اشتراك' => 'عدد إعلانات أكبر وتمييز للإعلان حسب الباقة.',
                    'محفظة وشحن' => 'رصيد لكل مستخدم وطلبات شحن تراجعها الإدارة.',
                    'لوحة إدارة' => 'مراجعة الإعلانات، الأقسام والمدن، المستخدمين والاشتراكات.',
                    'تقارير' => 'نشاط المنصة ونمو المستخدمين والإعلانات.',
                ]),
                'shots' => ['kaseb-1.jpg' => null, 'kaseb-2.jpg' => 'تصفح الإعلانات والفلاتر', 'kaseb-3.jpg' => 'إضافة باقة من لوحة الإدارة', 'kaseb-4.jpg' => 'تسجيل الدخول'],
            ],
            [
                'slug' => 'andalus-schools-platform',
                'title' => 'منصة مدارس بوابة الأندلس التعليمية',
                'short' => 'منصة سحابية لإدارة المراحل والصفوف والاختبارات، مع لوحات تحليل لأداء الطلاب.',
                'body' => $this->list('نظام يجمع الإدارة والمشرفين والطلاب في مكان واحد، ويعرض أداء الطلاب بالأرقام. اللقطات ببيانات تجريبية.', [
                    'إدارة الطلاب' => 'تسجيل من الإدارة أو من الطالب نفسه مع اعتماد وإشعار بالبريد.',
                    'هيكل دراسي كامل' => 'مراحل وصفوف وشعب وفصول وأسابيع، ولكل أسبوع تدريباته واختباراته.',
                    'اختبارات أسبوعية' => 'اختبارات إلكترونية بوقت محدد ونتيجة للطالب.',
                    'تحليل الأداء' => 'نسب النجاح، تطور المستوى، وأكثر الأسئلة خطأً وصوابًا.',
                    'صلاحيات' => 'تحكم في المحتوى والصفوف حسب دور كل مستخدم.',
                ]),
                'shots' => ['andalus-1.jpg' => null, 'andalus-2.jpg' => 'الصفحة الرئيسية للطالب', 'andalus-3.jpg' => 'تحليل أداء الطلاب', 'andalus-4.jpg' => 'إدارة الاختبارات', 'andalus-5.jpg' => 'الطالب داخل الاختبار'],
            ],
            [
                'slug' => 'easyta3lim-learning-platform',
                'title' => 'EasyTa3lim: منصة تعليم إلكتروني متكاملة',
                'short' => 'نظام إدارة تعلّم (LMS) بموقع وتطبيقات جوال وتطبيق ويندوز، مع حماية للمحتوى ولوحة إدارة مركزية.',
                'body' => $this->list('منصة كورسات للمحاضرين والطلاب، تشتغل على الويب والجوال والويندوز من لوحة إدارة وحدة.', [
                    'حماية المحتوى' => 'تشفير للفيديوهات والملفات، ودخول من جهاز واحد.',
                    'محتوى متنوع' => 'محاضرات مسجلة ومباشرة، اختبارات إلكترونية وبنوك أسئلة وملفات.',
                    'تنظيم أكاديمي' => 'جامعات وكليات وتخصصات ومواد.',
                    'أدوار وصلاحيات' => 'إدارة ومحاضرين ومساعدين، ولكل دور صلاحياته.',
                    'اشتراكات ومحافظ' => 'طرق دفع متعددة، كوبونات، ومحفظة لكل محاضر.',
                    'تقارير' => 'إكمال الدروس ونتائج الاختبارات والمبيعات.',
                ]),
                'shots' => ['easyta3lim-1.jpg' => null, 'easyta3lim-2.jpg' => 'الأدوار والصلاحيات', 'easyta3lim-3.jpg' => 'إعدادات المنصة وألوانها'],
            ],
            [
                'slug' => 'tawhub-whatsapp-automation',
                'title' => 'Tawhub (تاوهب): منصة أتمتة واتساب للأعمال',
                'short' => 'منصتنا لأتمتة واتساب: حملات جماعية، جدولة رسائل، رد تلقائي، قوالب جاهزة، وربط برمجي مع متجرك أو نظامك.',
                'url' => 'https://tawhub.com',
                'body' => $this->list('Tawhub من منتجات E-Data 360: منصة تدير منها تواصلك مع عملائك على واتساب من مكان واحد، بواجهة عربية وإنجليزية.', [
                    'رسائل جماعية' => 'رسائل مخصصة لقوائم عملائك من لوحة وحدة.',
                    'جدولة الرسائل' => 'نصوص وصور وملفات تنرسل في الوقت اللي تحدده.',
                    'رد تلقائي' => 'ردود على استفسارات عملائك المتكررة.',
                    'قوالب وأزرار تفاعلية' => 'رسائل جاهزة بأزرار رد سريع وروابط.',
                    'ربط برمجي REST API' => 'تأكيد الطلبات والتنبيهات من موقعك أو نظامك، مع إضافة لووردبريس وووكومرس.',
                    'إدارة العملاء' => 'دفتر جهات اتصال مع استيراد القوائم.',
                ]),
                'shots' => ['tawhub-1.jpg' => null, 'tawhub-2.jpg' => 'مميزات المنصة', 'tawhub-3.jpg' => 'ربط رقم الواتساب', 'tawhub-4.jpg' => 'استخدامات حسب النشاط'],
            ],
        ];
    }

    public function up(): void
    {
        $now = now();
        $type = DB::table('project_types')->where('slug', 'web-sites')->value('id');

        foreach ($this->projects() as $p) {
            if (DB::table('projects')->where('slug', $p['slug'])->exists()) {
                continue;
            }
            $files = array_keys($p['shots']);
            $id = DB::table('projects')->insertGetId([
                'slug' => $p['slug'], 'title' => $p['title'], 'short_description' => $p['short'], 'description' => $p['body'],
                'main_image' => $this->image($files[0]), 'url' => $p['url'] ?? null, 'is_featured' => true, 'status' => 'published',
                'is_available_for_purchase' => false, 'created_at' => $now, 'updated_at' => $now,
            ]);
            if ($type) {
                DB::table('project_project_type')->insert(['project_id' => $id, 'project_type_id' => $type]);
            }
            $this->shots($id, array_slice($p['shots'], 1, null, true), $now);
        }

        // Flexi: clearer name and screens without customer names or phones (the old files stay on the disk).
        $flexi = DB::table('projects')->where('slug', 'Flexi')->first();
        if ($flexi && ! str_starts_with((string) $flexi->main_image, 'projects/web/')) {
            DB::table('projects')->where('id', $flexi->id)->update([
                'title' => 'منصة فلكسي (Flexi) لإدارة اشتراكات المطاعم الصحية',
                'main_image' => $this->image('flexi-1.jpg'), 'updated_at' => $now,
            ]);
            DB::table('project_images')->where('project_id', $flexi->id)->delete();
            $this->shots($flexi->id, ['flexi-2.jpg' => 'تقرير المطبخ', 'flexi-3.jpg' => 'الأصناف', 'flexi-4.jpg' => 'الباقات'], $now);
        }
    }

    private function shots(int $project, array $shots, $now): void
    {
        $order = 1;
        foreach ($shots as $file => $caption) {
            DB::table('project_images')->insert([
                'project_id' => $project, 'image_path' => $this->image($file), 'caption' => $caption,
                'order' => $order++, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        $ids = DB::table('projects')->whereIn('slug', array_column($this->projects(), 'slug'))->pluck('id');
        DB::table('project_images')->whereIn('project_id', $ids)->delete();
        DB::table('project_project_type')->whereIn('project_id', $ids)->delete();
        DB::table('projects')->whereIn('id', $ids)->delete();
    }
};
