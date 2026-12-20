{{-- ===== FABLEAD AI POLICY UPLOAD: START — copy this complete view with FableadAiController.php and its routes ===== --}}
@extends('layouts.masters')
@section('page_title', 'Fablead AI — Upload Policy')
@section('masters_content')
@php
    // Renewals have a separate comparison and mandatory term validation.
    $hiddenPolicyFields = $renewalPolicy ? [] : app(\App\Services\FieldCustomizationService::class)->hiddenPolicyFields();
    $isVisible = fn(string $field) => !in_array($field, $hiddenPolicyFields, true);
@endphp
@if($renewalPolicy)
@php
    $renewalSourceValues = [
        'renewal_holder_name'=>$renewalPolicy->holder?->name,
        'policy_number'=>$renewalPolicy->policy_number_no ?: $renewalPolicy->policy_number,
        'company_id'=>$renewalPolicy->company_id, 'policy_type_id'=>$renewalPolicy->policy_type_id,
        'start_date'=>substr((string)$renewalPolicy->start_date,0,10), 'end_date'=>substr((string)$renewalPolicy->end_date,0,10),
        'premium'=>$renewalPolicy->premium_amount, 'sum_assured'=>$renewalPolicy->sum_assured,
    ];
@endphp
<div class="alert alert-light border m-3 d-flex justify-content-between align-items-center gap-2 flex-wrap"><div><strong>AI renewal · {{ $renewalPolicy->policy_number_no ?: $renewalPolicy->policy_number }}</strong><div class="small text-muted">Upload the renewed PDF for {{ $renewalPolicy->holder?->name }}. Review the old and new terms before saving.</div></div><a class="btn btn-sm btn-outline-secondary" href="{{ route('policies.legacy.view',$renewalPolicy->id) }}">Back to policy</a></div>
@endif

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">

<style>
/* ═══════════════════════════════════════════
   FABLEAD AI DESIGN SYSTEM
   ═══════════════════════════════════════════ */
   #policy_ai_form{
    overflow: scroll;
    height: calc(100vh - 130px);
    min-height: 628px;
   }
:root {
    --ai-navy:      #0f172a;
    --ai-navy-mid:  #1e293b;
    --ai-slate:     #334155;
    --ai-border:    #e2e8f0;
    --ai-bg:        #f8fafc;
    --ai-brown:     #7c3d2b;
    --ai-brown-lt:  #fef3ec;
    --ai-green:     #16a34a;
    --ai-green-lt:  #f0fdf4;
    --ai-amber:     #d97706;
    --ai-amber-lt:  #fffbeb;
    --ai-red:       #dc2626;
    --ai-red-lt:    #fef2f2;
    --ai-shadow:    0 1px 4px rgba(0,0,0,.07), 0 4px 16px rgba(0,0,0,.04);
    --ai-radius:    10px;
}

