<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        return view('auth.account', [
            'user'  => $user,
            'orders' => $user ? $user->orders()->orderByDesc('created_at')->take(20)->get() : null,
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = auth()->user();

        if (! $user) {
            return redirect()->route('login')->with('auth_ok', 'Please sign in to update your profile.');
        }

        $validated = $request->validate([
            'name'  => 'required|string|max:120',
            'email' => 'required|email|max:190|unique:users,email,'.$user->id,
            'phone' => 'nullable|string|max:30',
        ]);

        $user->update($validated);

        return back()->with('auth_ok', 'Profile updated.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $user = auth()->user();

        if (! $user) {
            return redirect()->route('login')->with('auth_ok', 'Please sign in to change your password.');
        }

        $request->validate([
            'current_password' => 'required|string',
            'password'         => 'required|string|min:8|confirmed',
        ]);

        if (! Hash::check($request->input('current_password'), $user->password)) {
            return back()->withErrors(['current_password' => 'Your current password is incorrect.']);
        }

        $user->update(['password' => Hash::make($request->input('password'))]);

        return back()->with('auth_ok', 'Password changed.');
    }
}
