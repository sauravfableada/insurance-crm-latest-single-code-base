<?php

namespace TestsUnit;

use App\Services\PolicyCommissionDistribution;
use PHPUnit\Framework\TestCase;

class PolicyCommissionDistributionTest extends TestCase
{
    public function test_distribution_uses_the_selected_basis_and_excludes_tax(): void
    {
        $data = [
            'total_premium' => 1180, 'premium_amount' => 1000,
            'premium_own_damage' => 750, 'premium_liability' => 250,
            'company_commission_percentage' => 10, 'agent_commission_percentage' => 4,
        ];
        foreach (['OD' => 750, 'TP' => 250, 'Net Amount' => 1000] as $on => $base) {
            $result = PolicyCommissionDistribution::calculate($data + ['commissionable_on' => $on]);
            self::assertSame($base, $result['commissionable_premium']);
            self::assertEquals($base * .1, $result['company_commission_amount']);
            self::assertEquals($base * .04, $result['agent_commission']);
            self::assertEquals($base * .06, $result['own_commission_amount']);
        }
    }
}
