@extends('layouts.layout')
@section('body_class', 'collectibles-shell')

@push('page_styles')
<link href="{{ asset('style/collectibles.css') }}?v={{ filemtime(public_path('style/collectibles.css')) }}" rel="stylesheet">
@endpush

@push('page_scripts')
<script src="{{ asset('js/login-reminder-popup.js') }}?v={{ filemtime(public_path('js/login-reminder-popup.js')) }}"></script>
@endpush

@section('content')
<main id="main" class="main collectibles-page">
    <header class="co-heading">
        <div><p class="co-eyebrow">FINANCE / COLLECTIONS</p><h1>Collectibles <span>Reminders</span></h1><p>Review the items assigned to your account after login.</p></div>
        <span class="co-asof"><i class="bi bi-shield-check" aria-hidden="true"></i> Branch access is applied</span>
    </header>

    <section class="co-panel co-reminder-landing-card">
        <span class="co-login-reminder-icon co-reminder-teal"><i class="bi bi-bell" aria-hidden="true"></i></span>
        <div class="co-reminder-landing-copy"><h2>Your reminder is ready</h2><p>Use a shortcut below to review an item. The same reminders will appear again based on their configured schedule.</p></div>
        <div class="co-reminder-landing-actions">
            @if(isset($loginReminderPopup['needs_billing']))<a class="btn co-reminder-review-primary" href="{{ route('billing') }}">Open Billing</a>@endif
            @if(isset($loginReminderPopup['post_dated_checks']))<a class="btn co-reminder-review-primary" href="{{ route('receivables') }}">Open Receivables</a>@endif
        </div>
    </section>
</main>
@include('pages.collectibles.partials.login_reminder_popup')
@endsection
