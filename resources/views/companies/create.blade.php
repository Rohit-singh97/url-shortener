@extends('layouts.app')

@section('content')
<h1>Create Company</h1>
<div class="card" style="max-width:500px;">
    <form method="POST" action="{{ route('companies.store') }}">
        @csrf
        <div>
            <label for="name">Company Name</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            @error('name') <p class="error-msg">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="btn btn-primary">Create Company</button>
        <a href="{{ route('companies.index') }}" class="btn" style="background:#eee;color:#333;margin-left:8px;">Cancel</a>
    </form>
</div>
@endsection
