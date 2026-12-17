@php
    $tdsPercent = 5;
    $grossCommissions = [
        'company' => $policy['company_commission_amount'] ?? 0,
        'agent' => $policy['agent_commission_amount'] ?? $policy['agent_commission'] ?? 0,
        'own' => $policy['own_commission_amount'] ?? 0,
    ];
@endphp
<div class="row mt-2">
    <div class="col-12">
        <h6 class="fw-bold text-dark border-bottom pb-2">
            <i class="fa-solid fa-percent text-primary me-2"></i>Commission Distribution After TDS ({{ $tdsPercent }}% deducted)
        </h6>
    </div>
    @foreach (['company' => 'primary', 'agent' => 'success', 'own' => 'info'] as $roleKey => $color)
        @continue(!$isVisible($roleKey . '_commission'))
        @php
            $grossPaise = round((float) $grossCommissions[$roleKey] * 100);
            $netPaise = round($grossPaise * (100 - $tdsPercent) / 100);
        @endphp
        <div class="mb-3 flex-grow-1 col-lg-4">
            <label class="form-label" for="{{ $roleKey }}_after_tds">{{ ucfirst($roleKey) }} Commission</label>
            <output id="{{ $roleKey }}_after_tds" class="form-control bg-light fw-semibold text-{{ $color }}"
                    data-commission-role="{{ $roleKey }}" data-tds="{{ $tdsPercent }}">&#8377;{{ number_format($netPaise / 100, 2) }}</output>
        </div>
    @endforeach
</div>
