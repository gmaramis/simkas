<?php

namespace Tests\Feature;

use App\Models\ExpenseRequest;
use App\Models\Ibadah;
use App\Models\IncomeSource;
use App\Models\KasKecil;
use App\Models\Pos;
use App\Models\Transaction;
use App\Models\User;
use App\Services\SocialFundService;
use App\Services\YouthFundService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * Blackbox: hanya memanggil HTTP/rute publik + JSON response, tanpa mengasumsikan implementasi controller dalam.
 */
class ApplicationBlackBoxTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();

        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $permissions = [
            'manage-users', 'manage-pos', 'manage-income-sources', 'view-all-transactions',
            'create-transactions', 'access-kas-kecil', 'manage-kas-kecil-categories', 'view-youth-fund',
            'manage-youth-fund-transactions', 'view-social-fund', 'manage-social-fund-transactions',
            'approve-expenses', 'approve-expense-request', 'realize-expenses',
            'manage-reimbursements', 'view-reports', 'export-reports', 'manage-kas-kecil',
            'manage-book-periods', 'manage-setup', 'view-setup', 'setup-initial-balance',
        ];
        collect($permissions)->each(function (string $name): void {
            Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
        });
        $admin->syncPermissions(Permission::all());

        $this->adminUser = User::factory()->create([
            'email' => 'blackbox-admin@test.com',
            'name' => 'Blackbox Admin',
        ]);
        $this->adminUser->assignRole('admin');

        Pos::firstOrCreate(['name' => 'POS Utama'], ['current_balance' => 0]);
        IncomeSource::firstOrCreate(['name' => 'Test Source'], ['description' => 'Test', 'is_active' => true]);
        Ibadah::firstOrCreate(['name' => 'Pagi'], ['sort_order' => 1, 'is_active' => true]);
        KasKecil::firstOrCreate(
            ['month_year' => now()->format('Y-m')],
            ['name' => 'Kas Kecil Test', 'description' => 'Test', 'current_balance' => 0, 'monthly_budget' => 0, 'is_active' => true]
        );
    }

    public function test_guest_is_redirected_from_dashboard_and_release_notes(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('release-notes.index'))->assertRedirect(route('login'));
        $this->get(route('transactions.index'))->assertRedirect(route('login'));
    }

    public function test_kas_kecil_report_page_loads_for_authenticated_admin(): void
    {
        $this->actingAs($this->adminUser)
            ->get(route('kas-kecil.report', ['month' => now()->month, 'year' => now()->year]))
            ->assertStatus(200);
    }

    public function test_transfer_from_persembahan_to_kas_kecil_changes_balances_blackbox(): void
    {
        Pos::firstOrCreate(
            ['name' => 'Persembahan'],
            ['description' => 'Test', 'current_balance' => 500_000, 'is_active' => true]
        );

        $kasBefore = (float) KasKecil::query()->first()->current_balance;

        $this->actingAs($this->adminUser)
            ->from(route('kas-kecil.index'))
            ->post(route('kas-kecil.transfer-from-offering'), [
                'amount_numeric' => 100_000,
                'amount' => '100000',
                'transaction_date' => now()->format('Y-m-d'),
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('kas_kecil_transactions', [
            'transaction_type' => 'transfer_from_offering',
            'amount' => '100000.00',
        ]);

        $kas = KasKecil::query()->first();
        $this->assertSame($kasBefore + 100_000, (float) $kas->current_balance);

        $persembahan = Pos::where('name', 'Persembahan')->first();
        $this->assertSame(400_000.0, (float) $persembahan->current_balance);
    }

    public function test_youth_fund_store_income_returns_json_success(): void
    {
        Pos::firstOrCreate(
            ['name' => YouthFundService::POS_NAME],
            ['description' => 'Youth', 'current_balance' => 0, 'is_active' => true]
        );

        $source = IncomeSource::first();
        $ibadah = Ibadah::first();

        $this->actingAs($this->adminUser)
            ->postJson(route('youth-fund.income'), [
                'amount' => 75_000,
                'description' => 'Persembahan youth',
                'income_source_id' => $source->id,
                'ibadah_id' => $ibadah->id,
                'transaction_date' => now()->format('Y-m-d'),
            ])
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        $youthPos = Pos::where('name', YouthFundService::POS_NAME)->first();
        $this->assertSame(75_000.0, (float) $youthPos->current_balance);
    }

    public function test_social_fund_store_expense_creates_pending_request_blackbox(): void
    {
        $pos = Pos::firstOrCreate(
            ['name' => SocialFundService::POS_NAME],
            ['description' => 'Sosial', 'current_balance' => 500_000, 'is_active' => true]
        );

        $this->actingAs($this->adminUser)
            ->postJson(route('social-fund.expense'), [
                'amount' => 40_000,
                'description' => 'Bantuan sosial',
                'transaction_date' => now()->format('Y-m-d'),
            ])
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('expense_requests', [
            'pos_id' => $pos->id,
            'description' => 'Bantuan sosial',
            'status' => 'pending',
        ]);
    }

    public function test_approval_approve_endpoint_marks_request_approved_and_creates_transaction(): void
    {
        $pos = Pos::first();
        $pos->update(['current_balance' => 300_000]);

        $req = ExpenseRequest::create([
            'user_id' => $this->adminUser->id,
            'pos_id' => $pos->id,
            'amount' => 25_000,
            'description' => 'Pengajuan blackbox',
            'status' => 'pending',
        ]);

        $this->actingAs($this->adminUser)
            ->postJson(route('approval.approve', $req->id), [])
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        $req->refresh();
        $this->assertSame('approved', $req->status);

        $this->assertDatabaseHas('transactions', [
            'reference_id' => $req->id,
            'type' => 'EXPENSE',
            'amount' => '25000.00',
        ]);

        $pos->refresh();
        $this->assertSame(275_000.0, (float) $pos->current_balance);
    }

    public function test_reports_export_post_returns_pdf_response(): void
    {
        Transaction::create([
            'pos_id' => Pos::first()->id,
            'type' => 'INCOME',
            'amount' => 10_000,
            'description' => 'Kas masuk uji',
            'transaction_date' => now()->startOfMonth()->format('Y-m-d'),
        ]);

        $response = $this->actingAs($this->adminUser)
            ->post(route('reports.export'), [
                'start_date' => now()->startOfMonth()->format('Y-m-d'),
                'end_date' => now()->endOfMonth()->format('Y-m-d'),
            ]);

        $response->assertStatus(200);
        $this->assertStringContainsString('pdf', strtolower($response->headers->get('content-type')));
    }

    public function test_cash_book_export_returns_view_with_filters(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->get(route('cash-book.export', [
                'date_from' => now()->startOfMonth()->format('Y-m-d'),
                'date_to' => now()->endOfMonth()->format('Y-m-d'),
            ]));

        $response->assertStatus(200);
        $response->assertViewHas(['transactions', 'summary', 'filters']);
    }

    public function test_book_periods_close_post_creates_closure_row(): void
    {
        $d = now()->subMonthNoOverflow();

        $this->actingAs($this->adminUser)
            ->post(route('book-periods.close'), [
                'period_year' => $d->year,
                'period_month' => $d->month,
                'scope' => 'general',
                'notes' => 'Uji tutup buku',
            ])
            ->assertRedirect(route('book-periods.index', ['year' => $d->year]));

        $this->assertDatabaseHas('book_period_closures', [
            'scope' => 'general',
            'period_year' => $d->year,
            'period_month' => $d->month,
        ]);
    }
}
