<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Get the current admin user from session
     */
    private function getAdminUser()
    {
        return session('admin_user', [
            'name' => 'Administrator',
            'email' => 'admin@comprof.com',
        ]);
    }

    /**
     * Get the stable profile key for the current admin session.
     */
    private function getAdminUserId()
    {
        return $this->getAdminProfileKey();
    }

    /**
     * Get or initialize the stable profile key.
     */
    private function getAdminProfileKey(): string
    {
        $profileKey = session('admin_profile_id');

        if ($profileKey && AdminProfile::where('user_id', $profileKey)->exists()) {
            return $profileKey;
        }

        $existingProfile = AdminProfile::orderByDesc('updated_at')->orderByDesc('id')->first();
        $profileKey = $existingProfile?->user_id ?? 'admin-profile';

        session(['admin_profile_id' => $profileKey]);

        return $profileKey;
    }

    /**
     * Get the authenticated user from database
     */
    private function getAuthenticatedUser()
    {
        $adminUser = $this->getAdminUser();
        return User::where('email', $adminUser['email'])->first();
    }

    /**
     * Get the profile for the current admin user.
     *
     * The app uses session-based admin auth, so keep the existing profile row
     * when the email changes instead of creating a duplicate record.
     */
    private function getAdminProfile(): AdminProfile
    {
        return AdminProfile::firstOrCreate([
            'user_id' => $this->getAdminProfileKey(),
        ]);
    }

    /**
     * Display the profile page
     */
    public function index()
    {
        $dbUser = $this->getAuthenticatedUser();
        $sessionUser = $this->getAdminUser();
        $profile = $this->getAdminProfile();

        $user = $dbUser ?: (object) [
            'id' => $this->getAdminUserId(),
            'name' => $sessionUser['name'],
            'email' => $sessionUser['email'],
            'full_name' => null,
            'phone' => null,
            'birth_date' => null,
            'gender' => null,
            'bio' => null,
        ];

        $user->full_name = $user->full_name ?: $profile->full_name;
        $user->phone = $user->phone ?: $profile->phone;
        $user->birth_date = $user->birth_date ?: $profile->birth_date;
        $user->gender = $user->gender ?: $profile->gender;
        $user->bio = $user->bio ?: $profile->bio;

        return view('admin.profile.index', compact('user', 'profile'));
    }

    /**
     * Update the profile
     */
    public function update(Request $request)
    {
        $adminUser = $this->getAdminUser();
        $profile = $this->getAdminProfile();
        $dbUser = $this->getAuthenticatedUser();

        $validated = $request->validate([
            // User fields
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $dbUser?->id,
            'full_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'birth_date' => 'nullable|date|before:today',
            'gender' => 'nullable|in:male,female,other',
            'bio' => 'nullable|string|max:1000',

            'avatar' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048|dimensions:min_width=100,min_height=100,max_width=2000,max_height=2000',
        ], [
            'email.unique' => 'The email address is already in use by another account.',
            'avatar.image' => 'The profile picture must be a valid image (PNG, JPG, JPEG, or WebP).',
            'avatar.mimes' => 'The profile picture must be a file of type: PNG, JPG, JPEG, or WebP.',
            'avatar.max' => 'The profile picture must not be larger than 2MB.',
            'avatar.dimensions' => 'The profile picture dimensions must be between 100x100 and 2000x2000 pixels.',
            'avatar.min_width' => 'The profile picture must be at least 100 pixels wide.',
            'avatar.min_height' => 'The profile picture must be at least 100 pixels tall.',
        ]);

        // Update database user if exists
        if ($dbUser) {
            $dbUser->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'full_name' => $validated['full_name'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'birth_date' => $validated['birth_date'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'bio' => $validated['bio'] ?? null,
            ]);
        }

        $profileData = [];

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            \App\Helpers\FileUploadHelper::delete($profile->avatar);
            $profileData['avatar'] = \App\Helpers\FileUploadHelper::upload($request->file('avatar'), 'profiles/avatars');
        }

        // Update profile
        $profile->fill($profileData);
        $profile->save();

        // Update session user info after database writes succeed
        $adminUser['name'] = $validated['name'];
        $adminUser['email'] = $validated['email'];
        $adminUser['full_name'] = $validated['full_name'] ?? null;
        $adminUser['phone'] = $validated['phone'] ?? null;
        $adminUser['birth_date'] = $validated['birth_date'] ?? null;
        $adminUser['gender'] = $validated['gender'] ?? null;
        $adminUser['bio'] = $validated['bio'] ?? null;
        session(['admin_user' => $adminUser]);

        return redirect()->route('admin.profile.index')
            ->with('success', 'Profile updated successfully!');
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required|string',
            'new_password' => ['required', 'string', 'min:8', 'confirmed', Password::defaults()],
        ], [
            'current_password.required' => 'Current password is required.',
            'new_password.required' => 'New password is required.',
            'new_password.min' => 'New password must be at least 8 characters.',
            'new_password.confirmed' => 'New password confirmation does not match.',
        ]);

        $dbUser = $this->getAuthenticatedUser();
        
        if (!$dbUser) {
            return redirect()->route('admin.profile.index')
                ->with('error', 'User not found in database.');
        }

        // Verify current password
        if (!Hash::check($validated['current_password'], $dbUser->password)) {
            return redirect()->route('admin.profile.index')
                ->with('error', 'Current password is incorrect.');
        }

        // Update password
        $dbUser->update([
            'password' => Hash::make($validated['new_password']),
        ]);

        return redirect()->route('admin.profile.index')
            ->with('success', 'Password updated successfully!');
    }

    /**
     * Delete avatar
     */
    public function deleteAvatar()
    {
        $profile = $this->getAdminProfile();

        \App\Helpers\FileUploadHelper::delete($profile->avatar);
        $profile->avatar = null;
        $profile->save();

        return response()->json(['success' => true]);
    }
}
