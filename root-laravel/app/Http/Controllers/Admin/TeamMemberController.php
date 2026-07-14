<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class TeamMemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teamMembers = TeamMember::ordered()->get();
        return view('admin.team-members.index', compact('teamMembers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.team-members.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:5120'],
            'linkedin' => ['nullable', 'url', 'max:255'],
            'twitter' => ['nullable', 'url', 'max:255'],
            'order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Name is required',
            'name.max' => 'Name must not exceed 255 characters',
            'role.required' => 'Role is required',
            'role.max' => 'Role must not exceed 255 characters',
            'image.image' => 'File must be an image',
            'image.mimes' => 'Image must be a PNG, JPG, JPEG, or WebP file',
            'image.max' => 'Image size must not exceed 5MB',
            'linkedin.url' => 'Please enter a valid LinkedIn URL',
            'twitter.url' => 'Please enter a valid Twitter URL',
            'order.integer' => 'Order must be a number',
            'order.min' => 'Order cannot be negative',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $this->uploadImage($request->file('image'));
        }

        $validated['order'] = $validated['order'] ?? TeamMember::max('order') + 1;
        $validated['is_active'] = $request->has('is_active');

        TeamMember::create($validated);

        return redirect()->route('admin.team-members.index')
            ->with('success', 'Team member added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(TeamMember $teamMember)
    {
        return view('admin.team-members.show', compact('teamMember'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TeamMember $teamMember)
    {
        return view('admin.team-members.edit', compact('teamMember'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TeamMember $teamMember)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:5120'],
            'linkedin' => ['nullable', 'url', 'max:255'],
            'twitter' => ['nullable', 'url', 'max:255'],
            'order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Name is required',
            'name.max' => 'Name must not exceed 255 characters',
            'role.required' => 'Role is required',
            'role.max' => 'Role must not exceed 255 characters',
            'image.image' => 'File must be an image',
            'image.mimes' => 'Image must be a PNG, JPG, JPEG, or WebP file',
            'image.max' => 'Image size must not exceed 5MB',
            'linkedin.url' => 'Please enter a valid LinkedIn URL',
            'twitter.url' => 'Please enter a valid Twitter URL',
            'order.integer' => 'Order must be a number',
            'order.min' => 'Order cannot be negative',
        ]);

        if ($request->hasFile('image')) {
            $this->deleteImage($teamMember->image);
            $validated['image'] = $this->uploadImage($request->file('image'));
        }

        $validated['is_active'] = $request->has('is_active');

        $teamMember->update($validated);

        return redirect()->route('admin.team-members.index')
            ->with('success', 'Team member updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TeamMember $teamMember)
    {
        $this->deleteImage($teamMember->image);
        $teamMember->delete();

        return redirect()->route('admin.team-members.index')
            ->with('success', 'Team member deleted successfully!');
    }

    /**
     * Upload image to storage (lebih reliable di hosting)
     */
    private function uploadImage($image)
    {
        return \App\Helpers\FileUploadHelper::upload($image, 'team-members');
    }

    /**
     * Delete image from storage
     */
    private function deleteImage($imagePath)
    {
        \App\Helpers\FileUploadHelper::delete($imagePath);
    }
}
