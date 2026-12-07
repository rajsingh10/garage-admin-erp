@php
    $helpline = helpline_settings();
    $helplineActive = (bool) ($helpline['is_active'] ?? true);
@endphp

@if ($helplineActive)
@php
    $schedule = (array) ($helpline['schedule'] ?? []);
    $istNow = \Carbon\Carbon::now('Asia/Kolkata');
    $dow = (int) $istNow->dayOfWeek;
    $nowMinutes = ($istNow->hour * 60) + $istNow->minute;

    $todayKey = $dow === 0 ? 'sunday' : ($dow === 6 ? 'saturday' : 'mon_fri');
    $todaySlot = (array) ($schedule[$todayKey] ?? []);

    $isOnlineNow = false;
    if (empty($todaySlot['is_closed']) && isset($todaySlot['start_minutes'], $todaySlot['end_minutes'])) {
        $isOnlineNow = $nowMinutes >= (int) $todaySlot['start_minutes'] && $nowMinutes < (int) $todaySlot['end_minutes'];
    }

    $hintText = 'Support is currently offline.';
    if ($isOnlineNow && !empty($todaySlot['start_text']) && !empty($todaySlot['end_text'])) {
        $hintText = 'Support team is available now (' . $todaySlot['start_text'] . ' – ' . $todaySlot['end_text'] . ' IST)';
    } elseif (empty($todaySlot['is_closed']) && isset($todaySlot['start_minutes']) && $nowMinutes < (int) $todaySlot['start_minutes'] && !empty($todaySlot['start_text'])) {
        $hintText = 'Support opens today at ' . $todaySlot['start_text'] . ' IST';
    } else {
        $dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        for ($offset = 1; $offset <= 7; $offset++) {
            $nextDow = ($dow + $offset) % 7;
            $nextKey = $nextDow === 0 ? 'sunday' : ($nextDow === 6 ? 'saturday' : 'mon_fri');
            $nextSlot = (array) ($schedule[$nextKey] ?? []);
            if (empty($nextSlot['is_closed']) && !empty($nextSlot['start_text']) && !empty($nextSlot['end_text'])) {
                $dayLabel = $offset === 1 ? 'Tomorrow' : $dayNames[$nextDow];
                $hintText = 'Support is offline. Next available: ' . $dayLabel . ' (' . $nextSlot['start_text'] . ' – ' . $nextSlot['end_text'] . ' IST)';
                break;
            }
        }
    }
@endphp

