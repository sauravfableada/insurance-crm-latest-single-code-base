@extends('layouts.app')

@section('title', 'My Plan Details')

@section('content')
<style>
    /* Ensure modal close buttons always show cross icon clearly, with and without hover */
    .modal .btn-close-custom {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 32px !important;
        height: 32px !important;
        min-width: 32px !important;
        border-radius: 50% !important;
        border: none !important;
        outline: none !important;
        font-size: 15px !important;
        cursor: pointer !important;
        transition: all 0.2s ease-in-out !important;
        padding: 0 !important;
        line-height: 1 !important;
        text-decoration: none !important;
    }

    /* White close button variant (for colored/dark headers) */
    .modal .btn-close-custom.btn-close-white-style {
        background-color: rgba(255, 255, 255, 0.2) !important;
        color: #ffffff !important;
    }
    .modal .btn-close-custom.btn-close-white-style:hover {
        background-color: rgba(255, 255, 255, 0.35) !important;
        color: #ffffff !important;
        transform: scale(1.08);
    }

    /* Dark/Light close button variant (for white/light headers) */
    .modal .btn-close-custom.btn-close-dark-style {
        background-color: #f1f3f5 !important;
        color: #495057 !important;
    }
    .modal .btn-close-custom.btn-close-dark-style:hover {
        background-color: #e9ecef !important;
        color: #212529 !important;
        transform: scale(1.08);
    }

    /* Compact scroll-free features grid */
    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 6px 8px;
    }
    .feature-chip {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 6px 10px;
        display: flex;
        align-items: center;
        transition: all 0.15s ease-in-out;
    }
    .feature-chip:hover {
        background: #ffffff;
        border-color: #cbd5e1;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        transform: translateY(-1px);
    }
    .feature-check-icon {
        width: 18px;
        height: 18px;
        min-width: 18px;
        border-radius: 50%;
        background-color: #e6f9ed;
        color: #16a34a;
        font-size: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-right: 8px;
    }
    .plan-hero-card,
    .plan-hero-card strong,
    .plan-hero-card span {
        color: #ffffff !important;
    }
    @media (max-width: 767.98px) {
        .plan-amount-box {
            width: 100%;
        }
    }
