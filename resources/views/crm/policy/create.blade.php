@extends('layouts.masters')
@section('page_title', 'Add Insurance Policy')
@section('masters_content')
@push('scripts')
<script>
    (function initAjaxCsrf(attempt) {
        if (typeof window.jQuery === 'undefined') {
            if (attempt < 20) {
                setTimeout(function() {
                    initAjaxCsrf(attempt + 1);
                }, 100);
            }
            return;
        }

        var tokenMeta = document.querySelector('meta[name="csrf-token"]');
        var csrfToken = tokenMeta ? tokenMeta.getAttribute('content') : '';
        if (!csrfToken) {
            return;
        }

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': csrfToken
            }
        });
    })(0);
</script>
@endpush

<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<style>
    span.select2-selection.select2-selection--single.select2-selection--clearable {
        height: 38px !important;
        border: 1px solid #d2d6da !important;
        border-radius: 7px !important;
    }

    span#select2-family_group_id-container,
    span#select2-agent_name-container,
    span#select2-user_id-container,
    span#select2-policy_type_id-container,
    span#select2-sub_type_id-container,
    span#select2-segment_id-container,
    span#select2-company_id-container,
    span#select2-branch_id-container {
        color: #495057 !important;
        line-height: 34px !important;
        font-size: 0.875rem !important;
    }

    button.select2-selection__clear {
        height: 35px !important;
    }

    span.select2-selection.select2-selection--single {
        height: 37px;
        border: 1px solid #d2d6da !important;
        border-radius: 7px !important;
        color: #495057 !important;
    }

    span.select2-selection__placeholder {
        color: #495057 !important;
    }

    /* Keep Select2 + Add button on same row */
    .d-flex.gap-2 .select2-container {
        flex: 1 !important;
        width: 100% !important;
    }
    .d-flex.gap-2 > div[style*="flex"] {
        min-width: 0;
    }
    .d-flex.gap-2 .btn {
        align-self: flex-start;
        white-space: nowrap;
        height: 37px;
    }

    /* Select2 validation error state */
    .select2-error .select2-selection {
        border: 1px solid #dc3545 !important;
        border-radius: 7px !important;
    }

    @media (max-width: 576px) {
        .card-header {
            height: auto;
            min-height: 60px;
        }

        #issue {
            margin-top: -15px !important;
        }
    }

    @media only screen and (min-device-width: 768px) and (max-device-width: 1024px) and (orientation: portrait) and (-webkit-min-device-pixel-ratio: 2),
    only screen and (min-device-width: 768px) and (max-device-width: 1024px) and (orientation: landscape) and (-webkit-min-device-pixel-ratio: 2) {
        #issue {
            margin-top: -3px !important;
        }
    }
    .modal-content {
    
    margin-left: 0 !important;
}
.modal-dialog {
    margin-left: auto !important;
}
.fg-member-row.d-flex.gap-2.mb-2.align-items-center {
    flex-direction: column;
}

</style>

        <div class="card-header bg-white border-bottom py-3 px-3 px-md-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <h1 class="h4 mb-1 fw-semibold">Add Insurance Policy</h1>
                    <p class="text-muted small mb-0">Create a new insurance policy entry.</p>
                </div>
                <div class="d-flex flex-column align-items-md-end gap-1">
                    <div class="d-grid gap-2 d-md-flex flex-wrap justify-content-md-end">
                        @include('crm.policy.layout-toggle')
                        @if(app(\App\Services\FieldCustomizationService::class)->isFieldVisible('policies', 'policy_pdf'))
                        <input type="file" id="pdf_upload" accept=".pdf" style="display: none;">
                        <button type="button" class="btn btn-outline-dark-blue mb-0" onclick="document.getElementById('pdf_upload').click()">
                            <i class="fas fa-upload"></i> Upload Policy PDF
                        </button>
                        @endif
                        <a href="{{ route('policies.legacy.index') }}" class="btn btn-dark-blue mb-0">
                            <i class="fa-solid fa-angle-left pe-1"></i>
                            <span>Back</span>
                        </a>
                    </div>
                    <div class="small text-warning-emphasis text-md-end" role="note">
                        <i class="fa-solid fa-triangle-exclamation me-1"></i>
                        Please review all PDF-parsed details before saving the policy.
                    </div>
                </div>
            </div>
        </div>


@php
    if (!function_exists('field_label') && file_exists(app_path('Helpers/FieldCustomizationHelper.php'))) {
        require_once app_path('Helpers/FieldCustomizationHelper.php');
    }
    $customService = app(\App\Services\FieldCustomizationService::class);
    $fieldLabel = function(string $field, string $default) use ($customService) {
        return $customService->getFieldLabel('policies', $field, $default);
    };
    $isRequired = function(string $field, bool $default = false) use ($customService) {
        return $customService->isFieldRequired('policies', $field);
    };
    $isVisible = function(string $field, bool $default = true) use ($customService) {
        return $customService->isFieldVisible('policies', $field);
    };
    $validationMsg = function(string $field, string $default) use ($customService) {
        return $customService->getValidationMessage('policies', $field) ?: $default;
    };
