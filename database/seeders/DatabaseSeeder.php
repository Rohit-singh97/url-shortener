<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $superadminExists = DB::selectOne('SELECT id FROM users WHERE email = ?', ['superadmin@example.com']);

        if (!$superadminExists) {
            DB::statement(
                'INSERT INTO users (name, email, password, role, company_id, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?)',
                [
                    'Super Admin',
                    'superadmin@example.com',
                    Hash::make('password'),
                    'superadmin',
                    null,
                    now(),
                    now(),
                ]
            );
        }

        $companyExists = DB::selectOne('SELECT id FROM companies WHERE name = ?', ['Acme Corp']);

        if (!$companyExists) {
            DB::statement(
                'INSERT INTO companies (name, created_at, updated_at) VALUES (?, ?, ?)',
                ['Acme Corp', now(), now()]
            );

            $company = DB::selectOne('SELECT id FROM companies WHERE name = ?', ['Acme Corp']);

            DB::statement(
                'INSERT INTO users (name, email, password, role, company_id, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?)',
                ['Admin User', 'admin@acme.com', Hash::make('password'), 'admin', $company->id, now(), now()]
            );

            DB::statement(
                'INSERT INTO users (name, email, password, role, company_id, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?)',
                ['Sales User', 'sales@acme.com', Hash::make('password'), 'sales', $company->id, now(), now()]
            );

            DB::statement(
                'INSERT INTO users (name, email, password, role, company_id, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?)',
                ['Member User', 'member@acme.com', Hash::make('password'), 'member', $company->id, now(), now()]
            );

            DB::statement(
                'INSERT INTO users (name, email, password, role, company_id, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?)',
                ['Manager User', 'manager@acme.com', Hash::make('password'), 'manager', $company->id, now(), now()]
            );
        }
    }
}
