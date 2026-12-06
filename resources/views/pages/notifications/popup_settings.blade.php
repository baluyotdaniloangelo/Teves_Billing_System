@extends('layouts.layout')
@section('body_class', 'nc-shell')

@push('page_scripts')
<script src="{{ asset('js/notification-popup-settings.js') }}?v={{ filemtime(public_path('js/notification-popup-settings.js')) }}"></script>
@endpush

@section('content')
<main id="main" class="main nc-center nc-popup-settings">
    <header class="nc-page-heading">
        <div><p class="nc-eyebrow">WORKSPACE / NOTIFICATIONS</p><h1>Notification <span>Settings</span></h1><p>Choose who receives each popup reminder and the unbilled email report.</p></div>
        <a class="nc-manage-link" href="{{ route('notifications.index') }}"><i class="bi bi-arrow-left" aria-hidden="true"></i> Notification Center</a>
    </header>

    @if(session('success'))<div class="alert alert-success nc-settings-alert" role="status">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger nc-settings-alert" role="alert">{{ $errors->first() }}</div>@endif

    <form method="post" action="{{ route('notifications.popup-settings.update') }}" class="nc-settings-form">
        @csrf
        @foreach([
            'needs_billing' => ['title' => 'Needs Billing', 'icon' => 'bi-file-earmark-text', 'description' => 'Pending billing records grouped in Collectibles Overview.'],
            'post_dated_checks' => ['title' => 'Post-Dated Checks', 'icon' => 'bi-calendar-check', 'description' => 'Uncleared post-dated checks with a recorded check date, including upcoming and overdue checks.'],
        ] as $category => $meta)
            @php
                $setting = $settings[$category];
                $selectedAudienceValues = array_map('strval', $setting['audience_values']);
            @endphp
            <section class="nc-settings-card" data-audience-card>
                <div class="nc-settings-card-head">
                    <span class="nc-settings-icon"><i class="bi {{ $meta['icon'] }}" aria-hidden="true"></i></span>
                    <div><h2>{{ $meta['title'] }}</h2><p>{{ $meta['description'] }}</p></div>
                    <label class="nc-settings-login-toggle"><input type="checkbox" name="settings[{{ $category }}][show_at_login]" value="1" {{ $setting['show_at_login'] ? 'checked' : '' }}><span>Show immediately after login</span></label>
                </div>

                <div class="nc-settings-grid">
                    <div class="nc-settings-field">
                        <label for="{{ $category }}-audience">Who can see this popup?</label>
                        <select class="form-select" id="{{ $category }}-audience" name="settings[{{ $category }}][audience_mode]" data-audience-select>
                            <option value="roles" {{ $setting['audience_mode'] === 'roles' ? 'selected' : '' }}>Selected user types</option>
                            <option value="users" {{ $setting['audience_mode'] === 'users' ? 'selected' : '' }}>Selected users</option>
                            <option value="all" {{ $setting['audience_mode'] === 'all' ? 'selected' : '' }}>All user types</option>
                        </select>
                    </div>
                    <div class="nc-settings-field">
                        <label for="{{ $category }}-frequency">Show again on a new login</label>
                        <select class="form-select" id="{{ $category }}-frequency" name="settings[{{ $category }}][frequency]">
                            <option value="daily" {{ $setting['frequency'] === 'daily' ? 'selected' : '' }}>Daily</option>
                            <option value="weekly" {{ $setting['frequency'] === 'weekly' ? 'selected' : '' }}>Weekly</option>
                            <option value="monthly" {{ $setting['frequency'] === 'monthly' ? 'selected' : '' }}>Monthly</option>
                        </select>
                        <small>Controls how often the first login popup can appear again.</small>
                    </div>
                    <div class="nc-settings-field">
                        <label for="{{ $category }}-repeat-interval">Repeat during this login</label>
                        <div class="nc-session-repeat-field">
                            <label><input type="checkbox" name="settings[{{ $category }}][repeat_during_session]" value="1" {{ $setting['repeat_during_session'] ? 'checked' : '' }}><span>Repeat every</span></label>
                            <input class="form-control" id="{{ $category }}-repeat-interval" type="number" name="settings[{{ $category }}][repeat_interval_minutes]" min="5" max="1440" step="5" value="{{ $setting['repeat_interval_minutes'] }}" required>
                            <span>minutes while items remain</span>
                        </div>
                    </div>
                </div>

                <div class="nc-audience-options" data-audience-options="roles">
                    <p class="nc-audience-title">Select user types</p>
                    <div class="nc-role-options">
                        @foreach($roles as $role)
                            @php $isSelectedRole = in_array((string) $role, $selectedAudienceValues, true); @endphp
                            <label><input type="checkbox" name="settings[{{ $category }}][audience_values][]" value="{{ $role }}" {{ $isSelectedRole ? 'checked' : '' }}><span>{{ str_replace('_', ' ', $role) }}</span></label>
                        @endforeach
                    </div>
                </div>

                <div class="nc-audience-options" data-audience-options="users">
                    <p class="nc-audience-title">Select users</p>
                    <input class="form-control nc-user-search" type="search" placeholder="Search active users" aria-label="Search active users">
                    <div class="nc-user-options">
                        @foreach($users as $recipient)
                            @php $isSelectedUser = in_array((string) $recipient->user_id, $selectedAudienceValues, true); @endphp
                            <label data-user-option data-search="{{ strtolower($recipient->user_real_name . ' ' . $recipient->user_name . ' ' . $recipient->user_type) }}">
                                <input type="checkbox" name="settings[{{ $category }}][audience_values][]" value="{{ $recipient->user_id }}" {{ $isSelectedUser ? 'checked' : '' }}>
                                <span><strong>{{ $recipient->user_real_name }}</strong><small>{{ $recipient->user_type }} · {{ $recipient->user_name }}</small></span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </section>
        @endforeach

        @php $selectedEmailAudienceValues = array_map('strval', $unbilledEmail['audience_values']); @endphp
        <section class="nc-settings-card" data-audience-card>
            <div class="nc-settings-card-head">
                <span class="nc-settings-icon"><i class="bi bi-envelope-paper" aria-hidden="true"></i></span>
                <div><h2>Unbilled Email Recipients</h2><p>Choose who receives the scheduled unbilled client report by email. SUAdmin remains selected by default.</p></div>
            </div>

            <div class="nc-settings-grid">
                <div class="nc-settings-field">
                    <label for="unbilled-email-audience">Who should receive this email?</label>
                    <select class="form-select" id="unbilled-email-audience" name="unbilled_email[audience_mode]" data-audience-select>
                        <option value="roles" {{ $unbilledEmail['audience_mode'] === 'roles' ? 'selected' : '' }}>Selected user types</option>
                        <option value="users" {{ $unbilledEmail['audience_mode'] === 'users' ? 'selected' : '' }}>Selected users</option>
                        <option value="all" {{ $unbilledEmail['audience_mode'] === 'all' ? 'selected' : '' }}>All user types</option>
                    </select>
                    <small>Only active accounts with valid email addresses receive the report.</small>
                </div>
            </div>

            <div class="nc-audience-options" data-audience-options="roles">
                <p class="nc-audience-title">Select user types</p>
                <div class="nc-role-options">
                    @foreach($roles as $role)
                        @php $isSelectedEmailRole = in_array((string) $role, $selectedEmailAudienceValues, true); @endphp
                        <label><input type="checkbox" name="unbilled_email[audience_values][]" value="{{ $role }}" {{ $isSelectedEmailRole ? 'checked' : '' }}><span>{{ str_replace('_', ' ', $role) }}</span></label>
                    @endforeach
                </div>
            </div>

            <div class="nc-audience-options" data-audience-options="users">
                <p class="nc-audience-title">Select users with valid email addresses</p>
                <input class="form-control nc-user-search" type="search" placeholder="Search name, username, role, or email" aria-label="Search email recipients">
                <div class="nc-user-options">
                    @foreach($users as $recipient)
                        @php $isSelectedEmailUser = in_array((string) $recipient->user_id, $selectedEmailAudienceValues, true); @endphp
                        <label data-user-option data-search="{{ strtolower($recipient->user_real_name . ' ' . $recipient->user_name . ' ' . $recipient->user_type . ' ' . $recipient->user_email_address) }}">
                            <input type="checkbox" name="unbilled_email[audience_values][]" value="{{ $recipient->user_id }}" {{ $isSelectedEmailUser ? 'checked' : '' }}>
                            <span><strong>{{ $recipient->user_real_name }}</strong><small>{{ $recipient->user_email_address }} · {{ str_replace('_', ' ', $recipient->user_type) }}</small></span>
                        </label>
                    @endforeach
                </div>
            </div>
        </section>

        @php $selectedSalesEmailAudienceValues = array_map('strval', $salesCollectionsEmail['audience_values']); @endphp
        <section class="nc-settings-card" data-audience-card>
            <div class="nc-settings-card-head">
                <span class="nc-settings-icon"><i class="bi bi-graph-up-arrow" aria-hidden="true"></i></span>
                <div><h2>Sales &amp; Collections · 30-Day Trend</h2><p>Choose who receives the daily sales and collections summary email. SUAdmin remains selected by default.</p></div>
            </div>

            <div class="nc-settings-grid">
                <div class="nc-settings-field">
                    <label for="sales-collections-email-audience">Who should receive this email?</label>
                    <select class="form-select" id="sales-collections-email-audience" name="sales_collections_email[audience_mode]" data-audience-select>
                        <option value="roles" {{ $salesCollectionsEmail['audience_mode'] === 'roles' ? 'selected' : '' }}>Selected user types</option>
                        <option value="users" {{ $salesCollectionsEmail['audience_mode'] === 'users' ? 'selected' : '' }}>Selected users</option>
                        <option value="all" {{ $salesCollectionsEmail['audience_mode'] === 'all' ? 'selected' : '' }}>All user types</option>
                    </select>
                    <small>Only active accounts with valid email addresses receive the report.</small>
                </div>
            </div>

            <div class="nc-audience-options" data-audience-options="roles">
                <p class="nc-audience-title">Select user types</p>
                <div class="nc-role-options">
                    @foreach($roles as $role)
                        @php $isSelectedSalesEmailRole = in_array((string) $role, $selectedSalesEmailAudienceValues, true); @endphp
                        <label><input type="checkbox" name="sales_collections_email[audience_values][]" value="{{ $role }}" {{ $isSelectedSalesEmailRole ? 'checked' : '' }}><span>{{ str_replace('_', ' ', $role) }}</span></label>
                    @endforeach
                </div>
            </div>

            <div class="nc-audience-options" data-audience-options="users">
                <p class="nc-audience-title">Select users with valid email addresses</p>
                <input class="form-control nc-user-search" type="search" placeholder="Search name, username, role, or email" aria-label="Search sales and collections email recipients">
                <div class="nc-user-options">
                    @foreach($users as $recipient)
                        @php $isSelectedSalesEmailUser = in_array((string) $recipient->user_id, $selectedSalesEmailAudienceValues, true); @endphp
                        <label data-user-option data-search="{{ strtolower($recipient->user_real_name . ' ' . $recipient->user_name . ' ' . $recipient->user_type . ' ' . $recipient->user_email_address) }}">
                            <input type="checkbox" name="sales_collections_email[audience_values][]" value="{{ $recipient->user_id }}" {{ $isSelectedSalesEmailUser ? 'checked' : '' }}>
                            <span><strong>{{ $recipient->user_real_name }}</strong><small>{{ $recipient->user_email_address }} · {{ str_replace('_', ' ', $recipient->user_type) }}</small></span>
                        </label>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="nc-settings-card nc-bell-settings-card">
            <div class="nc-settings-card-head">
                <span class="nc-settings-icon nc-bell-settings-icon"><i class="bi bi-bell" aria-hidden="true"></i></span>
                <div><h2>Bell Badge &amp; Sound</h2><p>Play a chime when a login reminder popup opens and repeat the bell alert while items remain.</p></div>
                <label class="nc-settings-login-toggle"><input type="checkbox" name="bell[sound_enabled]" value="1" {{ $bellAlert['sound_enabled'] ? 'checked' : '' }}><span>Enable notification sounds</span></label>
            </div>
            <div class="nc-bell-settings-controls">
                <label class="nc-settings-field" for="bell-repeat-interval">
                    <span>Repeat bell sound every</span>
                    <div class="nc-bell-interval-field"><input class="form-control" id="bell-repeat-interval" type="number" name="bell[repeat_interval_minutes]" min="5" max="1440" step="5" value="{{ $bellAlert['repeat_interval_minutes'] }}" required><span>minutes</span></div>
                    <small>60 minutes is one hour. Reminder popups chime when shown; the bell repeats at this interval while notification items are waiting. Your browser may require one click or key press before audio can play.</small>
                </label>
                <button type="button" class="btn nc-bell-test" data-nc-test-sound><i class="bi bi-volume-up" aria-hidden="true"></i> Test sound</button>
            </div>
        </section>

        <div class="nc-settings-submit"><span><i class="bi bi-shield-lock" aria-hidden="true"></i> Only SUAdmin can change popup audiences and email recipients.</span><button type="submit" class="btn nc-settings-save"><i class="bi bi-check2" aria-hidden="true"></i> Save settings</button></div>
    </form>
</main>
@endsection
