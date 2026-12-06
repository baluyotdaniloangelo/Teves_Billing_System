<script>
$(function () {
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': "{{ csrf_token() }}" }
    });

    initFuelExpensesTable();
});

let FuelExpensesTable;

function initFuelExpensesTable() {
    if (!$('#FuelExpensesTable').length) return;

    if ($.fn.DataTable.isDataTable('#FuelExpensesTable')) {
        $('#FuelExpensesTable').DataTable().destroy();
    }

    FuelExpensesTable = $('#FuelExpensesTable').DataTable({
        processing: true,
        responsive: true,
        paging: true,
        searching: false,
        info: false,
        autoWidth: false,
        ajax: {
            url: "{{ route('GetFuelExpensesList') }}",
            type: 'POST',
            data: function (data) {
                data.CashiersReportId = {{ $CashiersReportId ?? ($cashiers_report_id ?? 0) }};
            },
            dataSrc: function (response) {
                const rows = Array.isArray(response) ? response : (response.data || []);
                $('#fuel_expenses_total').text(formatFuelExpenseMoney(rows.reduce((sum, row) => sum + Number(row.amount || 0), 0)));
                return rows;
            }
        },
        columns: [
            {
                data: null,
                orderable: false,
                searchable: false,
                className: 'text-center',
                render: function (data, type, row, meta) { return meta.row + 1; }
            },
            { data: 'client_name', defaultContent: '-' },
            { data: 'expense_type', defaultContent: '-' },
            { data: 'purpose', defaultContent: '-' },
            {
                data: null,
                render: function (data, type, row) {
                    return row.product_name
                        ? [row.product_name, row.product_unit_measurement].filter(Boolean).join(' ')
                        : (row.item_description || '-');
                }
            },
            {
                data: 'order_quantity',
                className: 'text-end',
                render: function (value) {
                    return value === null || value === '' ? '-' : Number(value).toLocaleString('en-PH', {
                        minimumFractionDigits: 2, maximumFractionDigits: 2
                    });
                }
            },
            {
                data: 'unit_price',
                className: 'text-end',
                render: function (value) { return formatFuelExpenseMoney(value); }
            },
            {
                data: 'amount',
                className: 'text-end fw-semibold',
                render: function (value) { return formatFuelExpenseMoney(value); }
            },
            { data: 'remarks', defaultContent: '-' },
            {
                data: null,
                orderable: false,
                searchable: false,
                className: 'text-center text-nowrap',
                render: function (data, type, row) {
                    return `
                        <button type="button" class="btn btn-sm btn-primary EditFuelExpense"
                                data-id="${row.cashiers_report_fuel_expenses_id}" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-danger DeleteFuelExpense"
                                data-id="${row.cashiers_report_fuel_expenses_id}" title="Delete">
                            <i class="bi bi-trash3-fill"></i>
                        </button>`;
                }
            }
        ],
        order: [[1, 'asc']],
        language: { emptyTable: 'No Fuel expenses found.' }
    });

    if (typeof autoAdjustColumns === 'function') autoAdjustColumns(FuelExpensesTable);
}

function formatFuelExpenseMoney(value) {
    return '₱ ' + Number(value || 0).toLocaleString('en-PH', {
        minimumFractionDigits: 2, maximumFractionDigits: 2
    });
}

function reloadFuelExpensesTable() {
    if (FuelExpensesTable) FuelExpensesTable.ajax.reload(null, false);
    if (typeof LoadCashiersReportSummary === 'function') LoadCashiersReportSummary();
    if (typeof UpdateCashiersReportSummary === 'function') UpdateCashiersReportSummary();
}

function showFuelExpenseModal(selector) {
    const element = document.querySelector(selector);
    if (element && window.bootstrap && bootstrap.Modal) {
        bootstrap.Modal.getOrCreateInstance(element).show();
    }
}

function hideFuelExpenseModal(selector) {
    const element = document.querySelector(selector);
    if (element && window.bootstrap && bootstrap.Modal) {
        bootstrap.Modal.getOrCreateInstance(element).hide();
    }
}

function getFuelExpenseDatalistOption(listId, value) {
    let match = null;
    $('#' + listId + ' option').each(function () {
        if (this.value === value) {
            match = $(this);
            return false;
        }
    });
    return match;
}

function clearFuelExpenseErrors() {
    $('#CashierReportFuelExpensesForm .is-invalid').removeClass('is-invalid');
    $('#CashierReportFuelExpensesForm .invalid-feedback').removeClass('d-block');
    $('#fuel_expense_client, #fuel_expense_item').each(function () {
        this.setCustomValidity('');
    });
}

function resetFuelExpenseForm() {
    const reportId = $('#cashiers_report_fuel_expenses_report_id').val();
    const form = document.getElementById('CashierReportFuelExpensesForm');
    if (!form) return;

    form.reset();
    $('#cashiers_report_fuel_expenses_id').val(0);
    $('#cashiers_report_fuel_expenses_report_id').val(reportId);
    $('#CashierReportFuelExpensesModalLabel').text('Add Expense');
    clearFuelExpenseErrors();
    setFuelExpenseSaveButton(false);
}

