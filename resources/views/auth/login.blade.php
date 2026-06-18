@extends('layouts.app')

@section('content')
<div style="max-width:400px;margin:60px auto;">
    <div class="card">
        <h1>Sign In</h1>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
                @error('email') <p class="error-msg">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div style="margin-bottom:16px;">
                <label style="display:inline;font-weight:normal;">
                    <input type="checkbox" name="remember" style="width:auto;margin:0 4px 0 0;">
                    Remember me
                </label>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;">Sign In</button>
        </form>
    </div>
    <p style="text-align:center;font-size:13px;color:#666;">
        Demo accounts: superadmin@example.com / admin@acme.com / sales@acme.com / member@acme.com / manager@acme.com<br>
        Password: <strong>password</strong>
    </p>
</div>
@endsection
