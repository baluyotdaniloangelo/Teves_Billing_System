<div class="modal fade cr-modal" id="CreateReceivablesModal" tabindex="-1" aria-labelledby="createReceivableTitle" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <form class="needs-validation" id="ReceivableformNew" novalidate>
                <div class="modal-header">
                    <div><span class="cr-modal-kicker">FINAL STEP</span><h2 class="modal-title" id="createReceivableTitle">Save as receivable</h2></div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-4">
                        <div class="col-lg-5">
                            <section class="cr-modal-summary">
                                <div class="cr-modal-summary-heading"><span class="cr-summary-icon"><i class="bi bi-person-vcard" aria-hidden="true"></i></span><div><small>CLIENT ACCOUNT</small><strong id="client_name_receivables">—</strong></div></div>
                                <dl>
                                    <div><dt>Address</dt><dd id="client_address_receivables">—</dd></div>
                                    <div><dt>TIN</dt><dd id="client_tin_receivables">—</dd></div>
                                    <div><dt>Billing date</dt><dd>{{ now()->format('m/d/y') }}</dd></div>
                                    <div><dt>Control number</dt><dd class="text-muted">Auto-generated after save</dd></div>
                                </dl>
                                <div class="cr-modal-amount"><span>Amount due</span><strong>₱<span id="amount_receivables">0.00</span></strong></div>
                            </section>
                        </div>
                        <div class="col-lg-7">
                            <div class="cr-modal-form-heading"><h3>Receivable details</h3><p>Confirm the payment terms and the period description.</p></div>
                            <div class="cr-field mb-3">
                                <label for="payment_term">Payment term <span class="cr-required">*</span></label>
                                <input type="text" class="form-control" name="payment_term" id="payment_term" required autocomplete="off">
                                <span class="invalid-feedback" id="payment_termError"></span>
                            </div>
                            <div class="cr-field">
                                <label for="receivable_description">Description <span class="cr-required">*</span></label>
                                <textarea class="form-control" id="receivable_description" rows="4" required></textarea>
                                <span class="invalid-feedback" id="receivable_descriptionError"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <span id="loading_data_save_receivables" class="cr-loading" role="status" style="display:none"><span class="spinner-border spinner-border-sm" aria-hidden="true"></span> Saving…</span>
                    <button type="button" class="btn cr-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn cr-primary" id="save-receivables"><i class="bi bi-check2-circle" aria-hidden="true"></i> Save receivable</button>
                </div>
            </form>
        </div>
    </div>
</div>