function setFuelExpenseSaveButton(isUpdating, isSaving) {
    const button = $('#save-fuel-expense');
    button.prop('disabled', !!isSaving);
    button.html(isSaving
        ? '<span class="spinner-border spinner-border-sm me-2"></span>Saving...'
        : (isUpdating
            ? '<i class="bi bi-check-circle-fill me-2"></i>Update Expense'
            : '<i class="bi bi-save-fill me-2"></i>Save Expense'));
}

function updateFuelExpenseProductFields() {
    const itemValue = $('#fuel_expense_item').val();
    const option = getFuelExpenseDatalistOption('fuelExpenseProductList', itemValue);
    const isProduct = !!option;

    if (isProduct) {
        const price = Number(option.attr('data-price') || 0);
        $('#fuel_expense_unit_price').val(price.toFixed(2));
        $('#fuel_expense_quantity').attr('required', true);
        updateFuelExpenseCalculatedAmount();
    } else {
        $('#fuel_expense_quantity').removeAttr('required');
        // When changing to a manual description, do not leave a product price behind.
        $('#fuel_expense_unit_price').val('');
    }
}

function updateFuelExpenseCalculatedAmount() {
    const option = getFuelExpenseDatalistOption('fuelExpenseProductList', $('#fuel_expense_item').val());
    if (!option) return;

    const quantity = Number($('#fuel_expense_quantity').val() || 0);
    const price = Number(option.attr('data-price') || 0);
    $('#fuel_expense_unit_price').val(price.toFixed(2));
    $('#fuel_expense_amount').val((quantity * price).toFixed(2));
}

$('#fuel_expense_item').on('input change', updateFuelExpenseProductFields);
$('#fuel_expense_quantity').on('input change', updateFuelExpenseCalculatedAmount);

$('#fuel_expense_client').on('input change', function () {
    const value = this.value.trim();
    const option = value ? getFuelExpenseDatalistOption('fuelExpenseClientList', value) : null;
    this.setCustomValidity(value && !option ? 'Select a client from the list or clear this field.' : '');
});

$('#CashierReportFuelExpensesModal').on('show.bs.modal', function () {
    if (Number($('#cashiers_report_fuel_expenses_id').val() || 0) === 0) resetFuelExpenseForm();
});

$('#clear-fuel-expense').on('click', function () {
    window.setTimeout(resetFuelExpenseForm, 0);
});

$('#CashierReportFuelExpensesForm').on('submit', function (event) {
    event.preventDefault();
    clearFuelExpenseErrors();

    const form = this;
    const clientName = $('#fuel_expense_client').val().trim();
    const clientOption = clientName
        ? getFuelExpenseDatalistOption('fuelExpenseClientList', clientName)
        : null;
    const itemValue = $('#fuel_expense_item').val().trim();
    const productOption = itemValue
        ? getFuelExpenseDatalistOption('fuelExpenseProductList', itemValue)
        : null;

    if (clientName && !clientOption) {
        $('#fuel_expense_client')[0].setCustomValidity('Select a client from the list or clear this field.');
        $('#fuel_expense_client').addClass('is-invalid')[0].reportValidity();
        return;
    }

    $('#fuel_expense_client')[0].setCustomValidity('');
    if (productOption && !Number($('#fuel_expense_quantity').val())) {
        $('#fuel_expense_quantity').addClass('is-invalid').trigger('focus');
        return;
    }

    if (!form.checkValidity()) {
        form.classList.add('was-validated');
        form.reportValidity();
        return;
    }

    const recordId = Number($('#cashiers_report_fuel_expenses_id').val() || 0);
    const formData = $(form).serializeArray().filter(function (field) {
        return field.name !== 'client_idx' && field.name !== 'product_idx';
    });
    formData.push({ name: 'client_idx', value: clientOption ? clientOption.attr('data-id') : '' });
    formData.push({ name: 'product_idx', value: productOption ? productOption.attr('data-id') : '' });

    const url = recordId > 0
        ? "{{ route('UpdateFuelExpense') }}"
        : "{{ route('SaveFuelExpense') }}";
    setFuelExpenseSaveButton(recordId > 0, true);

    $.ajax({
        url: url,
        type: 'POST',
        data: $.param(formData),
        success: function (response) {
            hideFuelExpenseModal('#CashierReportFuelExpensesModal');
            resetFuelExpenseForm();
            reloadFuelExpensesTable();
            if (typeof showSuccessModal === 'function') {
                showSuccessModal(response.message || 'Fuel expense saved successfully.');
            }
        },
        error: function (xhr) {
            const errors = xhr.responseJSON && xhr.responseJSON.errors ? xhr.responseJSON.errors : {};
            Object.keys(errors).forEach(function (field) {
                const input = $('[name="' + field + '"]');
                input.addClass('is-invalid');
                const errorElement = document.getElementById(field + 'Error');
                if (errorElement) {
                    errorElement.textContent = Array.isArray(errors[field]) ? errors[field][0] : errors[field];
                    errorElement.classList.add('d-block');
                }
            });
            if (!Object.keys(errors).length && typeof showValidationErrorModal === 'function') {
                showValidationErrorModal((xhr.responseJSON && xhr.responseJSON.message) || 'Unable to save Fuel expense.');
            }
        },
        complete: function () {
            setFuelExpenseSaveButton(recordId > 0, false);
        }
    });
});

