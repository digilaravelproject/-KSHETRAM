<?php

namespace Tests\Feature;

use App\Mail\AdminAccountCreated;
use App\Models\Admin;
use Database\Seeders\PageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminAccessRightsTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_can_only_open_routes_they_have_permission_for(): void
    {
        $this->seed(PageSeeder::class);
        $staff = Admin::create([
            'name' => 'Website Viewer',
            'email' => 'viewer@example.com',
            'phone' => '9999999999',
            'password' => 'password123',
            'active' => true,
            'is_super_admin' => false,
            'permissions' => ['website.view'],
        ]);

        $this->actingAs($staff, 'admin')
            ->get(route('admin.themes.index'))
            ->assertOk()
            ->assertSee('Appearance');

        $this->actingAs($staff, 'admin')
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $this->actingAs($staff, 'admin')
            ->get(route('admin.access-rights.index'))
            ->assertForbidden();
    }

    public function test_inactive_staff_cannot_log_in(): void
    {
        Admin::create([
            'name' => 'Inactive Staff',
            'email' => 'inactive@example.com',
            'phone' => '9999999999',
            'password' => 'password123',
            'active' => false,
            'is_super_admin' => false,
            'permissions' => ['dashboard.view'],
        ]);

        $this->post(route('admin.login.store'), [
            'email' => 'inactive@example.com',
            'password' => 'password123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest('admin');
    }

    public function test_super_admin_can_create_staff_and_credentials_are_emailed(): void
    {
        Mail::fake();
        $owner = Admin::create([
            'name' => 'Owner',
            'email' => 'owner@example.com',
            'phone' => '9999999999',
            'password' => 'password123',
            'active' => true,
            'is_super_admin' => true,
        ]);

        $this->actingAs($owner, 'admin')->post(route('admin.access-rights.store'), [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'phone' => '9876543210',
        ])->assertRedirect();

        $staff = Admin::where('email', 'jane@example.com')->firstOrFail();
        $this->assertTrue($staff->active);
        $this->assertFalse($staff->is_super_admin);
        $this->assertSame([], $staff->permissions);
        $this->assertTrue(Hash::check('JaneDoe@123', $staff->password));
        Mail::assertSent(AdminAccountCreated::class, fn ($mail) => $mail->hasTo('jane@example.com') && $mail->plainPassword === 'JaneDoe@123'
        );
        $this->actingAs($owner, 'admin')
            ->get(route('admin.access-rights.index'))
            ->assertOk()
            ->assertSee('Jane Doe');

        $this->actingAs($owner, 'admin')
            ->get(route('admin.access-rights.permissions', $staff))
            ->assertOk()
            ->assertSee('Role Permissions');
    }

    public function test_permission_toggle_is_persisted(): void
    {
        $owner = Admin::create([
            'name' => 'Owner', 'email' => 'owner@example.com', 'phone' => '1',
            'password' => 'password123', 'active' => true, 'is_super_admin' => true,
        ]);
        $staff = Admin::create([
            'name' => 'Staff', 'email' => 'staff@example.com', 'phone' => '2',
            'password' => 'password123', 'active' => true, 'is_super_admin' => false, 'permissions' => [],
        ]);

        $this->actingAs($owner, 'admin')->patchJson(route('admin.access-rights.permissions.update', $staff), [
            'permission' => 'catalog.view',
            'enabled' => true,
        ])->assertOk();

        $this->assertSame(['catalog.view'], $staff->fresh()->permissions);
    }
}
