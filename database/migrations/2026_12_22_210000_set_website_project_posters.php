<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

// Every project in «مواقع إلكترونية» gets a poster as its main image; the old main image becomes the first gallery shot.
return new class extends Migration
{
    private array $posters = [
        'tawhub-whatsapp-automation' => 'tawhub',
        'easyta3lim-learning-platform' => 'easyta3lim',
        'andalus-schools-platform' => 'andalus',
        'kaseb-classifieds-platform' => 'kaseb',
        'ofoq-school-assessment-platform' => 'ofoq',
        'Flexi' => 'flexi',
        'mns-erb-shaml' => 'erb',
        'mns-sales-crm-shaml-ladar-almbyaaat-oalaamlaaa-oalmsharyaa' => 'sales',
        'mns-ladar-almoard-albshry' => 'hrm',
        'tamayaz' => 'tamayaz',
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
                    'project_id' => $project->id, 'image_path' => $project->main_image, 'caption' => 'واجهة المشروع',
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
