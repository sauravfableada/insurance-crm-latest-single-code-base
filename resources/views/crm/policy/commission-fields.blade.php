@if($isVisible('company_commission') || $isVisible('agent_commission') || $isVisible('own_commission'))
<!-- Commission Distribution Section -->
<div class="row">
    <div class="col-12 mb-2">
        <h6 class="fw-bold text-dark border-bottom pb-2"><i class="fa-solid fa-percent text-primary me-2"></i>Commission Distribution</h6>
    </div>
    @if($isVisible('company_commission'))
    <div class="mb-3 flex-grow-1 col-lg-4">
        <label class="form-label" for="company_commission_percentage">Company Commission (%)</label>
        <div class="input-group">
            <input type="number" step="0.01" min="0" max="100" class="form-control commission-calc-input" name="company_commission_percentage" id="company_commission_percentage" placeholder="e.g. 24">
            <span class="input-group-text bg-light text-muted fw-medium">%</span>
        </div>
        <small class="text-muted mt-1 d-block">Amount: ₹<span id="company_commission_amt_text" class="fw-semibold text-primary">0.00</span></small>
        <input type="hidden" name="company_commission_amount" id="company_commission_amount" value="0.00">
    </div>
    @endif

    @if($isVisible('agent_commission'))
    <div class="mb-3 flex-grow-1 col-lg-4">
        <label class="form-label" for="agent_commission_percentage">Agent Commission (%) @if($isRequired('agent_commission', false))<span class="text-danger">*</span>@else<span class="text-muted small">(Optional)</span>@endif</label>
        <div class="input-group">
            <input type="number" step="0.01" min="0" max="100" class="form-control commission-calc-input" name="agent_commission_percentage" id="agent_commission_percentage" placeholder="e.g. 6" {{ $isRequired('agent_commission', false) ? 'required' : '' }}>
            <span class="input-group-text bg-light text-muted fw-medium">%</span>
        </div>
        <small class="text-muted mt-1 d-block">Amount: ₹<span id="agent_commission_amt_text" class="fw-semibold text-success">0.00</span></small>
        <input type="hidden" name="agent_commission_amount" id="agent_commission_amount" value="0.00">
        <input type="hidden" name="agent_commission" id="agent_commission" value="">
        <span id="agent_commission_err" class="text-danger small"></span>
    </div>
    @endif

    @if($isVisible('own_commission'))
    <div class="mb-3 flex-grow-1 col-lg-4">
        <label class="form-label" for="own_commission_percentage">Own Commission (%)</label>
        <div class="input-group">
            <input type="number" step="0.01" class="form-control bg-light" name="own_commission_percentage" id="own_commission_percentage" placeholder="Auto calculated" readonly>
            <span class="input-group-text bg-light text-muted fw-medium">%</span>
        </div>
        <small class="text-muted mt-1 d-block">Amount: ₹<span id="own_commission_amt_text" class="fw-semibold text-info">0.00</span></small>
        <input type="hidden" name="own_commission_amount" id="own_commission_amount" value="0.00">
    </div>
    @endif
</div>
@if($isVisible('commission_after_tds'))
    @include('crm.policy.commission-after-tds')
@endif
@endif
