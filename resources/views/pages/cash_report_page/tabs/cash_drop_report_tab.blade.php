<div class="tab-pane fade" id="cashdrop" role="tabpanel" aria-labelledby="cashdrop-tab" tabindex="0">
    <section class="crp-report-panel">
        <div class="crp-report-heading">
            <div class="crp-report-title">
                <span class="crp-report-icon crp-icon-teal"><i class="bi bi-cash-stack" aria-hidden="true"></i></span>
                <div>
                    <h2>Cash Drop</h2>
                    <p>Review cash drops by date, branch, shift, and cashier.</p>
                </div>
            </div>
            <div class="crp-report-actions">
                <div id="download_options_cashdrop" class="crp-export-options"></div>
                <button type="button" class="btn crp-outline-btn" data-bs-toggle="modal" data-bs-target="#CashDropReportModal">
                    <i class="bi bi-sliders" aria-hidden="true"></i> Report filters
                </button>
            </div>
        </div>

        <div class="crp-summary-grid crp-summary-grid-three">
            <article class="crp-summary-card"><span>Total cash drop</span><strong id="cashdrop_total_metric">—</strong><small>Cash drop entries in period</small></article>
            <article class="crp-summary-card"><span>Report entries</span><strong id="cashdrop_records_metric">—</strong><small>Matching cashier reports</small></article>
            <article class="crp-summary-card"><span>Report period</span><strong id="cashdrop_period_metric">—</strong><small>Selected date range</small></article>
        </div>

        <div class="crp-report-meta">
            <div id="hide_branch_details_cashdrop" class="crp-branch-details" style="display:none;">
                <span><b>Branch</b> <span id="branch_name_report_cashdrop"></span></span>
                <span><b>Code</b> <span id="branch_code_report_cashdrop"></span></span>
                <span><b>TIN</b> <span id="branch_tin_report_cashdrop"></span></span>
                <span><b>Address</b> <span id="branch_address_report_cashdrop"></span></span>
            </div>
            <div><b>Branch</b> <span id="cashdrop_branch_info">All branches</span></div>
            <div><b>Period</b> <span id="date_range_info_cashdrop">Generate a report to display the selected dates.</span></div>
            <small id="cashdrop_export_hint">PDF is available for up to 31 days; longer ranges export to Excel.</small>
        </div>

        <div class="crp-chart-shell" id="cashdrop_empty_state">
            <i class="bi bi-bar-chart-line" aria-hidden="true"></i>
            <strong>Ready to review cash drops</strong>
            <span>Choose a branch and date range to generate this report.</span>
        </div>
        <div class="crp-chart-shell crp-chart-shell-active" id="chartarea_cashdrop" style="display:none;">
            <canvas id="chart_cashdrop" aria-label="Cash drop totals by date"></canvas>
        </div>

        <div class="crp-table-heading">
            <div><h3>Cash drop details</h3><p>Use the report filters to load cashier entries for this view.</p></div>
        </div>
        <div class="table-responsive crp-table-wrap">
            <table class="table crp-table nowrap" id="table_cashdrop" style="width:100%;">
                <thead><tr><th>#</th><th>Date</th><th>Branch</th><th>Shift</th><th>Cashier</th><th class="text-end">Amount</th></tr></thead>
                <tbody></tbody>
                <tfoot><tr><td colspan="4"></td><td><strong>TOTAL</strong></td><td class="text-end">₱ <span id="grand_total_cash_drop">0.00</span></td></tr></tfoot>
            </table>
        </div>
    </section>
</div>
