@extends('layouts.layout')
@section('body_class', 'cash-report-shell')

@push('page_styles')
<link href="{{ asset('style/cash-report-page.css') }}?v={{ filemtime(public_path('style/cash-report-page.css')) }}" rel="stylesheet">
<link href="{{ asset('style/cash-deposit-report.css') }}?v={{ filemtime(public_path('style/cash-deposit-report.css')) }}" rel="stylesheet">
@endpush

@section('content')
<main id="main" class="main crp-page">
    <div class="crp-heading">
        <div>
            <p class="crp-eyebrow">FINANCE / REPORTS</p>
            <h1>Cash <span>Report</span></h1>
            <p class="crp-subtitle">Review non-cash collections, cash drops, and branch deposits in one place.</p>
        </div>
        <div class="dropdown crp-actions">
            <button class="btn crp-primary-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-file-earmark-bar-graph" aria-hidden="true"></i> Generate report
            </button>
            <ul class="dropdown-menu dropdown-menu-end crp-report-menu">
                <li><button class="dropdown-item" type="button" data-bs-toggle="modal" data-bs-target="#NonCashReportModal"><i class="bi bi-credit-card-2-front"></i> Non-Cash Payments</button></li>
                <li><button class="dropdown-item" type="button" data-bs-toggle="modal" data-bs-target="#CashDropReportModal"><i class="bi bi-cash-stack"></i> Cash Drop</button></li>
                @if($cashDepositCanView)
                    <li><button class="dropdown-item" type="button" data-bs-toggle="tab" data-bs-target="#cashdeposits" aria-controls="cashdeposits"><i class="bi bi-bank"></i> Cash Deposits</button></li>
                @endif
            </ul>
        </div>
    </div>

    <section class="crp-report-workspace" aria-label="Cash reports">
        <ul class="nav nav-tabs crp-tabs" id="cashReportTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $cashDepositActive ? '' : 'active' }}" id="noncash-tab" data-bs-toggle="tab" data-bs-target="#noncash" type="button" role="tab" aria-controls="noncash" aria-selected="{{ $cashDepositActive ? 'false' : 'true' }}">
                    <i class="bi bi-credit-card-2-front" aria-hidden="true"></i> Non-Cash Payments
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="cashdrop-tab" data-bs-toggle="tab" data-bs-target="#cashdrop" type="button" role="tab" aria-controls="cashdrop" aria-selected="false">
                    <i class="bi bi-cash-stack" aria-hidden="true"></i> Cash Drop
                </button>
            </li>
            @if($cashDepositCanView)
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $cashDepositActive ? 'active' : '' }}" id="cashdeposits-tab" data-bs-toggle="tab" data-bs-target="#cashdeposits" type="button" role="tab" aria-controls="cashdeposits" aria-selected="{{ $cashDepositActive ? 'true' : 'false' }}">
                        <i class="bi bi-bank" aria-hidden="true"></i> Cash Deposits
                    </button>
                </li>
            @endif
        </ul>

        <div class="tab-content crp-tab-content">
            @include('pages.cash_report_page.tabs.non_cash_report_tab')
            @include('pages.cash_report_page.tabs.cash_drop_report_tab')
            @if($cashDepositCanView)
                @include('pages.cash_report_page.tabs.cash_deposits_report_tab')
            @endif
        </div>
    </section>
</main>

@include('pages.cash_report_page.modals.non_cash_report_modal')
@include('pages.cash_report_page.modals.cash_drop_report_modal')
@if($cashDepositCanView)
    @include('pages.cash_report_page.modals.cash_deposits_report_modal')
@endif
@endsection

@push('page_scripts')
    @include('pages.cash_report_page.scripts.cash_report_page_vendor')
    @include('pages.cash_report_page.scripts.non_cash_report_script')
    @include('pages.cash_report_page.scripts.cash_drop_report_script')
    @if($cashDepositCanView)
        @include('pages.cash_report_page.scripts.cash_deposits_report_script')
    @endif
@endpush