@endphp
                    <form class="m-3" id="add_policy_form">
                        @csrf
                        <input type="hidden" name="base_url" id="base_url" value="<?= base_url(); ?>">

                        <div class="mb-4">
                            <div class="d-flex flex-wrap gap-2" id="policyFormSteps">
                                <button type="button" class="btn btn-outline-dark-blue active flex-grow-1 flex-md-grow-0" data-step="0">Policy Details</button>
                                <button type="button" class="btn btn-outline-dark-blue flex-grow-1 flex-md-grow-0" data-step="1">Vehicle/Nominee Details</button>
                                <button type="button" class="btn btn-outline-dark-blue flex-grow-1 flex-md-grow-0" data-step="2">Payment & Premium</button>
                            </div>
                        </div>

                        <!-- Step 1: User Selection -->
                        <div class="step step-1">
                            <div class="row">
                                <!-- Login Date -->
                                @if($isVisible('login_date'))
                                <div class="mb-3 flex-grow-1 col-lg-4">
                                    <label class="form-label" for="login_date">Login Date</label>
                                    <input type="date" class="form-control" name="login_date" id="login_date" data-allow-past-date="true">
                                </div>
                                @endif

                                @if($isVisible('policy_number', true))
                                <div class="mb-3 flex-grow-1 col-lg-4">
                                    <label for="policy_number" class="form-label">{{ $fieldLabel('policy_number', 'Policy Number') }} @if($isRequired('policy_number', true))<span class="text-danger">*</span>@endif</label>
                                    <input type="text" class="form-control" name="policy_number" id="policy_number" placeholder="{{ $fieldLabel('policy_number', 'Enter policy number') }}">
                                    <div class="invalid-feedback" id="policy_number_err"></div>
                                </div>
                                @endif

                                <!-- Agent Field with Dropdown from Profile & Edit Pencil Button -->
                                @if($isVisible('agent_name'))
                                <div class="mb-3 flex-grow-1 col-lg-4">
                                    <label class="form-label" for="agent_name">Agent <span class="text-muted small">(Optional)</span></label>
                                    <div class="d-flex gap-2">
                                        <div style="flex: 1;">
                                            <select class="form-control" name="agent_name[]" id="agent_name" multiple="multiple">
                                                @php
                                                    $defaultSelectedAgents = old('agent_name', $profileAgents ?? []);
                                                    if (is_string($defaultSelectedAgents)) {
                                                        $defaultSelectedAgents = array_filter(array_map('trim', explode(',', $defaultSelectedAgents)));
                                                    }
                                                @endphp
                                                @foreach(($profileAgents ?? []) as $ag)
                                                    <option value="{{ $ag }}" {{ in_array($ag, (array)$defaultSelectedAgents, true) ? 'selected' : '' }}>{{ $ag }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <button type="button" class="btn btn-outline-dark-blue px-3" data-bs-toggle="modal" data-bs-target="#modalManageAgents" title="Manage / Edit Agent Names">
                                            <i class="fa-solid fa-pencil"></i>
                                        </button>
                                    </div>
                                    <div class="invalid-feedback" id="agent_name_err"></div>
                                </div>
                                @endif

                                <?php
                                $session = session();
                                $currentUserId = $session->get('id');

                                if ($session->get("user_role") == 3) {  ?>
                                    @if($isVisible('staff_id'))
                                    <div class="mb-3 flex-grow-1 col-lg-4">
                                        <label class="form-label" for="staff_id">{{ $fieldLabel('staff_id', 'Staff / Sub-Agent Name') }} @if($isRequired('staff_id', false))<span class="text-danger">*</span>@endif</label>
                                        <select class="form-control" name="staff_id" id="staff_id">
                                            <!-- <option value="">-- Select Staff --</option> -->
                                            <?php foreach ($staffs as $staff): ?>
                                                <option
                                                    value="<?= $staff['id'] ?>"
                                                    <?= ($staff['id'] == $currentUserId) ? 'selected' : '' ?>>
                                                    <?= $staff['name'] ?? 'Unknown' ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <div class="invalid-feedback" id="staff_id_err"></div>
                                    </div>
                                    @endif
                                <?php } ?>
                                <?php if ($session->get("user_role") == 1): ?>
                                    @if($isVisible('staff_id'))
                                    <div class="mb-3 flex-grow-1 col-lg-4">
                                        <label class="form-label" for="staff_id">{{ $fieldLabel('staff_id', 'Staff / Sub-Agent Name') }} @if($isRequired('staff_id', false))<span class="text-danger">*</span>@endif</label>
                                        <select class="form-control" name="staff_id" id="staff_id">
                                            <?php foreach ($staffs as $staff): ?>
                                                <option
                                                    value="<?= $staff['id'] ?>"
                                                    <?= ($staff['id'] == $currentUserId) ? 'selected' : '' ?>>
                                                    <?= $staff['name'] ?? 'Unknown' ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <div class="invalid-feedback" id="staff_id_err"></div>
                                    </div>
                                    @endif
                                <?php endif; ?>

                                <!-- Policy Holder -->
                                @if($isVisible('family_group_id', true))
                                <div class="mb-3 flex-grow-1 col-lg-6">
                                    <label class="form-label" for="family_group_id">{{ $fieldLabel('family_group_id', 'Family Group') }} @if($isRequired('family_group_id', false))<span class="text-danger">*</span>@else<span class="text-muted small">(Optional)</span>@endif</label>
                                    <div class="d-flex gap-2">
                                        <div style="flex: 1;">
                                            <select class="form-control" name="family_group_id" id="family_group_id">
                                                <option value="">-- {{ $fieldLabel('family_group_id', 'Select Family Group') }} --</option>
                                                <?php foreach ($familyGroups as $familyGroup): ?>
                                                    <option
                                                        value="<?= $familyGroup['id'] ?>"
                                                        data-holder-id="<?= $familyGroup['holder_id'] ?? '' ?>">
                                                        <?= $familyGroup['group_name'] ?? 'Unnamed Group' ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <button type="button" class="btn btn-dark-blue px-3" data-bs-toggle="modal" data-bs-target="#modalFamilyGroup"><i class="bi bi-plus-lg me-1"></i> Add</button>
                                    </div>
                                    <div class="invalid-feedback d-block text-danger small mt-1" id="family_group_id_err"></div>
                                </div>
                                @endif

                                @if($isVisible('user_id', true))
                                <div class="mb-3 flex-grow-1 col-lg-6">
                                    <label class="form-label" for="user_id">{{ $fieldLabel('user_id', 'Policy Holder Name') }} @if($isRequired('user_id', true))<span class="text-danger">*</span>@endif</label>
                                    <div class="d-flex gap-2">
                                        <div style="flex: 1;">
                                            <select class="form-control" name="user_id" id="user_id">
                                                <option value="">-- {{ $fieldLabel('user_id', 'Select Holder') }} --</option>
                                                <?php foreach ($users as $u): ?>
                                                    <option value="<?= $u['id'] ?>">
                                                        <?= htmlspecialchars($u['name']) ?> <?= !empty($u['email']) ? '('.htmlspecialchars($u['email']).')' : '' ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <button type="button" class="btn btn-dark-blue px-3" data-bs-toggle="modal" data-bs-target="#modalPolicyHolder"><i class="bi bi-plus-lg me-1"></i> Add</button>
                                    </div>
                                    <div class="invalid-feedback d-block text-danger small mt-1" id="user_id_err"></div>
                                </div>
                                @endif

                                @if($isVisible('policy_type_id', true))
                                <div class="mb-3 flex-grow-1 col-lg-6">
                                    <label class="form-label" for="policy_type_id">{{ $fieldLabel('policy_type_id', 'Select Policy Type') }} @if($isRequired('policy_type_id', true))<span class="text-danger">*</span>@endif</label>
                                    <div class="d-flex gap-2">
                                        <div style="flex: 1;">
                                            <select class="form-control" name="policy_type_id" id="policy_type_id">
                                                <option value="">-- {{ $fieldLabel('policy_type_id', 'Select Policy Type') }} --</option>
                                                <?php foreach ($policyTypes as $pt): ?>
                                                    <option value="<?= $pt['id'] ?>"><?= $pt['name'] ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <button type="button" class="btn btn-dark-blue px-3" data-bs-toggle="modal" data-bs-target="#modalPolicyType"><i class="bi bi-plus-lg me-1"></i> Add</button>
                                    </div>
                                    <div class="invalid-feedback d-block text-danger small mt-1" id="policy_type_err"></div>
                                </div>
                                @endif

                                <!-- Hidden input for storing policy type name -->
                                <input type="hidden" name="policy_type_name" id="policy_type_name">

                                <!-- Policy Sub Type -->
                                @if($isVisible('sub_type_id', true))
                                <div class="mb-3 flex-grow-1 col-lg-6">
                                    <label class="form-label" for="sub_type_id">{{ $fieldLabel('sub_type_id', 'Policy Sub Type') }} @if($isRequired('sub_type_id', false))<span class="text-danger">*</span>@else<span class="text-muted small">(Optional)</span>@endif</label>
                                    <div class="d-flex gap-2">
                                        <div style="flex: 1;">
                                            <select class="form-control" name="sub_type_id" id="sub_type_id">
                                                <option value="">-- {{ $fieldLabel('sub_type_id', 'Select Sub Type') }} --</option>
                                            </select>
                                        </div>
                                        <button type="button" class="btn btn-dark-blue px-3" data-bs-toggle="modal" data-bs-target="#modalPolicySubType"><i class="bi bi-plus-lg me-1"></i> Add</button>
                                    </div>
                                    <div class="invalid-feedback d-block text-danger small mt-1" id="sub_type_err"></div>
                                </div>
                                @endif

                                @if($isVisible('segment_id', true))
                                <div class="mb-3 flex-grow-1 col-lg-6">
                                    <label class="form-label" for="segment_id">{{ $fieldLabel('segment_id', 'Segment') }} @if($isRequired('segment_id', false))<span class="text-danger">*</span>@else<span class="text-muted small">(Optional)</span>@endif</label>
                                    <div class="d-flex gap-2">
                                        <div style="flex: 1;">
                                            <select class="form-control" name="segment_id" id="segment_id">
                                                <option value="">-- {{ $fieldLabel('segment_id', 'Select Segment') }} --</option>
                                            </select>
                                        </div>
                                        <button type="button" class="btn btn-dark-blue px-3" data-bs-toggle="modal" data-bs-target="#modalSegment"><i class="bi bi-plus-lg me-1"></i> Add</button>
                                    </div>
                                    <div class="invalid-feedback d-block text-danger small mt-1" id="segment_err"></div>
                                </div>
                                @endif

                                <!-- Company -->
                            </div>
                            <div class="row">
                                @if($isVisible('company_id', true))
                                <div class="mb-3 flex-grow-1 col-lg-4">
                                    <label class="form-label" for="company_id">{{ $fieldLabel('company_id', 'Insurance Company') }} @if($isRequired('company_id', true))<span class="text-danger">*</span>@else<span class="text-muted small">(Optional)</span>@endif</label>
                                    <div class="d-flex gap-2">
                                        <div style="flex: 1;">
                                            <select class="form-control" name="company_id" id="company_id">
                                                <option value="">-- {{ $fieldLabel('company_id', 'Select Company') }} --</option>
                                                <?php foreach ($companies as $c): ?>
                                                    <option value="<?= $c['id'] ?>" data-commission="<?= esc($c['commission'] ?? ''); ?>"><?= $c['name'] ?><?= !empty($c['commission']) ? ' (' . $c['commission'] . '%)' : '' ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <button type="button" class="btn btn-dark-blue px-3" data-bs-toggle="modal" data-bs-target="#modalInsuranceCompany"><i class="bi bi-plus-lg me-1"></i> Add</button>
                                    </div>
                                    @if($isVisible('company_commission'))
                                    <div id="company_comm_badge_wrap" class="mt-1 small fw-semibold text-primary" style="display: none;">
                                        <i class="fa-solid fa-percent me-1"></i>Company Commission: <span id="company_comm_badge_val" class="badge bg-primary text-white">0%</span>
                                    </div>
                                    @endif
                                    <div class="invalid-feedback d-block text-danger small mt-1" id="company_err"></div>
                                </div>
                                @endif

                                <!-- Companies (IMD) -->
                                @php
                                    $imdCompanies = \App\Models\ImdCompany::where('status', 1)->orderBy('imd')->get();
                                @endphp
                                @if($isVisible('imd_company_id'))
                                <div class="mb-3 flex-grow-1 col-lg-4">
                                    <label class="form-label" for="imd_company_id">IMD <span class="text-muted small">(Optional)</span></label>
                                    <div class="d-flex gap-2">
                                        <div style="flex: 1;">
                                            <select class="form-control" name="imd_company_id" id="imd_company_id">
                                                <option value="">-- Select IMD --</option>
                                                @foreach($imdCompanies as $imdComp)
                                                    <option value="{{ $imdComp->id }}">{{ $imdComp->imd }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <button type="button" class="btn btn-dark-blue px-3" data-bs-toggle="modal" data-bs-target="#modalImdCompany"><i class="bi bi-plus-lg me-1"></i> Add</button>
                                    </div>
                                    <div class="invalid-feedback d-block text-danger small mt-1" id="imd_company_err"></div>
                                </div>
                                @endif

                                @include('crm.policy.business-field')

                            </div>
                            <div class="row">
                                @if($isVisible('branch_id', true))
                                <div class="mb-3 flex-grow-1 col-lg-6">
                                    <label class="form-label" for="branch_id">{{ $fieldLabel('branch_id', 'Branch') }} @if($isRequired('branch_id', false))<span class="text-danger">*</span>@else<span class="text-muted small">(Optional)</span>@endif</label>
                                    <div class="d-flex gap-2">
                                        <div style="flex: 1;">
                                            <select class="form-control" name="branch_id" id="branch_id">
                                                <option value="">-- {{ $fieldLabel('branch_id', 'Select Branch') }} --</option>
                                            </select>
                                        </div>
                                        <button type="button" class="btn btn-dark-blue px-3" data-bs-toggle="modal" data-bs-target="#modalBranch"><i class="bi bi-plus-lg me-1"></i> Add</button>
                                    </div>
                                    <div class="invalid-feedback d-block text-danger small mt-1" id="branch_err"></div>
                                </div>
                                @endif
                            </div>
                        </div>



                        <!-- Step 3: Policy Dates & Nominee -->
                        <div class="step step-2 d-none">

                            <!-- Vehicle Insurance Fields -->
                            <div id="vehicle_fields" class="insurance-fields d-none">
                                <div class="row">
                                    @if($isVisible('vehicle_reg_no', true))
                                    <div class="mb-3 flex-grow-1 col-lg-6">
                                        <label for="vehicle_reg_no" class="form-label">{{ $fieldLabel('vehicle_reg_no', 'Vehicle Registration Number') }} @if($isRequired('vehicle_reg_no', false))<span class="text-danger">*</span>@endif</label>
                                        <input type="text" class="form-control" name="vehicle_reg_no" id="vehicle_reg_no" placeholder="{{ $fieldLabel('vehicle_reg_no', 'Vehicle Registration Number') }}">
                                        <div class="invalid-feedback" id="vehicle_reg_no_err"></div>
                                    </div>
                                    @endif

                                    @if($isVisible('vehicle_model', true))
                                    <div class="mb-3 flex-grow-1 col-lg-6">
                                        @include('crm.policy.vehicle-model-make', ['modelRequired' => $isRequired('vehicle_model', false)])
                                    </div>
                                    @endif

                                    @if($isVisible('engine_no', true))
                                    <div class="mb-3 flex-grow-1 col-lg-6">
                                        <label for="engine_no" class="form-label">{{ $fieldLabel('engine_no', 'Engine Number') }} @if($isRequired('engine_no', false))<span class="text-danger">*</span>@endif</label>
                                        <input type="text" class="form-control" name="engine_no" id="engine_no" placeholder="{{ $fieldLabel('engine_no', 'Engine Number') }}">
                                        <div class="invalid-feedback" id="engine_no_err"></div>
                                    </div>
                                    @endif

                                    @if($isVisible('chassis_no', true))
                                    <div class="mb-3 flex-grow-1 col-lg-6">
                                        <label for="chassis_no" class="form-label">{{ $fieldLabel('chassis_no', 'Chassis Number') }} @if($isRequired('chassis_no', false))<span class="text-danger">*</span>@endif</label>
                                        <input type="text" class="form-control" name="chassis_no" id="chassis_no" placeholder="{{ $fieldLabel('chassis_no', 'Chassis Number') }}">
                                        <div class="invalid-feedback" id="chassis_no_err"></div>
                                    </div>
                                    @endif

                                    @if($isVisible('fuel_type', true))
                                    <div class="mb-3 flex-grow-1 col-lg-6">
                                        <label for="fuel_type" class="form-label">{{ $fieldLabel('fuel_type', 'Fuel Type') }} @if($isRequired('fuel_type', false))<span class="text-danger">*</span>@endif</label>
                                        <select class="form-control" name="fuel_type" id="fuel_type">
                                            <option value="">-- {{ $fieldLabel('fuel_type', 'Select Fuel Type') }} --</option>
                                            <option value="Petrol">Petrol</option>
                                            <option value="Diesel">Diesel</option>
                                            <option value="Electric">Electric</option>
                                        </select>
                                        <div class="invalid-feedback" id="fuel_type_err"></div>
                                    </div>
                                    @endif

                                    @if($isVisible('cc', true))
                                    <div class="mb-3 flex-grow-1 col-lg-6">
                                        <label for="cc" class="form-label">{{ $fieldLabel('cc', 'Engine Capacity (CC)') }} @if($isRequired('cc', false))<span class="text-danger">*</span>@endif</label>
                                        <input type="number" class="form-control" name="cc" id="cc">
                                        <div class="invalid-feedback" id="cc_err"></div>
                                    </div>
                                    @endif

                                    @if($isVisible('gvw', true))
                                    <div class="mb-3 flex-grow-1 col-lg-6">
                                        <label for="gvw" class="form-label">{{ $fieldLabel('gvw', 'Gross Vehicle Weight (GVW)') }} @if($isRequired('gvw', false))<span class="text-danger">*</span>@endif</label>
                                        <input type="number" class="form-control" name="gvw" id="gvw">
                                        <div class="invalid-feedback" id="gvw_err"></div>
                                    </div>
                                    @endif

                                    @if($isVisible('ncb', true))
                                    <div class="mb-3 flex-grow-1 col-lg-6">
                                        <label for="ncb" class="form-label">{{ $fieldLabel('ncb', 'No Claim Bonus') }} @if($isRequired('ncb', false))<span class="text-danger">*</span>@else<span class="text-muted small">(Optional)</span>@endif</label>
                                        <input type="text" class="form-control" name="ncb" id="ncb">
                                        <div class="invalid-feedback" id="ncb_err"></div>
                                    </div>
                                    @endif

                                    @if($isVisible('year_of_manufacture', true))
                                    <div class="mb-3 flex-grow-1 col-lg-6">
                                        <label for="year_of_manufacture" class="form-label">{{ $fieldLabel('year_of_manufacture', 'Year of Manufacture') }} @if($isRequired('year_of_manufacture', false))<span class="text-danger">*</span>@else<span class="text-muted small">(Optional)</span>@endif</label>
                                        <input type="number" class="form-control" name="year_of_manufacture" id="year_of_manufacture">
                                        <div class="invalid-feedback" id="year_of_manufacture_err"></div>
                                    </div>
                                    @endif
                                </div>
                            </div>



                            <div class="row">
                                @if($isVisible('policy_mode', true))
                                <div class="mb-3 flex-grow-1 col-lg-4">
                                    <label class="form-label" for="policy_mode">{{ $fieldLabel('policy_mode', 'Payment Mode') }} @if($isRequired('policy_mode', false))<span class="text-danger">*</span>@else<span class="text-muted small">(Optional)</span>@endif</label>
                                    <select class="form-control" name="policy_mode" id="policy_mode">
                                        <option value="">-- {{ $fieldLabel('policy_mode', 'Select Payment Mode') }} --</option>
                                        <option value="Monthly">Monthly</option>
                                        <option value="Quarterly">Quarterly</option>
                                        <option value="Half-Yearly">Half-Yearly</option>
                                        <option value="Yearly">Yearly</option>
                                    </select>
                                    <div class="invalid-feedback" id="policy_mode_err"></div>
                                </div>
                                @endif

                                @if($isVisible('start_date', true))
                                <div class="mb-3 flex-grow-1 col-lg-4">
                                    <label class="form-label" for="start_date">{{ $fieldLabel('start_date', 'Start Date') }} @if($isRequired('start_date', true))<span class="text-danger">*</span>@endif</label>
                                    <input type="date" class="form-control" name="start_date" id="start_date" data-allow-past-date="true">
                                    <div class="invalid-feedback" id="start_date_err"></div>
                                </div>
                                @endif

                                @if($isVisible('end_date', true))
                                <div class="mb-3 flex-grow-1 col-lg-4">
                                    <label class="form-label" for="end_date">{{ $fieldLabel('end_date', 'End Date') }} @if($isRequired('end_date', true))<span class="text-danger">*</span>@endif</label>
                                    <input type="date" class="form-control" name="end_date" id="end_date" data-allow-past-date="true">
                                    <div class="invalid-feedback" id="end_date_err"></div>
                                </div>
                                @endif
                            </div>

                            <div class="row">
                                @if($isVisible('nominee_name', true))
                                <div class="mb-3 flex-grow-1 col-lg-6">
                                    <label class="form-label" for="nominee_name">{{ $fieldLabel('nominee_name', 'Nominee Name') }} @if($isRequired('nominee_name', false))<span class="text-danger">*</span>@endif</label>
                                    <input type="text" class="form-control" name="nominee_name" id="nominee_name" placeholder="{{ $fieldLabel('nominee_name', 'Nominee Name') }}">
                                    <div class="invalid-feedback" id="nominee_name_err"></div>
                                </div>
                                @endif

                                @if($isVisible('nominee_contact', true))
                                <div class="mb-3 flex-grow-1 col-lg-6">
                                    <label class="form-label" for="nominee_contact">{{ $fieldLabel('nominee_contact', 'Nominee Contact') }} @if($isRequired('nominee_contact', false))<span class="text-danger">*</span>@endif</label>
                                    <input type="text" class="form-control" name="nominee_contact" id="nominee_contact" placeholder="{{ $fieldLabel('nominee_contact', 'Nominee Contact') }}">
                                    <div class="invalid-feedback" id="nominee_contact_err"></div>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Step 4: Premium, Payment, Sum Assured -->
                        <div class="step step-3 d-none">
                            <div class="row">
                                <!-- Sum Assured (only for NON-Vehicle insurance) -->
                                @if($isVisible('sum_assured', true))
                                <div class="mb-3 flex-grow-1 col-lg-4 non-vehicle-field">
                                    <label class="form-label" for="sum_assured">{{ $fieldLabel('sum_assured', 'Sum Assured') }} @if($isRequired('sum_assured', false))<span class="text-danger">*</span>@endif</label>
                                    <input type="number" step="0.01" class="form-control" name="sum_assured" id="sum_assured">
                                    <span id="sum_assured_err" class="text-danger"></span>
                                </div>
                                @endif
                                
                                <!-- Vehicle IDV (only for Vehicle insurance) -->
                                @if($isVisible('vehicle_idv', true))
                                <div class="mb-3 flex-grow-1 col-lg-4 vehicle-only-field d-none">
                                    <label class="form-label" for="vehicle_idv">{{ $fieldLabel('vehicle_idv', 'Vehicle IDV') }} @if($isRequired('vehicle_idv', false))<span class="text-danger">*</span>@endif</label>
                                    <input type="number" step="0.01" class="form-control" name="vehicle_idv" id="vehicle_idv">
                                    <span id="vehicle_idv_err" class="text-danger"></span>
                                </div>
                                @endif

                                @if($isVisible('total_premium'))
                                <div class="mb-3 flex-grow-1 col-lg-4">
                                    <label class="form-label" for="total_premium">Total Premium <span class="text-muted small">(Optional)</span></label>
                                    <input type="number" step="0.01" class="form-control" name="total_premium" id="total_premium">
                                </div>
                                @endif

                                @if($isVisible('premium', true))
                                <div class="mb-3 flex-grow-1 col-lg-4">
                                    <label class="form-label" for="premium">{{ $fieldLabel('premium', 'Net Premium Amount') }} @if($isRequired('premium', true))<span class="text-danger">*</span>@endif</label>
                                    <input type="number" step="0.01" class="form-control" name="premium" id="premium">
                                    <span id="premium_err" class="text-danger"></span>
                                </div>
                                @endif

                            </div>
                            <div class="row">
                                @if($isVisible('premium_own_damage'))
                                <div class="mb-3 flex-grow-1 col-lg-3">
                                    <label class="form-label" for="premium_own_damage">OD (On damage) <span class="text-muted small">(Optional)</span></label>
                                    <input type="number" step="0.01" min="0" class="form-control" name="premium_own_damage" id="premium_own_damage" value="{{ old('premium_own_damage') }}">
                                </div>
                                @endif

                                @if($isVisible('premium_liability'))
                                <div class="mb-3 flex-grow-1 col-lg-3">
                                    <label class="form-label" for="premium_liability">TP (third party) <span class="text-muted small">(Optional)</span></label>
                                    <input type="number" step="0.01" min="0" class="form-control" name="premium_liability" id="premium_liability" value="{{ old('premium_liability') }}">
                                </div>
                                @endif

                                @if($isVisible('tax_amount', true))
                                <div class="mb-3 flex-grow-1 col-lg-3">
                                    <label class="form-label" for="tax_amount">{{ $fieldLabel('tax_amount', 'Tax Amount') }} @if($isRequired('tax_amount', false))<span class="text-danger">*</span>@else<span class="text-muted small">(Optional)</span>@endif</label>
                                    <input type="number" step="0.01" min="0" class="form-control" name="tax_amount" id="tax_amount">
                                    <span id="tax_amount_err" class="text-danger"></span>
                                </div>
                                @endif

                                @if($isVisible('payment_date', true))
                                <div class="mb-3 flex-grow-1 col-lg-3">
                                    <label class="form-label" for="payment_date">{{ $fieldLabel('payment_date', 'Payment Date') }} @if($isRequired('payment_date', false))<span class="text-danger">*</span>@else<span class="text-muted small">(Optional)</span>@endif</label>
                                    <input type="date" class="form-control" name="payment_date" id="payment_date" data-allow-past-date="true">
                                    <span id="payment_date_err" class="text-danger"></span>
                                </div>
                                @endif
                            </div>

                            <!-- CNG/LPG Unit (only for Vehicle insurance) -->
                            <div class="row vehicle-only-field d-none">
                                @if($isVisible('cng_lpg_unit'))
                                <div class="mb-3 flex-grow-1 col-lg-6">
                                    <label class="form-label" for="cng_lpg_unit">CNG/LPG Unit</label>
                                    <input type="text" class="form-control" name="cng_lpg_unit" id="cng_lpg_unit" placeholder="Enter CNG/LPG unit details">
                                    <span id="cng_lpg_unit_err" class="text-danger"></span>
                                </div>
                                @endif
                            </div>

                            <div class="row">
                                @if($isVisible('payment_mode'))
                                <div class="mb-3 flex-grow-1 col-lg-3">
                                    <label class="form-label" for="payment_mode">Payment Type <span class="text-muted small">(Optional)</span></label>
                                    <select class="form-control" name="payment_mode" id="payment_mode">
                                        <option value="">-- Select Payment Type --</option>
                                        <option value="Cash">Cash</option>
                                        <option value="Online">Online</option>
                                        <option value="Bank">Bank</option>
                                        <option value="Card">Card</option>
                                    </select>
                                    <span id="payment_mode_err" class="text-danger"></span>
                                </div>
                                @endif
                                @if($isVisible('amount'))
                                <div class="mb-3 flex-grow-1 col-lg-3">
                                    <label class="form-label" for="amount">Payment Amount <span class="text-muted small">(Optional)</span></label>
                                    <input type="number" step="0.01" class="form-control" name="amount" id="amount">
                                    <span id="amount_err" class="text-danger"></span>
                                </div>
                                @endif
                                @if($isVisible('commissionable_on'))
                                <div class="mb-3 flex-grow-1 col-lg-3">
                                    <label class="form-label" for="commissionable_on">Commissionable On <span class="text-muted small">(Optional)</span></label>
                                    <select class="form-control" name="commissionable_on" id="commissionable_on">
                                        <option value="">-- Select --</option>
                                        <option value="OD" {{ old('commissionable_on') === 'OD' ? 'selected' : '' }}>OD (On damage)</option>
                                        <option value="TP" {{ old('commissionable_on') === 'TP' ? 'selected' : '' }}>TP (third party)</option>
                                        <option value="Net Amount" {{ old('commissionable_on') === 'Net Amount' ? 'selected' : '' }}>Net Amount</option>
                                    </select>
                                    <span id="commissionable_on_err" class="text-danger"></span>
                                </div>
                                @endif
                                @if($isVisible('commissionable_premium'))
                                <div class="mb-3 flex-grow-1 col-lg-3">
                                    <label class="form-label" for="commissionable_premium">Commissionable Premium</label>
                                    <input type="number" step="0.01" class="form-control bg-light" name="commissionable_premium" id="commissionable_premium" readonly value="{{ old('commissionable_premium', '0.00') }}">
                                </div>
                                @endif
                            </div>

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

                            <div class="row">
                                @if($isVisible('policy_pdf'))
                                <div class="mb-3 col-lg-12">
                                    <label class="form-label" for="policy_pdf">Upload Main Policy PDF <span class="text-muted small">(Optional)</span></label>
                                    <input type="file" class="form-control" name="policy_pdf" id="policy_pdf" accept="application/pdf,.pdf">
                                    <div id="policyPdfActions" class="d-none d-flex flex-wrap gap-2 my-2">
                                        <a id="previewPolicyPdf" class="btn btn-sm btn-dark-blue" target="_blank" rel="noopener noreferrer">
                                            <i class="fa-solid fa-eye me-1"></i>View PDF
                                        </a>
                                        <button type="button" id="cancelPolicyPdf" class="btn btn-sm btn-outline-secondary">Cancel Upload</button>
                                    </div>
                                    <small class="text-muted">Upload the policy PDF document (saved to policy PDF history).</small>
                                </div>
                                @endif
                            </div>

                            @if($isVisible('remarks', true))
                            <div class="row">
                                <div class="mb-3 col-lg-12">
                                    <label class="form-label" for="remarks">{{ $fieldLabel('remarks', 'Remarks') }} @if($isRequired('remarks', false))<span class="text-danger">*</span>@endif</label>
                                    <textarea class="form-control" name="remarks" id="remarks" rows="2" placeholder="{{ $fieldLabel('remarks', 'Remarks') }}"></textarea>
                                </div>
                            </div>
                            @endif
                        </div>
                        </div>


                        <div class="mt-4 pt-4 border-top d-flex justify-content-between align-items-center gap-2">
                            <a href="{{ route('policies.legacy.index') }}" class="btn btn-outline-dark-blue px-4">Cancel</a>
                            <div class="d-flex gap-2 ms-auto">
                                <button type="button" class="btn btn-outline-dark-blue d-none px-4" id="prevBtn">Previous</button>
                                <button type="button" class="btn btn-dark-blue px-4" id="nextBtn">Next</button>
                            </div>
                        </div>
                    </form>
        </div>
    </div>
</div>

@push('styles')
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@push('scripts')
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.full.min.js"></script>
<!-- PDF.js extracts policy text directly in the user's browser. -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
@endpush

@push('scripts')
<script>
    // console.log('🚀 Policy Create Page Scripts Loading...');
    // console.log('📋 Console logging enabled - check console filters if logs not visible');
    $(document).ready(function() {
        // console.log('✅ Document Ready - Initializing Select2...');
        // Family Group
        $('#family_group_id').select2({
            placeholder: "-- Select Family Group --",
            allowClear: true,
            width: '100%'
        });

        $('#agent_name').select2({
            placeholder: "-- Select Agent --",
            allowClear: true,
            width: '100%'
        });

        $('#staff_id').select2({
            placeholder: "-- Select Self / Sub Agent --",
            allowClear: true,
            width: '100%'
        });

        // Policy Holder Name
        $('#user_id').select2({
            placeholder: "-- Select Holder --",
            allowClear: true,
            width: '100%',
            templateResult: function (user) {
                if (!user.id) {
                    return user.text;
                }
                var $container = $(
                    '<div class="d-flex justify-content-between align-items-center w-100">' +
                    '<span style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 90%;">' + user.text + '</span>' +
                    '<button type="button" class="btn btn-sm text-danger delete-user-btn" style="padding: 0 5px;" title="Delete Policy Holder">' +
                    '<i class="bi bi-x-circle-fill"></i>' +
                    '</button>' +
                    '</div>'
                );
                
                $container.find('.delete-user-btn').on('mouseup', function(e) {
                    e.stopPropagation(); // prevent select2 from selecting option
                    window.crmConfirm('Are you sure you want to delete this policy holder?', { confirmButtonColor: '#0f172a' }).then(function(result) {
                        if (result.isConfirmed) {
                            var baseUrl = $('#base_url').val() || '<?= base_url() ?>';
                            $.ajax({
                                url: baseUrl + 'delete-policy-customer/' + user.id,
                                type: 'POST',
                                data: {
                                    _token: $('meta[name="csrf-token"]').attr('content')
                                },
                                success: function(res) {
                                    if (res.success) {
                                        $('#user_id').find('option[value="' + user.id + '"]').remove();
                                        $('#user_id').select2('close');
                                        window.crmAlert(res.message, 'success');
                                    } else {
                                        window.crmAlert(res.message, 'error');
                                    }
                                },
                                error: function() {
                                    window.crmAlert('An error occurred.', 'error');
                                }
                            });
                        }
                    });
                });
                return $container;
            }
        });

        // Policy Type
        $('#policy_type_id').select2({
            placeholder: "-- Select Policy Type --",
            allowClear: true,
            width: '100%'
        });

        // Segment
        $('#segment_id').select2({
            placeholder: "-- Select Segment --",
            allowClear: true,
            width: '100%'
        });

        // Policy Sub Type
        $('#sub_type_id').select2({
            placeholder: "-- Select Sub Type --",
            allowClear: true,
            width: '100%'
        });

        // Insurance Company
        $('#company_id').select2({
            placeholder: "-- Select Company --",
            allowClear: true,
            width: '100%'
        });

        // Branch
        $('#branch_id').select2({
            placeholder: "-- Select Branch --",
            allowClear: true,
            width: '100%'
        });
    });
</script>


<script>
    $(document).ready(function() {
        // Track to prevent duplicate AJAX calls for policy type
        var currentPolicyTypeId = null;
        var isLoadingPolicyOptions = false;
        var policyOptionsLoadedForType = null;

        $('#policy_type_id').on('change', function() {
            var policyTypeId = $(this).val();

            // Prevent duplicate calls for the same policy type ID
            if (policyTypeId === policyOptionsLoadedForType &&
                $('#sub_type_id').find('option').length > 1 &&
                $('#segment_id').find('option').length > 1) {
                // console.log('⏭️ Policy options already loaded for type:', policyTypeId);
                return;
            }

            // Prevent multiple simultaneous AJAX calls
            if (isLoadingPolicyOptions && policyTypeId === currentPolicyTypeId) {
                // console.log('⏳ Already loading policy options for type:', policyTypeId);
                return;
            }

            // Update tracking variables
            currentPolicyTypeId = policyTypeId;
            isLoadingPolicyOptions = true;

            // Select elements
            var $subTypeSelect = $('#sub_type_id');
            var $segmentSelect = $('#segment_id');

            // Show loading in both dropdowns
            $subTypeSelect.html('<option value="">Loading...</option>');
            $segmentSelect.html('<option value="">Loading...</option>');

            if (policyTypeId) {
                // Fetch Policy Sub Types
                $.ajax({
                    url: "<?= base_url('policy-sub-types') ?>/" + policyTypeId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $subTypeSelect.html('<option value="">-- Select Sub Type --</option>');
                        $.each(data, function(index, sub) {
                            $subTypeSelect.append('<option value="' + sub.id + '">' + sub.name + '</option>');
                        });
                        // Trigger change event
                        $subTypeSelect.trigger('change');

                        // Mark as loaded if both requests complete
                        if ($segmentSelect.find('option').length > 1) {
                            isLoadingPolicyOptions = false;
                            policyOptionsLoadedForType = policyTypeId;
                        }
                    },
                    error: function(xhr, status, error) {
                        isLoadingPolicyOptions = false;
                        $subTypeSelect.html('<option value="">-- Select Sub Type --</option>');
                        $subTypeSelect.trigger('change.select2');
                        console.error('Error fetching sub-types:', error);
                    }
                });

                // Fetch Segments
                $.ajax({
                    url: "<?= base_url('segments-by-type') ?>/" + policyTypeId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $segmentSelect.html('<option value="">-- Select Segment --</option>');
                        if (data.length > 0) {
                            $.each(data, function(index, segment) {
                                $segmentSelect.append('<option value="' + segment.id + '">' + segment.name + '</option>');
                            });
                        } else {
                            $segmentSelect.html('<option value="">No segments available</option>');
                        }
                        // Trigger change event
                        $segmentSelect.trigger('change');

                        // Mark as loaded if both requests complete
                        if ($subTypeSelect.find('option').length > 1) {
                            isLoadingPolicyOptions = false;
                            policyOptionsLoadedForType = policyTypeId;
                        }
                    },
                    error: function(xhr, status, error) {
                        isLoadingPolicyOptions = false;
                        $segmentSelect.html('<option value="">-- Select Segment --</option>');
                        $segmentSelect.trigger('change');
                        console.error('Error fetching segments:', error);
                    }
                });

            } else {
                // Reset tracking variables
                currentPolicyTypeId = null;
                isLoadingPolicyOptions = false;
                policyOptionsLoadedForType = null;

                // Reset dropdowns if no policy type selected
                $subTypeSelect.html('<option value="">-- Select Sub Type --</option>');
                $segmentSelect.html('<option value="">-- Select Segment --</option>');
            }
        });
        // Track to prevent duplicate AJAX calls
        var currentCompanyId = null;
        var isLoadingBranches = false;
        var branchesLoadedForCompany = null;

        $('#company_id').on('change', function() {
            var companyId = $(this).val();
            var baseUrl = $('#base_url').val();
            var $branchSelect = $('#branch_id');

            // Prevent duplicate calls for the same company ID
            if (companyId === branchesLoadedForCompany && $branchSelect.find('option').length > 1) {
                // console.log('⏭️ Branches already loaded for company:', companyId);
                return;
            }

            // Prevent multiple simultaneous AJAX calls
            if (isLoadingBranches && companyId === currentCompanyId) {
                // console.log('⏳ Already loading branches for company:', companyId);
                return;
            }

            // Update tracking variables
            currentCompanyId = companyId;
            isLoadingBranches = true;

            // Show loading while fetching branches
            $branchSelect.html('<option value="">Loading...</option>');

            if (companyId) {
                var branchUrl = baseUrl.replace(/\/+$/, '') + '/get-branches/' + companyId;
                $.ajax({
                    url: branchUrl,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        isLoadingBranches = false;
                        branchesLoadedForCompany = companyId;

                        if (data.length > 0) {
                            $branchSelect.html('<option value="">-- Select Branch --</option>');
                            $.each(data, function(index, branch) {
                                $branchSelect.append('<option value="' + branch.id + '">' + branch.name + '</option>');
                            });
                        } else {
                            $branchSelect.html('<option value="">No branches available</option>');
                        }
                        // Trigger change event
                        $branchSelect.trigger('change');
                    },
                    error: function() {
                        isLoadingBranches = false;
                        $branchSelect.html('<option value="">-- Select Branch --</option>');
                        $branchSelect.trigger('change.select2');
                        window.crmAlert('Could not fetch branches');
                    }
                });
            } else {
                isLoadingBranches = false;
                branchesLoadedForCompany = null;
                $branchSelect.html('<option value="">-- Select Branch --</option>');
                $branchSelect.trigger('change.select2');
            }

            // Auto-fill Company Commission % if present on company and update display badge
            var commMethod = '{{ $commissionCalculationMethod ?? "company_wise" }}';
            var selectedCompanyOpt = $(this).find('option:selected');
            var companyComm = selectedCompanyOpt.data('commission');
            if (companyComm !== undefined && companyComm !== '' && companyComm !== null && companyComm !== 0 && companyComm !== '0') {
                $('#company_commission_percentage').val(companyComm);
                $('#company_comm_badge_val').text(companyComm + '%');
                $('#company_comm_badge_wrap').show();
                calculateCommissionDistribution();
            } else {
                $('#company_comm_badge_wrap').hide();
                if (commMethod === 'company_wise' && companyId) {
                    calculateCommissionDistribution();
                }
            }
        });

        // Commission Distribution Calculation Logic
        function getCommissionablePremium() {
            var commOn = $('#commissionable_on').val();
            if (commOn === 'OD') {
                return parseFloat($('#premium_own_damage').val()) || 0;
            } else if (commOn === 'TP') {
                return parseFloat($('#premium_liability').val()) || 0;
            }
            return parseFloat($('#premium').val()) || 0;
        }

        function calculateCommissionDistribution() {
            var premium = getCommissionablePremium();
            $('#commissionable_premium').val(premium.toFixed(2));
            var companyPct = parseFloat($('#company_commission_percentage').val()) || 0;
            var agentPct = parseFloat($('#agent_commission_percentage').val()) || 0;

            // Own Commission % = Company Commission % - Agent Commission %
            var ownPct = Math.round((companyPct - agentPct) * 100) / 100;
            if (isNaN(ownPct)) ownPct = 0;
            $('#own_commission_percentage').val(ownPct >= 0 ? ownPct : 0);

            // Calculate amounts
            var companyAmt = Math.round(((premium * companyPct) / 100) * 100) / 100;
            var agentAmt = Math.round(((premium * agentPct) / 100) * 100) / 100;
            var ownAmt = Math.round(((premium * Math.max(0, ownPct)) / 100) * 100) / 100;

            $('#company_commission_amount').val(companyAmt.toFixed(2));
            $('#agent_commission_amount').val(agentAmt.toFixed(2));
            $('#agent_commission').val(agentAmt.toFixed(2));
            $('#own_commission_amount').val(ownAmt.toFixed(2));

            $('#company_commission_amt_text').text(companyAmt.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
            $('#agent_commission_amt_text').text(agentAmt.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
            $('#own_commission_amt_text').text(ownAmt.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));

            $('[data-commission-role]').each(function () {
                const gross = Number($('#' + this.dataset.commissionRole + '_commission_amount').val());
                const grossPaise = Math.round(gross * 100);
                const netPaise = Math.round(grossPaise * (100 - Number(this.dataset.tds)) / 100);
                this.value = '\u20B9' + (netPaise / 100).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            });
        }

        $(document).on('input change keyup', '#premium, #premium_own_damage, #premium_liability, #commissionable_on, #company_commission_percentage, #agent_commission_percentage', function() {
            calculateCommissionDistribution();
        });

        // Run once on load to initialize values if present
        if ($('#company_id').val()) {
            $('#company_id').trigger('change');
        } else {
            calculateCommissionDistribution();
        }

        // Track to prevent duplicate AJAX calls for family group
        var currentFamilyGroupId = null;
        var isLoadingHolders = false;
        var holdersLoadedForGroup = null;

        $('#family_group_id').on('change', function() {
            var familyGroupId = $(this).val(); // get selected family group
            var baseUrl = $('#base_url').val();
            var $holderSelect = $('#user_id'); // target dropdown

            // Prevent duplicate calls for the same family group ID
            if (familyGroupId === holdersLoadedForGroup && $holderSelect.find('option').length > 1) {
                // console.log('⏭️ Holders already loaded for family group:', familyGroupId);
                return;
            }

            // Prevent multiple simultaneous AJAX calls
            if (isLoadingHolders && familyGroupId === currentFamilyGroupId) {
                // console.log('⏳ Already loading holders for family group:', familyGroupId);
                return;
            }

            // Update tracking variables
            currentFamilyGroupId = familyGroupId;
            isLoadingHolders = true;

            // Show loading message
            $holderSelect.html('<option value="">Loading...</option>');

            if (familyGroupId) {
                $.ajax({
                    url: baseUrl + 'family-groups/get-family-holder/' + familyGroupId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        isLoadingHolders = false;
                        holdersLoadedForGroup = familyGroupId;

                        if (data.length > 0) {
                            $holderSelect.html('<option value="">-- Select Holder --</option>');
                            $.each(data, function(index, holder) {
                                $holderSelect.append(
                                    '<option value="' + holder.id + '">' +
                                    holder.name +
                                    (holder.email ? ' (' + holder.email + ')' : '') +
                                    '</option>'
                                );
                            });
                        } else {
                            $holderSelect.html('<option value="">No holders available</option>');
                        }
                        // Trigger change event
                        $holderSelect.trigger('change');
                    },
                    error: function() {
                        isLoadingHolders = false;
                        $holderSelect.html('<option value="">-- Select Holder --</option>');
                        $holderSelect.trigger('change.select2');
                        window.crmAlert('Could not fetch holders');
                    }
                });
            } else {
                isLoadingHolders = false;
                holdersLoadedForGroup = null;
                $holderSelect.html('<option value="">Loading...</option>');
                $holderSelect.trigger('change.select2');

                var customersUrl = baseUrl.replace(/\/+$/, '') + '/get-policy-customers-json';
                $.ajax({
                    url: customersUrl,
                    type: 'GET',
                    dataType: 'json',
                    success: function(customers) {
                        $holderSelect.html('<option value="">-- Select Holder --</option>');
                        $.each(customers, function(i, c) {
                            $holderSelect.append('<option value="' + c.id + '">' + c.name + (c.email ? ' (' + c.email + ')' : '') + '</option>');
                        });
                        $holderSelect.trigger('change.select2');
                    },
                    error: function() {
                        $holderSelect.html('<option value="">-- Select Holder --</option>');
                        $holderSelect.trigger('change.select2');
                    }
                });
            }
        });


    });
