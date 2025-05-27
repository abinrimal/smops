<?php

namespace App\Http\Controllers;

use App\Mail\NewTeamAccount;
use Illuminate\Http\Request;
use App\Models\Team;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class TeamController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (in_array($user->role, ['admin', 'account'])) {
            $teams = Team::with('users')->get();
        } else {
            $teams = $user->teams()->with('users')->get(); // for staff
        }

        return view('teams.index', compact('teams'));
    }

    public function create()
    {
        return view('teams.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        Team::create([
            'name' => $request->name,
            'owner_id' => auth()->id(),
        ]);

        return redirect()->route('teams.index')->with('success', 'Team created!');
    }

    public function show(Team $team)
    {
        $user = Auth::user();

        if ($user->role === 'staff' && !$team->users->contains($user)) {
            abort(403);
        }

        $users = $team->users;

        return view('teams.show', compact('team', 'users'));
    }


   public function addMember(Request $request, Team $team)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|exists:roles,name',
        ]);

        $this->authorize('update', $team); // Ensure admin has permission to add

        $user = \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $user->assignRole($request->role);  // Spatie role assignment

        $team->users()->attach($user->id);

        // Send credentials email
        Mail::to($user->email)->send(new NewTeamAccount($user, $request->password));

        return back()->with('success', 'Member added and email sent successfully.');
    }   
}
