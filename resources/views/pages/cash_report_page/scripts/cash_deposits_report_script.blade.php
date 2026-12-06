<script>
(function () {
    'use strict';
    const form = document.getElementById('cash_deposit_report_filter_form');
    const start = document.getElementById('cdr-start');
    const end = document.getElementById('cdr-end');
    if (!form || !start || !end) return;

    function syncEndDate() {
        end.min = start.value;
        if (end.value && end.value < start.value) end.value = start.value;
    }

    start.addEventListener('change', syncEndDate);
    form.addEventListener('submit', function (event) {
        syncEndDate();
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        form.classList.add('was-validated');
    });
})();
</script>
