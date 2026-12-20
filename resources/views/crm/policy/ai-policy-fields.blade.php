@php
    $custom = app(\App\Services\FieldCustomizationService::class);
    $fieldLabel = fn($name, $default) => $custom->getFieldLabel('policies', $name, $default);
    $isRequired = fn($name, $default = false) => $custom->isFieldRequired('policies', $name);
@endphp
<div id="aiPolicyFields" hidden>
    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
        <div id="aiStepTabs" class="flex-wrap gap-2" hidden></div>
        <button type="button" id="aiStepToggle" class="btn btn-outline-dark-blue ms-auto">Multi-Step</button>
    </div>
    <section>
    <h2 class="h6 fw-semibold border-bottom pb-2 mb-3">Policy Details</h2>
    <div class="row" data-fields="policy_number staff_id" data-columns="3">
        @include('crm.policy.login-date')
    </div>
    <div class="row" data-fields="agent_name family_group_id"></div>
    <div class="row" data-fields="user_id policy_type_id"></div>
    <div class="row" data-fields="sub_type_id segment_id"></div>
    <div class="row" data-fields="company_id imd_company_id business_type" data-columns="3"></div>
    <div class="row" data-fields="branch_id"></div>

    </section>
    <section>
    <h2 class="h6 fw-semibold border-bottom pb-2 my-3">Vehicle/Nominee Details</h2>
    <div id="aiPolicyVehicle">
        <div class="row" data-fields="vehicle_reg_no vehicle_model vehicle_make"></div>
        <div class="row" data-fields="engine_no chassis_no fuel_type"></div>
        <div class="row" data-fields="ncb year_of_manufacture">
            @include('crm.policy.vehicle-capacity')
        </div>
    </div>
    <div class="row" data-fields="start_date end_date" data-columns="3">
        @include('crm.policy.policy-mode')
    </div>
    <div class="row" data-fields="nominee_name nominee_contact"></div>

    </section>
    <section>
    <h2 class="h6 fw-semibold border-bottom pb-2 my-3">Payment &amp; Premium</h2>
    <div class="row" data-fields="sum_assured vehicle_idv premium net_premium" data-columns="3"></div>
    <div class="row" data-fields="premium_own_damage premium_liability tax_amount payment_date" data-columns="4"></div>
    <div class="row">@include('crm.policy.cng-field')</div>
    <div class="row" data-fields="payment_mode amount commissionable_on" data-columns="4">
        @include('crm.policy.commission-base')
    </div>
    @include('crm.policy.commission-fields')
    @if($isVisible('policy_pdf'))
        <div class="mb-3">
            <a class="btn btn-sm btn-dark-blue" id="aiOriginalPdf" target="_blank" rel="noopener">View Original PDF</a>
            @unless($renewalPolicy)
                <label for="policy_pdf" class="form-label ms-2">Upload Main Policy PDF <small>(Optional)</small></label>
                <input type="file" class="form-control" name="policy_pdf" id="policy_pdf" accept="application/pdf,.pdf">
                <small class="text-muted">Leave blank to save the original PDF.</small>
                <div id="aiReplacement" class="mt-2" hidden>
                    <a class="btn btn-sm btn-dark-blue" target="_blank" rel="noopener">View PDF</a>
                    <button type="button" class="btn btn-sm btn-outline-secondary">Cancel Upload</button>
                </div>
            @endunless
        </div>
    @endif
    <div class="row" data-fields="remarks" data-columns="1"></div>
    </section>
    <div class="text-end mb-3" id="aiStepActions" hidden>
        <button type="button" class="btn btn-outline-dark-blue" id="aiPrevious">Previous</button>
        <button type="button" class="btn btn-dark-blue" id="aiNext">Next</button>
    </div>
    <h2 class="h6 fw-semibold border-bottom pb-2 my-3">Additional AI Details</h2>
</div>
@if($isVisible('amount'))
    <div class="row" hidden>
        <div class="col-md-6">
            <div class="ai-field-wrap">
                <label class="ai-field-label" for="amount">Payment Amount</label>
                <input type="number" step="0.01" class="form-control" name="amount" id="amount">
            </div>
        </div>
    </div>
@endif
