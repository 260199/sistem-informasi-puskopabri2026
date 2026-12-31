<?php

namespace Tests\Feature;

use App\Models\CashTransaction;
use App\Models\RekapRecord;
use Database\Seeders\PuskopabriSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PuskopabriApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PuskopabriSeeder::class);
    }

    public function test_landing_page_and_health_check_return_ok(): void
    {
        $this->get('/')->assertOk()->assertSee('PuskoPabri');
        $this->getJson('/health')
            ->assertOk()
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('database', 'connected');
    }

    public function test_public_bootstrap_exposes_branches_without_sensitive_data(): void
    {
        $res = $this->getJson('/api/bootstrap')->assertOk();
        $res->assertJsonPath('authenticated', false)
            ->assertJsonCount(6, 'branches')
            ->assertJsonCount(14, 'formulas')
            ->assertJsonMissingPath('users');
    }

    public function test_login_verifies_bcrypt_password_and_scopes_session_data(): void
    {
        $this->postJson('/api/login', [
            'username' => 'ham260199',
            'password' => 'salah-banget',
        ])->assertStatus(401);

        $this->postJson('/api/login', [
            'username' => 'ham260199',
            'password' => 'akuaja001',
        ])->assertOk()
            ->assertJsonPath('user.role', 'Super Admin')
            ->assertJsonMissingPath('user.password');

        $boot = $this->getJson('/api/bootstrap')->assertOk();
        $boot->assertJsonPath('authenticated', true)
            ->assertJsonCount(6, 'branches')
            ->assertJsonCount(58, 'resorts')
            ->assertJsonCount(14, 'users')
            ->assertJsonCount(14, 'formulas');

        // Ensure no password hashes leak in API JSON
        foreach ($boot->json('users') as $u) {
            $this->assertArrayNotHasKey('password', $u);
        }
    }

    public function test_rekap_record_calculates_14_formulas_and_syncs_casbon_to_kas(): void
    {
        $this->postJson('/api/login', [
            'username' => 'ham260199',
            'password' => 'akuaja001',
        ])->assertOk();

        $res = $this->postJson('/api/records', [
            'resortId' => 'rs-pyk-1', // Purnama, initialBalance = 28,810,000
            'tanggal' => '2026-01-02',
            'target' => 2000000,
            'stort' => 1500000,
            'drop' => 1000000,
            'casbon' => 500000,
            'aut' => 20000,
            'transp' => 30000,
            'kendaraan' => 10000,
        ])->assertCreated();

        $calc = $res->json('data.calc');
        $this->assertEquals(50000, $calc['simp']);
        $this->assertEquals(50000, $calc['adm']);
        $this->assertEquals(1200000, $calc['drop_120']);
        $this->assertEquals(1600000, $calc['jml']);
        $this->assertEquals(1060000, $calc['jml2']);
        $this->assertEquals(1040000, $calc['tunai']);
        $this->assertEquals(75, $calc['persen']);
        $this->assertEquals(28840000, $calc['saldo_akhir']); // 28,810,000 + 50,000 - 20,000
        $this->assertEquals(28510000, $calc['saldo_akhir_pimpinan']); // 28,810,000 + 1,200,000 - 1,500,000
        $this->assertEquals('added', $res->json('kasSyncStatus'));

        $this->assertDatabaseHas('cash_transactions', [
            'source_rekap_id' => $res->json('data.id'),
            'source_type' => 'rekap_casbon',
            'type' => 'keluar',
            'amount' => 500000,
        ]);
        $this->assertEquals(1, RekapRecord::count());
        $this->assertEquals(1, CashTransaction::count());
    }

    public function test_admin_staff_is_restricted_to_own_branch(): void
    {
        $this->postJson('/api/login', [
            'username' => 'titindh',
            'password' => 'titin 2026',
        ])->assertOk()
            ->assertJsonPath('user.branchId', 'br-pyk');

        // Payakumbuh staff cannot write to Padang resort
        $this->postJson('/api/records', [
            'resortId' => 'rs-pdg-1',
            'tanggal' => '2026-01-02',
            'stort' => 100000,
        ])->assertStatus(403);

        // Payakumbuh staff only sees their 8 resorts
        $this->getJson('/api/resorts')
            ->assertOk()
            ->assertJsonCount(8, 'data');
    }

    public function test_state_sync_persists_records_and_prunes_deleted(): void
    {
        $this->postJson('/api/login', [
            'username' => 'ham260199',
            'password' => 'akuaja001',
        ])->assertOk();

        $this->postJson('/api/state/sync', [
            'pruneMissing' => true,
            'records' => [[
                'id' => 'rec-sync-1',
                'resortId' => 'rs-pyk-1',
                'tanggal' => '2026-01-05',
                'target' => 1000000,
                'stort' => 1000000,
                'drop' => 500000,
                'casbon' => 0,
                'aut' => 0,
                'transp' => 0,
                'kendaraan' => 0,
            ]],
        ])->assertOk();

        $this->assertDatabaseHas('rekap_records', [
            'id' => 'rec-sync-1',
            'simp' => 25000,
            'adm' => 25000,
            'drop_120' => 600000,
        ]);

        // Prune record
        $this->postJson('/api/state/sync', [
            'pruneMissing' => true,
            'records' => [],
        ])->assertOk();

        $this->assertDatabaseMissing('rekap_records', ['id' => 'rec-sync-1']);
    }
}
