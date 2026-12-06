(() => {
    const modalElement = document.getElementById('coLoginReminderModal');
    if (!modalElement || !window.bootstrap?.Modal) return;

    window.addEventListener('load', () => {
        window.bootstrap.Modal.getOrCreateInstance(modalElement, {
            backdrop: 'static',
            keyboard: false
        }).show();
    }, { once: true });
})();
