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
            'userprofile' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $user->name = $validatedData['name'];
        $user->email = $validatedData['email'];

        if ($request->hasFile('userprofile')) {
            // Delete the old profile photo if it exists
            if ($user->userprofile) {
                Storage::disk('public')->delete($user->userprofile);
            }
            $photoPath = $request->file('userprofile')->store('userprofiles', 'public');
            $user->userprofile = $photoPath;
        }

        // $user->save();

        return view('dashboard', ['user' => $user]);
    }
}