</script>
<script>
    $(document).ready(function() {
        @include('crm.policy.form-steps')

        // Live error removal — regular fields
        $('#add_policy_form').on('change input', 'select, input, textarea', function() {
            var fieldId = $(this).attr('id');
            if ($(this).val()) {
                $(this).removeClass('is-invalid');
            }
            $('#' + fieldId + '_err').text('');
        });

        // Live error removal — Select2 fields (clear red border + message on selection)
        var select2Fields = ['user_id', 'policy_type_id', 'sub_type_id', 'segment_id', 'company_id', 'branch_id'];
        $.each(select2Fields, function(i, id) {
            $('#' + id).on('change', function() {
                if ($(this).val()) {
                    $(this).removeClass('is-invalid');
                    $(this).next('.select2-container').removeClass('select2-error');
                    $('#' + id + '_err').text('');
                }
            });
        });

        function validateField(fieldId, errorMsg) {
            var field = $('#' + fieldId);
            if (!field.val()) {
                field.addClass('is-invalid');
                $('#' + fieldId + '_err').text(errorMsg);
                return false;
            } else {
                field.removeClass('is-invalid');
                $('#' + fieldId + '_err').text('');
                return true;
            }
        }

        function validateStep(step) {
            var isValid = true;
            $('.text-danger:not(label .text-danger)').text('');

            // Helper: validate a Select2 or regular select field
            function validateSelect(id, errId, msg) {
                var $sel = $('#' + id);
                if (!$sel.length) return true;
                var $container = $sel.next('.select2-container');
                if (!$sel.val()) {
                    $sel.addClass('is-invalid');
                    $container.addClass('select2-error');
                    $('#' + errId).text(msg);
                    isValid = false;
                } else {
                    $sel.removeClass('is-invalid');
                    $container.removeClass('select2-error');
                    $('#' + errId).text('');
                }
            }

            if (step === 0) {
                // Family Group is optional now
                // validateSelect('family_group_id', 'family_group_id_err', 'Please select a family group.');
                // Policy Holder Name
                validateSelect('user_id', 'user_id_err', 'Please select a policy holder.');
                // Policy Number
                if (!$('#policy_number').val()) {
                    $('#policy_number').addClass('is-invalid');
                    $('#policy_number_err').text('Please enter a policy number.');
                    isValid = false;
                } else {
                    $('#policy_number').removeClass('is-invalid');
                    $('#policy_number_err').text('');
                }
                // Policy Type
                validateSelect('policy_type_id', 'policy_type_err', 'Please select a policy type.');
                // Policy Sub Type
                // validateSelect('sub_type_id', 'sub_type_err', 'Please select a sub type.');
                // Segment
                // Company
                // validateSelect('company_id', 'company_err', 'Please select a company.');
                // Branch is optional.
            }

            // On change, update hidden field
            $('#policy_type_id').on('change', function() {
                var selectedText = $('#policy_type_id option:selected').text();
                $('#policy_type_name').val(selectedText);
            });

            // Step 1 validation
            if (step === 1) {

                // Start Date, End Date, Nominee Name, and Nominee Contact No. are optional.

                // ✅ Vehicle fields validation only if vehicle_fields section is visible
                if (!$('#vehicle_fields').hasClass('d-none')) {
                    var vehicleFieldMap = {
                        'vehicle_reg_no'     : 'Please enter vehicle registration number.',
                        'vehicle_model'      : 'Please enter vehicle model.',
                        'engine_no'          : 'Please enter engine number.',
                        'chassis_no'         : 'Please enter chassis number.',
                        'fuel_type'          : 'Please select fuel type.'
                    };
                    $.each(vehicleFieldMap, function(field, msg) {
                        if ($('#' + field).length && !$('#' + field).val()) {
                            $('#' + field).addClass('is-invalid');
                            $('#' + field + '_err').text(msg);
                            isValid = false;
                        } else {
                            $('#' + field).removeClass('is-invalid');
                            $('#' + field + '_err').text('');
                        }
                    });
                }
            }



            if (step === 2) {
                $('#sum_assured').removeClass('is-invalid');
                $('#sum_assured_err').text('');

                // Vehicle IDV (only for vehicle insurance)
                if (!$('.vehicle-only-field').hasClass('d-none')) {
                    if ($('#vehicle_idv').length && !$('#vehicle_idv').val()) {
                        $('#vehicle_idv').addClass('is-invalid');
                        $('#vehicle_idv_err').text('Please enter vehicle IDV.');
                        isValid = false;
                    } else {
                        $('#vehicle_idv').removeClass('is-invalid');
                        $('#vehicle_idv_err').text('');
                    }
                }

                if ($('#premium').length && !$('#premium').val()) {
                    $('#premium').addClass('is-invalid');
                    $('#premium_err').text('Please enter premium amount.');
                    isValid = false;
                } else {
                    $('#premium').removeClass('is-invalid');
                    $('#premium_err').text('');
                }

                @if($isRequired('agent_commission', false))
                if (!$('#agent_commission_percentage').val() && !$('#agent_commission').val()) {
                    $('#agent_commission_percentage').addClass('is-invalid');
                    $('#agent_commission_err').text('{{ addslashes($validationMsg("agent_commission", "Please enter Agent Commission %.")) }}');
                    isValid = false;
                } else {
                    $('#agent_commission_percentage').removeClass('is-invalid');
                    $('#agent_commission_err').text('');
                }
                @endif

                // if ($('#tax_amount').val() === '') {
                //     $('#tax_amount').addClass('is-invalid');
                //     $('#tax_amount_err').text('Please enter tax amount.');
                //     isValid = false;
                // } else {
                //     $('#tax_amount').removeClass('is-invalid');
                //     $('#tax_amount_err').text('');
                // }

                // if (!$('#payment_date').val()) {
                //     $('#payment_date').addClass('is-invalid');
                //     $('#payment_date_err').text('Please select payment date.');
                //     isValid = false;
                // } else {
                //     $('#payment_date').removeClass('is-invalid');
                //     $('#payment_date_err').text('');
                // }

                // if (!$('#payment_mode').val()) {
                //     $('#payment_mode').addClass('is-invalid');
                //     $('#payment_mode_err').text('Please select payment mode.');
                //     isValid = false;
                // } else {
                //     $('#payment_mode').removeClass('is-invalid');
                //     $('#payment_mode_err').text('');
                // }

                // if (!$('#amount').val()) {
                //     $('#amount').addClass('is-invalid');
                //     $('#amount_err').text('Please enter payment amount.');
                //     isValid = false;
                // } else {
                //     $('#amount').removeClass('is-invalid');
                //     $('#amount_err').text('');
                // }
            }

            return isValid;
        }

        function submitForm() {
            var $form = $('#add_policy_form');
            var baseUrl = $('#base_url').val();

            // Use FormData so the optional PDF file is included
            var formData = new FormData($form[0]);

            if (!document.getElementById('policy_pdf')?.files.length) formData.delete('policy_pdf');

            $.ajax({
                url: '{{ route('policies.legacy.store') }}',
                type: 'POST',
                data: formData,
                dataType: 'json',
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $('#nextBtn').prop('disabled', true).text('Saving...');
                },
                success: function(response) {
                    if (response.status === true) {
                        Swal.fire({
                            title: 'Success!',
                            text: response.message,
                            icon: 'success',
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#0F172A'
                        }).then(() => {
                            window.location.href = '{{ route('policies.legacy.index') }}';
                        });
                    } else {
                        if (response.errors) {
                            $.each(response.errors, function(key, val) {
                                $('#' + key + '_err').text(val);
                            });
                        } else {
                            Swal.fire({
                                title: 'Error!',
                                text: response.message,
                                icon: 'error',
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#0F172A'
                            });
                        }
                    }
                    $('#nextBtn').prop('disabled', false).text('Submit');
                },
                error: function(xhr, status, error) {
                    console.error(error);
                    Swal.fire({
                        title: 'Error!',
                        text: 'Something went wrong! Please try again.',
                        icon: 'error',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#0F172A'
                    });
                    $('#nextBtn').prop('disabled', false).text('Submit');
                }
            });
        }
    });
