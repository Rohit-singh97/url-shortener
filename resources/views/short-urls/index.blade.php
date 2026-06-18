@extends('layouts.app')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
    <h1 style="margin:0;">
        @if($user->isAdmin()) Company Short URLs
        @elseif($user->isMember()) My Short URLs
        @else My Short URLs
        @endif
    </h1>
    @if($user->canCreateShortUrl())
        <a href="{{ route('short-urls.create') }}" class="btn btn-primary">+ New Short URL</a>
    @endif
</div>

<div class="card">
    @if($shortUrls->isEmpty())
        <p style="text-align:center;color:#666;">No short URLs found.</p>
    @else
    <table>
        <thead>
            <tr>
                <th>Short Code</th>
                <th>Original URL</th>
                <th>Created By</th>
                <th>Created</th>
                <th>Link</th>
            </tr>
        </thead>
        <tbody>
            @foreach($shortUrls as $url)
            <tr>
                <td><code>{{ $url->short_code }}</code></td>
                <td style="max-width:300px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                    <a href="{{ $url->original_url }}" target="_blank" title="{{ $url->original_url }}">{{ $url->original_url }}</a>
                </td>
                <td>{{ $url->user->name }}</td>
                <td>{{ $url->created_at->format('Y-m-d H:i') }}</td>
                <td>
                    <a href="{{ route('short-urls.redirect', $url->short_code) }}" class="btn btn-primary btn-sm">Use</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>

<div class="card" style="font-size:13px;color:#666;">
    <strong>Note:</strong> Short URLs require authentication to resolve. They are not publicly accessible.
</div>
@endsection
