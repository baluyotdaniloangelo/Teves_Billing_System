@extends('layouts.layout')
@section('body_class', 'nc-shell')

@section('content')
<main id="main" class="main nc-center">
    <header class="nc-page-heading">
        <div><p class="nc-eyebrow">WORKSPACE / UPDATES</p><h1>Notification <span>Center</span></h1><p>Review current items and find older reminders in the archive.</p></div>
        <div class="nc-heading-actions"><a class="nc-manage-link" href="{{ route('reminder') }}"><i class="bi bi-calendar-check"></i> Manage reminders</a>@if($data->user_type === 'SUAdmin')<a class="nc-manage-link" href="{{ route('notifications.popup-settings') }}"><i class="bi bi-sliders" aria-hidden="true"></i> Notification settings</a>@endif</div>
    </header>

    <section class="nc-category-grid" aria-label="Notification categories">
        @if($finance)
        <a href="{{ route('collectibles.index') }}"><i class="bi bi-file-earmark-text"></i><span><strong>For Billing</strong><small>Billing records awaiting receivable</small></span><b>{{ number_format($finance['for_billing']) }}</b></a>
        <a href="{{ route('collectibles.index') }}"><i class="bi bi-cash-stack"></i><span><strong>Open Receivables</strong><small>Records with remaining balance</small></span><b>{{ number_format($finance['open_receivables']) }}</b></a>
        @endif
        <a href="{{ route('lpg.starting-audits.notifications') }}"><i class="bi bi-clipboard-check"></i><span><strong>LPG Audit Notifications</strong><small>View audit updates and approvals</small></span></a>
    </section>

    <section class="nc-center-card">
        <div class="nc-center-top"><div><h2>Reminders</h2><p>Reminders older than 30 days move to Archive automatically. You can also archive one yourself.</p></div><a href="{{ route('lpg.starting-audits.notifications') }}">LPG audit notifications <i class="bi bi-arrow-up-right"></i></a></div>
        <nav class="nc-tabs" aria-label="Reminder views"><a class="{{ $tab === 'active' ? 'is-active' : '' }}" href="{{ route('notifications.index') }}">Current <span>{{ $active->total() }}</span></a><a class="{{ $tab === 'archive' ? 'is-active' : '' }}" href="{{ route('notifications.index', ['tab' => 'archive']) }}">Archive <span>{{ $archived->total() }}</span></a></nav>
        @php $items = $tab === 'archive' ? $archived : $active; @endphp
        <div class="nc-center-list">
            @forelse($items as $reminder)
            <article class="nc-center-item {{ (int) $reminder->is_read === 0 && $tab === 'active' ? 'is-unread' : '' }}">
                <span class="nc-center-item-icon"><i class="bi bi-bell"></i></span>
                <div class="nc-center-item-copy"><h3>{{ $reminder->reminders_title }}</h3><p>{{ $reminder->reminders_content }}</p><small>{{ $reminder->reminder_date ? \Carbon\Carbon::parse($reminder->reminder_date)->format('M d, Y · g:i A') : 'No date' }}</small></div>
                <div class="nc-center-actions"><button type="button" class="nc-view-reminder" data-id="{{ $reminder->reminder_id }}" data-title="{{ $reminder->reminders_title }}" data-content="{{ $reminder->reminders_content }}" data-date="{{ $reminder->reminder_date }}">View</button>@if($tab === 'active')<form method="post" action="{{ route('notifications.reminders.archive', $reminder->reminder_id) }}">@csrf<button type="submit" title="Archive reminder" aria-label="Archive {{ $reminder->reminders_title }}"><i class="bi bi-archive"></i></button></form>@endif</div>
            </article>
            @empty
            <div class="nc-center-empty"><i class="bi bi-inbox"></i><strong>{{ $tab === 'archive' ? 'Archive is empty' : 'No current reminders' }}</strong><span>{{ $tab === 'archive' ? 'Older and archived reminders will appear here.' : 'You are up to date.' }}</span></div>
            @endforelse
        </div>
        @if($items->hasPages())<div class="nc-center-pagination">{{ $items->links('pagination::bootstrap-4') }}</div>@endif
    </section>
</main>
@endsection
