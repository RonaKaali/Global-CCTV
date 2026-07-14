<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::with('category')->orderBy('created_at', 'desc')->paginate(15);
        $categories = Category::all();
        return view('admin.blog.index', compact('blogs', 'categories'));
    }
    
    public function create()
    {
        $categories = Category::all();
        return view('admin.blog.create', compact('categories'));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:blogs',
            'category_id' => 'nullable|exists:categories,id',
            'author' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048',
            'short_description' => 'required|string|max:500',
            'content' => 'required|string',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
        ]);
        
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }
        
        if ($request->hasFile('image')) {
            $validated['image'] = \App\Helpers\FileUploadHelper::upload($request->file('image'), 'blogs');
        }

        $validated['is_published'] = $request->has('is_published');

        Blog::create($validated);

        return redirect()->route('admin.blog.index')->with('success', 'Blog post created successfully.');
    }

    public function edit(Blog $blog)
    {
        $categories = Category::all();
        return view('admin.blog.edit', compact('blog', 'categories'));
    }

    public function update(Request $request, Blog $blog)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:blogs,slug,' . $blog->id,
            'category_id' => 'nullable|exists:categories,id',
            'author' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048',
            'short_description' => 'required|string|max:500',
            'content' => 'required|string',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        if ($request->hasFile('image')) {
            \App\Helpers\FileUploadHelper::delete($blog->image);
            $validated['image'] = \App\Helpers\FileUploadHelper::upload($request->file('image'), 'blogs');
        }
        
        $validated['is_published'] = $request->has('is_published');
        
        $blog->update($validated);
        
        return redirect()->route('admin.blog.index')->with('success', 'Blog post updated successfully.');
    }
    
    public function destroy(Blog $blog)
    {
        \App\Helpers\FileUploadHelper::delete($blog->image);

        $blog->delete();

        return redirect()->route('admin.blog.index')->with('success', 'Blog post deleted successfully.');
    }
}
