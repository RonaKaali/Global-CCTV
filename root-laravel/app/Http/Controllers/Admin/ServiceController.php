<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('order')->get();
        return view('admin.services.index', compact('services'));
    }
    
    public function create()
    {
        return view('admin.services.create');
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:services',
            'icon' => 'nullable|image|max:2048',
            'short_description' => 'required|string|max:500',
            'description' => 'required|string',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);
        
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }
        
        if ($request->hasFile('icon')) {
            $validated['icon'] = \App\Helpers\FileUploadHelper::upload($request->file('icon'), 'services');
        }

        $validated['is_active'] = $request->has('is_active');

        Service::create($validated);

        return redirect()->route('admin.services.index')->with('success', 'Service created successfully.');
    }

    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:services,slug,' . $service->id,
            'icon' => 'nullable|image|max:2048',
            'short_description' => 'required|string|max:500',
            'description' => 'required|string',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        if ($request->hasFile('icon')) {
            \App\Helpers\FileUploadHelper::delete($service->icon);
            $validated['icon'] = \App\Helpers\FileUploadHelper::upload($request->file('icon'), 'services');
        }
        
        $validated['is_active'] = $request->has('is_active');
        
        $service->update($validated);
        
        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully.');
    }
    
    public function destroy(Service $service)
    {
        \App\Helpers\FileUploadHelper::delete($service->icon);

        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Service deleted successfully.');
    }
}
