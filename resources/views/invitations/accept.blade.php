@extends('layouts.app')

@section('content')
<div style="max-width:400px;margin:60px auto;">
    <div class="card">
        <h1>Accept Invitation</h1>
        <p style="color:#555;font-size:14px;">
            You have been invited as <strong>{{ ucfirst($invitation->role) }}</strong>
            at <strong>{{ $invitation->company->name }}</strong>.<br>
            Email: {{ $invitation->email }}
        </p>
        <form method="POST" action="{{ route('invitations.accept', $token) }}">
            @csrf
            <div>
                <label for="name">Your Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                @error('name') <p class="error-msg">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div>
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;">Create Account</button>
        </form>
    </div>
</div>
@endsection
