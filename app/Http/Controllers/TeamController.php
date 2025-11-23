<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\TeamInvitation;
use App\Jobs\SendInvitationEmail;

class TeamController extends Controller
{
    /**
     * Show the team members page
     */
    public function index()
    {
        $user = Auth::user();

        // Get or create team for the user
        $team = $user->ownedTeam()->with('members')->first();

        if (!$team) {
            $team = Team::create([
                'owner_id' => $user->id,
                'name' => $user->name . "'s Team",
            ]);

            // Add owner as admin member
            $team->members()->attach($user->id, [
                'role' => 'admin',
                'status' => 'active',
            ]);
        }

        $invitations = \App\Models\TeamInvitation::where('team_id', $team->id)->get();

        return view('profile.team', compact('team', 'invitations'));
    }

    /**
     * Invite a new team member
     */
    public function invite(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
            'role' => ['required', 'in:viewer,editor,admin'],
        ]);

        $user = Auth::user();
        $team = $user->ownedTeam;

        // In a real app, you would send an email invitation
        // For now, we'll just create a pending member if the user exists
        $invitedUser = User::where('email', $validated['email'])->first();

        if ($invitedUser) {
            $team->members()->syncWithoutDetaching([
                $invitedUser->id => [
                    'role' => $validated['role'],
                    'status' => 'pending',
                ]
            ]);

            // Send email to existing user
            $inviteUrl = route('login');
            SendInvitationEmail::dispatch($validated['email'], $team->name, $inviteUrl);
        } else {
            // Create invitation for non-existent user
            $token = Str::random(32);
            TeamInvitation::create([
                'team_id' => $team->id,
                'email' => $validated['email'],
                'role' => $validated['role'],
                'token' => $token,
                'status' => 'pending',
            ]);

            // Send email with registration link containing token
            // For now, just point to register page. In real app, this would be a signed route.
            $inviteUrl = route('register', ['invitation' => $token]);
            SendInvitationEmail::dispatch($validated['email'], $team->name, $inviteUrl);
        }

        return redirect()->route('profile.team')->with('success', 'Invitation sent successfully!');
    }

    /**
     * Update a team member's role
     */
    public function update(Request $request, $memberId)
    {
        $validated = $request->validate([
            'role' => ['required', 'in:viewer,editor,admin'],
        ]);

        $user = Auth::user();
        $team = $user->ownedTeam;

        $team->members()->updateExistingPivot($memberId, [
            'role' => $validated['role'],
        ]);

        return redirect()->route('profile.team')->with('success', 'Member role updated successfully!');
    }

    /**
     * Remove a team member
     */
    public function destroy($memberId)
    {
        $user = Auth::user();
        $team = $user->ownedTeam;

        // Don't allow removing the owner
        if ($memberId != $user->id) {
            $team->members()->detach($memberId);
        }

        return redirect()->route('profile.team')->with('success', 'Member removed successfully!');
    }
    /**
     * Update a team invitation
     */
    public function updateInvitation(Request $request, $invitationId)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'role' => ['required', 'in:viewer,editor,admin'],
        ]);

        $user = Auth::user();
        $team = $user->ownedTeam;

        $invitation = TeamInvitation::where('team_id', $team->id)->findOrFail($invitationId);

        $invitation->update([
            'email' => $validated['email'],
            'role' => $validated['role'],
        ]);

        // Resend email if email changed
        if ($invitation->wasChanged('email')) {
            // Send email with registration link containing token
            $inviteUrl = route('register', ['invitation' => $invitation->token]);
            SendInvitationEmail::dispatch($validated['email'], $team->name, $inviteUrl);
        }

        return redirect()->route('profile.team')->with('success', 'Invitation updated successfully!');
    }

    /**
     * Cancel a team invitation
     */
    public function destroyInvitation($invitationId)
    {
        $user = Auth::user();
        $team = $user->ownedTeam;

        $invitation = TeamInvitation::where('team_id', $team->id)->findOrFail($invitationId);
        $invitation->delete();

        return redirect()->route('profile.team')->with('success', 'Invitation cancelled successfully!');
    }
}
