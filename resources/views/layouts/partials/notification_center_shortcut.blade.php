<li class="nav-item dropdown nc-nav">
    <a class="nav-link nav-icon" id="nc-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Open notifications">
        <i class="bi bi-bell" aria-hidden="true"></i><span class="badge badge-number" id="nc-badge" hidden>0</span>
    </a>
    <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow nc-menu" id="nc-menu"
         data-feed-url="{{ route('getTopReminders', [], false) }}"
         data-read-url="{{ route('mark_as_read', [], false) }}"
         data-archive-url="{{ route('notifications.reminders.archive', '__ID__', false) }}"
         data-login-popup-check-url="{{ route('notifications.login-popup.check', [], false) }}"
         data-session-popup-enabled="{{ count(session('login_reminder_popup_recurring_categories', [])) > 0 ? '1' : '0' }}"
         data-audit-count-url="{{ route('lpg.starting-audits.notifications.count', [], false) }}"
         data-collectibles-url="{{ route('collectibles.index', [], false) }}"
         data-user-id="{{ session('loginID') }}">
        <div class="nc-menu-head"><div><strong>Notifications</strong><small id="nc-summary">Loading…</small></div><a href="{{ route('notifications.index') }}">View all</a></div>
        <div class="nc-menu-scroll" id="nc-items" role="list" aria-label="Recent notifications"><p class="nc-empty">Loading notifications…</p></div>
        <div class="nc-menu-foot"><a href="{{ route('notifications.index', ['tab' => 'archive']) }}"><i class="bi bi-archive" aria-hidden="true"></i> Archive</a><a href="{{ route('lpg.starting-audits.notifications') }}"><i class="bi bi-bell" aria-hidden="true"></i> LPG audits</a></div>
    </div>
</li>