function editFuelExpenseRecord(id) {
    $.ajax({
        url: "{{ route('FuelExpenseInfo') }}",
        type: 'POST',
        data: { cashiers_report_fuel_expenses_id: id },
        success: function (response) {
            const row = Array.isArray(response) ? response[0] : ((response.data || [])[0] || response);
            if (!row || !row.cashiers_report_fuel_expenses_id) return;

            resetFuelExpenseForm();
            $('#cashiers_report_fuel_expenses_id').val(row.cashiers_report_fuel_expenses_id);
            $('#cashiers_report_fuel_expenses_report_id').val(row.cashiers_report_id);
            $('#fuel_expense_type').val(row.expense_type || '');
            $('#fuel_expense_purpose').val(row.purpose || '');
            $('#fuel_expense_item').val(row.product_name
                ? [row.product_name, row.product_unit_measurement].filter(Boolean).join(' ')
                : (row.item_description || ''));
            $('#fuel_expense_quantity').val(row.order_quantity ?? '');
            $('#fuel_expense_unit_price').val(row.unit_price ?? '');
            $('#fuel_expense_amount').val(row.amount ?? '');
            $('#fuel_expense_remarks').val(row.remarks || '');

            const clientOption = $('#fuelExpenseClientList option').filter(function () {
                return String($(this).attr('data-id')) === String(row.client_idx);
            }).first();
            $('#fuel_expense_client').val(clientOption.length ? clientOption.val() : (row.client_name || ''));
            $('#fuel_expense_quantity').prop('required', !!row.product_idx);
            $('#CashierReportFuelExpensesModalLabel').text('Update Expense');
            setFuelExpenseSaveButton(true, false);
            showFuelExpenseModal('#CashierReportFuelExpensesModal');
        },
        error: function (xhr) {
            if (typeof showValidationErrorModal === 'function') {
                showValidationErrorModal((xhr.responseJSON && xhr.responseJSON.message) || 'Unable to load Fuel expense.');
            }
        }
    });
}

$(document).on('click', '.EditFuelExpense', function () {
    editFuelExpenseRecord($(this).data('id'));
});

$(document).on('click', '.DeleteFuelExpense', function () {
    const row = FuelExpensesTable.row($(this).closest('tr')).data();
    if (!row) return;

    $('#fuel_expense_delete_id').val(row.cashiers_report_fuel_expenses_id);
    $('#fuel_expense_delete_client').text(row.client_name || '-');
    $('#fuel_expense_delete_type').text(row.expense_type || '-');
    $('#fuel_expense_delete_purpose').text(row.purpose || '-');
    $('#fuel_expense_delete_item').text(row.product_name
        ? [row.product_name, row.product_unit_measurement].filter(Boolean).join(' ')
        : (row.item_description || '-'));
    $('#fuel_expense_delete_quantity').text(row.order_quantity == null ? '-' : row.order_quantity);
    $('#fuel_expense_delete_unit_price').text(Number(row.unit_price || 0).toLocaleString('en-PH', {
        minimumFractionDigits: 2, maximumFractionDigits: 2
    }));
    $('#fuel_expense_delete_remarks').text(row.remarks || '-');
    $('#fuel_expense_delete_amount').text(Number(row.amount || 0).toLocaleString('en-PH', {
        minimumFractionDigits: 2, maximumFractionDigits: 2
    }));
    showFuelExpenseModal('#CashierReportFuelExpensesDeleteModal');
});

$('#deleteFuelExpenseConfirmed').on('click', function () {
    const button = $(this);
    const id = $('#fuel_expense_delete_id').val();
    if (!id) return;

    button.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Deleting...');
    $.ajax({
        url: "{{ route('DeleteFuelExpense') }}",
        type: 'POST',
        data: { cashiers_report_fuel_expenses_id: id },
        success: function (response) {
            hideFuelExpenseModal('#CashierReportFuelExpensesDeleteModal');
            reloadFuelExpensesTable();
            if (typeof showSuccessModal === 'function') {
                showSuccessModal(response.message || 'Fuel expense deleted successfully.');
            }
        },
        error: function (xhr) {
            if (typeof showValidationErrorModal === 'function') {
                showValidationErrorModal((xhr.responseJSON && xhr.responseJSON.message) || 'Unable to delete Fuel expense.');
            }
        },
        complete: function () {
            button.prop('disabled', false).html('<i class="bi bi-trash3-fill me-2"></i>Delete Expense');
        }
    });
});
</script>
