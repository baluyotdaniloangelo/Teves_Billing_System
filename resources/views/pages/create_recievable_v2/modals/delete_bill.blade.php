<div class="modal fade cr-modal" id="BillDeleteModal" tabindex="-1" aria-labelledby="deleteBillTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div><span class="cr-modal-kicker">CONFIRM ACTION</span><h2 class="modal-title" id="deleteBillTitle">Delete billing record?</h2></div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="cr-delete-intro">This removes the selected bill from the generated list.</p>
                <dl class="cr-delete-details">
                    <div><dt>Date &amp; time</dt><dd><span id="bill_delete_order_date"></span> <span id="bill_delete_order_time"></span></dd></div>
                    <div><dt>S.O. number</dt><dd id="bill_delete_order_po_number"></dd></div>
                    <div><dt>Client</dt><dd id="bill_delete_client_name"></dd></div>
                    <div><dt>Plate / driver</dt><dd><span id="bill_delete_plate_no"></span> · <span id="bill_delete_drivers_name"></span></dd></div>
                    <div><dt>Product / quantity</dt><dd><span id="bill_delete_product_name"></span> · <span id="bill_delete_order_quantity"></span></dd></div>
                    <div class="cr-delete-amount"><dt>Total amount</dt><dd>₱<span id="bill_delete_order_total_amount"></span></dd></div>
                </dl>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn cr-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="deleteBillConfirmed" value="" data-bs-dismiss="modal"><i class="bi bi-trash3" aria-hidden="true"></i> Delete bill</button>
            </div>
        </div>
    </div>
</div>
