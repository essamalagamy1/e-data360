<?php

namespace App\Http\Controllers;

use App\Models\CompanySetting;
use App\Models\SeoSetting;
use App\Models\Service;
use App\Models\Stat;
use App\Models\Testimonial;
use App\Support\ClientSectors;
use App\Support\ProjectCards;

class HomeController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::where('is_active', true)->orderBy('order')->latest('id')->get();

        return view('pages.home', [
            'seo' => SeoSetting::where('page', 'home')->first(),
            'stats' => Stat::where('page', 'home')->where('is_active', true)->orderBy('order')->get(),
            'services' => Service::where('is_active', true)->orderBy('order')->take(6)->get(),
            'testimonials' => $testimonials,
            'sectors' => ClientSectors::build($testimonials),
            'reviews' => ClientSectors::reviews($testimonials),
            'projects' => ProjectCards::all(),
            'companySettings' => CompanySetting::first(),
        ]);
    }
}
