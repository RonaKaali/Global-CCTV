<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends \App\Http\Controllers\Controller
{
    public function showLoginForm()
    {
        $settings = Setting::allSettings();
        return view('admin.auth.login', compact('settings'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $credentials['email'])->where('is_admin', true)->first();

        if ($user && Hash::check($credentials['password'], $user->password)) {
            session()->regenerate();
            session(['admin_logged_in' => true]);
            session(['admin_user' => [
                'name' => $user->name,
                'email' => $user->email,
                'full_name' => $user->full_name,
                'phone' => $user->phone,
                'birth_date' => $user->birth_date,
                'gender' => $user->gender,
                'bio' => $user->bio,
            ]]);
            session(['admin_profile_id' => session('admin_profile_id') ?: 'admin-profile']);

            return redirect()->intended(route('admin.dashboard'))->with('success', 'Login successful! Welcome back.');
        }

        return back()->withErrors(['email' => __('messages.invalid_credentials') ?? 'The provided credentials do not match our records.'])->withInput();
    }

    public function logout()
    {
        session()->forget('admin_logged_in');
        session()->forget('admin_user');
        session()->forget('admin_profile_id');
        return redirect()->route('admin.login')->with('success', 'You have been logged out successfully.');
    }
}
