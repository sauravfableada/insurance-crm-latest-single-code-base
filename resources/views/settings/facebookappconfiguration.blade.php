@extends('layouts.app')

@section('title', 'WhatsApp Configuration')

@section('content')
<div class="container-fluid py-3">
    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
        <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h5 class="mb-0 fw-bold text-dark">WhatsApp Configuration</h5>
                <small class="text-muted">Manage Personal WhatsApp (QR Session) &amp; WhatsApp Business API</small>
            </div>
            <a href="{{ route('settings.index') }}" class="btn btn-sm text-white fw-semibold px-3" style="background-color: #24355c; border-radius: 6px;">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>
        </div>

        <div class="card-body p-4">
            <div class="row g-4">
                {{-- Personal WhatsApp (Baileys QR Bridge) --}}
                <div class="col-lg-5">
                    <div class="card border h-100" style="border-radius: 10px;">
                        <div class="card-header bg-light py-2.5 px-3 d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-dark"><i class="fab fa-whatsapp text-success me-1"></i> Personal WhatsApp</span>
                            <span id="waStatusBadge" class="badge bg-secondary">Checking...</span>
                        </div>
                        <div class="card-body text-center p-3">
                            <div id="waQrContainer" class="my-3 d-none">
                                <img id="waQrImage" src="" alt="WhatsApp QR" class="img-fluid border rounded p-2" style="max-width: 220px;">
                                <div class="small text-muted mt-2">Scan this QR code with your WhatsApp app</div>
                            </div>
                            <div id="waConnectedInfo" class="alert alert-success py-2 small d-none">
                                Connected Phone: <strong id="waPhoneText">-</strong>
                            </div>
                            <div class="d-flex justify-content-end gap-2 mt-3">
                                <button type="button" id="waConnectBtn" class="btn btn-success btn-sm px-3">
                                    <i class="fas fa-qrcode me-1"></i> Connect / Show QR
                                </button>
                                <button type="button" id="waLogoutBtn" class="btn btn-outline-danger btn-sm px-3 d-none">
                                    <i class="fas fa-sign-out-alt me-1"></i> Disconnect
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- WhatsApp Business API --}}
                <div class="col-lg-7">
                    <div class="card border h-100" style="border-radius: 10px;">
                        <div class="card-header bg-light py-2.5 px-3">
                            <span class="fw-bold text-dark"><i class="fab fa-facebook text-primary me-1"></i> WhatsApp Business API</span>
                        </div>
                        <div class="card-body p-3">
                            <form id="fbConfigForm">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small">App ID <span class="text-danger">*</span></label>
                                        <input type="text" name="app_id" class="form-control form-control-sm" value="{{ $config->app_id ?? '' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small">App Secret <span class="text-danger">*</span></label>
                                        <input type="text" name="app_secret" class="form-control form-control-sm" value="{{ $config->app_secret ?? '' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small">Phone Number ID <span class="text-danger">*</span></label>
                                        <input type="text" name="phone_number_id" class="form-control form-control-sm" value="{{ $config->phone_number_id ?? '' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small">Business Account ID</label>
                                        <input type="text" name="business_account_id" class="form-control form-control-sm" value="{{ $config->business_account_id ?? '' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold small">Permanent Access Token <span class="text-danger">*</span></label>
                                        <textarea name="access_token" rows="2" class="form-control form-control-sm">{{ $config->access_token ?? '' }}</textarea>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small">Webhook Verify Token</label>
                                        <input type="text" name="verify_token" class="form-control form-control-sm" value="{{ $config->verify_token ?? '' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                    <div class="col-md-6 d-flex align-items-end">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="fbIsActive" {{ ($config->is_active ?? true) ? 'checked' : '' }}>
                                            <label class="form-check-label small fw-semibold" for="fbIsActive">Active</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end mt-3">
                                    <button type="submit" id="fbSaveBtn" class="btn btn-primary btn-sm px-4">
                                        <i class="fas fa-save me-1"></i> Save Configuration
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="my-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                <div>
                    <h5 class="mb-1 fw-bold">WhatsApp Message Templates</h5>
                    <small class="text-muted">Refresh templates from Meta, assign them to insurance workflows, and control which approved templates are active.</small>
                </div>
                <button type="button" class="btn btn-primary btn-sm" id="refreshWhatsappTemplates">
                    <i class="fas fa-sync-alt me-1"></i> Refresh Templates
                </button>
            </div>
            <div id="whatsappTemplatesNotice" class="alert d-none py-2" role="status"></div>
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="whatsappTemplatesTable">
                    <thead class="table-light"><tr><th>Template</th><th>Use for Module</th><th>Status</th><th>Active / Inactive</th><th>Details</th></tr></thead>
                    <tbody>
                        @forelse($whatsappTemplates as $template)
                            <tr data-template-id="{{ $template->id }}">
                                <td class="fw-semibold">{{ $template->name }} <small class="d-block text-muted">{{ $template->language }}</small></td>
                                <td>
                                    <select class="form-select form-select-sm template-module" style="min-width:190px">
                                        <option value="">-- Select --</option>
                                        @foreach(['hello_world' => 'Hello World', 'meeting_scheduled_customer' => 'Meeting Scheduled Customer', 'meeting_scheduled_staff' => 'Meeting Scheduled Staff', 'meeting_updated' => 'Meeting Updated', 'staff_account_created' => 'Staff Account Created', 'staff_account_updated' => 'Staff Account Updated', 'task_assigned_staff' => 'Task Assigned Staff', 'task_created_customer' => 'Task Created Customer', 'task_updated_customer' => 'Task Updated Customer', 'task_updated_staff' => 'Task Updated Staff', 'customer_welcome_message' => 'Customer Welcome Message', 'customer_profile_updated' => 'Customer Profile Updated', 'policy_created_customer' => 'Policy Created Customer', 'policy_updated_customer' => 'Policy Updated Customer'] as $key => $module)
                                            <option value="{{ $key }}" @selected($template->use_for_module === $key)>{{ $module }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td><span class="badge {{ strtoupper($template->status) === 'APPROVED' ? 'bg-success' : 'bg-warning text-dark' }}">{{ strtoupper($template->status) }}</span></td>
                                <td><button type="button" class="btn btn-sm template-active {{ $template->is_active ? 'btn-success' : 'btn-outline-secondary' }}" @disabled(strtoupper($template->status) !== 'APPROVED') data-active="{{ $template->is_active ? '1' : '0' }}">{{ $template->is_active ? 'Active' : 'Inactive' }}</button></td>
                                <td><button type="button" class="btn btn-sm btn-outline-secondary template-details">View</button></td>
                            </tr>
                            <tr class="d-none template-detail-row"><td colspan="5"><div class="small"><strong>Category:</strong> {{ $template->category ?: '—' }} <span class="ms-3"><strong>Components:</strong></span><pre class="mt-2 mb-0 p-2 bg-light rounded text-wrap">{{ json_encode($template->components_json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre></div></td></tr>
                        @empty
                            <tr class="templates-empty"><td colspan="5" class="text-center text-muted py-4">No templates yet. Save your Meta credentials, then select Refresh Templates.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(function () {
    let pollTimer = null;

    function showToast(icon, title) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({ toast: true, position: 'top-end', icon: icon, title: title, showConfirmButton: false, timer: 3000 });
        }
    }

    function pollStatus() {
        $.get('/api/personal-whatsapp/status', function (res) {
            const data = res?.data || {};
            const st = data.status || 'disconnected';
            const $badge = $('#waStatusBadge');
            $badge.removeClass('bg-secondary bg-success bg-warning bg-danger');

            if (st === 'connected') {
                $badge.addClass('bg-success').text('Connected');
                $('#waQrContainer').addClass('d-none');
                $('#waConnectedInfo').removeClass('d-none');
                $('#waPhoneText').text(data.phone || data.setting?.phone_number || 'Active');
                $('#waLogoutBtn').removeClass('d-none');
            } else if (data.qr) {
                $badge.addClass('bg-warning text-dark').text('Scan QR');
                $('#waQrImage').attr('src', data.qr);
                $('#waQrContainer').removeClass('d-none');
                $('#waConnectedInfo').addClass('d-none');
                $('#waLogoutBtn').addClass('d-none');
            } else {
                $badge.addClass('bg-danger').text(st);
                $('#waQrContainer').addClass('d-none');
                $('#waConnectedInfo').addClass('d-none');
                $('#waLogoutBtn').addClass('d-none');
            }
        });
    }

    pollStatus();
    pollTimer = setInterval(pollStatus, 5000);

    $('#waConnectBtn').on('click', function () {
        const $btn = $(this);
        const orig = $btn.html();
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Starting...');
        $.ajax({
            url: '/api/personal-whatsapp/start',
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function () {
                showToast('success', 'Session started. Waiting for QR...');
                pollStatus();
            },
            error: function () {
                showToast('error', 'Failed to start WhatsApp session.');
            },
            complete: function () {
                $btn.prop('disabled', false).html(orig);
            }
        });
    });

    $('#waLogoutBtn').on('click', function () {
        const $btn = $(this);
        Swal.fire({
            title: 'Disconnect WhatsApp?',
            text: 'You will need to scan the QR code again to reconnect.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Disconnect'
        }).then((result) => {
            if (!result.isConfirmed) return;
            const orig = $btn.html();
            $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Disconnecting...');
            $.ajax({
                url: '/api/personal-whatsapp/logout',
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function () {
                    showToast('success', 'Disconnected.');
                    pollStatus();
                },
                error: function () {
                    showToast('error', 'Failed to disconnect.');
                },
                complete: function () {
                    $btn.prop('disabled', false).html(orig);
                }
            });
        });
    });

    $('#fbConfigForm').on('submit', function (e) {
        e.preventDefault();
        const $form = $(this);
        $form.find('.is-invalid').removeClass('is-invalid');
        const $btn = $('#fbSaveBtn');
        const orig = $btn.html();
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Saving...');

        $.ajax({
            url: '{{ route('whatsapp.config.store') }}',
            method: 'POST',
            data: $form.serialize(),
            success: function (res) {
                showToast('success', res.message || 'Saved successfully.');
            },
            error: function (xhr) {
                if (xhr.status === 422 && xhr.responseJSON?.errors) {
                    $.each(xhr.responseJSON.errors, function (field, msgs) {
                        const $input = $form.find('[name="' + field + '"]');
                        $input.addClass('is-invalid');
                        $input.siblings('.invalid-feedback').text(msgs[0]);
                    });
                } else {
                    showToast('error', 'Failed to save configuration.');
                }
            },
            complete: function () {
                $btn.prop('disabled', false).html(orig);
            }
        });
    });

    function templateNotice(message, warning) {
        $('#whatsappTemplatesNotice').removeClass('d-none alert-success alert-warning alert-danger')
            .addClass(warning ? 'alert-warning' : 'alert-success').text(message);
    }
    function templateError(xhr) {
        templateNotice(xhr.responseJSON?.message || 'The request could not be completed.', true);
    }
    $('#refreshWhatsappTemplates').on('click', function () {
        const $button = $(this);
        $button.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Refreshing...');
        $.ajax({url: '{{ route('whatsapp.templates.refresh') }}', method: 'POST', data: {_token: $('meta[name="csrf-token"]').attr('content')},
            success: function (res) {
                templateNotice(res.message || 'Templates refreshed.', !!res.warning);
                if (res.templates) renderTemplates(res.templates);
            }, error: templateError,
            complete: function () { $button.prop('disabled', false).html('<i class="fas fa-sync-alt me-1"></i> Refresh Templates'); }
        });
    });
    function renderTemplates(templates) {
        const $body = $('#whatsappTemplatesTable tbody').empty();
        const modules = {hello_world:'Hello World',meeting_scheduled_customer:'Meeting Scheduled Customer',meeting_scheduled_staff:'Meeting Scheduled Staff',meeting_updated:'Meeting Updated',staff_account_created:'Staff Account Created',staff_account_updated:'Staff Account Updated',task_assigned_staff:'Task Assigned Staff',task_created_customer:'Task Created Customer',task_updated_customer:'Task Updated Customer',task_updated_staff:'Task Updated Staff',customer_welcome_message:'Customer Welcome Message',customer_profile_updated:'Customer Profile Updated',policy_created_customer:'Policy Created Customer',policy_updated_customer:'Policy Updated Customer'};
        if (!templates.length) { $body.append('<tr><td colspan="5" class="text-center text-muted py-4">No templates found.</td></tr>'); return; }
        templates.forEach(function (t) {
            const approved = String(t.status || '').toUpperCase() === 'APPROVED';
            const $row = $('<tr>').attr('data-template-id', t.id);
            $('<td>').addClass('fw-semibold').text(t.name || '').append($('<small>').addClass('d-block text-muted').text(t.language || '')).appendTo($row);
            const $select = $('<select>').addClass('form-select form-select-sm template-module').css('min-width','190px').append($('<option>').val('').text('-- Select --'));
            Object.entries(modules).forEach(([key, label]) => $select.append($('<option>').val(key).text(label).prop('selected', t.use_for_module === key)));
            $('<td>').append($select).appendTo($row);
            $('<td>').append($('<span>').addClass('badge ' + (approved ? 'bg-success' : 'bg-warning text-dark')).text(String(t.status || 'UNKNOWN').toUpperCase())).appendTo($row);
            $('<td>').append($('<button type="button">').addClass('btn btn-sm template-active ' + (t.is_active ? 'btn-success' : 'btn-outline-secondary')).prop('disabled', !approved).attr('data-active', t.is_active ? '1' : '0').text(t.is_active ? 'Active' : 'Inactive')).appendTo($row);
            $('<td>').append($('<button type="button">').addClass('btn btn-sm btn-outline-secondary template-details').text('View')).appendTo($row);
            $body.append($row);
            const components = t.components_json || null;
            const $detail = $('<tr>').addClass('d-none template-detail-row').append($('<td colspan="5">').append($('<div>').addClass('small').text('Category: ' + (t.category || '—'))).append($('<pre>').addClass('mt-2 mb-0 p-2 bg-light rounded text-wrap').text(components ? JSON.stringify(components, null, 2) : 'No component details returned.')));
            $body.append($detail);
        });
    }
    $('#whatsappTemplatesTable').on('change', '.template-module', function () {
        const $row = $(this).closest('tr');
        $.ajax({url: '{{ url('/whatsapp-templates') }}/' + $row.data('template-id') + '/module', method: 'POST', data: {_token: $('meta[name="csrf-token"]').attr('content'), use_for_module: $(this).val()}, error: templateError});
    }).on('click', '.template-active', function () {
        const $button = $(this), $row = $button.closest('tr'), next = $button.attr('data-active') !== '1';
        $.ajax({url: '{{ url('/whatsapp-templates') }}/' + $row.data('template-id') + '/status', method: 'POST', data: {_token: $('meta[name="csrf-token"]').attr('content'), is_active: next ? 1 : 0},
            success: function () { $button.attr('data-active', next ? '1' : '0').toggleClass('btn-success', next).toggleClass('btn-outline-secondary', !next).text(next ? 'Active' : 'Inactive'); }, error: templateError});
    }).on('click', '.template-details', function () { $(this).closest('tr').next('.template-detail-row').toggleClass('d-none'); });
});
</script>
@endpush
@endsection