<div class="modal fade" id="helplineModal" tabindex="-1" aria-labelledby="helplineModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
        <div class="modal-content" style="border-radius: 16px; border: none; overflow: hidden; box-shadow: 0 20px 50px rgba(15, 23, 42, 0.2);">
            <div class="modal-header" style="background: linear-gradient(135deg, #1b2850 0%, #2b3d75 100%); color: #fff; border-bottom: none; padding: 18px 20px;">
                <div>
                    <h5 class="modal-title d-flex align-items-center gap-2 mb-1" id="helplineModalLabel" style="font-weight: 700; font-size: 16px; color: #fff;">
                        <i class="fas fa-headset" style="color: #ff9f43;"></i>
                        <span>{{ $helpline['company_name'] ?? 'Fablead Developers Technolab' }}</span>
                    </h5>
                    <div class="d-flex align-items-center gap-2">
                        <span id="helplineModalStatusPill" class="helpline-status-pill {{ $isOnlineNow ? 'online' : 'offline' }}">
                            <span class="helpline-pill-dot"></span>
                            <span id="helplineModalStatusText">{{ $isOnlineNow ? 'Online Now' : 'Offline' }}</span>
                        </span>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body" style="padding: 18px 20px; background: #fff;">
                <div id="helplineModalStatusHint" style="font-size: 12.5px; color: #475569; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 9px 12px; margin-bottom: 14px;">
                    {{ $hintText }}
                </div>

                <div class="d-flex flex-column gap-2 mb-3">
                    <a href="{{ $helpline['phone_href'] ?? 'tel:+919824734531' }}" class="helpline-contact-row">
                        <span class="helpline-contact-icon" style="background: #fff7ed; color: #ea580c;">
                            <i class="fas fa-phone-alt"></i>
                        </span>
                        <div class="flex-grow-1 min-w-0">
                            <div class="helpline-contact-label">Helpline Number</div>
                            <div class="helpline-contact-value">{{ $helpline['phone'] ?? '+91 9824734531' }}</div>
                        </div>
                        <i class="fas fa-chevron-right text-muted" style="font-size: 11px;"></i>
                    </a>

                    <a href="https://wa.me/{{ $helpline['whatsapp'] ?? '919824734531' }}" target="_blank" rel="noopener noreferrer" class="helpline-contact-row">
                        <span class="helpline-contact-icon" style="background: #ecfdf5; color: #16a34a;">
                            <i class="fab fa-whatsapp"></i>
                        </span>
                        <div class="flex-grow-1 min-w-0">
                            <div class="helpline-contact-label">WhatsApp Support</div>
                            <div class="helpline-contact-value">{{ $helpline['whatsapp_display'] ?? ($helpline['phone'] ?? '+91 9824734531') }}</div>
                        </div>
                        <i class="fas fa-external-link-alt text-muted" style="font-size: 11px;"></i>
                    </a>

                    <a href="mailto:{{ $helpline['email'] ?? 'info@fableadtechnolabs.com' }}" class="helpline-contact-row">
                        <span class="helpline-contact-icon" style="background: #eff6ff; color: #2563eb;">
                            <i class="fas fa-envelope"></i>
                        </span>
                        <div class="flex-grow-1 min-w-0">
                            <div class="helpline-contact-label">Support Email</div>
                            <div class="helpline-contact-value">{{ $helpline['email'] ?? 'info@fableadtechnolabs.com' }}</div>
                        </div>
                        <i class="fas fa-chevron-right text-muted" style="font-size: 11px;"></i>
                    </a>
                </div>

                <div style="background: #fffaf5; border: 1px dashed #fdba74; border-radius: 12px; padding: 12px 14px;">
                    <div style="font-size: 12px; font-weight: 700; color: #c2410c; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.4px;">
                        <i class="far fa-clock me-1"></i> Support Timings (IST)
                    </div>
                    <div class="helpline-timing-row">
                        <span>Mon – Fri</span>
                        <strong>{{ $helpline['monday_friday_timing'] ?? '10:00 AM – 6:00 PM' }}</strong>
                    </div>
                    <div class="helpline-timing-row">
                        <span>Saturday</span>
                        <strong>{{ $helpline['saturday_timing'] ?? '10:00 AM – 1:00 PM' }}</strong>
                    </div>
                    <div class="helpline-timing-row mb-0">
                        <span>Sunday</span>
                        <strong>{{ $helpline['sunday_timing'] ?? 'Closed' }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .helpline-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 999px;
    }
    .helpline-status-pill.online {
        background: rgba(34, 197, 94, 0.2);
        color: #86efac;
    }
    .helpline-status-pill.offline {
        background: rgba(248, 113, 113, 0.2);
        color: #fca5a5;
    }
    .helpline-pill-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }
    .helpline-contact-row {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
        border: 1px solid #eef2f7;
        border-radius: 12px;
        text-decoration: none !important;
        color: #1e293b;
        transition: all 0.2s ease;
        background: #fff;
    }
    .helpline-contact-row:hover {
        border-color: #ff9f43;
        background: #fffcf8;
        transform: translateY(-1px);
    }
    .helpline-contact-icon {
        width: 36px;
        height: 36px;
        min-width: 36px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
    }
    .helpline-contact-label {
        font-size: 11px;
        color: #64748b;
        font-weight: 500;
    }
    .helpline-contact-value {
        font-size: 13.5px;
        font-weight: 700;
        color: #1b2850;
        word-break: break-word;
    }
    .helpline-timing-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 12.5px;
        color: #475569;
        margin-bottom: 5px;
    }
    .helpline-timing-row strong {
        color: #1b2850;
        font-weight: 700;
    }