</script>
<script>
    $(document).ready(function() {
        $('#policy_type_id').on('change', function() {
            var selectedText = $("#policy_type_id option:selected").text().toLowerCase();

            // Hide all insurance-specific fields first
            $('.insurance-fields').addClass('d-none');
            $('.vehicle-only-field').addClass('d-none');
            $('.non-vehicle-field').addClass('d-none');

            // Show vehicle fields if selected
            if (selectedText.includes('vehicle') || selectedText.includes('motor') || selectedText.includes('2w') || selectedText.includes('4w') || selectedText.includes('saod') || selectedText.includes('two wheeler') || selectedText.includes('four wheeler') || selectedText.includes('private car') || selectedText.includes('gcv') || selectedText.includes('pcv')) {
                $('#vehicle_fields').removeClass('d-none');
                $('.vehicle-only-field').removeClass('d-none');
            } else if (selectedText.includes('health') || selectedText.includes('life') || selectedText.includes('fire') || selectedText.includes('marine')) {
                $('.non-vehicle-field').removeClass('d-none');
            }
        });
    });
</script>
<script>
    document.getElementById('policy_type_id')?.addEventListener('change', function() {
        let selectedText = this.options[this.selectedIndex].text;
        document.getElementById('policy_type_name').value = selectedText !== "-- Select Policy Type --" ? selectedText : "";
    });
</script>

