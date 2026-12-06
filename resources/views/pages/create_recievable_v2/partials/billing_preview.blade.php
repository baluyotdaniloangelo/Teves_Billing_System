<section class="cr-preview-section" aria-labelledby="cr-preview-title">
    <div class="cr-panel cr-empty-state" id="billing_preview_empty">
        <span class="cr-empty-icon"><i class="bi bi-file-earmark-spreadsheet" aria-hidden="true"></i></span>
        <h2 id="cr-preview-title">No billing records loaded yet</h2>
        <p id="billing_preview_empty_message">Choose a branch and client, then generate the list to review matching billings.</p>
    </div>

    <div id="billing_preview_loaded" class="cr-loaded-preview d-none">
        <section class="cr-panel cr-record-panel" aria-labelledby="cr-records-title">
            <div class="cr-record-heading">
                <div>
                    <p class="cr-eyebrow">BILLING PREVIEW</p>
                    <h2 id="cr-records-title">Billing records</h2>
                    <p>Review the selected transactions and receivable details before saving.</p>
                </div>
                <div class="cr-record-actions">
                    <details class="cr-column-menu">
                        <summary class="btn cr-secondary"><i class="bi bi-layout-three-columns" aria-hidden="true"></i> Columns</summary>
                        <div class="cr-column-menu-popover" aria-label="Choose visible billing columns">
                            <label><input type="checkbox" data-column-toggle="3"> Branch</label>
                            <label><input type="checkbox" data-column-toggle="4"> Driver's name</label>
                            <label><input type="checkbox" data-column-toggle="5"> S.O. no.</label>
                            <label><input type="checkbox" data-column-toggle="6"> Description</label>
                        </div>
                    </details>
                    <div id="download_options"></div>
                    <div id="save_options"></div>
                </div>
            </div>

            <div class="cr-client-summary">
                <div><span>Account name</span><strong id="client_name_report">—</strong></div>
                <div><span>TIN</span><strong id="client_tin_report">—</strong></div>
                <div><span>Address</span><strong id="client_address_report">—</strong></div>
                <div><span>Sales order period</span><strong id="po_info">—</strong></div>
                <div><span>Payment terms</span><strong id="payment_terms_report">Set when saved</strong></div>
                <div><span>Billing date</span><strong id="billing_date_info">—</strong></div>
            </div>

            <div class="cr-table-wrap">
                <table class="table display nowrap cell-border" id="billingstatementreport" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Branch</th>
                            <th>Driver's name</th>
                            <th>S.O. no.</th>
                            <th>Description</th>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Unit</th>
                            <th>Price</th>
                            <th>Amount</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                    <tfoot aria-label="Receivable totals">
                        <tr class="cr-summary-pair">
                            <td></td><td></td><td></td><td></td><td></td><td></td>
                            <td></td><th scope="row" class="cr-summary-label">Total Volume (L) (Fuel):</th>
                            <td class="cr-summary-value"><span id="total_volume">0.00</span></td><td>L</td>
                            <th scope="row" class="cr-summary-label">Total Sales:</th><td class="cr-summary-value">₱ <span id="total_due">0.00</span></td><td></td>
                        </tr>
                        <tr class="cr-summary-pair">
                            <td></td><td></td><td></td><td></td><td></td><td></td>
                            <td></td><th scope="row" class="cr-summary-label">Discount Per liter (Fuel):</th>
                            <td class="cr-summary-value"><span id="report_less_per_liter">0.00</span></td><td>L</td>
                            <th scope="row" class="cr-summary-label">VATable Sales:</th><td class="cr-summary-value">₱ <span id="vatable_sales">0.00</span></td><td></td>
                        </tr>
                        <tr class="cr-summary-single">
                            <td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
                            <th scope="row" class="cr-summary-label">VAT Amount:</th><td class="cr-summary-value">₱ <span id="vat_amount">0.00</span></td><td></td>
                        </tr>
                        <tr class="cr-summary-single">
                            <td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
                            <th scope="row" class="cr-summary-label">Less: Discount:</th><td class="cr-summary-value">₱ <span id="total_liters_discount">0.00</span></td><td></td>
                        </tr>
                        <tr class="cr-summary-single">
                            <td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
                            <th scope="row" class="cr-summary-label">Less: With Holding Tax:</th><td class="cr-summary-value">₱ <span id="with_holding_tax">0.00</span></td><td></td>
                        </tr>
                        <tr class="cr-summary-single cr-summary-due">
                            <td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
                            <th scope="row" class="cr-summary-label">TOTAL AMOUNT DUE:</th><td class="cr-summary-value">₱ <span id="total_payable">0.00</span></td><td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </section>
    </div>
</section>
