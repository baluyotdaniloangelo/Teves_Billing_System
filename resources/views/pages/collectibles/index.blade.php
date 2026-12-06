@extends('layouts.layout')
@section('body_class', 'collectibles-shell')

@push('page_styles')
<link href="{{ asset('style/collectibles.css') }}?v={{ filemtime(public_path('style/collectibles.css')) }}" rel="stylesheet">
@endpush

@push('page_scripts')
<script src="{{ asset('js/collectibles-tabs.js') }}?v={{ filemtime(public_path('js/collectibles-tabs.js')) }}"></script>
@if(!empty($loginReminderPopup))<script src="{{ asset('js/login-reminder-popup.js') }}?v={{ filemtime(public_path('js/login-reminder-popup.js')) }}"></script>@endif
@endpush

@section('content')
@php
    $money = fn ($amount) => '₱' . number_format((float) $amount, 2);
    $activeTab = in_array(request()->query('tab'), ['billing', 'receivables', 'branches'], true)
        ? request()->query('tab') : 'billing';
@endphp
<main id="main" class="main collectibles-page">
    <header class="co-heading">
        <div><p class="co-eyebrow">FINANCE / COLLECTIONS</p><h1>Collectibles <span>Overview</span></h1><p>See who needs billing and who still has an open balance.</p></div>
        <span class="co-asof"><i class="bi bi-calendar3" aria-hidden="true"></i> Current snapshot · {{ now()->format('M d, Y') }}</span>
    </header>

    <form class="co-filters" method="get" action="{{ route('collectibles.index') }}">
        <input type="hidden" name="tab" id="co-active-tab" value="{{ $activeTab }}">
        <label><span>Site Branch</span><select name="branch"><option value="All">All accessible branches</option>@foreach($branches as $branch)<option value="{{ $branch->branch_id }}" @if((string) $branchFilter === (string) $branch->branch_id) selected @endif>{{ $branch->branch_code }} · {{ $branch->branch_name }}</option>@endforeach</select></label>
        <label class="co-search"><span>Client</span><input type="search" name="q" maxlength="100" value="{{ $search }}" placeholder="Search client name"></label>
        <button type="submit" class="btn co-apply"><i class="bi bi-funnel" aria-hidden="true"></i> Apply filters</button>
        <a class="co-reset" href="{{ route('collectibles.index') }}">Reset</a>
    </form>

    <section class="co-stats" aria-label="Collectibles totals">
        <article><i class="bi bi-file-earmark-text co-icon-orange" aria-hidden="true"></i><div><span>For Billing</span><strong>{{ $money($report['for_billing_amount']) }}</strong><small>{{ number_format($report['for_billing_count']) }} billing records without a receivable</small></div></article>
        <article><i class="bi bi-layers co-icon-teal" aria-hidden="true"></i><div><span>Open Receivables</span><strong>{{ $money($report['open_receivables_amount']) }}</strong><small>{{ number_format($report['open_receivables_count']) }} receivables with a balance</small></div></article>
        <article><i class="bi bi-calculator co-icon-sand" aria-hidden="true"></i><div><span>Total Collectibles</span><strong>{{ $money($report['total_amount']) }}</strong><small>Sum of the two separate stages</small></div></article>
    </section>

    <div class="co-panels">
        <div class="co-tabs" role="tablist" aria-label="Collectibles stage">
            <button class="co-tab {{ $activeTab === 'billing' ? 'active' : '' }}" id="co-billing-tab" type="button" role="tab" data-bs-toggle="tab" data-bs-target="#co-billing-panel" data-stage="billing" aria-controls="co-billing-panel" aria-selected="{{ $activeTab === 'billing' ? 'true' : 'false' }}"><i class="bi bi-file-earmark-text" aria-hidden="true"></i> For Billing <span>{{ number_format($report['for_billing_count']) }}</span></button>
            <button class="co-tab {{ $activeTab === 'receivables' ? 'active' : '' }}" id="co-receivables-tab" type="button" role="tab" data-bs-toggle="tab" data-bs-target="#co-receivables-panel" data-stage="receivables" aria-controls="co-receivables-panel" aria-selected="{{ $activeTab === 'receivables' ? 'true' : 'false' }}"><i class="bi bi-cash-stack" aria-hidden="true"></i> In Receivables <span>{{ number_format($report['open_receivables_count']) }}</span></button>
            <button class="co-tab {{ $activeTab === 'branches' ? 'active' : '' }}" id="co-branches-tab" type="button" role="tab" data-bs-toggle="tab" data-bs-target="#co-branches-panel" data-stage="branches" aria-controls="co-branches-panel" aria-selected="{{ $activeTab === 'branches' ? 'true' : 'false' }}"><i class="bi bi-buildings" aria-hidden="true"></i> By Site Branch</button>
        </div>
        <div class="tab-content">
        <section class="co-panel tab-pane fade {{ $activeTab === 'billing' ? 'show active' : '' }}" id="co-billing-panel" role="tabpanel" aria-labelledby="co-billing-tab" tabindex="0">
            <div class="co-panel-head"><div><h2 id="co-billing-title">For Billing</h2><p>Billing records waiting to be linked to a receivable.</p></div><span class="co-pill co-pill-orange">{{ number_format($report['for_billing_count']) }} records</span></div>
            <div class="co-table-wrap"><table class="table co-table co-billing-table"><thead><tr><th>Client</th><th>Branch</th><th>Covered period</th><th>Days pending</th><th class="text-end">Amount</th><th>Action</th></tr></thead><tbody>
                @forelse($report['billing_rows'] as $row)
                @php
                    $periodStart = $row->oldest_date ? \Carbon\Carbon::parse($row->oldest_date)->format('M d, Y') : '—';
                    $periodEnd = $row->latest_date ? \Carbon\Carbon::parse($row->latest_date)->format('M d, Y') : '—';
                    $coveredPeriod = $periodStart === $periodEnd ? $periodStart : $periodStart . ' – ' . $periodEnd;
                @endphp
                <tr><td><strong>{{ $row->client_name ?: 'Client unavailable' }}</strong><small>{{ number_format($row->item_count) }} billing {{ $row->item_count == 1 ? 'record' : 'records' }}</small></td><td>{{ $row->branch_code ?: 'Unassigned' }}</td><td><span class="co-covered-period">{{ $coveredPeriod }}</span></td><td>{{ $row->oldest_date ? \Carbon\Carbon::parse($row->oldest_date)->startOfDay()->diffInDays(now()->startOfDay()) : '—' }}</td><td class="text-end">{{ $money($row->amount) }}</td><td>
                    @if($row->client_idx && $row->branch_idx && $row->oldest_date && $row->latest_date)
                        <a href="{{ route('create_recievable', ['client_idx' => $row->client_idx, 'branch_id' => $row->branch_idx, 'start_date' => \Carbon\Carbon::parse($row->oldest_date)->format('Y-m-d'), 'end_date' => \Carbon\Carbon::parse($row->latest_date)->format('Y-m-d')]) }}">Open Billing <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
                    @elseif(!$row->branch_idx)
                        <span class="text-muted" title="Assign a branch before creating a receivable">Assign branch first</span>
                    @else
                        <span class="text-muted" title="A client and covered date range are required before creating a receivable">Missing billing details</span>
                    @endif
                </td></tr>
                @empty<tr><td colspan="6" class="co-empty">No billing records waiting for a receivable.</td></tr>@endforelse
            </tbody></table></div>
            @if($report['billing_rows']->hasPages())<div class="co-pagination">{{ $report['billing_rows']->appends(['tab' => 'billing'])->links('pagination::bootstrap-4') }}</div>@endif
        </section>

        <section class="co-panel tab-pane fade {{ $activeTab === 'receivables' ? 'show active' : '' }}" id="co-receivables-panel" role="tabpanel" aria-labelledby="co-receivables-tab" tabindex="0">
            <div class="co-panel-head"><div><h2 id="co-receivable-title">In Receivables</h2><p>Unpaid and partially paid receivables, including Sales Orders.</p></div><span class="co-pill co-pill-teal">{{ number_format($report['open_receivables_count']) }} records</span></div>
            <div class="co-table-wrap"><table class="table co-table"><thead><tr><th>Client</th><th>Branch</th><th>Oldest age</th><th class="text-end">Balance</th><th>Action</th></tr></thead><tbody>
                @forelse($report['receivable_rows'] as $row)
                <tr><td><strong>{{ $row->client_name ?: 'Client unavailable' }}</strong><small>{{ number_format($row->item_count) }} {{ $row->item_count == 1 ? 'receivable' : 'receivables' }}</small></td><td>{{ $row->branch_code ?: 'Unassigned' }}</td><td>{{ $row->oldest_date ? \Carbon\Carbon::parse($row->oldest_date)->startOfDay()->diffInDays(now()->startOfDay()) : '—' }}</td><td class="text-end">{{ $money($row->amount) }}</td><td><a class="co-link-teal" href="{{ route('receivables') }}">View account <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a></td></tr>
                @empty<tr><td colspan="5" class="co-empty">No open receivable balances.</td></tr>@endforelse
            </tbody></table></div>
            @if($report['receivable_rows']->hasPages())<div class="co-pagination">{{ $report['receivable_rows']->appends(['tab' => 'receivables'])->links('pagination::bootstrap-4') }}</div>@endif
        </section>

        <section class="co-panel co-branch-panel tab-pane fade {{ $activeTab === 'branches' ? 'show active' : '' }}" id="co-branches-panel" role="tabpanel" aria-labelledby="co-branches-tab" tabindex="0"><div class="co-panel-head"><div><h2 id="co-branch-title">By Site Branch</h2><p>Current collectible amount at each stage.</p></div></div>
        <div class="co-table-wrap"><table class="table co-table"><thead><tr><th>Branch</th><th class="text-end">For Billing</th><th class="text-end">Open Receivables</th><th class="text-end">Total</th></tr></thead><tbody>
            @forelse($report['branch_rows'] as $row)<tr><td><strong>{{ $row['branch']->branch_code }}</strong><small>{{ $row['branch']->branch_name }}</small></td><td class="text-end">{{ $money($row['for_billing']) }}</td><td class="text-end">{{ $money($row['open_receivables']) }}</td><td class="text-end"><strong>{{ $money($row['total']) }}</strong></td></tr>
            @empty<tr><td colspan="4" class="co-empty">No collectibles for this selection.</td></tr>@endforelse
        </tbody><tfoot><tr><th>Total</th><td class="text-end">{{ $money($report['for_billing_amount']) }}</td><td class="text-end">{{ $money($report['open_receivables_amount']) }}</td><td class="text-end">{{ $money($report['total_amount']) }}</td></tr></tfoot></table></div>
    </section>
        </div>
    </div>
    <p class="co-note">For Billing contains billing records not yet linked to a receivable. In Receivables uses the current remaining balance; linked billing records are excluded from the first stage.</p>
</main>
@if(!empty($loginReminderPopup))
    @include('pages.collectibles.partials.login_reminder_popup')
@endif
@endsection
