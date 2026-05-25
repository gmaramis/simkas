<?php

namespace Tests\Feature;

use App\Models\Ibadah;
use App\Models\IncomeSource;
use App\Models\KasKecil;
use App\Models\KasKecilCategory;
use App\Models\Pos;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SimkasApplicationTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedForTests();
    }

    protected function seedForTests(): void
    {
        // Roles & Permissions
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $permissions = [
            'manage-users', 'manage-pos', 'manage-income-sources', 'view-all-transactions',
            'create-transactions', 'access-kas-kecil', 'manage-kas-kecil-categories', 'view-youth-fund', 'manage-youth-fund-transactions',
            'approve-expenses', 'approve-expense-request', 'realize-expenses',
            'manage-reimbursements', 'view-reports', 'export-reports', 'manage-kas-kecil',
            'manage-book-periods',
            'manage-setup', 'view-setup', 'setup-initial-balance',
        ];
        collect($permissions)->each(function (string $name): void {
            Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
        });
        $admin->syncPermissions(Permission::all());

        // Admin user
        $this->adminUser = User::factory()->create([
            'email' => 'admin@test.com',
            'name' => 'Admin Test',
        ]);
        $this->adminUser->assignRole('admin');

        // POS
        Pos::firstOrCreate(['name' => 'POS Utama'], ['current_balance' => 0]);

        // Income Source (dibutuhkan untuk add income)
        IncomeSource::firstOrCreate(['name' => 'Test Source'], ['description' => 'Test', 'is_active' => true]);

        Ibadah::firstOrCreate(['name' => 'Pagi'], ['sort_order' => 1, 'is_active' => true]);

        // Kas Kecil (required for kas-kecil page)
        KasKecil::firstOrCreate(
            ['month_year' => now()->format('Y-m')],
            ['name' => 'Kas Kecil Test', 'description' => 'Test', 'current_balance' => 0, 'monthly_budget' => 0, 'is_active' => true]
        );
    }

    public function test_root_redirects_to_login(): void
    {
        $response = $this->get('/');
        $response->assertRedirect('/login');
    }

    public function test_login_page_loads(): void
    {
        $response = $this->get(route('login'));
        $response->assertStatus(200);
        $response->assertSee('Masuk dengan SSO', false);
    }

    public function test_sso_redirect_when_disabled_returns_to_login_with_message(): void
    {
        config(['sso.enabled' => false]);

        $response = $this->get(route('login.sso'));
        $response->assertRedirect(route('login'));
        $response->assertSessionHas('sso_error');
    }

    public function test_user_can_login(): void
    {
        $response = $this->post(route('login'), [
            'email' => $this->adminUser->email,
            'password' => 'password',
        ]);
        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($this->adminUser);
    }

    public function test_dashboard_requires_auth(): void
    {
        $response = $this->get(route('dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_dashboard_loads_when_authenticated(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('dashboard'));
        $response->assertStatus(200);
    }

    public function test_release_notes_index_loads_when_authenticated(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('release-notes.index'));
        $response->assertStatus(200);
        $response->assertSee(config('simkas.version'), false);
    }

    public function test_transactions_page_loads(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('transactions.index'));
        $response->assertStatus(200);
    }

    public function test_dana_youth_page_loads_when_youth_pos_exists(): void
    {
        $this->seedYouthFundPosForTests();

        $response = $this->actingAs($this->adminUser)->get(route('youth-fund.index'));
        $response->assertStatus(200);
        $response->assertSee('Dana Youth', false);
    }

    public function test_dana_sosial_page_loads_when_social_pos_exists(): void
    {
        $this->seedSocialFundPosForTests();

        $response = $this->actingAs($this->adminUser)->get(route('social-fund.index'));
        $response->assertStatus(200);
        $response->assertSee('Dana Sosial', false);
    }

    public function test_youth_pastor_sees_youth_dashboard_and_cannot_access_transactions(): void
    {
        $this->seedYouthFundPosForTests();

        $this->ensurePermissionsExistForWeb(['view-youth-fund', 'manage-youth-fund-transactions']);

        $youthPastorRole = Role::firstOrCreate(['name' => 'youth-pastor', 'guard_name' => 'web']);
        $youthPastorRole->syncPermissions(['view-youth-fund', 'manage-youth-fund-transactions']);

        $youthPastor = User::factory()->create([
            'email' => 'youthpastor@test.com',
            'name' => 'Youth Pastor Test',
        ]);
        $youthPastor->assignRole('youth-pastor');

        $this->actingAs($youthPastor)->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee('Dana Youth', false)
            ->assertDontSee(route('kas-kecil.index'), false);

        $this->actingAs($youthPastor)->get(route('transactions.index'))
            ->assertStatus(403);

        $this->actingAs($youthPastor)->get(route('youth-fund.index'))
            ->assertStatus(200)
            ->assertSee('Dana Youth', false);

        $this->actingAs($youthPastor)->get(route('kas-kecil.index'))
            ->assertStatus(403);

        $this->actingAs($youthPastor)->get(route('realization.index'))
            ->assertStatus(200);
    }

    public function test_koordinator_sosial_sees_social_dashboard_and_cannot_access_transactions(): void
    {
        $this->seedSocialFundPosForTests();

        $this->ensurePermissionsExistForWeb(['view-social-fund', 'manage-social-fund-transactions']);

        $role = Role::firstOrCreate(['name' => 'koordinator-sosial', 'guard_name' => 'web']);
        $role->syncPermissions(['view-social-fund', 'manage-social-fund-transactions']);

        $user = User::factory()->create([
            'email' => 'sosial@test.com',
            'name' => 'Koordinator Sosial Test',
        ]);
        $user->assignRole('koordinator-sosial');

        $this->actingAs($user)->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee('Dana Sosial', false)
            ->assertDontSee(route('kas-kecil.index'), false);

        $this->actingAs($user)->get(route('transactions.index'))
            ->assertStatus(403);

        $this->actingAs($user)->get(route('social-fund.index'))
            ->assertStatus(200)
            ->assertSee('Dana Sosial', false);

        $this->actingAs($user)->get(route('kas-kecil.index'))
            ->assertStatus(403);

        $this->actingAs($user)->get(route('realization.index'))
            ->assertStatus(200);
    }

    public function test_staff_kantor_sees_kas_dashboard_and_cannot_access_full_finance(): void
    {
        $this->ensurePermissionsExistForWeb(['access-kas-kecil', 'manage-kas-kecil-categories']);

        $role = Role::firstOrCreate(['name' => 'staff-kantor', 'guard_name' => 'web']);
        $role->syncPermissions(['access-kas-kecil', 'manage-kas-kecil-categories']);

        $staff = User::factory()->create([
            'email' => 'staffkantor@test.com',
            'name' => 'Staff Kantor Test',
        ]);
        $staff->assignRole('staff-kantor');

        $this->actingAs($staff)->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee('Buka Kas Kecil', false);

        $this->actingAs($staff)->get(route('transactions.index'))
            ->assertStatus(403);

        $this->actingAs($staff)->get(route('approval.index'))
            ->assertStatus(403);

        $this->actingAs($staff)->get(route('kas-kecil.index'))
            ->assertStatus(200);

        $this->actingAs($staff)->get(route('kas-kecil.categories.index'))
            ->assertStatus(200);

        $this->actingAs($staff)->get(route('kas-kecil.settings'))
            ->assertStatus(403);
    }

    public function test_approval_page_loads(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('approval.index'));
        $response->assertStatus(200);
    }

    public function test_reports_page_loads(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('reports.index'));
        $response->assertStatus(200);
    }

    public function test_pos_page_loads(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('pos.index'));
        $response->assertStatus(200);
    }

    public function test_users_page_loads(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('users.index'));
        $response->assertStatus(200);
    }

    public function test_rbac_page_loads(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('admin.rbac.index'));
        $response->assertStatus(200);
    }

    public function test_reimbursement_page_loads(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('reimbursement.index'));
        $response->assertStatus(200);
    }

    public function test_cash_book_page_loads(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('cash-book.index'));
        $response->assertStatus(200);
    }

    public function test_setup_initial_balance_page_loads(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('setup.initial-balance'));
        $response->assertStatus(200);
    }

    public function test_setup_initial_balance_locks_fields_after_configured(): void
    {
        $pos = Pos::firstOrCreate(
            ['name' => 'POS Setup Lock Test'],
            ['description' => 'Test', 'current_balance' => 0, 'is_active' => true]
        );

        $this->actingAs($this->adminUser)->post(route('setup.store-initial-balance'), [
            'setup_date' => now()->format('Y-m-d'),
            'pos_balances' => [$pos->id => 500_000],
        ])->assertRedirect(route('setup.initial-balance'));

        $response = $this->actingAs($this->adminUser)->get(route('setup.initial-balance'));
        $response->assertStatus(200);
        $response->assertSee('Saldo awal sudah tercatat', false);
        $response->assertSee('Ubah saldo awal', false);
        $response->assertSee('disabled', false);

        $editResponse = $this->actingAs($this->adminUser)->get(route('setup.initial-balance', ['edit' => 1]));
        $editResponse->assertStatus(200);
        $editResponse->assertSee('Mode ubah aktif', false);
        $editResponse->assertDontSee('Ubah saldo awal', false);
    }

    public function test_setup_initial_balance_edit_only_for_bendahara_or_admin(): void
    {
        $pos = Pos::firstOrCreate(
            ['name' => 'POS Bendahara Edit Test'],
            ['description' => 'Test', 'current_balance' => 0, 'is_active' => true]
        );

        Role::firstOrCreate(['name' => 'bendahara', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'gembala-sidang', 'guard_name' => 'web']);

        $bendahara = User::factory()->create(['email' => 'bendahara-edit@test.com']);
        $bendahara->assignRole('bendahara');
        $bendahara->givePermissionTo('setup-initial-balance');

        $gembala = User::factory()->create(['email' => 'gembala-edit@test.com']);
        $gembala->assignRole('gembala-sidang');
        $gembala->givePermissionTo('setup-initial-balance');

        $this->actingAs($this->adminUser)->post(route('setup.store-initial-balance'), [
            'setup_date' => now()->format('Y-m-d'),
            'pos_balances' => [$pos->id => 100_000],
        ]);

        $bendaharaView = $this->actingAs($bendahara)->get(route('setup.initial-balance'));
        $bendaharaView->assertSee('Ubah saldo awal', false);

        $gembalaView = $this->actingAs($gembala)->get(route('setup.initial-balance'));
        $gembalaView->assertSee('bendahara', false);
        $gembalaView->assertDontSee('Ubah saldo awal', false);

        $this->actingAs($gembala)->post(route('setup.store-initial-balance'), [
            'setup_date' => now()->format('Y-m-d'),
            'pos_balances' => [$pos->id => 200_000],
        ])->assertForbidden();
    }

    public function test_income_sources_page_loads(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('income-sources.index'));
        $response->assertStatus(200);
    }

    public function test_income_source_can_be_created(): void
    {
        $response = $this->actingAs($this->adminUser)->post(route('income-sources.store'), [
            'name' => 'Sumber Baru',
            'description' => 'Deskripsi',
            'is_active' => true,
        ]);
        $response->assertRedirect(route('income-sources.index'));
        $this->assertDatabaseHas('income_sources', ['name' => 'Sumber Baru']);
    }

    public function test_ibadah_page_loads(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('ibadah.index'));
        $response->assertStatus(200);
    }

    public function test_ibadah_can_be_created(): void
    {
        $response = $this->actingAs($this->adminUser)->post(route('ibadah.store'), [
            'name' => 'Malam',
            'sort_order' => 3,
            'is_active' => true,
        ]);
        $response->assertRedirect(route('ibadah.index'));
        $this->assertDatabaseHas('ibadah', ['name' => 'Malam']);
    }

    public function test_kas_kecil_page_loads(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('kas-kecil.index'));
        $response->assertStatus(200);
    }

    public function test_profile_page_loads(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('profile.edit'));
        $response->assertStatus(200);
    }

    public function test_user_can_logout(): void
    {
        $response = $this->actingAs($this->adminUser)->post(route('logout'));
        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_add_income_endpoint_requires_valid_data(): void
    {
        $pos = Pos::first();
        $incomeSource = IncomeSource::first();
        $ibadah = Ibadah::first();

        $response = $this->actingAs($this->adminUser)->postJson(route('transactions.income'), [
            'pos_id' => $pos->id,
            'amount' => 100000,
            'description' => 'Test income',
            'income_source_id' => $incomeSource->id,
            'ibadah_id' => $ibadah->id,
            'transaction_date' => now()->format('Y-m-d'),
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
    }

    public function test_add_expense_creates_pending_request(): void
    {
        $pos = Pos::first();
        $pos->update(['current_balance' => 1000000]);

        $response = $this->actingAs($this->adminUser)->postJson(route('transactions.expense'), [
            'pos_id' => $pos->id,
            'amount' => 100000,
            'description' => 'Test pengeluaran',
            'transaction_date' => now()->format('Y-m-d'),
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        $this->assertDatabaseHas('expense_requests', ['description' => 'Test pengeluaran', 'status' => 'pending']);
    }

    public function test_add_expense_rejected_with_notification_when_kas_kecil_category_chosen(): void
    {
        $pos = Pos::first();
        $pos->update(['current_balance' => 1000000]);

        $category = KasKecilCategory::create([
            'name' => 'Kebersihan / ATK',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->adminUser)->postJson(route('transactions.expense'), [
            'pos_id' => $pos->id,
            'amount' => 50000,
            'description' => 'Pembersihan gedung',
            'transaction_date' => now()->format('Y-m-d'),
            'kas_kecil_category_id' => $category->id,
        ]);

        $response->assertStatus(422);
        $response->assertJson(['success' => false]);
        $this->assertStringContainsString('Kas Kecil', $response->json('message'));
        $this->assertNotEmpty($response->json('kas_kecil_url'));
        $this->assertDatabaseMissing('expense_requests', ['description' => 'Pembersihan gedung']);
    }

    public function test_realization_page_loads(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('realization.index'));
        $response->assertStatus(200);
    }

    public function test_kas_kecil_categories_page_loads(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('kas-kecil.categories.index'));
        $response->assertStatus(200);
    }

    public function test_kas_kecil_settings_page_loads(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('kas-kecil.settings'));
        $response->assertStatus(200);
        $response->assertSee('Pengaturan Kas Kecil', false);
    }

    public function test_book_periods_page_loads(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('book-periods.index'));
        $response->assertStatus(200);
    }

    private function seedYouthFundPosForTests(): void
    {
        Pos::firstOrCreate(
            ['name' => \App\Services\YouthFundService::POS_NAME],
            ['description' => 'Youth test', 'current_balance' => 0, 'is_active' => true]
        );
    }

    private function seedSocialFundPosForTests(): void
    {
        Pos::firstOrCreate(
            ['name' => \App\Services\SocialFundService::POS_NAME],
            ['description' => 'Sosial test', 'current_balance' => 0, 'is_active' => true]
        );
    }
}
