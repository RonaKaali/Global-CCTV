<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactSetting;
use Illuminate\Http\Request;

class ContactSettingController extends Controller
{
    /**
     * Display a listing of contact settings.
     */
    public function index()
    {
        $contactSettings = ContactSetting::orderBy('type')->orderBy('display_order')->get();
        $groupedSettings = $contactSettings->groupBy('type');
        
        return view('admin.contact-settings.index', compact('groupedSettings'));
    }

    /**
     * Store a newly created contact setting.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string|max:50',
            'value' => 'required|string|max:255',
            'label' => 'nullable|string|max:100',
            'icon' => 'nullable|string|max:100',
            'display_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['display_order'] = $validated['display_order'] ?? 0;
        $validated['is_active'] = $request->has('is_active') ? true : false;

        ContactSetting::create($validated);

        return redirect()->route('admin.contact-settings.index')
            ->with('success', 'Contact setting created successfully');
    }

    /**
     * Update the specified contact setting.
     */
    public function update(Request $request, $id)
    {
        $contactSetting = ContactSetting::findOrFail($id);

        $validated = $request->validate([
            'type' => 'required|string|max:50',
            'value' => 'required|string|max:255',
            'label' => 'nullable|string|max:100',
            'icon' => 'nullable|string|max:100',
            'display_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['display_order'] = $validated['display_order'] ?? 0;
        $validated['is_active'] = $request->has('is_active') ? true : false;

        $contactSetting->update($validated);

        return redirect()->route('admin.contact-settings.index')
            ->with('success', 'Contact setting updated successfully');
    }

    /**
     * Remove the specified contact setting.
     */
    public function destroy($id)
    {
        $contactSetting = ContactSetting::findOrFail($id);
        $contactSetting->delete();

        return redirect()->route('admin.contact-settings.index')
            ->with('success', 'Contact setting deleted successfully');
    }

    /**
     * Toggle active status
     */
    public function toggleActive($id)
    {
        $contactSetting = ContactSetting::findOrFail($id);
        $contactSetting->update(['is_active' => !$contactSetting->is_active]);

        return redirect()->route('admin.contact-settings.index')
            ->with('success', 'Contact setting status updated');
    }
}
