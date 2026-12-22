<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

// Every other project gets its own 3D poster, one style per category (Power BI, Excel, Excel Made Easy, PowerPoint, courses).
return new class extends Migration
{
    private array $posters = [
        'power-bi-hr-dashboard' => '3d-1',
        'khdm-thlyl-omtabaa-khdm-alaamlaaa-power-bi' => '3d-2',
        'dashboard-almbyaaat-almtkaml-power-bi-sales-dashboard' => '3d-3',
        'loh-mtabaa-adaaa-almham-task-performance-dashboard-power-bi' => '3d-4',
        'loh-mtabaa-aamlyat-altothyf-recruitment-dashboard-power-bi' => '3d-5',
        'holna-albyanat-lkrar-loh-mtabaa-almham-mn-e-data360' => '3d-6',
        'adar-aamlyat-altosyl-mn-e-data360' => '3d-7',
        'msh-mgrd-arkam-dy-ks-bsry-aard-thlyl-alanbaaathat-mn-e-data360' => '3d-8',
        'afhm-frykk-sh-loh-thlylat-almoard-albshry-mn-e-data360' => '3d-9',
        'mshroaak-fy-gybk-loh-adar-almham-alshaml-mn-e-data360' => '3d-10',
        'thlyl-alhmlat-altsoyky-marketing-campaigns-analysis-dashboard' => '3d-16',
        'loh-adar-almsharyaa-project-management-dashboard' => '3d-17',
        'loh-althlylat-alshy-healthcare-analytics-dashboard' => '3d-18',
        'mtabaa-almham-otkyym-adaaa-alfryk' => '3d-19',
        'hl-tkdr-tshof-odaa-mothfynk-kaml-fy-loh-ohd' => '3d-20',
        'taarf-ay-mntgatk-faalya-kaaad-tksbk' => '3d-21',
        'hl-ttabaa-adaaa-mothfynk-otaarf-almksr-oalmtmyz' => '3d-22',
        'aard-tkdymy-tfaaaly-lmoshrat-aladaaa-kpis' => '3d-23',
        'loh-mtabaa-alaakod-almaly-power-bi-dashboard' => '3d-24',
        'loh-mtabaa-alsh-altlaby-power-bi-dashboard' => '3d-25',
        'mlf-mtabaa-almsaryf-alshkhsy-thkm-kaml-fy-dkhlk-omsaryfk' => '3d-26',
        'thlyl-adaaa-altsoyk-onmo-algmhor' => '3d-27',
        'loh-aladaaa-almaly-oaltshghyly' => '3d-28',
        'kors-power-bi-alttbyky-taalm-thlyl-albyanat-obnaaa-dashbord-ahtrafy-aamly-100' => '3d-33',
        'loh-moshrat-mshark-almra-fy-sok-alaaml' => '3d-34',
        'loh-thlylat-alslam-mn-alhryk' => '3d-35',
        'real-estate-plot-sales-dashboard' => '3d-36',
        'projects-portfolio-tracking-dashboard' => '3d-37',
        'community-programs-dashboard' => '3d-38',
        'hotel-booking-performance-dashboard' => '3d-39',
        'schools-performance-dashboard' => '3d-40',
        'manufacturing-operations-dashboard' => '3d-41',
        'health-inspection-dashboard' => '3d-42',
        'pharmacy-sales-dashboard' => '3d-43',
        'digital-health-satisfaction-dashboard' => '3d-44',
        'fresh-food-supplier-decision-dashboard' => '3d-45',
        'task-employee-management-dashboard' => '3d-46',
        'vitalindex-patient-experience-dark-edition' => '3d-47',
    ];

    public function up(): void
    {
        foreach ($this->posters as $slug => $name) {
            $project = DB::table('projects')->where('slug', $slug)->first();
            $path = "projects/web/poster-{$name}.jpg";
            $source = public_path("brand/projects/poster-{$name}.jpg");
            if (! $project || $project->main_image === $path || ! is_file($source)) {
                continue;
            }
            Storage::disk('public')->put($path, file_get_contents($source));
            if ($project->main_image && ! DB::table('project_images')->where('project_id', $project->id)->where('image_path', $project->main_image)->exists()) {
                DB::table('project_images')->insert([
                    'project_id' => $project->id, 'image_path' => $project->main_image, 'caption' => 'اللوحة كاملة',
                    'order' => 0, 'created_at' => now(), 'updated_at' => now(),
                ]);
            }
            DB::table('projects')->where('id', $project->id)->update(['main_image' => $path, 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        foreach ($this->posters as $slug => $name) {
            $project = DB::table('projects')->where('slug', $slug)->where('main_image', "projects/web/poster-{$name}.jpg")->first();
            $old = $project ? DB::table('project_images')->where('project_id', $project->id)->where('order', 0)->first() : null;
            if ($old) {
                DB::table('projects')->where('id', $project->id)->update(['main_image' => $old->image_path]);
                DB::table('project_images')->where('id', $old->id)->delete();
            }
        }
    }
};
