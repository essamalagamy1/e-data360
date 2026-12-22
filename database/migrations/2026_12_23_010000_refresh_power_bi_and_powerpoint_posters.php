<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

// New posters for the Power BI projects (3D miniature, like Excel) and the PowerPoint ones (desk from above, like Excel Made Easy).
// The full dashboard picture is already in each project's gallery, so only the main image changes.
return new class extends Migration
{
    private array $posters = [
        'power-bi-hr-dashboard' => 1,
        'khdm-thlyl-omtabaa-khdm-alaamlaaa-power-bi' => 2,
        'dashboard-almbyaaat-almtkaml-power-bi-sales-dashboard' => 3,
        'loh-mtabaa-adaaa-almham-task-performance-dashboard-power-bi' => 4,
        'loh-mtabaa-aamlyat-altothyf-recruitment-dashboard-power-bi' => 5,
        'adar-aamlyat-altosyl-mn-e-data360' => 7,
        'msh-mgrd-arkam-dy-ks-bsry-aard-thlyl-alanbaaathat-mn-e-data360' => 8,
        'afhm-frykk-sh-loh-thlylat-almoard-albshry-mn-e-data360' => 9,
        'thlyl-alhmlat-altsoyky-marketing-campaigns-analysis-dashboard' => 16,
        'loh-adar-almsharyaa-project-management-dashboard' => 17,
        'loh-althlylat-alshy-healthcare-analytics-dashboard' => 18,
        'aard-tkdymy-tfaaaly-lmoshrat-aladaaa-kpis' => 23,
        'loh-mtabaa-alaakod-almaly-power-bi-dashboard' => 24,
        'loh-mtabaa-alsh-altlaby-power-bi-dashboard' => 25,
        'thlyl-adaaa-altsoyk-onmo-algmhor' => 27,
        'loh-aladaaa-almaly-oaltshghyly' => 28,
        'loh-moshrat-mshark-almra-fy-sok-alaaml' => 34,
        'loh-thlylat-alslam-mn-alhryk' => 35,
        'real-estate-plot-sales-dashboard' => 36,
        'projects-portfolio-tracking-dashboard' => 37,
        'community-programs-dashboard' => 38,
        'hotel-booking-performance-dashboard' => 39,
        'schools-performance-dashboard' => 40,
        'manufacturing-operations-dashboard' => 41,
        'health-inspection-dashboard' => 42,
        'pharmacy-sales-dashboard' => 43,
        'digital-health-satisfaction-dashboard' => 44,
        'fresh-food-supplier-decision-dashboard' => 45,
        'task-employee-management-dashboard' => 46,
        'vitalindex-patient-experience-dark-edition' => 47,
    ];

    public function up(): void
    {
        foreach ($this->posters as $slug => $id) {
            $source = public_path("brand/projects/poster-v2-{$id}.jpg");
            if (is_file($source) && DB::table('projects')->where('slug', $slug)->exists()) {
                Storage::disk('public')->put("projects/web/poster-v2-{$id}.jpg", file_get_contents($source));
                DB::table('projects')->where('slug', $slug)->update(['main_image' => "projects/web/poster-v2-{$id}.jpg", 'updated_at' => now()]);
            }
        }
    }

    public function down(): void
    {
        foreach ($this->posters as $slug => $id) {
            DB::table('projects')->where('slug', $slug)->update(['main_image' => "projects/web/poster-3d-{$id}.jpg"]);
        }
    }
};
