(() => {
    const hiddenTab = document.getElementById('co-active-tab');
    if (!hiddenTab) return;

    document.querySelectorAll('.co-tab[data-bs-toggle="tab"]').forEach(button => {
        button.addEventListener('shown.bs.tab', () => {
            const tab = button.dataset.stage;
            hiddenTab.value = tab;
            const url = new URL(window.location.href);
            url.searchParams.set('tab', tab);
            window.history.replaceState(null, '', url);
        });
    });
})();
