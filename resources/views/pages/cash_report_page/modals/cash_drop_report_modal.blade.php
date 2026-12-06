<div class="modal fade crp-modal" id="CashDropReportModal" tabindex="-1" aria-labelledby="CashDropReportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div><p class="crp-modal-kicker">REPORT FILTERS</p><h2 class="modal-title" id="CashDropReportModalLabel">Cash Drop</h2><p>Choose the branch and date range for the report.</p></div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form class="needs-validation" id="generate_report_cash_drop_form" novalidate>
                <div class="modal-body">
                    <div class="alert alert-danger py-2 mb-3" id="cashdrop_report_error" role="alert" style="display:none;"></div>
                    <div class="row g-3">
                        <div class="col-md-12"><label for="company_header_cash_drop" class="form-label">Branch</label><select class="form-select" name="company_header_cash_drop" id="company_header_cash_drop" required><option value="All">All branches</option>@foreach ($teves_branch as $branch)<option value="{{ $branch->branch_id }}">{{ $branch->branch_code }}</option>@endforeach</select><div class="invalid-feedback" data-default-message="Select a branch.">Select a branch.</div></div>
                        <div class="col-md-6"><label for="start_date_cash_drop" class="form-label">Start date</label><input type="date" class="form-control" name="start_date_cash_drop" id="start_date_cash_drop" value="{{ now()->toDateString() }}" max="9999-12-31" required><div class="invalid-feedback" id="start_date_cash_dropError" data-default-message="Choose a start date.">Choose a start date.</div></div>
                        <div class="col-md-6"><label for="end_date_cash_drop" class="form-label">End date</label><input type="date" class="form-control" name="end_date_cash_drop" id="end_date_cash_drop" value="{{ now()->toDateString() }}" required><div class="invalid-feedback" id="end_date_cash_dropError" data-default-message="Choose an end date within 12 months.">Choose an end date within 12 months.</div></div>
                    </div>
                    <p class="crp-modal-note"><i class="bi bi-info-circle" aria-hidden="true"></i> PDF export is used for periods up to 31 days. Longer periods are exported to Excel.</p>
                    <div id="loading_data_cash_drop" class="crp-loading" style="display:none;" role="status"><span class="spinner-border spinner-border-sm text-success"></span> Preparing report…</div>
                </div>
                <div class="modal-footer"><button type="button" class="btn crp-cancel-btn" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn crp-primary-btn" id="generate_report_cash_drop"><i class="bi bi-bar-chart-line" aria-hidden="true"></i> Generate report</button></div>
            </form>
        </div>
    </div>
</div>
