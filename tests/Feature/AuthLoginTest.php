<?php

namespace Tests\Feature;

use App\Models\Plta;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_rejects_example_email_domain(): void
    {
        $response = $this->from('/login')->post('/login', [
            'email' => 'user@example.com',
            'password' => 'password',
            'role' => 'SO',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
    }

    public function test_login_rejects_reserved_email_domain(): void
    {
        $response = $this->from('/login')->post('/login', [
            'email' => 'user@invalid',
            'password' => 'password',
            'role' => 'SO',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
    }

    public function test_login_accepts_gmail_domain(): void
    {
        $user = User::factory()->create([
            'email' => 'user@gmail.com',
            'password' => 'password',
            'role' => User::ROLE_SO,
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
            'role' => User::ROLE_SO,
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->assertSame(User::ROLE_SO, session('login_role'));
    }

    public function test_login_rejects_mismatched_or_removed_reviewer_role(): void
    {
        $user = User::factory()->create([
            'email' => 'so.account@gmail.com',
            'password' => 'password',
            'role' => User::ROLE_SO,
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'password',
            'role' => User::ROLE_CBM,
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('role');
        $this->assertGuest();

        $reviewerAttempt = $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'password',
            'role' => 'Reviewer',
        ]);

        $reviewerAttempt->assertRedirect('/login');
        $reviewerAttempt->assertSessionHasErrors('role');
        $this->assertGuest();
    }

    public function test_detect_role_returns_role_only_when_credentials_match(): void
    {
        $user = User::factory()->cbm()->create([
            'email' => 'cbm.account@gmail.com',
            'password' => 'secret123',
        ]);

        $valid = $this->postJson(route('login.detect-role'), [
            'email' => $user->email,
            'password' => 'secret123',
        ]);

        $valid->assertOk()->assertJson([
            'matched' => true,
            'role' => User::ROLE_CBM,
        ]);

        $wrongPass = $this->postJson(route('login.detect-role'), [
            'email' => $user->email,
            'password' => 'wrongpass',
        ]);

        $wrongPass->assertOk()->assertJson([
            'matched' => false,
            'role' => null,
        ]);

        $unknownEmail = $this->postJson(route('login.detect-role'), [
            'email' => 'unknown@gmail.com',
            'password' => 'secret123',
        ]);

        $unknownEmail->assertOk()->assertJson([
            'matched' => false,
            'role' => null,
        ]);
    }

    public function test_login_auto_resolves_role_when_role_is_empty(): void
    {
        $user = User::factory()->cbm()->create([
            'email' => 'cbm.auto@gmail.com',
            'password' => 'password',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
            'role' => '',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->assertSame(User::ROLE_CBM, session('login_role'));
    }

    public function test_login_can_remember_user(): void
    {
        $user = User::factory()->create([
            'email' => 'remember@gmail.com',
            'password' => 'password',
            'role' => User::ROLE_SO,
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
            'role' => User::ROLE_SO,
            'remember' => '1',
        ]);

        $this->assertNotNull($user->fresh()->remember_token);
    }

    public function test_guest_reviewer_is_read_only_and_redirected_from_write_routes(): void
    {
        Plta::create([
            'nama_plta' => 'PLTA Sengguruh',
            'slug' => 'sengguruh',
            'kode_prefix' => 'BSGR',
            'location' => 'Malang',
            'capacity' => '29 MW',
        ]);

        $this->get(route('dashboard'))->assertOk();
        $this->get(route('plta.show', 'sengguruh'))->assertOk();
        $this->get(route('upload.index'))->assertRedirect(route('login'));
        $this->get(route('equipment.create'))->assertRedirect(route('login'));
        $this->post(route('equipment.store'), [])->assertRedirect(route('login'));
        $this->patchJson(route('equipment.update-status', 'BSGR010001'), ['status' => 'Normal'])->assertUnauthorized();
        $this->get(route('cbm.upload.index'))->assertRedirect(route('login'));
        $this->get(route('cbm.asset.create'))->assertRedirect(route('login'));
    }

    public function test_so_and_cbm_have_isolated_write_permissions(): void
    {
        $so = User::factory()->create(['role' => User::ROLE_SO]);
        $this->actingAs($so);
        $this->get(route('upload.index'))->assertOk();
        $this->get(route('equipment.create'))->assertOk();
        $this->get(route('cbm.upload.index'))->assertForbidden();
        $this->get(route('cbm.asset.create'))->assertForbidden();
        $this->post(route('role.switch'), ['role' => User::ROLE_CBM])->assertForbidden();

        $cbm = User::factory()->cbm()->create();
        $this->actingAs($cbm);
        $this->get(route('cbm.upload.index'))->assertOk();
        $this->get(route('cbm.asset.create'))->assertOk();
        $this->post(route('equipment.store'), [])->assertForbidden();
        $this->patchJson(route('equipment.update-status', 'BSGR010001'), ['status' => 'Normal'])->assertForbidden();
        $this->post(route('role.switch'), ['role' => User::ROLE_SO])->assertForbidden();
    }

    public function test_tester_can_access_all_features_and_switch_roles(): void
    {
        Plta::create([
            'nama_plta' => 'PLTA Sengguruh',
            'slug' => 'sengguruh',
            'kode_prefix' => 'BSGR',
            'location' => 'Malang',
            'capacity' => '29 MW',
        ]);

        $tester = User::factory()->tester()->create([
            'email' => 'tester@gmail.com',
        ]);

        $this->actingAs($tester);

        // Mode default Tester: akses semua endpoint WO dan CBM
        $this->get(route('upload.index'))->assertOk();
        $this->get(route('equipment.create'))->assertOk();
        $this->get(route('cbm.upload.index'))->assertOk();
        $this->get(route('cbm.asset.create'))->assertOk();

        // Switch ke mode CBM -> akses CBM aktif, insert SO ditolak
        $this->from(route('dashboard'))
            ->post(route('role.switch'), ['role' => User::ROLE_CBM])
            ->assertRedirect(route('dashboard'));
        $this->assertSame(User::ROLE_CBM, session('login_role'));
        $this->get(route('cbm.upload.index'))->assertOk();
        $this->get(route('cbm.asset.create'))->assertOk();
        $this->post(route('equipment.store'), [])->assertForbidden();

        // Switch ke mode SO -> akses SO aktif, CBM ditolak
        $this->from(route('dashboard'))
            ->post(route('role.switch'), ['role' => User::ROLE_SO])
            ->assertRedirect(route('dashboard'));
        $this->assertSame(User::ROLE_SO, session('login_role'));
        $this->get(route('upload.index'))->assertOk();
        $this->get(route('cbm.upload.index'))->assertForbidden();

        // Switch ke Reviewer tidak diizinkan (bukan role akun)
        $this->from(route('dashboard'))
            ->post(route('role.switch'), ['role' => 'Reviewer'])
            ->assertSessionHasErrors('role');

        // Switch kembali ke mode Tester -> akses semua kembali terbuka
        $this->from(route('dashboard'))
            ->post(route('role.switch'), ['role' => User::ROLE_TESTER])
            ->assertRedirect(route('dashboard'));
        $this->get(route('upload.index'))->assertOk();
        $this->get(route('cbm.upload.index'))->assertOk();
    }
}
