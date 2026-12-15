@php
    $helpline = helpline_settings();
    $active = (bool) ($helpline['is_active'] ?? true);
    $timezone = $helpline['timezone'] ?? 'Asia/Kolkata';
    $timezoneLabel = $helpline['timezone_label'] ?? 'IST';
    $schedule = $helpline['schedule'] ?? [];
    $now = \Carbon\Carbon::now($timezone);
    $day = $now->dayOfWeek;
    $minutes = ($now->hour * 60) + $now->minute;
    $todayKey = $day === 0 ? 'sunday' : ($day === 6 ? 'saturday' : 'mon_fri');
    $today = $schedule[$todayKey] ?? [];
    $isOpen = false;
    $hint = '';

    if (!empty($today['is_closed'])) {
        $hint = 'Support is closed today.';
    } elseif (isset($today['start_minutes'], $today['end_minutes'])) {
        $isOpen = $minutes >= (int) $today['start_minutes'] && $minutes < (int) $today['end_minutes'];
        $hint = $isOpen
            ? 'Our support desk is active right now until '.$today['end_text'].' '.$timezoneLabel.'.'
            : ($minutes < (int) $today['start_minutes']
                ? 'Support opens today at '.$today['start_text'].' '.$timezoneLabel.'.'
                : 'Support is currently closed.');
    } else {
        $isOpen = $active;
        $hint = 'Support hours: '.($today['time_text'] ?? 'Available').'.';
    }
@endphp