<script>
    // PDF Upload and Auto-fill Functionality
    async function extractPolicyTextInBrowser(file) {
        if (!window.pdfjsLib) {
            throw new Error('PDF.js could not be loaded. Please check the internet connection and try again.');
        }

        window.pdfjsLib.GlobalWorkerOptions.workerSrc =
            'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

        const bytes = new Uint8Array(await file.arrayBuffer());
        const pdf = await window.pdfjsLib.getDocument({ data: bytes }).promise;
        const pages = [];

        for (let pageNumber = 1; pageNumber <= pdf.numPages; pageNumber++) {
            const page = await pdf.getPage(pageNumber);
            const content = await page.getTextContent();
            pages.push(content.items.map(item => item.str || '').join(' '));
        }

        return pages.join('\n').replace(/[ \t]+/g, ' ').trim();
    }

    $(document).ready(function() {
        // console.log('🔵 PDF Upload handler initialized');
        console.log('🔵 Available dropdowns:', {
            policy_type: $('#policy_type_id').length,
            company: $('#company_id').length,
            branch: $('#branch_id').length,
            segment: $('#segment_id').length,
            sub_type: $('#sub_type_id').length,
            family_group: $('#family_group_id').length,
            user: $('#user_id').length
        });

        const mainPdf = document.getElementById('policy_pdf');
        let previewUrl;
        let processingToast;
        function refreshPdfActions() {
            if (processingToast) toastr.clear(processingToast);
            processingToast = null;
            $('#pdf_status').empty();
            if (previewUrl) URL.revokeObjectURL(previewUrl);
            const selected = mainPdf.files[0];
            previewUrl = selected ? URL.createObjectURL(selected.slice(0, selected.size, 'application/pdf')) : null;
            $('#previewPolicyPdf').attr('href', previewUrl);
            $('#policyPdfActions').toggleClass('d-none', !selected);
        }
        $(mainPdf).on('change', refreshPdfActions);
        $('#cancelPolicyPdf').on('click', function () {
            mainPdf.value = '';
            $('#pdf_upload').val('');
            refreshPdfActions();
            mainPdf.focus();
        });

        $('#pdf_upload').on('change', async function(e) {
            // console.log('📎 PDF file selected:', e.target.files[0]?.name);
            const file = e.target.files[0];
            if (!file) return;

            // Validate file type
            const allowedTypes = ['application/pdf', 'application/octet-stream'];
            const fileExtension = file.name.split('.').pop().toLowerCase();
            
            if (!allowedTypes.includes(file.type) && fileExtension !== 'pdf') {
                if (typeof toastr !== 'undefined') {
                    toastr.error('Please upload a valid PDF file.', 'Invalid File Type');
                    // Clear status div after showing toast
                    setTimeout(function() {
                        $('#pdf_status').html('');
                    }, 500);
                } else {
                    Swal.fire('Error', 'Please upload a valid PDF file.', 'error');
                    $('#pdf_status').html('<span class="text-danger">Invalid file type</span>');
                }
                $(this).val('');
                return;
            }

            // Validate file size (max 10MB)
            if (file.size > 10 * 1024 * 1024) {
                if (typeof toastr !== 'undefined') {
                    toastr.error('File size must be less than 10MB.', 'File Too Large');
                    // Clear status div after showing toast
                    setTimeout(function() {
                        $('#pdf_status').html('');
                    }, 500);
                } else {
                    Swal.fire('Error', 'File size must be less than 10MB.', 'error');
                    $('#pdf_status').html('<span class="text-danger">File too large</span>');
                }
                $(this).val('');
                return;
            }

            // Both pickers use the same attachment for preview and submission.
            mainPdf.files = this.files;
            this.value = '';
            refreshPdfActions();
            // Show loading toast only (no status div update)
            if (typeof toastr !== 'undefined') {
                processingToast = toastr.info('Processing PDF file...', 'Please wait', {
                    timeOut: 0,
                    extendedTimeOut: 0
                });
            } else {
                $('#pdf_status').html('<i class="fas fa-spinner fa-spin"></i> Processing PDF...');
            }

            // Create FormData
            const formData = new FormData();
            formData.append('pdf_file', file);
            const csrfToken = $('meta[name="csrf-token"]').attr('content') || $('input[name="_token"]').val() || '';
            if (csrfToken) {
                formData.append('_token', csrfToken);
            }

            try {
                const browserText = await extractPolicyTextInBrowser(file);
                if (browserText.length >= 50) {
                    formData.append('client_extracted_text', browserText);
                }
            } catch (browserError) {
                console.warn('Browser PDF extraction failed; using server fallback.', browserError);
            }

            // Upload and extract data
            if (mainPdf.files[0] !== file) return;
            $.ajax({
                url: '{{ route('policies.legacy.extract_pdf') }}',
                type: 'POST',
                headers: csrfToken ? {
                    'X-CSRF-TOKEN': csrfToken
                } : {},
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    if (mainPdf.files[0] !== file) return;
                    // console.log('📄 PDF Upload Response:', response);
                    // Clear loading toast
                    if (typeof toastr !== 'undefined') {
                        toastr.clear();
                    }

                    if (response.status === true) {
                        // Log debug info if available
                        if (response.debug) {
                            // console.log('🔧 Debug Info:', response.debug);
                        }

                        // Prepare data object - include raw_text for frontend extraction
                        const formData = response.data || {};
                        if (response.raw_text) {
                            formData.raw_text = response.raw_text;
                            // console.log('📄 Raw text available for extraction, length:', response.raw_text.length);
                        }

                        // Show extracted data count
                        const dataCount = Object.keys(formData).filter(k => formData[k] && k !== 'raw_text').length;
                        // console.log('📊 Extracted Data Fields:', dataCount, formData);
                        // Auto-fill form fields (will extract from raw_text if needed)
                        // console.log('🚀 Starting form fill from PDF data...');
                        fillFormFromPdfData(formData);

                        // Final refresh of all dropdowns after form filling completes
                        setTimeout(function() {
                            const dropdowns = [
                                '#policy_type_id',
                                '#company_id',
                                '#branch_id',
                                '#segment_id',
                                '#sub_type_id',
                                '#family_group_id',
                                '#user_id',
                                '#policy_mode',
                                '#payment_mode',
                                '#fuel_type'
                            ];

                            dropdowns.forEach(function(selector) {
                                const $select = $(selector);
                                const value = $select.val();
                                if (value) {
                                    absolutelyForceSelect(selector, value);
                                }
                            });
                        }, 6500); // Wait 6.5 seconds for all dependent dropdowns to load

                        // Show success toast and clear status div
                        if (typeof toastr !== 'undefined') {
                            const message = 'PDF processed successfully! Found ' + dataCount + ' data fields.' +
                                (response.raw_text ? ' Additional extraction from raw text will be attempted.' : '');
                            toastr.success(message, 'Success!', {
                                timeOut: 5000
                            });
                            // Clear status div after showing toast
                            setTimeout(function() {
                                $('#pdf_status').html('');
                            }, 500);
                        } else {
                            $('#pdf_status').html('<span class="text-success"><i class="fas fa-check"></i> PDF processed successfully!</span>');
                            Swal.fire({
                                title: 'Success!',
                                html: 'PDF processed successfully.<br><small>Found ' + dataCount + ' data fields. ' +
                                    (response.raw_text ? 'Additional extraction from raw text will be attempted.' : '') + '</small>',
                                icon: 'success',
                                timer: 3000,
                                showConfirmButton: false
                            });
                        }
                    } else {
                        // Show error toast and clear status div
                        if (typeof toastr !== 'undefined') {
                            toastr.error(response.message || 'Failed to extract data from PDF.', 'Error');
                            // Clear status div after showing toast
                            setTimeout(function() {
                                $('#pdf_status').html('');
                            }, 500);
                        } else {
                            $('#pdf_status').html('<span class="text-danger">Failed to extract data</span>');
                            Swal.fire('Error', response.message || 'Failed to extract data from PDF.', 'error');
                        }
                    }
                },
                error: function(xhr, status, error) {
                    if (mainPdf.files[0] !== file) return;
                    // Clear loading toast
                    if (typeof toastr !== 'undefined') {
                        toastr.clear();
                    }

                    // Log debug info if available
                    if (xhr.responseJSON && xhr.responseJSON.debug) {
                        console.error('🔧 Debug Info:', xhr.responseJSON.debug);
                    }

                    console.error('❌ PDF Upload Error:', {
                        status: status,
                        error: error,
                        response: xhr.responseText,
                        statusCode: xhr.status
                    });

                    // Show error toast and clear status div
                    let errorMessage = 'Failed to process PDF. Please try again.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    } else if (xhr.responseText) {
                        try {
                            const errorData = JSON.parse(xhr.responseText);
                            if (errorData.message) {
                                errorMessage = errorData.message;
                            }
                            if (errorData.debug) {
                                console.error('🔧 Server Debug:', errorData.debug);
                            }
                        } catch (e) {
                            // Keep default message
                        }
                    }

                    if (typeof toastr !== 'undefined') {
                        toastr.error(errorMessage, 'Upload Failed');
                        // Clear status div after showing toast
                        setTimeout(function() {
                            $('#pdf_status').html('');
                        }, 500);
                    } else {
                        $('#pdf_status').html('<span class="text-danger">Upload failed</span>');
                        Swal.fire('Error', errorMessage, 'error');
                    }
                }
            });
        });
    });

    // Helper function to force Select2 to update its display
    function updateSelect2Display($select, value, text) {
        if (!$select.data('select2')) return;

        // Set value and trigger Select2 update
        $select.val(value).trigger('change.select2');

        // Force update the display text
        setTimeout(function() {
            const $container = $select.next('.select2-container');
            if ($container.length) {
                const $rendered = $container.find('.select2-selection__rendered');
                if ($rendered.length) {
                    $rendered.text(text);
                    $rendered.html(text);
                    $rendered.attr('title', text);
                    $rendered.removeClass('select2-selection__placeholder');
                    $rendered.css('color', '#495057');
                }
            }
        }, 50);
    }

    // Helper function to force regular select to update its display
    function updateRegularSelectDisplay($select, value) {
        if ($select.data('select2')) return; // Skip if Select2

        const $option = $select.find('option[value="' + value + '"]');
        if ($option.length === 0) {
            // console.log('⚠️ Option not found for value:', value, 'in selector:', $select.attr('id'));
            return;
        }

        // Remove selected from all options
        $select.find('option').prop('selected', false).removeAttr('selected');
        // Set selected on the target option
        $option.prop('selected', true).attr('selected', 'selected');
        // Set value multiple ways to ensure it sticks
        $select.val(value);
        $select[0].value = value;
        $select[0].selectedIndex = $option.index();

        // Trigger change event to ensure any dependent logic runs
        $select.trigger('change');

        // Force browser refresh
        const selectElement = $select[0];
        selectElement.blur();
        setTimeout(function() {
            selectElement.focus();
            setTimeout(function() {
                selectElement.blur();
            }, 10);
        }, 10);

        // console.log('✅ Updated regular select display:', $select.attr('id'), 'Value:', value, 'Text:', $option.text());
    }

    // Function to absolutely force a dropdown to show selected value AND display text immediately
    function absolutelyForceSelect(selector, value) {
        // console.log('🔵 absolutelyForceSelect called:', selector, 'Value:', value);
        const $select = $(selector);
        if ($select.length === 0) {
            console.error('❌ Selector not found:', selector);
            return false;
        }
        if (!value) {
            console.warn('⚠️ No value provided for:', selector);
            return false;
        }

        // Wait for option to be available (for dynamically loaded dropdowns)
        const checkAndSet = function(attempts) {
            attempts = attempts || 0;
            if (attempts > 20) {
                console.error('❌ Option not found after 20 attempts:', selector, value);
                console.log('Available options:', $select.find('option').map(function() {
                    return {
                        value: $(this).val(),
                        text: $(this).text()
                    };
                }).get());
                return false;
            }

            if (attempts > 0) {
                // console.log('⏳ Waiting for options... Attempt:', attempts, selector);
            }

            const $option = $select.find('option[value="' + value + '"]');
            if ($option.length === 0) {
                setTimeout(function() {
                    checkAndSet(attempts + 1);
                }, 100);
                return false;
            }

            const optionText = $option.text().trim();
            const optionIndex = $option.index();

            // Check if value is already set to prevent unnecessary change events
            const currentValue = $select.val();
            const shouldTriggerChange = currentValue !== value;

            // Set the value first
            $select.val(value);

            // If Select2 is initialized, use its API
            if ($select.data('select2')) {
                // Only trigger change event if value actually changed
                if (shouldTriggerChange) {
                    $select.trigger('change.select2');
                }

                // Force update the display
                setTimeout(function() {
                    const $container = $select.next('.select2-container');
                    if ($container.length) {
                        const $rendered = $container.find('.select2-selection__rendered');
                        if ($rendered.length) {
                            $rendered.text(optionText);
                            $rendered.html(optionText);
                            $rendered.attr('title', optionText);
                            $rendered.removeClass('select2-selection__placeholder');
                            $rendered.css('color', '#495057');
                        }
                    }
                }, 50);
            } else {
                // Regular select - use helper function to ensure display updates
                updateRegularSelectDisplay($select, value);

                // Trigger change event if value changed
                if (shouldTriggerChange) {
                    $select.trigger('change');
                }

                // Double-check the value is set after a short delay
                setTimeout(function() {
                    if ($select.val() !== value) {
                        updateRegularSelectDisplay($select, value);
                    }
                }, 50);
            }

            // console.log('✅ ABSOLUTELY FORCED:', selector, 'Value:', value, 'Text:', optionText);
            return true;
        };

        return checkAndSet(0);
    }

    // Helper function to select dropdown option by ID or text and force display
    function selectDropdownOption(selector, searchValue, exactMatch = false, isId = false) {
        const $select = $(selector);
        if ($select.length === 0) {
            // console.log('❌ Selector not found:', selector);
            return false;
        }

        let found = false;
        let optionValue = null;
        let optionText = '';

        // Wait for options to be available (for dynamically loaded dropdowns)
        const findAndSelect = function(attempts) {
            attempts = attempts || 0;
            if (attempts > 20) {
                // console.log('❌ Options not loaded after 20 attempts:', selector);
                return false;
            }

            // If it's an ID, directly set the value
            if (isId && searchValue) {
                optionValue = String(searchValue);
                const $option = $select.find('option[value="' + optionValue + '"]');

                if ($option.length > 0) {
                    optionText = $option.text().trim();
                    found = true;
                } else {
                    setTimeout(function() {
                        findAndSelect(attempts + 1);
                    }, 100);
                    return false;
                }
            } else {
                // Try text matching
                const searchText = String(searchValue).toLowerCase().trim();

                $select.find('option').each(function() {
                    const $option = $(this);
                    const optText = $option.text().toLowerCase().trim();
                    const optValue = $option.val();

                    // Skip empty values
                    if (!optValue) return true;

                    let matches = false;
                    if (exactMatch) {
                        matches = optText === searchText;
                    } else {
                        matches = optText.includes(searchText) || searchText.includes(optText);
                    }

                    if (matches) {
                        optionValue = optValue;
                        optionText = $option.text().trim();
                        found = true;
                        return false; // Break loop
                    }
                });

                if (!found) {
                    setTimeout(function() {
                        findAndSelect(attempts + 1);
                    }, 100);
                    return false;
                }
            }

            if (!found || !optionValue) {
                return false;
            }

            // NOW FORCE THE SELECTION AND DISPLAY using absolutelyForceSelect
            absolutelyForceSelect(selector, optionValue);

            // console.log('✅ Selected:', selector, 'Value:', optionValue, 'Text:', optionText);
            return true;
        };

        return findAndSelect(0);
    }

    // Function to force dropdown to show selected value
    function forceDropdownDisplay(selector) {
        const $select = $(selector);
        if ($select.length === 0) return;

        const value = $select.val();
        if (!value) return;

        const $option = $select.find('option[value="' + value + '"]');
        if ($option.length === 0) return;

        const optionText = $option.text().trim();

        // For regular select - force DOM update
        $select[0].selectedIndex = $option.index();
        $select[0].value = value;

        // Force native events
        $select[0].dispatchEvent(new Event('input', {
            bubbles: true
        }));
        $select[0].dispatchEvent(new Event('change', {
            bubbles: true
        }));

        // For Select2 - update display directly
        if ($select.hasClass('select2-hidden-accessible') || $select.data('select2')) {
            updateSelect2Display($select, value, optionText);
            $select.trigger('change.select2');
        }

        // Trigger jQuery change
        $select.trigger('change');
    }

    // Helper function to extract field from raw_text if not in parsed data
    function extractFromRawText(rawText, fieldPatterns) {
        if (!rawText) return null;

        for (let i = 0; i < fieldPatterns.length; i++) {
            const pattern = new RegExp(fieldPatterns[i], 'i');
            const match = rawText.match(pattern);
            if (match && match[1]) {
                return match[1].trim().replace(/[:;]\s*$/, '').trim();
            }
        }
        return null;
    }

    // Helper function to fill vehicle fields
    function fillVehicleFields(data) {
        if (data.vehicle_reg_no) {
            // console.log('🚗 Setting Vehicle Registration Number:', data.vehicle_reg_no);
            $('#vehicle_reg_no').val(data.vehicle_reg_no).trigger('input');
        }
        if (data.vehicle_model) {
            // console.log('🚗 Setting Vehicle Model:', data.vehicle_model);
            $('#vehicle_model').val(data.vehicle_model).trigger('input');
        }
        if (data.engine_no) {
            // console.log('🚗 Setting Engine Number:', data.engine_no);
            $('#engine_no').val(data.engine_no).trigger('input');
        }
        if (data.chassis_no) {
            // console.log('🚗 Setting Chassis Number:', data.chassis_no);
            $('#chassis_no').val(data.chassis_no).trigger('input');
        }
        if (data.fuel_type) {
            // console.log('🚗 Setting Fuel Type:', data.fuel_type);
            $('#fuel_type').val(data.fuel_type).trigger('change');
        }
        if (data.registration_date) {
            // console.log('🚗 Setting Registration Date:', data.registration_date);
            $('#registration_date').val(data.registration_date);
        }
        if (data.cc) {
            // console.log('🚗 Setting Engine Capacity (CC):', data.cc);
            $('#cc').val(data.cc).trigger('input');
        }
        if (data.gvw) {
            // console.log('🚗 Setting Gross Vehicle Weight (GVW):', data.gvw);
            $('#gvw').val(data.gvw).trigger('input');
        }
        if (data.ncb) {
            // console.log('🚗 Setting No Claim Bonus (NCB):', data.ncb);
            $('#ncb').val(data.ncb).trigger('input');
        }
        if (data.year_of_manufacture) {
            // console.log('🚗 Setting Year of Manufacture:', data.year_of_manufacture);
            $('#year_of_manufacture').val(data.year_of_manufacture).trigger('input');
        }
        if (data.vehicle_idv) {
            // console.log('🚗 Setting Vehicle IDV:', data.vehicle_idv);
            $('#vehicle_idv').val(data.vehicle_idv).trigger('input');
        }
        if (data.cng_lpg_unit) {
            // console.log('🚗 Setting CNG/LPG Unit:', data.cng_lpg_unit);
            $('#cng_lpg_unit').val(data.cng_lpg_unit).trigger('input');
        }
    }

    function hasExplicitVehicleEvidence(data) {
        if (!data) {
            return false;
        }

        const text = String(data.raw_text || '').toLowerCase();
        const selectedType = String(data.policy_type || data.policy_type_name || $('#policy_type_name').val() || '').toLowerCase();

        if (selectedType.includes('vehicle') || selectedType.includes('motor') || selectedType.includes('car') || selectedType.includes('bike')) {
            return true;
        }

        if (/\b(vehicle|motor|private\s+car|two\s+wheeler|bike|chassis|engine\s+(?:no|number)|vehicle\s+idv)\b/i.test(text)) {
            return true;
        }

        const regNo = String(data.vehicle_reg_no || '').replace(/[\s-]+/g, '').toUpperCase();
        return /^(AN|AP|AR|AS|BR|CH|DD|DL|DN|GA|GJ|HP|HR|JH|JK|KA|KL|LD|MH|ML|MN|MP|MZ|NL|OD|OR|PB|PY|RJ|SK|TG|TN|TR|TS|UA|UP|UT|WB)\d{2}[A-Z]{1,3}\d{4}$/.test(regNo);
    }

    // Function to auto-fill form from extracted PDF data
    function fillFormFromPdfData(data) {
        // console.log('🚀 Filling form with PDF data:', data);
        // If raw_text is available, use it as fallback for missing fields
        if (data.raw_text) {
            // console.log('📄 Raw text available for fallback extraction');
            // Extract Policy Type from raw_text if not found or seems wrong
            if (!data.policy_type_id && (!data.policy_type || data.policy_type === 'Sub Type')) {
                const rawPolicyType = extractFromRawText(data.raw_text, [
                    'policy\\s*type[\\s:]*([^\\n\\r:]+?)(?:\\s*\\n|\\s*Sub\\s*Type|\\s*Segment|$)',
                    'policy\\s*type[\\s:]*([A-Za-z0-9\\s]{1,50})'
                ]);
                if (rawPolicyType && rawPolicyType.length > 0) {
                    data.policy_type = rawPolicyType;
                    // console.log('📄 Extracted Policy Type from raw_text:', rawPolicyType);
                }
            }

            // Extract Company from raw_text if not found
            if (!data.company_id && !data.company_name) {
                // Try Go Digit format: "Go Digit General Insurance Ltd"
                let rawCompany = null;
                if (data.raw_text.includes('Go Digit')) {
                    const goDigitMatch = data.raw_text.match(/go\s+digit\s+general\s+insurance\s+ltd\.?/i);
                    if (goDigitMatch) {
                        rawCompany = 'Go Digit General Insurance Ltd';
                    }
                }
                if (!rawCompany) {
                    rawCompany = extractFromRawText(data.raw_text, [
                        'company[\\s:]*([A-Za-z0-9\\s]+?)(?:\\s*Branch|$)',
                        'insurance\\s+company[\\s:]*([A-Za-z0-9\\s]+?)(?:\\s*Branch|$)',
                        'go\\s+digit[\\s\w]*ltd/i'
                    ]);
                }
                if (rawCompany) {
                    data.company_name = rawCompany.replace(/\s*Branch\s*$/i, '').trim();
                    // console.log('📄 Extracted Company from raw_text:', data.company_name);
                }
            }

            // Extract Branch from raw_text if not found
            if (!data.branch_id && !data.branch_name) {
                const rawBranch = extractFromRawText(data.raw_text, [
                    'branch[\\s:]*([A-Za-z0-9\\s]+?)(?:\\s*Policy|$)',
                    'branch[\\s:]*([A-Za-z0-9\\s]{2,50})'
                ]);
                if (rawBranch) {
                    data.branch_name = rawBranch;
                    // console.log('📄 Extracted Branch from raw_text:', rawBranch);
                }
            }

            // Extract Sub Type from raw_text if not found
            if (!data.sub_type_id && !data.sub_type_name) {
                const rawSubType = extractFromRawText(data.raw_text, [
                    'sub\\s*type[\\s:]*([A-Za-z0-9\\s]+?)(?:\\s*Segment|$)',
                    'sub\\s*type[\\s:]*([A-Za-z0-9\\s]{2,50})'
                ]);
                if (rawSubType) {
                    data.sub_type_name = rawSubType;
                    // console.log('📄 Extracted Sub Type from raw_text:', rawSubType);
                }
            }

            // Extract Segment from raw_text if not found
            if (!data.segment_id && !data.segment_name) {
                const rawSegment = extractFromRawText(data.raw_text, [
                    'segment[\\s:]*([A-Za-z0-9\\s]+?)(?:\\s*Company|$)',
                    'segment[\\s:]*([A-Za-z0-9\\s]{2,50})'
                ]);
                if (rawSegment) {
                    data.segment_name = rawSegment;
                    // console.log('📄 Extracted Segment from raw_text:', rawSegment);
                }
            }

            // Extract Policy Holder Name from raw_text if not found (Go Digit format: "Name: PRAVINKUMAR...")
            if ((!data.user_name && !data.holder_name) && data.raw_text) {
                const nameMatch = data.raw_text.match(/name[\s:]*([A-Z][A-Z\s]{5,50}?)(?:\s*Address|\s*Mobile|\s*Email|$)/i);
                if (nameMatch && nameMatch[1]) {
                    const extractedName = nameMatch[1].trim();
                    // Check if it looks like a name (contains uppercase letters and spaces)
                    if (extractedName.match(/^[A-Z][A-Z\s]{4,}$/)) {
                        data.user_name = extractedName;
                        data.holder_name = extractedName;
                        // console.log('📄 Extracted Policy Holder Name from raw_text:', extractedName);
                    }
                }
            }
        }

        // Extract Policy Number from raw_text if not found
        if ((!data.policy_number || String(data.policy_number).trim() === '') && data.raw_text) {
            // console.log('📄 Extracting Policy Number from raw_text...');
            // Try Go Digit format: "Policy No.: D238619471/25112025"
            let policyMatch = data.raw_text.match(/policy\s*no\.?[\s:]*([A-Z0-9\-\/\s]+?)(?:\s*Policy\s*Issue|\s*Period|\s*From|$)/i);
            if (!policyMatch) {
                // Try standard format
                policyMatch = data.raw_text.match(/policy\s*(?:number|no)[\s:]*([A-Z0-9\-\/\s]+?)(?:\s*Policy\s*Issue|\s*Period|\s*From|$)/i);
            }
            if (!policyMatch) {
                // Try to find policy number pattern in text (e.g., "D238619471" or "D238619471/25112025")
                policyMatch = data.raw_text.match(/([A-Z]\d{8,}(?:\/\d+)?)/);
            }
            if (policyMatch && policyMatch[1]) {
                data.policy_number = policyMatch[1].trim().replace(/\s+/g, '');
                // console.log('📄 Extracted Policy Number from raw_text:', data.policy_number);
            }
        }

        // Policy Number - Set default "Policy No." if empty or not exist
        if (data.policy_number && String(data.policy_number).trim() !== '') {
            $('#policy_number').val(data.policy_number).trigger('input');
            // console.log('📝 Policy Number set:', data.policy_number);
        } else {
            // Set default value "Policy No." if empty or not exist
            const currentValue = $('#policy_number').val();
            if (!currentValue || currentValue.trim() === '') {
                $('#policy_number').val('Policy No.').trigger('input');
                // console.log('📝 Policy Number not found, set default: Policy No.');
            }
        }

        // Policy Type - SET IMMEDIATELY AT UPLOAD TIME - try to match by ID first, then by text
        if (data.policy_type_id) {
            // console.log('Setting Policy Type by ID:', data.policy_type_id);
            absolutelyForceSelect('#policy_type_id', data.policy_type_id);

            // Get and set the name after a short delay
            setTimeout(function() {
                const $policyTypeSelect = $('#policy_type_id');
                const $policyTypeOption = $policyTypeSelect.find('option[value="' + data.policy_type_id + '"]');
                if ($policyTypeOption.length > 0) {
                    const selectedText = $policyTypeOption.text().trim();
                    $('#policy_type_name').val(selectedText);
                    // console.log('✅ Policy Type set:', selectedText);
                    // Show/hide vehicle fields based on policy type
                    if (selectedText.toLowerCase().includes('vehicle')) {
                        $('#vehicle_fields').removeClass('d-none');
                    }
                }
            }, 200);
        } else if (data.policy_type) {
            const policyTypeText = String(data.policy_type).trim();
            // console.log('🔍 Trying to match Policy Type by text:', policyTypeText);
            // Try exact match first
            let found = selectDropdownOption('#policy_type_id', policyTypeText, true);

            // If exact match fails, try partial match
            if (!found) {
                // console.log('⚠️ Exact match failed, trying partial match...');
                found = selectDropdownOption('#policy_type_id', policyTypeText, false);
            }

            // If still not found and raw_text is available, try extracting from raw_text
            if (!found && data.raw_text) {
                // console.log('📄 Trying to extract Policy Type from raw_text...');
                const rawTextMatch = data.raw_text.match(/policy\s*type[\s:]*([^\n\r:]+?)(?:\s*\n|\s*Sub\s*Type|\s*Segment|$)/i);
                if (rawTextMatch && rawTextMatch[1]) {
                    const extractedType = rawTextMatch[1].trim().replace(/[:;]\s*$/, '').trim();
                    if (extractedType && extractedType !== policyTypeText) {
                        // console.log('📄 Extracted from raw_text:', extractedType);
                        found = selectDropdownOption('#policy_type_id', extractedType, true);
                        if (!found) {
                            found = selectDropdownOption('#policy_type_id', extractedType, false);
                        }
                    }
                }
            }

            if (found) {
                setTimeout(function() {
                    const selectedText = $('#policy_type_id option:selected').text();
                    $('#policy_type_name').val(selectedText);
                    // console.log('✅ Policy Type matched:', selectedText);
                    // Show/hide vehicle fields based on policy type
                    if (selectedText.toLowerCase().includes('vehicle')) {
                        $('#vehicle_fields').removeClass('d-none');
                    }
                }, 200);
            } else {
                // console.log('❌ Policy Type not found for:', policyTypeText);
                console.log('Available options:', $('#policy_type_id').find('option').map(function() {
                    return {
                        value: $(this).val(),
                        text: $(this).text()
                    };
                }).get());
            }
        }

        // Company - SET IMMEDIATELY AT UPLOAD TIME - try to match by ID first, then by text
        if (data.company_id) {
            // console.log('Setting Company by ID:', data.company_id);
            absolutelyForceSelect('#company_id', data.company_id);
        } else if (data.company_name) {
            let companyName = String(data.company_name).replace(/\n/g, ' ').replace(/\s+/g, ' ').trim();
            companyName = companyName.replace(/\s*Branch\s*$/i, '').trim();

            // console.log('Trying to match Company by text:', companyName);
            selectDropdownOption('#company_id', companyName);
        }

        // Sub Type - Wait for policy_type to load options first
        if (data.sub_type_id || data.sub_type_name) {
            // Wait for policy type change to complete and populate sub_type options
            setTimeout(function() {
                if (data.sub_type_id) {
                    // console.log('Setting Sub Type by ID:', data.sub_type_id);
                    absolutelyForceSelect('#sub_type_id', data.sub_type_id);
                } else if (data.sub_type_name) {
                    const subTypeName = String(data.sub_type_name).trim();
                    // console.log('Trying to match Sub Type by text:', subTypeName);
                    selectDropdownOption('#sub_type_id', subTypeName);
                }
            }, 1000); // Wait 1 second for policy type to load sub types
        }

        // Segment - Wait for policy_type to load options first
        if (data.segment_id || data.segment_name) {
            // Wait for policy type change to complete and populate segment options
            setTimeout(function() {
                if (data.segment_id) {
                    // console.log('Setting Segment by ID:', data.segment_id);
                    absolutelyForceSelect('#segment_id', data.segment_id);
                } else if (data.segment_name) {
                    const segmentName = String(data.segment_name).trim();
                    // console.log('Trying to match Segment by text:', segmentName);
                    selectDropdownOption('#segment_id', segmentName);
                }
            }, 1000); // Wait 1 second for policy type to load segments
        }

        // Branch - Wait for company to load branches first
        if (data.branch_id || data.branch_name) {
            // Wait for company change to complete and populate branch options
            setTimeout(function() {
                if (data.branch_id) {
                    // console.log('Setting Branch by ID:', data.branch_id);
                    absolutelyForceSelect('#branch_id', data.branch_id);
                } else if (data.branch_name) {
                    const branchName = String(data.branch_name).trim();
                    // console.log('Trying to match Branch by text:', branchName);
                    selectDropdownOption('#branch_id', branchName);
                }
            }, 1000); // Wait 1 second for company to load branches
        }

        // Family Group - SET IMMEDIATELY AT UPLOAD TIME - by ID first, then by name
        if (data.family_group_id) {
            // If option doesn't exist, append it dynamically since it may have been created on the backend
            if ($('#family_group_id').find('option[value="' + data.family_group_id + '"]').length === 0) {
                const familyName = data.family_group_name || ('Family ' + data.family_group_id);
                $('#family_group_id').append('<option value="' + data.family_group_id + '">' + familyName + '</option>');
                if ($('#family_group_id').data('select2')) {
                    $('#family_group_id').trigger('change.select2');
                }
            }

            // console.log('🔵 Setting Family Group by ID:', data.family_group_id);
            absolutelyForceSelect('#family_group_id', data.family_group_id);

            // Trigger change event to ensure AJAX loads holders
            $('#family_group_id').trigger('change');

            // After Family Group is set, wait for holders to load, then set Policy Holder
            if (data.user_id || data.holder_id || data.user_name || data.holder_name) {
                // Try multiple times with increasing delays
                setTimeout(function() {
                    setPolicyHolder(data);
                }, 1000); // First attempt after 1 second

                setTimeout(function() {
                    setPolicyHolder(data);
                }, 2000); // Second attempt after 2 seconds

                setTimeout(function() {
                    setPolicyHolder(data);
                }, 3000); // Third attempt after 3 seconds
            }
        } else if (data.family_group_name) {
            const familyGroupName = String(data.family_group_name).trim();
            // console.log('🔵 Trying to match Family Group by text:', familyGroupName);
            const found = selectDropdownOption('#family_group_id', familyGroupName);

            if (found) {
                // Trigger change event to ensure AJAX loads holders
                $('#family_group_id').trigger('change');

                if (data.user_id || data.holder_id || data.user_name || data.holder_name) {
                    // Wait for family group to load holders
                    setTimeout(function() {
                        setPolicyHolder(data);
                    }, 1500);

                    setTimeout(function() {
                        setPolicyHolder(data);
                    }, 2500);
                }
            }
        } else {
            // No family group, but still try to set policy holder if we have the data
            if (data.user_id || data.holder_id || data.user_name || data.holder_name) {
                setTimeout(function() {
                    setPolicyHolder(data);
                }, 100);
            }
        }

        // Helper function to set Policy Holder
        function setPolicyHolder(data) {
            const $userSelect = $('#user_id');

            // ── If the dropdown is empty (no family group selected), load all customers first ──
            function ensureHoldersLoaded(callback) {
                if ($userSelect.find('option').length > 1) {
                    callback();
                    return;
                }
                // Load all customers directly
                $.getJSON('<?= base_url('get-policy-customers-json') ?>', function(customers) {
                    $userSelect.html('<option value="">-- Select Holder --</option>');
                    $.each(customers, function(i, c) {
                        $userSelect.append('<option value="' + c.id + '">' + c.name + (c.email ? ' (' + c.email + ')' : '') + '</option>');
                    });
                    if ($userSelect.data('select2')) $userSelect.trigger('change.select2');
                    callback();
                }).fail(function() {
                    callback(); // proceed anyway
                });
            }

            if (data.user_id || data.holder_id) {
                const userId = String(data.user_id || data.holder_id);
                const userName = String(data.user_name || data.holder_name || ('User ' + userId)).trim();
                
                ensureHoldersLoaded(function() {
                    // Check if option exists, if not, append it dynamically
                    if ($userSelect.find('option[value="' + userId + '"]').length === 0) {
                        $userSelect.append('<option value="' + userId + '">' + userName + '</option>');
                        if ($userSelect.data('select2')) {
                            $userSelect.trigger('change.select2');
                        }
                    }
                    
                    absolutelyForceSelect('#user_id', userId);
                    setTimeout(function() {
                        if ($userSelect.val() !== userId) {
                            absolutelyForceSelect('#user_id', userId);
                        }
                    }, 300);
                });
            } else if (data.user_name || data.holder_name) {
                const name = String(data.user_name || data.holder_name).trim();
                ensureHoldersLoaded(function() {
                    selectDropdownOption('#user_id', name);
                    setTimeout(function() {
                        const currentValue = $userSelect.val();
                        if (currentValue) {
                            updateRegularSelectDisplay($userSelect, currentValue);
                        }
                    }, 300);
                });
            }
        }

        // Extract dates from raw_text if missing
        if (data.raw_text) {
            // Extract Start Date from raw_text if missing
            if (!data.start_date) {
                // Try Go Digit format: "From: 26-Nov-2025" or "Period of Policy... From: 26-Nov-2025"
                let dateMatch = data.raw_text.match(/period\s*of\s*policy.*?from[:\s]+(\d{1,2}[\/\-][A-Za-z]{3,}[\/\-]\d{4})/i);
                if (!dateMatch) {
                    dateMatch = data.raw_text.match(/from[:\s]+(\d{1,2}[\/\-][A-Za-z]{3,}[\/\-]\d{4})/i);
                }
                if (!dateMatch) {
                    dateMatch = data.raw_text.match(/from[:\s]+(\d{4}-\d{2}-\d{2})/i);
                }
                if (dateMatch && dateMatch[1]) {
                    // Normalize the date format
                    const dateStr = dateMatch[1].trim();
                    // If it's in format like "26-Nov-2025", convert to YYYY-MM-DD
                    if (dateStr.match(/^\d{1,2}[\/\-][A-Za-z]{3,}[\/\-]\d{4}$/i)) {
                        const parts = dateStr.split(/[\/\-]/);
                        if (parts.length === 3) {
                            const monthNames = ['jan', 'feb', 'mar', 'apr', 'may', 'jun', 'jul', 'aug', 'sep', 'oct', 'nov', 'dec'];
                            const monthIndex = monthNames.findIndex(m => parts[1].toLowerCase().startsWith(m));
                            if (monthIndex !== -1) {
                                const month = String(monthIndex + 1).padStart(2, '0');
                                const day = parts[0].padStart(2, '0');
                                const year = parts[2];
                                data.start_date = year + '-' + month + '-' + day;
                                // console.log('📄 Extracted Start Date from raw_text:', data.start_date);
                            }
                        }
                    } else if (dateStr.match(/^\d{4}-\d{2}-\d{2}$/)) {
                        data.start_date = dateStr;
                        // console.log('📄 Extracted Start Date from raw_text:', data.start_date);
                    }
                }
            }

            // Extract End Date from raw_text if missing
            if (!data.end_date) {
                // Try Go Digit format: "To: 25-Nov-2026"
                let dateMatch = data.raw_text.match(/period\s*of\s*policy.*?to[:\s]+(\d{1,2}[\/\-][A-Za-z]{3,}[\/\-]\d{4})/i);
                if (!dateMatch) {
                    dateMatch = data.raw_text.match(/to[:\s]+(\d{1,2}[\/\-][A-Za-z]{3,}[\/\-]\d{4})/i);
                }
                if (!dateMatch) {
                    dateMatch = data.raw_text.match(/to[:\s]+(\d{4}-\d{2}-\d{2})/i);
                }
                if (dateMatch && dateMatch[1]) {
                    // Normalize the date format
                    const dateStr = dateMatch[1].trim();
                    // If it's in format like "25-Nov-2026", convert to YYYY-MM-DD
                    if (dateStr.match(/^\d{1,2}[\/\-][A-Za-z]{3,}[\/\-]\d{4}$/i)) {
                        const parts = dateStr.split(/[\/\-]/);
                        if (parts.length === 3) {
                            const monthNames = ['jan', 'feb', 'mar', 'apr', 'may', 'jun', 'jul', 'aug', 'sep', 'oct', 'nov', 'dec'];
                            const monthIndex = monthNames.findIndex(m => parts[1].toLowerCase().startsWith(m));
                            if (monthIndex !== -1) {
                                const month = String(monthIndex + 1).padStart(2, '0');
                                const day = parts[0].padStart(2, '0');
                                const year = parts[2];
                                data.end_date = year + '-' + month + '-' + day;
                                // console.log('📄 Extracted End Date from raw_text:', data.end_date);
                            }
                        }
                    } else if (dateStr.match(/^\d{4}-\d{2}-\d{2}$/)) {
                        data.end_date = dateStr;
                        // console.log('📄 Extracted End Date from raw_text:', data.end_date);
                    }
                }
            }
        }

        // Dates
        if (data.start_date) {
            $('#start_date').val(data.start_date);
        }
        if (data.end_date) {
            $('#end_date').val(data.end_date);
        }
        if (data.payment_date) {
            $('#payment_date').val(data.payment_date);
        }

        // Premium and Amounts
        if (data.premium) {
            $('#premium').val(data.premium);
        }
        if (data.sum_assured) {
            $('#sum_assured').val(data.sum_assured);
        }
        if (data.tax_amount) {
            $('#tax_amount').val(data.tax_amount);
        }
        if (data.amount) {
            $('#amount').val(data.amount);
        }

        // Payment Mode
        if (data.payment_mode) {
            $('#payment_mode').val(data.payment_mode).trigger('change');
        }
        if (data.policy_mode) {
            $('#policy_mode').val(data.policy_mode).trigger('change');
        }

        // Fuel Type
        if (data.fuel_type) {
            $('#fuel_type').val(data.fuel_type).trigger('change');
        }

        // Nominee — reject values that look like PDF table headers/labels
        var badNomineePatterns = /relationship|policyholder|share|nominee\s*name|contact|percentage|%/i;
        if (data.nominee_name && !badNomineePatterns.test(data.nominee_name)) {
            $('#nominee_name').val(data.nominee_name);
        }
        if (data.nominee_contact) {
            $('#nominee_contact').val(data.nominee_contact);
        }

        // Check if Vehicle Registration Number exists - if yes, ensure Policy Type is set to Vehicle
        if (hasExplicitVehicleEvidence(data) && data.vehicle_reg_no && data.vehicle_reg_no.trim() !== '') {
            // console.log('🚗 Vehicle Registration Number found:', data.vehicle_reg_no);
            // Check if policy type is already set to Vehicle
            const currentPolicyType = ($('#policy_type_name').val() || '').toLowerCase();
            if (!currentPolicyType || !currentPolicyType.includes('vehicle')) {
                // console.log('🚗 Setting Policy Type to Vehicle based on Vehicle Registration Number');
                // Try to set policy type to Vehicle
                const vehicleTypeFound = selectDropdownOption('#policy_type_id', 'Vehicle', false);
                if (vehicleTypeFound) {
                    setTimeout(function() {
                        const selectedText = $('#policy_type_id option:selected').text();
                        $('#policy_type_name').val(selectedText);
                        // console.log('✅ Policy Type set to Vehicle:', selectedText);
                        $('#policy_type_id').trigger('change');
                    }, 200);
                }
            }
        }

        // Extract missing vehicle fields from raw_text if available
        if (data.raw_text && (!data.vehicle_reg_no || !data.vehicle_model || !data.engine_no || !data.chassis_no || !data.gvw || !data.ncb || !data.vehicle_idv || !data.cng_lpg_unit)) {
            // console.log('📄 Extracting missing vehicle fields from raw_text...');
            // Vehicle Registration Number - try multiple patterns
            if (!data.vehicle_reg_no) {
                // Try Go Digit format: "Vehicle Registration No.: GJ05RZ1544"
                let regMatch = data.raw_text.match(/vehicle\s*registration\s*no\.?[\s:]*([A-Z0-9\s\-]+?)(?:\s*Partner|\s*Policy|\s*Name|$)/i);
                if (!regMatch && /\b(vehicle|motor|chassis|engine\s+(?:no|number)|vehicle\s+model)\b/i.test(data.raw_text)) {
                    // Only use generic registration labels when the PDF also has vehicle context.
                    regMatch = data.raw_text.match(/registration\s*number[\s:]*([^\n\r]+?)(?:\s*Vehicle\s*Model|\s*Engine|\s*Chassis|$)/i);
                }
                if (!regMatch) {
                    // Try generic format
                    regMatch = data.raw_text.match(/([A-Z]{2}\d{1,2}[A-Z]{1,2}\d{1,4})/i);
                }
                if (regMatch && regMatch[1]) {
                    data.vehicle_reg_no = regMatch[1].trim().replace(/\s+/g, '').toUpperCase();
                    // console.log('📄 Extracted Vehicle Registration Number from raw_text:', data.vehicle_reg_no);
                    // Set policy type to Vehicle if not already set
                    const currentPolicyType = ($('#policy_type_name').val() || '').toLowerCase();
                    if (hasExplicitVehicleEvidence(data) && (!currentPolicyType || !currentPolicyType.includes('vehicle'))) {
                        const vehicleTypeFound = selectDropdownOption('#policy_type_id', 'Vehicle', false);
                        if (vehicleTypeFound) {
                            setTimeout(function() {
                                const selectedText = $('#policy_type_id option:selected').text();
                                $('#policy_type_name').val(selectedText);
                                $('#policy_type_id').trigger('change');
                            }, 200);
                        }
                    }
                }
            }

            // Vehicle Model
            if (!data.vehicle_model) {
                const modelMatch = data.raw_text.match(/vehicle\s*model[\s:]*([^\n\r]+?)(?:\s*Fuel|\s*Engine|\s*Year|$)/i);
                if (modelMatch && modelMatch[1]) {
                    data.vehicle_model = modelMatch[1].trim();
                    // console.log('📄 Extracted Vehicle Model from raw_text:', data.vehicle_model);
                }
            }

            // Engine Number
            if (!data.engine_no || data.engine_no === 'NUMBER') {
                const engineMatch = data.raw_text.match(/engine\s*(?:no|number)[\s:]*([^\n\r]+?)(?:\s*Chassis|\s*Registration|\s*Fuel|$)/i);
                if (engineMatch && engineMatch[1]) {
                    data.engine_no = engineMatch[1].trim();
                    // console.log('📄 Extracted Engine Number from raw_text:', data.engine_no);
                }
            }

            // Chassis Number
            if (!data.chassis_no) {
                const chassisMatch = data.raw_text.match(/chassis\s*(?:no|number)[\s:]*([^\n\r]+?)(?:\s*Registration|\s*Fuel|\s*Year|$)/i);
                if (chassisMatch && chassisMatch[1]) {
                    data.chassis_no = chassisMatch[1].trim();
                    // console.log('📄 Extracted Chassis Number from raw_text:', data.chassis_no);
                }
            }

            // Gross Vehicle Weight (GVW)
            if (!data.gvw) {
                const gvwMatch = data.raw_text.match(/gross\s*vehicle\s*weight[\s\(]*gvw[\s\)]*[\s:]*(\d+(?:[.,]\d+)?)/i) ||
                    data.raw_text.match(/gvw[\s:]*(\d+(?:[.,]\d+)?)/i);
                if (gvwMatch && gvwMatch[1]) {
                    data.gvw = gvwMatch[1].trim();
                    // console.log('📄 Extracted GVW from raw_text:', data.gvw);
                }
            }

            // No Claim Bonus (NCB)
            if (!data.ncb) {
                const ncbMatch = data.raw_text.match(/no\s*claim\s*bonus[\s\(]*ncb[\s\)]*[\s:]*(\d+(?:[.,]\d+)?)/i) ||
                    data.raw_text.match(/ncb[\s:]*(\d+(?:[.,]\d+)?)/i);
                if (ncbMatch && ncbMatch[1]) {
                    data.ncb = ncbMatch[1].trim();
                    // console.log('📄 Extracted NCB from raw_text:', data.ncb);
                }
            }

            // Vehicle IDV
            if (!data.vehicle_idv) {
                const idvMatch = data.raw_text.match(/vehicle\s*idv[\s:]*[₹$]?\s*(\d+(?:[.,]\d+)?)/i) ||
                    data.raw_text.match(/idv[\s:]*[₹$]?\s*(\d+(?:[.,]\d+)?)/i);
                if (idvMatch && idvMatch[1]) {
                    data.vehicle_idv = idvMatch[1].trim().replace(/[,\s]/g, '');
                    // console.log('📄 Extracted Vehicle IDV from raw_text:', data.vehicle_idv);
                }
            }

            // CNG/LPG Unit
            if (!data.cng_lpg_unit) {
                const cngMatch = data.raw_text.match(/cng[_\s]lpg[\s:]*(\d+(?:[.,]\d+)?)/i) ||
                    data.raw_text.match(/cng[\s:]*(\d+(?:[.,]\d+)?)/i) ||
                    data.raw_text.match(/lpg[\s:]*(\d+(?:[.,]\d+)?)/i);
                if (cngMatch && cngMatch[1]) {
                    data.cng_lpg_unit = cngMatch[1].trim().replace(/[,\s]/g, '');
                    // console.log('📄 Extracted CNG/LPG Unit from raw_text:', data.cng_lpg_unit);
                }
            }
        }

        // Vehicle fields (if applicable) - Show vehicle fields section if vehicle data exists
        const hasVehicleData = data.vehicle_reg_no || data.vehicle_model || data.engine_no || data.chassis_no ||
            data.fuel_type || data.registration_date || data.cc || data.gvw || data.ncb || data.year_of_manufacture ||
            data.vehicle_idv || data.cng_lpg_unit;

        if (hasVehicleData && hasExplicitVehicleEvidence(data)) {
            // console.log('🚗 Vehicle data detected, showing vehicle fields section');
            // Make sure policy type is set to Vehicle if not already set
            const currentPolicyType = ($('#policy_type_name').val() || '').toLowerCase();
            if (!currentPolicyType || !currentPolicyType.includes('vehicle')) {
                // Try to set policy type to Vehicle
                const vehicleTypeFound = selectDropdownOption('#policy_type_id', 'Vehicle', false);
                if (vehicleTypeFound) {
                    setTimeout(function() {
                        const selectedText = $('#policy_type_id option:selected').text();
                        $('#policy_type_name').val(selectedText);
                        // console.log('✅ Policy Type set to Vehicle:', selectedText);
                        // Trigger change event to show vehicle fields
                        $('#policy_type_id').trigger('change');

                        // Show vehicle fields section
                        $('#vehicle_fields').removeClass('d-none');

                        // Fill vehicle fields after a short delay to ensure fields are visible
                        fillVehicleFields(data);
                    }, 300);
                } else {
                    // If vehicle type not found, just show the fields anyway
                    $('#vehicle_fields').removeClass('d-none');
                    setTimeout(function() {
                        fillVehicleFields(data);
                    }, 500);
                }
            } else {
                // Policy type already set to Vehicle, just show and fill fields
                $('#vehicle_fields').removeClass('d-none');
                setTimeout(function() {
                    fillVehicleFields(data);
                }, 500);
            }
        }

        // Remarks
        if (data.remarks) {
            $('#remarks').val(data.remarks);
        }

        // Final refresh of all regular selects after form filling completes
        setTimeout(function() {
            // Refresh Policy Type, Sub Type, Segment, and User displays
            const selectsToRefresh = ['#policy_type_id', '#sub_type_id', '#segment_id', '#user_id', '#company_id', '#branch_id'];
            selectsToRefresh.forEach(function(selector) {
                const $select = $(selector);
                if ($select.length && !$select.data('select2')) {
                    const currentValue = $select.val();
                    if (currentValue) {
                        updateRegularSelectDisplay($select, currentValue);
                        // console.log('🔄 Refreshed display for:', selector, 'Value:', currentValue);
                    }
                }
            });

            // Final check for Policy Holder - try one more time if still not set
            if (data.user_id || data.holder_id) {
                const userId = data.user_id || data.holder_id;
                const $userSelect = $('#user_id');
                const currentValue = $userSelect.val();

                if (currentValue !== userId) {
                    // console.log('🔄 Final attempt to set Policy Holder:', userId);
                    const $option = $userSelect.find('option[value="' + userId + '"]');
                    if ($option.length > 0) {
                        absolutelyForceSelect('#user_id', userId);
                        updateRegularSelectDisplay($userSelect, userId);
                    }
                }
            }
        }, 3000); // Wait 3 seconds for all AJAX calls to complete (increased from 2 seconds)
    }

    // Toastr Configuration
    if (typeof toastr !== 'undefined') {
        toastr.options = {
            "closeButton": true,
            "debug": false,
            "newestOnTop": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "preventDuplicates": false,
            "onclick": null,
            "showDuration": "300",
            "hideDuration": "1000",
            "timeOut": "5000",
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        };
    }
