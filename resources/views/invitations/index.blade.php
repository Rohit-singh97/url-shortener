@extends('layouts.app')
@section('content')
<h1>Invitations</h1>

<div class="card">
    @if($invitations->isEmpty())
        <p>No invitations found.</p>
    @else
        <table class="table">
            <thead>
                <tr>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Token</th>
                    <th>Status</th>
                    <th>Expires At</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invitations as $invitation)
                <tr>
                    <td>{{ $invitation->email }}</td>
                    <td>{{ ucfirst($invitation->role) }}</td>
                    <td>{{ $invitation->token }}</td>
                    <td>
                        @if($invitation->accepted_at)
                            Accepted
                        @else
                            Pending
                        @endif
                    </td>
                    <td>{{ $invitation->expires_at }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

<a href="{{ route('invitations.create') }}" class="btn btn-primary">
    New Invitation
</a>
@endsection