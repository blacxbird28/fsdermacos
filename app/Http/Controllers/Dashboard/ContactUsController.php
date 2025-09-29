<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ContactUs;
use Illuminate\Http\Request;

class ContactUsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ContactUs  $contactUs
     * @return \Illuminate\Http\Response
     */
    public function show(ContactUs $contactUs)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ContactUs  $contactUs
     * @return \Illuminate\Http\Response
     */
    public function edit(ContactUs $contactUs)
    {
        $data['contact_content'] = ContactUs::find(1);

        return view('dashboard.contact-us.update', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ContactUs  $contactUs
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ContactUs $contactUs)
    {
        // dd($request);

        $contact                    = ContactUs::find(1);
        $contact->title_id          = $request->title_id;
        $contact->title_en          = $request->title_en;
        $contact->content_id        = $request->content_id;
        $contact->content_en        = $request->content_en;
        $contact->email             = $request->email;
        $contact->phone             = $request->phone;
        $contact->whatsapp          = $request->whatsapp;
        $contact->fax               = $request->fax;
        $contact->twitter           = $request->twitter;
        $contact->status_twitter    = $request->status_twitter;
        $contact->instagram         = $request->instagram;
        $contact->status_instagram  = $request->status_instagram;
        $contact->facebook          = $request->facebook;
        $contact->status_facebook   = $request->status_facebook;
        $contact->linkedin          = $request->linkedin;
        $contact->status_linkedin   = $request->status_linkedin;
        $contact->tiktok            = $request->tiktok;
        $contact->status_tiktok     = $request->status_tiktok;
        $contact->youtube           = $request->youtube;
        $contact->status_youtube    = $request->status_youtube;
        $contact->maps              = $request->maps;
        $contact->address           = $request->address;

        $contact->save();

        return redirect('admin/contact-us/1/edit')->with('status', 'Contact has been updated');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ContactUs  $contactUs
     * @return \Illuminate\Http\Response
     */
    public function destroy(ContactUs $contactUs)
    {
        //
    }
}
