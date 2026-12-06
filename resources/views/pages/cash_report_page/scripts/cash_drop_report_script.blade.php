<script>
(function ($, window) {
    'use strict';

    const csrfToken = @json(csrf_token());

    function toLocalDate(value) { return value ? new Date(value + 'T00:00:00') : null; }
    function formatDate(value) {
        const date = toLocalDate(value);
        return date && !Number.isNaN(date.getTime()) ? date.toLocaleDateString('en-PH', { month: 'short', day: 'numeric', year: 'numeric' }) : value;
    }
    function formatAmount(value) { return (Number(value) || 0).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }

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

    window.setMaxonEndDate_cash_drop = function () { configureDateRange('start_date_cash_drop', 'end_date_cash_drop'); };
    window.CheckEndDateValidity_cash_drop = function () { configureDateRange('start_date_cash_drop', 'end_date_cash_drop'); };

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
            const inputName = field === 'start_date' ? 'start_date_cash_drop' : (field === 'end_date' ? 'end_date_cash_drop' : field);
            const $input = $form.find('[name="' + inputName + '"]');
            if (!$input.length) return;
            $input.addClass('is-invalid');
            $input.nextAll('.invalid-feedback').first().text(Array.isArray(errors[field]) ? errors[field][0] : errors[field]);
        });
        if (!Object.keys(errors).length) $('#cashdrop_report_error').text('The report could not be generated. Please try again.').show();
    }

    function hideModal() {
        const modalElement = document.getElementById('CashDropReportModal');
        if (modalElement && window.bootstrap && window.bootstrap.Modal) window.bootstrap.Modal.getOrCreateInstance(modalElement).hide();
    }

    function activateReportTab() {
        const trigger = document.getElementById('cashdrop-tab');
        if (trigger && window.bootstrap && window.bootstrap.Tab) window.bootstrap.Tab.getOrCreateInstance(trigger).show();
    }

    function updateBranchDetails(branchId) {
        const $details = $('#hide_branch_details_cashdrop');
        if (branchId === 'All') {
            $details.hide();
            $('#branch_name_report_cashdrop,#branch_code_report_cashdrop,#branch_tin_report_cashdrop,#branch_address_report_cashdrop').text('');
            return;
        }
        $.ajax({
            url: @json(route('BranchInfo')),
            type: 'POST',
            data: { branchID: branchId, _token: csrfToken }
        }).done(function (branch) {
            if (!branch) return;
            $('#branch_name_report_cashdrop').text(branch.branch_name || '');
            $('#branch_code_report_cashdrop').text(branch.branch_code || '');
            $('#branch_tin_report_cashdrop').text(branch.branch_tin || '');
            $('#branch_address_report_cashdrop').text(branch.branch_address || '');
            $details.show();
        });
    }

    function exportCashDropReport() {
        const startDate = $('#start_date_cash_drop').val();
        const endDate = $('#end_date_cash_drop').val();
        if (!startDate || !endDate) return;
        const days = Math.ceil(Math.abs(toLocalDate(endDate) - toLocalDate(startDate)) / 86400000);
        const query = $.param({ start_date: startDate, end_date: endDate, company_header: $('#company_header_cash_drop').val(), _token: csrfToken });
        const useExcel = days > 31;
        const endpoint = useExcel ? @json(route('generate_cashdrop_report_excel')) : @json(route('generate_cashdrop_report_pdf'));
        $('#cashdrop_export_hint').text(useExcel ? 'This date range is exported to Excel.' : 'This date range is exported to PDF.');
        window.open(endpoint + '?' + query, '_blank', 'noopener');
    }

    window.download_cashdrop_report_pdf = exportCashDropReport;

    $(function () {
        const $table = $('#table_cashdrop');
        const $form = $('#generate_report_cash_drop_form');
        if (!$table.length || !$form.length) return;

        window.setMaxonEndDate_cash_drop();
        $('#start_date_cash_drop').on('change', window.setMaxonEndDate_cash_drop);
        $('#end_date_cash_drop').on('change', window.CheckEndDateValidity_cash_drop);
        $('#CashDropReportModal').on('show.bs.modal', function () {
            clearFieldErrors($form);
            $('#cashdrop_report_error').hide().text('');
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
            language: { emptyTable: 'No matching cash drops found', zeroRecords: 'No matching cash drops found' },
            order: [[1, 'desc']],
            columns: [
                { data: 'DT_RowIndex', className: 'text-center', orderable: false, searchable: false, defaultContent: '' },
                { data: 'report_date', className: 'text-nowrap', render: safeText, defaultContent: '' },
                { data: 'branch_initial', render: safeText, defaultContent: '' },
                { data: 'shift', render: safeText, defaultContent: '' },
                { data: 'cashiers_name', render: safeText, defaultContent: '' },
                { data: 'total_cash_drop', className: 'text-end', render: $.fn.dataTable.render.number(',', '.', 2, ''), defaultContent: '0.00' }
            ]
        });

        let chart = null;
        function updateChart(rows) {
            const canvas = document.getElementById('chart_cashdrop');
            if (!canvas || !window.Chart) return;
            if (chart) chart.destroy();
            chart = new Chart(canvas.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: rows.map(function (row) { return formatDate(row.report_date); }),
                    datasets: [{ label: 'Cash drop', data: rows.map(function (row) { return Number(row.total_cash_drop) || 0; }), backgroundColor: '#008c83', borderRadius: 4 }]
                },
                options: { responsive: true, maintainAspectRatio: false, legend: { display: false }, scales: { yAxes: [{ ticks: { beginAtZero: true } }] } }
            });
        }

        $form.on('submit', function (event) {
            event.preventDefault();
            clearFieldErrors($form);
            $('#cashdrop_report_error').hide().text('');
            $form.addClass('was-validated');
            window.setMaxonEndDate_cash_drop();
            if (!this.checkValidity()) return;

            const payload = {
                start_date_cash_drop: $('#start_date_cash_drop').val(),
                end_date_cash_drop: $('#end_date_cash_drop').val(),
                company_header_cash_drop: $('#company_header_cash_drop').val(),
                _token: csrfToken
            };
            $('#generate_report_cash_drop').prop('disabled', true);
            $('#loading_data_cash_drop').show();

            $.ajax({
                url: @json(route('generate_cash_drop')),
                type: 'POST',
                data: {
                    start_date: payload.start_date_cash_drop,
                    end_date: payload.end_date_cash_drop,
                    company_header: payload.company_header_cash_drop,
                    _token: csrfToken
                }
            }).done(function (response) {
                const rows = response && Array.isArray(response.data) ? response.data : [];
                const total = rows.reduce(function (sum, row) { return sum + (Number(row.total_cash_drop) || 0); }, 0);
                reportTable.clear().rows.add(rows).draw();
                $('#grand_total_cash_drop').text(formatAmount(total));
                $('#cashdrop_total_metric').text('₱' + formatAmount(total));
                $('#cashdrop_records_metric').text(rows.length.toLocaleString('en-PH'));
                $('#cashdrop_period_metric').text(formatDate(payload.start_date_cash_drop) + ' - ' + formatDate(payload.end_date_cash_drop));
                $('#date_range_info_cashdrop').text(formatDate(payload.start_date_cash_drop) + ' - ' + formatDate(payload.end_date_cash_drop));
                $('#cashdrop_branch_info').text($('#company_header_cash_drop option:selected').text() || 'All branches');
                updateBranchDetails(payload.company_header_cash_drop);

                if (rows.length) {
                    $('#cashdrop_empty_state').hide();
                    $('#chartarea_cashdrop').show();
                    updateChart(rows);
                    const $button = $('<button>', { type: 'button', class: 'btn btn-outline-secondary crp-export-btn' })
                        .append($('<i>', { class: 'bi bi-download', 'aria-hidden': 'true' }))
                        .append(document.createTextNode(' Export PDF / Excel'))
                        .on('click', exportCashDropReport);
                    $('#download_options_cashdrop').empty().append($button);
                } else {
                    $('#chartarea_cashdrop').hide();
                    $('#cashdrop_empty_state').show().find('strong').text('No matching cash drops');
                    $('#cashdrop_empty_state').find('span').text('Try another branch or date range.');
                    $('#download_options_cashdrop').empty();
                }

                reportTable.columns.adjust().responsive.recalc();
                hideModal();
                activateReportTab();
            }).fail(function (xhr) { showServerErrors(xhr, $form); })
                .always(function () {
                    $('#generate_report_cash_drop').prop('disabled', false);
                    $('#loading_data_cash_drop').hide();
                });
        });

        document.addEventListener('shown.bs.tab', function (event) {
            if (event.target && event.target.getAttribute('data-bs-target') === '#cashdrop') {
                reportTable.columns.adjust().responsive.recalc();
                if (chart) chart.resize();
            }
        });
    });
})(window.jQuery, window);
</script>
