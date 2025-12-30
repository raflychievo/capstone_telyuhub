<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class ProfileController extends Controller
{
    /**
     * Show the profile page
     */
    public function index()
    {
        return view('users.profile', [
            'user' => Auth::user(),
        ]);
    }

    /**
     * Update the profile info
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'              => 'nullable|string|max:255',
            'profile_picture'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'current_password'  => 'nullable|required_with:new_password',
            'new_password'      => 'nullable|min:6|confirmed',
        ]);

        if ($request->filled('name')) {
            $user->name = $request->name;
        }

        if ($request->hasFile('profile_picture')) {

            // remove old file (optional)
            if ($user->profile_picture && \Storage::disk('public')->exists($user->profile_picture)) {
                \Storage::disk('public')->delete($user->profile_picture);
            }

            // upload new one
            $path = $request->file('profile_picture')->store('profile_pictures', 'public');
            $user->profile_picture = $path;
        }

        if ($request->filled('new_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors([
                    'current_password' => 'Current password is incorrect.',
                ]);
            }

            $user->password = Hash::make($request->new_password);
        }

        $user->save();

        return redirect()->route('users.main')->with('success', 'Profile updated successfully!');
    }

}
