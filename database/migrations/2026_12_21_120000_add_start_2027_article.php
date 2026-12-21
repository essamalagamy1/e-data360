<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Article «ابدأ 2027 بداشبورد» (2026-12-21), with three Gemini images kept in git under
 * public/brand/articles/ and copied to the public disk so Thumb can make WebP copies.
 */
return new class extends Migration
{
    private string $slug = 'start-2027-with-a-dashboard';

    private array $images = ['start-2027-cover.jpg', 'start-2027-meeting.jpg', 'start-2027-goals.jpg'];

    public function up(): void
    {
        foreach ($this->images as $img) {
            $src = public_path('brand/articles/'.$img);
            if (is_file($src) && ! Storage::disk('public')->exists('articles/'.$img)) {
                Storage::disk('public')->put('articles/'.$img, file_get_contents($src));
            }
        }

        if (DB::table('articles')->where('slug', $this->slug)->exists()) {
            return;
        }

        $now = now();
        DB::table('articles')->insert([
            'slug' => $this->slug,
            'title' => 'ابدأ 2027 بداشبورد: 6 خطوات تخلّي سنتك الجاية تمشي بالأرقام',
            'meta_title' => 'ابدأ 2027 بداشبورد | خطة المؤشرات من أول يناير',
            'meta_description' => 'كيف تبدأ سنة 2027 بلوحة متابعة واضحة: حدد أهداف السنة، اختر المؤشرات، جهّز بيانات 2026، اتفق على المستهدف الشهري، وراجع الأداء كل شهر بداشبورد Power BI أو Excel.',
            'excerpt' => 'أول يناير أنسب وقت تبدأ فيه بلوحة متابعة. بدل ما تنتظر آخر السنة عشان تعرف وش صار، خلّ الأرقام قدامك من أول شهر.',
            'featured_image' => 'articles/start-2027-cover.jpg',
            'published_at' => '2026-12-21 12:00:00',
            'author' => 'فريق E-Data 360',
            'is_featured' => true,
            'is_published' => true,
            'views_count' => 0,
            'created_at' => $now,
            'updated_at' => $now,
            'content' => <<<'HTML'
<p>كل سنة نفس القصة: تبدأ السنة بحماس وأهداف كبيرة، وبعدها تنشغل، وما تعرف وش صار فعلًا إلا لما يجي وقت التقرير السنوي في ديسمبر. وقتها يكون الوقت فات عشان تعدّل. الحل بسيط: ابدأ 2027 بداشبورد، وخلّ الأرقام قدامك من أول شهر.</p>
<h2>1. اكتب أهداف 2027 بالأرقام</h2>
<p>الهدف اللي ما له رقم ما ينقاس. بدل «نبغى نزيد المبيعات» اكتب «نوصل مبيعات الربع الأول إلى رقم محدد». بدل «نحسن رضا المراجعين» اكتب «نقلل وقت الانتظار إلى عدد دقائق محدد». ثلاث إلى خمس أهداف رئيسية تكفي، والكثرة تشتت.</p>
<h2>2. اختر المؤشر اللي يجاوب على كل هدف</h2>
<p>لكل هدف مؤشر واحد أو اثنين يوضحون إذا أنت ماشي صح. هدف المبيعات مؤشره المبيعات الشهرية مقابل المستهدف، وهدف الموارد البشرية مؤشره نسبة الغياب أو الدوران الوظيفي. حدد طريقة حساب كل مؤشر بالضبط، عشان ما يصير كل قسم يحسبه بطريقته. شرحنا هذا بالتفصيل في مقال <a href="/articles/essential-kpis-for-any-dashboard">أهم مؤشرات الأداء</a>.</p>
<figure><img src="/brand/articles/start-2027-meeting.jpg" alt="فريق عمل في اجتماع أونلاين يراجع أهداف 2027" loading="lazy"></figure>
<h2>3. جهّز بيانات 2026 كأساس للمقارنة</h2>
<p>أرقام 2026 هي نقطة البداية. بدونها ما تعرف إذا يناير 2027 كان أحسن ولا أسوأ. اجمع ملفات السنة كلها، ووحّد أسماء الأعمدة والأقسام والعملاء، وتأكد إن ما فيه أشهر ناقصة. هذي الخطوة تاخذ أغلب الوقت، وهي اللي تفرق بين لوحة صح ولوحة تضلل.</p>
<h2>4. قسّم المستهدف على الأشهر</h2>
<p>المستهدف السنوي لوحده ما يساعدك في المتابعة. قسّمه على الأشهر، وخذ في الاعتبار المواسم: رمضان، الإجازات، نهاية الربع. كذا كل شهر تعرف هل أنت قدام الخطة ولا وراها.</p>
<h2>5. ابنِ اللوحة: صفحة للإدارة وصفحة للتفاصيل</h2>
<p>أنجح اللوحات اللي نصممها فيها مستويين: صفحة رئيسية فيها المؤشرات الكبيرة ونسبة التحقيق باللون، يشوفها المدير في دقيقة، وصفحات تفاصيل لكل قسم فيها فلاتر بالفترة والقسم والفرع. وتقدر تبنيها <a href="/services/power-bi-dashboards">داشبورد Power BI</a> لو بياناتك كثيرة أو من أكثر من مصدر، أو <a href="/services/excel-dashboards">داشبورد Excel</a> لو فريقك متعود على الإكسل.</p>
<figure><img src="/brand/articles/start-2027-goals.jpg" alt="مكتب عليه دفتر ملاحظات وفنجان قهوة عربية وتمر" loading="lazy"></figure>
<h2>6. اتفق على موعد مراجعة شهري</h2>
<p>اللوحة ما تفيد إذا ما أحد يفتحها. حدد اجتماع شهري ثابت، أول أسبوع من كل شهر، تراجعون فيه المؤشرات: وش اللي تحقق، وش اللي تأخر، ووش القرار. ومع الوقت تصير اللوحة جزء من شغلك اليومي مو تقرير آخر السنة.</p>
<h2>ابدأ من أول يناير</h2>
<p>ما تحتاج تكون كل بياناتك مرتبة عشان تبدأ. نبدأ معك باجتماع أونلاين نفهم فيه أهدافك وبياناتك، وبعدها نصمم لوحة <a href="/services/performance-tracking">متابعة الأداء الشهرية</a> بمؤشراتك أنت. ولو حاب تشوف أمثلة، تصفح <a href="/portfolio">نماذج أعمالنا</a> ببيانات تجريبية.</p>
HTML,
        ]);
    }

    public function down(): void
    {
        DB::table('articles')->where('slug', $this->slug)->delete();
        foreach ($this->images as $img) {
            Storage::disk('public')->delete('articles/'.$img);
        }
    }
};
