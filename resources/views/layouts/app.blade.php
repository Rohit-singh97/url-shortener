<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'URL Shortener') }}</title>
    <style>
        body { font-family: sans-serif; margin: 0; background: #f5f5f5; }
        header { background: #1a1a2e; color: white; padding: 12px 24px; display: flex; justify-content: space-between; align-items: center; }
        header a { color: #e0e0e0; text-decoration: none; margin-left: 16px; }
        header a:hover { color: white; }
        nav { display: flex; align-items: center; gap: 4px; }
        .container { max-width: 960px; margin: 32px auto; padding: 0 16px; }
        .card { background: white; border-radius: 6px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .btn { display: inline-block; padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; font-size: 14px; }
        .btn-primary { background: #1a1a2e; color: white; }
        .btn-danger { background: #c0392b; color: white; }
        .btn-sm { padding: 4px 10px; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 10px 12px; border-bottom: 1px solid #eee; font-size: 14px; }
        th { background: #f8f8f8; font-weight: 600; }
        .alert { padding: 12px 16px; border-radius: 4px; margin-bottom: 16px; font-size: 14px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 12px; font-size: 12px; font-weight: 600; text-transform: uppercase; }
        .badge-superadmin { background: #6c5ce7; color: white; }
        .badge-admin { background: #0984e3; color: white; }
        .badge-member { background: #00b894; color: white; }
        .badge-sales { background: #fdcb6e; color: #333; }
        .badge-manager { background: #e17055; color: white; }
        label { display: block; margin-bottom: 4px; font-size: 14px; font-weight: 500; }
        input, select { width: 100%; padding: 8px 12px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; box-sizing: border-box; margin-bottom: 12px; }
        .error-msg { color: #c0392b; font-size: 13px; margin-top: -8px; margin-bottom: 8px; }
        h1 { margin-top: 0; font-size: 22px; }
        h2 { font-size: 18px; }
        .stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 16px; }
        .stat-card { background: white; border-radius: 6px; padding: 20px; text-align: center; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .stat-card .number { font-size: 36px; font-weight: bold; color: #1a1a2e; }
        .stat-card .label { font-size: 13px; color: #666; margin-top: 4px; }
    </style>
</head>
<body>
<header>
    <a href="{{ route('dashboard') }}" style="color:white;font-size:18px;font-weight:bold;">URL Shortener</a>
    @auth
    <nav>
        @if(auth()->user()->isSuperAdmin())
            <a href="{{ route('companies.index') }}">Companies</a>
        @endif
        @if(auth()->user()->canViewShortUrls())
            <a href="{{ route('short-urls.index') }}">Short URLs</a>
        @endif
        @if(auth()->user()->canCreateShortUrl())
            <a href="{{ route('short-urls.create') }}">+ New URL</a>
        @endif
        @if(in_array(auth()->user()->role, ['superadmin','admin']))
            <a href="{{ route('invitations.create') }}">Invite User</a>
        @endif
        <span style="margin-left:16px;color:#aaa;font-size:13px;">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
        <form action="{{ route('logout') }}" method="POST" style="display:inline;margin-left:12px;">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm">Logout</button>
        </form>
    </nav>
    @endauth
</header>
<div class="container">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-error">
            <ul style="margin:0;padding-left:16px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @yield('content')
</div>
</body>
</html>
