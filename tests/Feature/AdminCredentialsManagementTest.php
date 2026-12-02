<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminCredentialsManagementTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(array $overrides = []): User
    {
        return User::create(array_merge([
            'name' => 'Admin',
            'username' => 'admin12345',
            'email' => 'admin12345@aquatic.com',
            'phone' => '8101606592',
            'role' => 'admin',
            'password' => Hash::make('admin123'),
            'is_active' => true,
        ], $overrides));
    }

    public function test_admin_login_page_does_not_expose_hardcoded_default_credentials(): void
    {
        $response = $this->get(route('admin.login'));

        $response->assertStatus(200);
        $response->assertDontSee('admin12345');
        $response->assertDontSee('admin123');
    }

    public function test_guest_and_customer_cannot_access_admin_credentials_routes(): void
    {
        $this->get(route('admin.credentials.index'))
            ->assertRedirect(route('login'));

        $this->post(route('admin.credentials.update'), [
            'username' => 'hacker_admin',
            'new_password' => 'secret123',
            'new_password_confirmation' => 'secret123',
        ])->assertRedirect(route('login'));

        $customer = User::create([
            'name' => 'Customer User',
            'email' => 'cust@example.com',
            'phone' => '9999999999',
            'role' => 'customer',
            'password' => Hash::make('cust1234'),
            'is_active' => true,
        ]);

        $this->actingAs($customer)
            ->get(route('admin.credentials.index'))
            ->assertRedirect(route('admin.login'));

        $this->actingAs($customer)
            ->post(route('admin.credentials.update'), [
                'username' => 'hacker_admin',
                'new_password' => 'secret123',
                'new_password_confirmation' => 'secret123',
            ])->assertRedirect(route('admin.login'));
    }

    public function test_dashboard_and_credentials_page_display_credentials_management_section(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('Admin Login Credentials')
            ->assertSee('admin12345')
            ->assertSee(route('admin.credentials.index'));

        $this->actingAs($admin)
            ->get(route('admin.credentials.index'))
            ->assertStatus(200)
            ->assertSee('Set New Admin Username / ID')
            ->assertSee('admin12345');
    }

    public function test_updating_username_and_password_replaces_old_credentials_completely(): void
    {
        $admin = $this->createAdmin();

        // Update credentials from inside admin dashboard
        $response = $this->actingAs($admin)
            ->from(route('admin.credentials.index'))
            ->post(route('admin.credentials.update'), [
                'name' => 'NKD Super Admin',
                'username' => 'nkd_boss_2026',
                'new_password' => 'NewSecret@99',
                'new_password_confirmation' => 'NewSecret@99',
            ]);

        $response->assertRedirect(route('admin.credentials.index'));
        $response->assertSessionHas('success');
        $response->assertSessionHas('credentials_updated_summary.new_username', 'nkd_boss_2026');

        $admin->refresh();
        $this->assertSame('nkd_boss_2026', $admin->username);
        $this->assertSame('NKD Super Admin', $admin->name);
        $this->assertTrue(Hash::check('NewSecret@99', $admin->password));
        $this->assertFalse(Hash::check('admin123', $admin->password));

        // Verify activity log recorded without leaking password
        $log = ActivityLog::where('action', 'admin_credentials_updated')->latest()->first();
        $this->assertNotNull($log);
        $this->assertStringContainsString('nkd_boss_2026', $log->description);
        $this->assertStringNotContainsString('NewSecret@99', $log->description);

        // Log out and test EVERY old credential combination fails
        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));
        $this->assertGuest();

        // 1. Old username + old password -> FAIL
        $this->post(route('admin.login.post'), [
            'username' => 'admin12345',
            'password' => 'admin123',
        ])->assertSessionHasErrors('username');
        $this->assertGuest();

        // 2. Old username + new password -> FAIL (fallback removed)
        $this->post(route('admin.login.post'), [
            'username' => 'admin12345',
            'password' => 'NewSecret@99',
        ])->assertSessionHasErrors('username');
        $this->assertGuest();

        // 3. Hardcoded 'admin' + new password -> FAIL (fallback removed)
        $this->post(route('admin.login.post'), [
            'username' => 'admin',
            'password' => 'NewSecret@99',
        ])->assertSessionHasErrors('username');
        $this->assertGuest();

        // 4. Old email + new password -> FAIL (custom username is strictly enforced)
        $this->post(route('admin.login.post'), [
            'username' => 'admin12345@aquatic.com',
            'password' => 'NewSecret@99',
        ])->assertSessionHasErrors('username');
        $this->assertGuest();

        // 5. Old phone + new password -> FAIL
        $this->post(route('admin.login.post'), [
            'username' => '8101606592',
            'password' => 'NewSecret@99',
        ])->assertSessionHasErrors('username');
        $this->assertGuest();

        // 6. New username + old password -> FAIL
        $this->post(route('admin.login.post'), [
            'username' => 'nkd_boss_2026',
            'password' => 'admin123',
        ])->assertSessionHasErrors('username');
        $this->assertGuest();

        // 7. New username + new password -> SUCCESS!
        $this->post(route('admin.login.post'), [
            'username' => 'nkd_boss_2026',
            'password' => 'NewSecret@99',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_admin_can_update_only_username_while_keeping_current_password(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->post(route('admin.credentials.update'), [
                'username' => 'custom_id_01',
                'new_password' => '',
                'new_password_confirmation' => '',
            ])
            ->assertSessionHas('success');

        $this->post(route('admin.logout'));

        // Old username fails
        $this->post(route('admin.login.post'), [
            'username' => 'admin12345',
            'password' => 'admin123',
        ])->assertSessionHasErrors('username');
        $this->assertGuest();

        // New username + existing password succeeds
        $this->post(route('admin.login.post'), [
            'username' => 'custom_id_01',
            'password' => 'admin123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin->fresh());
    }

    public function test_logout_after_save_option_logs_admin_out_immediately(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->post(route('admin.credentials.update'), [
                'username' => 'fresh_admin_id',
                'new_password' => 'FreshPass#2026',
                'new_password_confirmation' => 'FreshPass#2026',
                'logout_after_save' => '1',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHas('success');

        $this->assertGuest();

        $this->post(route('admin.login.post'), [
            'username' => 'fresh_admin_id',
            'password' => 'FreshPass#2026',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin->fresh());
    }

    public function test_validation_rejects_mismatched_passwords_invalid_chars_and_duplicate_usernames(): void
    {
        $admin = $this->createAdmin();
        $otherStaff = User::create([
            'name' => 'Other Staff',
            'username' => 'StaffTaken',
            'email' => 'staff2@aquatic.com',
            'phone' => '8888888888',
            'role' => 'staff',
            'password' => Hash::make('staff123'),
            'is_active' => true,
        ]);

        // Mismatched confirmation
        $this->actingAs($admin)
            ->post(route('admin.credentials.update'), [
                'username' => 'valid_admin',
                'new_password' => 'Pass1234',
                'new_password_confirmation' => 'Different1234',
            ])
            ->assertSessionHasErrors('new_password');

        // Spaces in username
        $this->actingAs($admin)
            ->post(route('admin.credentials.update'), [
                'username' => 'bad admin id',
                'new_password' => 'Pass1234',
                'new_password_confirmation' => 'Pass1234',
            ])
            ->assertSessionHasErrors('username');

        // Duplicate username (case-insensitive)
        $this->actingAs($admin)
            ->post(route('admin.credentials.update'), [
                'username' => 'stafftaken',
                'new_password' => 'Pass1234',
                'new_password_confirmation' => 'Pass1234',
            ])
            ->assertSessionHasErrors('username');

        $admin->refresh();
        $this->assertSame('admin12345', $admin->username);
        $this->assertNotNull($otherStaff->id);
    }
}
