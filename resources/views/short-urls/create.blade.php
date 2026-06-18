@extends('layouts.app')

@section('content')
<h1>Create Short URL</h1>
<div class="card" style="max-width:560px;">
    <form method="POST" action="{{ route('short-urls.store') }}">
        @csrf
        <div>
            <label for="original_url">Original URL</label>
            <input type="url" id="original_url" name="original_url"
                   value="{{ old('original_url') }}"
                   placeholder="https://example.com/very/long/url"
                   required>
            @error('original_url') <p class="error-msg">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="btn btn-primary">Shorten URL</button>
        <a href="{{ route('short-urls.index') }}" class="btn" style="background:#eee;color:#333;margin-left:8px;">Cancel</a>
    </form>
</div>
@endsection
