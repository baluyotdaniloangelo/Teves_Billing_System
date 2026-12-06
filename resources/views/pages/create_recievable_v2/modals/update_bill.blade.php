<div class="modal fade cr-modal" id="UpdateBillingModal" tabindex="-1" aria-labelledby="updateBillTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <form class="needs-validation" id="BillingformEdit" novalidate>
                <div class="modal-header">
                    <div><span class="cr-modal-kicker">BILLING RECORD</span><h2 class="modal-title" id="updateBillTitle">Update bill</h2></div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6 cr-field"><label for="update_order_date">Date</label><input type="date" class="form-control" name="update_order_date" id="update_order_date" required><span class="invalid-feedback" id="update_order_dateError"></span></div>
                        <div class="col-md-6 cr-field"><label for="update_order_time">Time</label><input type="time" class="form-control" name="update_order_time" id="update_order_time" required><span class="invalid-feedback" id="update_order_timeError"></span></div>
                        <div class="col-12 cr-field"><label for="update_order_po_number">S.O. number</label><input type="text" class="form-control" name="update_order_po_number" id="update_order_po_number" required disabled><span class="invalid-feedback" id="update_order_po_numberError"></span></div>
                        <div class="col-12 cr-field"><label for="update_client_idx">Client</label><input class="form-control" list="update_client_name" name="update_client_name" id="update_client_idx" required autocomplete="off"><span class="invalid-feedback" id="update_client_idxError"></span></div>
                        <div class="col-md-6 cr-field"><label for="update_plate_no">Plate number</label><input type="text" class="form-control" name="update_plate_no" id="update_plate_no" required list="plate_no_list"><span class="invalid-feedback" id="update_plate_noError"></span></div>
                        <div class="col-md-6 cr-field"><label for="update_drivers_name">Driver's name</label><input type="text" class="form-control" name="update_drivers_name" id="update_drivers_name" required list="drivers_list"><span class="invalid-feedback" id="update_drivers_nameError"></span></div>
                        <div class="col-12 cr-field"><label for="update_product_idx">Product</label><input class="form-control" list="product_list" name="update_product_name" id="update_product_idx" required autocomplete="off" onchange="UpdateTotalAmount()"><span class="invalid-feedback" id="update_product_idxError"></span></div>
                        <div class="col-md-6 cr-field"><label for="update_product_manual_price">Manual price</label><div class="input-group"><span class="input-group-text">₱</span><input type="number" class="form-control" placeholder="0.00" name="update_product_manual_price" id="update_product_manual_price" min="0" step=".01" onchange="UpdateTotalAmount()"></div><span class="invalid-feedback" id="update_product_manual_priceError"></span></div>
                        <div class="col-md-6 cr-field"><label for="update_order_quantity">Quantity</label><input type="number" class="form-control" name="update_order_quantity" id="update_order_quantity" min="0.01" step=".01" required onchange="UpdateTotalAmount()"><span class="invalid-feedback" id="update_order_quantityError"></span></div>
                    </div>
                    <div class="cr-edit-total"><span>Updated amount</span><strong>₱<span id="UpdateTotalAmount">0.00</span></strong></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn cr-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn cr-primary" id="update-billing-transaction"><i class="bi bi-save2" aria-hidden="true"></i> Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
