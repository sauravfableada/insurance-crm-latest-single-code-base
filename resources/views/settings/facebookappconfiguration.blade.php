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
            url: '/api/facebook-app-configurations',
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
});
</script>
@endpush
@endsection
