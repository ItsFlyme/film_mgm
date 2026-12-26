<?php

namespace Tests\Feature;

use App\Models\Queue;
use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationAndAccountsTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_has_no_registration_option(): void
    {
        $this->withoutVite();

        $this->get('/')->assertRedirect(route('login'));
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk Sistem Teater')
            ->assertSee('Lupa password?')
            ->assertSee('href="'.route('password.request').'"', false)
            ->assertDontSee('Daftar akun');
    }

    public function test_login_logo_toggles_theme_without_navigating_to_the_tv_page(): void
    {
        $this->withoutVite()
            ->get(route('login'))
            ->assertOk()
            ->assertSee('class="login-logo-toggle theme-logo-toggle"', false)
            ->assertSee('class="login-logo-dark"', false)
            ->assertSee('class="login-tv-link', false)
            ->assertDontSee('id="queue-theme-toggle"', false)
            ->assertDontSee('class="theme-toggle"', false);
    }

    public function test_password_recovery_page_uses_username_and_recovery_code(): void
    {
        $this->withoutVite();
        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('Username')
            ->assertSee('Kode pemulihan')
            ->assertSee('Password baru')
            ->assertSee('action="'.route('password.recovery').'"', false)
            ->assertDontSee('Email akun');
    }

    public function test_valid_recovery_code_resets_password_and_is_invalidated(): void
    {
        $user = User::factory()->create([
            'username' => 'operator',
            'password' => 'old-password',
            'remember_token' => 'old-remember-token',
        ]);
        $user->password_recovery_code = Hash::make('SAVED-RECOVERY-CODE');
        $user->save();

        $this->post(route('password.recovery'), [
            'username' => 'operator',
            'recovery_code' => 'SAVED-RECOVERY-CODE',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertRedirect(route('login'))
            ->assertSessionHas('status');

        $this->assertTrue(Hash::check('new-password', $user->fresh()->password));
        $this->assertNull($user->fresh()->password_recovery_code);
        $this->assertNotSame('old-remember-token', $user->fresh()->remember_token);

        $this->from(route('password.request'))->post(route('password.recovery'), [
            'username' => 'operator',
            'recovery_code' => 'SAVED-RECOVERY-CODE',
            'password' => 'another-password',
            'password_confirmation' => 'another-password',
        ])->assertRedirect(route('password.request'))
            ->assertSessionHasErrors('username');

        $this->assertTrue(Hash::check('new-password', $user->fresh()->password));
    }

    public function test_wrong_recovery_code_does_not_change_password(): void
    {
        $user = User::factory()->create([
            'username' => 'operator',
            'password' => 'old-password',
        ]);
        $user->password_recovery_code = Hash::make('SAVED-RECOVERY-CODE');
        $user->save();

        $this->from(route('password.request'))->post(route('password.recovery'), [
            'username' => 'operator',
            'recovery_code' => 'WRONG-CODE',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertRedirect(route('password.request'))
            ->assertSessionHasErrors('username');

        $this->assertTrue(Hash::check('old-password', $user->fresh()->password));
    }

    public function test_authenticated_user_can_generate_a_hashed_recovery_code(): void
    {
        $user = User::factory()->create([
            'username' => 'operator',
            'password' => 'current-password',
        ]);

        $this->actingAs($user)
            ->post(route('queue.account-settings.recovery-code'), [
                'current_password' => 'current-password',
            ])->assertRedirect(route('queue.account-settings.edit'))
            ->assertSessionHas('recovery_code');

        $code = session('recovery_code');
        $this->assertNotEmpty($code);
        $this->assertTrue(Hash::check($code, $user->fresh()->password_recovery_code));
    }

    public function test_login_accepts_username_remembers_session_and_redirects_to_kiosk(): void
    {
        $user = User::factory()->create([
            'username' => 'operator',
            'role' => 'admin',
            'password' => 'staff-password',
        ]);

        $this->post(route('login.store'), [
            'username' => 'operator',
            'password' => 'staff-password',
            'remember' => '1',
        ])->assertRedirect(route('queue.admin'));

        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->remember_token);
    }

    public function test_authenticated_user_visiting_login_is_redirected_to_admin_dashboard(): void
    {
        $this->actingAs(User::factory()->create(['username' => 'operator']))
            ->get(route('login'))
            ->assertRedirect(route('queue.admin'));
    }

    public function test_invalid_credentials_do_not_authenticate(): void
    {
        User::factory()->create(['username' => 'operator']);

        $this->from(route('login'))->post(route('login.store'), [
            'username' => 'operator',
            'password' => 'wrong-password',
        ])->assertRedirect(route('login'))
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_logout_ends_the_authenticated_session(): void
    {
        $this->actingAs(User::factory()->create(['username' => 'operator']))
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_tv_and_its_display_feed_remain_public_but_kiosk_and_admin_require_authentication(): void
    {
        Queue::create([
            'queue_number' => 'A-001',
            'visitor_name' => 'Pengunjung',
            'institution_name' => 'Sekolah',
            'status' => 'waiting',
        ]);

        $this->get(route('queue.index'))->assertOk();
        $this->getJson(route('queue.data'))
            ->assertOk()
            ->assertJsonPath('waitingQueues.0.queue_number', 'A-001')
            ->assertJsonMissingPath('stats');
        $this->get(route('queue.kiosk'))->assertRedirect(route('login'));
        $this->get(route('queue.admin'))->assertRedirect(route('login'));
        $this->post(route('queue.store'), [])->assertRedirect(route('login'));
    }

    public function test_admin_user_can_use_queue_pages_but_cannot_manage_accounts(): void
    {
        $admin = User::factory()->create(['username' => 'operator', 'role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('queue.kiosk'))->assertOk();
        $this->get(route('queue.admin'))
            ->assertOk()
            ->assertSee('Logout')
            ->assertDontSee('Manajemen akun');
        $this->getJson(route('queue.admin.data'))->assertOk();
        $this->get(route('queue.accounts.index'))->assertForbidden();
    }

    public function test_forwarded_https_is_used_for_dashboard_assets_and_form_actions(): void
    {
        $this->withoutVite()
            ->actingAs(User::factory()->create(['username' => 'operator', 'role' => 'admin']))
            ->withServerVariables([
                'HTTP_X_FORWARDED_PROTO' => 'https',
            ])
            ->get('/antrean/admin')
            ->assertOk()
            ->assertSee('href="https://localhost:8000/css/queue-theme.css"', false)
            ->assertSee('src="https://localhost:8000/images/mgm-logo-light.png"', false)
            ->assertSee('action="https://localhost:8000/logout"', false);
    }

    public function test_authenticated_staff_can_update_their_own_profile(): void
    {
        $staff = User::factory()->create([
            'name' => 'Admin Lama',
            'username' => 'operator',
            'role' => 'admin',
        ]);

        $this->actingAs($staff)
            ->get(route('queue.account-settings.edit'))
            ->assertOk()
            ->assertSee('Pengaturan Akun')
            ->assertDontSee('Manajemen akun');

        $this->patch(route('queue.account-settings.profile'), [
            'name' => 'Admin Teater',
            'username' => 'admin-teater',
        ])->assertRedirect(route('queue.account-settings.edit'))
            ->assertSessionHas('profile_success');

        $this->assertDatabaseHas('users', [
            'id' => $staff->id,
            'name' => 'Admin Teater',
            'username' => 'admin-teater',
            'email' => 'admin-teater@staff.local',
        ]);
    }

    public function test_staff_must_use_their_current_password_to_change_password(): void
    {
        $staff = User::factory()->create([
            'username' => 'operator',
            'password' => 'current-password',
        ]);

        $this->actingAs($staff)
            ->from(route('queue.account-settings.edit'))
            ->patch(route('queue.account-settings.password'), [
                'current_password' => 'wrong-password',
                'password' => 'replacement-password',
                'password_confirmation' => 'replacement-password',
            ])->assertRedirect(route('queue.account-settings.edit'))
            ->assertSessionHasErrors('current_password');

        $this->patch(route('queue.account-settings.password'), [
            'current_password' => 'current-password',
            'password' => 'replacement-password',
            'password_confirmation' => 'replacement-password',
        ])->assertRedirect(route('queue.account-settings.edit'))
            ->assertSessionHas('password_success');

        $this->assertTrue(Hash::check('replacement-password', $staff->fresh()->password));
    }

    public function test_password_change_revokes_other_database_sessions_and_remember_tokens(): void
    {
        config(['session.driver' => 'database']);
        $staff = User::factory()->create([
            'username' => 'operator',
            'password' => 'current-password',
            'remember_token' => 'old-remember-token',
        ]);
        DB::table('sessions')->insert([
            'id' => 'stale-session-id',
            'user_id' => $staff->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'test',
            'payload' => 'stale-session',
            'last_activity' => time(),
        ]);

        $this->actingAs($staff)->patch(route('queue.account-settings.password'), [
            'current_password' => 'current-password',
            'password' => 'replacement-password',
            'password_confirmation' => 'replacement-password',
        ])->assertRedirect(route('queue.account-settings.edit'));

        $this->assertDatabaseMissing('sessions', ['id' => 'stale-session-id']);
        $this->assertNotSame('old-remember-token', $staff->fresh()->remember_token);
        $this->assertAuthenticatedAs($staff);
    }

    public function test_super_admin_can_create_update_and_delete_staff_accounts(): void
    {
        $superAdmin = User::factory()->create(['username' => 'root', 'role' => 'super_admin']);
        $this->actingAs($superAdmin);

        $this->get(route('queue.admin'))
            ->assertOk()
            ->assertSee('root')
            ->assertSee('Super Admin')
            ->assertSee('Manajemen akun');
        $this->get(route('queue.accounts.index'))->assertOk();
        $this->post(route('queue.accounts.store'), [
            'username' => 'new-operator',
            'role' => 'admin',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertRedirect(route('queue.accounts.index'));

        $staff = User::where('username', 'new-operator')->firstOrFail();
        $this->assertTrue(Hash::check('new-password', $staff->password));
        $this->assertNotEmpty(session('new_account_recovery_code'));
        $this->assertTrue(Hash::check(session('new_account_recovery_code'), $staff->password_recovery_code));

        $this->patch(route('queue.accounts.update', $staff), [
            'username' => 'updated-operator',
            'role' => 'admin',
            'password' => 'updated-password',
            'password_confirmation' => 'updated-password',
        ])->assertRedirect(route('queue.accounts.index'));

        $this->assertDatabaseHas('users', ['id' => $staff->id, 'username' => 'updated-operator']);
        $this->assertTrue(Hash::check('updated-password', $staff->fresh()->password));

        $this->delete(route('queue.accounts.destroy', $staff))
            ->assertRedirect(route('queue.accounts.index'));
        $this->assertDatabaseMissing('users', ['id' => $staff->id]);
    }

    public function test_super_admin_cannot_delete_own_account_or_remove_last_super_admin(): void
    {
        $superAdmin = User::factory()->create(['username' => 'root', 'role' => 'super_admin']);
        $this->actingAs($superAdmin);

        $this->delete(route('queue.accounts.destroy', $superAdmin))
            ->assertSessionHasErrors('account');
        $this->patch(route('queue.accounts.update', $superAdmin), [
            'username' => 'root',
            'role' => 'admin',
        ])->assertSessionHasErrors('role');

        $this->assertDatabaseHas('users', ['id' => $superAdmin->id, 'role' => 'super_admin']);
    }

    public function test_seeder_creates_the_two_requested_roles_with_hashed_passwords(): void
    {
        $this->seed(UserSeeder::class);

        $admin = User::where('username', 'admin')->firstOrFail();
        $superAdmin = User::where('username', 'superadmin')->firstOrFail();

        $this->assertSame('admin', $admin->role);
        $this->assertTrue(Hash::check('admin123', $admin->password));
        $this->assertSame('super_admin', $superAdmin->role);
        $this->assertTrue(Hash::check('superadmin123', $superAdmin->password));
    }
}
