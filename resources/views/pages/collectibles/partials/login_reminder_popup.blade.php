<div class="modal fade co-login-reminder-modal" id="coLoginReminderModal" tabindex="-1" aria-labelledby="co-login-reminder-title" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <p class="co-eyebrow">LOGIN REMINDERS</p>
                    <h2 class="modal-title" id="co-login-reminder-title">Billing &amp; Check Reminders</h2>
                    <p>Items that need billing attention or a post-dated check follow-up.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Dismiss reminders"></button>
            </div>
            <div class="modal-body">
                @if(isset($loginReminderPopup['needs_billing']))
                    @php($billingReminder = $loginReminderPopup['needs_billing'])
                    @php
                        $billingScheduleText = $billingReminder['show_at_login'] ? ' · Login popup: ' . $billingReminder['frequency'] : '';
                        if ($billingReminder['repeat_during_session']) {
                            $billingScheduleText .= ' · During this login: every ' . $billingReminder['repeat_interval_minutes'] . ' min';
                        }
                    @endphp
                    <section class="co-login-reminder-section" aria-labelledby="co-reminder-billing-heading">
                        <div class="co-login-reminder-section-head">
                            <span class="co-login-reminder-icon co-reminder-orange"><i class="bi bi-file-earmark-text" aria-hidden="true"></i></span>
                            <div><h3 id="co-reminder-billing-heading">Needs Billing <b>{{ number_format($billingReminder['count']) }} records</b></h3><small>Audience: {{ $billingReminder['audience_label'] }}{{ $billingScheduleText }}</small></div>
                        </div>
                        <div class="co-login-reminder-summary">
                            <div><small>Clients</small><strong>{{ number_format($billingReminder['client_count']) }}</strong></div>
                            <div><small>Branches</small><strong>{{ number_format($billingReminder['branch_count']) }}</strong></div>
                            <div class="co-login-reminder-total"><small>Total pending amount</small><strong>₱{{ number_format($billingReminder['amount'], 2) }}</strong></div>
                            <a class="btn co-reminder-review" href="{{ in_array($data->user_type, \App\Services\CollectiblesOverview::ROLES, true) ? route('collectibles.index', ['tab' => 'billing']) : route('billing') }}">Review billing queue <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
                        </div>
                    </section>
                @endif

                @if(isset($loginReminderPopup['post_dated_checks']))
                    @php($checkReminder = $loginReminderPopup['post_dated_checks'])
                    @php
                        $checkScheduleText = $checkReminder['show_at_login'] ? ' · Login popup: ' . $checkReminder['frequency'] : '';
                        if ($checkReminder['repeat_during_session']) {
                            $checkScheduleText .= ' · During this login: every ' . $checkReminder['repeat_interval_minutes'] . ' min';
                        }
                    @endphp
                    <section class="co-login-reminder-section" aria-labelledby="co-reminder-pdc-heading">
                        <div class="co-login-reminder-section-head">
                            <span class="co-login-reminder-icon co-reminder-teal"><i class="bi bi-calendar-check" aria-hidden="true"></i></span>
                            <div><h3 id="co-reminder-pdc-heading">Post-Dated Checks <b>{{ number_format($checkReminder['count']) }} upcoming / overdue</b></h3><small>Audience: {{ $checkReminder['audience_label'] }}{{ $checkScheduleText }}</small></div>
                        </div>
                        <div class="co-login-reminder-table-wrap">
                            <table class="table co-login-reminder-table">
                                <thead><tr><th>Payee / Client</th><th>Drawee bank</th><th>Check no.</th><th>Check date</th><th class="text-end">Amount</th></tr></thead>
                                <tbody>
                                    @foreach($checkReminder['rows'] as $check)
                                        <tr>
                                            <td><strong>{{ $check->pdc_payee ?: ($check->client_name ?: 'Payee not recorded') }}</strong><small>{{ $check->branch_code ?: 'Unassigned branch' }}@if($check->control_number) · {{ $check->control_number }}@endif</small></td>
                                            <td>{{ $check->pdc_drawee_bank ?: '—' }}</td>
                                            <td>{{ $check->pdc_check_number ?: '—' }}</td>
                                            <td>{{ \Carbon\Carbon::parse($check->pdc_check_date)->format('M d, Y') }}</td>
                                            <td class="text-end">₱{{ number_format((float) $check->receivable_payment_amount, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="co-login-reminder-pdc-footer"><span>Total PDC amount · ₱{{ number_format($checkReminder['amount'], 2) }}</span><a href="{{ in_array($data->user_type, \App\Services\CollectiblesOverview::ROLES, true) ? route('collectibles.index', ['tab' => 'receivables']) : route('receivables') }}">Open receivables <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a></div>
                    </section>
                @endif
            </div>
            <div class="modal-footer co-login-reminder-footer">
                <span><i class="bi bi-clock-history" aria-hidden="true"></i> Reminders repeat on the configured schedule while items remain unresolved.</span>
                <button type="button" class="btn co-reminder-dismiss" data-bs-dismiss="modal">Dismiss for now</button>
                <a class="btn co-reminder-review-primary" href="{{ isset($loginReminderPopup['needs_billing']) ? (in_array($data->user_type, \App\Services\CollectiblesOverview::ROLES, true) ? route('collectibles.index', ['tab' => 'billing']) : route('billing')) : (in_array($data->user_type, \App\Services\CollectiblesOverview::ROLES, true) ? route('collectibles.index', ['tab' => 'receivables']) : route('receivables')) }}">Review reminders</a>
            </div>
        </div>
    </div>
</div>
