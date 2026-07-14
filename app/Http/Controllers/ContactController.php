<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\LandingPageSetting;
use App\Models\Setting;
use App\Support\SettingsObject;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $allSettings = array_merge(Setting::allSettings(), LandingPageSetting::allSettings());
        $settings = new SettingsObject($allSettings);
        return view('pages.contact', compact('settings'));
    }
    
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'subject' => ['required', 'string', 'max:255'],
            'service' => ['nullable', 'string', 'max:100'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'name.required' => __('messages.validation.required', ['field' => __('messages.contact_name')]),
            'name.max' => __('messages.validation.max_chars', ['field' => __('messages.contact_name'), 'max' => 255]),
            'email.required' => __('messages.validation.required', ['field' => __('messages.contact_email')]),
            'email.email' => __('messages.validation.email', ['field' => __('messages.contact_email')]),
            'phone.regex' => __('messages.validation.phone_format'),
            'phone.max' => __('messages.validation.max_chars', ['field' => __('messages.contact_phone'), 'max' => 20]),
            'subject.required' => __('messages.validation.required', ['field' => __('messages.contact_subject')]),
            'subject.max' => __('messages.validation.max_chars', ['field' => __('messages.contact_subject'), 'max' => 255]),
            'service.max' => __('messages.validation.max_chars', ['field' => __('messages.contact_service'), 'max' => 100]),
            'message.required' => __('messages.validation.required', ['field' => __('messages.contact_message')]),
            'message.min' => __('messages.validation.min_chars', ['field' => __('messages.contact_message'), 'min' => 10]),
            'message.max' => __('messages.validation.max_chars', ['field' => __('messages.contact_message'), 'max' => 2000]),
        ]);

        ContactMessage::create($validated);

        return back()->with('success', __('messages.contact_success'));
    }
}