</script>
<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
@endpush

<!-- ===================== ADD MODALS ===================== -->

<!-- Modal: Add Family Group -->
<div class="modal fade" id="modalFamilyGroup" tabindex="-1" aria-labelledby="modalFamilyGroupLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background:#0a2540;">
                <h5 class="modal-title text-white fw-bold" id="modalFamilyGroupLabel">Add Family Group</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formFamilyGroup">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Family Group Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="fg_group_name" name="group_name" placeholder="Enter group name">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Policy Holder <span class="text-danger">*</span></label>
                            <select class="form-control" id="fg_holder_id" name="holder_id">
                                <option value="">Select Policy Holder</option>
                            </select>
                        </div>
                    </div>
                    <h6 class="fw-bold mt-2">Members</h6>
                    <div id="fg_members_container">
                        <div class="fg-member-row d-flex gap-2 mb-2 align-items-center">
                                <input type="text" class="form-control" name="member_name[]" placeholder="Member Name">
                                <input type="text" class="form-control" name="member_relation[]" placeholder="Relation">
                                <input type="text" class="form-control" name="member_contact[]" placeholder="Contact">
                                <input type="date" class="form-control" name="member_dob[]" placeholder="DOB" max="{{ \Carbon\Carbon::yesterday()->format('Y-m-d') }}">
                                <input type="date" class="form-control" name="member_anniversary[]" placeholder="Anniversary">
                            <button type="button" class="btn btn-link text-danger p-0 fg-remove-member"><i class="bi bi-trash text-danger"></i></button>
                        </div>
                    </div>
                    <button type="button" class="btn btn-secondary mt-1" id="fg_add_member">Add More Members</button>
                    <div class="mt-3">
                        <label class="form-label fw-bold">Remarks</label>
                        <textarea class="form-control" name="remarks" id="fg_remarks" rows="3" placeholder="Any remarks"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-dark-blue">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Add Policy Holder (Customer) -->
