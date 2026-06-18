<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Invitation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class InvitationTest extends TestCase
{
    use RefreshDatabase;

    private Company $company;
    private User $superadmin;
    private User $admin;
    private User $member;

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
    }

    public function test_superadmin_can_invite_admin_to_existing_company(): void
    {
        $response = $this->actingAs($this->superadmin)->post('/invitations', [
            'email'      => 'newadmin@test.com',
            'role'       => 'admin',
            'company_id' => $this->company->id,
        ]);

        $response->assertRedirect(route('invitations.create'));
        $this->assertDatabaseHas('invitations', [
            'email'      => 'newadmin@test.com',
            'role'       => 'admin',
            'company_id' => $this->company->id,
        ]);
    }

    public function test_admin_cannot_invite_another_admin(): void
    {
        $response = $this->actingAs($this->admin)->post('/invitations', [
            'email' => 'another@test.com',
            'role'  => 'admin',
        ]);

        $response->assertSessionHasErrors('role');
        $this->assertDatabaseMissing('invitations', ['email' => 'another@test.com']);
    }

    public function test_admin_cannot_invite_member(): void
    {
        $response = $this->actingAs($this->admin)->post('/invitations', [
            'email' => 'newmember@test.com',
            'role'  => 'member',
        ]);

        $response->assertSessionHasErrors('role');
        $this->assertDatabaseMissing('invitations', ['email' => 'newmember@test.com']);
    }

    public function test_admin_can_invite_sales(): void
    {
        $response = $this->actingAs($this->admin)->post('/invitations', [
            'email' => 'newsales@test.com',
            'role'  => 'sales',
        ]);

        $response->assertRedirect(route('invitations.create'));
        $this->assertDatabaseHas('invitations', [
            'email'      => 'newsales@test.com',
            'role'       => 'sales',
            'company_id' => $this->company->id,
        ]);
    }

    public function test_admin_can_invite_manager(): void
    {
        $response = $this->actingAs($this->admin)->post('/invitations', [
            'email' => 'newmanager@test.com',
            'role'  => 'manager',
        ]);

        $response->assertRedirect(route('invitations.create'));
        $this->assertDatabaseHas('invitations', [
            'email'      => 'newmanager@test.com',
            'role'       => 'manager',
            'company_id' => $this->company->id,
        ]);
    }

    public function test_member_cannot_invite_anyone(): void
    {
        $response = $this->actingAs($this->member)->post('/invitations', [
            'email' => 'anyone@test.com',
            'role'  => 'sales',
        ]);

        $response->assertSessionHasErrors();
        $this->assertDatabaseMissing('invitations', ['email' => 'anyone@test.com']);
    }

    public function test_invitation_can_be_accepted(): void
    {
        $token = Str::random(32);
        Invitation::create([
            'email'      => 'newuser@test.com',
            'role'       => 'sales',
            'company_id' => $this->company->id,
            'invited_by' => $this->admin->id,
            'token'      => $token,
            'expires_at' => now()->addDays(7),
        ]);

        $response = $this->post("/invitations/{$token}/accept", [
            'name'                  => 'New Sales',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseHas('users', [
            'email'      => 'newuser@test.com',
            'role'       => 'sales',
            'company_id' => $this->company->id,
        ]);
    }

    public function test_expired_invitation_cannot_be_accepted(): void
    {
        $token = Str::random(32);
        Invitation::create([
            'email'      => 'expired@test.com',
            'role'       => 'sales',
            'company_id' => $this->company->id,
            'invited_by' => $this->admin->id,
            'token'      => $token,
            'expires_at' => now()->subDay(),
        ]);

        $response = $this->post("/invitations/{$token}/accept", [
            'name'                  => 'Expired User',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseMissing('users', ['email' => 'expired@test.com']);
    }
}
