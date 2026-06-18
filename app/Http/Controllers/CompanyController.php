<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompanyController extends Controller
{
    public function index()
    {
        $this->authoriseSuperAdmin();
        $companies = Company::withCount(['users', 'shortUrls'])->get();
        return view('companies.index', compact('companies'));
    }

    public function create()
    {
        $this->authoriseSuperAdmin();
        return view('companies.create');
    }

    public function store(Request $request)
    {
        $this->authoriseSuperAdmin();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        Company::create($data);

        return redirect()->route('companies.index')->with('success', 'Company created successfully.');
    }

    public function users(Company $company)
    {
        $this->authoriseSuperAdmin();
        $users = $company->users()->get();
        return view('companies.users', compact('company', 'users'));
    }

    private function authoriseSuperAdmin(): void
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Only SuperAdmin can manage companies.');
        }
    }
}
