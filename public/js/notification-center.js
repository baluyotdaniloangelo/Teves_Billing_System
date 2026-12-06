(() => {
    const menu = document.getElementById('nc-menu');
    if (!menu) return;

    const list = document.getElementById('nc-items');
    const badge = document.getElementById('nc-badge');
    const summary = document.getElementById('nc-summary');
    const toggle = document.getElementById('nc-toggle');
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
    let auditUnread = 0;
    let reminderUnread = 0;
    let financeTotal = 0;
    let bellSoundEnabled = true;
    let bellRepeatMinutes = 60;
    let audioContext = null;
    let audioUnlocked = false;
    let alertActive = false;
    let lastBellSoundAt = 0;
    let popupCheckInProgress = false;
    let popupSoundPending = false;
    const bellSoundKey = `teves.notification.bell.lastSound.${menu.dataset.userId || 'current-user'}`;

    function persistLastSoundAt(value) {
        lastBellSoundAt = value;
        try { localStorage.setItem(bellSoundKey, String(value)); } catch { /* Continue for this page if storage is unavailable. */ }
    }

    function readLastSoundAt() {
        try { return Number(localStorage.getItem(bellSoundKey)) || 0; } catch { return 0; }
    }

    function playBellSound(updateSchedule = true) {
        if (!audioContext || audioContext.state !== 'running') return false;

        const startAt = audioContext.currentTime;
        [880, 1175].forEach((frequency, index) => {
            const oscillator = audioContext.createOscillator();
            const volume = audioContext.createGain();
            const noteStart = startAt + index * 0.13;
            oscillator.type = 'sine';
            oscillator.frequency.setValueAtTime(frequency, noteStart);
            volume.gain.setValueAtTime(0.0001, noteStart);
            volume.gain.exponentialRampToValueAtTime(0.12, noteStart + 0.025);
            volume.gain.exponentialRampToValueAtTime(0.0001, noteStart + 0.28);
            oscillator.connect(volume);
            volume.connect(audioContext.destination);
            oscillator.start(noteStart);
            oscillator.stop(noteStart + 0.3);
        });

        if (updateSchedule) persistLastSoundAt(Date.now());
        return true;
    }

    async function unlockAudio() {
        if (audioUnlocked) return;
        const AudioContextClass = window.AudioContext || window.webkitAudioContext;
        if (!AudioContextClass) return;

        try {
            audioContext = audioContext || new AudioContextClass();
            await audioContext.resume();
            audioUnlocked = audioContext.state === 'running';
            if (!audioUnlocked) return;
            if (popupSoundPending && bellSoundEnabled) {
                popupSoundPending = false;
                playBellSound(true);
            } else {
                popupSoundPending = false;
                checkBellSound();
            }
        } catch { /* Browsers may still block audio until another user gesture. */ }
    }

    function requestReminderPopupSound() {
        if (!bellSoundEnabled) return;
        if (!audioContext || audioContext.state !== 'running') {
            popupSoundPending = true;
            return;
        }
        popupSoundPending = false;
        playBellSound(true);
    }

    function checkBellSound() {
        if (!alertActive || !bellSoundEnabled || !audioUnlocked) return;
        const intervalMs = bellRepeatMinutes * 60 * 1000;
        if (Date.now() - lastBellSoundAt >= intervalMs) playBellSound();
    }

    function setBellSettings(settings) {
        if (!settings) return;
        bellSoundEnabled = Boolean(settings.sound_enabled);
        const minutes = Number(settings.repeat_interval_minutes);
        bellRepeatMinutes = Number.isFinite(minutes) && minutes >= 5 ? Math.min(minutes, 1440) : 60;
        if (!bellSoundEnabled) popupSoundPending = false;
        else if (popupSoundPending && audioUnlocked) {
            popupSoundPending = false;
            playBellSound(true);
            return;
        }
        checkBellSound();
    }

    function updateBadge() {
        const total = auditUnread + reminderUnread + financeTotal;
        badge.hidden = total === 0;
        badge.textContent = total.toLocaleString();
        toggle.classList.toggle('nc-alert-active', total > 0);
        toggle.setAttribute('aria-label', total > 0 ? `Open notifications, ${total.toLocaleString()} total items` : 'Open notifications');
        summary.textContent = `${financeTotal.toLocaleString()} collectible items · ${reminderUnread + auditUnread} unread alert${reminderUnread + auditUnread === 1 ? '' : 's'}`;

        const wasActive = alertActive;
        alertActive = total > 0;
        if (!alertActive) {
            lastBellSoundAt = 0;
            try { localStorage.removeItem(bellSoundKey); } catch { /* Ignore blocked storage. */ }
        } else if (!wasActive) {
            lastBellSoundAt = readLastSoundAt();
            if (!lastBellSoundAt) persistLastSoundAt(Date.now());
        }
        checkBellSound();
    }

    function item(tag, className, text) {
        const el = document.createElement(tag);
        el.className = className;
        if (text !== undefined) el.textContent = text;
        return el;
    }

    function showReminder(reminder) {
        document.getElementById('view_title').textContent = reminder.reminders_title || '';
        document.getElementById('view_content').textContent = reminder.reminders_content || '';
        document.getElementById('view_date').textContent = reminder.reminder_date || '';
        window.bootstrap.Modal.getOrCreateInstance(document.getElementById('viewReminderModal')).show();
        if (Number(reminder.is_read) === 0) {
            post(menu.dataset.readUrl, { reminder_id: reminder.reminder_id }).then(refresh).catch(() => {});
        }
    }

    async function post(url, body) {
        const response = await fetch(url, {
            method: 'POST', credentials: 'same-origin',
            headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify(body)
        });
        if (!response.ok) throw new Error('Notification request failed');
        return response.json();
    }

    function render(finance, reminders) {
        const previousScroll = list.scrollTop;
        list.replaceChildren();
        if (finance) {
            list.append(item('div', 'nc-group-label', 'Collectibles'));
            [['For Billing', finance.for_billing, 'bi-file-earmark-text'], ['Open Receivables', finance.open_receivables, 'bi-cash-stack']].forEach(([label, count, icon]) => {
                const link = item('a', 'nc-category');
                link.href = menu.dataset.collectiblesUrl;
                const image = item('i', `bi ${icon}`);
                image.setAttribute('aria-hidden', 'true');
                const copy = item('span', '');
                copy.append(item('strong', '', label), item('small', '', 'View branch and client summary'));
                link.append(image, copy, item('b', '', String(count || 0)));
                list.append(link);
            });
        }
        list.append(item('div', 'nc-group-label', 'Recent reminders'));
        if (!reminders.length) list.append(item('p', 'nc-empty', 'No current reminders.'));
        reminders.forEach(reminder => {
            const row = item('div', `nc-reminder${Number(reminder.is_read) === 0 ? ' is-unread' : ''}`);
            const icon = item('i', 'bi bi-bell');
            icon.setAttribute('aria-hidden', 'true');
            const copy = item('div', 'nc-reminder-copy');
            copy.append(item('strong', '', reminder.reminders_title || 'Reminder'), item('p', 'nc-reminder-snippet', reminder.reminders_content || ''), item('small', '', reminder.reminder_date || ''));
            const actions = item('div', 'nc-reminder-actions');
            const view = item('button', '', 'View');
            view.type = 'button';
            view.addEventListener('click', () => showReminder(reminder));
            const archive = item('button', '', 'Archive');
            archive.type = 'button';
            archive.addEventListener('click', async () => {
                archive.disabled = true;
                try { await post(menu.dataset.archiveUrl.replace('__ID__', encodeURIComponent(reminder.reminder_id)), {}); await refresh(); }
                catch { archive.disabled = false; }
            });
            actions.append(view, archive);
            row.append(icon, copy, actions);
            list.append(row);
        });
        list.scrollTop = previousScroll;
    }

    async function refresh() {
        try {
            const response = await fetch(menu.dataset.feedUrl, { credentials: 'same-origin', headers: { 'Accept': 'application/json' } });
            if (!response.ok) throw new Error('Notification feed failed');
            const data = await response.json();
            reminderUnread = Number(data.unread || 0);
            financeTotal = data.finance ? Number(data.finance.for_billing || 0) + Number(data.finance.open_receivables || 0) : 0;
            setBellSettings(data.bellAlert);
            render(data.finance, data.reminders || []);
            updateBadge();
        } catch { list.replaceChildren(item('p', 'nc-empty', 'Notifications could not be loaded.')); }
    }

    async function refreshAuditCount() {
        try {
            const response = await fetch(menu.dataset.auditCountUrl, { credentials: 'same-origin', headers: { 'Accept': 'application/json' } });
            if (!response.ok) return;
            auditUnread = Number((await response.json()).unread || 0);
            updateBadge();
        } catch { /* Other notification categories still load. */ }
    }

    async function checkRecurringLoginPopup() {
        if (popupCheckInProgress || document.visibilityState === 'hidden' || menu.dataset.sessionPopupEnabled !== '1' || !menu.dataset.loginPopupCheckUrl) return;
        if (document.getElementById('coLoginReminderModal')?.classList.contains('show')) return;
        popupCheckInProgress = true;
        try {
            const response = await fetch(menu.dataset.loginPopupCheckUrl, {
                credentials: 'same-origin',
                headers: { 'Accept': 'application/json' }
            });
            if (!response.ok) return;
            const data = await response.json();
            if (!data.show || !data.html || !window.bootstrap?.Modal) return;

            document.getElementById('coLoginReminderModal')?.remove();
            const container = document.createElement('div');
            container.innerHTML = data.html.trim();
            const modalElement = container.firstElementChild;
            if (!modalElement) return;
            document.body.append(modalElement);
            modalElement.addEventListener('hidden.bs.modal', () => modalElement.remove(), { once: true });
            window.bootstrap.Modal.getOrCreateInstance(modalElement, {
                backdrop: 'static',
                keyboard: false
            }).show();
        } catch { /* The next polling interval can retry if the request fails. */ }
        finally { popupCheckInProgress = false; }
    }

    document.querySelectorAll('.nc-view-reminder').forEach(button => {
        button.addEventListener('click', () => showReminder({
            reminder_id: Number(button.dataset.id), reminders_title: button.dataset.title,
            reminders_content: button.dataset.content, reminder_date: button.dataset.date, is_read: 0
        }));
    });
    document.getElementById('nc-toggle').addEventListener('shown.bs.dropdown', refresh);
    document.addEventListener('shown.bs.modal', event => {
        if (event.target?.id === 'coLoginReminderModal') requestReminderPopupSound();
    });
    const testSoundButton = document.querySelector('[data-nc-test-sound]');
    if (testSoundButton) {
        testSoundButton.addEventListener('click', async () => {
            await unlockAudio();
            playBellSound(false);
        });
    }
    const unlockOnInteraction = async () => {
        await unlockAudio();
        if (audioUnlocked) {
            document.removeEventListener('pointerdown', unlockOnInteraction);
            document.removeEventListener('keydown', unlockOnInteraction);
        }
    };
    document.addEventListener('pointerdown', unlockOnInteraction);
    document.addEventListener('keydown', unlockOnInteraction);
    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'visible') checkRecurringLoginPopup();
    });
    refresh();
    refreshAuditCount();
    checkRecurringLoginPopup();
    setInterval(refresh, 60000);
    setInterval(refreshAuditCount, 60000);
    setInterval(checkRecurringLoginPopup, 30000);
    setInterval(checkBellSound, 15000);
})();
