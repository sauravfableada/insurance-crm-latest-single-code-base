@extends('layouts.masters')
@section('page_title', 'Policy Commission History')
@section('masters_content')
@php
    $gross = $summary->gross ?? 0;
    $net = $summary->net ?? 0;
    $canOpenPolicy = auth()->user()->hasMatrixPermission('view_policies');
@endphp
<div class="card border-0 shadow-sm">
    <div class="card-body p-3 p-lg-4">
        <div class="d-flex flex-wrap justify-content-between gap-3 align-items-center mb-4">
            <div>
                <div class="small text-muted mb-1">Commissions / Policy history</div>
                <h1 class="h4 fw-bold mb-1">{{ $person->name }}</h1>
                <span class="text-muted">{{ $person->type === 'sub_agents' ? 'Sub-Agent' : ($person->isAdmin() ? 'Administrator' : 'Staff') }}</span>
            </div>
            <a href="{{ route($canViewTeam ? 'commission-rules.index' : 'commission-rules.entries.index') }}" class="btn btn-outline-secondary">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to commissions
            </a>
        </div>
        <div class="row g-3 mb-3">
            @foreach (['Policies earning commission' => $summary->policy_count ?? 0, 'Gross commission' => $gross, 'TDS (5%)' => $gross - $net, 'Earnings after TDS' => $net] as $label => $value)
                <div class="col-sm-6 col-xl-3">
                    <div class="border rounded-3 p-3 h-100 {{ $loop->last ? 'bg-success bg-opacity-10 border-success' : '' }}">
                        <div class="small text-muted mb-1">{{ $label }}</div>
                        <div class="h4 fw-bold mb-0 {{ $loop->last ? 'text-success' : '' }}">
                            @if($loop->first) {{ $value }} @else &#8377;{{ number_format($value / 100, 2) }} @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <p class="text-muted small mb-4">Totals include pending, approved and paid commissions. TDS is deducted per policy. Withdrawals do not reduce these earnings.</p>
        <h2 class="h6 fw-bold mb-3">Policy-wise commission history</h2>
        <div class="table-responsive">
            <table class="table align-middle table-hover mb-0">
                <thead class="table-light text-nowrap">
                    <tr>
                        <th>Date</th><th>Policy / Insurer</th><th>Policy holder</th>
                        <th class="text-end">Commission base</th><th class="text-end">Agent rate</th>
                        <th class="text-end">Gross</th><th class="text-end">TDS (5%)</th>
                        <th class="text-end">After TDS</th><th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($history as $policy)
                        @php
                            $included = in_array($policy->earning_status, ['pending', 'approved', 'paid'], true);
                            $number = $policy->policy_number_no ?: '#' . $policy->id;
                        @endphp
                        <tr>
                            <td class="text-nowrap">{{ $policy->earned_on ? date('d M Y', strtotime($policy->earned_on)) : '-' }}</td>
                            <td>
                                @if($canOpenPolicy)
                                    <a class="fw-semibold" href="{{ route('policies.legacy.view', $policy->id) }}">{{ $number }}</a>
                                @else
                                    <strong>{{ $number }}</strong>
                                @endif
                                <small class="d-block text-muted">{{ $policy->company?->name ?? '-' }}</small>
                                @if($policy->start_date && $policy->end_date)
                                    <small class="text-nowrap text-muted">{{ date('d M Y', strtotime($policy->start_date)) }} &ndash; {{ date('d M Y', strtotime($policy->end_date)) }}</small>
                                @endif
                            </td>
                            <td>{{ $policy->holder?->name ?? '-' }}</td>
                            <td class="text-end">&#8377;{{ number_format($policy->commissionable_premium ?? $policy->premium_amount, 2) }}
                                <small class="d-block text-muted">{{ $policy->commissionable_on }}</small>
                            </td>
                            <td class="text-end">{{ $policy->agent_commission_percentage !== null ? number_format($policy->agent_commission_percentage, 2) . '%' : '-' }}</td>
                            <td class="text-end">&#8377;{{ number_format($policy->gross_paise / 100, 2) }}</td>
                            <td class="text-end">@if($included) &#8377;{{ number_format(($policy->gross_paise - $policy->net_paise) / 100, 2) }} @else &mdash; @endif</td>
                            <td class="text-end text-success fw-bold">&#8377;{{ number_format($policy->net_paise / 100, 2) }}</td>
                            <td><span class="badge rounded-pill {{ !$included ? 'bg-secondary' : ($policy->earning_status === 'pending' ? 'bg-warning text-dark' : 'bg-success') }}">{{ ucfirst($policy->earning_status) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center text-muted py-5">No policy commissions recorded for this member yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($history->hasPages())
            <div class="mt-3">{{ $history->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
</div>
@endsection
