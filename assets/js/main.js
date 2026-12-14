document.addEventListener('DOMContentLoaded', () => {
  const toggle = document.querySelector('.menu-toggle');
  const nav = document.querySelector('.main-nav');
  if (toggle && nav) {
    const mobileMenu = window.matchMedia('(max-width: 760px)');
    const setMenuOpen = open => {
      nav.classList.toggle('open', open);
      toggle.setAttribute('aria-expanded', String(open));
      toggle.setAttribute('aria-label', open ? 'Close navigation' : 'Open navigation');
    };

    toggle.addEventListener('click', () => {
      setMenuOpen(toggle.getAttribute('aria-expanded') !== 'true');
    });
    nav.querySelectorAll('a').forEach(link => link.addEventListener('click', () => setMenuOpen(false)));
    document.addEventListener('click', event => {
      if (mobileMenu.matches && !nav.contains(event.target) && !toggle.contains(event.target)) setMenuOpen(false);
    });
    document.addEventListener('keydown', event => {
      if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
        setMenuOpen(false);
        toggle.focus();
      }
    });
    window.addEventListener('resize', () => {
      if (!mobileMenu.matches) setMenuOpen(false);
    });
  }

  document.querySelectorAll('[data-lightbox]').forEach(item => {
    item.addEventListener('click', () => {
      const box = document.querySelector('.lightbox');
      if (!box) return;
      const image = box.querySelector('img');
      image.src = item.dataset.lightbox;
      image.alt = item.querySelector('img')?.alt ? `Enlarged: ${item.querySelector('img').alt}` : 'Enlarged event photograph';
      box.hidden = false;
      box.setAttribute('role', 'dialog');
      box.setAttribute('aria-modal', 'true');
      box.setAttribute('aria-label', 'Event photograph preview');
      document.body.style.overflow = 'hidden';
      box.querySelector('.lightbox-close').focus();
    });
  });
  const lightbox = document.querySelector('.lightbox');
  if (lightbox) {
    let lightboxTrigger = null;
    const close = () => {
      lightbox.hidden = true;
      document.body.style.overflow = '';
      if (lightboxTrigger) lightboxTrigger.focus();
    };
    document.querySelectorAll('[data-lightbox]').forEach(item => {
      item.addEventListener('click', () => { lightboxTrigger = item; });
    });
    lightbox.querySelector('.lightbox-close').addEventListener('click', close);
    lightbox.addEventListener('click', event => { if (event.target === lightbox) close(); });
    document.addEventListener('keydown', event => {
      if (!lightbox.hidden && event.key === 'Escape') close();
    });
  }

  const form = document.querySelector('.booking-form');
  if (form) {
    form.addEventListener('submit', async event => {
      event.preventDefault();
      const message = form.querySelector('.form-message');
      const button = form.querySelector('.submit-button');
      message.textContent = '';
      message.className = 'form-message';
      if (!form.reportValidity()) return;
      button.disabled = true;
      const original = button.innerHTML;
      button.textContent = 'Sending your request…';
      try {
        const response = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { 'Accept': 'application/json' } });
        const contentType = response.headers.get('content-type') || '';
        if (!contentType.includes('application/json')) throw new Error('The server returned an unexpected response. Please try again or contact us directly.');
        const result = await response.json();
        if (!response.ok || !result.success) throw new Error(result.message || 'We could not send your request. Please try again.');
        message.textContent = result.message || 'Thank you. Your booking request has been sent.';
        message.classList.add('success');
        form.reset();
      } catch (error) {
        if (error instanceof SyntaxError) {
          message.textContent = 'We could not read the server response. Please try again or contact us directly.';
        } else {
          message.textContent = error.message || 'Something went wrong. Please try again or contact us directly.';
        }
        message.classList.add('error');
      } finally {
        button.disabled = false;
        button.innerHTML = original;
      }
    });
  }
});