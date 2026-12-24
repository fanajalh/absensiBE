// Let Laravel render and authorize every destination. Only reuse compatible layouts.
(() => {
    const config = document.currentScript.dataset;
    const catalog = config.shell === 'catalog';
    const student = config.shell === 'student';
    const regions = catalog ? ['header', 'main'] : student
        ? ['.gs-sidebar', 'main', '#studentDock', '#studentToastWrap'] : ['#gsSidebar', '.gs-main'];
    const catalogPaths = [config.products, config.articles];
    const loadingStatus = document.createElement('div');
    loadingStatus.setAttribute('role', 'status');
    loadingStatus.setAttribute('aria-live', 'polite');
    loadingStatus.setAttribute('aria-atomic', 'true');
    loadingStatus.style.cssText = [
        'position:fixed', 'top:14px', 'left:50%', 'transform:translateX(-50%)',
        'z-index:100000', 'display:none', 'align-items:center', 'gap:9px',
        'padding:10px 15px', 'border-radius:9999px', 'background:#121316',
        'color:#fff', 'font:700 12px/1.2 system-ui,sans-serif',
        'box-shadow:0 8px 24px rgba(9,26,50,.2)', 'pointer-events:none',
    ].join(';');
    loadingStatus.innerHTML = '<span aria-hidden="true" style="width:14px;height:14px;border:2px solid #64748B;border-top-color:#C8FF3E;border-radius:50%;animation:gs-navigation-spin .7s linear infinite"></span><span>Memuat halaman…</span>';
    const loadingStyle = document.createElement('style');
    loadingStyle.textContent = '@keyframes gs-navigation-spin{to{transform:rotate(360deg)}}';
    document.head.appendChild(loadingStyle);
    document.body.appendChild(loadingStatus);
    let pending;

    function isCatalogUrl(url) {
        return url.origin === location.origin && catalogPaths.some(path =>
            url.pathname === path || url.pathname.startsWith(path + '/'));
    }

    async function visit(url) {
        pending?.abort();
        const request = new AbortController();
        pending = request;
        const loadingStartedAt = Date.now();
        loadingStatus.style.display = 'flex';
        let isLeavingPage = false;
        try {
            const response = await fetch(url, {
                mode: 'same-origin', signal: request.signal, headers: { Accept: 'text/html' }
            });
            if (!response.ok || response.redirected || !response.headers.get('content-type')?.includes('text/html')) {
                throw new Error();
            }
            const next = new DOMParser().parseFromString(await response.text(), 'text/html');
            if (!next.querySelector('script[data-shell="' + config.shell + '"]')) throw new Error();
            const replacements = regions.map(selector => {
                const current = document.querySelector(selector);
                const replacement = next.querySelector(selector);
                if (!current || !replacement || current.querySelector('script') || replacement.querySelector('script')) {
                    throw new Error();
                }
                return [current, replacement];
            });
            if (request.signal.aborted) return;
            history.pushState({ gsNavigation: true }, '', url);
            for (const [current, replacement] of replacements) current.replaceWith(replacement);
            document.title = next.title;
            window.closeMobileDrawer?.();
            document.dispatchEvent(new Event('gs:navigated'));
            const main = document.querySelector('main');
            main.tabIndex = -1;
            main.focus({ preventScroll: true });
            window.scrollTo(0, 0);
        } catch {
            if (!request.signal.aborted) {
                isLeavingPage = true;
                location.assign(url);
            }
        } finally {
            if (!request.signal.aborted && !isLeavingPage) {
                const visibleFor = Date.now() - loadingStartedAt;
                if (visibleFor < 250) {
                    await new Promise(resolve => setTimeout(resolve, 250 - visibleFor));
                }
                if (pending === request) loadingStatus.style.display = 'none';
            }
        }
    }

    document.addEventListener('click', event => {
        const link = event.target.closest?.('a[href]');
        if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey ||
            event.ctrlKey || event.shiftKey || event.altKey || link.target || link.hasAttribute('download')) return;
        const url = new URL(link.href);
        if (url.origin !== location.origin || url.hash || link.hasAttribute('onclick')) return;
        const menu = student ? '.gs-sidebar a, #studentDock a' : '#gsSidebar nav a, #gsSidebar details a';
        if (catalog ? !isCatalogUrl(url) : !link.matches(menu)) return;
        event.preventDefault();
        visit(url);
    });

    document.addEventListener('submit', event => {
        const form = event.target;
        const url = new URL(form.action);
        if (!catalog || event.defaultPrevented || form.method !== 'get' || !isCatalogUrl(url)) return;
        event.preventDefault();
        url.search = new URLSearchParams(new FormData(form)).toString();
        visit(url);
    });
    // Restore from the server so Back never displays stale authenticated content.
    window.addEventListener('popstate', () => { pending?.abort(); location.reload(); });
    window.addEventListener('pagehide', () => pending?.abort());
})();
