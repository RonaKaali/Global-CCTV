<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Technology;
use Illuminate\Http\Request;

class TechnologyController extends Controller
{
    public function index()
    {
        $technologies = Technology::orderBy('order')->get();
        return view('admin.technologies.index', compact('technologies'));
    }
    
    public function create()
    {
        return view('admin.technologies.create');
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:255',
            'logo' => 'nullable|image|max:2048',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);
        
        if ($request->hasFile('logo')) {
            $validated['logo'] = \App\Helpers\FileUploadHelper::upload($request->file('logo'), 'technologies');
        }

        $validated['is_active'] = $request->has('is_active');

        Technology::create($validated);

        return redirect()->route('admin.technologies.index')->with('success', 'Technology created successfully.');
    }

    public function edit(Technology $technology)
    {
        return view('admin.technologies.edit', compact('technology'));
    }

    public function update(Request $request, Technology $technology)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:255',
            'logo' => 'nullable|image|max:2048',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('logo')) {
            \App\Helpers\FileUploadHelper::delete($technology->logo);
            $validated['logo'] = \App\Helpers\FileUploadHelper::upload($request->file('logo'), 'technologies');
        }
        
        $validated['is_active'] = $request->has('is_active');
        
        $technology->update($validated);
        
        return redirect()->route('admin.technologies.index')->with('success', 'Technology updated successfully.');
    }
    
    public function destroy(Technology $technology)
    {
        \App\Helpers\FileUploadHelper::delete($technology->logo);

        $technology->delete();

        return redirect()->route('admin.technologies.index')->with('success', 'Technology deleted successfully.');
    }

    public function editData(Technology $technology)
    {
        return response()->json([
            'id' => $technology->id,
            'name' => $technology->name,
            'description' => $technology->description,
            'order' => $technology->order,
            'is_active' => $technology->is_active,
        ]);
    }
}
