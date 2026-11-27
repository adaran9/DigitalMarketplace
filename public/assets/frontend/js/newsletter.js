/**
 * Footer newsletter: submit with fetch and show the confirmation inline (no page reload).
 * The footer stays mounted during in-place navigation, so one delegated listener is enough.
 */
(function () {
  'use strict';

  document.addEventListener('submit', async (event) => {
    const form = event.target.closest('[data-newsletter-form]');
    if (!form) return;
    event.preventDefault();

    const input = form.querySelector('input[name="email"]');
    const button = form.querySelector('button[type="submit"]');
    const feedback = form.parentElement.querySelector('[data-newsletter-feedback]');
    const show = (text, ok) => {
      feedback.textContent = text;
      feedback.classList.toggle('is-success', ok);
      feedback.classList.toggle('is-error', !ok);
    };

    if (!input.value.trim() || !input.checkValidity()) {
      show(input.validationMessage || 'Please enter a valid email address.', false);
      input.focus();
      return;
    }

    button.disabled = true;
    try {
      const response = await fetch(form.action, {
        method: 'POST',
        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        body: new FormData(form),
        credentials: 'same-origin',
      });
      const data = await response.json().catch(() => ({}));

      if (response.ok) {
        show(data.message, true);
        form.reset();
      } else if (response.status === 422) {
        show((data.errors && data.errors.email && data.errors.email[0]) || data.message, false);
      } else if (response.status === 429) {
        show('Too many attempts. Please try again in a minute.', false);
      } else {
        throw new Error('HTTP ' + response.status);
      }
    } catch (e) {
      show('Something went wrong. Please try again.', false);
    } finally {
      button.disabled = false;
    }
  });
})();
