<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    public function index()
    {
        $sliders = Slider::orderBy('order')->get();
        return view('admin.sliders.index', compact('sliders'));
    }
    
    public function create()
    {
        return view('admin.sliders.create');
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'image' => 'required|image|mimes:png,jpg,jpeg,webp|max:5120',
            'link_text' => 'nullable|string|max:100',
            'link_url' => 'nullable|url|max:255',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
        ], [
            'image.required' => 'Banner image is required.',
            'image.image' => 'File must be a valid image.',
            'image.mimes' => 'Image must be PNG, JPG, JPEG, or WEBP.',
            'image.max' => 'Image must not exceed 5MB.',
        ]);
        
        if ($request->hasFile('image')) {
            $validated['image'] = \App\Helpers\FileUploadHelper::upload($request->file('image'), 'sliders');
        }

        $validated['is_active'] = $request->has('is_active');

        Slider::create($validated);

        return redirect()->route('admin.sliders.index')->with('success', 'Slider created successfully.');
    }

    public function edit(Slider $slider)
    {
        return view('admin.sliders.edit', compact('slider'));
    }

    public function update(Request $request, Slider $slider)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',
            'link_text' => 'nullable|string|max:100',
            'link_url' => 'nullable|url|max:255',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
        ], [
            'image.image' => 'File must be a valid image.',
            'image.mimes' => 'Image must be PNG, JPG, JPEG, or WEBP.',
            'image.max' => 'Image must not exceed 5MB.',
        ]);

        if ($request->hasFile('image')) {
            \App\Helpers\FileUploadHelper::delete($slider->image);
            $validated['image'] = \App\Helpers\FileUploadHelper::upload($request->file('image'), 'sliders');
        }
        
        $validated['is_active'] = $request->has('is_active');
        
        $slider->update($validated);
        
        return redirect()->route('admin.sliders.index')->with('success', 'Slider updated successfully.');
    }
    
    public function destroy(Slider $slider)
    {
        \App\Helpers\FileUploadHelper::delete($slider->image);

        $slider->delete();

        return redirect()->route('admin.sliders.index')->with('success', 'Slider deleted successfully.');
    }
}
