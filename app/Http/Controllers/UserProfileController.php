<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\UpdateUserProfileRequest;
use App\Models\UserProfile;


class UserProfileController extends Controller
{

    public function setup()
    {
        if (Auth::user()->onboarding_completed_at) {
            return redirect()->route('dashboard.index');
        }

        return view('profile.setup', [
            'profile' => Auth::user()->profile,
        ]);
    }

    public function completeSetup(UpdateUserProfileRequest $request)
    {
        $user = Auth::user();

        if ($user->onboarding_completed_at) {
            return redirect()->route('dashboard.index');
        }

        DB::transaction(function () use ($request, $user) {
            $profile = $user->profile ?: UserProfile::firstOrCreate(['user_id' => $user->id]);
            $data = $request->validated();

            if ($request->hasFile('logo')) {
                $data['logo'] = $request->file('logo')->store('logos', 'public');
            }

            $profile->update($data);
            $user->update(['onboarding_completed_at' => now()]);
        });

        return redirect()->route('dashboard.index')->with('status', 'Your business profile is ready.');
    }
    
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
