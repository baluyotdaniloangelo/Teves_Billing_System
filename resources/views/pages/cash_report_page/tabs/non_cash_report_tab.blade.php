<div class="tab-pane fade {{ $cashDepositActive ? '' : 'show active' }}" id="noncash" role="tabpanel" aria-labelledby="noncash-tab" tabindex="0">
    <section class="crp-report-panel">
        <div class="crp-report-heading">
            <div class="crp-report-title">
                <span class="crp-report-icon crp-icon-coral"><i class="bi bi-credit-card-2-front" aria-hidden="true"></i></span>
                <div>
                    <h2>Non-Cash Payments</h2>
                    <p>Review and export payments grouped by date, branch, cashier, and payment method.</p>
                </div>
            </div>
            <div class="crp-report-actions">
                <div id="download_options" class="crp-export-options"></div>
                <button type="button" class="btn crp-outline-btn" data-bs-toggle="modal" data-bs-target="#NonCashReportModal">
                    <i class="bi bi-sliders" aria-hidden="true"></i> Report filters
                </button>
            </div>
        </div>

        <div class="crp-summary-grid crp-summary-grid-four">
            <article class="crp-summary-card"><span>Total collected</span><strong id="noncash_total_metric">—</strong><small>Non-cash payments</small></article>
            <article class="crp-summary-card"><span>Report entries</span><strong id="noncash_records_metric">—</strong><small>Matching transactions</small></article>
            <article class="crp-summary-card"><span>Payment type</span><strong id="noncash_type_metric">—</strong><small>Selected report filter</small></article>
            <article class="crp-summary-card"><span>Report period</span><strong id="noncash_period_metric">—</strong><small>Selected date range</small></article>
        </div>

        <div class="crp-category-breakdown">
            <div class="crp-table-heading"><div><h3>Collections by category</h3><p>Totals follow the selected branch and date filters. Check and Credit / Debit are grouped as Bank Payments.</p></div></div>
            <div class="crp-category-grid">
                <article class="crp-category-card"><span>Limitless</span><strong id="noncash_limitless_total">—</strong><small id="noncash_limitless_share">Run a report to see the category total</small></article>
                <article class="crp-category-card"><span>GCash</span><strong id="noncash_gcash_total">—</strong><small id="noncash_gcash_share">Run a report to see the category total</small></article>
                <article class="crp-category-card"><span>Bank Payments</span><strong id="noncash_bank_total">—</strong><small id="noncash_bank_share">Check + Credit / Debit</small></article>
                <article class="crp-category-card"><span>Other</span><strong id="noncash_other_total">—</strong><small id="noncash_other_share">Other recorded payment types</small></article>
            </div>
        </div>

        <div class="crp-report-meta">
            <div id="hide_branch_details" class="crp-branch-details" style="display:none;">
                <span><b>Branch</b> <span id="branch_name_report"></span></span>
                <span><b>Code</b> <span id="branch_code_report"></span></span>
                <span><b>TIN</b> <span id="branch_tin_report"></span></span>
                <span><b>Address</b> <span id="branch_address_report"></span></span>
            </div>
            <div><b>Branch</b> <span id="noncash_branch_info">All branches</span></div>
            <div><b>Period</b> <span id="date_range_info">Generate a report to display the selected dates.</span></div>
            <small id="noncash_export_hint">PDF is available for up to 31 days; longer ranges export to Excel.</small>
        </div>

        <div class="crp-chart-shell" id="noncash_empty_state">
            <i class="bi bi-bar-chart-line" aria-hidden="true"></i>
            <strong>Ready to review payments</strong>
            <span>Choose a branch, payment type, and date range to generate this report.</span>
        </div>
        <div class="crp-chart-shell crp-chart-shell-active" id="chartarea_noncash" style="display:none;">
            <canvas id="chart_noncash" aria-label="Non-cash payment totals by category"></canvas>
        </div>

        <div class="crp-table-heading">
            <div><h3>Payment details</h3><p>Use the report filters to load transactions for this view.</p></div>
        </div>
        <div class="table-responsive crp-table-wrap">
            <table class="table crp-table nowrap" id="table_noncash" style="width:100%;">
                <thead><tr><th>#</th><th>Date</th><th>Branch</th><th>Shift</th><th>Cashier</th><th>Payment Type</th><th>Name</th><th>Number</th><th>Reference Number</th><th class="text-end">Amount</th></tr></thead>
                <tbody></tbody>
                <tfoot><tr><td colspan="8"></td><td><strong>TOTAL</strong></td><td class="text-end">₱ <span id="total_non_cash">0.00</span></td></tr></tfoot>
            </table>
        </div>
    </section>
</div>