<div class="modal fade" id="modalPolicyHolder" tabindex="-1" aria-labelledby="modalPolicyHolderLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background:#0a2540;">
                <h5 class="modal-title text-white fw-bold" id="modalPolicyHolderLabel">Add Policy Holder</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formPolicyHolder">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" placeholder="Full name">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" class="form-control" name="email" placeholder="Email address">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Phone <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="text" class="form-control flex-grow-0" name="country_code" value="+91" list="policyHolderCountryCodes" maxlength="5" style="width:95px" aria-label="Country code">
                                <input type="tel" class="form-control" name="phone" placeholder="Phone number" maxlength="15" inputmode="numeric">
                            </div>
                            <datalist id="policyHolderCountryCodes"><option value="+91"><option value="+1"><option value="+44"><option value="+61"><option value="+971"><option value="+966"><option value="+65"><option value="+60"><option value="+974"></datalist>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">WhatsApp</label>
                            <div class="input-group">
                                <input type="text" class="form-control flex-grow-0" name="whatsapp_country_code" value="+91" list="policyHolderCountryCodes" maxlength="5" style="width:95px" aria-label="WhatsApp country code">
                                <input type="tel" class="form-control" name="whatsapp" placeholder="WhatsApp number" maxlength="15" inputmode="numeric">
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Company Name</label>
                            <input type="text" class="form-control" name="company_name" placeholder="Company name">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Address</label>
                            <input type="text" class="form-control" name="address" placeholder="Address">
                        </div>
                    </div>
                    @if($isVisible('kyc_details') && auth()->user()->hasMatrixPermission('edit_policies'))
                        @include('crm.policy.holder-kyc')
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-dark-blue">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Add Policy Type -->
<div class="modal fade" id="modalPolicyType" tabindex="-1" aria-labelledby="modalPolicyTypeLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background:#0a2540;">
                <h5 class="modal-title text-white fw-bold" id="modalPolicyTypeLabel">Add Policy Type</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formPolicyType">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Policy Type Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="policy_type_name" placeholder="Enter policy type name">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Description</label>
                        <textarea class="form-control" name="policy_description" rows="3" placeholder="Description (optional)"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-dark-blue">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Add Policy Sub Type -->
<div class="modal fade" id="modalPolicySubType" tabindex="-1" aria-labelledby="modalPolicySubTypeLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background:#0a2540;">
                <h5 class="modal-title text-white fw-bold" id="modalPolicySubTypeLabel">Add Policy Sub Type</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formPolicySubType">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Policy Type <span class="text-danger">*</span></label>
                        <select class="form-control" name="type_id" id="pst_type_id">
                            <option value="">-- Select Policy Type --</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Sub Type Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" placeholder="Enter sub type name">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Description</label>
                        <textarea class="form-control" name="description" rows="3" placeholder="Description (optional)"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Commission (%)</label>
                        <input type="number" step="0.01" min="0" max="100" class="form-control" name="commission" placeholder="Enter commission percentage">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-dark-blue">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Add Segment -->
<div class="modal fade" id="modalSegment" tabindex="-1" aria-labelledby="modalSegmentLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background:#0a2540;">
                <h5 class="modal-title text-white fw-bold" id="modalSegmentLabel">Add Segment</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formSegment">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Policy Type <span class="text-danger">*</span></label>
                        <select class="form-control" name="insurance_type_id" id="seg_type_id">
                            <option value="">-- Select Policy Type --</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Segment Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" placeholder="Enter segment name">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Description</label>
                        <textarea class="form-control" name="description" rows="3" placeholder="Description (optional)"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Commission (%)</label>
                        <input type="number" step="0.01" min="0" max="100" class="form-control" name="commission" placeholder="Enter commission percentage">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-dark-blue">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Add Insurance Company -->
<div class="modal fade" id="modalInsuranceCompany" tabindex="-1" aria-labelledby="modalInsuranceCompanyLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background:#0a2540;">
                <h5 class="modal-title text-white fw-bold" id="modalInsuranceCompanyLabel">Add Insurance Company</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formInsuranceCompany">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Company Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" placeholder="Enter company name">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Description</label>
                        <textarea class="form-control" name="description" rows="3" placeholder="Description (optional)"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Commission (%)</label>
                        <input type="number" step="0.01" min="0" max="100" class="form-control" name="commission" placeholder="Enter commission percentage">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-dark-blue">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Add Company (IMD) -->
<div class="modal fade" id="modalImdCompany" tabindex="-1" aria-labelledby="modalImdCompanyLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background:#0a2540;">
                <h5 class="modal-title text-white fw-bold" id="modalImdCompanyLabel">Add Company (IMD)</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formImdCompany">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">IMD <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="imd" placeholder="Enter IMD" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Description</label>
                        <textarea class="form-control" name="description" rows="3" placeholder="Description (optional)"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Commission (%)</label>
                        <input type="number" step="0.01" min="0" max="100" class="form-control" name="commission" placeholder="Enter commission percentage">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-dark-blue">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Add Branch -->
<div class="modal fade" id="modalBranch" tabindex="-1" aria-labelledby="modalBranchLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background:#0a2540;">
                <h5 class="modal-title text-white fw-bold" id="modalBranchLabel">Add Branch</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formBranch">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Insurance Company <span class="text-danger">*</span></label>
                        <select class="form-control" name="company_id" id="branch_company_id">
                            <option value="">-- Select Company --</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Branch Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="branch_name" placeholder="Enter branch name">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-dark-blue">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ===================== MODAL JS ===================== -->
