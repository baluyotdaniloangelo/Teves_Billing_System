<div class="modal fade crp-modal" id="NonCashReportModal" tabindex="-1" aria-labelledby="NonCashReportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div><p class="crp-modal-kicker">REPORT FILTERS</p><h2 class="modal-title" id="NonCashReportModalLabel">Non-Cash Payments</h2><p>Set the branch, payment method, and period to review.</p></div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form class="needs-validation" id="generate_report_form" novalidate>
                <div class="modal-body">
                    <div class="alert alert-danger py-2 mb-3" id="noncash_report_error" role="alert" style="display:none;"></div>
                    <div class="row g-3">
                        <div class="col-md-6"><label for="company_header" class="form-label">Branch</label><select class="form-select" name="company_header" id="company_header" required><option value="All">All branches</option>@foreach ($teves_branch as $branch)<option value="{{ $branch->branch_id }}">{{ $branch->branch_code }}</option>@endforeach</select><div class="invalid-feedback" data-default-message="Select a branch.">Select a branch.</div></div>
                        <div class="col-md-6"><label for="payment_type" class="form-label">Payment type</label><select class="form-select" name="payment_type" id="payment_type"><option value="All">All payment types</option><option value="limitless">Limitless Payment</option><option value="credit_debit">Credit / Debit</option><option value="gcash">GCASH</option><option value="check">Check</option></select></div>
                        <div class="col-md-6"><label for="start_date" class="form-label">Start date</label><input type="date" class="form-control" name="start_date" id="start_date" value="{{ now()->toDateString() }}" max="9999-12-31" required><div class="invalid-feedback" id="start_dateError" data-default-message="Choose a start date.">Choose a start date.</div></div>
                        <div class="col-md-6"><label for="end_date" class="form-label">End date</label><input type="date" class="form-control" name="end_date" id="end_date" value="{{ now()->toDateString() }}" required><div class="invalid-feedback" id="end_dateError" data-default-message="Choose an end date within 12 months.">Choose an end date within 12 months.</div></div>
                    </div>
                    <p class="crp-modal-note"><i class="bi bi-info-circle" aria-hidden="true"></i> PDF export is used for periods up to 31 days. Longer periods are exported to Excel.</p>
                    <div id="loading_data" class="crp-loading" style="display:none;" role="status"><span class="spinner-border spinner-border-sm text-success"></span> Preparing report…</div>
                </div>
                <div class="modal-footer"><button type="button" class="btn crp-cancel-btn" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn crp-primary-btn" id="generate_report"><i class="bi bi-bar-chart-line" aria-hidden="true"></i> Generate report</button></div>
            </form>
        </div>
    </div>
</div>
