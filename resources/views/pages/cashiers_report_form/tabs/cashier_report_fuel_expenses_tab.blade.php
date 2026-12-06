<!-- FUEL CASHIER REPORT EXPENSES TAB -->
<div class="tab-pane fade"
     id="fuel_expenses"
     role="tabpanel"
     aria-labelledby="fuel_expenses-tab">

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

        <div class="card-header bg-white border-0 py-3 px-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <small class="text-muted text-uppercase fw-semibold">Fuel Cashier Report</small>
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-cash-stack text-success me-2"></i>
                        Expenses
                    </h5>
                    <small class="text-muted">Cash Outs / Repair &amp; Maintenance / Raffle Prizes</small>
                </div>

                <div class="d-flex align-items-center gap-3"><span class="small text-muted">Total expenses: <strong class="text-dark" id="fuel_expenses_total">₱ 0.00</strong></span><button type="button"
                        class="btn btn-success shadow-sm fuel-report-action-btn"
                        data-bs-toggle="modal"
                        data-bs-target="#CashierReportFuelExpensesModal">
                    <i class="bi bi-plus-circle me-1"></i>Add
                </button></div>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle dataTable display nowrap cell-border"
                       id="FuelExpensesTable"
                       style="width:100%;">
                    <thead>
                        <tr class="report">
                            <th><i class="bi bi-hash" aria-hidden="true"></i>#</th>
                            <th><i class="bi bi-person" aria-hidden="true"></i>Account Name</th>
                            <th><i class="bi bi-tag" aria-hidden="true"></i>Type</th>
                            <th><i class="bi bi-clipboard-check" aria-hidden="true"></i>Purpose</th>
                            <th><i class="bi bi-box-seam" aria-hidden="true"></i>Item/s</th>
                            <th><i class="bi bi-cart3" aria-hidden="true"></i>QTY.</th>
                            <th><i class="bi bi-tag-fill" aria-hidden="true"></i>SRP</th>
                            <th><i class="bi bi-cash-stack" aria-hidden="true"></i>Amount</th>
                            <th><i class="bi bi-chat-left-text" aria-hidden="true"></i>Remarks</th>
                            <th><i class="bi bi-three-dots" aria-hidden="true"></i>Action</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>

    </div>
</div>