@push('scripts')
<script>
$(document).ready(function () {
    var baseUrl = '<?= base_url() ?>';

    // ════════════════════════════════════════════════════════════════════════
    // HELPERS
    // ════════════════════════════════════════════════════════════════════════

    /** Append a new <option> to a select, select it, and trigger change */
    function appendAndSelect(selectId, id, label, extraAttrs) {
        var $sel = $(selectId);
        // Remove duplicate if already exists
        $sel.find('option[value="' + id + '"]').remove();
        var $opt = $('<option>', { value: id, text: label });
        if (extraAttrs) {
            $.each(extraAttrs, function (attr, val) {
                $opt.attr('data-' + attr, val);
            });
        }
        $sel.append($opt).val(id);
        // Trigger both change and Select2-specific change
        $sel.trigger('change');
        if ($sel.data('select2')) {
            $sel.trigger('change.select2');
        }
    }

    /** Populate a <select> from a JSON endpoint */
    function populateSelect(selectId, url, valueFn, labelFn, placeholder) {
        var $sel = $(selectId);
        $sel.html('<option value="">Loading...</option>');
        $.getJSON(url, function (data) {
            $sel.html('<option value="">' + (placeholder || '-- Select --') + '</option>');
            $.each(data, function (i, row) {
                $sel.append('<option value="' + valueFn(row) + '">' + labelFn(row) + '</option>');
            });
            if ($sel.data('select2')) { $sel.trigger('change.select2'); }
        }).fail(function () {
            $sel.html('<option value="">' + (placeholder || '-- Select --') + '</option>');
            if ($sel.data('select2')) { $sel.trigger('change.select2'); }
        });
    }

    /** Toastr or fallback alert */
    function notify(type, msg) {
        if (typeof toastr !== 'undefined') { toastr[type](msg); }
        else { window.crmAlert(msg); }
    }

    /** Generic AJAX form submit handler */
    function handleModalSubmit(formId, url, onSuccess) {
        $(formId).on('submit', function (e) {
            e.preventDefault();
            var $btn = $(formId + ' [type=submit]').prop('disabled', true).text('Saving...');
            $.ajax({
                url: baseUrl + url,
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function (res) {
                    $btn.prop('disabled', false).text('Submit');
                    var ok = res.status === 'success' || res.status === true || res.status === 'warning';
                    if (ok) {
                        notify('success', res.message || 'Saved successfully.');
                        onSuccess(res);
                    } else {
                        notify('error', res.message || 'Failed. Please try again.');
                    }
                },
                error: function (xhr) {
                    $btn.prop('disabled', false).text('Submit');
                    var msg = 'Server error.';
                    try { msg = JSON.parse(xhr.responseText).message || msg; } catch(e) {}
                    notify('error', msg);
                }
            });
        });
    }

    // ════════════════════════════════════════════════════════════════════════
    // 1. FAMILY GROUP
    // ════════════════════════════════════════════════════════════════════════
    $('#modalFamilyGroup').on('show.bs.modal', function () {
        populateSelect('#fg_holder_id', baseUrl + 'get-policy-customers-json',
            function (r) { return r.id; },
            function (r) { return r.name + (r.email ? ' (' + r.email + ')' : ''); },
            'Select Policy Holder'
        );
    });

    // Dynamic member rows
    $('#fg_add_member').on('click', function () {
        $('#fg_members_container').append(
            '<div class="fg-member-row d-flex gap-2 mb-2 align-items-center">' +
            '<input type="text" class="form-control" name="member_name[]" placeholder="Member Name">' +
            '<input type="text" class="form-control" name="member_relation[]" placeholder="Relation">' +
            '<input type="text" class="form-control" name="member_contact[]" placeholder="Contact">' +
            '<input type="date" class="form-control" name="member_dob[]" max="{{ \Carbon\Carbon::yesterday()->format('Y-m-d') }}">' +
            '<input type="date" class="form-control" name="member_anniversary[]">' +
            '<button type="button" class="btn btn-link text-danger p-0 fg-remove-member"><i class="bi bi-trash text-danger"></i></button>' +
            '</div>'
        );
    });
    $(document).on('click', '.fg-remove-member', function () {
        if ($('.fg-member-row').length > 1) $(this).closest('.fg-member-row').remove();
    });

    handleModalSubmit('#formFamilyGroup', 'family-groups/store', function (res) {
        appendAndSelect('#family_group_id', res.id, res.group_name, { 'holder-id': res.holder_id || '' });
        //$('#modalFamilyGroup').modal('hide');
        $('#formFamilyGroup')[0].reset();
        $('#fg_members_container').html(
            '<div class="fg-member-row d-flex gap-2 mb-2 align-items-center">' +
            '<input type="text" class="form-control" name="member_name[]" placeholder="Member Name">' +
            '<input type="text" class="form-control" name="member_relation[]" placeholder="Relation">' +
            '<input type="text" class="form-control" name="member_contact[]" placeholder="Contact">' +
            '<input type="date" class="form-control" name="member_dob[]" max="{{ \Carbon\Carbon::yesterday()->format('Y-m-d') }}">' +
            '<input type="date" class="form-control" name="member_anniversary[]">' +
            '<button type="button" class="btn btn-link text-danger p-0 fg-remove-member"><i class="bi bi-trash text-danger"></i></button>' +
            '</div>'
        );
    });

    // ════════════════════════════════════════════════════════════════════════
    // 2. POLICY HOLDER (Customer)
    // ════════════════════════════════════════════════════════════════════════
    handleModalSubmit('#formPolicyHolder', 'save-customer', function (res) {
        var label = res.name || $('[name="name"]', '#formPolicyHolder').val();
        document.getElementById('formPolicyHolder').dispatchEvent(new CustomEvent('holder-saved', { detail: res.id }));
        appendAndSelect('#user_id', res.id, label);
        var policyHolderModal = document.getElementById('modalPolicyHolder');
        bootstrap.Modal.getOrCreateInstance(policyHolderModal).hide();
        $('#formPolicyHolder')[0].reset();
    });

    // ════════════════════════════════════════════════════════════════════════
    // 3. POLICY TYPE
    // ════════════════════════════════════════════════════════════════════════
    handleModalSubmit('#formPolicyType', 'policy-type/store', function (res) {
        var label = res.name || $('[name="policy_type_name"]', '#formPolicyType').val();
        appendAndSelect('#policy_type_id', res.id, label);
        // Also refresh the policy type dropdowns inside sub-type & segment modals
        populateSelect('#pst_type_id', baseUrl + 'all-policy-type-json',
            function (r) { return r.id; }, function (r) { return r.name; }, '-- Select Policy Type --');
        populateSelect('#seg_type_id', baseUrl + 'all-policy-type-json',
            function (r) { return r.id; }, function (r) { return r.name; }, '-- Select Policy Type --');
        //$('#modalPolicyType').modal('hide');
        $('#modalPolicyType').modal('hide');
        $('#formPolicyType')[0].reset();
    });

    // ════════════════════════════════════════════════════════════════════════
    // 4. POLICY SUB TYPE
    // ════════════════════════════════════════════════════════════════════════
    $('#modalPolicySubType').on('show.bs.modal', function () {
        populateSelect('#pst_type_id', baseUrl + 'all-policy-type-json',
            function (r) { return r.id; }, function (r) { return r.name; }, '-- Select Policy Type --');
    });

    handleModalSubmit('#formPolicySubType', 'policy-sub-type/store', function (res) {
        var label = res.name || $('[name="name"]', '#formPolicySubType').val();
        // Only add to sub_type_id if the selected policy type matches
        var selectedType = $('#policy_type_id').val();
        if (!selectedType || selectedType == res.type_id) {
            appendAndSelect('#sub_type_id', res.id, label);
        } else {
            notify('info', 'Sub type saved. Select the matching policy type to see it in the list.');
        }
        //$('#modalPolicySubType').modal('hide');
        $('#formPolicySubType')[0].reset();
    });

    // ════════════════════════════════════════════════════════════════════════
    // 5. SEGMENT
    // ════════════════════════════════════════════════════════════════════════
    $('#modalSegment').on('show.bs.modal', function () {
        populateSelect('#seg_type_id', baseUrl + 'all-policy-type-json',
            function (r) { return r.id; }, function (r) { return r.name; }, '-- Select Policy Type --');
    });

    handleModalSubmit('#formSegment', 'store-segment', function (res) {
        var label = res.name || $('[name="name"]', '#formSegment').val();
        var selectedType = $('#policy_type_id').val();
        if (!selectedType || selectedType == res.insurance_type_id) {
            appendAndSelect('#segment_id', res.id, label);
        } else {
            notify('info', 'Segment saved. Select the matching policy type to see it in the list.');
        }
        //$('#modalSegment').modal('hide');
        $('#formSegment')[0].reset();
    });

    // ════════════════════════════════════════════════════════════════════════
    // 6. INSURANCE COMPANY
    // ════════════════════════════════════════════════════════════════════════
    handleModalSubmit('#formInsuranceCompany', 'store-company', function (res) {
        var label = res.name || $('[name="name"]', '#formInsuranceCompany').val();
        var comm = res.commission !== undefined ? res.commission : $('[name="commission"]', '#formInsuranceCompany').val();
        appendAndSelect('#company_id', res.id, label);
        if (comm !== undefined && comm !== '' && comm !== null) {
            $('#company_id option:selected').attr('data-commission', comm);
            $('#company_commission_percentage').val(comm);
            $('#company_comm_badge_val').text(comm + '%');
            $('#company_comm_badge_wrap').show();
            calculateCommissionDistribution();
        }
        // Refresh company list in Branch modal
        populateSelect('#branch_company_id', baseUrl + 'get-companies-json',
            function (r) { return r.id; }, function (r) { return r.name; }, '-- Select Company --');
        $('#modalInsuranceCompany').modal('hide');
        $('#formInsuranceCompany')[0].reset();
    });

    // 6b. COMPANY MASTER (IMD)
    $('#formImdCompany').on('submit', function (e) {
        e.preventDefault();
        var $form = $(this);
        var $btn = $form.find('button[type="submit"]');
        $btn.prop('disabled', true);
        $.ajax({
            url: '/api/masters/imd-companies',
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json'
            },
            data: $form.serialize() + '&status=1',
            success: function (res) {
                var item = res.data || res;
                if (item && item.id) {
                    var label = item.imd || $('[name="imd"]', $form).val();
                    appendAndSelect('#imd_company_id', item.id, label);
                }
                $('#modalImdCompany').modal('hide');
                $form[0].reset();
            },
            error: function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to save IMD';
                alert(msg);
            },
            complete: function () {
                $btn.prop('disabled', false);
            }
        });
    });

    // ════════════════════════════════════════════════════════════════════════
    // 7. BRANCH
    // ════════════════════════════════════════════════════════════════════════
    $('#modalBranch').on('show.bs.modal', function () {
        populateSelect('#branch_company_id', baseUrl + 'get-companies-json',
            function (r) { return r.id; }, function (r) { return r.name; }, '-- Select Company --');
    });

    handleModalSubmit('#formBranch', 'branch/store', function (res) {
        var label = res.name || $('[name="branch_name"]', '#formBranch').val();
        appendAndSelect('#branch_id', res.id, label);
        //$('#modalBranch').modal('hide');
        $('#formBranch')[0].reset();
    });

    // ════════════════════════════════════════════════════════════════════════
    // 8. AUTO-CALCULATE END DATE
    // ════════════════════════════════════════════════════════════════════════
    function calculateEndDate() {
        var startDateStr = $('#start_date').val();
        var mode = $('#policy_mode').val();
        
        if (!startDateStr) return;
        
        var startDate = new Date(startDateStr);
        if (isNaN(startDate.getTime())) return;
        
        var endDate = new Date(startDate);
        
        if (mode === 'Monthly') {
            endDate.setMonth(endDate.getMonth() + 1);
        } else if (mode === 'Quarterly') {
            endDate.setMonth(endDate.getMonth() + 3);
        } else if (mode === 'Half-Yearly') {
            endDate.setMonth(endDate.getMonth() + 6);
        } else if (mode === 'Yearly') {
            endDate.setFullYear(endDate.getFullYear() + 1);
        } else {
            // Default to 1 year
            endDate.setFullYear(endDate.getFullYear() + 1);
        }
        
        // Subtract 1 day for policy duration
        endDate.setDate(endDate.getDate() - 1);
        
        var yyyy = endDate.getFullYear();
        var mm = String(endDate.getMonth() + 1).padStart(2, '0');
        var dd = String(endDate.getDate()).padStart(2, '0');
        
        $('#end_date').val(yyyy + '-' + mm + '-' + dd);
    }

    $('#start_date, #policy_mode').on('change', function() {
        calculateEndDate();
    });

    // ════════════════════════════════════════════════════════════════════════
    // 9. MANAGE PROFILE AGENTS MODAL (DYNAMIC ROWS)
    // ════════════════════════════════════════════════════════════════════════
    function renderModalAgentRows(list) {
        var $container = $('#modalAgentRowsContainer');
        $container.empty();
        if (!list || list.length === 0) {
            list = [''];
        }
        $.each(list, function(idx, name) {
            var $row = $('<div class="input-group modal-agent-row mb-2"></div>');
            var $input = $('<input type="text" class="form-control modal-agent-input" placeholder="Enter Agent Name">').val(name);
            var $btnRemove = $('<button type="button" class="btn btn-outline-danger"><i class="fa-solid fa-trash"></i></button>');
            $btnRemove.on('click', function() {
                if ($('#modalAgentRowsContainer .modal-agent-row').length > 1) {
                    $row.remove();
                } else {
                    $input.val('');
                }
            });
            $row.append($input).append($btnRemove);
            $container.append($row);
        });
    }

    function addModalAgentRow(value) {
        var $container = $('#modalAgentRowsContainer');
        var $row = $('<div class="input-group modal-agent-row mb-2"></div>');
        var $input = $('<input type="text" class="form-control modal-agent-input" placeholder="Enter Agent Name">').val(value || '');
        var $btnRemove = $('<button type="button" class="btn btn-outline-danger"><i class="fa-solid fa-trash"></i></button>');
        $btnRemove.on('click', function() {
            if ($('#modalAgentRowsContainer .modal-agent-row').length > 1) {
                $row.remove();
            } else {
                $input.val('');
            }
        });
        $row.append($input).append($btnRemove);
        $container.append($row);
        $input.focus();
    }

    $('#btnAddModalAgentRow').on('click', function() {
        addModalAgentRow('');
    });

    $('#modalManageAgents').on('show.bs.modal', function() {
        var initialList = [];
        $('#agent_name option').each(function() {
            var v = $(this).val();
            if (v && v.trim()) {
                initialList.push(v.trim());
            }
        });
        initialList = Array.from(new Set(initialList));
        renderModalAgentRows(initialList);

        // Fetch latest saved agents from server
        $.ajax({
            url: baseUrl + 'get-profile-agents-json',
            type: 'GET',
            dataType: 'json',
            success: function(agents) {
                if (Array.isArray(agents) && agents.length > 0) {
                    agents.forEach(function(ag) {
                        if (ag && ag.trim()) {
                            var trimmed = ag.trim();
                            if (!initialList.some(function(x) { return x.toLowerCase() === trimmed.toLowerCase(); })) {
                                initialList.push(trimmed);
                            }
                        }
                    });
                    renderModalAgentRows(initialList);
                }
            }
        });
    });

    $('#btnSaveModalAgents').on('click', function() {
        var $btn = $(this);
        var $spinner = $('#saveModalAgentsSpinner');
        $btn.prop('disabled', true);
        $spinner.removeClass('d-none');

        var agentsList = [];
        $('#modalAgentRowsContainer .modal-agent-input').each(function() {
            var val = $(this).val();
            if (val && val.trim()) {
                agentsList.push(val.trim());
            }
        });
        agentsList = Array.from(new Set(agentsList));

        $.ajax({
            url: baseUrl + 'update-profile-agents',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                agents: agentsList
            },
            dataType: 'json',
            success: function(res) {
                if (res.status) {
                    var selectedVal = $('#agent_name').val();
                    var $sel = $('#agent_name');
                    $sel.empty().append('<option value="">-- Select Agent --</option>');
                    var listToRender = res.agents || agentsList;
                    $.each(listToRender, function(i, a) {
                        var isSel = (a === selectedVal) ? 'selected' : '';
                        $sel.append('<option value="' + a + '" ' + isSel + '>' + a + '</option>');
                    });
                    if ($sel.data('select2')) {
                        $sel.trigger('change.select2');
                    }
                    $('#modalManageAgents').modal('hide');
                    if (typeof toastr !== 'undefined') {
                        toastr.success(res.message || 'Agents updated successfully.');
                    }
                }
            },
            error: function() {
                alert('Failed to update agents.');
            },
            complete: function() {
                $btn.prop('disabled', false);
                $spinner.addClass('d-none');
            }
        });
    });

});
</script>
<!-- Modal: Manage Profile Agents -->
<div class="modal fade" id="modalManageAgents" tabindex="-1" aria-labelledby="modalManageAgentsLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background:#0a2540;">
                <h5 class="modal-title text-white fw-bold" id="modalManageAgentsLabel">Manage Agents</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small mb-3">Add or remove agent names. These will appear in the Agent dropdown.</p>
                <div class="mb-3">
                    <label class="form-label fw-bold">Agent Names</label>
                    <div id="modalAgentRowsContainer" class="d-flex flex-column gap-2 mb-2">
                        <div class="input-group modal-agent-row">
                            <input type="text" class="form-control modal-agent-input" placeholder="Enter Agent Name">
                            <button type="button" class="btn btn-outline-danger">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-dark-blue" id="btnAddModalAgentRow">
                        <i class="fa-solid fa-plus me-1"></i> Add More Agent
                    </button>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-dark-blue" id="btnSaveModalAgents">
                    <span class="spinner-border spinner-border-sm d-none me-1" id="saveModalAgentsSpinner"></span>
                    <span>Save Agents</span>
                </button>
            </div>
        </div>
    </div>
</div>

@include('crm.policy.select-dropdowns')
@endpush
@endsection
