<?php

namespace App\Services;

use App\Models\Plan;
use Carbon\Carbon;

class BillingAnchorService
{
    public const MODE_KEEP_ANCHOR_CHARGE_ALL = 'keep_anchor_charge_all';
    public const MODE_KEEP_ANCHOR_NEGOTIATE = 'keep_anchor_negotiate';
    public const MODE_RESET_ANCHOR = 'reset_anchor';

    /**
     * Resolve the fixed billing anchor day (1 - 31).
     */
    public function getAnchorDay(Plan|array $plan): int
    {
        if ($plan instanceof Plan) {
            $day = (int) ($plan->billing_anchor_day ?? 0);
            if ($day >= 1 && $day <= 31) {
                return $day;
            }

            if (!empty($plan->start_date)) {
                return (int) Carbon::parse($plan->start_date)->day;
            }

            if (!empty($plan->end_date)) {
                return (int) Carbon::parse($plan->end_date)->day;
            }
        } elseif (is_array($plan)) {
            $day = (int) ($plan['billing_anchor_day'] ?? 0);
            if ($day >= 1 && $day <= 31) {
                return $day;
            }

            if (!empty($plan['start_date'])) {
                return (int) Carbon::parse($plan['start_date'])->day;
            }

            if (!empty($plan['end_date'])) {
                return (int) Carbon::parse($plan['end_date'])->day;
            }
        }

        return 1;
    }

    /**
     * Step forward 1 billing cycle while preserving anchor day with month-end clamping.
     * E.g. Anchor = 31: Jan 31 -> Feb 28/29 -> Mar 31 -> Apr 30 -> May 31.
     */
    public function stepForwardOneCycle(Carbon $currentDate, int $anchorDay, string $billingCycle = 'monthly', int $stepCount = 1): Carbon
    {
        $cycle = strtolower(trim($billingCycle));
        $monthsToAdd = 1;

        if (preg_match('/(\d+)\s*(month|year|day|week)/i', $cycle, $m)) {
            $num = (int) $m[1];
            $unit = strtolower($m[2]);
            if (str_starts_with($unit, 'year')) {
                $monthsToAdd = $num * 12;
            } elseif (str_starts_with($unit, 'month')) {
                $monthsToAdd = $num;
            } elseif (str_starts_with($unit, 'week')) {
                return $currentDate->copy()->addWeeks($num * $stepCount)->startOfDay();
            } else {
                return $currentDate->copy()->addDays($num * $stepCount)->startOfDay();
            }
        } elseif (str_contains($cycle, 'year') || str_contains($cycle, 'annual')) {
            $monthsToAdd = 12;
        } elseif (str_contains($cycle, 'quarter')) {
            $monthsToAdd = 3;
        } elseif (str_contains($cycle, 'half') || str_contains($cycle, 'semi')) {
            $monthsToAdd = 6;
        }

        $totalMonths = $monthsToAdd * $stepCount;

        // Calculate target year and month
        $currentYear = $currentDate->year;
        $currentMonth = $currentDate->month;

        $targetMonthRaw = $currentMonth + $totalMonths;
        $targetYear = $currentYear + (int) floor(($targetMonthRaw - 1) / 12);
        $targetMonth = (($targetMonthRaw - 1) % 12) + 1;

        // Clamp to days in target month (e.g. Feb 28/29, April 30, March 31)
        $daysInTargetMonth = Carbon::createFromDate($targetYear, $targetMonth, 1)->daysInMonth;
        $targetDay = min($anchorDay, $daysInTargetMonth);

        return Carbon::createFromDate($targetYear, $targetMonth, $targetDay)->startOfDay();
    }

    /**
     * Resolve single-cycle unit renewal price from plan.
     */
    public function getUnitRenewalPrice(Plan $plan): float
    {
        if (isset($plan->renewal_price) && (float) $plan->renewal_price > 0) {
            return (float) $plan->renewal_price;
        }

        if (isset($plan->base_amount) && (float) $plan->base_amount > 0) {
            return (float) $plan->base_amount;
        }

        if (isset($plan->price) && (float) $plan->price > 0) {
            return (float) $plan->price;
        }

        if (isset($plan->final_price) && (float) $plan->final_price > 0) {
            return (float) $plan->final_price;
        }

        if (isset($plan->total_amount) && (float) $plan->total_amount > 0) {
            return (float) $plan->total_amount;
        }

        return 0.0;
    }

    /**
     * Calculate automatic renewal schedule and overdue cycles for a plan.
     * Stepping begins from current end_date and continues until cursor > today.
     */
    public function calculateRenewalSchedule(Plan $plan, ?Carbon $asOfDate = null): array
    {
        $today = $asOfDate ? $asOfDate->copy()->startOfDay() : Carbon::today()->startOfDay();
        $anchorDay = $this->getAnchorDay($plan);
        $cycle = $plan->duration ?: 'month';
        $unitAmount = $this->getUnitRenewalPrice($plan);

        $previousEndDate = !empty($plan->end_date)
            ? Carbon::parse($plan->end_date)->startOfDay()
            : (!empty($plan->start_date) ? Carbon::parse($plan->start_date)->startOfDay() : $today->copy());

        $cursor = $previousEndDate->copy();
        $totalCycles = 0;
        $overdueCycles = 0;
        $maxCycles = 120; // 10 years safety clamp

        do {
            $nextCursor = $this->stepForwardOneCycle($cursor, $anchorDay, $cycle);
            $totalCycles++;
            if ($nextCursor->lessThanOrEqualTo($today)) {
                $overdueCycles++;
            }
            $cursor = $nextCursor;
        } while ($cursor->lessThanOrEqualTo($today) && $totalCycles < $maxCycles);

        if ($totalCycles === 0) {
            $totalCycles = 1;
            $cursor = $this->stepForwardOneCycle($previousEndDate, $anchorDay, $cycle);
        }

        $expectedBaseAmount = round($unitAmount * $totalCycles, 2);

        return [
            'plan_id'              => $plan->id,
            'plan_name'            => $plan->name,
            'billing_anchor_day'   => $anchorDay,
            'start_date'           => $plan->start_date ? Carbon::parse($plan->start_date)->toDateString() : null,
            'previous_end_date'    => $previousEndDate->toDateString(),
            'suggested_end_date'   => $cursor->toDateString(),
            'total_cycles'         => $totalCycles,
            'overdue_cycles'       => $overdueCycles,
            'current_cycles'       => max(1, $totalCycles - $overdueCycles),
            'unit_renewal_price'   => $unitAmount,
            'expected_base_amount' => $expectedBaseAmount,
            'is_overdue'           => $overdueCycles > 0,
        ];
    }
}
