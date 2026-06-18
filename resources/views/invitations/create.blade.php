@extends('layouts.app')

@section('content')
<h1>Invite User</h1>
<div class="card" style="max-width:500px;">
    <form method="POST" action="{{ route('invitations.store') }}">
        @csrf
        <div>
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            @error('email') <p class="error-msg">{{ $message }}</p> @enderror
        </div>
        @if($user->isSuperAdmin())
        <div>
            <label for="company_id">Company</label>
            <select id="company_id" name="company_id" required>
                <option value="">— Select Company —</option>
                @foreach($companies as $company)
                    <option value="{{ $company->id }}" {{ old('company_id') == $company->id ? 'selected' : '' }}>
                        {{ $company->name }}
                    </option>
                @endforeach
            </select>
            @error('company_id') <p class="error-msg">{{ $message }}</p> @enderror
        </div>
        @endif
        <div>
            <label for="role">Role</label>
            <select id="role" name="role" required>
                <option value="">— Select Role —</option>
                @foreach($allowedRoles as $role)
                    <option value="{{ $role }}" {{ old('role') === $role ? 'selected' : '' }}>
                        {{ ucfirst($role) }}
                    </option>
                @endforeach
            </select>
            @error('role') <p class="error-msg">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="btn btn-primary">Send Invitation</button>
        <a href="{{ route('dashboard') }}" class="btn" style="background:#eee;color:#333;margin-left:8px;">Cancel</a>
    </form>
</div>
<div class="card" style="max-width:500px;margin-top:0;">
    <h2 style="margin-top:0;font-size:14px;color:#555;">Invitation Rules</h2>
    @if($user->isSuperAdmin())
        <p style="font-size:13px;color:#666;margin:0;">SuperAdmin can invite: Admin, Sales, Manager, Member into any existing company.</p>
    @elseif($user->isAdmin())
        <p style="font-size:13px;color:#666;margin:0;">Admin can invite: Sales, Manager into their own company.</p>
    @endif
</div>
@endsection
