<div class="modal fade crp-modal" id="CashDepositReportModal" tabindex="-1" aria-labelledby="CashDepositReportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div><p class="crp-modal-kicker">REPORT FILTERS</p><h2 class="modal-title" id="CashDepositReportModalLabel">Cash Deposit Report</h2><p>Select the cashier report and deposit period to compare.</p></div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form class="needs-validation" method="get" action="{{ route('cash_report_page') }}" id="cash_deposit_report_filter_form" novalidate>
                <input type="hidden" name="tab" value="cash-deposits">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6"><label for="cdr-start" class="form-label">From</label><input class="form-control" type="date" id="cdr-start" name="start_date" value="{{ $cashDepositPeriod['start_date'] }}" max="9999-12-31" required><div class="invalid-feedback">Choose a start date.</div></div>
                        <div class="col-md-6"><label for="cdr-end" class="form-label">To</label><input class="form-control" type="date" id="cdr-end" name="end_date" min="{{ $cashDepositPeriod['start_date'] }}" value="{{ $cashDepositPeriod['end_date'] }}" required><div class="invalid-feedback">Choose an end date on or after the start date.</div></div>
                        <div class="col-md-12"><label for="cdr-branch" class="form-label">Site branch</label><select class="form-select" id="cdr-branch" name="branch" required><option value="All">All assigned branches</option>@foreach($teves_branch as $branch)<option value="{{ $branch->branch_id }}" @if((string) $cashDepositPeriod['branch'] === (string) $branch->branch_id) selected @endif>{{ $branch->branch_code }} · {{ $branch->branch_name }}</option>@endforeach</select><div class="invalid-feedback">Choose a branch.</div></div>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn crp-cancel-btn" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn crp-primary-btn"><i class="bi bi-funnel" aria-hidden="true"></i> Generate report</button></div>
            </form>
        </div>
    </div>
</div>
