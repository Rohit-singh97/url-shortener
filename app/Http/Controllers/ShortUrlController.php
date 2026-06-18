<?php

namespace App\Http\Controllers;

use App\Models\ShortUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ShortUrlController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (!$user->canViewShortUrls()) {
            abort(403, 'You are not authorised to view short URLs.');
        }

        if ($user->isAdmin()) {
            $shortUrls = ShortUrl::with('user')
                ->where('company_id', $user->company_id)
                ->latest()
                ->get();
        } elseif ($user->isMember()) {
            $shortUrls = ShortUrl::with('user')
                ->where('user_id', $user->id)
                ->latest()
                ->get();
        } else {
            $shortUrls = ShortUrl::with('user')
                ->where('user_id', $user->id)
                ->latest()
                ->get();
        }

        return view('short-urls.index', compact('shortUrls', 'user'));
    }

    public function create()
    {
        $user = Auth::user();

        if (!$user->canCreateShortUrl()) {
            abort(403, 'You are not authorised to create short URLs.');
        }

        return view('short-urls.create', compact('user'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        if (!$user->canCreateShortUrl()) {
            abort(403, 'You are not authorised to create short URLs.');
        }

        $data = $request->validate([
            'original_url' => ['required', 'url', 'max:2048'],
        ]);

        $shortCode = $this->generateUniqueCode();

        ShortUrl::create([
            'original_url' => $data['original_url'],
            'short_code'   => $shortCode,
            'user_id'      => $user->id,
            'company_id'   => $user->company_id,
        ]);

        return redirect()->route('short-urls.index')
            ->with('success', "Short URL created: {$shortCode}");
    }

    public function redirect(string $code)
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->withErrors(['auth' => 'You must be logged in to use short URLs.']);
        }

        $shortUrl = ShortUrl::where('short_code', $code)->firstOrFail();

        return redirect()->away($shortUrl->original_url);
    }

    private function generateUniqueCode(): string
    {
        do {
            $code = Str::random(6);
        } while (ShortUrl::where('short_code', $code)->exists());

        return $code;
    }
}
