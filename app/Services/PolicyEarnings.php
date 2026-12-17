<?php

namespace App\Services;

use App\Models\Policy;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PolicyEarnings
{
    // Totals and history share one row per policy, including earlier renewal terms.
    private function rows(array $memberIds): Builder
    {
        $latest = DB::table('commission_entries')
            ->selectRaw('policy_id, MAX(id) AS entry_id')
            ->whereNotNull('policy_id')
            ->groupBy('policy_id');

        $policies = DB::table('policies as p')
            ->leftJoinSub($latest, 'latest', 'latest.policy_id', '=', 'p.id')
            ->leftJoin('commission_entries as e', 'e.id', '=', 'latest.entry_id')
            ->whereIn('p.user_id', $memberIds)
            ->whereNull('p.deleted_at')
            ->select([
                'p.id', 'p.user_id', 'p.policy_number', 'p.policy_number_no', 'p.holder_id',
                'p.company_id', 'p.start_date', 'p.end_date', 'p.agent_commission_percentage',
                'p.commissionable_on', 'p.commissionable_premium', 'p.premium_amount',
            ])
            ->selectRaw('COALESCE(e.entry_date, p.payment_date, p.created_at) AS earned_on')
            ->selectRaw("COALESCE(e.payment_status, 'pending') AS earning_status")
            // An explicit policy amount (even zero) takes precedence over the default payout rule.
            ->selectRaw('ROUND(COALESCE(p.agent_commission_amount, p.agent_commission,
                p.agent_commission_percentage * COALESCE(p.commissionable_premium, p.premium_amount) / 100.0,
                NULLIF(e.pay_out_amount, 0), e.commission_amount, 0) * 100) AS gross_paise');

        // Round each policy separately, just like Commission Distribution After TDS.
        return DB::query()->fromSub($policies, 'earnings')
            ->select('earnings.*')
            ->selectRaw("CASE WHEN earning_status IN ('pending', 'approved', 'paid')
                THEN ROUND(gross_paise * 95 / 100.0) ELSE 0 END AS net_paise")
            ->where('gross_paise', '>', 0);
    }

    public function totals(array $memberIds): Collection
    {
        return DB::query()->fromSub($this->rows($memberIds), 'items')
            ->select('user_id')
            ->selectRaw('COUNT(*) AS policy_count, SUM(gross_paise) AS gross, SUM(net_paise) AS net')
            ->whereIn('earning_status', ['pending', 'approved', 'paid'])
            ->groupBy('user_id')->get()->keyBy('user_id');
    }

    public function history(int $memberId): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return Policy::query()->fromSub($this->rows([$memberId]), 'policies')
            ->with(['holder:id,name', 'company:id,name'])
            ->orderByDesc('earned_on')->orderByDesc('id')->paginate(25);
    }
}
