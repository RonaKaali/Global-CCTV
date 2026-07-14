<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PortfolioController extends Controller
{
    public function index()
    {
        $portfolios = Portfolio::orderBy('order')->get();
        return view('admin.portfolio.index', compact('portfolios'));
    }
    
    public function create()
    {
        return view('admin.portfolio.create');
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:portfolios',
            'client' => 'nullable|string|max:255',
            'completion_date' => 'nullable|date',
            'short_description' => 'required|string|max:500',
            'description' => 'required|string',
            'image' => 'required|image|max:2048',
            'gallery' => 'nullable|array',
            'technologies_used' => 'nullable|string|max:255',
            'project_url' => 'nullable|url|max:255',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);
        
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }
        
        if ($request->hasFile('image')) {
            $validated['image'] = \App\Helpers\FileUploadHelper::upload($request->file('image'), 'portfolio');
        }

        if ($request->hasFile('gallery')) {
            $galleryPaths = [];
            foreach ($request->file('gallery') as $file) {
                $galleryPaths[] = \App\Helpers\FileUploadHelper::upload($file, 'portfolio/gallery');
            }
            $validated['gallery'] = json_encode($galleryPaths);
        }

        $validated['is_active'] = $request->has('is_active');

        Portfolio::create($validated);

        return redirect()->route('admin.portfolio.index')->with('success', 'Portfolio created successfully.');
    }

    public function edit(Portfolio $portfolio)
    {
        return view('admin.portfolio.edit', compact('portfolio'));
    }

    public function update(Request $request, Portfolio $portfolio)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:portfolios,slug,' . $portfolio->id,
            'client' => 'nullable|string|max:255',
            'completion_date' => 'nullable|date',
            'short_description' => 'required|string|max:500',
            'description' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'gallery' => 'nullable|array',
            'technologies_used' => 'nullable|string|max:255',
            'project_url' => 'nullable|url|max:255',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        if ($request->hasFile('image')) {
            \App\Helpers\FileUploadHelper::delete($portfolio->image);
            $validated['image'] = \App\Helpers\FileUploadHelper::upload($request->file('image'), 'portfolio');
        }

        if ($request->hasFile('gallery')) {
            $galleryPaths = [];
            foreach ($request->file('gallery') as $file) {
                $galleryPaths[] = \App\Helpers\FileUploadHelper::upload($file, 'portfolio/gallery');
            }
            $validated['gallery'] = json_encode($galleryPaths);
        }
        
        $validated['is_active'] = $request->has('is_active');
        
        $portfolio->update($validated);
        
        return redirect()->route('admin.portfolio.index')->with('success', 'Portfolio updated successfully.');
    }
    
    public function destroy(Portfolio $portfolio)
    {
        \App\Helpers\FileUploadHelper::delete($portfolio->image);

        // Delete gallery images
        if ($portfolio->gallery) {
            $galleryImages = json_decode($portfolio->gallery, true);
            if (is_array($galleryImages)) {
                foreach ($galleryImages as $image) {
                    \App\Helpers\FileUploadHelper::delete($image);
                }
            }
        }

        $portfolio->delete();

        return redirect()->route('admin.portfolio.index')->with('success', 'Portfolio deleted successfully.');
    }
}