</style>

<script>
    (function() {
        const helplineSchedule = @json($schedule);

        function getIstDate() {
            const now = new Date();
            try {
                return new Date(now.toLocaleString('en-US', { timeZone: 'Asia/Kolkata' }));
            } catch (e) {
                return now;
            }
        }

        function refreshHelplineStatus() {
            if (!helplineSchedule || typeof helplineSchedule !== 'object') return;

            const istNow = getIstDate();
            const dow = istNow.getDay(); // 0=Sun, 1..5=Mon-Fri, 6=Sat
            const mins = (istNow.getHours() * 60) + istNow.getMinutes();

            const todayKey = dow === 0 ? 'sunday' : (dow === 6 ? 'saturday' : 'mon_fri');
            const todaySlot = helplineSchedule[todayKey] || {};

            const hasValidWindow = !todaySlot.is_closed
                && todaySlot.start_minutes !== null && todaySlot.start_minutes !== undefined
                && todaySlot.end_minutes !== null && todaySlot.end_minutes !== undefined;

            const isOnline = hasValidWindow
                && mins >= Number(todaySlot.start_minutes)
                && mins < Number(todaySlot.end_minutes);

            const statusPill = document.getElementById('helplineModalStatusPill');
            const statusText = document.getElementById('helplineModalStatusText');
            const statusHint = document.getElementById('helplineModalStatusHint');
            const headerDot = document.getElementById('headerHelplineDot');
            const menuBadge = document.getElementById('menuHelplineBadge');
            const mobileBadge = document.getElementById('mobileMenuHelplineBadge');

            if (statusPill) {
                statusPill.classList.toggle('online', isOnline);
                statusPill.classList.toggle('offline', !isOnline);
            }
            if (statusText) {
                statusText.textContent = isOnline ? 'Online Now' : 'Offline';
            }
            if (headerDot) {
                headerDot.style.backgroundColor = isOnline ? '#22c55e' : '#ef4444';
            }
            [menuBadge, mobileBadge].forEach(function(badge) {
                if (!badge) return;
                badge.textContent = isOnline ? 'Online' : 'Closed';
                badge.style.backgroundColor = isOnline ? '#dcfce7' : '#fee2e2';
                badge.style.color = isOnline ? '#15803d' : '#b91c1c';
            });

            if (statusHint) {
                let hint = 'Support is currently offline.';
                if (isOnline && todaySlot.start_text && todaySlot.end_text) {
                    hint = 'Support team is available now (' + todaySlot.start_text + ' – ' + todaySlot.end_text + ' IST)';
                } else if (hasValidWindow && mins < Number(todaySlot.start_minutes) && todaySlot.start_text) {
                    hint = 'Support opens today at ' + todaySlot.start_text + ' IST';
                } else {
                    const dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                    for (let offset = 1; offset <= 7; offset++) {
                        const nextDow = (dow + offset) % 7;
                        const nextKey = nextDow === 0 ? 'sunday' : (nextDow === 6 ? 'saturday' : 'mon_fri');
                        const nextSlot = helplineSchedule[nextKey] || {};
                        if (!nextSlot.is_closed && nextSlot.start_text && nextSlot.end_text) {
                            const dayLabel = offset === 1 ? 'Tomorrow' : dayNames[nextDow];
                            hint = 'Support is offline. Next available: ' + dayLabel + ' (' + nextSlot.start_text + ' – ' + nextSlot.end_text + ' IST)';
                            break;
                        }
                    }
                }
                statusHint.textContent = hint;
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            refreshHelplineStatus();
            setInterval(refreshHelplineStatus, 60000);
        });
        window.refreshHelplineStatus = refreshHelplineStatus;
    })();
</script>
@endif
