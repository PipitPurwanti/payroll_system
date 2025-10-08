<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class ProfileController extends Controller
{
    public function show() 
    {
        $user = Auth::user();
        return view('auth.profile', ['user' => $user]);
    }
    
    // Show the profile update form
    public function edit()
    {
        $user = Auth::user(); // Get the authenticated user

        if (!$user) {
            return redirect()->route('login'); // Redirect to login if user is not authenticated
        }
        return view('auth.updateProfile', compact('user')); // Pass the user to the view
    }

    // Handle the profile update
    public function update(Request $request)
    {
        $user = Auth::user();
        
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'userProfile' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Update user details
        $user->name = $validatedData['name'];
        $user->email = $validatedData['email'];

        // Handle profile photo upload
        if ($request->hasFile('userProfile')) {
            // Delete the old profile photo if it exists
            if ($user->userProfile) {
                Storage::delete('public/userprofiles/'. $user->userProfile);
            }

            // Store the new profile photo
            $imageName = time() . '_' . $request->file('userProfile')->getClientOriginalName(); // Add timestamp
            $request->file('userProfile')->storeAs('public/userprofiles', $imageName);
            $user->userProfile = $imageName; // Update userProfile field
        }

        // Save the user
        $user->save();

        return redirect()->route('dashboard')->with('success', 'Profile updated successfully'); // Redirect to dashboard
    }
}