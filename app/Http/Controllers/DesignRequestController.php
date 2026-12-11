<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDesignRequest;
use App\Models\DesignRequest;
use App\Models\SeoSetting;

class DesignRequestController extends Controller
{
    public function create()
    {
        $seo = SeoSetting::where('page', 'request_design')->first();

        return view('pages.request-design', compact('seo'));
    }

    public function store(StoreDesignRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('design-requests', 'public');
            $data['attachment_path'] = $path;
        }

        $designRequest = DesignRequest::create($data);

        \App\Events\DesignRequestSubmitted::dispatch($designRequest);

        // lead_sent lets the layout count this as a lead (Google Analytics / Google Ads), once
        return redirect()->back()->with('lead_sent', 'request_design')->with('success', app()->getLocale() === 'ar'
            ? 'وصل طلبك! بنتواصل معك ونرتّب اجتماع أونلاين نفهم فيه بياناتك.'
            : 'Your request has been submitted successfully!');
    }
}
