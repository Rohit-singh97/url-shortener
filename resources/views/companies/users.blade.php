@extends('layouts.app')

@section('content')
<h1>Users — {{ $company->name }}</h1>
<div class="card">
    @if($users->isEmpty())
        <p style="color:#666;text-align:center;">No users in this company.</p>
    @else
    <table>
        <thead>
            <tr><th>Name</th><th>Email</th><th>Role</th><th>Joined</th></tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td><span class="badge badge-{{ $user->role }}">{{ $user->role }}</span></td>
                <td>{{ $user->created_at->format('Y-m-d') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>
<a href="{{ route('companies.index') }}" class="btn btn-primary">Back to Companies</a>
@endsection
