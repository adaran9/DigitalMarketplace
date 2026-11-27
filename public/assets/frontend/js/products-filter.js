/**
 * AJAX filtering for the products listing (/products).
 *
 * Registered as a page module for app-nav.js (@section('page', 'products')).
 * The filter <form id="product-filters"> is the single source of truth: every control
 * (search, category links, sort tabs, rating, price) writes into the form, then the form
 * state is serialised into the URL and only the results + category list are re-rendered.
 * Links keep real hrefs, so the page still works without JavaScript.
 */
(function () {
  'use strict';

  window.DMPages = window.DMPages || {};

  window.DMPages.products = function (root) {
    const form = root.querySelector('#product-filters');
    const results = root.querySelector('#product-results');
    if (!form || !results) return null;

    const categoriesBox = form.querySelector('[data-categories]');
    const titleEl = root.querySelector('[data-page-title]');
    const searchInput = form.elements.q;
    const toggle = root.querySelector('[data-toggle-filters]');
    const FIELDS = ['q', 'category', 'sort', 'min_price', 'max_price'];

    let controller = null;
    let searchTimer = null;
    let lastSearch = searchInput.value.trim();

    // Below 992px the sidebar is an expandable panel (theme CSS: .filter-sidebar.show).
    const mobile = window.matchMedia('(max-width: 991.98px)');
    const panelOpen = () => mobile.matches && form.classList.contains('show');
    const closePanel = () => {
      form.classList.remove('show');
      if (toggle) toggle.setAttribute('aria-expanded', 'false');
    };

    const pushUrl = (url) => (window.DMNav ? window.DMNav.push(url) : history.pushState({ dmNav: true }, '', url));

    /** Build the query string from the form, skipping empty values. */
    const buildUrl = () => {
      const params = new URLSearchParams();
      new FormData(form).forEach((value, key) => {
        const v = String(value).trim();
        if (v !== '') params.set(key, v);
      });
      const qs = params.toString();
      return form.action + (qs ? '?' + qs : '');
    };

    /**
     * @param {boolean} close  close the mobile panel and jump to the results afterwards
     */
    const load = async (url, { scroll = false, close = false } = {}) => {
      if (controller) controller.abort();
      controller = new AbortController();
      results.style.opacity = '0.5';
      results.style.pointerEvents = 'none';

      try {
        const response = await fetch(url, {
          headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
          cache: 'no-store',
          signal: controller.signal,
        });
        if (!response.ok) throw new Error('HTTP ' + response.status);
        const data = await response.json();

        results.innerHTML = data.results;
        if (categoriesBox) categoriesBox.innerHTML = data.categories;
        if (titleEl) titleEl.textContent = data.title;
        document.title = document.title.replace(/^[^|]*/, data.title + ' ');

        pushUrl(url);
        if (close && panelOpen()) {
          closePanel();
          scroll = true;
        }
        if (scroll) {
          const top = (toggle && mobile.matches ? toggle : results).getBoundingClientRect().top + window.scrollY - 90;
          window.scrollTo({ top, behavior: 'smooth' });
        }
      } catch (error) {
        if (error.name === 'AbortError') return;
        window.location.href = url; // fall back to a normal page load
      } finally {
        results.style.opacity = '';
        results.style.pointerEvents = '';
      }
    };

    const apply = (options) => load(buildUrl(), options);

    const resetForm = () => {
      FIELDS.forEach((name) => { if (form.elements[name]) form.elements[name].value = ''; });
      form.querySelectorAll('input[name="rating"]').forEach((radio) => (radio.checked = false));
    };

    /** A new search term searches the whole catalog: reset the category filter. */
    const syncCategoryWithSearch = () => {
      const term = searchInput.value.trim();
      if (term !== lastSearch) {
        lastSearch = term;
        if (term !== '') form.elements.category.value = '';
      }
    };

    // --- Handlers -------------------------------------------------------------------
    // While typing: live results, panel stays open so the keyboard/input don't jump away.
    const onSearchInput = () => {
      clearTimeout(searchTimer);
      searchTimer = setTimeout(() => {
        syncCategoryWithSearch();
        apply();
      }, 400);
    };
    // Native "x" button and Enter on <input type=search> fire `search`.
    const onSearchCommit = () => {
      clearTimeout(searchTimer);
      syncCategoryWithSearch();
      apply({ close: true });
    };
    const onChange = (event) => {
      if (['rating', 'min_price', 'max_price'].includes(event.target.name)) apply({ close: true });
    };
    const onSubmit = (event) => {
      event.preventDefault();
      clearTimeout(searchTimer);
      syncCategoryWithSearch();
      apply({ close: true });
    };
    const onSortSelect = (event) => {
      if (!event.target.matches('[data-sort-select]')) return;
      form.elements.sort.value = event.target.value;
      apply();
    };
    const onToggle = () => {
      const open = form.classList.toggle('show');
      toggle.setAttribute('aria-expanded', String(open));
    };
    // Delegated on root so it runs before app-nav's window-level link handler.
    const onClick = (event) => {
      const link = event.target.closest('a');
      if (!link || event.metaKey || event.ctrlKey || event.shiftKey || event.button !== 0) return;

      if (link.hasAttribute('data-category') && form.contains(link)) {
        event.preventDefault();
        form.elements.category.value = link.dataset.category;
        apply({ close: true });
      } else if (link.hasAttribute('data-sort') && results.contains(link)) {
        event.preventDefault();
        form.elements.sort.value = link.dataset.sort;
        apply();
      } else if (link.closest('[data-pagination]') && results.contains(link)) {
        event.preventDefault();
        load(link.href, { scroll: true });
      } else if (link.hasAttribute('data-reset-filters')) {
        event.preventDefault();
        resetForm();
        lastSearch = '';
        apply({ close: true });
      }
    };

    searchInput.addEventListener('input', onSearchInput);
    searchInput.addEventListener('search', onSearchCommit);
    form.addEventListener('change', onChange);
    form.addEventListener('submit', onSubmit);
    root.addEventListener('click', onClick);
    results.addEventListener('change', onSortSelect);
    if (toggle) toggle.addEventListener('click', onToggle);

    // --- Cleanup when navigating away --------------------------------------------------
    return function cleanup() {
      clearTimeout(searchTimer);
      if (controller) controller.abort();
      searchInput.removeEventListener('input', onSearchInput);
      searchInput.removeEventListener('search', onSearchCommit);
      form.removeEventListener('change', onChange);
      form.removeEventListener('submit', onSubmit);
      root.removeEventListener('click', onClick);
      results.removeEventListener('change', onSortSelect);
      if (toggle) toggle.removeEventListener('click', onToggle);
    };
  };
})();