</style>
<div class="content py-2 px-3">
    <div class="page-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-3 pb-1">
        <div class="page-title">
            <h4 style="font-weight: 700; color: #1e293b; margin-bottom: 2px; font-size: 18px;">My Plan Details</h4>
            <span style="color: #64748b; font-size: 12px;">Overview of your active subscription plan and limits</span>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <button type="button" class="btn text-white fw-semibold btn-sm px-3 py-1.5 shadow-sm" style="background-color: #eb5e28; border-radius: 6px; font-size: 12px;" data-bs-toggle="modal" data-bs-target="#invoicesListModal">
                <i class="fas fa-file-pdf me-1"></i> Download Invoice
            </button>
            @php
                $daysLeftForRenewBtn = 999;
                try {
                    if ($plan->end_date) {
                        $daysLeftForRenewBtn = \Carbon\Carbon::now()->startOfDay()->diffInDays(\Carbon\Carbon::parse($plan->end_date)->startOfDay(), false);
                    }
                } catch (\Throwable $e) {}
            @endphp
            @if($daysLeftForRenewBtn <= 10)
            <button type="button" class="btn btn-outline-success fw-semibold btn-sm px-3 py-1.5 shadow-sm" style="border-radius: 6px; font-size: 12px;" data-bs-toggle="modal" data-bs-target="#renewPlanModal">
                <i class="fas fa-sync-alt me-1"></i> Renew Plan
            </button>
            @endif
            <!-- <button type="button" class="btn text-white fw-semibold btn-sm px-3 py-1.5 shadow-sm" style="background: linear-gradient(135deg, #6366f1, #4f46e5); border-radius: 6px; font-size: 12px;" data-bs-toggle="modal" data-bs-target="#upgradePlanModal" onclick="loadUpgradePlans()">
                <i class="fas fa-arrow-up me-1"></i> Upgrade Plan
            </button> -->
            <button type="button" class="btn btn-sm px-3 py-1.5 shadow-sm" data-bs-toggle="modal" data-bs-target="#planHistoryModal" style="color: #24355c; border: 1px solid #24355c; background-color: #fff; font-weight: 600; border-radius: 6px; font-size: 12px;">
                <i class="fas fa-history me-1"></i> Plan History
            </button>
            <a href="javascript:history.back()" class="btn btn-sm px-3 py-1.5 shadow-sm" style="background-color: #d27936; color: #fff; font-weight: 600; border-radius: 6px; font-size: 12px;">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>
        </div>
    </div>

    @php
        $anchorService = app(\App\Services\BillingAnchorService::class);
        $sched = isset($renewalSchedule) && is_array($renewalSchedule)
            ? $renewalSchedule
            : $anchorService->calculateRenewalSchedule($plan);

        $anchorDay = $sched['billing_anchor_day'] ?? ($plan->billing_anchor_day ?? ($plan->start_date ? \Carbon\Carbon::parse($plan->start_date)->day : 1));
        $totalCycles = $sched['total_cycles'] ?? 1;
        $overdueCycles = $sched['overdue_cycles'] ?? 0;
        $unitRenewalPrice = (isset($baseRenewalPrice) && (float)$baseRenewalPrice > 0)
            ? (float)$baseRenewalPrice
            : ($sched['unit_renewal_price'] ?? ($plan->renewal_price ?? ($plan->base_amount ?? $plan->price ?? 0)));
        if ($unitRenewalPrice <= 0) {
            $unitRenewalPrice = (float)($plan->final_price ?? ($plan->base_amount ?? ($plan->total_amount ?? $plan->price ?? 199)));
        }

        $previousEndDateRaw = $sched['previous_end_date'] ?? ($plan->end_date ? \Carbon\Carbon::parse($plan->end_date)->format('Y-m-d') : \Carbon\Carbon::today()->format('Y-m-d'));
        $todayRaw = \Carbon\Carbon::today()->format('Y-m-d');

        // Fixed Anchor Date calculation (e.g. Day 28 from initial purchase start_date)
        $daysInThisMonth = \Carbon\Carbon::today()->daysInMonth;
        $clampedAnchorDay = min($anchorDay, $daysInThisMonth);
        $anchorRenewalDateRaw = \Carbon\Carbon::today()->setDay($clampedAnchorDay)->format('Y-m-d');
        $defaultRenewalDate = $anchorRenewalDateRaw;

        // Modal initial values: calculated strictly according to cycle charge
        $initialCyclesToCharge = max(1, $totalCycles);

        // Suggested end date starts from anchorRenewalDateRaw and advances by initialCyclesToCharge
        // e.g. 2026-11-28 + 1 month = 2026-12-28 (12/28/2026)
        $suggestedEndDateRaw = $anchorService->stepForwardOneCycle(
            \Carbon\Carbon::parse($anchorRenewalDateRaw),
            $anchorDay,
            $plan->duration ?: 'month',
            $initialCyclesToCharge
        )->format('Y-m-d');

        $adminExplicitWithoutGst = (isset($tenant['gst_type']) && strtolower(str_replace('_', '', (string)$tenant['gst_type'])) === 'withoutgst')
            || (isset($tenant['is_gst']) && !$tenant['is_gst'])
            || (isset($plan->gst_type) && strtolower(str_replace('_', '', (string)$plan->gst_type)) === 'withoutgst')
            || (isset($plan->is_gst) && !$plan->is_gst);

        $isTenantGst = $adminExplicitWithoutGst
            ? false
            : (isset($isRenewalWithGst)
                ? (bool) $isRenewalWithGst
                : (bool) ((method_exists($plan, 'hasGst') && $plan->hasGst()) || !empty($plan->tax_amount) || tenant('is_gst') || strtolower(str_replace('_', '', (string)(tenant('gst_type') ?? ''))) === 'withgst'));
        $tenantGstRate = ($isTenantGst && isset($renewalGstRate) && (float)$renewalGstRate > 0)
            ? (float) $renewalGstRate
            : ($isTenantGst ? (float) ($plan->gst_rate ?? (tenant('gst_rate') ?? (tenant('gst_percentage') ?? 18))) : 0.0);
        if ($isTenantGst && $tenantGstRate <= 0) {
            $tenantGstRate = 18.0;
        }
        $gstRateLabel = rtrim(rtrim(number_format($tenantGstRate, 2, '.', ''), '0'), '.');
        $planDaysRemaining = 0;
        $isFutureOrToday = false;
        if ($plan->end_date) {
            $endDate = \Carbon\Carbon::parse($plan->end_date)->startOfDay();
            $now = \Carbon\Carbon::now()->startOfDay();
            $planDaysRemaining = $now->diffInDays($endDate, false); 
            $isFutureOrToday = $endDate->greaterThanOrEqualTo($now);
        }
        $currentCycle = strtolower(trim((string)($plan->duration ?? 'month')));

        $extendedRenewalDate = !empty($suggestedEndDateRaw)
            ? \Carbon\Carbon::parse($suggestedEndDateRaw)->format('d-m-Y')
            : ($plan->end_date ? \Carbon\Carbon::parse($plan->end_date)->addMonth()->format('d-m-Y') : \Carbon\Carbon::today()->addMonth()->format('d-m-Y'));

        $latestPayment = !empty($paymentHistory) && is_array($paymentHistory) ? ($paymentHistory[0] ?? null) : null;
        $displayRenewalMode = (!empty($latestPayment['anchor_mode']) && $latestPayment['anchor_mode'] === 'reset_anchor')
            ? 'Reset Anchor'
            : 'Keep Anchor';

        // Unit renewal amount: include GST when GST is applied
        $unitRenewalTax = $isTenantGst ? round(($unitRenewalPrice * $tenantGstRate) / 100, 2) : 0.0;
        $displayRenewalAmount = $isTenantGst ? round($unitRenewalPrice + $unitRenewalTax, 2) : $unitRenewalPrice;

        // Current active plan amount (base, GST, total)
        $displayPlanHasGst = $adminExplicitWithoutGst
            ? false
            : (isset($planHasGst)
                ? (bool) $planHasGst
                : (bool) ((method_exists($plan, 'hasGst') && $plan->hasGst()) || ((float)($plan->tax_amount ?? $plan->gst_amount ?? 0) > 0) || $isTenantGst));
        $displayPlanGstRate = ($displayPlanHasGst && isset($planGstRate) && (float)$planGstRate > 0)
            ? (float) $planGstRate
            : ($displayPlanHasGst ? (float)($plan->gst_rate ?? ($plan->gst_percentage ?? ($tenantGstRate > 0 ? $tenantGstRate : 18))) : 0.0);
        if ($displayPlanHasGst && $displayPlanGstRate <= 0) {
            $displayPlanGstRate = 18.0;
        }
        $displayPlanGstRateLabel = rtrim(rtrim(number_format($displayPlanGstRate, 2, '.', ''), '0'), '.');

        $displayPlanBaseAmount = isset($planBaseAmount)
            ? (float) $planBaseAmount
            : (float) ($plan->base_amount ?: ($plan->price ?? ($plan->final_price ?? 0)));
        $displayPlanTaxAmount = isset($planTaxAmount)
            ? (float) $planTaxAmount
            : ($displayPlanHasGst ? (float) ($plan->tax_amount ?? ($plan->gst_amount ?? 0)) : 0.0);
        $displayPlanTotalAmount = isset($planTotalAmount)
            ? (float) $planTotalAmount
            : (float) ($plan->total_amount ?? ($plan->total_price ?? 0));

        if ($displayPlanBaseAmount <= 0 && $displayPlanTotalAmount > 0) {
            if ($displayPlanTaxAmount > 0 && $displayPlanTotalAmount > $displayPlanTaxAmount) {
                $displayPlanBaseAmount = round($displayPlanTotalAmount - $displayPlanTaxAmount, 2);
            } elseif ($displayPlanHasGst && $displayPlanGstRate > 0) {
                $displayPlanBaseAmount = round(($displayPlanTotalAmount * 100) / (100 + $displayPlanGstRate), 2);
                $displayPlanTaxAmount = round($displayPlanTotalAmount - $displayPlanBaseAmount, 2);
            } else {
                $displayPlanBaseAmount = $displayPlanTotalAmount;
            }
        }
        if ($displayPlanHasGst && $displayPlanTaxAmount <= 0 && $displayPlanBaseAmount > 0) {
            if ($displayPlanTotalAmount > $displayPlanBaseAmount) {
                $displayPlanTaxAmount = round($displayPlanTotalAmount - $displayPlanBaseAmount, 2);
            } elseif ($displayPlanGstRate > 0) {
                $displayPlanTaxAmount = round(($displayPlanBaseAmount * $displayPlanGstRate) / 100, 2);
            }
        }
        if ($displayPlanTotalAmount <= 0) {
            $displayPlanTotalAmount = $displayPlanHasGst
                ? round($displayPlanBaseAmount + $displayPlanTaxAmount, 2)
                : $displayPlanBaseAmount;
        }

        // Modal initial values: calculated strictly according to cycle charge
        $initialCyclesToCharge = max(1, $totalCycles);
        $initialExpectedBase = round($unitRenewalPrice * $initialCyclesToCharge, 2);
        $initialTaxAmount = $isTenantGst ? round($initialExpectedBase * $tenantGstRate / 100, 2) : 0;
        $initialTotalPayable = round($initialExpectedBase + $initialTaxAmount, 2);
    @endphp

    <div class="card mb-2.5 border-0 shadow-sm plan-hero-card" style="background: linear-gradient(135deg, #1e293b 0%, #24355c 50%, #d27936 100%); color: white; border-radius: 10px;">
        <div class="card-body py-2.5 px-3.5">
            <div class="d-flex justify-content-between align-items-center flex-wrap flex-md-nowrap gap-2">
                <div class="flex-grow-1" style="min-width: 0;">
                    <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                        <h3 class="mb-0 text-white text-capitalize" style="font-weight: 700; font-size: 21px;">{{ $plan->name }}</h3>
                        @if($planDaysRemaining <= 30)
                        <span class="badge rounded-pill" style="background-color: rgba(243, 156, 18, 0.25); color: #ffd166; border: 1px solid #ffd166; padding: 3px 10px; font-weight: 600; font-size: 11px;">
                            <i class="fas fa-exclamation-triangle me-1"></i> {{ $planDaysRemaining > 0 ? $planDaysRemaining . ' days left' : 'Expired' }}
                        </span>
                        @endif
                        <span class="badge rounded-pill" style="background-color: rgba(255, 255, 255, 0.18); color: #fff; border: 1px solid rgba(255, 255, 255, 0.35); padding: 3px 10px; font-weight: 600; font-size: 11px;">
                            Renewal: ₹{{ number_format($displayRenewalAmount, 2) }}{{ ($isTenantGst && $unitRenewalTax > 0) ? ' (Incl. ' . $gstRateLabel . '% GST)' : '' }}
                        </span>
                    </div>

                    <div class="mb-1.5 text-capitalize" style="opacity: 0.85; font-size: 12.5px;">{{ $plan->subtitle ?? ('Purchased By ' . (auth()->user()->name ?? 'Radhi Lakhani')) }}</div>

                    <!-- Row 1: Dates & Anchor -->
                    <div class="d-flex gap-3 row-gap-1 flex-wrap align-items-center mb-1 text-white" style="font-size: 12px; font-weight: 500; color: #ffffff !important;">
                        <span><i class="far fa-calendar-alt text-warning me-1"></i> <strong>Start:</strong> {{ $plan->start_date ? \Carbon\Carbon::parse($plan->start_date)->format('d-m-Y') : 'N/A' }}</span>
                        <span><i class="far fa-calendar-alt text-warning me-1"></i> <strong>End:</strong> {{ $plan->end_date ? \Carbon\Carbon::parse($plan->end_date)->format('d-m-Y') : 'N/A' }}</span>
                        <span><i class="fas fa-anchor text-warning me-1"></i> <strong>Billing Anchor Day:</strong> {{ $anchorDay }}th of month</span>
                        <span><i class="fas fa-calendar-check text-warning me-1"></i> <strong>New Renewal Date:</strong> <strong class="text-white">{{ $extendedRenewalDate }}</strong></span>
                    </div>

                    <!-- Row 2: Renewal Mode with Amount & Limits -->
                    <div class="d-flex gap-3 row-gap-1 flex-wrap align-items-center" style="font-size: 12px; font-weight: 500;">
                        <span>
                            <span class="badge rounded-pill" style="background: rgba(255, 209, 102, 0.25); color: #ffd166; border: 1px solid rgba(255, 209, 102, 0.45); padding: 3px 10px; font-size: 11px; font-weight: 600;">
                                <i class="fas fa-anchor me-1"></i> Renewal Mode: {{ $displayRenewalMode }} (₹{{ number_format($displayRenewalAmount, 2) }})
                            </span>
                        </span>
                        @if($plan->user_limit)
                        <span><i class="fas fa-users text-warning me-1"></i> <strong>User Limit:</strong> {{ $plan->user_limit }}</span>
                        @endif
                        @if($plan->branch_limit)
                        <span><i class="fas fa-building text-warning me-1"></i> <strong>Branch Limit:</strong> {{ $plan->branch_limit }}</span>
                        @endif
                    </div>
                </div>

                <!-- Right Current Active Plan Amount Column (Locked to right side, never wraps) -->
                <div class="flex-shrink-0 text-center ms-md-3 mt-2 mt-md-0 plan-amount-box" style="background-color: rgba(255,255,255,0.15); padding: 7px 18px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.15); min-width: 185px;">
                    <div style="font-size: 10px; text-transform: uppercase; letter-spacing: 0.8px; opacity: 0.85; margin-bottom: 2px; font-weight: 600;">Current Plan Amount</div>
                    <h3 class="mb-0 text-white" style="font-weight: 700; font-size: 23px;">₹{{ number_format($displayPlanTotalAmount, 2) }}</h3>
                    @if($displayPlanHasGst && $displayPlanTaxAmount > 0)
                        <div style="font-size: 10.5px; color: rgba(255,255,255,0.9); margin-top: 2px; line-height: 1.3;">
                            Base ₹{{ number_format($displayPlanBaseAmount, 2) }} + {{ $displayPlanGstRateLabel }}% GST ₹{{ number_format($displayPlanTaxAmount, 2) }}
                        </div>
                    @endif
                    <div style="font-size: 11.5px; color: #ffd166; font-weight: 600; margin-top: 1px;">
                        @if($plan->duration == 'month')
                            1 Month
                        @elseif($plan->duration == 'year')
                            1 Year
                        @else
                            {{ $plan->duration }}
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-1" style="border-radius: 10px; border: 1px solid #e2e8f0 !important; background: #ffffff;">
        <div class="card-header bg-white border-bottom py-2 px-3 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <i class="fas fa-check-circle text-success" style="font-size: 15px;"></i>
                <h6 class="mb-0 fw-bold" style="color: #1e293b; font-size: 13.5px;">Included Features</h6>
            </div>
            <span class="badge" style="background-color: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; font-size: 11px; padding: 2px 8px; font-weight: 600; border-radius: 20px;">
                <i class="fas fa-shield-alt me-1"></i> {{ is_array($plan->features) ? count($plan->features) : 0 }} Modules Active
            </span>
        </div>
        <div class="card-body p-2.5">
            @if(is_array($plan->features) && count($plan->features) > 0)
                <div class="features-grid">
                    @foreach($plan->features as $feature)
                        <div class="feature-chip">
                            <span class="feature-check-icon">
                                <i class="fas fa-check"></i>
                            </span>
                            <span class="text-truncate fw-medium" style="color: #334155; font-size: 12px;" title="{{ $feature }}">
                                {{ $feature }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-2 text-center text-muted" style="font-size: 12px;">
                    <i class="fas fa-check-circle text-success me-1"></i> All standard features active for this plan.
                </div>
            @endif
        </div>
    </div>

    <!-- Transaction History Card on Page -->
    <div class="card border-0 shadow-sm mt-3" style="border-radius: 10px; border: 1px solid #e2e8f0 !important;">
        <div class="card-header bg-white border-bottom-0 pt-3 pb-2 px-3.5 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h5 style="font-weight: 700; color: #1e293b; font-size: 15px; margin: 0;">
                    <i class="fas fa-file-invoice-dollar me-2" style="font-size: 16px; color: #24355c;"></i> Transaction History
                </h5>
                <small style="color: #64748b; font-size: 12px;">Verified subscription & renewal payment transactions</small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge" style="background-color: #f1f5f9; color: #24355c; font-weight: 600; padding: 6px 12px; font-size: 12px; border-radius: 6px; border: 1px solid #e2e8f0;">
                    <i class="fas fa-receipt me-1"></i> {{ count($transactions ?? []) }} Transactions
                </span>
                <button type="button" class="btn btn-sm" style="color: #24355c; border: 1px solid #24355c; background-color: #fff; font-weight: 600; border-radius: 6px; font-size: 12px;" data-bs-toggle="modal" data-bs-target="#planHistoryModal">
                    <i class="fas fa-expand-alt me-1"></i> View Full Details
                </button>
            </div>
        </div>
        <div class="card-body p-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="border-collapse: separate; border-spacing: 0 6px;">
                    <thead>
                        <tr style="background-color: #f8fafc; font-size: 12px; color: #475569;">
                            <th style="font-weight: 700; padding: 10px 12px; border-top-left-radius: 6px; border-bottom-left-radius: 6px;"># Txn ID</th>
                            <th style="font-weight: 700; padding: 10px 12px;">Payment Ref ID</th>
                            <th style="font-weight: 700; padding: 10px 12px;">Method</th>
                            <th style="font-weight: 700; padding: 10px 12px;">Type</th>
                            <th style="font-weight: 700; padding: 10px 12px;">Amount</th>
                            <th style="font-weight: 700; padding: 10px 12px;">Period / Description</th>
                            <th style="font-weight: 700; padding: 10px 12px;">Date & Time</th>
                            <th style="font-weight: 700; padding: 10px 12px; border-top-right-radius: 6px; border-bottom-right-radius: 6px;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions ?? [] as $tx)
                            @php
                                $txData = (array) $tx;
                                $status = strtolower($txData['status'] ?? 'pending');
                                $paymentMethod = $txData['payment_method'] ?? 'Razorpay';
                                $paymentType = $txData['payment_type'] ?? 'renewal';
                                $amount = (float)($txData['total_amount'] ?? ($txData['amount'] ?? 0));
                            @endphp
                            <tr style="background-color: #fff; box-shadow: 0 1px 3px rgba(0,0,0,0.03); border: 1px solid #f1f5f9;">
                                <td style="font-weight: 700; color: #24355c; font-size: 12px; padding: 10px 12px; border-top-left-radius: 6px; border-bottom-left-radius: 6px;">
                                    #{{ $txData['id'] ?? '-' }}
                                </td>
                                <td style="padding: 10px 12px; font-size: 12px;">
                                    @if(!empty($txData['razorpay_payment_id']))
                                        <code style="color: #0d6efd; background-color: #f1f5f9; padding: 2px 6px; border-radius: 4px; font-size: 11px; font-family: monospace;">{{ $txData['razorpay_payment_id'] }}</code>
                                    @else
                                        <span class="badge bg-light text-muted" style="border: 1px solid #e2e8f0; font-weight: 500;">Direct / Admin</span>
                                    @endif
                                </td>
                                <td style="padding: 10px 12px; font-size: 12px;">
                                    @if(strtolower($paymentMethod) == 'razorpay' || str_contains(strtolower($paymentMethod), 'razorpay'))
                                        <span class="badge" style="background-color: #02042b; color: #fff; font-size: 11px; padding: 4px 8px; border-radius: 4px;">
                                            <i class="fas fa-credit-card me-1"></i> Razorpay
                                        </span>
                                    @else
                                        <span class="badge" style="background-color: #64748b; color: #fff; font-size: 11px; padding: 4px 8px; border-radius: 4px;">
                                            <i class="fas fa-money-bill-wave me-1"></i> {{ ucfirst($paymentMethod) }}
                                        </span>
                                    @endif
                                </td>
                                <td style="padding: 10px 12px; font-size: 12px;">
                                    @if(strtolower($paymentType) == 'renewal')
                                        <span class="badge" style="background-color: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; font-size: 11px; padding: 4px 8px; border-radius: 4px;">
                                            <i class="fas fa-sync-alt me-1"></i> Renewal
                                        </span>
                                    @else
                                        <span class="badge" style="background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a; font-size: 11px; padding: 4px 8px; border-radius: 4px;">
                                            <i class="fas fa-shopping-cart me-1"></i> Purchase
                                        </span>
                                    @endif
                                </td>
                                <td style="font-weight: 700; color: #16a34a; font-size: 13px; padding: 10px 12px;">
                                    ₹{{ number_format($amount, 2) }}
                                    @if(!empty($txData['tax_amount']) && (float)$txData['tax_amount'] > 0)
                                        <br><small class="text-muted" style="font-size: 10px; font-weight: normal;">Base: ₹{{ number_format((float)($txData['base_amount'] ?? 0), 2) }} + GST: ₹{{ number_format((float)$txData['tax_amount'], 2) }}</small>
                                    @endif
                                </td>
                                <td style="color: #475569; font-size: 12px; padding: 10px 12px;">
                                    @if(!empty($txData['period_start']) && !empty($txData['period_end']))
                                        <div><i class="far fa-calendar-check text-muted me-1"></i> {{ \Carbon\Carbon::parse($txData['period_start'])->format('d-m-Y') }} to {{ \Carbon\Carbon::parse($txData['period_end'])->format('d-m-Y') }}</div>
                                    @elseif(!empty($txData['created_at']))
                                        <div><i class="far fa-calendar-check text-muted me-1"></i> {{ \Carbon\Carbon::parse($txData['created_at'])->format('d-m-Y') }} to {{ \Carbon\Carbon::parse($txData['created_at'])->addYear()->format('d-m-Y') }}</div>
                                    @else
                                        <div>{{ $txData['description'] ?? 'Plan Subscription' }}</div>
                                    @endif
                                </td>
                                <td style="color: #64748b; font-size: 12px; padding: 10px 12px;">
                                    {{ !empty($txData['created_at']) ? \Carbon\Carbon::parse($txData['created_at'])->timezone('Asia/Kolkata')->format('d M Y, h:i A') : 'N/A' }}
                                </td>
                                <td style="padding: 10px 12px; border-top-right-radius: 6px; border-bottom-right-radius: 6px;">
                                    @if($status === 'paid' || $status === 'completed' || $status === 'success')
                                        <span class="badge" style="background-color: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; font-size: 11px; padding: 4px 8px; border-radius: 4px;">
                                            <i class="fas fa-check-circle me-1"></i> Paid
                                        </span>
                                    @elseif($status === 'failed')
                                        <span class="badge" style="background-color: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; font-size: 11px; padding: 4px 8px; border-radius: 4px;">
                                            <i class="fas fa-times-circle me-1"></i> Failed
                                        </span>
                                    @else
                                        <span class="badge" style="background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a; font-size: 11px; padding: 4px 8px; border-radius: 4px;">
                                            <i class="fas fa-clock me-1"></i> {{ ucfirst($status) }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4" style="color: #64748b; border: none;">
                                    <div class="py-3">
                                        <i class="fas fa-receipt fa-2x text-muted mb-2"></i>
                                        <div>No transaction history recorded yet.</div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Renew Plan Modal -->
    <div class="modal fade" id="renewPlanModal" tabindex="-1" aria-labelledby="renewPlanModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 14px; overflow: hidden;">
                <div class="modal-header text-white" style="background: linear-gradient(135deg, #24355c, #2e4374); border-bottom: none; padding: 18px 24px;">
                    <div>
                        <h5 class="modal-title fw-bold" id="renewPlanModalLabel">
                            <i class="fas fa-sync-alt me-2 text-warning"></i> Renew Current Subscription
                        </h5>
                        <div class="small text-white-50">Plan: {{ $plan->name }} &nbsp;|&nbsp; Current Cycle: {{ ucfirst($plan->duration ?? 'Monthly') }}</div>
                    </div>
                    <button type="button" class="btn-close-custom btn-close-white-style" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <!-- Billing Anchor & Renewal Mode Section (Matches Admin Setup Image) -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark mb-2" style="font-size: 14px;">
                            Billing Anchor & Renewal Mode
                        </label>
                        <div class="row g-2">
                            <div class="col-md-4">
                                <div class="renewal-mode-card active p-3 rounded-3 text-start position-relative" id="modeCardKeepAll" onclick="selectRenewalMode('keep_anchor_charge_all')" style="cursor: pointer; border: 2px solid #ea580c; background-color: #fff7ed; transition: all 0.2s;">
                                    <div class="fw-bold" style="color: #1e293b; font-size: 13.5px;">Keep Anchor (All)</div>
                                    <div class="small text-muted mt-1" style="font-size: 12px;">{{ $totalCycles }} cycle{{ $totalCycles > 1 ? 's' : '' }} · Day {{ $anchorDay }}</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="renewal-mode-card p-3 rounded-3 text-start position-relative" id="modeCardNegotiate" onclick="selectRenewalMode('keep_anchor_negotiate')" style="cursor: pointer; border: 1.5px solid #e2e8f0; background-color: #ffffff; transition: all 0.2s;">
                                    <div class="fw-bold" style="color: #1e293b; font-size: 13.5px;">Keep Anchor (Negotiate)</div>
                                    <div class="small text-muted mt-1" style="font-size: 12px;">Waive cycles / discount</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="renewal-mode-card p-3 rounded-3 text-start position-relative" id="modeCardReset" onclick="selectRenewalMode('reset_anchor')" style="cursor: pointer; border: 1.5px solid #e2e8f0; background-color: #ffffff; transition: all 0.2s;">
                                    <div class="fw-bold" style="color: #1e293b; font-size: 13.5px;">Reset Anchor</div>
                                    <div class="small text-muted mt-1" style="font-size: 12px;">Fresh start · Day {{ \Carbon\Carbon::today()->day }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Date Selection Row -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold mb-1">Payment / Renewal Date</label>
                            <div class="input-group">
                                <input type="date" class="form-control" id="renewalDateInput" value="{{ $anchorRenewalDateRaw }}" onchange="onRenewalDateChanged()">
                                <span class="input-group-text bg-white"><i class="far fa-calendar-alt text-muted"></i></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold mb-1">New Validity End Date</label>
                            <div class="input-group">
                                <input type="date" class="form-control" id="newEndDateInput" value="{{ $suggestedEndDateRaw }}" onchange="recalculateTotals()" disabled>
                                <span class="input-group-text bg-white"><i class="far fa-calendar-alt text-muted"></i></span>
                            </div>
                        </div>
                    </div>

                    <!-- Pricing & Cycles Controls -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label text-muted small fw-semibold mb-1">Cycles to Charge</label>
                            <select class="form-select" id="cyclesChargedSelect" onchange="onCyclesChargedChanged()" disabled>
                                @for($i = 1; $i <= max(1, $totalCycles); $i++)
                                    <option value="{{ $i }}" {{ $i == $initialCyclesToCharge ? 'selected' : '' }}>{{ $i }} of {{ $totalCycles }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted small fw-semibold mb-1">Discount (₹)</label>
                            <input type="number" step="any" min="0" class="form-control" id="discountInput" value="0" disabled oninput="onDiscountInputChanged()">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted small fw-semibold mb-1">Final Base (₹)</label>
                            <input type="number" step="any" min="0" class="form-control" id="finalBaseInput" value="{{ $initialExpectedBase }}" disabled oninput="onFinalBaseInputChanged()">
                        </div>
                    </div>

                    <!-- Unit Price & Payment Method -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold mb-1">Unit Cycle Price</label>
                            <input type="text" class="form-control bg-light" readonly value="₹{{ number_format($unitRenewalPrice, 2) }} / {{ ucfirst($plan->duration ?? 'Monthly') }}{{ ($isTenantGst && $unitRenewalTax > 0) ? ' (+ ' . $gstRateLabel . '% GST = ₹' . number_format($displayRenewalAmount, 2) . ')' : '' }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold mb-1">Payment Method</label>
                            <select class="form-select" id="paymentMethodSelect" onchange="onPaymentMethodChanged()">
                                <option value="Razorpay" selected>Razorpay Gateway</option>
                                <option value="Cash">Cash / Offline</option>
                            </select>
                        </div>
                    </div>

                    <!-- Negotiation Notes / Reason (Optional or when exceptions occur) -->
                    <div class="mb-3 d-none" id="notesWrapper">
                        <label class="form-label text-muted small fw-semibold mb-1">Negotiation Notes / Exception Reason</label>
                        <textarea class="form-control" id="negotiationNotesInput" rows="2" placeholder="e.g. Waived 1 overdue month per admin approval"></textarea>
                    </div>

                    <!-- Summary & Tax Breakdown Box -->
                    <div class="bg-light rounded p-3 mb-3 border">
                        <div class="d-flex justify-content-between mb-1" style="font-size: 13.5px;">
                            <span class="text-muted">Calculated Base Amount:</span>
                            <span class="fw-semibold text-dark" id="displayBaseAmount">₹{{ number_format($initialExpectedBase, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1 {{ $isTenantGst ? '' : 'd-none' }}" id="taxRow" style="font-size: 13.5px;">
                            <span class="text-muted">GST ({{ $tenantGstRate }}%):</span>
                            <span class="fw-semibold text-dark" id="displayTaxAmount">₹{{ number_format($initialTaxAmount, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1 d-none text-success" id="discountRow" style="font-size: 13.5px;">
                            <span class="fw-semibold">Discount Applied:</span>
                            <span class="fw-bold" id="displayDiscountAmount">- ₹0.00</span>
                        </div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold" style="font-size: 15px;">Total Payable:</span>
                            <span class="fw-bold fs-4" style="color: #ea580c;" id="displayTotalPayable">₹{{ number_format($initialTotalPayable, 2) }}</span>
                        </div>
                    </div>

                    <div class="alert alert-info py-2 px-3 small d-flex align-items-center mb-0" id="paymentHintAlert">
                        <i class="fas fa-shield-alt text-info me-2 fs-5"></i>
                        <span id="paymentHintText">Secure checkout powered by Razorpay. Plan updates immediately upon verification.</span>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0 px-4 py-3">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn text-white fw-bold px-4" id="btnConfirmRenewal" style="background-color: #24355c;" onclick="processRenewalPayment()">
                        <span class="spinner-border spinner-border-sm me-1 d-none" id="renewalSpinner"></span>
                        <i class="fas fa-lock me-1"></i> <span id="btnPayText">Pay ₹{{ number_format($initialTotalPayable, 2) }} & Renew</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Upgrade Plan Modal -->
    <div class="modal fade" id="upgradePlanModal" tabindex="-1" aria-labelledby="upgradePlanModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 14px; overflow: hidden;">
                <div class="modal-header text-white" style="background: linear-gradient(135deg, #4f46e5, #7c3aed); border-bottom: none; padding: 20px 24px;">
                    <div>
                        <h5 class="modal-title fw-bold" id="upgradePlanModalLabel">
                            <i class="fas fa-rocket me-2 text-warning"></i> Upgrade Your Plan
                        </h5>
                        <p class="mb-0 small text-white-50">Select a membership package to unlock higher user/branch limits and expanded modules.</p>
                    </div>
                    <button type="button" class="btn-close-custom btn-close-white-style" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <div id="upgradeLoadingState" class="text-center py-5">
                        <div class="spinner-border text-primary" role="status"></div>
                        <p class="mt-3 text-muted">Fetching latest available plans from Super Admin...</p>
                    </div>

                    <div id="upgradeErrorState" class="alert alert-danger d-none" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i> <span id="upgradeErrorMessage">Failed to load plans.</span>
                    </div>

                    <div id="upgradePlansContainer" class="row g-3 d-none">
                        <!-- Dynamically populated membership cards -->
                    </div>
                </div>
                <div class="modal-footer bg-light border-0 px-4 py-3">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Invoices List Modal (Triggered by "Download Invoice" button) -->
    <div class="modal fade" id="invoicesListModal" tabindex="-1" aria-labelledby="invoicesListModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 14px; overflow: hidden;">
                <div class="modal-header text-white" style="background-color: #eb5e28; padding: 18px 24px;">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle p-2 bg-white bg-opacity-25 me-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                            <i class="fas fa-file-invoice text-white fs-5"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold text-white mb-0" id="invoicesListModalLabel">Download Subscription Invoices</h5>
                            <p class="mb-0 small text-white-50">Select and download tax invoices & receipts for all your plan purchases and renewals</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close-custom btn-close-white-style" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 140px;">Invoice / Order #</th>
                                    <th>Payment Date</th>
                                    <th>Plan / Description</th>
                                    <th>Type</th>
                                    <th>Amount Paid</th>
                                    <th>Status</th>
                                    <th class="text-center" style="width: 160px;">Download</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(!empty($paymentHistory) && count($paymentHistory) > 0)
                                    @foreach($paymentHistory as $tx)
                                        <tr>
                                            <td>
                                                <span class="badge bg-light text-dark border font-monospace">
                                                    {{ !empty($tx['id']) ? 'INV-' . \Carbon\Carbon::parse($tx['created_at'] ?? now())->format('Y') . '-' . str_pad((string)$tx['id'], 4, '0', STR_PAD_LEFT) : 'INV-CURRENT' }}
                                                </span>
                                            </td>
                                            <td>
                                                <strong>{{ !empty($tx['created_at']) ? \Carbon\Carbon::parse($tx['created_at'])->format('d M Y, h:i A') : 'N/A' }}</strong>
                                            </td>
                                            <td>
                                                <div class="fw-bold text-dark">{{ $plan->name ?? 'Subscription Plan' }}</div>
                                                <small class="text-muted">{{ $tx['description'] ?? ($tx['razorpay_order_id'] ?? 'Subscription') }}</small>
                                            </td>
                                            <td>
                                                <span class="badge {{ ($tx['payment_type'] ?? '') === 'renewal' ? 'bg-info text-white' : 'bg-primary text-white' }}" style="text-transform: uppercase;">
                                                    {{ $tx['payment_type'] ?? 'Purchase' }}
                                                </span>
                                            </td>
                                            <td class="fw-bold text-dark">
                                                @php
                                                    $invTotal = (float) ($tx['total_amount'] ?? ($tx['amount'] ?? 0));
                                                    $invTax = (float) ($tx['tax_amount'] ?? 0);
                                                    $invBase = (float) ($tx['base_amount'] ?? ($invTax > 0 ? max(0, round($invTotal - $invTax, 2)) : $invTotal));
                                                @endphp
                                                ₹{{ number_format($invTotal, 2) }}
                                                @if($invTax > 0)
                                                    <br><small class="text-muted" style="font-size: 10px; font-weight: normal;">Base: ₹{{ number_format($invBase, 2) }} + GST: ₹{{ number_format($invTax, 2) }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                @php
                                                    $st = strtolower(trim((string) ($tx['status'] ?? 'paid')));
                                                @endphp
                                                @if(in_array($st, ['paid', 'completed', 'success']))
                                                    <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i> Paid</span>
                                                @elseif($st === 'pending')
                                                    <span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i> Pending</span>
                                                @else
                                                    <span class="badge bg-danger"><i class="fas fa-times-circle me-1"></i> {{ ucfirst($st) }}</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('plans.invoice.pdf', ['transaction_id' => $tx['id'] ?? null]) }}" target="_blank" class="btn btn-sm text-white fw-semibold" style="background-color: #eb5e28; border-radius: 6px; padding: 6px 14px;">
                                                    <i class="fas fa-download me-1"></i> Download PDF
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td>
                                            <span class="badge bg-light text-dark border font-monospace">
                                                INV-{{ date('Y') }}-{{ str_pad((string)($plan->id ?? 1), 4, '0', STR_PAD_LEFT) }}
                                            </span>
                                        </td>
                                        <td><strong>{{ $plan->start_date ? \Carbon\Carbon::parse($plan->start_date)->format('d M Y') : date('d M Y') }}</strong></td>
                                        <td><div class="fw-bold text-dark">{{ $plan->name ?? 'Active Plan' }}</div></td>
                                        <td><span class="badge bg-primary text-white">PURCHASE</span></td>
                                        <td class="fw-bold text-dark">₹{{ number_format((float)($plan->total_amount ?? $plan->price ?? 0), 2) }}</td>
                                        <td><span class="badge bg-success"><i class="fas fa-check-circle me-1"></i> Active</span></td>
                                        <td class="text-center">
                                            <a href="{{ route('plans.invoice.pdf') }}" target="_blank" class="btn btn-sm text-white fw-semibold" style="background-color: #eb5e28; border-radius: 6px; padding: 6px 14px;">
                                                <i class="fas fa-download me-1"></i> Download PDF
                                            </a>
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0 px-4 py-3">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Plan History Modal (Matches Exact Super Admin Transaction History Design - Image 5) -->
    <div class="modal fade" id="planHistoryModal" tabindex="-1" aria-labelledby="planHistoryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
                <div class="modal-header border-bottom py-2.5 px-3 d-flex justify-content-between align-items-center" style="background-color: #f8fafc;">
                    <div>
                        <div class="d-flex align-items-center">
                            <span class="rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 28px; height: 28px; background-color: #ffedd5; color: #ea580c;">
                                <i class="fas fa-history" style="font-size: 12px;"></i>
                            </span>
                            <h6 class="modal-title fw-bold text-dark mb-0" id="planHistoryModalLabel" style="font-size: 15px;">Plan History</h6>
                            <span class="badge ms-2" style="background-color: #ffedd5; color: #ea580c; font-size: 10px; font-weight: 700; padding: 3px 7px; border-radius: 4px;">ERP</span>
                        </div>
                        <div class="text-muted ms-1" style="font-size: 11px;">{{ auth()->user()->name ?? 'disha' }} ({{ auth()->user()->email ?? 'client' }})</div>
                    </div>
                    <button type="button" class="btn-close-custom btn-close-dark-style" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body px-3 py-2.5" style="max-height: 75vh; overflow-y: auto;">
                    <!-- Top Summary Stats -->
                    <div class="d-flex align-items-center gap-2 mb-2.5 flex-wrap">
                        <div class="py-1.5 px-2.5 rounded-3 d-flex align-items-center gap-2" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 28px; height: 28px; background-color: #eff6ff; color: #3b82f6; font-size: 12px;">
                                <i class="far fa-clock"></i>
                            </div>
                            <div>
                                <div class="text-muted" style="font-size: 10px; font-weight: 500; line-height: 1.1;">Status</div>
                                <span class="badge rounded-pill" style="background-color: #ffedd5; color: #ea580c; border: 1px solid #fed7aa; padding: 2px 8px; font-size: 10px; font-weight: 600;">Active</span>
                            </div>
                        </div>

                        <div class="py-1.5 px-2.5 rounded-3 d-flex align-items-center gap-2" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 28px; height: 28px; background-color: #ecfdf5; color: #10b981; font-size: 12px;">
                                <i class="fas fa-sync-alt"></i>
                            </div>
                            <div>
                                <div class="text-muted" style="font-size: 10px; font-weight: 500; line-height: 1.1;">Recurring Rate</div>
                                <div class="fw-bold text-dark" style="font-size: 14px; line-height: 1.2;">₹{{ number_format($displayRenewalAmount, 0) }}</div>
                                @if($isTenantGst && $unitRenewalTax > 0)
                                    <div class="text-muted" style="font-size: 10px; line-height: 1.2;">₹{{ number_format($unitRenewalPrice, 0) }} + {{ $gstRateLabel }}% GST (₹{{ number_format($unitRenewalTax, 2) }})</div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Timeline List of Transactions -->
                    @php
                        $txList = !empty($paymentHistory) && count($paymentHistory) > 0 ? $paymentHistory : [];
                    @endphp

                    @if(!empty($txList) && count($txList) > 0)
                        <div class="position-relative ms-2 ps-4" style="border-left: 2px solid #e2e8f0;">
                            @foreach($txList as $index => $tx)
                                @php
                                    $isFirst = ($index === 0);
                                    $txTotal = (float)($tx['total_amount'] ?? ($tx['amount'] ?? 0));
                                    $txTax = (float)($tx['tax_amount'] ?? 0);
                                    $txGstRate = (float)($tx['gst_rate'] ?? ($tenantGstRate > 0 ? $tenantGstRate : 18));
                                    $txIsGst = ($txTax > 0) || (strtolower(str_replace('_', '', (string)($tx['gst_type'] ?? ''))) === 'withgst');
                                    $rawTxBase = isset($tx['base_amount']) ? (float)$tx['base_amount'] : 0.0;
                                    if ($rawTxBase > 0) {
                                        $txBase = $rawTxBase;
                                    } elseif ($txTax > 0 && $txTotal > $txTax) {
                                        $txBase = round($txTotal - $txTax, 2);
                                    } elseif ($txIsGst && $txGstRate > 0 && $txTotal > 0) {
                                        $txBase = round(($txTotal * 100) / (100 + $txGstRate), 2);
                                        $txTax = round($txTotal - $txBase, 2);
                                    } else {
                                        $txBase = $txTotal > 0 ? $txTotal : 0.0;
                                    }
                                    $txDiscount = (float)($tx['discount_amount'] ?? 0);
                                    $txMethod = strtoupper((string)($tx['payment_method'] ?? 'CASH'));
                                    
                                    // Parse coverage dates
                                    $rawStart = !empty($tx['period_start']) ? $tx['period_start'] : (!empty($tx['start_date']) ? $tx['start_date'] : ($tx['created_at'] ?? null));
                                    $rawEnd = !empty($tx['period_end']) ? $tx['period_end'] : (!empty($tx['end_date']) ? $tx['end_date'] : null);

                                    // Calculate months / duration for easy understanding
                                    $monthsCount = 1;
                                    if (!empty($tx['cycles_charged']) && (int)$tx['cycles_charged'] > 0) {
                                        $monthsCount = (int)$tx['cycles_charged'];
                                    } elseif ($rawStart && $rawEnd) {
                                        $dStart = \Carbon\Carbon::parse($rawStart);
                                        $dEnd = \Carbon\Carbon::parse($rawEnd);
                                        $diffDays = $dStart->diffInDays($dEnd);
                                        $monthsCount = max(1, (int)round($diffDays / 30));
                                    }

                                    // Reconcile dates to guarantee exact coverage periods matching Super Admin (Images 2 & 3)
                                    $isRenewalTx = (strtoupper((string)($tx['payment_type'] ?? '')) === 'RENEWAL') || (stripos((string)($tx['notes'] ?? ($tx['description'] ?? '')), 'renewal') !== false);
                                    if ($isRenewalTx && $rawEnd && $monthsCount > 0) {
                                        $expectedStart = \Carbon\Carbon::parse($rawEnd)->subMonths($monthsCount)->format('Y-m-d');
                                        if (!$rawStart || $rawStart < $expectedStart) {
                                            $rawStart = $expectedStart;
                                        }
                                    } elseif (!$isRenewalTx && $rawStart && $rawEnd) {
                                        $calcEnd = \Carbon\Carbon::parse($rawStart)->addMonths($monthsCount)->format('Y-m-d');
                                        if ($rawEnd > $calcEnd) {
                                            $rawEnd = $calcEnd;
                                        }
                                    }

                                    $pStartFormatted = $rawStart ? str_replace('Sep ', 'Sept ', \Carbon\Carbon::parse($rawStart)->format('d M Y')) : 'N/A';
                                    $pEndFormatted = $rawEnd ? str_replace('Sep ', 'Sept ', \Carbon\Carbon::parse($rawEnd)->format('d M Y')) : 'N/A';

                                    $unitRate = ($monthsCount > 0 && $txBase > 0) ? round($txBase / $monthsCount, 2) : $txBase;
                                    if ($unitRate <= 0) {
                                        $unitRate = $unitRenewalPrice;
                                    }

                                    $notesText = $tx['notes'] ?? ($tx['description'] ?? ('Renewal processed for client ' . (auth()->user()->name ?? 'disha') . ' (Keep anchor charge all)'));
                                    $txnRef = $tx['id'] ?? ($tx['razorpay_payment_id'] ?? ($index + 1));
                                @endphp

                                <div class="position-relative mb-4">
                                    <!-- Timeline Dot Indicator -->
                                    <div class="position-absolute d-flex align-items-center justify-content-center text-white" 
                                         style="left: -35px; top: 18px; width: 22px; height: 22px; border-radius: 50%; background-color: {{ $isFirst ? '#10b981' : '#3b82f6' }}; box-shadow: 0 0 0 4px {{ $isFirst ? '#d1fae5' : '#dbeafe' }}; font-size: 10px;">
                                        <i class="fas {{ $isFirst ? 'fa-check' : 'fa-history' }}"></i>
                                    </div>

                                    <!-- Transaction Card (Exact Super Admin Design - Images 2 & 3) -->
                                    <div class="card border rounded-3 p-3 shadow-sm bg-white" style="border-color: #e2e8f0 !important; border-radius: 12px;">
                                        <!-- Top Header: Transaction Completed & Amount/Method -->
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div class="d-flex align-items-center">
                                                <span class="rounded-circle d-flex align-items-center justify-content-center text-white me-2" 
                                                      style="width: 24px; height: 24px; background-color: {{ $isFirst ? '#10b981' : '#3b82f6' }}; font-size: 11px;">
                                                    <i class="fas {{ $isFirst ? 'fa-check' : 'fa-history' }}"></i>
                                                </span>
                                                <h6 class="fw-bold mb-0 text-dark" style="font-size: 15px;">Transaction Completed</h6>
                                            </div>
                                            <div class="text-end">
                                                <div class="fw-bold text-dark" style="font-size: 18px; line-height: 1.2;">₹{{ number_format($txTotal, 0) }}</div>
                                                <div class="text-muted" style="font-size: 11px; font-weight: 700; letter-spacing: 0.5px;">VIA {{ $txMethod }}</div>
                                            </div>
                                        </div>

                                        <!-- Coverage Period Bar (Exact Images 2 & 3: Clean row with arrow & pill badge) -->
                                        <div class="d-flex justify-content-between align-items-center py-2" style="font-size: 13px; border-top: 1px solid #f1f5f9;">
                                            <span class="text-muted"><i class="far fa-calendar-alt me-2 text-muted"></i> Coverage Period</span>
                                            <span class="text-dark fw-semibold">
                                                {{ $pStartFormatted }} &rarr; {{ $pEndFormatted }} 
                                                <span class="badge border bg-white text-dark ms-2 fw-semibold px-2 py-1" style="border-radius: 6px; font-size: 11px; border-color: #cbd5e1 !important; color: #334155 !important;">{{ $monthsCount }} {{ $monthsCount > 1 ? 'Months' : 'Month' }}</span>
                                            </span>
                                        </div>

                                        <!-- Duration & Math (Exact Images 2 & 3: Highlighted orange box with calculator icon & exact formula) -->
                                        <div class="rounded-2 p-2 px-3 mb-2 d-flex justify-content-between align-items-center" style="background-color: #fff7ed; border: 1px solid #fed7aa; font-size: 13px;">
                                            <span style="color: #ea580c; font-weight: 600;"><i class="fas fa-calculator me-2"></i> Duration & Math:</span>
                                            <span class="fw-bold font-monospace" style="color: #ea580c; font-size: 13.5px;">
                                                ₹{{ number_format($unitRate, 0) }} &times; {{ $monthsCount }} {{ $monthsCount > 1 ? 'Months' : 'Month' }} = ₹{{ number_format($txBase, 0) }}
                                            </span>
                                        </div>

                                        <!-- Details Breakdown Table -->
                                        <div class="pt-1">
                                            <div class="d-flex justify-content-between py-1" style="font-size: 13px;">
                                                <span class="text-muted">Rate per Month:</span>
                                                <span class="fw-semibold text-dark">₹{{ number_format($unitRate, 0) }} / Month</span>
                                            </div>
                                            <div class="d-flex justify-content-between py-1" style="font-size: 13px;">
                                                <span class="text-muted">Total Cycles Billed:</span>
                                                <span class="fw-semibold text-dark">{{ $monthsCount }} {{ $monthsCount > 1 ? 'Months (' . $monthsCount . ' Cycles)' : 'Month (1 Cycle)' }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between py-1" style="font-size: 13px;">
                                                <span class="text-muted">Plan Base Amount:</span>
                                                <span class="fw-semibold text-dark">₹{{ number_format($txBase, 0) }}</span>
                                            </div>
                                            @if($txDiscount > 0)
                                            <div class="d-flex justify-content-between py-1 text-success" style="font-size: 13px;">
                                                <span>Discount Applied:</span>
                                                <span class="fw-bold">- ₹{{ number_format($txDiscount, 0) }}</span>
                                            </div>
                                            @endif
                                            <div class="d-flex justify-content-between py-1 align-items-center" style="font-size: 13px;">
                                                <span class="text-muted">GST Status:</span>
                                                @if($txTax > 0)
                                                    <span class="badge bg-light text-dark border" style="font-size: 11px; font-weight: 500;">
                                                        With GST ({{ (float)($tx['gst_rate'] ?? 18) }}%): ₹{{ number_format($txTax, 2) }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-light text-muted border px-2 py-1" style="font-size: 11px; font-weight: 500; border-radius: 4px;">Without GST</span>
                                                @endif
                                            </div>
                                            <div class="my-2" style="border-top: 1px dashed #cbd5e1;"></div>
                                            <div class="d-flex justify-content-between py-1 align-items-center">
                                                <span class="fw-bold text-dark" style="font-size: 14px;">Total Amount:</span>
                                                <span class="fw-bold text-dark" style="font-size: 16px;">₹{{ number_format($txTotal, 0) }}</span>
                                            </div>
                                        </div>

                                        <!-- Footer inside Card: Note & Txn Ref & Invoice Link -->
                                        <div class="d-flex justify-content-between align-items-center pt-2 mt-2 flex-wrap gap-2" style="border-top: 1px solid #f1f5f9; font-size: 12px;">
                                            <div class="text-muted d-flex align-items-center flex-grow-1" style="min-width: 0;">
                                                <i class="fas fa-tag text-danger me-2"></i>
                                                <span class="fw-semibold text-dark me-1">Note:</span>
                                                <span class="text-truncate text-muted">{{ $notesText }}</span>
                                            </div>
                                            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                                <span class="text-muted font-monospace">Txn Ref: {{ $txnRef }}</span>
                                                <a href="{{ route('plans.invoice.pdf', ['transaction_id' => $tx['id'] ?? null]) }}" target="_blank" class="btn btn-sm btn-outline-secondary py-0 px-2" style="font-size: 11px; border-radius: 4px;" title="Download Invoice">
                                                    <i class="fas fa-file-pdf text-danger me-1"></i> Invoice
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @elseif(!empty($planHistory) && count($planHistory) > 0)
                        <div class="position-relative ms-2 ps-4" style="border-left: 2px solid #e2e8f0;">
                            @foreach($planHistory as $index => $historyItem)
                                @php
                                    $isFirst = ($index === 0);
                                    $itemTotal = (float)($historyItem->total_amount ?? $historyItem->price ?? 0);
                                    $itemTax = (float)($historyItem->tax_amount ?? $historyItem->gst_amount ?? 0);
                                    $itemIsGst = (bool)($historyItem->hasGst() || $itemTax > 0 || $isTenantGst);
                                    $itemGstRate = (float)($historyItem->gst_rate ?? $historyItem->gst_percentage ?? ($tenantGstRate > 0 ? $tenantGstRate : 18));
                                    if ($itemIsGst && $itemGstRate <= 0) {
                                        $itemGstRate = 18.0;
                                    }
                                    $itemBase = (float)($historyItem->base_amount ?? 0);
                                    if ($itemBase <= 0) {
                                        if ($itemTax > 0 && $itemTotal > $itemTax) {
                                            $itemBase = round($itemTotal - $itemTax, 2);
                                        } elseif ($itemIsGst && $itemGstRate > 0 && $itemTotal > 0) {
                                            $itemBase = round(($itemTotal * 100) / (100 + $itemGstRate), 2);
                                            $itemTax = round($itemTotal - $itemBase, 2);
                                        } else {
                                            $itemBase = $itemTotal;
                                        }
                                    } elseif ($itemIsGst && $itemTax <= 0 && $itemGstRate > 0) {
                                        $itemTax = round(($itemBase * $itemGstRate) / 100, 2);
                                        if ($itemTotal <= $itemBase) {
                                            $itemTotal = round($itemBase + $itemTax, 2);
                                        }
                                    }
                                    $pStart = $historyItem->start_date ? str_replace('Sep ', 'Sept ', \Carbon\Carbon::parse($historyItem->start_date)->format('d M Y')) : 'N/A';
                                    $pEnd = $historyItem->end_date ? str_replace('Sep ', 'Sept ', \Carbon\Carbon::parse($historyItem->end_date)->format('d M Y')) : 'N/A';
                                    
                                    $histMonths = 1;
                                    if ($historyItem->start_date && $historyItem->end_date) {
                                        $dStart = \Carbon\Carbon::parse($historyItem->start_date);
                                        $dEnd = \Carbon\Carbon::parse($historyItem->end_date);
                                        $histMonths = max(1, (int)round($dStart->diffInDays($dEnd) / 30));
                                    }
                                    $histRate = $histMonths > 0 ? round($itemBase / $histMonths, 2) : $itemBase;
                                @endphp
                                <div class="position-relative mb-4">
                                    <div class="position-absolute d-flex align-items-center justify-content-center text-white" 
                                         style="left: -35px; top: 18px; width: 22px; height: 22px; border-radius: 50%; background-color: {{ $isFirst ? '#10b981' : '#3b82f6' }}; box-shadow: 0 0 0 4px {{ $isFirst ? '#d1fae5' : '#dbeafe' }}; font-size: 10px;">
                                        <i class="fas {{ $isFirst ? 'fa-check' : 'fa-history' }}"></i>
                                    </div>
                                    <div class="card border rounded-3 p-3 shadow-sm bg-white" style="border-color: #e2e8f0 !important; border-radius: 12px;">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div class="d-flex align-items-center">
                                                <span class="rounded-circle d-flex align-items-center justify-content-center text-white me-2" 
                                                      style="width: 24px; height: 24px; background-color: {{ $isFirst ? '#10b981' : '#3b82f6' }}; font-size: 11px;">
                                                    <i class="fas {{ $isFirst ? 'fa-check' : 'fa-history' }}"></i>
                                                </span>
                                                <h6 class="fw-bold mb-0 text-dark" style="font-size: 15px;">Transaction Completed</h6>
                                            </div>
                                            <div class="text-end">
                                                <div class="fw-bold text-dark" style="font-size: 18px; line-height: 1.2;">₹{{ number_format($itemTotal, 0) }}</div>
                                                <div class="text-muted" style="font-size: 11px; font-weight: 700; letter-spacing: 0.5px;">VIA CASH</div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center py-2" style="font-size: 13px; border-top: 1px solid #f1f5f9;">
                                            <span class="text-muted"><i class="far fa-calendar-alt me-2 text-muted"></i> Coverage Period</span>
                                            <span class="text-dark fw-semibold">
                                                {{ $pStart }} &rarr; {{ $pEnd }} 
                                                <span class="badge border bg-white text-dark ms-2 fw-semibold px-2 py-1" style="border-radius: 6px; font-size: 11px; border-color: #cbd5e1 !important; color: #334155 !important;">{{ $histMonths }} {{ $histMonths > 1 ? 'Months' : 'Month' }}</span>
                                            </span>
                                        </div>
                                        <div class="rounded-2 p-2 px-3 mb-2 d-flex justify-content-between align-items-center" style="background-color: #fff7ed; border: 1px solid #fed7aa; font-size: 13px;">
                                            <span style="color: #ea580c; font-weight: 600;"><i class="fas fa-calculator me-2"></i> Duration & Math:</span>
                                            <span class="fw-bold font-monospace" style="color: #ea580c; font-size: 13.5px;">
                                                ₹{{ number_format($histRate, 0) }} &times; {{ $histMonths }} {{ $histMonths > 1 ? 'Months' : 'Month' }} = ₹{{ number_format($itemBase, 0) }}
                                            </span>
                                        </div>
                                        <div class="pt-1">
                                            <div class="d-flex justify-content-between py-1" style="font-size: 13px;">
                                                <span class="text-muted">Rate per Month:</span>
                                                <span class="fw-semibold text-dark">₹{{ number_format($histRate, 0) }} / Month</span>
                                            </div>
                                            <div class="d-flex justify-content-between py-1" style="font-size: 13px;">
                                                <span class="text-muted">Total Cycles Billed:</span>
                                                <span class="fw-semibold text-dark">{{ $histMonths }} {{ $histMonths > 1 ? 'Months (' . $histMonths . ' Cycles)' : 'Month (1 Cycle)' }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between py-1" style="font-size: 13px;">
                                                <span class="text-muted">Plan Base Amount:</span>
                                                <span class="fw-semibold text-dark">₹{{ number_format($itemBase, 0) }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between py-1 align-items-center" style="font-size: 13px;">
                                                <span class="text-muted">GST Status:</span>
                                                @if($itemTax > 0)
                                                    <span class="badge bg-light text-dark border" style="font-size: 11px; font-weight: 500;">
                                                        With GST ({{ rtrim(rtrim(number_format($itemGstRate, 2, '.', ''), '0'), '.') }}%): ₹{{ number_format($itemTax, 2) }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-light text-muted border px-2 py-1" style="font-size: 11px; font-weight: 500; border-radius: 4px;">Without GST</span>
                                                @endif
                                            </div>
                                            <div class="my-2" style="border-top: 1px dashed #cbd5e1;"></div>
                                            <div class="d-flex justify-content-between py-1 align-items-center">
                                                <span class="fw-bold text-dark" style="font-size: 14px;">Total Amount:</span>
                                                <span class="fw-bold text-dark" style="font-size: 16px;">₹{{ number_format($itemTotal, 0) }}</span>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center pt-2 mt-2" style="border-top: 1px solid #f1f5f9; font-size: 12px;">
                                            <div class="text-muted d-flex align-items-center">
                                                <i class="fas fa-tag text-danger me-2"></i>
                                                <span class="fw-semibold text-dark me-1">Note:</span>
                                                <span class="text-muted">Subscription Plan: {{ $historyItem->name }}</span>
                                            </div>
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="text-muted font-monospace">Txn Ref: {{ $historyItem->id }}</span>
                                                <a href="{{ route('plans.invoice.pdf', $historyItem->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary py-0 px-2" style="font-size: 11px; border-radius: 4px;">
                                                    <i class="fas fa-file-pdf text-danger me-1"></i> Invoice
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-receipt fa-3x mb-3 text-secondary opacity-50"></i>
                            <h6>No transaction history recorded yet.</h6>
                            <p class="small">Completed renewals and purchases will appear here with full invoice breakdowns.</p>
                        </div>
                    @endif
                </div>
                <div class="modal-footer bg-white border-0 px-4 py-3 d-flex justify-content-between align-items-center">
                    <span class="text-muted small">{{ count($txList) ?: count($planHistory ?? []) }} transactions recorded</span>
                    <button type="button" class="btn btn-outline-secondary px-4 fw-semibold" data-bs-dismiss="modal" style="border-radius: 8px;">Close History</button>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    const currentPlanId = {{ $plan->id ?? 'null' }};
    const currentBillingDuration = '{{ strtolower(trim((string)($plan->duration ?? "month"))) }}';
    const unitPrice = {{ (float)$unitRenewalPrice }};
    const maxCycles = {{ max(1, (int)$totalCycles) }};
    const originalAnchorDay = {{ (int)$anchorDay }};
    const defaultSuggestedEndDate = '{{ $suggestedEndDateRaw }}';
    const anchorRenewalDateStr = '{{ $anchorRenewalDateRaw }}';
    const todayDateStr = '{{ $todayRaw }}';
    const isTenantGst = {{ $isTenantGst ? 'true' : 'false' }};
    const tenantGstRate = {{ $tenantGstRate }};

    let activeRenewalMode = 'keep_anchor_charge_all';

    // Helper for SweetAlert
    function notifyAlert(icon, title, text, callback = null) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: icon,
                title: title,
                text: text,
                confirmButtonColor: '#24355c',
                confirmButtonText: 'OK'
            }).then(() => {
                if (callback) callback();
            });
        } else {
            alert(text);
            if (callback) callback();
        }
    }

    // Advance date preserving anchor day and month clamping
    function stepForwardAnchorDate(baseDateStr, anchorDay, cycleStr, stepCount) {
        const parts = (baseDateStr || anchorRenewalDateStr).split('-');
        let y = parseInt(parts[0], 10);
        let m = parseInt(parts[1], 10);
        if (cycleStr && cycleStr.includes('year')) {
            y += stepCount;
        } else {
            const totalM = m + stepCount;
            y += Math.floor((totalM - 1) / 12);
            m = ((totalM - 1) % 12) + 1;
        }
        const daysInMonth = new Date(y, m, 0).getDate();
        const day = Math.min(anchorDay, daysInMonth);
        return `${y}-${String(m).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
    }

    // Select Billing Anchor & Renewal Mode
    function selectRenewalMode(mode) {
        activeRenewalMode = mode;

        const cardAll = document.getElementById('modeCardKeepAll');
        const cardNeg = document.getElementById('modeCardNegotiate');
        const cardRst = document.getElementById('modeCardReset');

        const activeStyle = 'cursor: pointer; border: 2px solid #ea580c !important; background-color: #fff7ed !important; transition: all 0.2s;';
        const defaultStyle = 'cursor: pointer; border: 1.5px solid #e2e8f0 !important; background-color: #ffffff !important; transition: all 0.2s;';

        cardAll.style.cssText = (mode === 'keep_anchor_charge_all') ? activeStyle : defaultStyle;
        cardNeg.style.cssText = (mode === 'keep_anchor_negotiate') ? activeStyle : defaultStyle;
        cardRst.style.cssText = (mode === 'reset_anchor') ? activeStyle : defaultStyle;

        const cyclesSelect = document.getElementById('cyclesChargedSelect');
        const discountInput = document.getElementById('discountInput');
        const finalBaseInput = document.getElementById('finalBaseInput');
        const newEndDateInput = document.getElementById('newEndDateInput');
        const renewalDateInput = document.getElementById('renewalDateInput');
        const notesWrapper = document.getElementById('notesWrapper');

        if (mode === 'keep_anchor_charge_all') {
            cyclesSelect.value = maxCycles;
            cyclesSelect.disabled = true;
            discountInput.value = 0;
            discountInput.disabled = true;
            finalBaseInput.value = (unitPrice * maxCycles).toFixed(2);
            finalBaseInput.disabled = true;
            newEndDateInput.value = defaultSuggestedEndDate;
            newEndDateInput.disabled = true;
            // Date is same as first purchase time (Anchor Day 28, not today's date)
            renewalDateInput.value = anchorRenewalDateStr;
            notesWrapper.classList.add('d-none');
        } else if (mode === 'keep_anchor_negotiate') {
            cyclesSelect.disabled = false;
            discountInput.disabled = false;
            finalBaseInput.disabled = false;
            newEndDateInput.disabled = false;
            renewalDateInput.value = anchorRenewalDateStr;
            const cycles = parseInt(cyclesSelect.value) || 1;
            finalBaseInput.value = (unitPrice * cycles).toFixed(2);
            newEndDateInput.value = stepForwardAnchorDate(anchorRenewalDateStr, originalAnchorDay, currentBillingDuration, cycles);
            notesWrapper.classList.remove('d-none');
        } else if (mode === 'reset_anchor') {
            cyclesSelect.value = 1;
            cyclesSelect.disabled = true;
            discountInput.value = 0;
            discountInput.disabled = false;
            finalBaseInput.value = unitPrice.toFixed(2);
            finalBaseInput.disabled = false;
            newEndDateInput.disabled = false;
            renewalDateInput.value = todayDateStr;
            notesWrapper.classList.remove('d-none');

            // Reset Anchor sets new end date to renewalDate + 1 cycle
            computeResetAnchorEndDate();
        }

        recalculateTotals();
    }

    function computeResetAnchorEndDate() {
        const renDateStr = document.getElementById('renewalDateInput').value || todayDateStr;
        const d = new Date(renDateStr);
        if (currentBillingDuration.includes('year')) {
            d.setFullYear(d.getFullYear() + 1);
        } else {
            d.setMonth(d.getMonth() + 1);
        }
        const y = d.getFullYear();
        const m = String(d.getMonth() + 1).padStart(2, '0');
        const day = String(d.getDate()).padStart(2, '0');
        document.getElementById('newEndDateInput').value = `${y}-${m}-${day}`;
    }

    function onRenewalDateChanged() {
        if (activeRenewalMode === 'reset_anchor') {
            computeResetAnchorEndDate();
        } else {
            const cycles = parseInt(document.getElementById('cyclesChargedSelect').value) || 1;
            document.getElementById('newEndDateInput').value = stepForwardAnchorDate(
                document.getElementById('renewalDateInput').value,
                originalAnchorDay,
                currentBillingDuration,
                cycles
            );
        }
        recalculateTotals();
    }

    function onCyclesChargedChanged() {
        const cycles = parseInt(document.getElementById('cyclesChargedSelect').value) || 1;
        const expectedBase = unitPrice * cycles;
        const discount = parseFloat(document.getElementById('discountInput').value) || 0;
        const finalBase = Math.max(0, expectedBase - discount);
        document.getElementById('finalBaseInput').value = finalBase.toFixed(2);

        if (activeRenewalMode !== 'reset_anchor') {
            document.getElementById('newEndDateInput').value = stepForwardAnchorDate(
                document.getElementById('renewalDateInput').value,
                originalAnchorDay,
                currentBillingDuration,
                cycles
            );
        }
        recalculateTotals();
    }

    function onDiscountInputChanged() {
        const cycles = parseInt(document.getElementById('cyclesChargedSelect').value) || 1;
        const expectedBase = unitPrice * cycles;
        const discount = parseFloat(document.getElementById('discountInput').value) || 0;
        const finalBase = Math.max(0, expectedBase - discount);
        document.getElementById('finalBaseInput').value = finalBase.toFixed(2);
        recalculateTotals();
    }

    function onFinalBaseInputChanged() {
        const cycles = parseInt(document.getElementById('cyclesChargedSelect').value) || 1;
        const expectedBase = unitPrice * cycles;
        const finalBase = Math.max(0, parseFloat(document.getElementById('finalBaseInput').value) || 0);
        const discount = Math.max(0, expectedBase - finalBase);
        document.getElementById('discountInput').value = discount.toFixed(2);
        recalculateTotals();
    }

    function onPaymentMethodChanged() {
        recalculateTotals();
    }

    function recalculateTotals() {
        const finalBase = Math.max(0, parseFloat(document.getElementById('finalBaseInput').value) || 0);
        const discount = Math.max(0, parseFloat(document.getElementById('discountInput').value) || 0);
        const taxAmount = isTenantGst ? Math.round((finalBase * tenantGstRate / 100) * 100) / 100 : 0;
        const totalPayable = Math.round((finalBase + taxAmount) * 100) / 100;
        const method = document.getElementById('paymentMethodSelect').value;

        document.getElementById('displayBaseAmount').textContent = '₹' + finalBase.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        
        if (isTenantGst) {
            document.getElementById('displayTaxAmount').textContent = '₹' + taxAmount.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        }

        const discountRow = document.getElementById('discountRow');
        if (discount > 0) {
            discountRow.classList.remove('d-none');
            document.getElementById('displayDiscountAmount').textContent = '- ₹' + discount.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        } else {
            discountRow.classList.add('d-none');
        }

        document.getElementById('displayTotalPayable').textContent = '₹' + totalPayable.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});

        const btnPayText = document.getElementById('btnPayText');
        const hintText = document.getElementById('paymentHintText');

        if (method === 'Cash') {
            btnPayText.textContent = 'Confirm Cash Renewal (₹' + totalPayable.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ')';
            hintText.textContent = 'Direct offline/cash renewal confirmation. Plan updates immediately upon submitting.';
        } else {
            btnPayText.textContent = 'Pay ₹' + totalPayable.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' & Renew';
            hintText.textContent = 'Secure checkout powered by Razorpay. Plan updates immediately upon verification.';
        }
    }

    // 1. Process Plan Renewal (Razorpay or Direct Cash)
    function processRenewalPayment() {
        const btn = document.getElementById('btnConfirmRenewal');
        const spinner = document.getElementById('renewalSpinner');
        
        const cyclesCharged = parseInt(document.getElementById('cyclesChargedSelect').value) || 1;
        const discount = parseFloat(document.getElementById('discountInput').value) || 0;
        const finalBase = parseFloat(document.getElementById('finalBaseInput').value) || 0;
        const taxAmount = isTenantGst ? Math.round((finalBase * tenantGstRate / 100) * 100) / 100 : 0;
        const totalPayable = Math.round((finalBase + taxAmount) * 100) / 100;
        const renewalDate = document.getElementById('renewalDateInput').value || todayDateStr;
        const newEndDate = document.getElementById('newEndDateInput').value || defaultSuggestedEndDate;
        const notes = document.getElementById('negotiationNotesInput').value;
        const paymentMethod = document.getElementById('paymentMethodSelect').value;

        btn.disabled = true;
        spinner.classList.remove('d-none');

        // Direct Cash / Offline Payment Flow
        if (paymentMethod === 'Cash') {
            fetch("{{ route('plans.processRenewalDirect') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    amount: totalPayable,
                    total_amount: totalPayable,
                    base_amount: finalBase,
                    tax_amount: taxAmount,
                    unit_amount: unitPrice,
                    discount_amount: discount,
                    cycles_count: maxCycles,
                    cycles_charged: cyclesCharged,
                    anchor_mode: activeRenewalMode,
                    renewal_date: renewalDate,
                    new_end_date: newEndDate,
                    payment_method: 'Cash',
                    notes: notes || 'Cash renewal via Client Portal'
                })
            })
            .then(res => res.json())
            .then(data => {
                btn.disabled = false;
                spinner.classList.add('d-none');

                if (data.success) {
                    notifyAlert('success', 'Renewal Confirmed!', data.message || 'Subscription renewed successfully.', function() {
                        window.location.reload();
                    });
                } else {
                    notifyAlert('error', 'Renewal Failed', data.message || 'Failed to process renewal.');
                }
            })
            .catch(err => {
                btn.disabled = false;
                spinner.classList.add('d-none');
                notifyAlert('error', 'Renewal Error', 'Error processing renewal: ' + err.message);
            });
            return;
        }

        // Razorpay Payment Gateway Flow
        fetch("{{ route('plans.razorpay.createOrder') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                amount: totalPayable,
                payment_type: 'renewal',
                cycles_count: maxCycles,
                cycles_charged: cyclesCharged,
                anchor_mode: activeRenewalMode,
                renewal_date: renewalDate,
                new_end_date: newEndDate,
                discount_amount: discount,
                notes: notes,
                description: 'Plan Renewal: {{ addslashes($plan->name ?? "Subscription") }}'
            })
        })
        .then(res => res.json())
        .then(data => {
            btn.disabled = false;
            spinner.classList.add('d-none');

            if (!data.success || !data.order) {
                if (data.message && data.message.includes('credentials not configured')) {
                    notifyAlert('warning', 'Super Admin Notice', 'Razorpay credentials (Key ID and Secret) have not been entered into Super Admin Settings yet. Please configure your Razorpay Key ID and Key Secret in Super Admin Panel -> Settings -> Gateway / Razorpay Settings.');
                } else {
                    notifyAlert('error', 'Initialization Failed', data.message || 'Failed to initialize payment gateway.');
                }
                return;
            }

            const order = data.order;
            const options = {
                key: order.key || order.key_id,
                amount: order.amount,
                currency: order.currency || 'INR',
                name: order.name || 'Plan Renewal',
                description: order.description || 'Renewing active subscription',
                order_id: order.id || order.order_id,
                prefill: order.prefill || {},
                theme: { color: '#24355c' },
                modal: {
                    ondismiss: function() {
                        console.log('Payment modal dismissed by user.');
                    }
                },
                handler: function(response) {
                    verifyPayment({
                        razorpay_order_id: response.razorpay_order_id,
                        razorpay_payment_id: response.razorpay_payment_id,
                        razorpay_signature: response.razorpay_signature,
                        payment_type: 'renewal',
                        amount: totalPayable,
                        billing_cycle: currentBillingDuration,
                        anchor_mode: activeRenewalMode,
                        renewal_date: renewalDate,
                        new_end_date: newEndDate,
                        cycles_count: maxCycles,
                        cycles_charged: cyclesCharged,
                        discount_amount: discount,
                        notes: notes
                    });
                }
            };

            const rzp = new Razorpay(options);
            rzp.on('payment.failed', function(response) {
                notifyAlert('error', 'Payment Failed', response.error.description || 'Transaction declined.');
            });
            rzp.open();
        })
        .catch(err => {
            btn.disabled = false;
            spinner.classList.add('d-none');
            notifyAlert('error', 'Payment Error', 'Error initializing payment: ' + err.message);
        });
    }

    // 2. Load Upgrade Plans dynamically from Super Admin
    function loadUpgradePlans() {
        const loadingState = document.getElementById('upgradeLoadingState');
        const errorState = document.getElementById('upgradeErrorState');
        const container = document.getElementById('upgradePlansContainer');

        loadingState.classList.remove('d-none');
        errorState.classList.add('d-none');
        container.classList.add('d-none');
        container.innerHTML = '';

        fetch("{{ route('plans.upgrade.options') }}", {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(async res => {
            const text = await res.text();
            try {
                return JSON.parse(text);
            } catch (e) {
                throw new Error('Server returned HTML instead of JSON: ' + (text.substring(0, 150) || 'Unknown response'));
            }
        })
        .then(res => {
            loadingState.classList.add('d-none');
            const plans = res.available_plans || res.data || [];
            if (!res.success || plans.length === 0) {
                errorState.classList.remove('d-none');
                document.getElementById('upgradeErrorMessage').textContent = res.message || 'No upgrade plans available at this time.';
                return;
            }

            container.classList.remove('d-none');
            plans.forEach(membership => {
                let amount = 0;
                let renewalAmount = 0;
                let cycleTitle = membership.billing_title || membership.billing_cycle || 'Yearly';

                if (typeof membership.amount === 'object' && membership.amount !== null) {
                    amount = membership.amount.yearly || membership.amount.monthly || Object.values(membership.amount)[0] || 0;
                } else if (Array.isArray(membership.amount)) {
                    amount = membership.amount[0] || 0;
                } else {
                    amount = parseFloat(membership.amount || 0);
                }

                if (typeof membership.renewal_amount === 'object' && membership.renewal_amount !== null) {
                    renewalAmount = membership.renewal_amount.yearly || membership.renewal_amount.monthly || Object.values(membership.renewal_amount)[0] || 0;
                } else if (Array.isArray(membership.renewal_amount)) {
                    renewalAmount = membership.renewal_amount[0] || 0;
                } else {
                    renewalAmount = parseFloat(membership.renewal_amount || 0);
                }

                let modules = membership.project_modules_data || [];

                let modulesHtml = '';
                if (modules.length > 0) {
                    modulesHtml = modules.slice(0, 5).map(m => `
                        <div class="small text-muted mb-1">
                            <i class="fas fa-check text-success me-1"></i> ${m.name || m}
                        </div>
                    `).join('');
                    if (modules.length > 5) {
                        modulesHtml += `<div class="small text-primary fw-semibold">+ ${modules.length - 5} more modules</div>`;
                    }
                } else {
                    modulesHtml = '<div class="small text-muted">All standard modules included</div>';
                }

                const cardHtml = `
                    <div class="col-md-4 col-sm-6">
                        <div class="card h-100 border shadow-sm" style="border-radius: 12px; transition: transform 0.2s, box-shadow 0.2s;">
                            <div class="card-body p-4 d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h5 class="fw-bold mb-0 text-dark">${membership.plan_name}</h5>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">Upgrade</span>
                                </div>
                                <div class="my-3">
                                    <span class="fs-2 fw-bold text-dark">₹${parseFloat(amount || 0).toLocaleString('en-IN', {minimumFractionDigits: 2})}</span>
                                    <span class="text-muted small">/ ${cycleTitle}</span>
                                    ${renewalAmount ? `<div class="text-muted small mt-1">Renewal at ₹${parseFloat(renewalAmount).toLocaleString('en-IN', {minimumFractionDigits: 2})}</div>` : ''}
                                </div>
                                <hr class="my-2">
                                <div class="mb-3">
                                    <div class="small text-dark fw-semibold mb-2"><i class="fas fa-users text-primary me-2"></i> Users: ${membership.max_user || 'Unlimited'}</div>
                                    <div class="small text-dark fw-semibold mb-2"><i class="fas fa-building text-primary me-2"></i> Branches: ${membership.max_branch || 'Unlimited'}</div>
                                </div>
                                <div class="mb-4 flex-grow-1">
                                    <div class="small fw-bold text-uppercase text-muted mb-2" style="letter-spacing: 0.5px;">Included Modules</div>
                                    ${modulesHtml}
                                </div>
                                <button type="button" class="btn text-white w-100 fw-bold mt-auto" style="background: linear-gradient(135deg, #4f46e5, #7c3aed); border-radius: 8px;" onclick="processUpgradePayment(${membership.id}, ${parseFloat(amount || 0)}, '${membership.plan_name}', '${cycleTitle}')">
                                    <i class="fas fa-arrow-up me-1"></i> Choose & Pay
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                container.insertAdjacentHTML('beforeend', cardHtml);
            });
        })
        .catch(err => {
            loadingState.classList.add('d-none');
            errorState.classList.remove('d-none');
            document.getElementById('upgradeErrorMessage').textContent = 'Error contacting Super Admin: ' + err.message;
        });
    }

    // 3. Process Upgrade Payment with Razorpay
    function processUpgradePayment(membershipId, amount, planName, cycle) {
        fetch("{{ route('plans.razorpay.createOrder') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                amount: amount,
                payment_type: 'upgrade',
                membership_id: membershipId,
                billing_cycle: cycle,
                description: 'Upgrade Plan to ' + planName
            })
        })
        .then(res => res.json())
        .then(data => {
            if (!data.success || !data.order) {
                notifyAlert('error', 'Upgrade Error', data.message || 'Failed to initialize payment gateway.');
                return;
            }

            const order = data.order;
            const options = {
                key: order.key || order.key_id,
                amount: order.amount,
                currency: order.currency || 'INR',
                name: 'Upgrade to ' + planName,
                description: 'Subscription Plan Upgrade',
                order_id: order.id || order.order_id,
                prefill: order.prefill || {},
                theme: { color: '#4f46e5' },
                modal: {
                    ondismiss: function() {
                        console.log('Upgrade payment modal closed.');
                    }
                },
                handler: function(response) {
                    verifyPayment({
                        razorpay_order_id: response.razorpay_order_id,
                        razorpay_payment_id: response.razorpay_payment_id,
                        razorpay_signature: response.razorpay_signature,
                        payment_type: 'upgrade',
                        amount: amount,
                        membership_id: membershipId,
                        billing_cycle: cycle
                    });
                }
            };

            const rzp = new Razorpay(options);
            rzp.on('payment.failed', function(response) {
                notifyAlert('error', 'Payment Failed', response.error.description || 'Transaction declined.');
            });
            rzp.open();
        })
        .catch(err => {
            notifyAlert('error', 'Upgrade Error', 'Error initiating upgrade payment: ' + err.message);
        });
    }

    // 4. Verify payment with client backend + Super Admin API
    function verifyPayment(paymentDetails) {
        // Show loading overlay
        const loadingDiv = document.createElement('div');
        loadingDiv.id = 'paymentVerifyingOverlay';
        loadingDiv.style.position = 'fixed';
        loadingDiv.style.top = '0';
        loadingDiv.style.left = '0';
        loadingDiv.style.width = '100vw';
        loadingDiv.style.height = '100vh';
        loadingDiv.style.backgroundColor = 'rgba(0,0,0,0.7)';
        loadingDiv.style.display = 'flex';
        loadingDiv.style.flexDirection = 'column';
        loadingDiv.style.alignItems = 'center';
        loadingDiv.style.justifyContent = 'center';
        loadingDiv.style.zIndex = '99999';
        loadingDiv.innerHTML = `
            <div class="spinner-border text-light mb-3" style="width: 3rem; height: 3rem;" role="status"></div>
            <h4 class="text-white fw-bold">Verifying Payment & Syncing Subscription...</h4>
            <p class="text-white-50">Please do not refresh or close the page.</p>
        `;
        document.body.appendChild(loadingDiv);

        fetch("{{ route('plans.razorpay.verify') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(paymentDetails)
        })
        .then(res => res.json())
        .then(data => {
            const overlay = document.getElementById('paymentVerifyingOverlay');
            if (overlay) overlay.remove();

            if (data.success) {
                notifyAlert('success', 'Payment Successful!', data.message || 'Payment successfully verified! Your subscription is now updated.', function() {
                    window.location.reload();
                });
            } else {
                notifyAlert('error', 'Verification Failed', data.message || 'Could not verify payment.');
            }
        })
        .catch(err => {
            const overlay = document.getElementById('paymentVerifyingOverlay');
            if (overlay) overlay.remove();
            notifyAlert('error', 'Verification Error', 'Payment verification error: ' + err.message);
        });
    }
</script>
@endpush

