@extends('layouts.app')

@section('content')
<h1>Dashboard</h1>

<div class="stat-grid" style="margin-bottom:24px;">
    @if(isset($stats['companies']))
    <div class="stat-card">
        <div class="number">{{ $stats['companies'] }}</div>
        <div class="label">Companies</div>
    </div>
    @endif
    @if(isset($stats['users']))
    <div class="stat-card">
        <div class="number">{{ $stats['users'] }}</div>
        <div class="label">Users</div>
    </div>
    @endif
    @if(isset($stats['short_urls']))
    <div class="stat-card">
        <div class="number">{{ $stats['short_urls'] }}</div>
        <div class="label">Short URLs</div>
    </div>
    @endif
</div>

<div class="card">
    <h2 style="margin-top:0;">Welcome, {{ $user->name }}</h2>
    <p style="margin:0;color:#555;">
        Role: <span class="badge badge-{{ $user->role }}">{{ $user->role }}</span>
        @if($user->company)
            &nbsp;&bull;&nbsp; Company: <strong>{{ $user->company->name }}</strong>
        @endif
    </p>

    <div style="margin-top:20px;display:flex;gap:12px;flex-wrap:wrap;">
        @if($user->isSuperAdmin())
            <a href="{{ route('companies.index') }}" class="btn btn-primary">Manage Companies</a>
            <a href="{{ route('invitations.create') }}" class="btn btn-primary">Invite Admin</a>
        @elseif($user->isAdmin())
            <a href="{{ route('invitations.create') }}" class="btn btn-primary">Invite Team Member</a>
            <a href="{{ route('short-urls.index') }}" class="btn btn-primary">View Company URLs</a>
        @elseif($user->canCreateShortUrl())
            <a href="{{ route('short-urls.create') }}" class="btn btn-primary">Create Short URL</a>
            <a href="{{ route('short-urls.index') }}" class="btn btn-primary">My Short URLs</a>
        @elseif($user->isMember())
            <a href="{{ route('short-urls.index') }}" class="btn btn-primary">My Short URLs</a>
        @endif
    </div>
</div>

@if($user->isSuperAdmin() && $companies->count())
<div class="card">
    <h2 style="margin-top:0;">Companies</h2>
    <table>
        <thead>
            <tr><th>Name</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @foreach($companies as $company)
            <tr>
                <td>{{ $company->name }}</td>
                <td><a href="{{ route('companies.users', $company) }}" class="btn btn-primary btn-sm">View Users</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif
@endsection
