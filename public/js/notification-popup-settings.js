(() => {
    document.querySelectorAll('[data-audience-card]').forEach(card => {
        const select = card.querySelector('[data-audience-select]');
        if (!select) return;

        const syncAudienceOptions = () => {
            card.querySelectorAll('[data-audience-options]').forEach(group => {
                const active = group.dataset.audienceOptions === select.value;
                group.hidden = !active;
                group.querySelectorAll('input[type="checkbox"]').forEach(input => {
                    input.disabled = !active;
                });
            });
        };

        select.addEventListener('change', syncAudienceOptions);
        syncAudienceOptions();

        const search = card.querySelector('.nc-user-search');
        if (search) {
            search.addEventListener('input', () => {
                const term = search.value.trim().toLowerCase();
                card.querySelectorAll('[data-user-option]').forEach(option => {
                    option.hidden = !option.dataset.search.includes(term);
                });
            });
        }
    });
})();
