@php($today = now()->toDateString())
<section class="cr-panel cr-selection-panel" aria-labelledby="cr-selection-title">
    <div class="cr-panel-heading">
        <div>
            <h2 id="cr-selection-title">Select billing records</h2>
            @if(!empty($prefill))
                <p>Loaded from Collectibles Overview: {{ $prefill['client_name'] }} · {{ $prefill['branch_code'] }} · {{ \Carbon\Carbon::parse($prefill['start_date'])->format('M d, Y') }} – {{ \Carbon\Carbon::parse($prefill['end_date'])->format('M d, Y') }}. Review the generated records before saving.</p>
            @else
                <p>Choose a branch, client, and date range, then generate the list to review matching billings.</p>
            @endif
        </div>
        <span class="cr-panel-badge"><i class="bi bi-funnel" aria-hidden="true"></i> Step 1</span>
    </div>

    <form class="cr-selection-form needs-validation" id="generate_report_form" novalidate>
        <div class="cr-filter-grid">
            <div class="cr-field">
                <label for="company_header">Branch <span class="cr-required">*</span></label>
                <select class="form-select" name="company_header" id="company_header" required>
                    <option value="" selected disabled>Select branch</option>
                    @foreach ($teves_branch as $teves_branch_cols)
                        <option value="{{ $teves_branch_cols->branch_id }}" @if(($prefill['branch_id'] ?? null) == $teves_branch_cols->branch_id) selected @endif>{{ $teves_branch_cols->branch_code }}</option>
                    @endforeach
                </select>
                <div class="invalid-feedback">Select a branch to continue.</div>
            </div>

            <div class="cr-field">
                <label for="client_id">Client <span class="cr-required">*</span></label>
                <input class="form-control" list="client_name" name="client_name" id="client_id" value="{{ $prefill['client_name'] ?? '' }}" data-prefill-client-id="{{ $prefill['client_idx'] ?? '' }}" placeholder="Search client name" required autocomplete="off" onchange="get_client_details()" aria-describedby="client_idxError">
                <span class="invalid-feedback" id="client_idxError"></span>
            </div>

            <div class="cr-field">
                <label for="start_date">Start date <span class="cr-required">*</span></label>
                <div class="cr-input-icon"><i class="bi bi-calendar3" aria-hidden="true"></i><input type="date" class="form-control" name="start_date" id="start_date" value="{{ $prefill['start_date'] ?? $today }}" required aria-describedby="start_dateError"></div>
                <span class="invalid-feedback" id="start_dateError"></span>
            </div>

            <div class="cr-field">
                <label for="end_date">End date <span class="cr-required">*</span></label>
                <div class="cr-input-icon"><i class="bi bi-calendar3" aria-hidden="true"></i><input type="date" class="form-control" name="end_date" id="end_date" value="{{ $prefill['end_date'] ?? $today }}" required aria-describedby="end_dateError"></div>
                <span class="invalid-feedback" id="end_dateError"></span>
            </div>
        </div>

        <div class="cr-selection-footer">
            <label class="cr-branch-switch" for="all_branches">
                <input class="form-check-input all_branches" type="checkbox" id="all_branches" name="all_branches">
                <span><strong>Include billings from other branches</strong><small>Include matching client records across branches.</small></span>
            </label>
            <div class="cr-form-actions">
                <span id="loading_data" class="cr-loading" role="status" aria-live="polite" style="display:none">
                    <span class="spinner-border spinner-border-sm" aria-hidden="true"></span> Loading billing records…
                </span>
                <button type="submit" class="btn cr-primary" id="generate_report">
                    <i class="bi bi-list-check" aria-hidden="true"></i> Generate Billing List
                </button>
            </div>
        </div>

        <input type="hidden" name="less_per_liter" id="less_per_liter" value="">
        <input type="hidden" name="net_value_percentage" id="net_value_percentage" value="">
        <input type="hidden" name="vat_value_percentage" id="vat_value_percentage" value="">
        <input type="hidden" name="withholding_tax_percentage" id="withholding_tax_percentage" value="">
        <span class="visually-hidden" id="less_per_literError"></span>
        <span class="visually-hidden" id="net_value_percentage_taxError"></span>
        <span class="visually-hidden" id="vat_value_percentageError"></span>
        <span class="visually-hidden" id="withholding_taxError"></span>
    </form>
</section>