@if($active)
<style>
    .helpline-modal .modal-dialog { max-width: 430px; }
    .helpline-modal .modal-content { border: 0; border-radius: 16px; overflow: hidden; box-shadow: 0 22px 55px rgba(15,23,42,.28); }
    .helpline-modal-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 14px 16px; color: #fff; background: linear-gradient(135deg,#172554,#263b73); }
    .helpline-header-brand { display: flex; align-items: center; gap: 11px; min-width: 0; }
    .helpline-headset-badge { width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; border-radius: 11px; color: #fff; background: linear-gradient(135deg,#ffab50,#f97316); box-shadow: 0 7px 16px rgba(249,115,22,.35); }
    .helpline-header-text h5 { margin: 0; color: #fff; font-size: 15px; font-weight: 700; }
    .helpline-header-text p { margin: 2px 0 0; font-size: 11px; color: rgba(255,255,255,.76); }
    .helpline-modal-close { width: 30px; height: 30px; border: 0; border-radius: 50%; color: #fff; background: rgba(255,255,255,.16); }
    .helpline-modal-body { padding: 15px 16px 17px; background: #fff; }
    .helpline-live-banner { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 10px 11px; margin-bottom: 13px; border: 1px solid; border-radius: 11px; }
    .helpline-live-banner.is-open { border-color: #bbf7d0; background: #f0fdf4; }
    .helpline-live-banner.is-closed { border-color: #fed7aa; background: #fff7ed; }
    .helpline-live-hint { margin: 0; color: #475569; font-size: 11.5px; line-height: 1.35; }
    .helpline-status-pill { display: inline-flex; align-items: center; gap: 6px; padding: 4px 8px; border-radius: 999px; font-size: 11px; font-weight: 700; white-space: nowrap; }
    .helpline-status-pill.is-open { color: #15803d; background: #dcfce7; }
    .helpline-status-pill.is-closed { color: #c2410c; background: #ffedd5; }
    .helpline-pulse-dot { width: 8px; height: 8px; border-radius: 50%; background: #ea580c; }
    .helpline-pulse-dot.is-open { background: #16a34a; box-shadow: 0 0 0 0 rgba(22,163,74,.55); animation: helplinePulse 1.8s infinite; }
    @keyframes helplinePulse { 70% { box-shadow: 0 0 0 7px rgba(22,163,74,0); } }
    .helpline-section-title { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin: 0 0 7px; color: #64748b; font-size: 11px; font-weight: 700; letter-spacing: .45px; text-transform: uppercase; }
    .helpline-current-time { padding: 2px 8px; border: 1px solid #e2e8f0; border-radius: 999px; color: #1b2850; background: #f8fafc; font-size: 10.5px; letter-spacing: 0; text-transform: none; font-variant-numeric: tabular-nums; }
    .helpline-hours-card, .helpline-contact-list { overflow: hidden; margin-bottom: 13px; border: 1px solid #e2e8f0; border-radius: 11px; background: #fff; }
    .helpline-hours-row { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 9px 11px; border-bottom: 1px solid #edf2f7; font-size: 12px; }
    .helpline-hours-row:last-child { border-bottom: 0; }
    .helpline-hours-day { display: flex; align-items: center; gap: 7px; color: #334155; font-weight: 600; }
    .helpline-hours-day i { width: 15px; color: #f97316; text-align: center; }
    .helpline-hours-time { color: #1e293b; font-weight: 700; white-space: nowrap; }
    .helpline-today-tag { padding: 2px 6px; border-radius: 999px; color: #c2410c; background: #ffedd5; font-size: 9px; font-weight: 700; text-transform: uppercase; }
    .helpline-hours-row.is-sunday .helpline-hours-time { color: #dc2626; }
    .helpline-contact-item { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 10px 11px; border-bottom: 1px solid #edf2f7; }
    .helpline-contact-item:last-child { border-bottom: 0; }
    .helpline-contact-left { display: flex; align-items: center; gap: 9px; min-width: 0; }
    .helpline-contact-icon { width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; border-radius: 9px; }
    .helpline-contact-icon.phone { color: #ea580c; background: #ffedd5; }
    .helpline-contact-icon.whatsapp { color: #16a34a; background: #dcfce7; }
    .helpline-contact-icon.email { color: #4f46e5; background: #eef2ff; }
    .helpline-contact-meta { min-width: 0; }
    .helpline-contact-label { display: block; color: #64748b; font-size: 10px; }
    .helpline-contact-value { display: block; overflow: hidden; color: #1e293b; font-size: 12px; font-weight: 700; text-decoration: none; text-overflow: ellipsis; white-space: nowrap; }
    .helpline-contact-actions { display: flex; gap: 6px; flex-shrink: 0; }
    .helpline-action-btn { display: inline-flex; align-items: center; gap: 5px; padding: 7px 9px; border: 1px solid #e2e8f0; border-radius: 8px; color: #475569; background: #f8fafc; font-size: 11px; font-weight: 700; text-decoration: none; }
    .helpline-action-btn.primary { color: #fff; border-color: #f97316; background: #f97316; }
    .helpline-action-btn.whatsapp { color: #fff; border-color: #16a34a; background: #16a34a; }
    .helpline-sidebar-card { flex: 0 0 auto; margin: 8px; padding: 10px; border: 1px solid rgba(249,115,22,.45); border-left: 3px solid #ff9f43; border-radius: 10px; color: #cbd5e1; background: linear-gradient(135deg,rgba(51,65,85,.82),rgba(30,41,59,.96)); cursor: pointer; transition: .2s ease; }
    .helpline-sidebar-card:hover { border-color: #f97316; background: linear-gradient(135deg,rgba(71,85,105,.9),rgba(30,41,59,.98)); box-shadow: 0 5px 14px rgba(249,115,22,.18); }
    .helpline-sidebar-top { display: flex; justify-content: space-between; gap: 8px; padding-bottom: 7px; margin-bottom: 7px; border-bottom: 1px dashed rgba(253,186,116,.35); }
    .helpline-sidebar-title { color: #f8fafc; font-size: 12px; font-weight: 700; }
    .helpline-sidebar-title i { color: #f97316; margin-right: 5px; }
    .helpline-sidebar-status { color: #4ade80; font-size: 10px; font-weight: 700; }
    .helpline-sidebar-times { display: flex; flex-wrap: wrap; gap: 4px 8px; color: #94a3b8; font-size: 10px; }
    .helpline-sidebar-times strong { color: #e2e8f0; }
    .helpline-login-strip { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 10px 13px; margin-top: 14px; border: 1px dashed #fdba74; border-radius: 12px; color: #334155; background: #fff8f2; font-size: 12px; }
    .helpline-login-strip strong { color: #ea580c; }
    .helpline-login-strip a { color: #1b2850; font-weight: 700; text-decoration: none; white-space: nowrap; }
    [data-theme="dark"] .helpline-modal-body, [data-theme="dark"] .helpline-hours-card, [data-theme="dark"] .helpline-contact-list { background: #1e293b; border-color: #334155; }
    [data-theme="dark"] .helpline-hours-row, [data-theme="dark"] .helpline-contact-item { border-color: #334155; }
    [data-theme="dark"] .helpline-hours-day, [data-theme="dark"] .helpline-hours-time, [data-theme="dark"] .helpline-contact-value { color: #f1f5f9; }
    [data-theme="dark"] .helpline-live-hint { color: #cbd5e1; }
    .crm-sidebar.collapsed .helpline-sidebar-card { display: none; }
    @media (max-width: 575.98px) {
        .helpline-modal .modal-dialog { margin: .75rem auto; max-width: calc(100vw - 1.5rem); }
        .helpline-contact-item { align-items: flex-start; }
        .helpline-contact-actions { flex-direction: column; }
        .helpline-login-strip { align-items: flex-start; flex-direction: column; }
    }
</style>

<div class="modal fade helpline-modal" id="helplineSupportModal" tabindex="-1" aria-labelledby="helplineSupportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="helpline-modal-header">
                <div class="helpline-header-brand">
                    <span class="helpline-headset-badge"><i class="fas fa-headset"></i></span>
                    <div class="helpline-header-text">
                        <h5 id="helplineSupportModalLabel">Customer Helpline &amp; Support</h5>
                        <p>{{ $helpline['company_name'] ?? 'Fablead Developers Technolab' }}</p>
                    </div>
                </div>
                <button type="button" class="helpline-modal-close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
            </div>
            <div class="helpline-modal-body">
                <div id="helplineLiveBanner" class="helpline-live-banner {{ $isOpen ? 'is-open' : 'is-closed' }}">
                    <p id="helplineLiveHint" class="helpline-live-hint">{{ $hint }}</p>
                    <span id="helplineStatusPill" class="helpline-status-pill {{ $isOpen ? 'is-open' : 'is-closed' }}">
                        <span class="helpline-pulse-dot {{ $isOpen ? 'is-open' : 'is-closed' }}"></span>
                        <span id="helplineStatusText">{{ $isOpen ? 'Online Now' : 'Offline' }}</span>
                    </span>
                </div>
                <div class="helpline-section-title">
                    <span><i class="far fa-clock me-1"></i> Support Timings</span>
                    <span class="helpline-current-time"><span id="helplineCurrentTime">{{ $now->format('g:i:s A') }}</span> {{ $timezoneLabel }}</span>
                </div>
                <div class="helpline-hours-card">
                    @foreach(['mon_fri' => 'briefcase', 'saturday' => 'calendar-day', 'sunday' => 'calendar-times'] as $key => $icon)
                        <div class="helpline-hours-row {{ $key === 'sunday' ? 'is-sunday' : '' }}" data-helpline-day="{{ $key }}">
                            <div class="helpline-hours-day">
                                <i class="fas fa-{{ $icon }}"></i>
                                <span>{{ $schedule[$key]['label'] ?? ucfirst($key) }}</span>
                                <span class="helpline-today-tag {{ $todayKey === $key ? '' : 'd-none' }}">Today</span>
                            </div>
                            <span class="helpline-hours-time">{{ $schedule[$key]['time_text'] ?? 'Closed' }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="helpline-section-title"><span><i class="fas fa-phone-volume me-1"></i> Reach Us</span></div>
                <div class="helpline-contact-list">
                    <div class="helpline-contact-item">
                        <div class="helpline-contact-left">
                            <span class="helpline-contact-icon phone"><i class="fas fa-phone-alt"></i></span>
                            <div class="helpline-contact-meta">
                                <span class="helpline-contact-label">Helpline Number</span>
                                <a href="tel:{{ $helpline['phone_href'] }}" class="helpline-contact-value">{{ $helpline['phone'] }}</a>
                            </div>
                        </div>
                        <div class="helpline-contact-actions">
                            <button type="button" class="helpline-action-btn" id="copyHelplinePhone" data-phone="{{ $helpline['phone'] }}"><i class="far fa-copy"></i> Copy</button>
                            <a href="tel:{{ $helpline['phone_href'] }}" class="helpline-action-btn primary"><i class="fas fa-phone"></i> Call</a>
                        </div>
                    </div>
                    <div class="helpline-contact-item">
                        <div class="helpline-contact-left">
                            <span class="helpline-contact-icon whatsapp"><i class="fab fa-whatsapp"></i></span>
                            <div class="helpline-contact-meta">
                                <span class="helpline-contact-label">WhatsApp Support</span>
                                <span class="helpline-contact-value">{{ $helpline['whatsapp_display'] }}</span>
                            </div>
                        </div>
                        <div class="helpline-contact-actions">
                            <a href="https://wa.me/{{ $helpline['whatsapp'] }}?text={{ urlencode('Hello, I need assistance with the Insurance CRM.') }}" target="_blank" rel="noopener noreferrer" class="helpline-action-btn whatsapp"><i class="fab fa-whatsapp"></i> Chat</a>
                        </div>
                    </div>
                    <div class="helpline-contact-item">
                        <div class="helpline-contact-left">
                            <span class="helpline-contact-icon email"><i class="fas fa-envelope"></i></span>
                            <div class="helpline-contact-meta">
                                <span class="helpline-contact-label">Email Support</span>
                                <a href="mailto:{{ $helpline['email'] }}" class="helpline-contact-value">{{ $helpline['email'] }}</a>
                            </div>
                        </div>
                        <div class="helpline-contact-actions">
                            <a href="mailto:{{ $helpline['email'] }}?subject={{ urlencode('Insurance CRM Helpline Support Request') }}" class="helpline-action-btn"><i class="far fa-paper-plane"></i> Mail</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const schedule = @json($schedule);
        const timezone = @json($timezone);
        const timezoneLabel = @json($timezoneLabel);
        const modal = document.getElementById('helplineSupportModal');
        if (modal && modal.parentElement !== document.body) document.body.appendChild(modal);

        function parts() {
            try {
                const formatter = new Intl.DateTimeFormat('en-US', {
                    timeZone: timezone, weekday: 'short', hour: '2-digit', minute: '2-digit', hour12: false
                });
                const values = Object.fromEntries(formatter.formatToParts(new Date()).map(part => [part.type, part.value]));
                const days = { Sun: 0, Mon: 1, Tue: 2, Wed: 3, Thu: 4, Fri: 5, Sat: 6 };
                return { day: days[values.weekday], minutes: ((values.hour === '24' ? 0 : Number(values.hour)) * 60) + Number(values.minute) };
            } catch (error) {
                const now = new Date();
                return { day: now.getDay(), minutes: (now.getHours() * 60) + now.getMinutes() };
            }
        }

        function refresh() {
            const current = parts();
            const key = current.day === 0 ? 'sunday' : (current.day === 6 ? 'saturday' : 'mon_fri');
            const today = schedule[key] || {};
            const open = !today.is_closed && Number.isFinite(today.start_minutes) && Number.isFinite(today.end_minutes)
                ? current.minutes >= today.start_minutes && current.minutes < today.end_minutes
                : !today.is_closed;
            const banner = document.getElementById('helplineLiveBanner');
            const pill = document.getElementById('helplineStatusPill');
            const dot = pill?.querySelector('.helpline-pulse-dot');
            banner?.classList.toggle('is-open', open);
            banner?.classList.toggle('is-closed', !open);
            pill?.classList.toggle('is-open', open);
            pill?.classList.toggle('is-closed', !open);
            dot?.classList.toggle('is-open', open);
            dot?.classList.toggle('is-closed', !open);
            const status = document.getElementById('helplineStatusText');
            if (status) status.textContent = open ? 'Online Now' : 'Offline';
            document.querySelectorAll('.helpline-sidebar-status').forEach(el => el.textContent = open ? 'Online' : 'Closed');
            document.querySelectorAll('[data-helpline-day]').forEach(row => row.querySelector('.helpline-today-tag')?.classList.toggle('d-none', row.dataset.helplineDay !== key));
            try {
                document.getElementById('helplineCurrentTime').textContent = new Intl.DateTimeFormat('en-US', {
                    timeZone: timezone, hour: 'numeric', minute: '2-digit', second: '2-digit', hour12: true
                }).format(new Date()).toUpperCase();
            } catch (error) {}
        }

        refresh();
        setInterval(refresh, 1000);
        modal?.addEventListener('show.bs.modal', refresh);

        const copyButton = document.getElementById('copyHelplinePhone');
        copyButton?.addEventListener('click', async function () {
            try {
                await navigator.clipboard.writeText(this.dataset.phone || '');
                this.innerHTML = '<i class="fas fa-check"></i> Copied';
                setTimeout(() => this.innerHTML = '<i class="far fa-copy"></i> Copy', 1800);
            } catch (error) {}
        });
    });
</script>
@endif
