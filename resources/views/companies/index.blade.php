@extends('layouts.app')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
    <h1 style="margin:0;">Companies</h1>
    <a href="{{ route('companies.create') }}" class="btn btn-primary">+ New Company</a>
</div>

<div class="card">
    @if($companies->isEmpty())
        <p style="color:#666;text-align:center;">No companies yet.</p>
    @else
    <table>
        <thead>
            <tr><th>Name</th><th>Users</th><th>Short URLs</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @foreach($companies as $company)
            <tr>
                <td>{{ $company->name }}</td>
                <td>{{ $company->users_count }}</td>
                <td>{{ $company->short_urls_count }}</td>
                <td><a href="{{ route('companies.users', $company) }}" class="btn btn-primary btn-sm">Users</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>
@endsection
