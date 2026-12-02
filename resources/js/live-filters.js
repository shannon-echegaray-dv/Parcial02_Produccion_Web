import { syncSubcategories } from './product-categories';

for (const form of document.querySelectorAll('[data-live-filter]')) {
    const results = document.getElementById(form.dataset.liveFilter);

    if (!results || !window.fetch || !window.AbortController || !window.history.pushState) {
        continue;
    }

    const announcement = form.querySelector('[data-filter-announcement]');
    const endpoint = new URL(form.action);
    const controls = [...form.elements].filter(control => control.matches('input[name], select[name]'));
    let active;
    let debounce;

    form.dataset.liveEnhanced = '';
    const mobileFilters = form.querySelector('[data-mobile-filters]');
    if (mobileFilters && matchMedia('(max-width: 55.99rem)').matches) {
        mobileFilters.open = false;
    }

    function formUrl() {
        const url = new URL(endpoint);
        for (const control of controls) {
            const value = control.value.trim();
            if (!control.disabled && value !== '' && value !== control.dataset.filterDefault) {
                url.searchParams.set(control.name, value);
            }
        }
        return url;
    }

    function showValues(params) {
        for (const control of controls) {
            if (control.name !== 'subcategoria') {
                control.value = params.get(control.name) ?? control.dataset.filterDefault ?? '';
            }
        }
        syncSubcategories(form, params.get('subcategoria') ?? '');
    }

    async function load(url, { push = true, focusFrom, pagination = false } = {}) {
        clearTimeout(debounce);
        active?.abort();
        const request = new AbortController();
        active = request;
        results.setAttribute('aria-busy', 'true');

        try {
            const response = await fetch(url, { signal: request.signal, headers: { Accept: 'text/html' } });
            if (!response.ok || response.redirected) {
                throw new Error('No se pudieron obtener los resultados.');
            }

            const html = new DOMParser().parseFromString(await response.text(), 'text/html');
            const next = html.getElementById(results.id);
            if (!next) {
                throw new Error('No se encontró el listado.');
            }

            const restoreFocus = focusFrom && document.activeElement === focusFrom;
            results.replaceChildren(...next.childNodes);
            if (pagination) {
                const heading = results.querySelector('[data-filter-heading]');
                heading?.focus({ preventScroll: true });
                heading?.scrollIntoView({ block: 'start' });
            } else if (restoreFocus) {
                const target = results.querySelector('[data-filter-link]') ?? results.querySelector('[data-filter-heading]');
                target?.focus({ preventScroll: true });
            }
            if (announcement) {
                announcement.textContent = next.dataset.summary ?? '';
            }
            if (push && location.href !== url.href) {
                history.pushState(null, '', url);
            }
        } catch (error) {
            if (error.name !== 'AbortError' && !request.signal.aborted) {
                location.assign(url);
            }
        } finally {
            if (active === request) {
                results.removeAttribute('aria-busy');
                active = undefined;
            }
        }
    }

    form.addEventListener('submit', event => {
        event.preventDefault();
        load(formUrl());
    });

    form.addEventListener('change', event => {
        if (event.target.matches('select')) {
            load(formUrl());
        }
    });

    form.addEventListener('input', event => {
        if (event.target.matches('[data-filter-search]')) {
            active?.abort();
            clearTimeout(debounce);
            debounce = setTimeout(() => load(formUrl()), 280);
        }
    });

    document.addEventListener('click', event => {
        const link = event.target.closest('[data-filter-link], [data-pagination-link]');
        if (!link || !(form.contains(link) || results.contains(link))
            || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
            return;
        }

        event.preventDefault();
        const url = new URL(link.href);
        showValues(url.searchParams);
        load(url, {
            focusFrom: results.contains(link) ? link : undefined,
            pagination: link.hasAttribute('data-pagination-link'),
        });
    });

    window.addEventListener('popstate', () => {
        const url = new URL(location.href);
        showValues(url.searchParams);
        load(url, { push: false });
    });
}

for (const field of document.querySelectorAll('[data-submit-on-change]')) {
    field.form.dataset.liveEnhanced = '';
    field.addEventListener('change', () => field.form.requestSubmit());
}
