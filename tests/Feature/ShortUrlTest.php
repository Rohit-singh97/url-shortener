<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\ShortUrl;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShortUrlTest extends TestCase
{
    use RefreshDatabase;

    private Company $company;
    private User $admin;
    private User $member;
    private User $sales;
    private User $manager;
    private User $superadmin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->company = Company::create(['name' => 'Test Corp']);

        $this->superadmin = User::create([
            'name'     => 'Super Admin',
            'email'    => 'super@test.com',
            'password' => bcrypt('password'),
            'role'     => 'superadmin',
        ]);

        $this->admin = User::create([
            'name'       => 'Admin',
            'email'      => 'admin@test.com',
            'password'   => bcrypt('password'),
            'role'       => 'admin',
            'company_id' => $this->company->id,
        ]);

        $this->member = User::create([
            'name'       => 'Member',
            'email'      => 'member@test.com',
            'password'   => bcrypt('password'),
            'role'       => 'member',
            'company_id' => $this->company->id,
        ]);

        $this->sales = User::create([
            'name'       => 'Sales',
            'email'      => 'sales@test.com',
            'password'   => bcrypt('password'),
            'role'       => 'sales',
            'company_id' => $this->company->id,
        ]);

        $this->manager = User::create([
            'name'       => 'Manager',
            'email'      => 'manager@test.com',
            'password'   => bcrypt('password'),
            'role'       => 'manager',
            'company_id' => $this->company->id,
        ]);
    }

    public function test_admin_cannot_create_short_url(): void
    {
        $response = $this->actingAs($this->admin)
            ->post('/short-urls', ['original_url' => 'https://example.com']);

        $response->assertForbidden();
        $this->assertDatabaseMissing('short_urls', ['user_id' => $this->admin->id]);
    }

    public function test_member_cannot_create_short_url(): void
    {
        $response = $this->actingAs($this->member)
            ->post('/short-urls', ['original_url' => 'https://example.com']);

        $response->assertForbidden();
        $this->assertDatabaseMissing('short_urls', ['user_id' => $this->member->id]);
    }

    public function test_superadmin_cannot_create_short_url(): void
    {
        $response = $this->actingAs($this->superadmin)
            ->post('/short-urls', ['original_url' => 'https://example.com']);

        $response->assertForbidden();
        $this->assertDatabaseMissing('short_urls', ['user_id' => $this->superadmin->id]);
    }

    public function test_sales_can_create_short_url(): void
    {
        $response = $this->actingAs($this->sales)
            ->post('/short-urls', ['original_url' => 'https://example.com']);

        $response->assertRedirect(route('short-urls.index'));
        $this->assertDatabaseHas('short_urls', [
            'user_id'      => $this->sales->id,
            'original_url' => 'https://example.com',
        ]);
    }

    public function test_manager_can_create_short_url(): void
    {
        $response = $this->actingAs($this->manager)
            ->post('/short-urls', ['original_url' => 'https://example.com']);

        $response->assertRedirect(route('short-urls.index'));
        $this->assertDatabaseHas('short_urls', [
            'user_id'      => $this->manager->id,
            'original_url' => 'https://example.com',
        ]);
    }

    public function test_admin_can_only_see_short_urls_from_their_company(): void
    {
        $otherCompany = Company::create(['name' => 'Other Corp']);
        $otherSales   = User::create([
            'name'       => 'Other Sales',
            'email'      => 'other@test.com',
            'password'   => bcrypt('password'),
            'role'       => 'sales',
            'company_id' => $otherCompany->id,
        ]);

        $ownUrl = ShortUrl::create([
            'original_url' => 'https://own.com',
            'short_code'   => 'abc123',
            'user_id'      => $this->sales->id,
            'company_id'   => $this->company->id,
        ]);

        $otherUrl = ShortUrl::create([
            'original_url' => 'https://other.com',
            'short_code'   => 'xyz789',
            'user_id'      => $otherSales->id,
            'company_id'   => $otherCompany->id,
        ]);

        $response = $this->actingAs($this->admin)->get('/short-urls');
        $response->assertStatus(200);
        $response->assertSee('abc123');
        $response->assertDontSee('xyz789');
    }

    public function test_member_can_only_see_their_own_short_urls(): void
    {
        $memberUrl = ShortUrl::create([
            'original_url' => 'https://mine.com',
            'short_code'   => 'mine01',
            'user_id'      => $this->sales->id,
            'company_id'   => $this->company->id,
        ]);

        $otherUrl = ShortUrl::create([
            'original_url' => 'https://theirs.com',
            'short_code'   => 'their1',
            'user_id'      => $this->manager->id,
            'company_id'   => $this->company->id,
        ]);

        $this->member->shortUrls()->create([
            'original_url' => 'https://mymember.com',
            'short_code'   => 'memb01',
            'company_id'   => $this->company->id,
        ]);

        $response = $this->actingAs($this->member)->get('/short-urls');
        $response->assertStatus(200);
        $response->assertSee('memb01');
        $response->assertDontSee('mine01');
        $response->assertDontSee('their1');
    }

    public function test_short_url_is_not_publicly_resolvable(): void
    {
        ShortUrl::create([
            'original_url' => 'https://secret.com',
            'short_code'   => 'secr01',
            'user_id'      => $this->sales->id,
            'company_id'   => $this->company->id,
        ]);

        $response = $this->get('/s/secr01');

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_use_short_url(): void
    {
        ShortUrl::create([
            'original_url' => 'https://destination.com',
            'short_code'   => 'dest01',
            'user_id'      => $this->sales->id,
            'company_id'   => $this->company->id,
        ]);

        $response = $this->actingAs($this->sales)->get('/s/dest01');

        $response->assertRedirect('https://destination.com');
    }

    public function test_superadmin_cannot_see_short_urls(): void
    {
        $response = $this->actingAs($this->superadmin)->get('/short-urls');
        $response->assertForbidden();
    }
}
