<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Invitation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class InvitationController extends Controller
{
    public function create()
    {
        $user      = Auth::user();
        $companies = $user->isSuperAdmin() ? Company::all() : collect([$user->company]);

        $allowedRoles = $this->getAllowedRoles($user);

        return view('invitations.create', compact('user', 'companies', 'allowedRoles'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $allowedRoles = $this->getAllowedRoles($user);

        $rules = [
            'email' => ['required', 'email'],
            'role'  => ['required', 'in:' . implode(',', $allowedRoles)],
        ];

        if ($user->isSuperAdmin()) {
            $rules['company_id'] = ['required', 'exists:companies,id'];
        }

        $data = $request->validate($rules);

        $companyId = $user->isSuperAdmin() ? $data['company_id'] : $user->company_id;

        $invitation = Invitation::create([
            'email'      => $data['email'],
            'role'       => $data['role'],
            'company_id' => $companyId,
            'invited_by' => $user->id,
            'token'      => Str::random(32),
            'expires_at' => now()->addDays(7),
        ]);

        return redirect()->route('invitations.create')
            ->with('success', "Invitation sent to {$invitation->email} (token: {$invitation->token})");
    }

    public function accept(Request $request, string $token)
    {
        $invitation = Invitation::where('token', $token)
            ->whereNull('accepted_at')
            ->firstOrFail();

        if ($invitation->isExpired()) {
            return redirect()->route('login')->withErrors(['token' => 'This invitation has expired.']);
        }

        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $userExists = User::where('email', $invitation->email)->exists();
        if ($userExists) {
            return redirect()->route('login')->withErrors(['email' => 'An account with this email already exists.']);
        }

        User::create([
            'name'       => $request->name,
            'email'      => $invitation->email,
            'password'   => $request->password,
            'role'       => $invitation->role,
            'company_id' => $invitation->company_id,
        ]);

        $invitation->update(['accepted_at' => now()]);

        return redirect()->route('login')->with('success', 'Account created successfully. Please log in.');
    }

    public function showAcceptForm(string $token)
    {
        $invitation = Invitation::where('token', $token)
            ->whereNull('accepted_at')
            ->firstOrFail();

        if ($invitation->isExpired()) {
            return redirect()->route('login')->withErrors(['token' => 'This invitation has expired.']);
        }

        return view('invitations.accept', compact('invitation', 'token'));
    }

    private function getAllowedRoles(User $user): array
    {
        if ($user->isSuperAdmin()) {
            return [User::ROLE_ADMIN, User::ROLE_SALES, User::ROLE_MANAGER, User::ROLE_MEMBER];
        }

        if ($user->isAdmin()) {
            return [User::ROLE_SALES, User::ROLE_MANAGER];
        }

        return [];
    }

    public function index()
 {
    $invitations = Invitation::latest()->get();

    return view('invitations.index', compact('invitations'));
 } 
}
