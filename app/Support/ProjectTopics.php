<?php

namespace App\Support;

/**
 * Topics for /portfolio?for=…: an ad or a link about one subject opens straight on our samples of that subject.
 * Names and texts are in lang/{ar,en}/topics.php.
 */
class ProjectTopics
{
    private const SLUGS = [
        'hr' => ['power-bi-hr-dashboard', 'afhm-frykk-sh-loh-thlylat-almoard-albshry-mn-e-data360', 'loh-mtabaa-aamlyat-altothyf-recruitment-dashboard-power-bi', 'hl-tkdr-tshof-odaa-mothfynk-kaml-fy-loh-ohd', 'hl-ttabaa-adaaa-mothfynk-otaarf-almksr-oalmtmyz', 'task-employee-management-dashboard', 'mns-ladar-almoard-albshry'],
        'sales' => ['dashboard-almbyaaat-almtkaml-power-bi-sales-dashboard', 'pharmacy-sales-dashboard', 'real-estate-plot-sales-dashboard', 'fresh-food-supplier-decision-dashboard', 'taarf-ay-mntgatk-faalya-kaaad-tksbk', 'hotel-booking-performance-dashboard', 'thlyl-alhmlat-altsoyky-marketing-campaigns-analysis-dashboard', 'khdm-thlyl-omtabaa-khdm-alaamlaaa-power-bi'],
        'finance' => ['loh-mtabaa-alaakod-almaly-power-bi-dashboard', 'loh-aladaaa-almaly-oaltshghyly', 'taarf-ay-mntgatk-faalya-kaaad-tksbk', 'fresh-food-supplier-decision-dashboard', 'projects-portfolio-tracking-dashboard'],
        'projects' => ['projects-portfolio-tracking-dashboard', 'loh-adar-almsharyaa-project-management-dashboard', 'task-employee-management-dashboard', 'loh-mtabaa-adaaa-almham-task-performance-dashboard-power-bi', 'mshroaak-fy-gybk-loh-adar-almham-alshaml-mn-e-data360', 'holna-albyanat-lkrar-loh-mtabaa-almham-mn-e-data360', 'mtabaa-almham-otkyym-adaaa-alfryk'],
        'kpi' => ['vitalindex-patient-experience-dark-edition', 'task-employee-management-dashboard', 'projects-portfolio-tracking-dashboard', 'manufacturing-operations-dashboard', 'schools-performance-dashboard', 'aard-tkdymy-tfaaaly-lmoshrat-aladaaa-kpis', 'loh-mtabaa-adaaa-almham-task-performance-dashboard-power-bi', 'hl-ttabaa-adaaa-mothfynk-otaarf-almksr-oalmtmyz'],
        'year-end' => ['loh-aladaaa-almaly-oaltshghyly', 'projects-portfolio-tracking-dashboard', 'dashboard-almbyaaat-almtkaml-power-bi-sales-dashboard', 'power-bi-hr-dashboard', 'loh-mtabaa-alaakod-almaly-power-bi-dashboard', 'manufacturing-operations-dashboard', 'aard-tkdymy-tfaaaly-lmoshrat-aladaaa-kpis', 'hotel-booking-performance-dashboard'],
        'health' => ['vitalindex-patient-experience-dark-edition', 'loh-althlylat-alshy-healthcare-analytics-dashboard', 'digital-health-satisfaction-dashboard', 'health-inspection-dashboard', 'pharmacy-sales-dashboard', 'loh-mtabaa-alsh-altlaby-power-bi-dashboard'],
        'education' => ['schools-performance-dashboard', 'loh-mtabaa-alsh-altlaby-power-bi-dashboard', 'andalus-schools-platform', 'ofoq-school-assessment-platform', 'easyta3lim-learning-platform'],
        'government' => ['projects-portfolio-tracking-dashboard', 'loh-mtabaa-alaakod-almaly-power-bi-dashboard', 'community-programs-dashboard', 'loh-moshrat-mshark-almra-fy-sok-alaaml', 'health-inspection-dashboard', 'loh-thlylat-alslam-mn-alhryk'],
        'reports' => ['aard-tkdymy-tfaaaly-lmoshrat-aladaaa-kpis', 'loh-aladaaa-almaly-oaltshghyly', 'thlyl-adaaa-altsoyk-onmo-algmhor', 'msh-mgrd-arkam-dy-ks-bsry-aard-thlyl-alanbaaathat-mn-e-data360'],
        'systems' => ['mns-ladar-almoard-albshry', 'mns-sales-crm-shaml-ladar-almbyaaat-oalaamlaaa-oalmsharyaa', 'mns-erb-shaml', 'Flexi', 'tawhub-whatsapp-automation'],
        'websites' => ['tawhub-whatsapp-automation', 'easyta3lim-learning-platform', 'andalus-schools-platform', 'kaseb-classifieds-platform', 'ofoq-school-assessment-platform', 'tamayaz', 'Flexi', 'mns-ladar-almoard-albshry', 'mns-sales-crm-shaml-ladar-almbyaaat-oalaamlaaa-oalmsharyaa', 'mns-erb-shaml'],
    ];

    public static function find(mixed $key): ?array
    {
        if (! is_string($key) || ! isset(self::SLUGS[$key])) {
            return null;
        }

        return ['key' => $key, 'slugs' => self::SLUGS[$key]] + trans("topics.$key");
    }

    public static function keys(): array
    {
        return array_keys(self::SLUGS);
    }
}
