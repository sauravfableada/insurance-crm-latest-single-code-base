@extends('layouts.masters')
@section('page_title', 'Edit Insurance Policy')
@section('masters_content')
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


<style>
    @media (max-width: 576px) {
        .card-header {
            height: auto;
            min-height: 60px;
        }
    }
</style>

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
    .d-flex.gap-2 > div[style*="flex"] { min-width: 0; }
    .d-flex.gap-2 .btn { align-self: flex-start; white-space: nowrap; height: 37px; }
    /* Select2 validation error state */
    .select2-error .select2-selection {
        border: 1px solid #dc3545 !important;
        border-radius: 7px !important;
    }
</style>

        <div class="card-header bg-white border-bottom py-3 px-3 px-md-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <h1 class="h4 mb-1 fw-semibold">Update Policy</h1>
                    <p class="text-muted small mb-0">Modify an existing insurance policy.</p>
                </div>
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <a href="<?= base_url('all-policies'); ?>" class="btn btn-dark-blue mb-0">
                        <i class="fa-solid fa-angle-left pe-1"></i>
                        <span>Back</span>
                    </a>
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
                    <form class="m-3" id="edit_policy_form">
                        <input type="hidden" name="base_url" id="base_url" value="<?= base_url(); ?>">
                        <input type="hidden" name="id" value="<?= $policy['id']; ?>">
                        <?php
                        // Determine if this is a vehicle policy on the server side
                        $isVehiclePolicy = false;
                        foreach ($policyTypes as $pt) {
                            if ($pt['id'] == $policy['policy_type_id'] && stripos($pt['name'], 'vehicle') !== false) {
                                $isVehiclePolicy = true;
                                break;
                            }
                        }
                        ?>

                        <div class="mb-4">
                            <div class="d-flex flex-wrap gap-2" id="policyFormSteps">
                                <button type="button" class="btn btn-outline-dark-blue active flex-grow-1 flex-md-grow-0" data-step="0">Policy Details</button>
                                <button type="button" class="btn btn-outline-dark-blue flex-grow-1 flex-md-grow-0" data-step="1">Vehicle/Nominee Details</button>
                                <button type="button" class="btn btn-outline-dark-blue flex-grow-1 flex-md-grow-0" data-step="2">Payment & Premium</button>
                            </div>
                        </div>                        <!-- Step 1: Policy Holder + Policy Details -->
                        <div class="step step-1">
                            <div class="row">
                                <!-- Policy Holder -->
                                @if($isVisible('policy_number', true))
                                <div class="mb-3 flex-grow-1 col-lg-4">
                                    <label for="policy_number" class="form-label">{{ $fieldLabel('policy_number', 'Policy Number') }} @if($isRequired('policy_number', true))<span class="text-danger">*</span>@endif</label>
                                    <input type="text" class="form-control" name="policy_number" id="policy_number" value="<?= $policy['policy_number_no'] ?? '' ?>" placeholder="{{ $fieldLabel('policy_number', 'Enter policy number') }}">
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
                                                    $rawAgentVal = old('agent_name', $policy['agent_name'] ?? '');
                                                    if (is_array($rawAgentVal)) {
                                                        $selectedAgentsList = array_values(array_filter(array_map('trim', $rawAgentVal)));
                                                    } elseif (!empty($rawAgentVal)) {
                                                        $selectedAgentsList = array_values(array_filter(array_map('trim', explode(',', (string)$rawAgentVal))));
                                                    } else {
                                                        $selectedAgentsList = $profileAgents ?? [];
                                                    }
                                                    $extraAgents = array_diff($selectedAgentsList, $profileAgents ?? []);
                                                @endphp
                                                @foreach(($profileAgents ?? []) as $ag)
                                                    <option value="{{ $ag }}" {{ in_array($ag, $selectedAgentsList, true) ? 'selected' : '' }}>{{ $ag }}</option>
                                                @endforeach
                                                @foreach($extraAgents as $ag)
                                                    <option value="{{ $ag }}" selected>{{ $ag }}</option>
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

                                if ($session->get("user_role") == 3) {  ?>
                                    @if($isVisible('staff_id'))
                                    <div class="mb-3 flex-grow-1 col-lg-4">
                                        <label class="form-label" for="staff_id">{{ $fieldLabel('staff_id', 'Staff / Sub-Agent Name') }} @if($isRequired('staff_id', false))<span class="text-danger">*</span>@endif</label>
                                        <select class="form-control" name="staff_id" id="staff_id">
                                            <!-- <option value="">-- Select Staff --</option> -->
                                            <?php foreach ($staffs as $staff): ?>
                                                <option
                                                    value="<?= $staff['id'] ?>"
                                                    <?= ($staff['id'] == ($policy['user_id'] ?? '')) ? 'selected' : '' ?>>
                                                    <?= $staff['name'] ?? 'Unknown' ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <div class="invalid-feedback" id="staff_id_err"></div>
                                    </div>
                                    @endif
                                <?php } ?>
                                <?php if ($session->get("user_role") == 1): ?>
                                    <?php $currentUserId = $session->get('id'); ?>
                                    @if($isVisible('staff_id'))
                                    <div class="mb-3 flex-grow-1 col-lg-4">
                                        <label class="form-label" for="staff_id">{{ $fieldLabel('staff_id', 'Staff / Sub-Agent Name') }} @if($isRequired('staff_id', false))<span class="text-danger">*</span>@endif</label>
                                        <select class="form-control" name="staff_id" id="staff_id">
                                            <?php foreach ($staffs as $staff): ?>
                                                <option
                                                    value="<?= $staff['id'] ?>"
                                                    <?= ($staff['id'] == ($policy['user_id'] ?? $currentUserId)) ? 'selected' : '' ?>>
                                                    <?= $staff['name'] ?? 'Unknown' ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <div class="invalid-feedback" id="staff_id_err"></div>
                                    </div>
                                    @endif
                                <?php endif; ?>

                                @if($isVisible('family_group_id', true))
                                <div class="mb-3 flex-grow-1 col-lg-6">
                                    <label class="form-label" for="family_group_id">{{ $fieldLabel('family_group_id', 'Family Group') }} @if($isRequired('family_group_id', false))<span class="text-danger">*</span>@else<span class="text-muted small">(Optional)</span>@endif</label>
                                    <div class="d-flex gap-2">
                                        <div style="flex:1;">
                                            <select class="form-control" name="family_group_id" id="family_group_id">
                                                <option value="">-- {{ $fieldLabel('family_group_id', 'Select Family Group') }} --</option>
                                                <?php foreach ($familyGroups as $group): ?>
                                                    <option value="<?= $group['id']; ?>"
                                                        data-holder-id="<?= $group['holder_id'] ?? '' ?>"
                                                        <?= ($policy['family_group_id'] == $group['id']) ? 'selected' : ''; ?>>
                                                        <?= htmlspecialchars($group['group_name']); ?>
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
                                        <div style="flex:1;">
                                            <select class="form-control" name="user_id" id="user_id">
                                                <option value="">-- {{ $fieldLabel('user_id', 'Select Holder') }} --</option>
                                                <?php foreach ($users as $u): ?>
                                                    <option value="<?= $u['id'] ?>" <?= ($policy['holder_id'] == $u['id']) ? 'selected' : '' ?>>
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
                                    <label class="form-label" for="policy_type_id">{{ $fieldLabel('policy_type_id', 'Policy Type') }} @if($isRequired('policy_type_id', true))<span class="text-danger">*</span>@endif</label>
                                    <div class="d-flex gap-2">
                                        <div style="flex:1;">
                                            <select class="form-control" name="policy_type_id" id="policy_type_id">
                                                <option value="">-- {{ $fieldLabel('policy_type_id', 'Select Policy Type') }} --</option>
                                                <?php foreach ($policyTypes as $pt): ?>
                                                    <option value="<?= $pt['id'] ?>" <?= ($policy['policy_type_id'] == $pt['id']) ? 'selected' : ''; ?>>
                                                        <?= $pt['name'] ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <button type="button" class="btn btn-dark-blue px-3" data-bs-toggle="modal" data-bs-target="#modalPolicyType"><i class="bi bi-plus-lg me-1"></i> Add</button>
                                    </div>
                                    <div class="invalid-feedback d-block text-danger small mt-1" id="policy_type_err"></div>
                                </div>
                                @endif

                                @if($isVisible('sub_type_id', true))
                                <div class="mb-3 flex-grow-1 col-lg-6">
                                    <label class="form-label" for="sub_type_id">{{ $fieldLabel('sub_type_id', 'Policy Sub Type') }} @if($isRequired('sub_type_id', false))<span class="text-danger">*</span>@else<span class="text-muted small">(Optional)</span>@endif</label>
                                    <div class="d-flex gap-2">
                                        <div style="flex:1;">
                                            <select class="form-control" name="sub_type_id" id="sub_type_id">
                                                <option value="">-- {{ $fieldLabel('sub_type_id', 'Select Sub Type') }} --</option>
                                                <?php foreach ($subTypes as $st): ?>
                                                    <option value="<?= $st['id'] ?>" <?= ($policy['policy_sub_type_id'] == $st['id']) ? 'selected' : ''; ?>>
                                                        <?= $st['name'] ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <button type="button" class="btn btn-dark-blue px-3" data-bs-toggle="modal" data-bs-target="#modalPolicySubType"><i class="bi bi-plus-lg me-1"></i> Add</button>
                                    </div>
                                    <div class="invalid-feedback d-block text-danger small mt-1" id="sub_type_err"></div>
                                </div>
                                @endif

                                <!-- Segment -->
                                @if($isVisible('segment_id', true))
                                <div class="mb-3 flex-grow-1 col-lg-6">
                                    <label class="form-label" for="segment_id">{{ $fieldLabel('segment_id', 'Segment') }} @if($isRequired('segment_id', false))<span class="text-danger">*</span>@else<span class="text-muted small">(Optional)</span>@endif</label>
                                    <div class="d-flex gap-2">
                                        <div style="flex:1;">
                                            <select class="form-control" name="segment_id" id="segment_id">
                                                <option value="">-- {{ $fieldLabel('segment_id', 'Select Segment') }} --</option>
                                                <?php foreach ($segments as $seg): ?>
                                                    <option value="<?= $seg['id'] ?>" <?= ($policy['segment_id'] == $seg['id']) ? 'selected' : ''; ?>>
                                                        <?= $seg['name'] ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <button type="button" class="btn btn-dark-blue px-3" data-bs-toggle="modal" data-bs-target="#modalSegment"><i class="bi bi-plus-lg me-1"></i> Add</button>
                                    </div>
                                    <div class="invalid-feedback d-block text-danger small mt-1" id="segment_err"></div>
                                </div>
                                @endif

                                <!-- Company -->
                                @if($isVisible('company_id', true))
                                <div class="mb-3 flex-grow-1 col-lg-6">
                                    <label class="form-label" for="company_id">{{ $fieldLabel('company_id', 'Insurance Company') }} @if($isRequired('company_id', false))<span class="text-danger">*</span>@else<span class="text-muted small">(Optional)</span>@endif</label>
                                    <div class="d-flex gap-2">
                                        <div style="flex:1;">
                                            <select class="form-control" name="company_id" id="company_id">
                                                <option value="">-- {{ $fieldLabel('company_id', 'Select Company') }} --</option>
                                                <?php foreach ($companies as $c): ?>
                                                    <option value="<?= $c['id'] ?>" data-commission="<?= esc($c['commission'] ?? ''); ?>" <?= ($policy['company_id'] == $c['id']) ? 'selected' : ''; ?>>
                                                        <?= $c['name'] ?><?= !empty($c['commission']) ? ' (' . $c['commission'] . '%)' : '' ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <button type="button" class="btn btn-dark-blue px-3" data-bs-toggle="modal" data-bs-target="#modalInsuranceCompany"><i class="bi bi-plus-lg me-1"></i> Add</button>
                                    </div>
                                    @php
                                        $selectedCompanyComm = '';
                                        foreach ($companies as $c) {
                                            if ($c['id'] == ($policy['company_id'] ?? null) && !empty($c['commission'])) {
                                                $selectedCompanyComm = $c['commission'];
                                                break;
                                            }
                                        }
                                    @endphp
                                    @if($isVisible('company_commission'))
                                    <div id="company_comm_badge_wrap" class="mt-1 small fw-semibold text-primary" style="{{ !empty($selectedCompanyComm) ? '' : 'display: none;' }}">
                                        <i class="fa-solid fa-percent me-1"></i>Company Commission: <span id="company_comm_badge_val" class="badge bg-primary text-white">{{ $selectedCompanyComm }}%</span>
                                    </div>
                                    @endif
                                    <div class="invalid-feedback d-block text-danger small mt-1" id="company_err"></div>
                                </div>
                                @endif

                                <!-- Login Date -->
                                @if($isVisible('login_date'))
                                <div class="mb-3 flex-grow-1 col-lg-6">
                                    <label class="form-label" for="login_date">Login Date <span class="text-muted small">(Optional)</span></label>
                                    <input type="date" class="form-control" name="login_date" id="login_date" value="{{ !empty($policy['created_at']) ? date('Y-m-d', strtotime($policy['created_at'])) : '' }}" data-allow-past-date="true">
                                </div>
                                @endif

                                <!-- Companies (IMD) -->
                                @php
                                    $imdCompanies = \App\Models\ImdCompany::where('status', 1)->orderBy('imd')->get();
                                    $selectedImdId = $policy['imd_company_id'] ?? old('imd_company_id');
                                @endphp
                                @if($isVisible('imd_company_id'))
                                <div class="mb-3 flex-grow-1 col-lg-6">
                                    <label class="form-label" for="imd_company_id">IMD <span class="text-muted small">(Optional)</span></label>
                                    <div class="d-flex gap-2">
                                        <div style="flex:1;">
                                            <select class="form-control" name="imd_company_id" id="imd_company_id">
                                                <option value="">-- Select IMD --</option>
                                                @foreach($imdCompanies as $imdComp)
                                                    <option value="{{ $imdComp->id }}" {{ (string)$selectedImdId === (string)$imdComp->id ? 'selected' : '' }}>{{ $imdComp->imd }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <button type="button" class="btn btn-dark-blue px-3" data-bs-toggle="modal" data-bs-target="#modalImdCompany"><i class="bi bi-plus-lg me-1"></i> Add</button>
                                    </div>
                                    <div class="invalid-feedback d-block text-danger small mt-1" id="imd_company_err"></div>
                                </div>
                                @endif

                                @if($isVisible('branch_id', true))
                                <div class="mb-3 flex-grow-1 col-lg-6">
                                    <label class="form-label" for="branch_id">{{ $fieldLabel('branch_id', 'Branch') }} @if($isRequired('branch_id', false))<span class="text-danger">*</span>@else<span class="text-muted small">(Optional)</span>@endif</label>
                                    <div class="d-flex gap-2">
                                        <div style="flex:1;">
                                            <select class="form-control" name="branch_id" id="branch_id">
                                                <option value="">-- {{ $fieldLabel('branch_id', 'Select Branch') }} --</option>
                                                <?php foreach ($branches as $branch): ?>
                                                    <option value="<?= $branch['id'] ?>" <?= ($policy['branch_id'] == $branch['id']) ? 'selected' : ''; ?>>
                                                        <?= $branch['name'] ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <button type="button" class="btn btn-dark-blue px-3" data-bs-toggle="modal" data-bs-target="#modalBranch"><i class="bi bi-plus-lg me-1"></i> Add</button>
                                    </div>
                                    <div class="invalid-feedback d-block text-danger small mt-1" id="branch_err"></div>
                                </div>
                                @endif

                            </div>
                            </div>

                            <div class="row">
                                <!-- Policy Type -->
                                


                            </div>


                        <!-- Step 2: Policy Dates & Nominee -->
                        <div class="step step-2 d-none">


                        <!-- Vehicle Details -->
                            <div id="vehicle_fields" class="insurance-fields <?= $isVehiclePolicy ? '' : 'd-none' ?>">
                                <div class="row">
                                    @if($isVisible('vehicle_reg_no', true))
                                    <div class="mb-3 flex-grow-1 col-lg-6">
                                        <label for="vehicle_reg_no" class="form-label">{{ $fieldLabel('vehicle_reg_no', 'Vehicle Registration Number') }} @if($isRequired('vehicle_reg_no', true))<span class="text-danger">*</span>@endif</label>
                                        <input type="text" class="form-control" name="vehicle_reg_no" id="vehicle_reg_no" value="<?= esc($vehicle['vehicle_reg_no'] ?? '') ?>">
                                        <div class="invalid-feedback" id="vehicle_reg_no_err"></div>
                                    </div>
                                    @endif

                                    @if($isVisible('vehicle_model', true))
                                    <div class="mb-3 flex-grow-1 col-lg-6">
                                        <label for="vehicle_model" class="form-label">{{ $fieldLabel('vehicle_model', 'Vehicle Model') }} @if($isRequired('vehicle_model', true))<span class="text-danger">*</span>@endif</label>
                                        <input type="text" class="form-control" name="vehicle_model" id="vehicle_model" value="<?= esc($vehicle['vehicle_model'] ?? '') ?>">
                                        <div class="invalid-feedback" id="vehicle_model_err"></div>
                                    </div>
                                    @endif

                                    @if($isVisible('engine_no', true))
                                    <div class="mb-3 flex-grow-1 col-lg-6">
                                        <label for="engine_no" class="form-label">{{ $fieldLabel('engine_no', 'Engine Number') }} @if($isRequired('engine_no', true))<span class="text-danger">*</span>@endif</label>
                                        <input type="text" class="form-control" name="engine_no" id="engine_no" value="<?= esc($vehicle['engine_no'] ?? '') ?>">
                                        <div class="invalid-feedback" id="engine_no_err"></div>
                                    </div>
                                    @endif

                                    @if($isVisible('chassis_no', true))
                                    <div class="mb-3 flex-grow-1 col-lg-6">
                                        <label for="chassis_no" class="form-label">{{ $fieldLabel('chassis_no', 'Chassis Number') }} @if($isRequired('chassis_no', true))<span class="text-danger">*</span>@endif</label>
                                        <input type="text" class="form-control" name="chassis_no" id="chassis_no" value="<?= esc($vehicle['chassis_no'] ?? '') ?>">
                                        <div class="invalid-feedback" id="chassis_no_err"></div>
                                    </div>
                                    @endif

                                    @if($isVisible('fuel_type', true))
                                    <div class="mb-3 flex-grow-1 col-lg-6">
                                        <label for="fuel_type" class="form-label">{{ $fieldLabel('fuel_type', 'Fuel Type') }} @if($isRequired('fuel_type', true))<span class="text-danger">*</span>@endif</label>
                                        <select class="form-control" name="fuel_type" id="fuel_type">
                                            <option value="">-- {{ $fieldLabel('fuel_type', 'Select Fuel Type') }} --</option>
                                            <option value="Petrol" <?= (isset($vehicle['fuel_type']) && $vehicle['fuel_type'] == 'Petrol') ? 'selected' : '' ?>>Petrol</option>
                                            <option value="Diesel" <?= (isset($vehicle['fuel_type']) && $vehicle['fuel_type'] == 'Diesel') ? 'selected' : '' ?>>Diesel</option>
                                            <option value="Electric" <?= (isset($vehicle['fuel_type']) && $vehicle['fuel_type'] == 'Electric') ? 'selected' : '' ?>>Electric</option>
                                        </select>
                                        <div class="invalid-feedback" id="fuel_type_err"></div>
                                    </div>
                                    @endif

                                    @if($isVisible('cc', true))
                                    <div class="mb-3 flex-grow-1 col-lg-6">
                                        <label for="cc" class="form-label">{{ $fieldLabel('cc', 'Engine Capacity (CC)') }} @if($isRequired('cc', false))<span class="text-danger">*</span>@endif</label>
                                        <input type="number" class="form-control" name="cc" id="cc" value="<?= esc($vehicle['cc'] ?? '') ?>">
                                        <div class="invalid-feedback" id="cc_err"></div>
                                    </div>
                                    @endif

                                    @if($isVisible('gvw', true))
                                    <div class="mb-3 flex-grow-1 col-lg-6">
                                        <label for="gvw" class="form-label">{{ $fieldLabel('gvw', 'Gross Vehicle Weight (GVW)') }} @if($isRequired('gvw', false))<span class="text-danger">*</span>@endif</label>
                                        <input type="number" class="form-control" name="gvw" id="gvw" value="<?= esc($vehicle['gvw'] ?? '') ?>">
                                        <div class="invalid-feedback" id="gvw_err"></div>
                                    </div>
                                    @endif

                                    @if($isVisible('ncb', true))
                                    <div class="mb-3 flex-grow-1 col-lg-6">
                                        <label for="ncb" class="form-label">{{ $fieldLabel('ncb', 'No Claim Bonus') }} @if($isRequired('ncb', false))<span class="text-danger">*</span>@else<span class="text-muted small">(Optional)</span>@endif</label>
                                        <input type="text" class="form-control" name="ncb" id="ncb" value="<?= esc($vehicle['ncb'] ?? '') ?>">
                                        <div class="invalid-feedback" id="ncb_err"></div>
                                    </div>
                                    @endif

                                    @if($isVisible('year_of_manufacture', true))
                                    <div class="mb-3 flex-grow-1 col-lg-6">
                                        <label for="year_of_manufacture" class="form-label">{{ $fieldLabel('year_of_manufacture', 'Year of Manufacture') }} @if($isRequired('year_of_manufacture', false))<span class="text-danger">*</span>@else<span class="text-muted small">(Optional)</span>@endif</label>
                                        <input type="number" class="form-control" name="year_of_manufacture" id="year_of_manufacture" value="<?= esc($vehicle['year_of_manufacture'] ?? '') ?>">
                                        <div class="invalid-feedback" id="year_of_manufacture_err"></div>
                                    </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Policy Mode, Start/End Dates -->
                            <div class="row">
                                @if($isVisible('policy_mode', true))
                                <div class="mb-3 flex-grow-1 col-lg-4">
                                    <label class="form-label" for="policy_mode">{{ $fieldLabel('policy_mode', 'Payment Mode') }} @if($isRequired('policy_mode', false))<span class="text-danger">*</span>@else<span class="text-muted small">(Optional)</span>@endif</label>
                                    <select class="form-control" name="policy_mode" id="policy_mode">
                                        <?php $modes = ['Monthly', 'Quarterly', 'Half-Yearly', 'Yearly']; ?>
                                        <?php foreach ($modes as $mode): ?>
                                            <option value="<?= $mode ?>" <?= ($policy['policy_mode'] == $mode) ? 'selected' : ''; ?>><?= $mode ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                @endif

                                @if($isVisible('start_date', true))
                                <div class="mb-3 flex-grow-1 col-lg-4">
                                    <label class="form-label" for="start_date">{{ $fieldLabel('start_date', 'Start Date') }} @if($isRequired('start_date', false))<span class="text-danger">*</span>@endif</label>
                                    <input type="date" class="form-control" name="start_date" id="start_date" value="<?= $policy['start_date']; ?>" data-allow-past-date="true">
                                    <span id="start_date_err" class="text-danger"></span>
                                </div>
                                @endif

                                @if($isVisible('end_date', true))
                                <div class="mb-3 flex-grow-1 col-lg-4">
                                    <label class="form-label" for="end_date">{{ $fieldLabel('end_date', 'End Date') }} @if($isRequired('end_date', false))<span class="text-danger">*</span>@endif</label>
                                    <input type="date" class="form-control" name="end_date" id="end_date" value="<?= $policy['end_date']; ?>" data-allow-past-date="true">
                                    <span id="end_date_err" class="text-danger"></span>
                                </div>
                                @endif
                            </div>

                            <!-- Nominee Details -->
                            <div class="row">
                                @if($isVisible('nominee_name', true))
                                <div class="mb-3 flex-grow-1 col-lg-6">
                                    <label class="form-label" for="nominee_name">{{ $fieldLabel('nominee_name', 'Nominee Name') }} @if($isRequired('nominee_name', false))<span class="text-danger">*</span>@endif</label>
                                    <input type="text" class="form-control" name="nominee_name" id="nominee_name" value="<?= esc($policy['nominee_name']); ?>">
                                    <span id="nominee_name_err" class="text-danger"></span>
                                </div>
                                @endif

                                @if($isVisible('nominee_contact', true))
                                <div class="mb-3 flex-grow-1 col-lg-6">
                                    <label class="form-label" for="nominee_contact">{{ $fieldLabel('nominee_contact', 'Nominee Contact No.') }} @if($isRequired('nominee_contact', false))<span class="text-danger">*</span>@endif</label>
                                    <input type="text" class="form-control" name="nominee_contact" id="nominee_contact" value="<?= esc($policy['nominee_contact']); ?>">
                                    <span id="nominee_contact_err" class="text-danger"></span>
                                </div>
                                @endif
                            </div>
                        </div>


                        <!-- Step 3: Premium, Payment, Sum Assured -->
                        <div class="step step-3 d-none">
                            <div class="row">
                                <!-- Sum Assured (hidden for vehicle) -->
                                @if($isVisible('sum_assured', true))
                                <div class="mb-3 flex-grow-1 col-lg-4 non-vehicle-field <?= $isVehiclePolicy ? 'd-none' : '' ?>">
                                    <label class="form-label" for="sum_assured">{{ $fieldLabel('sum_assured', 'Sum Assured') }} @if($isRequired('sum_assured', true))<span class="text-danger">*</span>@endif</label>
                                    <input type="number" step="0.01" class="form-control" name="sum_assured" id="sum_assured" value="<?= esc($policy['sum_assured']); ?>">
                                    <span id="sum_assured_err" class="text-danger"></span>
                                </div>
                                @endif

                                <!-- Vehicle IDV (only for vehicle) -->
                                @if($isVisible('vehicle_idv', true))
                                <div class="mb-3 flex-grow-1 col-lg-4 vehicle-only-field <?= $isVehiclePolicy ? '' : 'd-none' ?>">
                                    <label class="form-label" for="vehicle_idv">{{ $fieldLabel('vehicle_idv', 'Vehicle IDV') }} @if($isRequired('vehicle_idv', true))<span class="text-danger">*</span>@endif</label>
                                    <input type="number" step="0.01" class="form-control" name="vehicle_idv" id="vehicle_idv" value="<?= esc($policy['vehicle_idv'] ?? ''); ?>">
                                    <span id="vehicle_idv_err" class="text-danger"></span>
                                </div>
                                @endif

                                @if($isVisible('total_premium'))
                                <div class="mb-3 flex-grow-1 col-lg-4">
                                    <label class="form-label" for="total_premium">Total Premium <span class="text-muted small">(Optional)</span></label>
                                    <input type="number" step="0.01" class="form-control" name="total_premium" id="total_premium" value="<?= esc($policy['total_premium'] ?? ''); ?>">
                                </div>
                                @endif

                                @if($isVisible('premium', true))
                                <div class="mb-3 flex-grow-1 col-lg-4">
                                    <label class="form-label" for="premium">{{ $fieldLabel('premium', 'Net Premium Amount') }} @if($isRequired('premium', true))<span class="text-danger">*</span>@endif</label>
                                    <input type="number" step="0.01" class="form-control" name="premium" id="premium" value="<?= esc($policy['premium_amount']); ?>">
                                    <span id="premium_err" class="text-danger"></span>
                                </div>
                                @endif

                            </div>
                            <div class="row">
                                @if($isVisible('premium_own_damage'))
                                <div class="mb-3 flex-grow-1 col-lg-3">
                                    <label class="form-label" for="premium_own_damage">OD (On damage) <span class="text-muted small">(Optional)</span></label>
                                    <input type="number" step="0.01" min="0" class="form-control" name="premium_own_damage" id="premium_own_damage" value="<?= esc(old('premium_own_damage', $policy['premium_own_damage'] ?? '')); ?>">
                                </div>
                                @endif

                                @if($isVisible('premium_liability'))
                                <div class="mb-3 flex-grow-1 col-lg-3">
                                    <label class="form-label" for="premium_liability">TP (third party) <span class="text-muted small">(Optional)</span></label>
                                    <input type="number" step="0.01" min="0" class="form-control" name="premium_liability" id="premium_liability" value="<?= esc(old('premium_liability', $policy['premium_liability'] ?? '')); ?>">
                                </div>
                                @endif

                                @if($isVisible('tax_amount', true))
                                <div class="mb-3 flex-grow-1 col-lg-3">
                                    <label class="form-label" for="tax_amount">{{ $fieldLabel('tax_amount', 'Tax Amount') }} @if($isRequired('tax_amount', false))<span class="text-danger">*</span>@endif</label>
                                    <input type="number" step="0.01" class="form-control" name="tax_amount" id="tax_amount" value="<?= esc($policy['tax_amount']); ?>">
                                    <span id="tax_amount_err" class="text-danger"></span>
                                </div>
                                @endif

                                @if($isVisible('payment_date', true))
                                <div class="mb-3 flex-grow-1 col-lg-3">
                                    <label class="form-label" for="payment_date">{{ $fieldLabel('payment_date', 'Payment Date') }} @if($isRequired('payment_date', false))<span class="text-danger">*</span>@else<span class="text-muted small">(Optional)</span>@endif</label>
                                    <input type="date" class="form-control" name="payment_date" id="payment_date" value="<?= $policy['payment_date']; ?>" data-allow-past-date="true">
                                    <span id="payment_date_err" class="text-danger"></span>
                                </div>
                                @endif
                            </div>

                            <!-- CNG/LPG Unit (only for vehicle) -->
                            <div class="row vehicle-only-field <?= $isVehiclePolicy ? '' : 'd-none' ?>">
                                @if($isVisible('cng_lpg_unit'))
                                <div class="mb-3 flex-grow-1 col-lg-6">
                                    <label class="form-label" for="cng_lpg_unit">CNG/LPG Unit</label>
                                    <input type="text" class="form-control" name="cng_lpg_unit" id="cng_lpg_unit" value="<?= esc($policy['CNG_LPG'] ?? ''); ?>" placeholder="Enter CNG/LPG unit details">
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
                                        <?php $pmodes = ['Cash', 'Online', 'Bank', 'Card']; ?>
                                        <?php foreach ($pmodes as $pm): ?>
                                            <option value="<?= $pm ?>" <?= ($policy['payment_type'] == $pm) ? 'selected' : ''; ?>><?= $pm ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <span id="payment_mode_err" class="text-danger"></span>
                                </div>
                                @endif
                                @if($isVisible('amount'))
                                <div class="mb-3 flex-grow-1 col-lg-3">
                                    <label class="form-label" for="amount">Payment Amount <span class="text-muted small">(Optional)</span></label>
                                    <input type="number" step="0.01" class="form-control" name="amount" id="amount" value="<?= esc($policy['payment_amount']); ?>">
                                    <span id="amount_err" class="text-danger"></span>
                                </div>
                                @endif
                                @if($isVisible('commissionable_on'))
                                <div class="mb-3 flex-grow-1 col-lg-3">
                                    <label class="form-label" for="commissionable_on">Commissionable On <span class="text-muted small">(Optional)</span></label>
                                    @php $commOnVal = old('commissionable_on', $policy['commissionable_on'] ?? ''); @endphp
                                    <select class="form-control" name="commissionable_on" id="commissionable_on">
                                        <option value="">-- Select --</option>
                                        <option value="OD" {{ $commOnVal === 'OD' ? 'selected' : '' }}>OD (On damage)</option>
                                        <option value="TP" {{ $commOnVal === 'TP' ? 'selected' : '' }}>TP (third party)</option>
                                        <option value="Net Amount" {{ $commOnVal === 'Net Amount' ? 'selected' : '' }}>Net Amount</option>
                                    </select>
                                    <span id="commissionable_on_err" class="text-danger"></span>
                                </div>
                                @endif
                                @if($isVisible('commissionable_premium'))
                                <div class="mb-3 flex-grow-1 col-lg-3">
                                    <label class="form-label" for="commissionable_premium">Commissionable Premium</label>
                                    <input type="number" step="0.01" class="form-control bg-light" name="commissionable_premium" id="commissionable_premium" readonly value="0.00">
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
                                        <input type="number" step="0.01" min="0" max="100" class="form-control commission-calc-input" name="company_commission_percentage" id="company_commission_percentage" value="<?= esc($policy['company_commission_percentage'] ?? ''); ?>" placeholder="e.g. 24">
                                        <span class="input-group-text bg-light text-muted fw-medium">%</span>
                                    </div>
                                    <small class="text-muted mt-1 d-block">Amount: ₹<span id="company_commission_amt_text" class="fw-semibold text-primary"><?= number_format((float)($policy['company_commission_amount'] ?? 0), 2); ?></span></small>
                                    <input type="hidden" name="company_commission_amount" id="company_commission_amount" value="<?= esc($policy['company_commission_amount'] ?? '0.00'); ?>">
                                </div>
                                @endif

                                @if($isVisible('agent_commission'))
                                <div class="mb-3 flex-grow-1 col-lg-4">
                                    <label class="form-label" for="agent_commission_percentage">Agent Commission (%) @if($isRequired('agent_commission', false))<span class="text-danger">*</span>@else<span class="text-muted small">(Optional)</span>@endif</label>
                                    <div class="input-group">
                                        <input type="number" step="0.01" min="0" max="100" class="form-control commission-calc-input" name="agent_commission_percentage" id="agent_commission_percentage" value="<?= esc($policy['agent_commission_percentage'] ?? ''); ?>" placeholder="e.g. 6" {{ $isRequired('agent_commission', false) ? 'required' : '' }}>
                                        <span class="input-group-text bg-light text-muted fw-medium">%</span>
                                    </div>
                                    <small class="text-muted mt-1 d-block">Amount: ₹<span id="agent_commission_amt_text" class="fw-semibold text-success"><?= number_format((float)($policy['agent_commission_amount'] ?? ($policy['agent_commission'] ?? 0)), 2); ?></span></small>
                                    <input type="hidden" name="agent_commission_amount" id="agent_commission_amount" value="<?= esc($policy['agent_commission_amount'] ?? ($policy['agent_commission'] ?? '0.00')); ?>">
                                    <input type="hidden" name="agent_commission" id="agent_commission" value="<?= esc($policy['agent_commission'] ?? ''); ?>">
                                    <span id="agent_commission_err" class="text-danger small"></span>
                                </div>
                                @endif

                                @if($isVisible('own_commission'))
                                <div class="mb-3 flex-grow-1 col-lg-4">
                                    <label class="form-label" for="own_commission_percentage">Own Commission (%)</label>
                                    <div class="input-group">
                                        <input type="number" step="0.01" class="form-control bg-light" name="own_commission_percentage" id="own_commission_percentage" value="<?= esc($policy['own_commission_percentage'] ?? ''); ?>" placeholder="Auto calculated" readonly>
                                        <span class="input-group-text bg-light text-muted fw-medium">%</span>
                                    </div>
                                    <small class="text-muted mt-1 d-block">Amount: ₹<span id="own_commission_amt_text" class="fw-semibold text-info"><?= number_format((float)($policy['own_commission_amount'] ?? 0), 2); ?></span></small>
                                    <input type="hidden" name="own_commission_amount" id="own_commission_amount" value="<?= esc($policy['own_commission_amount'] ?? '0.00'); ?>">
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
                                    @if($hasPolicyPdf)
                                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                            <span class="fw-semibold me-2"><i class="fa-solid fa-file-pdf text-danger me-2"></i>Main Policy PDF</span>
                                            <a class="btn btn-sm btn-dark-blue" href="{{ route('policies.legacy.documents.view', $policy->id) }}" target="_blank" rel="noopener noreferrer">
                                                <i class="fa-solid fa-eye me-1"></i>View PDF
                                            </a>
                                            <button type="button" class="btn btn-sm btn-outline-secondary" id="togglePolicyPdf"
                                                    aria-controls="policyPdfUpload" aria-expanded="false">Replace PDF</button>
                                        </div>
                                        <small class="text-muted">Your PDF is already saved. No need to upload it again.</small>
                                    @endif
                                    <div id="policyPdfUpload" @if($hasPolicyPdf) hidden @endif>
                                        <label class="form-label" for="policy_pdf">{{ $hasPolicyPdf ? 'Choose a replacement PDF' : 'Upload Main Policy PDF' }} <span class="text-muted small">(Optional)</span></label>
                                        <input type="file" class="form-control" name="policy_pdf" id="policy_pdf" accept="application/pdf,.pdf">
                                        <small class="text-muted">Earlier PDFs are kept in policy history.</small>
                                    </div>
                                    @if($hasPolicyPdf)
                                        <script>
                                            document.getElementById('togglePolicyPdf').addEventListener('click', function () {
                                                const upload = document.getElementById('policyPdfUpload');
                                                const input = document.getElementById('policy_pdf');
                                                upload.hidden = !upload.hidden;
                                                this.setAttribute('aria-expanded', String(!upload.hidden));
                                                this.textContent = upload.hidden ? 'Replace PDF' : 'Cancel replacement';
                                                if (upload.hidden) input.value = '';
                                                else input.focus();
                                            });
                                        </script>
                                    @endif
                                </div>
                                @endif
                            </div>

                            @if($isVisible('remarks', true))
                            <div class="row">
                                <div class="mb-3 col-lg-12">
                                    <label class="form-label" for="remarks">{{ $fieldLabel('remarks', 'Remarks') }} @if($isRequired('remarks', false))<span class="text-danger">*</span>@endif</label>
                                    <textarea class="form-control" name="remarks" id="remarks" rows="2"><?= esc($policy['remarks']); ?></textarea>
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
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.full.min.js"></script>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    @include('crm.policy.form-steps')

    // ── Select2 init ─────────────────────────────────────────────────────────
    var s2opts = { allowClear: true, width: '100%' };
    $('#family_group_id').select2($.extend({}, s2opts, { placeholder: '-- Select Family Group --' }));
    $('#agent_name').select2($.extend({}, s2opts, { placeholder: '-- Select Agent --' }));
    $('#staff_id').select2($.extend({}, s2opts, { placeholder: '-- Select Self / Sub Agent --' }));
    $('#user_id').select2($.extend({}, s2opts, { 
        placeholder: '-- Select Holder --',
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
    }));
    $('#policy_type_id').select2($.extend({}, s2opts, { placeholder: '-- Select Policy Type --' }));
    $('#sub_type_id').select2($.extend({}, s2opts, { placeholder: '-- Select Sub Type --' }));
    $('#segment_id').select2($.extend({}, s2opts, { placeholder: '-- Select Segment --' }));
    $('#company_id').select2($.extend({}, s2opts, { placeholder: '-- Select Company --' }));
    $('#branch_id').select2($.extend({}, s2opts, { placeholder: '-- Select Branch --' }));

    // ── Family Group → Policy Holder (identical to create page) ─────────────
    var currentFamilyGroupId  = null;
    var isLoadingHolders      = false;
    var holdersLoadedForGroup  = null;

    $('#family_group_id').on('change', function() {
        var familyGroupId = $(this).val();
        var baseUrl       = $('#base_url').val();
        var $holderSelect = $('#user_id');

        if (familyGroupId === holdersLoadedForGroup && $holderSelect.find('option').length > 1 && !window._editInitialHolderId) {
            return;
        }
        if (isLoadingHolders && familyGroupId === currentFamilyGroupId) { return; }

        currentFamilyGroupId = familyGroupId;
        isLoadingHolders     = true;
        $holderSelect.html('<option value="">Loading...</option>');
        $holderSelect.trigger('change.select2');

        if (familyGroupId) {
            $.ajax({
                url: baseUrl + 'family-groups/get-family-holder/' + familyGroupId,
                type: 'GET', dataType: 'json',
                success: function(data) {
                    isLoadingHolders      = false;
                    holdersLoadedForGroup  = familyGroupId;
                    if (data.length > 0) {
                        $holderSelect.html('<option value="">-- Select Holder --</option>');
                        $.each(data, function(i, holder) {
                            $holderSelect.append('<option value="' + holder.id + '">' + holder.name + (holder.email ? ' (' + holder.email + ')' : '') + '</option>');
                        });
                        if (window._editInitialHolderId) {
                            $holderSelect.val(String(window._editInitialHolderId));
                            window._editInitialHolderId = null;
                        }
                    } else {
                        $holderSelect.html('<option value="">No holders available</option>');
                    }
                    $holderSelect.trigger('change.select2');
                },
                error: function() {
                    isLoadingHolders = false;
                    $holderSelect.html('<option value="">-- Select Holder --</option>');
                    $holderSelect.trigger('change.select2');
                    window.crmAlert('Could not fetch holders');
                }
            });
        } else {
            isLoadingHolders = false; holdersLoadedForGroup = null;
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
                    
                    // If we have an initial holder ID, select it
                    if (window._editInitialHolderId) {
                        $holderSelect.val(String(window._editInitialHolderId));
                        window._editInitialHolderId = null;
                    }
                    
                    $holderSelect.trigger('change.select2');
                },
                error: function() {
                    $holderSelect.html('<option value="">-- Select Holder --</option>');
                    $holderSelect.trigger('change.select2');
                }
            });
        }
    });

    // On page load: store saved holder_id then trigger family group to load holders
    window._editInitialHolderId = '<?= $policy->holder_id ?>';
    if ($('#family_group_id').val()) { $('#family_group_id').trigger('change'); }

    // ── Vehicle toggle ───────────────────────────────────────────────────────
    function toggleVehicleFields() {
        if (!$('#policy_type_id').length) return;
        var isVehicle = $('#policy_type_id option:selected').text().toLowerCase().indexOf('vehicle') !== -1;
        if (isVehicle) {
            $('#vehicle_fields').removeClass('d-none');
            $('.vehicle-only-field').removeClass('d-none');
            $('.non-vehicle-field').addClass('d-none');
        } else {
            $('#vehicle_fields').addClass('d-none');
            $('.vehicle-only-field').addClass('d-none');
            $('.non-vehicle-field').removeClass('d-none');
        }
    }
    toggleVehicleFields();
    $('#policy_type_id').on('change', toggleVehicleFields);

    // ── Policy Type → Sub Types + Segments ───────────────────────────────────
    $('#policy_type_id').on('change', function() {
        var policyTypeId = $(this).val();
        var $sub = $('#sub_type_id'), $seg = $('#segment_id');
        $sub.html('<option value="">Loading...</option>');
        $seg.html('<option value="">Loading...</option>');
        if (policyTypeId) {
            $.getJSON('<?= base_url('policy-sub-types') ?>/' + policyTypeId, function(data) {
                $sub.html('<option value="">-- Select Sub Type --</option>');
                $.each(data, function(i, s) { $sub.append('<option value="' + s.id + '">' + s.name + '</option>'); });
                $sub.trigger('change.select2');
            });
            $.getJSON('<?= base_url('segments-by-type') ?>/' + policyTypeId, function(data) {
                $seg.html(data.length ? '<option value="">-- Select Segment --</option>' : '<option value="">No segments available</option>');
                $.each(data, function(i, s) { $seg.append('<option value="' + s.id + '">' + s.name + '</option>'); });
                $seg.trigger('change.select2');
            });
        } else {
            $sub.html('<option value="">-- Select Sub Type --</option>');
            $seg.html('<option value="">-- Select Segment --</option>');
        }
    });

    // ── Company → Branches ───────────────────────────────────────────────────
    $('#company_id').on('change', function() {
        var companyId = $(this).val();
        var $branch   = $('#branch_id');
        $branch.html('<option value="">Loading...</option>');
        if (companyId) {
            $.getJSON('<?= base_url('get-branches') ?>/' + companyId, function(data) {
                $branch.html(data.length ? '<option value="">-- Select Branch --</option>' : '<option value="">No branches available</option>');
                $.each(data, function(i, b) { $branch.append('<option value="' + b.id + '">' + b.name + '</option>'); });
                $branch.trigger('change.select2');
            });
        } else {
            $branch.html('<option value="">-- Select Branch --</option>');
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
        var commOn = $('#commissionable_on').val() ?? @json($policy['commissionable_on'] ?? null);
        if (commOn === 'OD') {
            return parseFloat($('#premium_own_damage').val() ?? @json($policy['premium_own_damage'] ?? 0)) || 0;
        } else if (commOn === 'TP') {
            return parseFloat($('#premium_liability').val() ?? @json($policy['premium_liability'] ?? 0)) || 0;
        }
        return parseFloat($('#premium').val() ?? @json($policy['premium_amount'] ?? 0)) || 0;
    }

    function calculateCommissionDistribution() {
        var premium = getCommissionablePremium();
        $('#commissionable_premium').val(premium.toFixed(2));
        var companyPct = parseFloat($('#company_commission_percentage').val() ?? @json($policy['company_commission_percentage'] ?? 0)) || 0;
        var agentPct = parseFloat($('#agent_commission_percentage').val() ?? @json($policy['agent_commission_percentage'] ?? 0)) || 0;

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

    // ── Validation ───────────────────────────────────────────────────────────
    function validateSelect(id, errId, msg) {
        var $sel = $('#' + id);
        if (!$sel.length) return true;
        var $container = $sel.next('.select2-container');
        if (!$sel.val()) {
            $sel.addClass('is-invalid');
            $container.addClass('select2-error');
            $('#' + errId).text(msg);
            return false;
        }
        $sel.removeClass('is-invalid');
        $container.removeClass('select2-error');
        $('#' + errId).text('');
        return true;
    }

    function validateStep(step) {
        var isValid = true;
        if (step === 0) {
            // if (!validateSelect('family_group_id', 'family_group_id_err', 'Please select a family group.')) isValid = false;
            if (!validateSelect('user_id', 'user_id_err', 'Please select a policy holder.')) isValid = false;
            if (!$('#policy_number').val()) {
                $('#policy_number').addClass('is-invalid');
                $('#policy_number_err').text('Please enter a policy number.');
                isValid = false;
            } else { $('#policy_number').removeClass('is-invalid'); $('#policy_number_err').text(''); }
            if (!validateSelect('policy_type_id', 'policy_type_err', 'Please select a policy type.')) isValid = false;
            // if (!validateSelect('sub_type_id', 'sub_type_err', 'Please select a sub type.')) isValid = false;
            // if (!validateSelect('company_id', 'company_err', 'Please select a company.')) isValid = false;
        }
        if (step === 1) {
            // Start Date, End Date, Nominee Name, and Nominee Contact No. are optional.
            if (!$('#vehicle_fields').hasClass('d-none')) {
                var vmap = { 'vehicle_reg_no':'Please enter vehicle registration number.','vehicle_model':'Please enter vehicle model.','engine_no':'Please enter engine number.','chassis_no':'Please enter chassis number.','fuel_type':'Please select fuel type.' };
                $.each(vmap, function(f, m) {
                    if ($('#'+f).length && !$('#'+f).val()) { $('#'+f).addClass('is-invalid'); $('#'+f+'_err').text(m); isValid = false; }
                    else { $('#'+f).removeClass('is-invalid'); $('#'+f+'_err').text(''); }
                });
            }
        }
        if (step === 2) {
            $('#sum_assured').removeClass('is-invalid'); $('#sum_assured_err').text('');
            if (!$('.vehicle-only-field').hasClass('d-none') && $('#vehicle_idv').length && !$('#vehicle_idv').val()) {
                $('#vehicle_idv').addClass('is-invalid'); $('#vehicle_idv_err').text('Please enter vehicle IDV.'); isValid = false;
            } else { $('#vehicle_idv').removeClass('is-invalid'); $('#vehicle_idv_err').text(''); }
            ['premium'].forEach(function(f) {
                if ($('#'+f).length && !$('#'+f).val()) { $('#'+f).addClass('is-invalid'); $('#'+f+'_err').text('Please fill in this field.'); isValid = false; }
                else { $('#'+f).removeClass('is-invalid'); $('#'+f+'_err').text(''); }
            });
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
        }
        return isValid;
    }

    // Live error clearing
    $('#edit_policy_form').on('change input', 'select, input, textarea', function() {
        var id = $(this).attr('id');
        if ($(this).val()) $(this).removeClass('is-invalid');
        if (id) $('#' + id + '_err').text('');
    });
    ['family_group_id','user_id','policy_type_id','sub_type_id','segment_id','company_id','branch_id'].forEach(function(id) {
        $('#' + id).on('change', function() {
            if ($(this).val()) { $(this).removeClass('is-invalid'); $(this).next('.select2-container').removeClass('select2-error'); $('#' + id + '_err').text(''); }
        });
    });

    // ── Submit ───────────────────────────────────────────────────────────────
    function submitForm() {
        var baseUrl = $('#base_url').val();
        $.ajax({
            url: '{{ route("policies.legacy.update") }}',
            type: 'POST',
            data: new FormData(document.getElementById('edit_policy_form')),
            dataType: 'json',
            processData: false,
            contentType: false,
            beforeSend: function() { $('#nextBtn').prop('disabled', true).text('Updating...'); },
            success: function(res) {
                if (res.status) {
                    Swal.fire({ title: 'Success!', text: res.message, icon: 'success', confirmButtonText: 'OK', confirmButtonColor: '#0F172A' })
                        .then(function() { window.location.href = '{{ route("policies.legacy.index") }}'; });
                } else {
                    Swal.fire({ title: 'Error!', text: res.message, icon: 'error', confirmButtonText: 'OK', confirmButtonColor: '#0F172A' });
                    if (res.errors) { $.each(res.errors, function(k, v) { $('#' + k + '_err').text(v); }); }
                }
            },
            error: function() { Swal.fire({ title: 'Oops!', text: 'Something went wrong!', icon: 'error', confirmButtonColor: '#0F172A' }); },
            complete: function() { $('#nextBtn').prop('disabled', false).text('Submit'); }
        });
    }

    // ════════════════════════════════════════════════════════════════════════
    // AUTO-CALCULATE END DATE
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
        endDate.setDate(endDate.getDate());
        
        var yyyy = endDate.getFullYear();
        var mm = String(endDate.getMonth() + 1).padStart(2, '0');
        var dd = String(endDate.getDate()).padStart(2, '0');
        
        $('#end_date').val(yyyy + '-' + mm + '-' + dd);
    }

    $('#start_date, #policy_mode').on('change', function() {
        calculateEndDate();
    });

});
</script>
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
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalPolicyHolder')).hide();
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
        endDate.setDate(endDate.getDate());
        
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
@endpush

@endsection
