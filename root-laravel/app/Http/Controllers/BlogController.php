<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\LandingPageSetting;
use App\Models\Setting;
use App\Support\SettingsObject;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Blog::published()->orderBy('published_at', 'desc');

        if ($request->has('search')) {
            $query->search($request->search);
        }

        $blogs = $query->paginate(9)->withQueryString();
        $categories = Category::where('is_active', true)->get();
        $allSettings = array_merge(Setting::allSettings(), LandingPageSetting::allSettings());
        $settings = new SettingsObject($allSettings);

        return view('pages.blog.index', compact('blogs', 'categories', 'settings'));
    }

    public function search(Request $request)
    {
        $query = Blog::published()->orderBy('published_at', 'desc');

        if ($request->has('search')) {
            $query->search($request->search);
        }

        $blogs = $query->paginate(9)->withQueryString();
        $allSettings = array_merge(Setting::allSettings(), LandingPageSetting::allSettings());
        $settings = new SettingsObject($allSettings);

        return view('pages.blog.partials.blog-list', compact('blogs', 'settings'));
    }

    public function category($categorySlug)
    {
        $category = Category::where('slug', $categorySlug)->firstOrFail();
        $blogs = Blog::published()
            ->where('category_id', $category->id)
            ->orderBy('published_at', 'desc')
            ->paginate(9);
        $categories = Category::where('is_active', true)->get();
        $allSettings = array_merge(Setting::allSettings(), LandingPageSetting::allSettings());
        $settings = new SettingsObject($allSettings);

        return view('pages.blog.index', compact('blogs', 'categories', 'category', 'settings'));
    }

    public function show($slug)
    {
        $blog = Blog::published()->where('slug', $slug)->firstOrFail();
        $blog->increment('views');

        // Related blogs
        $relatedBlogs = Blog::published()
            ->where('category_id', $blog->category_id)
            ->where('id', '!=', $blog->id)
            ->orderBy('published_at', 'desc')
            ->limit(3)
            ->get();

        $allSettings = array_merge(Setting::allSettings(), LandingPageSetting::allSettings());
        $settings = new SettingsObject($allSettings);

        return view('pages.blog.show', compact('blog', 'relatedBlogs', 'settings'));
    }
}
