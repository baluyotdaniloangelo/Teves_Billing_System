@extends('layouts.layout')
@section('body_class', 'create-receivable-shell')

@push('page_styles')
<link href="{{ asset('style/create-receivable.css') }}?v={{ filemtime(public_path('style/create-receivable.css')) }}" rel="stylesheet">
@endpush

@section('content')
<main id="main" class="main cr-page">
    <header class="cr-heading">
        <div>
            <p class="cr-eyebrow">BILLING / RECEIVABLES</p>
            <h1>Create <span>Receivable</span></h1>
            <p>Build a receivable from selected billing records.</p>
        </div>
        <button class="btn cr-primary cr-heading-action" type="submit" form="generate_report_form" id="generate_report_top">
            <i class="bi bi-list-check" aria-hidden="true"></i>
            Generate billing list
        </button>
    </header>

    <ol class="cr-stepper" aria-label="Receivable creation steps">
        <li id="cr-step-select" class="cr-step is-active" aria-current="step">
            <span class="cr-step-number">1</span><span>Select billings</span>
        </li>
        <li class="cr-step-line" aria-hidden="true"></li>
        <li id="cr-step-review" class="cr-step">
            <span class="cr-step-number">2</span><span>Review</span>
        </li>
        <li class="cr-step-line" aria-hidden="true"></li>
        <li id="cr-step-save" class="cr-step">
            <span class="cr-step-number">3</span><span>Save receivable</span>
        </li>
    </ol>

    <div class="cr-selection-layout">
        @include('pages.create_recievable_v2.partials.selection_form')
        <aside class="cr-panel cr-next-panel" aria-labelledby="cr-next-title">
            <h2 id="cr-next-title">After you generate</h2>
            <ol class="cr-next-list">
                <li><span class="cr-next-icon"><i class="bi bi-file-earmark-text" aria-hidden="true"></i></span><span><strong>Review billing records</strong><small>Verify matching billings for the selected client and period.</small></span></li>
                <li><span class="cr-next-icon"><i class="bi bi-calculator" aria-hidden="true"></i></span><span><strong>Check totals and taxes</strong><small>Confirm amounts, deductions, and the total due.</small></span></li>
                <li><span class="cr-next-icon"><i class="bi bi-check2-circle" aria-hidden="true"></i></span><span><strong>Save as receivable</strong><small>Create the receivable record for collection and reporting.</small></span></li>
            </ol>
        </aside>
    </div>

    @include('pages.create_recievable_v2.partials.billing_preview')
</main>

@include('pages.create_recievable_v2.modals.create_receivable')
@include('pages.create_recievable_v2.modals.update_bill')
@include('pages.create_recievable_v2.modals.delete_bill')
@include('pages.create_recievable_v2.partials.data_lists')
@endsection

@push('page_scripts')
<script src="{{ asset('Datatables/2.0.8/js/dataTables.js') }}"></script>
<script src="{{ asset('Datatables/responsive/3.0.2/js/dataTables.responsive.js') }}"></script>
<script src="{{ asset('Datatables/responsive/3.0.2/js/responsive.dataTables.js') }}"></script>
@include('pages.create_recievable_v2.scripts.receivable_report_script')
@include('pages.create_recievable_v2.scripts.save_receivable_script')
@include('pages.create_recievable_v2.scripts.billing_actions_script')
@endpush
