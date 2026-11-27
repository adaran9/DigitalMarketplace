/**
 * In-place navigation for the public site.
 *
 * Header, category bar, footer and all global scripts stay loaded; only
 * <div id="page-content"> is swapped. Each response is still a normal,
 * server-rendered Laravel page (so SEO, deep links and no-JS keep working) —
 * we simply fetch it, take its #page-content and drop it into the current page.
 *
 * Page-specific JS registers itself as:
 *     window.DMPages = window.DMPages || {};
 *     window.DMPages.products = function (root) { ...; return function cleanup() {} };
 * and the page declares it with  @section('page', 'products').
 *
 * Opt out per link/form with  data-no-swap.
 */
(function () {
  'use strict';

  const container = document.getElementById('page-content');
  if (!container || !window.fetch || !window.history.pushState || !window.DOMParser) return;

  window.DMPages = window.DMPages || {};

  const loadedScripts = new Set(
    Array.from(document.scripts).map((s) => s.src).filter(Boolean)
  );
  const EXCLUDED_PATHS = [/^\/admin(\/|$)/, /^\/logout$/, /^\/storage\//, /^\/dashboard(\/|$)/, /^\/profile(\/|$)/];
  const FILE_EXT = /\.(pdf|zip|png|jpe?g|gif|svg|webp|mp4|mp3|csv|xlsx?|docx?)$/i;

  let cleanup = null;
  let controller = null;

  // ---------------------------------------------------------------- progress bar
  const bar = document.createElement('div');
  bar.className = 'page-progress';
  document.body.appendChild(bar);
  let barTimer = null;
  const progress = {
    start() {
      clearTimeout(barTimer);
      bar.classList.add('is-active');
      bar.style.width = '15%';
      barTimer = setTimeout(() => (bar.style.width = '70%'), 150);
    },
    done() {
      clearTimeout(barTimer);
      bar.style.width = '100%';
      setTimeout(() => { bar.classList.remove('is-active'); bar.style.width = '0'; }, 250);
    },
  };

  // ---------------------------------------------------------------- page lifecycle
  function autoHideToasts() {
    container.querySelectorAll('[data-autohide-toast]').forEach((toast) => {
      setTimeout(() => toast.classList.remove('show'), 3500);
    });
  }

  function runPageScripts() {
    autoHideToasts();
    if (typeof cleanup === 'function') {
      try { cleanup(); } catch (e) { console.error(e); }
    }
    cleanup = null;

    if (window.DM && typeof window.DM.initContent === 'function') {
      try { window.DM.initContent(); } catch (e) { console.error(e); }
    }

    const page = container.dataset.page;
    if (page && typeof window.DMPages[page] === 'function') {
      try { cleanup = window.DMPages[page](container) || null; } catch (e) { console.error(e); }
    }
  }

  /** Execute <script> tags that arrived inside the swapped content (once per src). */
  async function executeScripts(root) {
    for (const old of Array.from(root.querySelectorAll('script'))) {
      if (old.src && loadedScripts.has(old.src)) { old.remove(); continue; }
      const script = document.createElement('script');
      Array.from(old.attributes).forEach((attr) => script.setAttribute(attr.name, attr.value));
      if (old.src) {
        loadedScripts.add(old.src);
        await new Promise((resolve) => {
          script.onload = script.onerror = resolve;
          old.replaceWith(script);
        });
      } else {
        script.textContent = old.textContent;
        old.replaceWith(script);
      }
    }
  }

  function updateChrome(doc) {
    document.title = doc.title;

    // Elements outside #page-content that must reflect the new page (e.g. cart badge).
    doc.querySelectorAll('[data-sync]').forEach((fresh) => {
      const current = document.querySelector(`[data-sync="${fresh.dataset.sync}"]`);
      if (current) current.innerHTML = fresh.innerHTML;
    });

    // Active state in the main menus.
    const path = window.location.pathname;
    document.querySelectorAll('.nav-menu__link[href]').forEach((link) => {
      const linkPath = new URL(link.href, window.location.origin).pathname;
      const active = linkPath === '/' ? path === '/' : path === linkPath || path.startsWith(linkPath + '/');
      link.classList.toggle('active', active);
    });

    // Close the mobile menu / overlays if they were open.
    document.querySelectorAll('.mobile-menu.active').forEach((el) => el.classList.remove('active'));
    document.querySelectorAll('.side-overlay.show').forEach((el) => el.classList.remove('show'));
    document.body.classList.remove('scroll-hide-sm');
    document.querySelectorAll('.modal.show').forEach((el) => window.bootstrap?.Modal.getInstance(el)?.hide());
  }

  async function render(html, url, { push, replace, scrollTo }) {
    const doc = new DOMParser().parseFromString(html, 'text/html');
    const fresh = doc.getElementById('page-content');
    if (!fresh) {
      // Different layout (dashboard, error page, ...) -> normal navigation.
      window.location.href = url;
      return;
    }

    container.innerHTML = fresh.innerHTML;
    container.dataset.page = fresh.dataset.page || '';

    if (push && url !== window.location.href) history.pushState({ dmNav: true }, '', url);
    else if (push || replace) history.replaceState({ dmNav: true }, '', url);

    updateChrome(doc);
    await executeScripts(container);
    runPageScripts();

    const hash = new URL(url, window.location.origin).hash;
    const target = hash && document.getElementById(decodeURIComponent(hash.slice(1)));
    if (target) target.scrollIntoView();
    else if (scrollTo !== false) window.scrollTo({ top: 0, behavior: 'instant' in document.documentElement.style ? 'instant' : 'auto' });

    document.dispatchEvent(new CustomEvent('dm:page-load', { detail: { url } }));
  }

  async function visit(url, { method = 'GET', body = null, push = true, scrollTo } = {}) {
    if (controller) controller.abort();
    controller = new AbortController();
    progress.start();

    try {
      const response = await fetch(url, {
        method,
        body,
        headers: { 'X-DM-Navigate': '1', Accept: 'text/html' },
        credentials: 'same-origin',
        signal: controller.signal,
      });
      const finalUrl = response.redirected ? response.url : url;
      const type = response.headers.get('Content-Type') || '';
      if (!type.includes('text/html')) {
        window.location.href = finalUrl;
        return;
      }
      const html = await response.text();
      // POST -> redirect -> GET: record the final URL as a new entry.
      await render(html, finalUrl, { push: push || method !== 'GET', scrollTo });
    } catch (error) {
      if (error.name === 'AbortError') return;
      console.error(error);
      if (method === 'GET') window.location.href = url;
    } finally {
      progress.done();
    }
  }

  // ---------------------------------------------------------------- link handling
  function shouldHandleLink(link, event) {
    if (event.defaultPrevented || event.button !== 0) return false;
    if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return false;
    if (link.hasAttribute('data-no-swap') || link.closest('[data-no-swap]')) return false;
    if (link.target && link.target !== '_self') return false;
    if (link.hasAttribute('download')) return false;

    const href = link.getAttribute('href');
    if (!href || href.startsWith('#') || href.startsWith('javascript:') || href.startsWith('mailto:') || href.startsWith('tel:')) return false;

    const url = new URL(link.href, window.location.href);
    if (url.origin !== window.location.origin) return false;
    if (EXCLUDED_PATHS.some((re) => re.test(url.pathname)) || FILE_EXT.test(url.pathname)) return false;
    // Same page, only the hash differs -> let the browser scroll.
    if (url.pathname === window.location.pathname && url.search === window.location.search && url.hash) return false;
    return true;
  }

  // Listen on window (bubble phase) so page-level handlers on document run first
  // and can call preventDefault() (e.g. AJAX filters on /products).
  window.addEventListener('click', (event) => {
    const link = event.target.closest && event.target.closest('a[href]');
    if (!link || !shouldHandleLink(link, event)) return;
    event.preventDefault();
    visit(link.href);
  });

  // Forms opt in with data-swap (GET search forms, contact form, ...).
  window.addEventListener('submit', (event) => {
    const form = event.target;
    if (event.defaultPrevented || !form.matches('form[data-swap]')) return;
    event.preventDefault();

    const method = (form.getAttribute('method') || 'GET').toUpperCase();
    const data = new FormData(form);
    if (event.submitter && event.submitter.name) data.append(event.submitter.name, event.submitter.value);

    if (method === 'GET') {
      const params = new URLSearchParams();
      data.forEach((value, key) => { if (String(value).trim() !== '') params.append(key, value); });
      const qs = params.toString();
      visit(form.action + (qs ? '?' + qs : ''));
    } else {
      visit(form.action, { method: 'POST', body: data, scrollTo: false });
    }
  });

  window.addEventListener('popstate', (event) => {
    if (!event.state || !event.state.dmNav) return;
    visit(window.location.href, { push: false });
  });

  // ---------------------------------------------------------------- boot
  history.replaceState({ dmNav: true }, '', window.location.href);
  window.DMNav = { visit, replace: (url) => history.replaceState({ dmNav: true }, '', url), push: (url) => history.pushState({ dmNav: true }, '', url) };

  // main.js already ran initContent() on document ready; only start the page module here.
  const startPage = () => {
    autoHideToasts();
    const page = container.dataset.page;
    if (page && typeof window.DMPages[page] === 'function') cleanup = window.DMPages[page](container) || null;
  };
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', startPage);
  else startPage();
})();
