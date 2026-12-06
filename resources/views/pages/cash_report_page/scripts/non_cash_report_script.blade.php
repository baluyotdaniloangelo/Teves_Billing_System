<script>
(function ($, window) {
    'use strict';

    const csrfToken = @json(csrf_token());

    function toLocalDate(value) {
        return value ? new Date(value + 'T00:00:00') : null;
    }

    function formatDate(value) {
        const date = toLocalDate(value);
        return date && !Number.isNaN(date.getTime())
            ? date.toLocaleDateString('en-PH', { month: 'short', day: 'numeric', year: 'numeric' })
            : value;
    }

    function formatAmount(value) {
        return (Number(value) || 0).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function categoryKey(paymentType) {
        const value = String(paymentType || '').trim().toLowerCase();
        if (value.includes('limitless')) return 'limitless';
        if (value.includes('gcash') || value.includes('g-cash')) return 'gcash';
        if (value.includes('check') || value.includes('credit') || value.includes('debit') || value.includes('bank')) return 'bank';
        return 'other';
    }

    function summarizeCategories(rows) {
        const totals = { limitless: 0, gcash: 0, bank: 0, other: 0 };
        rows.forEach(function (row) {
            totals[categoryKey(row.payment_type)] += Number(row.total_amount) || 0;
        });
        return [
            { key: 'limitless', label: 'Limitless', amount: totals.limitless, valueId: '#noncash_limitless_total', shareId: '#noncash_limitless_share' },
            { key: 'gcash', label: 'GCash', amount: totals.gcash, valueId: '#noncash_gcash_total', shareId: '#noncash_gcash_share' },
            { key: 'bank', label: 'Bank Payments', amount: totals.bank, valueId: '#noncash_bank_total', shareId: '#noncash_bank_share' },
            { key: 'other', label: 'Other', amount: totals.other, valueId: '#noncash_other_total', shareId: '#noncash_other_share' }
        ];
    }

    function renderCategorySummary(categories, total) {
        categories.forEach(function (category) {
            const share = total > 0 ? ((category.amount / total) * 100).toFixed(1) + '% of filtered total' : '0% of filtered total';
            $(category.valueId).text('₱' + formatAmount(category.amount));
            $(category.shareId).text(share);
        });
    }

    function configureDateRange(startId, endId) {
        const start = document.getElementById(startId);
        const end = document.getElementById(endId);
        if (!start || !end || !start.value) return;

        const maxDate = toLocalDate(start.value);
        maxDate.setMonth(maxDate.getMonth() + 12);
        const maxValue = [maxDate.getFullYear(), String(maxDate.getMonth() + 1).padStart(2, '0'), String(maxDate.getDate()).padStart(2, '0')].join('-');
        end.min = start.value;
        end.max = maxValue;
        if (!end.value || end.value < start.value || end.value > maxValue) end.value = start.value;
    }

    window.setMaxonEndDate = function () { configureDateRange('start_date', 'end_date'); };
    window.CheckEndDateValidity = function () { configureDateRange('start_date', 'end_date'); };

    function clearFieldErrors($form) {
        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('.invalid-feedback').each(function () {
            if (this.dataset.defaultMessage) this.textContent = this.dataset.defaultMessage;
        });
        $form.find('.crp-server-error').remove();
        $form.removeClass('was-validated');
    }

    function showServerErrors(xhr, $form) {
        const errors = xhr.responseJSON && xhr.responseJSON.errors ? xhr.responseJSON.errors : {};
        Object.keys(errors).forEach(function (field) {
            const $input = $form.find('[name="' + field + '"]');
            if (!$input.length) return;
            $input.addClass('is-invalid');
            const $feedback = $input.nextAll('.invalid-feedback').first();
            $feedback.text(Array.isArray(errors[field]) ? errors[field][0] : errors[field]);
        });
        if (!Object.keys(errors).length) {
            $('#noncash_report_error').text('The report could not be generated. Please try again.').show();
        }
    }

    function hideModal(id) {
        const modalElement = document.getElementById(id);
        if (modalElement && window.bootstrap && window.bootstrap.Modal) window.bootstrap.Modal.getOrCreateInstance(modalElement).hide();
    }

    function activateReportTab(id) {
        const trigger = document.getElementById(id);
        if (trigger && window.bootstrap && window.bootstrap.Tab) window.bootstrap.Tab.getOrCreateInstance(trigger).show();
    }

    function branchLabel() {
        return $('#company_header option:selected').text() || 'All branches';
    }

    function updateBranchDetails(branchId, reportMode) {
        const suffix = reportMode === 'cash_drop' ? '_cashdrop' : '';
        const $details = $('#hide_branch_details' + suffix);
        const $branchName = $('#branch_name_report' + suffix);
        const $branchCode = $('#branch_code_report' + suffix);
        const $branchTin = $('#branch_tin_report' + suffix);
        const $branchAddress = $('#branch_address_report' + suffix);
        if (branchId === 'All') {
            $details.hide();
            $branchName.add($branchCode).add($branchTin).add($branchAddress).text('');
            return;
        }

        $.ajax({
            url: @json(route('BranchInfo')),
            type: 'POST',
            data: { branchID: branchId, _token: csrfToken }
        }).done(function (branch) {
            if (!branch) return;
            $branchName.text(branch.branch_name || '');
            $branchCode.text(branch.branch_code || '');
            $branchTin.text(branch.branch_tin || '');
            $branchAddress.text(branch.branch_address || '');
            $details.show();
        });
    }

    function setExportButton() {
        const $button = $('<button>', { type: 'button', class: 'btn btn-outline-secondary crp-export-btn' })
            .append($('<i>', { class: 'bi bi-download', 'aria-hidden': 'true' }))
            .append(document.createTextNode(' Export PDF / Excel'))
            .on('click', window.download_daily_sales_report_pdf);
        $('#download_options').empty().append($button);
    }

    function exportNonCashReport() {
        const startDate = $('#start_date').val();
        const endDate = $('#end_date').val();
        if (!startDate || !endDate) return;

        const days = Math.ceil(Math.abs(toLocalDate(endDate) - toLocalDate(startDate)) / 86400000);
        const query = $.param({
            start_date: startDate,
            end_date: endDate,
            company_header: $('#company_header').val(),
            payment_type: $('#payment_type').val(),
            _token: csrfToken
        });
        const useExcel = days > 31;
        const endpoint = useExcel ? @json(route('generate_non_cash_payment_report_excel')) : @json(route('generate_non_cash_payment_report_pdf'));
        $('#noncash_export_hint').text(useExcel ? 'This date range is exported to Excel.' : 'This date range is exported to PDF.');
        window.open(endpoint + '?' + query, '_blank', 'noopener');
    }

    window.download_daily_sales_report_pdf = exportNonCashReport;

    $(function () {
        const $table = $('#table_noncash');
        const $form = $('#generate_report_form');
        if (!$table.length || !$form.length) return;

        window.setMaxonEndDate();
        $('#start_date').on('change', window.setMaxonEndDate);
        $('#end_date').on('change', window.CheckEndDateValidity);
        $('#NonCashReportModal').on('show.bs.modal', function () {
            clearFieldErrors($form);
            $('#noncash_report_error').hide().text('');
        });

        const safeText = $.fn.dataTable.render.text();
        const reportTable = $table.DataTable({
            responsive: true,
            pageLength: 10,
            lengthChange: true,
            searching: true,
            ordering: true,
            autoWidth: false,
            data: [],
            language: { emptyTable: 'No matching payments found', zeroRecords: 'No matching payments found' },
            order: [[1, 'desc']],
            columns: [
                { data: 'DT_RowIndex', className: 'text-center', orderable: false, searchable: false, defaultContent: '' },
                { data: 'report_date', className: 'text-nowrap', render: safeText, defaultContent: '' },
                { data: 'branch_initial', render: safeText, defaultContent: '' },
                { data: 'shift', render: safeText, defaultContent: '' },
                { data: 'cashiers_name', render: safeText, defaultContent: '' },
                { data: 'payment_type', render: safeText, defaultContent: '' },
                { data: 'payer_name', render: safeText, defaultContent: '' },
                { data: 'payer_number', render: safeText, defaultContent: '' },
                { data: 'reference_number', render: safeText, defaultContent: '' },
                { data: 'total_amount', className: 'text-end', render: $.fn.dataTable.render.number(',', '.', 2, ''), defaultContent: '0.00' }
            ]
        });

        let chart = null;
        function updateChart(categories) {
            const canvas = document.getElementById('chart_noncash');
            if (!canvas || !window.Chart) return;
            if (chart) chart.destroy();
            chart = new Chart(canvas.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: categories.map(function (category) { return category.label; }),
                    datasets: [{ label: 'Collections by category', data: categories.map(function (category) { return category.amount; }), backgroundColor: ['#e96c42', '#008c83', '#56777b', '#aab8ad'], borderRadius: 4 }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    legend: { display: false },
                    scales: { yAxes: [{ ticks: { beginAtZero: true } }] }
                }
            });
        }

        $form.on('submit', function (event) {
            event.preventDefault();
            clearFieldErrors($form);
            $('#noncash_report_error').hide().text('');
            $form.addClass('was-validated');
            window.setMaxonEndDate();
            if (!this.checkValidity()) return;

            const payload = {
                start_date: $('#start_date').val(),
                end_date: $('#end_date').val(),
                company_header: $('#company_header').val(),
                payment_type: $('#payment_type').val(),
                _token: csrfToken
            };
            $('#generate_report').prop('disabled', true);
            $('#loading_data').show();

            $.ajax({ url: @json(route('generate_non_cash_payment')), type: 'POST', data: payload })
                .done(function (response) {
                    const rows = response && Array.isArray(response.data) ? response.data : [];
                    const total = rows.reduce(function (sum, row) { return sum + (Number(row.total_amount) || 0); }, 0);
                    const categories = summarizeCategories(rows);
                    reportTable.clear().rows.add(rows).draw();
                    $('#total_non_cash').text(formatAmount(total));
                    $('#noncash_total_metric').text('₱' + formatAmount(total));
                    $('#noncash_records_metric').text(rows.length.toLocaleString('en-PH'));
                    $('#noncash_type_metric').text($('#payment_type option:selected').text());
                    $('#noncash_period_metric').text(formatDate(payload.start_date) + ' - ' + formatDate(payload.end_date));
                    $('#date_range_info').text(formatDate(payload.start_date) + ' - ' + formatDate(payload.end_date));
                    $('#noncash_branch_info').text(branchLabel());
                    renderCategorySummary(categories, total);
                    updateBranchDetails(payload.company_header);

                    if (rows.length) {
                        $('#noncash_empty_state').hide();
                        $('#chartarea_noncash').show();
                        updateChart(categories);
                        setExportButton();
                    } else {
                        $('#chartarea_noncash').hide();
                        $('#noncash_empty_state').show().find('strong').text('No matching payments');
                        $('#noncash_empty_state').find('span').text('Try another branch, payment type, or date range.');
                        $('#download_options').empty();
                    }

                    reportTable.columns.adjust().responsive.recalc();
                    hideModal('NonCashReportModal');
                    activateReportTab('noncash-tab');
                })
                .fail(function (xhr) { showServerErrors(xhr, $form); })
                .always(function () {
                    $('#generate_report').prop('disabled', false);
                    $('#loading_data').hide();
                });
        });

        window.get_branch_details = function (reportMode) {
            const branchId = reportMode === 'cash_drop' ? $('#company_header_cash_drop').val() : $('#company_header').val();
            updateBranchDetails(branchId, reportMode);
        };

        document.addEventListener('shown.bs.tab', function (event) {
            if (event.target && event.target.getAttribute('data-bs-target') === '#noncash') {
                reportTable.columns.adjust().responsive.recalc();
                if (chart) chart.resize();
            }
        });
    });
})(window.jQuery, window);
</script>
