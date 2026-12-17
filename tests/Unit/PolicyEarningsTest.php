<?php

namespace Tests\Unit;

use App\Services\PolicyEarnings;
use Illuminate\Database\Capsule\Manager;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\TestCase;

class PolicyEarningsTest extends TestCase
{
    private Manager $database;
    private $originalResolver;
    private $originalDb;

    protected function setUp(): void
    {
        parent::setUp();
        $this->originalDb = DB::getFacadeRoot();
        $this->originalResolver = Model::getConnectionResolver();
        $this->database = new Manager();
        $this->database->addConnection(['driver' => 'sqlite', 'database' => ':memory:']);
        $manager = $this->database->getDatabaseManager();
        Model::setConnectionResolver($manager);
        DB::swap($manager);
        DB::statement('CREATE TABLE policies (id INTEGER PRIMARY KEY, user_id INTEGER, created_by INTEGER,
            policy_number TEXT, policy_number_no TEXT, holder_id INTEGER, company_id INTEGER,
            start_date TEXT, end_date TEXT, agent_commission_percentage NUMERIC, commissionable_on TEXT,
            commissionable_premium NUMERIC, premium_amount NUMERIC, payment_date TEXT, created_at TEXT,
            agent_commission_amount NUMERIC, agent_commission NUMERIC, deleted_at TEXT)');
        DB::statement('CREATE TABLE commission_entries (id INTEGER PRIMARY KEY, policy_id INTEGER,
            entry_date TEXT, payment_status TEXT, pay_out_amount NUMERIC, commission_amount NUMERIC)');
    }

    protected function tearDown(): void
    {
        DB::swap($this->originalDb);
        if ($this->originalResolver) {
            Model::setConnectionResolver($this->originalResolver);
        } else {
            Model::unsetConnectionResolver();
        }
        parent::tearDown();
    }

    public function test_selected_member_gets_policy_amount_once_and_history_matches_after_edit(): void
    {
        DB::table('policies')->insert([
            'id' => 1, 'user_id' => 7, 'created_by' => 8, 'policy_number_no' => 'PN90876IK',
            'commissionable_premium' => 12000, 'agent_commission_percentage' => 8,
            'agent_commission_amount' => 960,
        ]);
        foreach ([100, 240] as $ruleAmount) {
            DB::table('commission_entries')->insert(['policy_id' => 1, 'payment_status' => 'pending', 'pay_out_amount' => $ruleAmount]);
        }
        $service = new PolicyEarnings();
        $totals = $service->totals([7, 8]);
        self::assertFalse($totals->has(8));
        self::assertEquals(91200, $totals[7]->net);
        self::assertEquals(96000, $totals[7]->gross);
        $history = $service->history(7);
        self::assertSame(1, $history->total());
        self::assertSame('PN90876IK', $history->first()->policy_number_no);
        self::assertEquals($totals[7]->net, $history->first()->net_paise);

        DB::table('policies')->where('id', 1)->update(['user_id' => 8, 'agent_commission_amount' => 200]);
        self::assertTrue($service->totals([7])->isEmpty());
        self::assertEquals(19000, $service->totals([8])[8]->net);
    }

    public function test_rounding_is_per_policy_and_cancelled_deleted_and_zero_amounts_are_excluded(): void
    {
        foreach ([1 => 10.10, 2 => 10.10, 3 => 400, 4 => 500, 5 => 0, 6 => null] as $id => $amount) {
            DB::table('policies')->insert(['id' => $id, 'user_id' => 7, 'agent_commission_amount' => $amount,
                'deleted_at' => $id === 4 ? '2026-12-01' : null]);
            DB::table('commission_entries')->insert(['policy_id' => $id, 'payment_status' => $id === 3 ? 'cancelled' : 'paid', 'pay_out_amount' => 100]);
        }
        $service = new PolicyEarnings();
        $total = $service->totals([7])[7];
        self::assertEquals(3, $total->policy_count);
        self::assertEquals(11420, $total->net);
        self::assertEquals($total->net, $service->history(7)->sum('net_paise'));
    }

    public function test_policy_without_an_entry_uses_the_selected_commission_base_and_keeps_renewal_terms(): void
    {
        foreach ([1, 2] as $id) {
            DB::table('policies')->insert([
                'id' => $id, 'user_id' => 7, 'policy_number_no' => 'PN123',
                'commissionable_premium' => 12000, 'premium_amount' => 16000,
                'agent_commission_percentage' => 8, 'commissionable_on' => 'OD',
            ]);
        }
        $service = new PolicyEarnings();
        self::assertEquals(182400, $service->totals([7])[7]->net);
        self::assertSame(2, $service->history(7)->total());
    }
}
