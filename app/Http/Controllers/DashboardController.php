<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\ShortUrl;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $stats = [];

        if ($user->isSuperAdmin()) {
            $stats['companies']  = Company::count();
            $stats['users']      = User::where('role', '!=', 'superadmin')->count();
            $stats['short_urls'] = ShortUrl::count();
        } elseif ($user->isAdmin()) {
            $stats['users']      = User::where('company_id', $user->company_id)->count();
            $stats['short_urls'] = ShortUrl::where('company_id', $user->company_id)->count();
        } else {
            $stats['short_urls'] = ShortUrl::where('user_id', $user->id)->count();
        }

        $companies = $user->isSuperAdmin() ? Company::all() : collect();

        return view('dashboard', compact('user', 'stats', 'companies'));
    }
}
