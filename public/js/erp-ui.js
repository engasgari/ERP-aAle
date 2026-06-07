function hydrateErpTables() {
    document.querySelectorAll('.erp-shell table').forEach((table) => {
        const headers = Array.from(table.querySelectorAll('thead th')).map((th) =>
            th.textContent.trim()
        );

        if (!headers.length) {
            return;
        }

        table.querySelectorAll('tbody tr').forEach((row) => {
            Array.from(row.children).forEach((cell, index) => {
                if (!cell.hasAttribute('data-label')) {
                    cell.setAttribute('data-label', headers[index] || '');
                }
            });
        });
    });
}

let erpHydrateTimer = null;

function scheduleErpHydration() {
    window.clearTimeout(erpHydrateTimer);
    erpHydrateTimer = window.setTimeout(hydrateErpTables, 40);
}

function enableErpSpaLinks() {
    document.removeEventListener('click', handleErpSpaClick);
    document.addEventListener('click', handleErpSpaClick);
}

function handleErpSpaClick(event) {
    const link = event.target.closest('a[href]');

    if (!link || !window.Livewire || typeof window.Livewire.navigate !== 'function') {
        return;
    }

    if (link.target === '_blank' || link.hasAttribute('download') || link.closest('[data-no-spa]')) {
        return;
    }

    const url = new URL(link.href, window.location.origin);
    const current = new URL(window.location.href);

    if (url.origin !== current.origin || url.pathname.includes('/excel/') || url.pathname.includes('/worklog/export') || url.pathname.includes('/worklog/template')) {
        return;
    }

    event.preventDefault();
    window.Livewire.navigate(url.pathname + url.search + url.hash);
}

document.addEventListener('DOMContentLoaded', hydrateErpTables);
document.addEventListener('DOMContentLoaded', enableErpSpaLinks);
document.addEventListener('livewire:navigated', () => {
    hydrateErpTables();
    enableErpSpaLinks();
});
document.addEventListener('livewire:update', hydrateErpTables);
document.addEventListener('livewire:morphed', hydrateErpTables);

document.addEventListener('DOMContentLoaded', () => {
    const shell = document.querySelector('.erp-shell');

    if (!shell || !window.MutationObserver) {
        return;
    }

    new MutationObserver(scheduleErpHydration).observe(shell, {
        childList: true,
        subtree: true,
    });
});
