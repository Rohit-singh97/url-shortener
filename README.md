# URL Shortener — Laravel 11

A URL shortening service built with PHP Laravel 11 and SQLite. Features role-based access control, company management, user invitations, and authenticated-only short URL resolution.

## Requirements

- PHP 8.2+
- Composer 2.x
- SQLite (included with PHP)

## Setup

```bash
# 1. Navigate to the project directory
cd url-shortener

# 2. Install PHP dependencies
composer install

# 3. Copy environment file (if not already present)
cp .env.example .env

# 4. Generate application key
php artisan key:generate

# 5. Run database migrations
php artisan migrate

# 6. Seed the database (creates SuperAdmin + demo accounts)
php artisan db:seed

# 7. Start the development server
php artisan serve
```

The application will be available at `http://127.0.0.1:8000`.

## Demo Accounts

After seeding, the following accounts are available (all use password: `password`):

| Email | Role | Company |
|---|---|---|
| superadmin@example.com | SuperAdmin | — |
| admin@acme.com | Admin | Acme Corp |
| sales@acme.com | Sales | Acme Corp |
| member@acme.com | Member | Acme Corp |
| manager@acme.com | Manager | Acme Corp |

## Roles & Permissions

| Permission | SuperAdmin | Admin | Member | Sales | Manager |
|---|:---:|:---:|:---:|:---:|:---:|
| Create company | ✅ | ❌ | ❌ | ❌ | ❌ |
| Invite Admin | ✅ (existing co.) | ❌ | ❌ | ❌ | ❌ |
| Invite Sales/Manager | ✅ | ✅ | ❌ | ❌ | ❌ |
| Invite Member | ✅ | ❌ | ❌ | ❌ | ❌ |
| Create short URL | ❌ | ❌ | ❌ | ✅ | ✅ |
| View company URLs | ❌ | ✅ (own co.) | ❌ | ✅ (own) | ✅ (own) |
| View own URLs | ❌ | — | ✅ | ✅ | ✅ |
| Resolve short URL | Auth required | ✅ | ✅ | ✅ | ✅ |

## Key Design Decisions

- **Short URLs are not publicly resolvable**: visiting `/s/{code}` without being logged in redirects to the login page.
- **SuperAdmin is company-agnostic**: SuperAdmin has no `company_id` and cannot create or view short URLs.
- **Admin invites Sales/Manager only**: Admins cannot promote peers (no Admin invites) or add Members.
- **SuperAdmin creates companies and invites initial Admins** to populate each company.

## Running Tests

```bash
php artisan test
```

Or run specific test files:

```bash
php artisan test tests/Feature/ShortUrlTest.php
php artisan test tests/Feature/InvitationTest.php
```

## Architecture

```
app/
  Http/
    Controllers/
      AuthController.php          — Login / logout
      CompanyController.php       — Company CRUD (SuperAdmin only)
      DashboardController.php     — Dashboard stats
      InvitationController.php    — Invite users, accept invitations
      ShortUrlController.php      — Create, list, redirect short URLs
    Middleware/
      RoleMiddleware.php          — Gate access by role
  Models/
    Company.php
    Invitation.php
    ShortUrl.php
    User.php                      — Role constants + helper methods
database/
  migrations/                     — Schema definitions
  seeders/
    DatabaseSeeder.php            — SuperAdmin + demo data via raw SQL
routes/
  web.php                         — All application routes
tests/
  Feature/
    ShortUrlTest.php              — URL creation, visibility, redirect tests
    InvitationTest.php            — Invitation flow tests
```

## AI Tools Used

- **Replit Agent** — Used to scaffold the full Laravel application, generate migration files, write controller logic, create Blade views, and write PHPUnit feature tests.
