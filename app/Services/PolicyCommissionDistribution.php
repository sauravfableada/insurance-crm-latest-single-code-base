<?php

namespace App\Services;

final class PolicyCommissionDistribution
{
    public static function calculate(array $data): array
    {
        $basis = match ($data['commissionable_on'] ?? null) {
            'OD' => $data['premium_own_damage'] ?? 0,
            'TP' => $data['premium_liability'] ?? 0,
            default => $data['premium_amount'],
        };
        $result['commissionable_premium'] = $basis;
        $companyRate = (float) ($data['company_commission_percentage'] ?? 0);
        $agentRate = (float) ($data['agent_commission_percentage'] ?? 0);
        foreach (['company' => $companyRate, 'agent' => $agentRate, 'own' => max(0, $companyRate - $agentRate)] as $role => $rate) {
            $result[$role.'_commission_percentage'] = round($rate, 2);
            $result[$role.'_commission_amount'] = round((float) $basis * $rate / 100, 2);
        }
        $result['agent_commission'] = $result['agent_commission_amount'];

        return $result;
    }
}
