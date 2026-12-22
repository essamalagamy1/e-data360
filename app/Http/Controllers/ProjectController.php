<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\SeoSetting;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        // Every published project goes to the 3D gallery at once; filtering happens in the page.
        return view('pages.portfolio', [
            'projects' => \App\Support\ProjectCards::all(),
            'selectedType' => $request->query('type'),
            'topic' => \App\Support\ProjectTopics::find($request->query('for')),
            'seo' => SeoSetting::where('page', 'portfolio')->first(),
            'companySettings' => \App\Models\CompanySetting::first(),
        ]);
    }

    public function show(Project $project)
    {
        // Load types relationship
        $project->load('types');
        
        // Get company settings for WhatsApp
        $companySettings = \App\Models\CompanySetting::first();
        
        // SEO for project details page can be dynamic based on the project
        return view('pages.project-details', compact('project', 'companySettings'));
    }
}
