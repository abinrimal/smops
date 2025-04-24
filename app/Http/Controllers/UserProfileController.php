<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use App\Http\Requests\UpdateUserProfileRequest;
use App\Models\UserProfile;



class UserProfileController extends Controller
{
    
    //Show User Profile
    public function show(){

        $userProfile = Auth::user()->profile;
        return view('profile.show', compact('userProfile'));
    }

    Public function edit(){

        $profile = Auth::user()->profile;

        if (!$profile) {
            return redirect()->route('profile.create')->with('error', 'Profile not found. Please create one.');
        }

        return view('profile.edit', compact('profile'));
    }

    public function update(UpdateUserProfileRequest $request)
    {

        $profile = Auth::user()->profile;

        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('logos', 'public');
            $data['logo'] = $logoPath; 
        }

        $profile->update($data);

        return redirect()->route('profile.show')->with('success', 'Profile updated successfully!');
    }
}