/* Page chrome */
.ai-page-wrap        { background: var(--ai-bg); min-height: 100vh; padding: 0; }
.ai-page-header      { background: #fff; border-bottom: 1px solid var(--ai-border); padding: 22px 32px; }
.ai-header-top      { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; margin-bottom: 14px; }
.ai-header-actions  { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; }
.btn-ai-renew       { display: inline-flex; align-items: center; justify-content: center; gap: 9px; padding: 10px 18px; border: 1px solid #245388; border-radius: 10px; background: linear-gradient(135deg, #15385e, #245388); color: #fff; font-size: .88rem; font-weight: 600; box-shadow: 0 3px 9px rgba(21, 56, 94, .16); transition: background .15s ease, box-shadow .15s ease; }
.btn-ai-renew:hover { background: #15385e; border-color: #15385e; color: #fff; box-shadow: 0 4px 12px rgba(21, 56, 94, .24); }
.btn-ai-renew:focus-visible { outline: 3px solid #93c5fd; outline-offset: 3px; }
html[data-theme="dark"] .btn-ai-renew { background: linear-gradient(135deg, #1e4776, #2c6197); border-color: #4776a6; color: #fff; }
@media (max-width: 575.98px) { .ai-header-actions { width: 100%; } .ai-header-actions > a { flex: 1 1 auto; justify-content: center; } }
.ai-badge-label      { display: inline-flex; align-items: center; gap: 6px; background: var(--ai-brown-lt); color: var(--ai-brown); font-size: .72rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; border-radius: 20px; padding: 3px 12px; border: 1px solid #f0d5c4; }
.ai-page-title       { font-size: 1.55rem; font-weight: 700; color: var(--ai-navy); line-height: 1.2; }
.ai-page-sub         { color: #64748b; font-size: .9rem; }

/* Step tracker */
.ai-steps            { display: flex; align-items: center; gap: 0; padding: 18px 32px; background: #fff; border-bottom: 1px solid var(--ai-border); }
.ai-step             { display: flex; align-items: center; gap: 8px; font-size: .82rem; font-weight: 600; color: #94a3b8; }
.ai-step-dot         { width: 26px; height: 26px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: .72rem; font-weight: 700; border: 2px solid #cbd5e1; background: #fff; color: #94a3b8; }
.ai-step.active .ai-step-dot   { background: var(--ai-navy); border-color: var(--ai-navy); color: #fff; }
.ai-step.active      { color: var(--ai-navy); }
.ai-step.done .ai-step-dot     { background: var(--ai-green); border-color: var(--ai-green); color: #fff; }
.ai-step.done        { color: var(--ai-green); }
.ai-step-line        { flex: 1; height: 2px; background: #e2e8f0; margin: 0 8px; min-width: 32px; }
.ai-step-line.done   { background: var(--ai-green); }

/* Content wrapper */
.ai-content          { padding: 28px 32px; }

/* Upload card */
.ai-upload-card      { background: #fff; border: 1px solid var(--ai-border); border-radius: var(--ai-radius); box-shadow: var(--ai-shadow); max-width: 680px; margin: 0 auto; }
.ai-drop-zone        { border: 2px dashed #cbd5e1; border-radius: 8px; padding: 48px 24px; text-align: center; cursor: pointer; transition: all .2s; background: var(--ai-bg); margin: 24px; }
.ai-drop-zone:hover, .ai-drop-zone.drag-over { border-color: var(--ai-navy); background: #f1f5f9; }
.ai-drop-icon        { font-size: 2.5rem; color: #94a3b8; margin-bottom: 16px; }
.ai-drop-title       { font-size: 1.05rem; font-weight: 600; color: var(--ai-navy); margin-bottom: 6px; }
.ai-drop-sub         { font-size: .85rem; color: #64748b; }
.ai-review-notice   { color: var(--ai-amber); font-size: .8rem; font-weight: 600; }
.ai-file-list        { padding: 0 24px 20px; }
.ai-file-item        { display: flex; align-items: center; gap: 12px; padding: 12px 14px; border: 1px solid var(--ai-border); border-radius: 8px; margin-bottom: 8px; background: #fff; }
.ai-file-icon        { font-size: 1.5rem; color: #dc2626; flex-shrink: 0; }
.ai-file-meta        { flex: 1; min-width: 0; }
.ai-file-name        { font-weight: 600; font-size: .88rem; color: var(--ai-navy); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.ai-file-size        { font-size: .77rem; color: #64748b; }
.ai-file-status      { font-size: .77rem; font-weight: 600; color: var(--ai-green); }

/* Buttons */
.btn-ai-primary   { background: var(--ai-navy); color: #fff; border: none; border-radius: 8px; padding: 10px 24px; font-weight: 600; font-size: .88rem; letter-spacing: .01em; }
.btn-ai-primary:hover { background: var(--ai-navy-mid); color: #fff; }
.btn-ai-outline   { background: #fff; color: var(--ai-navy); border: 1px solid var(--ai-border); border-radius: 8px; padding: 10px 24px; font-weight: 600; font-size: .88rem; }
.btn-ai-outline:hover { background: var(--ai-bg); }
.btn-ai-save      { background: var(--ai-navy); color: #fff; border: none; border-radius: 8px; padding: 10px 28px; font-weight: 700; font-size: .9rem; }
.btn-ai-save:hover { background: var(--ai-navy-mid); color: #fff; }

/* Processing */
.ai-processing-card  { background: #fff; border: 1px solid var(--ai-border); border-radius: var(--ai-radius); box-shadow: var(--ai-shadow); max-width: 560px; margin: 0 auto; padding: 40px 32px; text-align: center; }
.ai-spinner          { width: 56px; height: 56px; border: 4px solid #e2e8f0; border-top-color: var(--ai-navy); border-radius: 50%; animation: ai-spin .8s linear infinite; margin: 0 auto 24px; }
@keyframes ai-spin { to { transform: rotate(360deg); } }
.ai-stage-list       { text-align: left; margin: 24px 0; }
.ai-stage-item       { display: flex; align-items: center; gap: 10px; padding: 7px 0; font-size: .87rem; color: #64748b; border-bottom: 1px solid var(--ai-border); }
.ai-stage-item:last-child { border-bottom: none; }
.ai-stage-item.active { color: var(--ai-navy); font-weight: 600; }
.ai-stage-item.done   { color: var(--ai-green); }
.ai-stage-dot        { width: 8px; height: 8px; border-radius: 50%; background: #cbd5e1; flex-shrink: 0; }
.ai-stage-item.active .ai-stage-dot { background: var(--ai-navy); }
.ai-stage-item.done .ai-stage-dot   { background: var(--ai-green); }
.ai-progress-bar     { height: 4px; background: #e2e8f0; border-radius: 4px; overflow: hidden; margin-top: 20px; }
.ai-progress-fill    { height: 100%; background: var(--ai-navy); border-radius: 4px; animation: ai-progress 2s ease-in-out infinite; }
@keyframes ai-progress { 0%{width:0%} 50%{width:70%} 100%{width:100%} }

/* Review layout */
.ai-review-wrap      { display: grid; grid-template-columns: minmax(0, 55fr) minmax(0, 45fr); gap: 20px; align-items: start; }
.ai-review-wrap.policy-layout { grid-template-columns: minmax(0, 1fr); }
.policy-layout #policy_ai_form { height: auto; min-height: 0; overflow: visible; }
.policy-layout .ai-pdf-panel { position: static; }
.policy-layout .ai-section-title {
    font-size: 1rem; text-transform: none; letter-spacing: normal; color: var(--bs-body-color);
}
.policy-layout .ai-field-label {
    flex-wrap: wrap; color: var(--bs-body-color); font-size: 1rem; letter-spacing: normal;
    text-transform: none; margin-bottom: .5rem;
}
.policy-layout .ai-field-wrap { margin-bottom: 0; }
.policy-layout .ai-form-body > .row { margin-bottom: 1rem; }
.policy-layout .ai-form-panel .form-control,
.policy-layout .ai-form-panel .select2-selection--single {
    background: var(--bs-body-bg); font-size: 1rem;
}
.policy-layout .ai-form-panel .select2-selection--single .select2-selection__rendered { font-size: 1rem; }
.policy-layout #policy_ai_form .row:not(:has(> div:not([hidden]))),
.policy-layout #policy_ai_form .ai-section-title:has(+ .row):not(:has(+ .row > div:not([hidden]))) { display: none !important; }
.policy-layout #aiPolicyFields .form-label { font-weight: 600; }
#aiStepTabs:not([hidden]) { display: flex; }
.policy-layout .ai-field-wrap .select2-container { min-width: 0; max-width: 100%; }
.select2-container .select2-dropdown .select2-results > .select2-results__options {
    max-height: min(220px, 35vh);
    overflow-y: auto;
    overscroll-behavior: contain;
}
.policy-layout .ai-field-label .ai-conf-none:empty { display: none; }
#aiAgentNames, #aiAgentNames + .select2-container, .policy-layout #agent_name { display: none; }
.policy-layout #aiAgentNames + .select2-container { display: inline-block; }
.policy-layout #aiPolicyFields .ai-field-wrap + .ai-field-wrap { margin-top: .5rem; }
@media (max-width: 992px) { .ai-review-wrap { grid-template-columns: 1fr; } }

/* Form panel */
.ai-form-panel       { background: #fff; border: 1px solid var(--ai-border); border-radius: var(--ai-radius); box-shadow: var(--ai-shadow); }
.ai-form-header      { padding: 16px 20px; border-bottom: 1px solid var(--ai-border); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; }
.ai-form-header-title { font-weight: 700; color: var(--ai-navy); font-size: 1rem; }
.ai-form-body        { padding: 20px; }
.ai-section-title    { font-size: .78rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: #64748b; border-bottom: 1px solid var(--ai-border); padding-bottom: 8px; margin: 20px 0 14px; }
.ai-section-title:first-child { margin-top: 0; }

/* Field confidence indicator */
#policy_ai_form .row > [class*="col-md-"] { flex-grow: 1; min-width: 0; }
#policy_ai_form .ai-section-title:has(+ .row):not(:has(+ .row > div)),
#policy_ai_form .row:not(:has(> div)) { display: none !important; }
.ai-field-wrap       { position: relative; margin-bottom: 14px; }
.ai-field-label      { font-size: .78rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: .04em; margin-bottom: 4px; display: flex; align-items: center; gap: 6px; }
.ai-conf-badge       { font-size: .7rem; font-weight: 700; border-radius: 10px; padding: 1px 7px; cursor: pointer; }
.ai-conf-high        { background: var(--ai-green-lt); color: var(--ai-green); border: 1px solid #bbf7d0; }
.ai-conf-mid         { background: var(--ai-amber-lt); color: var(--ai-amber); border: 1px solid #fde68a; }
.ai-conf-low         { background: var(--ai-red-lt); color: var(--ai-red); border: 1px solid #fecaca; }
.ai-conf-none        { background: #f1f5f9; color: #94a3b8; border: 1px solid #e2e8f0; }

/* Form controls */
.ai-form-panel .form-control,
.ai-form-panel .select2-container .select2-selection--single {
    border: 1px solid var(--ai-border); border-radius: 7px; height: 40px; font-size: .87rem; background: #f8fafc;
}
.ai-form-panel .form-control:focus { border-color: var(--ai-navy); box-shadow: 0 0 0 3px rgba(15,23,42,.1); background: #fff; }
.ai-form-panel .select2-container .select2-selection--single .select2-selection__arrow { height: 38px !important; }
.ai-form-panel .select2-container .select2-selection--single .select2-selection__rendered { line-height: 38px !important; font-size: .87rem; color: #374151; }
.ai-form-panel textarea.form-control { height: auto; }

/* AI-filled field highlight */
.ai-filled { border-color: #93c5fd !important; background: #eff6ff !important; }
.ai-filled:focus { border-color: var(--ai-navy) !important; background: #fff !important; }

/* PDF panel */
.ai-pdf-panel        { background: #fff; border: 1px solid var(--ai-border); border-radius: var(--ai-radius); box-shadow: var(--ai-shadow); position: sticky; top: 20px; }
.ai-pdf-header       { padding: 14px 16px; border-bottom: 1px solid var(--ai-border); display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; }
.ai-pdf-header-title { font-weight: 700; color: var(--ai-navy); font-size: .9rem; display: flex; align-items: center; gap: 8px; }
.ai-pdf-controls     { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.ai-pdf-btn          { background: var(--ai-bg); border: 1px solid var(--ai-border); border-radius: 6px; padding: 5px 10px; font-size: .78rem; cursor: pointer; color: var(--ai-navy); }
.ai-pdf-btn:hover    { background: #e2e8f0; }
.ai-pdf-page         { font-size: .78rem; font-weight: 600; color: var(--ai-slate); }
.ai-pdf-frame        { width: 100%; height: 620px; border: none; border-radius: 0 0 var(--ai-radius) var(--ai-radius); }
@media (max-width: 992px) { .ai-pdf-frame { height: 400px; } }

/* Bottom bar */
.ai-bottom-bar       { background: #fff; border: 1px solid var(--ai-border); border-radius: var(--ai-radius); box-shadow: var(--ai-shadow); padding: 16px 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-top: 20px; }
.ai-save-info        { font-size: .85rem; color: var(--ai-slate); text-align: center; flex: 1; }

/* Stats bar */
.ai-stats-bar        { display: flex; gap: 16px; padding: 14px 20px; border-bottom: 1px solid var(--ai-border); flex-wrap: wrap; }
.ai-stat             { display: flex; flex-direction: column; gap: 2px; }
.ai-stat-label       { font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: #94a3b8; }
.ai-stat-value       { font-size: .95rem; font-weight: 700; color: var(--ai-navy); }
.ai-stat-value.green { color: var(--ai-green); }
.ai-stat-value.amber { color: var(--ai-amber); }
.ai-stat-value.red   { color: var(--ai-red); }

/* Source popover */
.ai-source-popover   { background: var(--ai-navy); color: #fff; font-size: .77rem; border-radius: 8px; padding: 10px 14px; max-width: 260px; line-height: 1.5; }

/* Success screen */
.ai-success-wrap     { max-width: 480px; margin: 0 auto; text-align: center; padding: 60px 20px; }
.ai-success-icon     { width: 72px; height: 72px; background: var(--ai-green-lt); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; }
.ai-success-icon i   { font-size: 2rem; color: var(--ai-green); }

/* Error screen */
.ai-error-wrap       { max-width: 480px; margin: 0 auto; text-align: center; padding: 60px 20px; }
.ai-error-icon       { width: 72px; height: 72px; background: var(--ai-red-lt); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; }

/* Dark mode */
html[data-theme="dark"] .ai-page-wrap,
html[data-theme="dark"] .ai-upload-card,
html[data-theme="dark"] .ai-processing-card,
html[data-theme="dark"] .ai-form-panel,
html[data-theme="dark"] .ai-pdf-panel,
html[data-theme="dark"] .ai-bottom-bar,
html[data-theme="dark"] .ai-page-header,
html[data-theme="dark"] .ai-steps      { background: #1e293b !important; border-color: #334155 !important; }
html[data-theme="dark"] .ai-drop-zone  { background: #0f172a; border-color: #475569; }
html[data-theme="dark"] .ai-page-title,
html[data-theme="dark"] .ai-form-header-title,
html[data-theme="dark"] .ai-step.active,
html[data-theme="dark"] .ai-stat-value { color: #f1f5f9 !important; }
html[data-theme="dark"] .ai-page-sub,
html[data-theme="dark"] .ai-drop-sub,
html[data-theme="dark"] .ai-file-size,
html[data-theme="dark"] .ai-stage-item { color: #94a3b8; }
html[data-theme="dark"] .ai-form-panel .form-control { background: #0f172a !important; border-color: #334155 !important; color: #f1f5f9 !important; }
html[data-theme="dark"] .ai-form-panel .select2-container .select2-selection--single { background: #0f172a !important; border-color: #334155 !important; }
html[data-theme="dark"] .ai-form-panel .select2-container .select2-selection--single .select2-selection__rendered { color: #f1f5f9 !important; }
html[data-theme="dark"] .ai-filled { background: #1e3a5f !important; border-color: #3b82f6 !important; }
html[data-theme="dark"] .ai-file-item { background: #0f172a; border-color: #334155; }
html[data-theme="dark"] .ai-section-title { border-color: #334155; }
html[data-theme="dark"] .ai-pdf-btn { background: #334155; border-color: #475569; color: #f1f5f9; }
html[data-theme="dark"] .ai-stats-bar { border-color: #334155; }
</style>

<div class="ai-page-wrap">

    {{-- ── PAGE HEADER ──────────────────────────────────────────────────── --}}
    <div class="ai-page-header">
        <div class="ai-header-top">
            <div class="ai-badge-label"><i class="fas fa-magic"></i> Fablead AI</div>
            <div class="ai-header-actions">
                <button type="button" class="btn btn-ai-outline" id="aiLayoutToggle" hidden
                        aria-controls="aiReviewLayout" aria-pressed="false">
                    <i class="bi bi-layout-text-window me-1" aria-hidden="true"></i>
                    <span>Policy Form</span>
                </button>
                @if(!$renewalPolicy && (auth()->user()->isAdmin() || auth()->user()->hasMatrixPermission('edit_policies')))
                    <a class="btn btn-ai-renew" href="{{ route('fablead.ai.renewal.choose') }}">
                        <i class="bi bi-arrow-repeat" aria-hidden="true"></i> Renew an existing policy with AI
                    </a>
                @endif
                <a href="{{ route('policies.legacy.index') }}" class="btn-ai-outline btn d-flex align-items-center gap-2">
                    <i class="fas fa-arrow-left" aria-hidden="true"></i> Back to Policies
                </a>
            </div>
        </div>
            <div>
                <h1 class="ai-page-title mb-1">Upload policy documents. Fablead AI does the rest.</h1>
                <p class="ai-page-sub mb-0">Extract policy information automatically, review the results, and save verified data to your insurance CRM.</p>
            </div>
    </div>

    {{-- ── STEP TRACKER ─────────────────────────────────────────────────── --}}
    <div class="ai-steps" id="ai_steps">
        <div class="ai-step active" id="step_upload">
            <div class="ai-step-dot">1</div><span>Upload</span>
        </div>
        <div class="ai-step-line" id="line_1"></div>
        <div class="ai-step" id="step_extract">
            <div class="ai-step-dot">2</div><span>Extract</span>
        </div>
        <div class="ai-step-line" id="line_2"></div>
        <div class="ai-step" id="step_review">
            <div class="ai-step-dot">3</div><span>Review</span>
        </div>
        <div class="ai-step-line" id="line_3"></div>
        <div class="ai-step" id="step_save">
            <div class="ai-step-dot">4</div><span>Save</span>
        </div>
    </div>

    <div class="ai-content">

        {{-- ═══ STATE 1: UPLOAD ═══════════════════════════════════════════════ --}}
        <div id="view_upload">
            <div class="ai-upload-card">
                <div class="ai-upload-heading text-center">
                    <span class="ai-upload-kicker"><i class="bi bi-stars me-1" aria-hidden="true"></i>SMART POLICY IMPORT</span>
                    <h5 class="fw-bold" style="color:var(--ai-navy)">Upload a policy document</h5>
                    <p class="ai-review-notice mb-2" role="note">
                        <i class="fas fa-exclamation-triangle me-1"></i>
                        Please review all PDF-parsed details before saving the policy.
                    </p>
                    <p class="ai-page-sub">PDF only — Health, Motor, Fire, Burglary, Marine and more</p>
                </div>

                <div class="ai-drop-zone" id="drop_zone">
                    <div class="ai-drop-icon"><i class="bi bi-cloud-arrow-up" aria-hidden="true"></i></div>
                    <div class="ai-drop-title">Drag &amp; drop your PDF here</div>
                    <div class="ai-drop-sub mb-3">or click to browse</div>
                    <label for="pdf_file_input" class="btn-ai-outline btn" style="cursor:pointer;">
                        <i class="fas fa-folder-open me-2"></i> Browse File
                    </label>
                    <input type="file" id="pdf_file_input" accept=".pdf" multiple style="display:none">
                    <div class="ai-drop-sub mt-3" style="font-size:.75rem">Max 20 MB per file &bull; PDF format only</div>
                </div>

                <div class="ai-file-list" id="file_list" style="display:none"></div>

                <div class="p-4 pt-0 text-center" id="upload_actions" style="display:none">
                    <button class="btn-ai-primary btn w-100 py-3" id="btn_analyze" style="font-size:1rem">
                        <i class="fas fa-magic me-2"></i> Analyze with Fablead AI
                    </button>
                </div>
            </div>
        </div>

        {{-- ═══ STATE 2: PROCESSING ════════════════════════════════════════════ --}}
        <div id="view_processing" style="display:none">
            <div class="ai-processing-card">
                <div class="ai-spinner"></div>
                <h5 class="fw-bold mb-2" style="color:var(--ai-navy)">Fablead AI is analyzing your policy</h5>
                <p class="ai-page-sub mb-0">Please wait — reading and extracting document data…</p>
                <p class="ai-page-sub mt-1" id="processing_filename" style="font-weight:600"></p>

                <div class="ai-stage-list">
                    <div class="ai-stage-item active" id="stage_1"><span class="ai-stage-dot"></span> Reading document</div>
                    <div class="ai-stage-item" id="stage_2"><span class="ai-stage-dot"></span> Detecting insurance company</div>
                    <div class="ai-stage-item" id="stage_3"><span class="ai-stage-dot"></span> Identifying policy type</div>
                    <div class="ai-stage-item" id="stage_4"><span class="ai-stage-dot"></span> Extracting policy details</div>
                    <div class="ai-stage-item" id="stage_5"><span class="ai-stage-dot"></span> Validating information</div>
                    <div class="ai-stage-item" id="stage_6"><span class="ai-stage-dot"></span> Preparing review</div>
                </div>
                <div class="ai-progress-bar"><div class="ai-progress-fill"></div></div>
            </div>
        </div>

        {{-- ═══ STATE 3: REVIEW ════════════════════════════════════════════════ --}}
        <div id="view_review" style="display:none">

            {{-- Sub-header --}}
            <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
                <div>
                    <h5 class="fw-bold mb-0" style="color:var(--ai-navy)">Review extracted data</h5>
                    <p class="ai-page-sub mb-0">Correct any mistakes then save. Skip files you don't want to import.</p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <span class="ai-badge-label"><i class="fas fa-check-circle"></i> Fablead AI Extracted</span>
                    <span class="ai-conf-badge ai-conf-high" id="overall_conf_badge">96% confidence</span>
                </div>
            </div>

            {{-- Stats bar --}}
            <div class="ai-form-panel mb-3">
                <div class="ai-stats-bar">
                    @if($isVisible('policy_type_id'))
                    <div class="ai-stat"><div class="ai-stat-label">Policy Type</div><div class="ai-stat-value" id="stat_type">—</div></div>
                    @endif
                    @if($isVisible('company_id'))
                    <div class="ai-stat"><div class="ai-stat-label">Insurance Co.</div><div class="ai-stat-value" id="stat_company">—</div></div>
                    @endif
                    <div class="ai-stat"><div class="ai-stat-label">Fields Extracted</div><div class="ai-stat-value green" id="stat_extracted">0</div></div>
                    <div class="ai-stat"><div class="ai-stat-label">High Confidence</div><div class="ai-stat-value green" id="stat_high">0</div></div>
                    <div class="ai-stat"><div class="ai-stat-label">Needs Review</div><div class="ai-stat-value amber" id="stat_mid">0</div></div>
                    <div class="ai-stat"><div class="ai-stat-label">Missing</div><div class="ai-stat-value red" id="stat_missing">0</div></div>
                    @if($isVisible('total_premium'))
                    <div class="ai-stat"><div class="ai-stat-label">Total Premium</div><div class="ai-stat-value" id="stat_premium">—</div></div>
                    @endif
                </div>
            </div>

            <div class="ai-review-wrap" id="aiReviewLayout">

                {{-- ── LEFT: CRM FORM ──────────────────────────────────────── --}}
                <div class="ai-form-panel">
                    <div class="ai-form-header">
                        <div class="ai-form-header-title"><i class="fas fa-clipboard-list me-2" style="color:var(--ai-brown)"></i> AI Extracted Data</div>
                        <div class="d-flex gap-2"><a id="aiViewJson" class="btn btn-sm btn-outline-secondary" target="_blank" rel="noopener" hidden>View JSON</a><a id="aiDownloadJson" class="btn btn-sm btn-outline-secondary" hidden>Download JSON</a></div>
                    </div>

                    <form id="policy_ai_form" data-quick-add-url="{{ url('fablead-ai/quick-add') }}" data-imd-url="{{ url('api/masters/imd-companies') }}">
                        @if($renewalPolicy)
                        <div class="ai-renewal-review p-3 m-3 border rounded-3 bg-light">
                            <h3 class="h6 fw-bold">Renewal of {{ $renewalPolicy->policy_number_no ?: $renewalPolicy->policy_number }}</h3>
                            <p class="small text-muted">Existing holder: <strong>{{ $renewalPolicy->holder?->name }}</strong>. A new linked term will be created; previous details remain unchanged.</p>
                            <label class="small form-label" for="renewalHolderName">Policyholder name on renewed PDF</label><input class="form-control" id="renewalHolderName" name="renewal_holder_name" required>
                            <div id="aiRenewalComparison" class="mt-3 small" aria-live="polite"></div>
                        </div>
                        @endif
                        <div id="aiExtractionNotice" class="alert alert-warning small mx-3 mt-3" hidden role="status"></div>
                        @csrf
                        <input type="hidden" name="base_url" id="base_url" value="<?= base_url(); ?>">
                        <input type="hidden" name="upload_id" id="upload_id_input">

                        <div class="ai-form-body">

                            {{-- SARVAA AI VALIDATION ALERT --}}
                            <div id="ai_validation_alert" class="alert mb-4" style="display:none; background-color: #fff1f2; border: 1px solid #fecdd3; border-radius: 8px;">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-magic" style="color: #e11d48; margin-right: 8px;"></i>
                                    <strong style="color: #be123c;" id="ai_validation_title">FableadAI flagged fields for your review</strong>
                                </div>
                                <p style="color: #be123c; font-size: 0.9rem; margin-bottom: 8px;">Fields highlighted in red below need your attention:</p>
                                <ul id="ai_validation_list" style="color: #be123c; font-size: 0.85rem; padding-left: 20px; margin-bottom: 0;">
                                    <!-- Errors injected via JS -->
                                </ul>
                            </div>

                            @include('crm.policy.ai-policy-fields')
                            {{-- POLICY DETAILS --}}
                            <div class="ai-section-title">Policy Details</div>
                            <div class="row g-3">

                                @if($isVisible('staff_id'))
                                <div class="col-md-6">
                                    <?php $s = session(); ?>
                                    <div class="ai-field-wrap">
                                        <div class="ai-field-label">SELF / SUB AGENT</div>
                                        <select class="form-control select2-ai" name="staff_id" id="staff_id">
                                            <option value="">-- Select Staff --</option>
                                            <?php foreach ($staffs as $staff): ?>
                                                <option value="<?= $staff['id'] ?>" <?= $staff['id'] == Auth::id() ? 'selected' : '' ?>><?= $staff['name'] ?? 'Unknown' ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                @endif

                                <div class="col-md-6">
                                    <div class="ai-field-wrap">
                                        <div class="ai-field-label">POLICY NUMBER <span class="text-danger">*</span></div>
                                        <input type="text" class="form-control" name="policy_number" id="policy_number" placeholder="Extracted from PDF" required>
                                    </div>
                                </div>

                                @if($isVisible('family_group_id'))
                                <div class="col-md-6">
                                    <div class="ai-field-wrap">
                                        <div class="ai-field-label">FAMILY GROUP <span class="text-muted">(Optional)</span></div>
                                        <select class="form-control select2-ai" name="family_group_id" id="family_group_id">
                                            <option value="">-- Select Family Group --</option>
                                            <?php foreach ($familyGroups as $fg): ?>
                                                <option value="<?= $fg['id'] ?>"><?= $fg['group_name'] ?? 'Unnamed' ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                @endif

                                <div class="col-md-6">
                                    <div class="ai-field-wrap">
                                        <div class="ai-field-label">POLICY HOLDER NAME <span class="text-danger">*</span></div>
                                        <select class="form-control select2-ai" name="user_id" id="user_id" aria-describedby="holderMatchNotice" required>
                                            <option value="">-- Select Holder --</option>
                                            <?php foreach ($customers as $c): ?>
                                                <option value="<?= $c['id'] ?>">{{ $c['name'] }} - #{{ $c['id'] }}</option>
                                            <?php endforeach; ?>
                                        </select>
                                        <div id="holderMatchNotice" class="small text-warning-emphasis mt-1" role="status" hidden></div>
                                    </div>
                                </div>
                                @if($isVisible('customer_email'))
                                <div class="col-md-6">
                                    <div class="ai-field-wrap">
                                        <div class="ai-field-label">CUSTOMER EMAIL <span class="ai-conf-badge ai-conf-none" id="conf_customer_email"></span></div>
                                        <input type="email" class="form-control" name="customer_email" id="customer_email">
                                    </div>
                                </div>
                                @endif
                                @if($isVisible('customer_phone'))
                                <div class="col-md-6">
                                    <div class="ai-field-wrap">
                                        <div class="ai-field-label">CUSTOMER PHONE <span class="ai-conf-badge ai-conf-none" id="conf_customer_phone"></span></div>
                                        <input type="text" class="form-control" name="customer_phone" id="customer_phone">
                                    </div>
                                </div>
                                @endif
                                @if($isVisible('customer_address'))
                                <div class="col-md-12">
                                    <div class="ai-field-wrap">
                                        <div class="ai-field-label">ADDRESS <span class="ai-conf-badge ai-conf-none" id="conf_customer_address"></span></div>
                                        <input type="text" class="form-control" name="customer_address" id="customer_address">
                                    </div>
                                </div>
                                @endif

                                @if($isVisible('policy_type_id'))
                                <div class="col-md-6">
                                    <div class="ai-field-wrap" id="wrap_policy_type_id">
                                        <div class="ai-field-label">POLICY TYPE <span class="text-danger">*</span> <span class="ai-conf-badge ai-conf-none" id="conf_policy_type"></span></div>
                                        <select class="form-control select2-ai" name="policy_type_id" id="policy_type_id" required>
                                            <option value="">-- Select Policy Type --</option>
                                            <?php foreach ($policyTypes as $pt): ?>
                                                <option value="<?= $pt['id'] ?>"><?= $pt['name'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                @endif

                                @if($isVisible('sub_type_id'))
                                <div class="col-md-6">
                                    <div class="ai-field-wrap">
                                        <div class="ai-field-label">POLICY SUB TYPE <span class="text-muted">(Optional)</span></div>
                                        <select class="form-control select2-ai" name="sub_type_id" id="sub_type_id">
                                            <option value="">-- Select Sub Type --</option>
                                            <?php foreach ($subTypes as $st): ?>
                                                <option value="<?= $st['id'] ?>"><?= $st['name'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                @endif

                                @if($isVisible('product_name'))
                                <div class="col-md-6">
                                    <div class="ai-field-wrap">
                                        <div class="ai-field-label">PRODUCT NAME <span class="ai-conf-badge ai-conf-none" id="conf_product_name"></span></div>
                                        <input type="text" class="form-control" name="product_name" id="product_name">
                                    </div>
                                </div>
                                @endif

                                @if($isVisible('reference'))
                                <div class="col-md-6">
                                    <div class="ai-field-wrap">
                                        <div class="ai-field-label">REFERENCE <span class="ai-conf-badge ai-conf-none" id="conf_reference"></span></div>
                                        <input type="text" class="form-control" name="reference" id="reference" placeholder="Who referred this — pick or type">
                                    </div>
                                </div>
                                @endif

                                @if($isVisible('business_type'))
                                <div class="col-md-6">
                                    <div class="ai-field-wrap">
                                        <div class="ai-field-label">BUSINESS <span class="ai-conf-badge ai-conf-none" id="conf_business_type"></span></div>
                                        <select class="form-control select2-ai" name="business_type" id="business_type">
                                            <option value="">Auto-detect</option>
                                            <option value="New">New</option>
                                            <option value="Renewal">Renewal</option>
                                            <option value="Rollover">Rollover</option>
                                            <option value="Endorsement">Endorsement</option>
                                        </select>
                                    </div>
                                </div>
                                @endif

                                @if($isVisible('commission_percentage'))
                                <div class="col-md-6">
                                    <div class="ai-field-wrap">
                                        <div class="ai-field-label">COMMISSION (%) <span class="ai-conf-badge ai-conf-none" id="conf_commission_percentage"></span></div>
                                        <input type="number" step="0.01" class="form-control" name="commission_percentage" id="commission_percentage" placeholder="e.g. 10">
                                    </div>
                                </div>
                                @endif

                                @if($isVisible('segment_id'))
                                <div class="col-md-6">
                                    <div class="ai-field-wrap">
                                        <div class="ai-field-label">SEGMENT</div>
                                        <select class="form-control select2-ai" name="segment_id" id="segment_id">
                                            <option value="">-- Select Segment --</option>
                                            <?php foreach ($segments as $seg): ?>
                                                <option value="<?= $seg['id'] ?>"><?= $seg['name'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                @endif

                                @if($isVisible('company_id'))
                                <div class="col-md-6">
                                    <div class="ai-field-wrap" id="wrap_company_id">
                                        <div class="ai-field-label">INSURANCE COMPANY <span class="text-danger">*</span> <span class="ai-conf-badge ai-conf-none" id="conf_company"></span></div>
                                        <select class="form-control select2-ai" name="company_id" id="company_id" required>
                                            <option value="">-- Select Company --</option>
                                            <?php foreach ($companies as $c): ?>
                                                <option value="<?= $c['id'] ?>" data-commission="{{ $c['commission'] ?? '' }}">{{ $c['name'] }}</option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                @endif

                                @if($isVisible('imd_company_id'))
                                <div class="col-md-6">
                                    @php
                                        $imdCompanies = \App\Models\ImdCompany::where('status', 1)->orderBy('imd')->get();
                                    @endphp
                                    <div class="ai-field-wrap" id="wrap_imd_company_id">
                                        <div class="ai-field-label">COMPANIES (IMD)</div>
                                        <select class="form-control select2-ai" name="imd_company_id" id="imd_company_id">
                                            <option value="">-- Select IMD --</option>
                                            @foreach($imdCompanies as $imdComp)
                                                <option value="{{ $imdComp->id }}">{{ $imdComp->imd }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                @endif

                                @if($isVisible('branch_id'))
                                <div class="col-md-6">
                                    <div class="ai-field-wrap">
                                        <div class="ai-field-label">BRANCH</div>
                                        <select class="form-control select2-ai" name="branch_id" id="branch_id">
                                            <option value="">-- Select Branch --</option>
                                            <?php foreach ($branches as $b): ?>
                                                <option value="<?= $b['id'] ?>"><?= $b['name'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                @endif

                            </div>

                            {{-- BROKER / AGENT DETAILS --}}
                            <div class="ai-section-title mt-4">Broker / Agent Details</div>
                            <div class="row g-3">
                                @if($isVisible('broker_id'))
                                <div class="col-md-12">
                                    <div class="ai-field-wrap">
                                        <div class="ai-field-label">MAP TO A SAVED BROKER</div>
                                        <select class="form-control select2-ai" name="broker_id" id="broker_id">
                                            <option value="">-- Select Broker --</option>
                                            <?php foreach ($brokers as $br): ?>
                                                <option value="<?= $br['id'] ?>"><?= $br['broker_name'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                @endif
                                @if($isVisible('agent_name'))
                                <div class="col-md-6">
                                    <div class="ai-field-wrap">
                                        <div class="ai-field-label">BROKER / AGENT NAME <span class="ai-conf-badge ai-conf-none" id="conf_broker_name"></span></div>
                                        <input type="text" class="form-control" name="agent_name" id="agent_name">
                                        <select id="aiAgentNames" multiple class="form-control" aria-label="Agent">
                                            @foreach($profileAgents as $agent)
                                                <option value="{{ $agent }}">{{ $agent }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                @endif
                                @if($isVisible('agent_code'))
                                <div class="col-md-6">
                                    <div class="ai-field-wrap">
                                        <div class="ai-field-label">AGENT CODE <span class="ai-conf-badge ai-conf-none" id="conf_agent_code"></span></div>
                                        <input type="text" class="form-control" name="agent_code" id="agent_code">
                                    </div>
                                </div>
                                @endif
                                @if($isVisible('agent_id'))
                                <div class="col-md-6">
                                    <div class="ai-field-wrap">
                                        <div class="ai-field-label">AGENT ID <span class="ai-conf-badge ai-conf-none" id="conf_agent_id"></span></div>
                                        <input type="text" class="form-control" name="agent_id" id="agent_id">
                                    </div>
                                </div>
                                @endif
                                @if($isVisible('broker_contact'))
                                <div class="col-md-6">
                                    <div class="ai-field-wrap">
                                        <div class="ai-field-label">BROKER CONTACT <span class="ai-conf-badge ai-conf-none" id="conf_broker_contact"></span></div>
                                        <input type="text" class="form-control" name="broker_contact" id="broker_contact">
                                    </div>
                                </div>
                                @endif
                                @if($isVisible('insurer_claim_email'))
                                <div class="col-md-12">
                                    <div class="ai-field-wrap">
                                        <div class="ai-field-label">INSURER CLAIM EMAIL <span class="ai-conf-badge ai-conf-none" id="conf_insurer_claim_email"></span></div>
                                        <input type="email" class="form-control" name="insurer_claim_email" id="insurer_claim_email">
                                    </div>
                                </div>
                                @endif
                            </div>

                            {{-- POLICY DATES --}}
                            <div class="ai-section-title">Policy Dates</div>
                            <div class="row g-3">
                                @if($isVisible('start_date'))
                                <div class="col-md-6">
                                    <div class="ai-field-wrap" id="wrap_start_date">
                                        <div class="ai-field-label">START DATE <span class="ai-conf-badge ai-conf-none" id="conf_start_date"></span></div>
                                        <input type="date" class="form-control" name="start_date" id="start_date">
                                    </div>
                                </div>
                                @endif
                                @if($isVisible('end_date'))
                                <div class="col-md-6">
                                    <div class="ai-field-wrap" id="wrap_end_date">
                                        <div class="ai-field-label">END DATE <span class="ai-conf-badge ai-conf-none" id="conf_end_date"></span></div>
                                        <input type="date" class="form-control" name="end_date" id="end_date">
                                    </div>
                                </div>
                                @endif
                            </div>

                            {{-- VEHICLE DETAILS --}}
                            <div id="vehicle_section" style="display:none">
                                <div class="ai-section-title">Vehicle Details</div>
                                <div class="row g-3">
                                    @if($isVisible('vehicle_reg_no'))
                                    <div class="col-md-6">
                                        <div class="ai-field-wrap" id="wrap_vehicle_reg_no">
                                            <div class="ai-field-label">REGISTRATION NUMBER <span class="text-danger">*</span> <span class="ai-conf-badge ai-conf-none" id="conf_vehicle_reg_no"></span></div>
                                            <input type="text" class="form-control" name="vehicle_reg_no" id="vehicle_reg_no">
                                        </div>
                                    </div>
                                    @endif
                                    @if($isVisible('chassis_no'))
                                    <div class="col-md-6">
                                        <div class="ai-field-wrap" id="wrap_chassis_no">
                                            <div class="ai-field-label">CHASSIS NUMBER <span class="text-danger">*</span> <span class="ai-conf-badge ai-conf-none" id="conf_chassis_no"></span></div>
                                            <input type="text" class="form-control" name="chassis_no" id="chassis_no">
                                        </div>
                                    </div>
                                    @endif
                                    
                                    @if($isVisible('engine_no'))
                                    <div class="col-md-6">
                                        <div class="ai-field-wrap" id="wrap_engine_no">
                                            <div class="ai-field-label">ENGINE NUMBER <span class="ai-conf-badge ai-conf-none" id="conf_engine_no"></span></div>
                                            <input type="text" class="form-control" name="engine_no" id="engine_no">
                                        </div>
                                    </div>
                                    @endif
                                    @if($isVisible('vehicle_make'))
                                    <div class="col-md-6">
                                        <div class="ai-field-wrap" id="wrap_vehicle_make">
                                            <div class="ai-field-label">MAKE <span class="ai-conf-badge ai-conf-none" id="conf_vehicle_make"></span></div>
                                            <input type="text" class="form-control" name="vehicle_make" id="vehicle_make">
                                        </div>
                                    </div>
                                    @endif
                                    
                                    @if($isVisible('vehicle_model'))
                                    <div class="col-md-6">
                                        <div class="ai-field-wrap" id="wrap_vehicle_model">
                                            <div class="ai-field-label">MODEL <span class="ai-conf-badge ai-conf-none" id="conf_vehicle_model"></span></div>
                                            <input type="text" class="form-control" name="vehicle_model" id="vehicle_model">
                                        </div>
                                    </div>
                                    @endif
                                    @if($isVisible('variant'))
                                    <div class="col-md-6">
                                        <div class="ai-field-wrap" id="wrap_variant">
                                            <div class="ai-field-label">VARIANT <span class="ai-conf-badge ai-conf-none" id="conf_variant"></span></div>
                                            <input type="text" class="form-control" name="variant" id="variant">
                                        </div>
                                    </div>
                                    @endif

                                    @if($isVisible('year_of_manufacture'))
                                    <div class="col-md-6">
                                        <div class="ai-field-wrap" id="wrap_year_of_manufacture">
                                            <div class="ai-field-label">YEAR OF MANUFACTURE <span class="ai-conf-badge ai-conf-none" id="conf_year_of_manufacture"></span></div>
                                            <input type="number" class="form-control" name="year_of_manufacture" id="year_of_manufacture">
                                        </div>
                                    </div>
                                    @endif
                                    @if($isVisible('fuel_type'))
                                    <div class="col-md-6">
                                        <div class="ai-field-wrap" id="wrap_fuel_type">
                                            <div class="ai-field-label">FUEL TYPE <span class="ai-conf-badge ai-conf-none" id="conf_fuel_type"></span></div>
                                            <select class="form-control" name="fuel_type" id="fuel_type">
                                                <option value="">-- Select --</option>
                                                <option>Petrol</option><option>Diesel</option>
                                                <option>Electric</option><option>CNG</option>
                                                <option>Hybrid</option>
                                            </select>
                                        </div>
                                    </div>
                                    @endif

                                    @if($isVisible('vehicle_class'))
                                    <div class="col-md-6">
                                        <div class="ai-field-wrap" id="wrap_vehicle_class">
                                            <div class="ai-field-label">VEHICLE CLASS <span class="ai-conf-badge ai-conf-none" id="conf_vehicle_class"></span></div>
                                            <input type="text" class="form-control" name="vehicle_class" id="vehicle_class" placeholder="Enter vehicle class">
                                        </div>
                                    </div>
                                    @endif
                                    @if($isVisible('seating_capacity'))
                                    <div class="col-md-6">
                                        <div class="ai-field-wrap" id="wrap_seating_capacity">
                                            <div class="ai-field-label">SEATING CAPACITY <span class="ai-conf-badge ai-conf-none" id="conf_seating_capacity"></span></div>
                                            <input type="number" class="form-control" name="seating_capacity" id="seating_capacity">
                                        </div>
                                    </div>
                                    @endif
                                    
                                    @if($isVisible('vehicle_color'))
                                    <div class="col-md-6">
                                        <div class="ai-field-wrap" id="wrap_vehicle_color">
                                            <div class="ai-field-label">COLOR <span class="ai-conf-badge ai-conf-none" id="conf_vehicle_color"></span></div>
                                            <input type="text" class="form-control" name="vehicle_color" id="vehicle_color" placeholder="Enter color">
                                        </div>
                                    </div>
                                    @endif
                                </div>

                                <div class="ai-section-title mt-4">Coverage Details</div>
                                <div class="row g-3">
                                    @if($isVisible('vehicle_idv'))
                                    <div class="col-md-6">
                                        <div class="ai-field-wrap" id="wrap_vehicle_idv">
                                            <div class="ai-field-label">IDV (INSURED DECLARED VALUE ₹) <span class="ai-conf-badge ai-conf-none" id="conf_vehicle_idv"></span></div>
                                            <input type="number" step="0.01" class="form-control" name="vehicle_idv" id="vehicle_idv">
                                        </div>
                                    </div>
                                    @endif
                                    @if($isVisible('ncb'))
                                    <div class="col-md-6">
                                        <div class="ai-field-wrap" id="wrap_ncb">
                                            <div class="ai-field-label">NCB % <span class="ai-conf-badge ai-conf-none" id="conf_ncb"></span></div>
                                            <input type="text" class="form-control" name="ncb" id="ncb">
                                        </div>
                                    </div>
                                    @endif
                                    @if($isVisible('coverage_type'))
                                    <div class="col-md-6">
                                        <div class="ai-field-wrap" id="wrap_coverage_type">
                                            <div class="ai-field-label">COVERAGE TYPE <span class="ai-conf-badge ai-conf-none" id="conf_coverage_type"></span></div>
                                            <select class="form-control" name="coverage_type" id="coverage_type">
                                                <option value="">-- Select --</option>
                                                <option value="Comprehensive">Comprehensive</option>
                                                <option value="Third Party">Third Party</option>
                                                <option value="Own Damage">Own Damage</option>
                                            </select>
                                        </div>
                                    </div>
                                    @endif
                                    @if($isVisible('tp_end_date'))
                                    <div class="col-md-6">
                                        <div class="ai-field-wrap" id="wrap_tp_end_date">
                                            <div class="ai-field-label">TP END DATE <span class="ai-conf-badge ai-conf-none" id="conf_tp_end_date"></span></div>
                                            <input type="date" class="form-control" name="tp_end_date" id="tp_end_date">
                                        </div>
                                    </div>
                                    @endif
                                </div>

                                <div class="ai-section-title mt-4">Hypothecation (If Financed)</div>
                                <div class="row g-3">
                                    @if($isVisible('financier_name'))
                                    <div class="col-md-6">
                                        <div class="ai-field-wrap" id="wrap_financier_name">
                                            <div class="ai-field-label">FINANCIER NAME <span class="ai-conf-badge ai-conf-none" id="conf_financier_name"></span></div>
                                            <input type="text" class="form-control" name="financier_name" id="financier_name" placeholder="NA">
                                        </div>
                                    </div>
                                    @endif
                                    @if($isVisible('financier_branch'))
                                    <div class="col-md-6">
                                        <div class="ai-field-wrap" id="wrap_financier_branch">
                                            <div class="ai-field-label">BRANCH <span class="ai-conf-badge ai-conf-none" id="conf_financier_branch"></span></div>
                                            <input type="text" class="form-control" name="financier_branch" id="financier_branch" placeholder="Enter branch">
                                        </div>
                                    </div>
                                    @endif
                                    @if($isVisible('agreement_number'))
                                    <div class="col-md-6">
                                        <div class="ai-field-wrap" id="wrap_agreement_number">
                                            <div class="ai-field-label">AGREEMENT NUMBER <span class="ai-conf-badge ai-conf-none" id="conf_agreement_number"></span></div>
                                            <input type="text" class="form-control" name="agreement_number" id="agreement_number" placeholder="Enter agreement number">
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>

                            {{-- HEALTH / POLICY DETAILS --}}
                            <div id="health_section" style="display:none">
                                <div class="ai-section-title">Health / Policy Details</div>
                                <div class="row g-3">
                                    @if($isVisible('sum_assured'))
                                    <div class="col-md-6">
                                        <div class="ai-field-wrap" id="wrap_sum_assured">
                                            <div class="ai-field-label">SUM ASSURED <span class="ai-conf-badge ai-conf-none" id="conf_sum_assured"></span></div>
                                            <input type="number" step="0.01" class="form-control" name="sum_assured" id="sum_assured">
                                        </div>
                                    </div>
                                    @endif
                                    @if($isVisible('waiting_period'))
                                    <div class="col-md-6">
                                        <div class="ai-field-wrap" id="wrap_waiting_period">
                                            <div class="ai-field-label">WAITING PERIOD <span class="ai-conf-badge ai-conf-none" id="conf_waiting_period"></span></div>
                                            <input type="text" class="form-control" name="waiting_period" id="waiting_period">
                                        </div>
                                    </div>
                                    @endif
                                    @if($isVisible('room_rent_limit'))
                                    <div class="col-md-6">
                                        <div class="ai-field-wrap" id="wrap_room_rent_limit">
                                            <div class="ai-field-label">ROOM RENT LIMIT <span class="ai-conf-badge ai-conf-none" id="conf_room_rent_limit"></span></div>
                                            <input type="text" class="form-control" name="room_rent_limit" id="room_rent_limit">
                                        </div>
                                    </div>
                                    @endif
                                    @if($isVisible('deductible'))
                                    <div class="col-md-6">
                                        <div class="ai-field-wrap" id="wrap_deductible">
                                            <div class="ai-field-label">DEDUCTIBLE / CO-PAYMENT <span class="ai-conf-badge ai-conf-none" id="conf_deductible"></span></div>
                                            <input type="text" class="form-control" name="deductible" id="deductible">
                                        </div>
                                    </div>
                                    @endif
                                    @if($isVisible('maturity_date'))
                                    <div class="col-md-6">
                                        <div class="ai-field-wrap" id="wrap_maturity_date">
                                            <div class="ai-field-label">MATURITY DATE <span class="ai-conf-badge ai-conf-none" id="conf_maturity_date"></span></div>
                                            <input type="date" class="form-control" name="maturity_date" id="maturity_date">
                                        </div>
                                    </div>
                                    @endif
                                </div>

                                @if($isVisible('covered_members'))
                                <div class="ai-section-title mt-4 d-flex justify-content-between align-items-center">
                                    <span>Covered Members</span>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="addCoveredMember()">
                                        <i class="fas fa-plus"></i> Add Member
                                    </button>
                                </div>
                                <div id="covered_members_container" class="mb-3">
                                    <!-- Dynamic members added here -->
                                </div>
                                <p class="small text-muted"><i class="bi bi-people me-1" aria-hidden="true"></i>When family members are covered, saving creates or reuses this customer's family group and adds these reviewed members. Existing family details are preserved. For multiple groups, select the correct family group above.</p>
                                <input type="hidden" name="covered_members" id="covered_members_input">
                                @endif
                            </div>

                            {{-- PREMIUM BREAKDOWN --}}
                            <div class="ai-section-title">Premium Breakdown</div>
                            <div class="row g-3 mb-4">
                                @if($isVisible('premium_own_damage'))
                                <div class="col-md-6">
                                    <div class="ai-field-wrap" id="wrap_premium_own_damage">
                                        <div class="ai-field-label">TOTAL OWN DAMAGE (A) <span class="ai-conf-badge ai-conf-none" id="conf_premium_own_damage"></span> <span id="note_premium_own_damage" style="font-size: 11px; float: right; font-weight: normal;"></span></div>
                                        <input type="number" step="0.01" class="form-control" name="premium_own_damage" id="premium_own_damage">
                                    </div>
                                </div>
                                @endif
                                @if($isVisible('premium_liability'))
                                <div class="col-md-6">
                                    <div class="ai-field-wrap" id="wrap_premium_liability">
                                        <div class="ai-field-label">TOTAL LIABILITY (B) <span class="ai-conf-badge ai-conf-none" id="conf_premium_liability"></span> <span id="note_premium_liability" style="font-size: 11px; float: right; font-weight: normal;"></span></div>
                                        <input type="number" step="0.01" class="form-control" name="premium_liability" id="premium_liability">
                                        <a href="#" class="small text-muted text-decoration-none mt-1 d-block" onclick="addCoveredAddon({cover_name: 'PA (Personal Accident) cover'}); return false;">+ Add PA (Personal Accident) cover</a>
                                    </div>
                                </div>
                                @endif
                                @if($isVisible('addons_premium'))
                                <div class="col-md-6">
                                    <div class="ai-field-wrap" id="wrap_addons_premium">
                                        <div class="ai-field-label">ADD-ONS (WITHIN OD) <span class="ai-conf-badge ai-conf-none" id="conf_addons_premium"></span> <span id="note_addons_premium" style="font-size: 11px; float: right; font-weight: normal;"></span></div>
                                        <input type="number" step="0.01" class="form-control" name="addons_premium" id="addons_premium">
                                    </div>
                                </div>
                                @endif
                                @if($isVisible('premium'))
                                <div class="col-md-6">
                                    <div class="ai-field-wrap" id="wrap_net_premium">
                                        <div class="ai-field-label">NET PREMIUM (A + B) <span class="ai-conf-badge ai-conf-none" id="conf_net_premium"></span> <span id="note_net_premium" style="font-size: 11px; float: right; font-weight: normal;"></span></div>
                                        <input type="number" step="0.01" class="form-control" name="net_premium" id="net_premium">
                                    </div>
                                </div>
                                @endif
                                @if($isVisible('tax_amount'))
                                <div class="col-md-6">
                                    <div class="ai-field-wrap" id="wrap_tax_amount">
                                        <div class="ai-field-label">GST / TAX <span class="text-muted">(Optional)</span> <span class="ai-conf-badge ai-conf-none" id="conf_tax_amount"></span> <span id="note_tax_amount" style="font-size: 11px; float: right; font-weight: normal;"></span></div>
                                        <input type="number" step="0.01" min="0" class="form-control" name="tax_amount" id="tax_amount">
                                    </div>
                                </div>
                                @endif
                                @if($isVisible('total_premium'))
                                <div class="col-md-6">
                                    <div class="ai-field-wrap" id="wrap_premium">
                                        <div class="ai-field-label">TOTAL (INCL. GST) <span class="text-danger">*</span> <span class="ai-conf-badge ai-conf-none" id="conf_premium"></span> <span id="note_premium" style="font-size: 11px; float: right; font-weight: normal;"></span></div>
                                        <input type="number" step="0.01" class="form-control" name="premium" id="premium" required>
                                    </div>

                                </div>
                                @endif
                            </div>

                            {{-- ADD-ON COVERS --}}
                            @if($isVisible('addon_covers'))
                            <div id="addon_covers_section" style="display:none">
                                <div class="ai-section-title mt-4 d-flex justify-content-between align-items-center">
                                    <span>Add-on Covers</span>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="addCoveredAddon()">
                                        <i class="fas fa-plus"></i> Add
                                    </button>
                                </div>
                                <div id="addon_covers_container" class="mb-3">
                                    <!-- Dynamic addons added here -->
                                </div>
                                <input type="hidden" name="addon_covers" id="addon_covers_input">
                            </div>
                            @endif

                            {{-- PAYMENT & OTHERS --}}
                            <div class="ai-section-title mt-4">Payment &amp; Others</div>
                            <div class="row g-3">
                                @if($isVisible('payment_mode'))
                                <div class="col-md-4">
                                    <div class="ai-field-wrap" id="wrap_payment_mode">
                                        <div class="ai-field-label">PAYMENT TYPE <span class="ai-conf-badge ai-conf-none" id="conf_payment_mode"></span></div>
                                        <select class="form-control select2-ai" name="payment_mode" id="payment_mode">
                                            <option value="">-- Select --</option>
                                            <option>Cash</option><option>Online</option>
                                            <option>Bank</option><option>Card</option><option>Cheque</option>
                                        </select>
                                    </div>
                                </div>
                                @endif
                                @if($isVisible('payment_date'))
                                <div class="col-md-4">
                                    <div class="ai-field-wrap" id="wrap_payment_date">
                                        <div class="ai-field-label">PAYMENT DATE <span class="ai-conf-badge ai-conf-none" id="conf_payment_date"></span></div>
                                        <input type="date" class="form-control" name="payment_date" id="payment_date">
                                    </div>
                                </div>
                                @endif
                                @if($isVisible('commissionable_on'))
                                <div class="col-md-4">
                                    <div class="ai-field-wrap" id="wrap_commissionable_on">
                                        <div class="ai-field-label">COMMISSIONABLE ON</div>
                                        <select class="form-control select2-ai" name="commissionable_on" id="commissionable_on">
                                            <option value="">-- Select --</option>
                                            <option value="OD">OD (On damage)</option>
                                            <option value="TP">TP (third party)</option>
                                            <option value="Net Amount">Net Amount</option>
                                        </select>
                                    </div>
                                </div>
                                @endif
                            </div>

                            {{-- NOMINEE --}}
                            <div class="ai-section-title">Nominee</div>
                            <div class="row g-3">
                                @if($isVisible('nominee_name'))
                                <div class="col-md-6">
                                    <div class="ai-field-wrap" id="wrap_nominee_name">
                                        <div class="ai-field-label">NOMINEE NAME <span class="ai-conf-badge ai-conf-none" id="conf_nominee_name"></span></div>
                                        <input type="text" class="form-control" name="nominee_name" id="nominee_name">
                                    </div>
                                </div>
                                @endif
                                @if($isVisible('nominee_contact'))
                                <div class="col-md-6">
                                    <div class="ai-field-wrap" id="wrap_nominee_contact">
                                        <div class="ai-field-label">NOMINEE CONTACT <span class="ai-conf-badge ai-conf-none" id="conf_nominee_contact"></span></div>
                                        <input type="text" class="form-control" name="nominee_contact" id="nominee_contact">
                                    </div>
                                </div>
                                @endif
                            </div>

                            @if($isVisible('remarks'))
                            <div class="ai-section-title">Remarks</div>
                            <div class="ai-field-wrap">
                                <textarea class="form-control" name="remarks" id="remarks" rows="2" placeholder="Additional notes or AI remarks…"></textarea>
                            </div>
                            @endif

                        </div>{{-- /form-body --}}
                    </form>
                </div>{{-- /form-panel --}}

                {{-- ── RIGHT: PDF VIEWER ───────────────────────────────────── --}}
                <div class="ai-pdf-panel">
                    <div class="ai-pdf-header">
                        <div class="ai-pdf-header-title"><i class="fas fa-file-pdf" style="color:#dc2626"></i> Original Policy Document</div>
                        <div class="ai-pdf-controls">
                            <span class="ai-pdf-page" id="pdf_page_info">Page 1 / 1</span>
                            <a id="btn_pdf_download" href="#" target="_blank" class="ai-pdf-btn" title="Open in new tab"><i class="fas fa-external-link-alt"></i></a>
                        </div>
                    </div>
                    <iframe id="pdf_preview_frame" class="ai-pdf-frame" title="Policy Document"></iframe>
                </div>{{-- /pdf-panel --}}

            </div>{{-- /review-wrap --}}

            {{-- ── BOTTOM BAR ──────────────────────────────────────────────── --}}
            <div class="ai-bottom-bar" id="bottom_bar">
                <button type="button" class="btn-ai-outline btn" onclick="resetToUpload()">
                    <i class="fas fa-redo me-1"></i> Start Over
                </button>
                <div class="ai-save-info">
                    <i class="fas fa-file-alt me-1"></i> <span id="save_count_label">1 file will be saved</span>
                </div>
                <button type="button" class="btn-ai-save btn" id="btn_save_policy">
                    <i class="fas fa-database me-2"></i> Save to Database
                </button>
            </div>

        </div>{{-- /view_review --}}

        {{-- ═══ STATE 4: SUCCESS ═══════════════════════════════════════════════ --}}
        <div id="view_success" style="display:none">
            <div class="ai-success-wrap">
                <div class="ai-success-icon"><i class="fas fa-check"></i></div>
                <h4 class="fw-bold mb-2" style="color:var(--ai-navy)">Policy successfully saved!</h4>
                <p class="ai-page-sub mb-3">The policy data has been added to your insurance CRM database.</p>
                <div class="bg-white border rounded p-3 text-start mb-4" style="max-width:320px;margin:0 auto">
                    <div class="small text-muted">Policy Number</div>
                    <div class="fw-bold" id="success_policy_number">—</div>
                    @if($isVisible('company_id'))
                    <div class="small text-muted mt-2">Insurance Company</div>
                    <div class="fw-bold" id="success_company">—</div>
                    @endif
                    @if($isVisible('policy_type_id'))
                    <div class="small text-muted mt-2">Policy Type</div>
                    <div class="fw-bold" id="success_type">—</div>
                    @endif
                </div>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a id="aiSuccessJson" class="btn-ai-outline btn" target="_blank" rel="noopener" hidden><i class="bi bi-braces me-1" aria-hidden="true"></i>View extraction JSON</a>
                    <div id="success_family_group" class="w-100 small text-success mb-2" hidden role="status"></div>
                    @if(auth()->user()->isAdmin() || auth()->user()->hasMatrixPermission('view_family_groups'))
                        <a id="btn_view_family_group" href="{{ route('masters.family_groups.index') }}" class="btn-ai-outline btn" style="display:none"><i class="bi bi-people me-2"></i>Family Groups</a>
                    @endif
                    <a id="btn_view_policy" href="#" class="btn-ai-primary btn">
                        <i class="fas fa-eye me-2"></i> View Policy
                    </a>
                    <button type="button" class="btn-ai-outline btn" onclick="resetToUpload()">
                        <i class="fas fa-upload me-2"></i> Upload Another
                    </button>
                </div>
            </div>
        </div>

        {{-- ═══ STATE 5: ERROR ═════════════════════════════════════════════════ --}}
        <div id="view_error" style="display:none">
            <div class="ai-error-wrap">
                <div class="ai-error-icon"><i class="fas fa-exclamation-triangle fa-2x" style="color:var(--ai-red)"></i></div>
                <h5 class="fw-bold mb-2" style="color:var(--ai-navy)" id="error_title">Extraction Failed</h5>
                <p class="ai-page-sub mb-4" id="error_message">An error occurred while analyzing the document.</p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <button type="button" class="btn-ai-primary btn" onclick="resetToUpload()">
                        <i class="fas fa-redo me-2"></i> Try Again
                    </button>
                    <a href="{{ route('policies.legacy.create') }}" class="btn-ai-outline btn">
                        <i class="fas fa-pencil-alt me-2"></i> Add Manually
                    </a>
                </div>
            </div>
        </div>

    </div>{{-- /ai-content --}}
</div>{{-- /ai-page-wrap --}}

{{-- ══════════════════════════════════════════════════════════════════════════ --}}
{{-- SAVE CONFIRMATION MODAL --}}
{{-- ══════════════════════════════════════════════════════════════════════════ --}}
<div class="modal fade" id="confirmSaveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius:12px">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" style="color:var(--ai-navy)">Save extracted policy data?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body py-3">
                <p class="text-muted mb-0">Fablead AI extracted data will be added to your insurance database. Please verify all fields before saving.</p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn-ai-outline btn" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn-ai-save btn" id="btn_confirm_save">
                    <i class="fas fa-database me-2"></i> Save Policy
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Source Popover template --}}
<div id="source_popover_template" style="display:none">
    <div class="ai-source-popover">
        <div style="font-weight:700;margin-bottom:4px">AI Source</div>
        <div style="color:#94a3b8;font-size:.7rem;margin-bottom:4px">Extracted text:</div>
        <div id="popover_source_text" style="font-style:italic;margin-bottom:8px"></div>
        <div style="color:#94a3b8;font-size:.7rem">Confidence: <span id="popover_conf"></span>%</div>
    </div>
</div>

{{-- ══════════════════════════════════════════════════════════════════════════ --}}
{{-- SCRIPTS --}}
{{-- ══════════════════════════════════════════════════════════════════════════ --}}
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
/* ═════════════════════════════════════════════════════════════════
   Fablead AI Frontend Engine
   ═════════════════════════════════════════════════════════════════ */

var AI_UPLOAD_URL   = "{{ route('fablead.ai.upload') }}";
var AI_EXTRACT_URL  = "{{ route('fablead.ai.extract') }}";
var AI_SAVE_URL     = "{{ route('fablead.ai.save') }}";
var AI_PDF_URL      = "{{ route('fablead.ai.pdf') }}";
var CSRF_TOKEN      = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
var BASE_URL        = document.getElementById('base_url').value.replace(/\/+$/, '') + '/';

var selectedFiles   = [];
var currentUploadId = null;
var extractedData   = null;
var currentFileIndex= 0;

// ── Toastr config ──────────────────────────────────────────────────────────
toastr.options = { positionClass: 'toast-top-right', timeOut: 4000, progressBar: true };

// ── Init Select2 ──────────────────────────────────────────────────────────
$(document).ready(function() {
    initAiSelects(document.getElementById('policy_ai_form'));
    syncAgentNames();

    // Family Group is optional and does not control the policy holder.

    // Policy type → Sub types + Segments
    $('#policy_type_id').on('change', function() {
        var ptId = $(this).val();
        var $sub  = $('#sub_type_id');
        var $seg  = $('#segment_id');
        if (!ptId) {
            $sub.html('<option value="">-- Select Sub Type --</option>');
            $seg.html('<option value="">-- Select Segment --</option>');
            return;
        }
        $sub.html('<option value="">Loading…</option>');
        $seg.html('<option value="">Loading…</option>');

        var typeName = $('#policy_type_id option:selected').text().toLowerCase();
        if (typeName.includes('motor') || typeName.includes('vehicle')) {
            $('#vehicle_section').show();
            $('#health_section').hide();
        } else if (typeName.includes('health') || typeName.includes('life') || typeName.includes('fire') || typeName.includes('marine')) {
            $('#vehicle_section').hide();
            $('#health_section').show();
        } else {
            $('#vehicle_section').hide();
            $('#health_section').hide();
        }

        $.get(BASE_URL + 'policy-sub-types/' + ptId, function(data) {
            $sub.html('<option value="">-- Select Sub Type --</option>');
            $.each(data, function(i, s) {
                $sub.append('<option value="' + s.id + '">' + s.name + '</option>');
            });
            $sub.trigger('change.select2');
        });
        $.get(BASE_URL + 'segments-by-type/' + ptId, function(data) {
            $seg.html('<option value="">-- Select Segment --</option>');
            $.each(data, function(i, s) {
                $seg.append('<option value="' + s.id + '">' + s.name + '</option>');
            });
            $seg.trigger('change.select2');
        });
    });

    // Company → Branches
    $('#company_id').on('change', function() {
        var cId = $(this).val();
        var $br = $('#branch_id');
        if (!cId) { $br.html('<option value="">-- Select Branch --</option>'); return; }
        $br.html('<option value="">Loading…</option>');
        $.get(BASE_URL.replace(/\/+$/, '') + '/get-branches/' + cId, function(data) {
            $br.html('<option value="">-- Select Branch --</option>');
            $.each(data, function(i, b) {
                $br.append('<option value="' + b.id + '">' + b.name + '</option>');
            });
            $br.trigger('change.select2');
        }).fail(function() {
            $br.html('<option value="">-- Select Branch --</option>');
        });
    });

    // Auto-calculate total premium if manually editing
    function recalcTotal() {
        var p = parseFloat($('#premium').val()) || 0;
        $('#amount').val(p.toFixed(2));
    }
    $('#premium').on('input', recalcTotal);
});

// ── Drag & Drop ────────────────────────────────────────────────────────────
var dropZone = document.getElementById('drop_zone');
dropZone.addEventListener('click', function() { document.getElementById('pdf_file_input').click(); });
dropZone.addEventListener('dragover', function(e) { e.preventDefault(); dropZone.classList.add('drag-over'); });
dropZone.addEventListener('dragleave', function() { dropZone.classList.remove('drag-over'); });
dropZone.addEventListener('drop', function(e) {
    e.preventDefault();
    dropZone.classList.remove('drag-over');
    handleFiles(Array.from(e.dataTransfer.files));
});
document.getElementById('pdf_file_input').addEventListener('change', function() {
    handleFiles(Array.from(this.files));
});

function handleFiles(files) {
    var valid = files.filter(f => f.type === 'application/pdf' && f.size <= 20971520);
    if (!valid.length) { toastr.error('Please upload valid PDF files (max 20MB each).'); return; }
    selectedFiles = valid;
    renderFileList();
}

function renderFileList() {
    var list = document.getElementById('file_list');
    list.innerHTML = '';
    selectedFiles.forEach(function(f, i) {
        list.innerHTML += '<div class="ai-file-item">' +
            '<div class="ai-file-icon"><i class="fas fa-file-pdf"></i></div>' +
            '<div class="ai-file-meta">' +
                '<div class="ai-file-name">' + f.name + '</div>' +
                '<div class="ai-file-size">' + (f.size/1024/1024).toFixed(2) + ' MB</div>' +
            '</div>' +
            '<div class="ai-file-status">Ready for AI extraction</div>' +
        '</div>';
    });
    list.style.display = 'block';
    document.getElementById('upload_actions').style.display = 'block';
}

// ── ANALYZE BUTTON ─────────────────────────────────────────────────────────
document.getElementById('btn_analyze').addEventListener('click', function() {
    if (!selectedFiles.length) { toastr.warning('Please select a PDF first.'); return; }
    currentFileIndex = 0;
    processNextFile();
});

function processNextFile() {
    if (currentFileIndex >= selectedFiles.length) return;
    var file = selectedFiles[currentFileIndex];
    document.getElementById('processing_filename').textContent = file.name;

    showState('processing');
    animateStages();

    // Step 1: Upload
    var fd = new FormData();
    fd.append('pdf', file);
    fd.append('_token', CSRF_TOKEN);
    @if($renewalPolicy) fd.append('renewal_policy_id', @json($renewalPolicy->id)); @endif

    fetch(AI_UPLOAD_URL, { method: 'POST', body: fd })
        .then(r => r.json())
        .then(function(res) {
            if (!res.status) throw new Error(res.message || 'Upload failed');
            currentUploadId = res.upload_id;
            document.getElementById('upload_id_input').value = currentUploadId;

            // Step 2: Extract
            return fetch(AI_EXTRACT_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
                body: JSON.stringify({ upload_id: currentUploadId })
            });
        })
        .then(r => r.json())
        .then(function(res) {
            if (!res.status) {
                showError(res.message || 'AI extraction failed.', res.code);
                return;
            }
            extractedData = res.data;
            fillForm(extractedData);
            showPdf();
            showState('review');
            toastr.success('Data extracted successfully!', 'Fablead AI');
        })
        .catch(function(err) {
            showError(err.message || 'An unexpected error occurred.');
        });
}

// ── Fill form from AI response ─────────────────────────────────────────────
function fillForm(data) {
    showPolicySection(0);
    const jsonUrl = @json(url('fablead-ai/extraction')) + '/' + currentUploadId;
    $('#aiViewJson').attr('href', jsonUrl).prop('hidden', false);
    $('#aiDownloadJson').attr('href', jsonUrl + '?download=1').prop('hidden', false);
    $('#aiSuccessJson').attr('href', jsonUrl).prop('hidden', false);
    const meta = data.extraction_metadata || {};
    const warning = document.getElementById('aiExtractionNotice');
    warning.hidden = meta.complete !== false && !(data.conflicts || []).length && !(data.needs_review_fields || []).length;
    warning.textContent = (meta.complete === false ? 'Some pages or text sections could not be extracted completely. ' : '')
        + ((data.conflicts || []).length ? 'Conflicting values were found. ' : '')
        + ((data.needs_review_fields || []).length ? 'Important fields need review; check suggestions below those fields. ' : '')
        + 'Review the original PDF and JSON before saving.';
    var f = data.fields || {};
    var r = data.resolved || {};
    $('#company_id').val(r.company_id || '').trigger('change.select2');
    $('#policy_type_id').val(r.policy_type_id || '').trigger('change.select2');
    showConfBadge('company_id', f.insurance_company?.confidence || 0, f.insurance_company?.source_text || '');
    showConfBadge('policy_type_id', f.policy_type?.confidence || 0, f.policy_type?.source_text || '');

    $('#login_date, #policy_mode, #agent_commission_percentage, #imd_company_id').val('').trigger('change.select2');
    $('#business_type').val(window.aiRenewalConfig ? 'Renewal' : 'New').trigger('change.select2');
    $('#policy_pdf').val('').trigger('change');
    if (f.policy_mode?.value) setSelectValue('policy_mode', f.policy_mode.value);
    // Simple text fields
    var textMap = {
        'policy_number':     f.policy_number,
        'vehicle_reg_no':    f.vehicle_reg_no,
        'vehicle_make':      f.vehicle_make,
        'vehicle_model':     f.vehicle_model,
        'variant':           f.variant,
        'engine_no':         f.engine_no,
        'chassis_no':        f.chassis_no,
        'cc':                f.engine_cc,
        'cng_lpg_unit':      f.cng_lpg_unit,
        'year_of_manufacture': f.year_of_manufacture,
        'vehicle_class':     f.vehicle_class,
        'seating_capacity':  f.seating_capacity,
        'vehicle_color':     f.vehicle_color,
        'coverage_type':     f.coverage_type,
        'tp_end_date':       f.tp_end_date,
        'financier_name':    f.financier_name,
        'financier_branch':  f.financier_branch,
        'agreement_number':  f.agreement_number,
        'vehicle_idv':       f.vehicle_idv,
        'gvw':               f.gvw,
        'ncb':               f.ncb,
        'sum_assured':       f.sum_assured,
        'premium':           (f.total_premium && f.total_premium.value) ? f.total_premium : f.premium_amount,
        'tax_amount':        f.tax_amount,
        'amount':            (f.total_premium && f.total_premium.value) ? f.total_premium : f.premium_amount,
        'premium_own_damage': f.premium_own_damage,
        'premium_liability':  f.premium_liability,
        'addons_premium':     f.addons_premium,
        'net_premium':        f.net_premium,
        'start_date':        f.start_date,
        'end_date':          f.end_date,
        'payment_date':      f.payment_date,
        'nominee_name':      f.nominee_name,
        'nominee_contact':   f.nominee_contact,
        'customer_email':    f.customer_email,
        'customer_phone':    f.customer_phone,
        'customer_address':  f.customer_address,
        'agent_name':        f.broker_name,
        'agent_code':        f.agent_code,
        'agent_id':          f.agent_id,
        'broker_contact':    f.broker_contact,
        'insurer_claim_email': f.insurer_claim_email,
        'waiting_period':    f.waiting_period,
        'room_rent_limit':   f.room_rent_limit,
        'deductible':        f.deductible,
        'maturity_date':     f.maturity_date,
        'product_name':      f.product_name,
        'reference':         f.reference,
        'commission_percentage': f.commission_percentage,
    };

    Object.keys(textMap).forEach(function(id) {
        var field = textMap[id];
        var input = document.getElementById(id);
        if (input) { input.value = ''; input.classList.remove('ai-filled'); showConfBadge(id, 0, ''); }
        if (field && field.value !== null && field.value !== '') {
            var el = document.getElementById(id);
            if (el) {
                el.value = field.value;
                el.classList.add('ai-filled');
                showConfBadge(id, field.confidence || 0, field.source_text || '');
            }
        }
    });

    // Covered Members
    $('#covered_members_container').empty();
    if (data.covered_members && data.covered_members.length > 0) {
        data.covered_members.forEach(function(m) {
            if (m.name) addCoveredMember(m);
        });
    }

    // Addon Covers
    $('#addon_covers_container').empty();
    if (data.addon_covers && data.addon_covers.length > 0) {
        data.addon_covers.forEach(function(a) {
            if (a.cover_name) addCoveredAddon(a);
        });
    }

    // Fuel type select
    if (f.fuel_type && f.fuel_type.value) {
        setSelectValue('fuel_type', f.fuel_type.value);
        showConfBadge('fuel_type', f.fuel_type.confidence, f.fuel_type.source_text);
    }
    
    // Coverage type select
    if (f.coverage_type && f.coverage_type.value) {
        setSelectValue('coverage_type', f.coverage_type.value);
        showConfBadge('coverage_type', f.coverage_type.confidence, f.coverage_type.source_text);
    }
    
    // Business type select
    if (f.business_type && f.business_type.value) {
        setSelectValue('business_type', f.business_type.value);
        showConfBadge('business_type', f.business_type.confidence, f.business_type.source_text);
    }

    // Payment mode select
    if (f.payment_mode && f.payment_mode.value) {
        setSelectValue('payment_mode', f.payment_mode.value);
        showConfBadge('payment_mode', f.payment_mode.confidence, f.payment_mode.source_text);
    }

    const holder = document.getElementById('user_id');
    const notice = document.getElementById('holderMatchNotice');
    holder.dataset.suggestedName = r.customer_name || '';
    if (r.user_id && !Array.from(holder.options).some(option => option.value === String(r.user_id))) {
        holder.add(new Option(r.customer_name + ' - #' + r.user_id, r.user_id));
    }
    $(holder).val(r.user_id || '').trigger('change.select2');
    $('#family_group_id').val(r.family_group_id || '').trigger('change.select2');
    notice.hidden = !r.holder_notice;
    notice.textContent = r.holder_notice
        ? (r.customer_name ? 'PDF holder: ' + r.customer_name + '. ' : '') + r.holder_notice
        : '';

    // Resolved dropdown: company
    if (r.company_id) {
        $('#company_id').val(r.company_id).trigger('change');
        showConfBadge('company_id', (f.insurance_company ? f.insurance_company.confidence : 0), r.company_name || '');
        if (r.branch_id) {
            setTimeout(function() {
                $('#branch_id').val(r.branch_id).trigger('change.select2');
            }, 1200);
        }
    }

    // Resolved dropdown: policy type
    if (r.policy_type_id) {
        $('#policy_type_id').val(r.policy_type_id).trigger('change');
        showConfBadge('policy_type_id', (f.policy_type ? f.policy_type.confidence : 0), r.policy_type_name || '');
        // sub type resolved after cascade loads
        if (r.sub_type_id) {
            setTimeout(function() {
                $('#sub_type_id').val(r.sub_type_id).trigger('change.select2');
            }, 1200);
        }
    }

    // Show vehicle or health section based on detected type
    var type = (data.policy_type_detected || '').toLowerCase();
    if (type === 'motor') {
        document.getElementById('vehicle_section').style.display = '';
        $('#addon_covers_section').show();
        document.getElementById('health_section').style.display = 'none';
    } else if (['health','fire','marine','burglary','life','travel','personal accident'].includes(type)) {
        document.getElementById('vehicle_section').style.display = 'none';
        $('#addon_covers_section').hide();
        document.getElementById('health_section').style.display = '';
    }

    $('#company_commission_percentage').val(f.commission_percentage?.value ?? $('#company_id option:selected').data('commission') ?? '');
    syncAgentNames();
    syncVehicleMake();
    calculateCommissionDistribution();
    // Update stats bar
    updateStats(data);

    // Run FableadAI Validations
    runValidations(data);
    if (window.renderPolicySuggestions) window.renderPolicySuggestions(data);
    if (window.fillAiRenewal) window.fillAiRenewal(data);
}

function showConfBadge(fieldId, confidence, sourceText) {
    var badgeEl = document.getElementById('conf_' + fieldId) || document.getElementById(({ company_id: 'conf_company', policy_type_id: 'conf_policy_type' })[fieldId] || '');
    if (!badgeEl) return;
    var cls, label;
    if (confidence >= 95) { cls = 'ai-conf-high'; label = '✓ ' + confidence + '%'; }
    else if (confidence >= 80) { cls = 'ai-conf-mid'; label = '~ ' + confidence + '%'; }
    else if (confidence > 0)  { cls = 'ai-conf-low'; label = '! ' + confidence + '%'; }
    else { cls = 'ai-conf-none'; label = 'Needs Review'; }
    badgeEl.className = 'ai-conf-badge ' + cls;
    badgeEl.textContent = label;
    if (sourceText) {
        badgeEl.title = 'Source: ' + sourceText;
    }
}

function updateStats(data) {
    var f = data.fields || {};
    var r = data.resolved || {};
    var extracted = 0, high = 0, mid = 0, missing = 0;
    Object.values(f).forEach(function(fld) {
        if (!fld || typeof fld !== 'object') return;
        if (fld.value !== null && fld.value !== '') {
            extracted++;
            if (fld.confidence >= 95) high++;
            else if (fld.confidence >= 80) mid++;
        } else {
            missing++;
        }
    });

    $('#stat_type').text( data.policy_type_detected || '—');
    $('#stat_company').text( r.company_name || (f.insurance_company ? f.insurance_company.value : null) || '—');
    document.getElementById('stat_extracted').textContent = extracted;
    document.getElementById('stat_high').textContent = high;
    document.getElementById('stat_mid').textContent = mid;
    document.getElementById('stat_missing').textContent = missing;

    var total = f.total_premium ? f.total_premium.value : null;
    $('#stat_premium').text( total ? '₹' + parseFloat(total).toLocaleString('en-IN') : '—');

    var overallConf = data.confidence_overall || 0;
    var badge = document.getElementById('overall_conf_badge');
    badge.textContent = overallConf + '% confidence';
    if (overallConf >= 95) badge.className = 'ai-conf-badge ai-conf-high';
    else if (overallConf >= 80) badge.className = 'ai-conf-badge ai-conf-mid';
    else badge.className = 'ai-conf-badge ai-conf-low';
}

function runValidations(data) {
    var errors = [];
    var isMotor = ((data.policy_type_detected || '').toLowerCase() === 'motor');
    
    // Clear inline notes first
    $('#note_premium_own_damage, #note_premium_liability, #note_addons_premium, #note_net_premium, #note_tax_amount, #note_premium').text('').removeClass('text-danger text-warning text-success text-secondary text-muted');

    if (isMotor) {
        var od = parseFloat($('#premium_own_damage').val()) || 0;
        var tp = parseFloat($('#premium_liability').val()) || 0;
        var addons = parseFloat($('#addons_premium').val()) || 0;
        var net = parseFloat($('#net_premium').val()) || 0;
        var gst = parseFloat($('#tax_amount').val()) || 0;
        var total = parseFloat($('#premium').val()) || 0;

        // Note: Od missing check
        if (!od) {
            $('#note_premium_own_damage').text('missing').addClass('text-warning');
        }

        // Net Premium Check
        var calculatedNet = od + tp + addons;
        const hasBreakdown = $('#premium_own_damage, #premium_liability, #addons_premium').length === 3;
        if (hasBreakdown && Math.abs(calculatedNet - net) > 2 && net > 0) {
            // Check if maybe Addons are already inside OD
            if (Math.abs((od + tp) - net) <= 2) {
                $('#note_net_premium').text('OD + Liability = ₹' + net).addClass('text-muted');
                $('#note_addons_premium').text('already in OD — not added again').addClass('text-muted');
            } else {
                errors.push(`OD (₹${od}) + TP (₹${tp}) + Add-ons (₹${addons}) = ₹${calculatedNet}, but net premium extracted as ₹${net} — please verify the premium schedule.`);
                $('#net_premium').addClass('is-invalid border-danger');
            }
        } else if (hasBreakdown && net > 0) {
            $('#note_net_premium').text('✓ looks right').addClass('text-success');
        }

        // Total Premium Check
        var calculatedTotal = net + gst;
        if ($('#tax_amount').length && Math.abs(calculatedTotal - total) > 2 && total > 0 && net > 0) {
            errors.push(`Net Premium (₹${net}) + GST (₹${gst}) = ₹${calculatedTotal}, but Total Premium extracted as ₹${total}.`);
            $('#premium').addClass('is-invalid border-danger');
        } else if ($('#tax_amount').length && total > 0 && net > 0) {
            $('#note_premium').text('✓ looks right').addClass('text-success');
        }
    }

    // Masked Data Check
    var phone = $('#customer_phone').val() || '';
    if (phone.includes('*') || phone.toLowerCase().includes('x')) {
        errors.push(`The customer's mobile number is masked on this policy. It's optional — you can save now and add the full number later from the customer's profile.`);
        $('#customer_phone').addClass('is-invalid border-warning');
    }

    var email = $('#customer_email').val() || '';
    if (email.includes('*') || email.toLowerCase().includes('x')) {
        errors.push(`The customer's email is masked on this policy. It's optional — you can save now and add the full email later from the customer's profile.`);
        $('#customer_email').addClass('is-invalid border-warning');
    }

    // Missing Required Fields Check
    $('.fill-required-badge').remove();
    $('#vehicle_reg_no, #chassis_no').removeClass('is-invalid border-warning').css('background-color', '');
    
    var requiredMotorFields = ['vehicle_reg_no', 'chassis_no'];
    if (isMotor) {
        requiredMotorFields.forEach(function(fieldId) {
            if (!document.getElementById(fieldId)) return;
            var val = $('#' + fieldId).val();
            if (!val || val.trim() === '') {
                var $label = $('#wrap_' + fieldId + ' .ai-field-label');
                $label.addClass('d-flex justify-content-between align-items-center');
                $label.append('<span class="badge bg-warning text-dark fill-required-badge" style="font-size: 10px; border: 1px solid #d97706; color: #b45309 !important; background-color: #fef3c7 !important;">FILL REQUIRED</span>');
                $('#' + fieldId).addClass('is-invalid border-warning').css('background-color', '#fffbeb');
            }
        });
    }

    // Display Validation Alert Box
    var $alertBox = $('#ai_validation_alert');
    var $alertList = $('#ai_validation_list');
    $alertList.empty();

    if (errors.length > 0) {
        $('#ai_validation_title').text(`FableadAI flagged ${errors.length} fields for your review`);
        errors.forEach(function(err) {
            $alertList.append(`<li>${err}</li>`);
        });
        $alertBox.show();
    } else {
        $alertBox.hide();
    }
}

function setSelectValue(id, value) {
    var el = document.getElementById(id);
    if (!el || !value) return;
    var searchStr = String(value).trim().toLowerCase();
    for (var i = 0; i < el.options.length; i++) {
        var optVal = String(el.options[i].value || '').trim().toLowerCase();
        var optText = String(el.options[i].text || '').trim().toLowerCase();
        if (optVal === searchStr || optText === searchStr) {
            el.selectedIndex = i;
            // Also trigger change event for select2 if applicable
            $(el).trigger('change');
            break;
        }
    }
}

// ── PDF Viewer ─────────────────────────────────────────────────────────────
function showPdf() {
    var url = AI_PDF_URL + '?upload_id=' + currentUploadId;
    $('#aiOriginalPdf').attr('href', url);
    document.getElementById('pdf_preview_frame').src = url;
    document.getElementById('btn_pdf_download').href = url;
}

// ── Stage animation ────────────────────────────────────────────────────────
function animateStages() {
    var stages = ['stage_1','stage_2','stage_3','stage_4','stage_5','stage_6'];
    stages.forEach(function(s) {
        document.getElementById(s).className = 'ai-stage-item';
    });
    var idx = 0;
    function next() {
        if (idx > 0) document.getElementById(stages[idx-1]).className = 'ai-stage-item done';
        if (idx < stages.length) {
            document.getElementById(stages[idx]).className = 'ai-stage-item active';
            idx++;
            setTimeout(next, 1000);
        }
    }
    next();
}

// ── State management ───────────────────────────────────────────────────────
@include('crm.policy.commission-calculation', ['aiCommission' => true])
@include('crm.policy.ai-policy-layout')
document.getElementById('aiLayoutToggle').addEventListener('click', function () {
    const layout = document.getElementById('aiReviewLayout');
    const form = document.getElementById('policy_ai_form');
    const scrollTop = form.scrollTop;
    const expanded = layout.classList.toggle('policy-layout');
    this.setAttribute('aria-pressed', String(expanded));
    this.querySelector('span').textContent = expanded ? 'AI Layout' : 'Policy Form';
    this.querySelector('i').className = expanded ? 'bi bi-layout-split me-1' : 'bi bi-layout-text-window me-1';

    if (!expanded) {
        restoreAiLayout();
        return;
    }

    // Move live controls, including their Select2 and suggestion widgets, without cloning.
    const undo = [];
    function moveBefore(node, anchor) {
        const original = document.createComment('AI layout position');
        node.before(original);
        anchor.before(node);
        undo.push(() => original.replaceWith(node));
    }
    mountPolicyFields(form, moveBefore, undo);
    restoreAiLayout = () => {
        undo.reverse().forEach(restore => restore());
        form.scrollTop = scrollTop;
        restoreAiLayout = null;
    };
});
let restoreAiLayout = null;

function showState(state) {
    document.getElementById('aiLayoutToggle').hidden = state !== 'review';
    ['upload','processing','review','success','error'].forEach(function(s) {
        var el = document.getElementById('view_' + s);
        if (el) el.style.display = s === state ? '' : 'none';
    });

    var stepMap = { upload: 0, processing: 1, review: 2, success: 3, error: 0 };
    var steps = ['step_upload','step_extract','step_review','step_save'];
    var lines = ['line_1','line_2','line_3'];
    var active = stepMap[state] || 0;

    steps.forEach(function(s, i) {
        var el = document.getElementById(s);
        el.className = 'ai-step';
        if (i < active) el.classList.add('done');
        else if (i === active) el.classList.add('active');
    });
    lines.forEach(function(l, i) {
        var el = document.getElementById(l);
        el.className = 'ai-step-line' + (i < active ? ' done' : '');
    });
}

function showError(msg, code) {
    document.getElementById('error_message').textContent = msg;
    var titleMap = {
        'UNREADABLE_PDF':  'Unable to Read PDF',
        'AI_ERROR':        'AI Service Unavailable',
    };
    document.getElementById('error_title').textContent = titleMap[code] || 'Extraction Failed';
    showState('error');
}

function resetToUpload() {
    $('#user_id, #family_group_id').val('').trigger('change.select2');
    document.getElementById('user_id').dataset.suggestedName = '';
    document.getElementById('holderMatchNotice').hidden = true;
    selectedFiles = [];
    currentUploadId = null;
    extractedData = null;
    document.getElementById('file_list').innerHTML = '';
    document.getElementById('file_list').style.display = 'none';
    document.getElementById('upload_actions').style.display = 'none';
    document.getElementById('pdf_file_input').value = '';
    showState('upload');
}

// ── SAVE ──────────────────────────────────────────────────────────────────
document.getElementById('btn_save_policy').addEventListener('click', function() {
    if (!$('#user_id').val()) {
        if (!policyFields.hidden) showPolicySection(0);
        $('#user_id').select2('open');
        return;
    }
    if (window.prepareAiRenewal) { window.prepareAiRenewal(); return; }
    var modal = new bootstrap.Modal(document.getElementById('confirmSaveModal'));
    modal.show();
});

document.getElementById('btn_confirm_save').addEventListener('click', function() {
    var modal = bootstrap.Modal.getInstance(document.getElementById('confirmSaveModal'));
    if (modal) modal.hide();

    var form = document.getElementById('policy_ai_form');
    calculateCommissionDistribution();
    var fd = new FormData(form);
    fd.set('upload_id', currentUploadId);

    document.getElementById('btn_confirm_save').disabled = true;
    document.getElementById('btn_confirm_save').innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Saving…';

    fetch(AI_SAVE_URL, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
        body: fd,
    })
    .then(r => r.json())
    .then(function(res) {
        document.getElementById('btn_confirm_save').disabled = false;
        document.getElementById('btn_confirm_save').innerHTML = '<i class="fas fa-database me-2"></i> Save Policy';

        if (res.duplicate) {
            Swal.fire({
                title: 'Policy already exists',
                html: '<div class="ai-duplicate-icon"><i class="bi bi-file-earmark-check" aria-hidden="true"></i></div>'
                    + '<div class="ai-duplicate-eyebrow">DUPLICATE DETECTED</div>'
                    + '<p class="ai-duplicate-description">This policy is already saved with the same insurer and coverage dates.</p>'
                    + '<div class="ai-duplicate-note"><i class="bi bi-shield-check" aria-hidden="true"></i><span>Your existing policy is safe. No duplicate was created.</span></div>',
                showCancelButton: true, confirmButtonText: 'Go to policies', cancelButtonText: 'Upload another policy',
                buttonsStyling: false, width: 450, allowOutsideClick: false,
                customClass: { popup: 'ai-duplicate-dialog', title: 'ai-duplicate-title', htmlContainer: 'ai-duplicate-content', actions: 'ai-duplicate-actions', confirmButton: 'ai-duplicate-primary', cancelButton: 'ai-duplicate-secondary' }
            }).then(function (choice) {
                if (choice.isConfirmed) window.location.href = res.redirect_url;
                else resetToUpload();
            });
            return;
        }
        if (res.status) {
            @if($isVisible('family_group_id'))
            var familySummary = document.getElementById('success_family_group');
            familySummary.hidden = !res.family_group_id;
            familySummary.textContent = res.family_group_id ? 'Covered members saved to ' + res.family_group_name + '.' : '';
            var familyButton = document.getElementById('btn_view_family_group');
            if (familyButton) familyButton.style.display = res.family_group_id ? '' : 'none';
            @endif
            document.getElementById('success_policy_number').textContent = res.policy_number || '—';
            $('#success_company').text( $('#company_id option:selected').text() || '—');
            $('#success_type').text( $('#policy_type_id option:selected').text() || '—');
            var viewUrl = BASE_URL.replace(/\/+$/, '') + '/view-policy/' + res.policy_id;
            document.getElementById('btn_view_policy').href = viewUrl;
            showState('success');
        } else {
            toastr.error(res.message || 'Failed to save policy.');
        }
    })
    .catch(function(err) {
        document.getElementById('btn_confirm_save').disabled = false;
        document.getElementById('btn_confirm_save').innerHTML = '<i class="fas fa-database me-2"></i> Save Policy';
        toastr.error('Network error while saving. Please try again.');
    });
});

// ── Covered Members Logic ──────────────────────────────────────────────────
var memberCount = 0;
function addCoveredMember(member = null) {
    memberCount++;
    var mName = member ? (member.name || '') : '';
    var mRel = member ? (member.relation || '') : '';
    var mDob = member ? (member.dob || '') : '';
    var mGen = member ? (member.gender || '') : '';
    
    var html = `
    <div class="card mb-2 bg-light border-0" id="member_row_${memberCount}">
        <div class="card-body p-2">
            <div class="row g-2">
                <div class="col-md-5">
                    <label class="small text-muted mb-1">Name</label>
                    <input type="text" class="form-control member-name" value="${mName}">
                </div>
                <div class="col-md-3">
                    <label class="small text-muted mb-1">Relation</label>
                    <input type="text" class="form-control member-rel" value="${mRel}">
                </div>
                <div class="col-md-3">
                    <label class="small text-muted mb-1">DOB</label>
                    <input type="date" class="form-control member-dob" value="${mDob}">
                </div>
                <div class="col-md-1 d-flex align-items-end justify-content-end">
                    <button type="button" class="btn btn-sm btn-outline-danger border-0" onclick="$('#member_row_${memberCount}').remove(); updateMembersInput();">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
                <div class="col-md-3 mt-1">
                    <label class="small text-muted mb-1">Gender</label>
                    <select class="form-control member-gen">
                        <option value="">--</option>
                        <option value="Male" ${mGen.toLowerCase()==='male'?'selected':''}>Male</option>
                        <option value="Female" ${mGen.toLowerCase()==='female'?'selected':''}>Female</option>
                        <option value="Other" ${mGen.toLowerCase()==='other'?'selected':''}>Other</option>
                    </select>
                </div>
            </div>
        </div>
    </div>`;
    $('#covered_members_container').append(html);
    initAiSelects(document.getElementById('member_row_' + memberCount));
    updateMembersInput();
    
    // Bind inputs to update hidden input
    $(`#member_row_${memberCount} input, #member_row_${memberCount} select`).on('change input', updateMembersInput);
}

function updateMembersInput() {
    var members = [];
    $('#covered_members_container .card').each(function() {
        var $row = $(this);
        var name = $row.find('.member-name').val();
        if (name) {
            members.push({
                name: name,
                relation: $row.find('.member-rel').val(),
                dob: $row.find('.member-dob').val(),
                gender: $row.find('.member-gen').val()
            });
        }
    });
    $('#covered_members_input').val(JSON.stringify(members));
}

// ── Addon Covers Logic ─────────────────────────────────────────────────────
var addonCount = 0;
function addCoveredAddon(addon = null) {
    addonCount++;
    var aName = addon ? (addon.cover_name || '') : '';
    var aPremium = addon ? (addon.premium_amount || '') : '';
    
    var html = `
    <div class="card mb-2 bg-light border-0" id="addon_row_${addonCount}">
        <div class="card-body p-2">
            <div class="row g-2">
                <div class="col-md-7">
                    <label class="small text-muted mb-1">Add-on Cover Name</label>
                    <input type="text" class="form-control addon-name" value="${aName}">
                </div>
                <div class="col-md-4">
                    <label class="small text-muted mb-1">Premium Amount</label>
                    <input type="number" step="0.01" class="form-control addon-premium" value="${aPremium}">
                </div>
                <div class="col-md-1 d-flex align-items-end justify-content-end">
                    <button type="button" class="btn btn-sm btn-outline-danger border-0" onclick="$('#addon_row_${addonCount}').remove(); updateAddonsInput();">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>`;
    $('#addon_covers_container').append(html);
    updateAddonsInput();
    
    // Bind inputs to update hidden input
    $(`#addon_row_${addonCount} input`).on('change input', updateAddonsInput);
}

function updateAddonsInput() {
    var addons = [];
    $('#addon_covers_container .card').each(function() {
        var $row = $(this);
        var name = $row.find('.addon-name').val();
        if (name) {
            addons.push({
                cover_name: name,
                premium_amount: $row.find('.addon-premium').val()
            });
        }
    });
    $('#addon_covers_input').val(JSON.stringify(addons));
}
</script>

@endpush
@endsection
@push('styles')
<style>
.ai-quick-add { float: right; display: inline-flex; align-items: center; justify-content: center; width: 23px; height: 23px; padding: 0; border: 1px solid #c9d9eb; border-radius: 6px; background: #edf3fa; color: #426b96; font-size: 11px; cursor: pointer; }
.ai-quick-add:hover { background: #dde9f8; border-color: #9fb9d9; }
.policy-layout #aiPolicyFields .ai-quick-add {
    flex: none; width: auto; height: 40px; padding: 0 16px; gap: 6px;
    color: #fff; background: #0a2540; border-color: #0a2540; border-radius: 7px;
}
.policy-layout #aiPolicyFields .ai-quick-add::after { content: 'Add'; font-weight: 600; }
.policy-layout #aiPolicyFields .d-flex > .select2-container { flex: 1; min-width: 0; }
.ai-quick-add:focus-visible { outline: 2px solid #82acd9; outline-offset: 2px; }
#ai_steps.ai-steps { padding: 17px 26px; background: #f8fafd; }
#ai_steps .ai-step { font-size: .77rem; gap: 9px; }
#ai_steps .ai-step-dot { width: 30px; height: 30px; border: 1px solid #dce4ef; border-radius: 10px; background: #eef2f7; color: #94a4b8; }
#ai_steps .ai-step.active .ai-step-dot { background: #214669; border-color: #214669; color: #fff; box-shadow: 0 3px 8px #21466920; }
#ai_steps .ai-step.done .ai-step-dot { background: #e7f3ed; border-color: #cce4d6; color: #44866b; }
#ai_steps .ai-step-line { height: 1px; margin: 0 16px; background: #dfe7f1; }
#view_upload { padding: 28px 18px; background: linear-gradient(145deg,#f3f6fa,#eaf0f6); }
#view_upload .ai-upload-card { max-width: 720px; margin: 0 auto; background: #fff; border: 1px solid #e0e7f1; border-radius: 20px; overflow: hidden; box-shadow: 0 8px 30px #233e5e08; }
.ai-upload-heading { padding: 26px 24px 0; }
.ai-upload-kicker { display: inline-flex; align-items: center; font-size: .61rem; font-weight: 700; letter-spacing: .1em; color: #6784a6; background: #eef4fb; padding: 6px 10px; border-radius: 6px; margin-bottom: 13px; }
#view_upload .ai-upload-heading h5 { font-size: 1.16rem; margin-bottom: 10px; }
#view_upload .ai-page-sub { font-size: .79rem; color: #8697ac; }
#view_upload .ai-review-notice { display: inline-flex; align-items: center; font-size: .7rem; font-weight: 500; color: #94784c; }
#view_upload .ai-drop-zone { margin: 20px 24px 24px; padding: 28px 20px; border: 1.5px dashed #b8cce4; border-radius: 15px; background: linear-gradient(130deg,#f6f9fe,#edf4fc); }
#view_upload .ai-drop-zone:hover,#view_upload .ai-drop-zone.drag-over { background: #eaf2fd; border-color: #779ec9; }
#view_upload .ai-drop-icon { display: flex; align-items: center; justify-content: center; width: 64px; height: 64px; margin: 0 auto 17px; border: 1px solid #d4e2f4; border-radius: 19px; background: #e5effc; color: #547fae; font-size: 1.9rem; }
#view_upload .ai-drop-title { font-size: 1rem; color: #294a6b; margin-bottom: 5px; }
#view_upload .ai-drop-sub { font-size: .75rem; color: #8499b1; }
#view_upload label.btn-ai-outline { padding: 10px 18px; border: 1px solid #234c76; border-radius: 9px; color: #fff; background: #234c76; box-shadow: 0 3px 8px #234c7615; font-size: .8rem; }
#view_upload label.btn-ai-outline:hover { background: #315f8e; }
[data-theme="dark"] #view_upload { background: #182638; }
[data-theme="dark"] #view_upload .ai-upload-card { background: #213146; border-color: #3c4e67; }
[data-theme="dark"] #view_upload .ai-drop-zone { background: #263b54; border-color: #506d90; }
[data-theme="dark"] #view_upload .ai-drop-title { color: #d7e5f7; }
@media(max-width:575.98px) { #ai_steps.ai-steps { padding: 14px 12px; } #ai_steps .ai-step { font-size: .65rem; gap: 5px; } #ai_steps .ai-step-line { margin: 0 5px; min-width: 6px; } #view_upload { padding: 18px 10px; } .ai-upload-heading { padding: 20px 14px 0; } #view_upload .ai-drop-zone { margin: 16px 14px; padding: 24px 12px; } }
.swal2-popup.ai-duplicate-dialog { border-radius: 20px; padding: 28px 26px 24px; border: 1px solid #e0e7f1; box-shadow: 0 20px 65px #0b213b30; font-family: inherit; }
.ai-duplicate-dialog .ai-duplicate-title { padding: 0; margin: 100px 0 0; font-size: 1.3rem; font-weight: 700; color: #203e5d; }
.ai-duplicate-dialog .ai-duplicate-content { margin: 14px 0 0; overflow: visible; font-size: .86rem; }
.ai-duplicate-icon { position: absolute; top: 27px; left: calc(50% - 29px); width: 58px; height: 58px; display: flex; align-items: center; justify-content: center; background: #eaf1fb; border: 1px solid #dbe7f6; border-radius: 17px; color: #4d78a8; font-size: 1.65rem; }
.ai-duplicate-eyebrow { position: absolute; top: 102px; left: 0; right: 0; font-size: .6rem; letter-spacing: .12em; color: #8c9cb0; font-weight: 700; }
.ai-duplicate-description { color: #75869b; font-size: .84rem; line-height: 1.65; margin: 0 0 16px; }
.ai-duplicate-note { display: flex; align-items: center; gap: 9px; padding: 11px 12px; background: #f0f7f3; border: 1px solid #dfece4; border-radius: 10px; color: #54816c; text-align: left; font-size: .72rem; line-height: 1.5; }
.ai-duplicate-note i { flex-shrink: 0; font-size: 1rem; }
.ai-duplicate-dialog .ai-duplicate-actions { display: flex; flex-wrap: wrap; width: 100%; gap: 8px; margin: 22px 0 0; }
.ai-duplicate-primary,.ai-duplicate-secondary { flex: 1 1 auto; border-radius: 9px; padding: 10px 13px; font-family: inherit; font-size: .77rem; font-weight: 600; line-height: 1.4; cursor: pointer; }
.ai-duplicate-primary { background: #1c4166; border: 1px solid #1c4166; color: #fff; }
.ai-duplicate-primary:hover { background: #2a527c; }
.ai-duplicate-secondary { background: #f5f8fc; border: 1px solid #dce5f0; color: #546e8c; }
.ai-duplicate-secondary:hover { background: #eaf1fa; }
.ai-duplicate-primary:focus-visible,.ai-duplicate-secondary:focus-visible { outline: 3px solid #8eb8ec; outline-offset: 3px; }
[data-theme="dark"] .swal2-popup.ai-duplicate-dialog { background: #1e2d41; border-color: #3a4c65; }
[data-theme="dark"] .ai-duplicate-dialog .ai-duplicate-title { color: #dce8f7; }
[data-theme="dark"] .ai-duplicate-description { color: #aebfd4; }
[data-theme="dark"] .ai-duplicate-note { background: #243c34; border-color: #3b5748; color: #a1c9b5; }
.ai-field-suggestions { margin-top: 9px; padding: 9px; border: 1px solid #e5dcc7; border-radius: 8px; background: #fffbf1; }
.ai-suggestion-label { color: #8b733e; font-size: .68rem; margin-bottom: 6px; }
.ai-suggestion-choice { display: inline-block; max-width: 100%; text-align: left; margin: 3px 4px 3px 0; border: 1px solid #cfdae9; border-radius: 6px; padding: 5px 8px; background: #fff; color: #385f89; font-size: .73rem; cursor: pointer; overflow-wrap: anywhere; }
.ai-suggestion-choice:hover, .ai-suggestion-choice.is-selected { background: #e7f0fc; border-color: #8eafd4; }
.ai-suggestion-evidence { display: block; color: #8c8271; font-size: .64rem; line-height: 1.5; margin: 2px 0 6px; overflow-wrap: anywhere; }
[data-theme="dark"] .ai-field-suggestions { background: #302f2a; border-color: #615742; }
[data-theme="dark"] .ai-suggestion-choice { background: #293e56; color: #d1e2f7; border-color: #476281; }
</style>
@endpush
@push('scripts')
@if($renewalPolicy)
<script>
window.aiRenewalConfig = {
    sourceId: @json($renewalPolicy->id), reviewUrl: @json(route('fablead.ai.renewal.review',$renewalPolicy)), saveUrl: @json(route('fablead.ai.renewal.save',$renewalPolicy)),
    source: @json($renewalSourceValues),
    companyName: @json($renewalPolicy->company?->name), typeName: @json($renewalPolicy->policyType?->name)
};
</script>
<script src="{{ (env('PUBLIC_PATH') ? '/'.trim(env('PUBLIC_PATH'), '/') : '').'/js/ai-policy-renewal.js' }}?v={{ @file_exists(public_path('js/ai-policy-renewal.js')) ? filemtime(public_path('js/ai-policy-renewal.js')) : time() }}"></script>
@endif
<script src="{{ (env('PUBLIC_PATH') ? '/'.trim(env('PUBLIC_PATH'), '/') : '').'/js/ai-policy-quick-add.js' }}?v={{ @file_exists(public_path('js/ai-policy-quick-add.js')) ? filemtime(public_path('js/ai-policy-quick-add.js')) : time() }}"></script>
<script src="{{ (env('PUBLIC_PATH') ? '/'.trim(env('PUBLIC_PATH'), '/') : '').'/js/ai-policy-suggestions.js' }}?v={{ @file_exists(public_path('js/ai-policy-suggestions.js')) ? filemtime(public_path('js/ai-policy-suggestions.js')) : time() }}"></script>
@endpush
{{-- ===== FABLEAD AI POLICY UPLOAD: END ===== --}}
