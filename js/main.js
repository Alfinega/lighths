/* ============================================================
   Light High School Seguku — Main JavaScript
   ============================================================ */

/* ---------- Page loader (C-LHS-005) ----------
   Kept apart from the rest so an error further down can never leave
   the loader on screen. CSS also clears it after 7 seconds. */
(function () {
  'use strict';
  var loader = document.getElementById('pageLoader');
  if (!loader) return;
  var done = false;
  function hide() {
    if (done) return;
    done = true;
    loader.classList.add('is-done');
    loader.setAttribute('aria-hidden', 'true');
    setTimeout(function () { if (loader.parentNode) loader.parentNode.removeChild(loader); }, 600);
  }
  if (document.readyState === 'complete') hide();
  else window.addEventListener('load', hide);
  /* Slow networks: never hold the page longer than 4 seconds after the HTML is ready. */
  document.addEventListener('DOMContentLoaded', function () { setTimeout(hide, 4000); });
  /* Back/forward cache restores the page as it was; make sure the loader is gone. */
  window.addEventListener('pageshow', function (e) { if (e.persisted) hide(); });
})();

(function () {
  'use strict';

  const $  = (selector, scope) => (scope || document).querySelector(selector);
  const $$ = (selector, scope) => Array.from((scope || document).querySelectorAll(selector));

  /* ---------- AOS scroll animations ---------- */
  if (window.AOS) {
    window.AOS.init({
      once: true,
      duration: 500,
      offset: 40,
      easing: 'ease-out-quad',
      disable: () => window.matchMedia('(prefers-reduced-motion: reduce)').matches
    });
  }

  /* ---------- Navbar scroll behaviour ---------- */
  const mainNav = $('#mainNav');
  if (mainNav) {
    const onScroll = () => {
      mainNav.classList.toggle('scrolled', window.scrollY > 40);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  /* ---------- Active navigation link ---------- */
  const currentPage = window.location.pathname.split('/').pop() || 'index.html';

  $$('#mainNav .nav-link, #mainNav .dropdown-item').forEach((link) => {
    if (link.classList.contains('nav-btn')) return;
    const href = (link.getAttribute('href') || '').split('#')[0];
    if (href && href === currentPage) {
      if (link.classList.contains('dropdown-item')) {
        link.classList.add('active');
        const menu = link.closest('.dropdown-menu');
        const toggle = menu && menu.previousElementSibling;
        if (toggle) toggle.classList.add('active');
      } else if (!link.classList.contains('dropdown-toggle')) {
        link.classList.add('active');
        link.setAttribute('aria-current', 'page');
      }
    }
  });

  /* ---------- Close mobile nav when a link is clicked ---------- */
  const navbarCollapse = $('#navbarNav');
  if (navbarCollapse) {
    $$('.nav-link:not(.dropdown-toggle), .dropdown-item', navbarCollapse).forEach((link) => {
      link.addEventListener('click', () => {
        if (window.bootstrap && navbarCollapse.classList.contains('show')) {
          const instance = window.bootstrap.Collapse.getOrCreateInstance(navbarCollapse, { toggle: false });
          instance.hide();
        }
      });
    });
  }

  /* ---------- Back to top ---------- */
  const backToTop = $('#backToTop');
  if (backToTop) {
    window.addEventListener('scroll', () => {
      backToTop.classList.toggle('visible', window.scrollY > 420);
    }, { passive: true });
    backToTop.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  /* ---------- Animated counters ---------- */
  function animateCounter(el) {
    const target = parseInt(el.getAttribute('data-target'), 10) || 0;
    const duration = 1700;
    const start = performance.now();

    function tick(now) {
      const progress = Math.min(Math.max((now - start) / duration, 0), 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      el.textContent = Math.round(target * eased).toLocaleString();
      if (progress < 1) {
        window.requestAnimationFrame(tick);
      } else {
        el.textContent = target.toLocaleString();
      }
    }
    window.requestAnimationFrame(tick);
  }

  const counters = $$('[data-counter]');
  if (counters.length) {
    if ('IntersectionObserver' in window) {
      const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting && !entry.target.dataset.counted) {
            entry.target.dataset.counted = 'true';
            animateCounter(entry.target);
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.35 });
      counters.forEach((c) => observer.observe(c));
    } else {
      counters.forEach(animateCounter);
    }
  }

  /* ---------- Footer year ---------- */
  $$('.current-year').forEach((el) => {
    el.textContent = String(new Date().getFullYear());
  });

  /* ---------- Gallery filters + lightbox ---------- */
  const filterButtons = $$('.filter-btn');
  const galleryItems = $$('.gallery-item');
  if (filterButtons.length && galleryItems.length) {
    filterButtons.forEach((btn) => {
      btn.addEventListener('click', () => {
        const filter = btn.getAttribute('data-filter') || 'all';
        filterButtons.forEach((b) => {
          b.classList.toggle('active', b === btn);
          b.setAttribute('aria-pressed', b === btn ? 'true' : 'false');
        });
        galleryItems.forEach((item) => {
          const match = filter === 'all' || item.getAttribute('data-category') === filter;
          item.classList.toggle('is-hidden', !match);
        });
      });
    });
  }

  if (window.GLightbox) {
    window.GLightbox({
      selector: '.glightbox',
      touchNavigation: true,
      loop: true,
      zoomable: true,
      draggable: true
    });
  }

  /* ---------- Form helpers ---------- */
  const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
  const phonePattern = /^[+\d()\s-]{7,20}$/;

  function getFieldContainer(input) {
    return input.closest('.form-field') || input.closest('.form-check') || input.parentElement;
  }

  function setFieldError(input, message) {
    const container = getFieldContainer(input);
    if (!container) return;
    input.classList.add('is-invalid');
    input.setAttribute('aria-invalid', 'true');
    let error = container.querySelector('.field-error');
    if (!error) {
      error = document.createElement('div');
      error.className = 'field-error';
      container.appendChild(error);
    }
    error.textContent = message;
    error.classList.add('visible');
  }

  function clearFieldError(input) {
    const container = getFieldContainer(input);
    if (!container) return;
    input.classList.remove('is-invalid');
    input.removeAttribute('aria-invalid');
    const error = container.querySelector('.field-error');
    if (error) {
      error.textContent = '';
      error.classList.remove('visible');
    }
  }

  function validateField(input) {
    const name = input.name;
    const value = (input.value || '').trim();

    if (input.type === 'radio') {
      const group = input.form ? input.form.querySelectorAll('input[name="' + name + '"]') : [input];
      const checked = Array.from(group).some((r) => r.checked);
      const container = getFieldContainer(input);
      const error = container && container.querySelector('.field-error');
      if (input.required && !checked) {
        if (error) { error.textContent = 'Please choose an option.'; error.classList.add('visible'); }
        return false;
      }
      if (error) { error.textContent = ''; error.classList.remove('visible'); }
      return true;
    }

    if (input.type === 'checkbox') {
      if (input.required && !input.checked) {
        setFieldError(input, 'Please tick this box to continue.');
        return false;
      }
      clearFieldError(input);
      return true;
    }

    clearFieldError(input);

    if (input.required && !value) {
      setFieldError(input, 'This field is required.');
      return false;
    }
    if (input.type === 'email' && value && !emailPattern.test(value)) {
      setFieldError(input, 'Please enter a valid email address.');
      return false;
    }
    if (input.type === 'tel' && value && !phonePattern.test(value)) {
      setFieldError(input, 'Please enter a valid phone number.');
      return false;
    }
    if (input.name === 'dob' && value) {
      const date = new Date(value);
      if (Number.isNaN(date.getTime())) {
        setFieldError(input, 'Please enter a valid date.');
        return false;
      }
    }
    if (input.tagName === 'TEXTAREA' && input.name === 'message' && value && value.length < 10) {
      setFieldError(input, 'Please write at least 10 characters.');
      return false;
    }
    return true;
  }

  function validateForm(form) {
    let firstInvalid = null;
    let valid = true;
    const seenRadioGroups = new Set();

    $$('input, select, textarea', form).forEach((input) => {
      if (input.classList.contains('honeypot-field') || input.name === 'website') return;
      if (input.type === 'radio') {
        if (seenRadioGroups.has(input.name)) return;
        seenRadioGroups.add(input.name);
      }
      if (!input.willValidate && input.type !== 'radio' && input.type !== 'checkbox') return;
      if (!validateField(input)) {
        valid = false;
        if (!firstInvalid && !input.classList.contains('honeypot-field')) {
          firstInvalid = input.type === 'radio' ? form.querySelector('input[name="' + input.name + '"]') : input;
        }
      }
    });

    if (firstInvalid) {
      firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
      const focusable = firstInvalid.classList && firstInvalid.classList.contains('radio-pill')
        ? firstInvalid
        : firstInvalid;
      if (focusable && typeof focusable.focus === 'function') {
        setTimeout(() => focusable.focus({ preventScroll: true }), 250);
      }
    }
    return valid;
  }

  function showFormStatus(statusEl, type, html) {
    if (!statusEl) return;
    statusEl.className = 'form-status visible ' + type;
    statusEl.innerHTML = html;
    statusEl.setAttribute('role', 'alert');
  }

  function serializeForm(form) {
    const data = {};
    new FormData(form).forEach((value, key) => {
      if (key === 'website') return;
      data[key] = typeof value === 'string' ? value.trim() : value;
    });
    // Unchecked checkboxes are absent from FormData; send explicit boolean state
    $$('input[type="checkbox"]', form).forEach((cb) => {
      if (!(cb.name in data)) {
        data[cb.name] = cb.name === 'consent' ? '' : '';
      }
    });
    return data;
  }

  function setButtonLoading(button, loading, loadingText) {
    if (!button) return;
    if (loading) {
      button.dataset.originalHtml = button.innerHTML;
      button.disabled = true;
      button.classList.add('btn-loading');
      button.innerHTML = '<span class="btn-spinner" aria-hidden="true"></span>' + (loadingText || 'Please wait…');
    } else {
      button.disabled = false;
      button.classList.remove('btn-loading');
      if (button.dataset.originalHtml) {
        button.innerHTML = button.dataset.originalHtml;
      }
    }
  }

  async function submitJson(form, endpoint) {
    const response = await fetch(endpoint, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify(serializeForm(form))
    });
    let payload = {};
    try {
      payload = await response.json();
    } catch (error) {
      payload = { ok: false, message: 'Unexpected response from the server.' };
    }
    if (!response.ok && payload.ok !== true) {
      throw Object.assign(new Error(payload.message || 'Submission failed'), { payload });
    }
    return payload;
  }

  function attachLiveValidation(form) {
    $$('input, select, textarea', form).forEach((input) => {
      const handler = () => {
        if (input.type === 'radio') {
          const container = getFieldContainer(input);
          const error = container && container.querySelector('.field-error');
          if (error) { error.textContent = ''; error.classList.remove('visible'); }
        } else {
          clearFieldError(input);
        }
      };
      input.addEventListener('input', handler);
      input.addEventListener('change', handler);
    });
  }

  /* ---------- Admissions form ---------- */
  const admissionsForm = $('#admissionsForm');
  if (admissionsForm) {
    attachLiveValidation(admissionsForm);
    const statusEl = $('#admissionsStatus');
    const successPanel = $('#admissionsSuccess');
    const refEl = $('#applicationReference');
    const submitBtn = $('[type="submit"]', admissionsForm);

    admissionsForm.addEventListener('submit', async (event) => {
      event.preventDefault();
      if (!validateForm(admissionsForm)) {
        showFormStatus(statusEl, 'error', '<i class="fa-solid fa-circle-exclamation me-2"></i>Please check the highlighted fields above and try again.');
        return;
      }
      setButtonLoading(submitBtn, true, 'Submitting application…');
      if (statusEl) statusEl.className = 'form-status';

      try {
        const payload = await submitJson(admissionsForm, admissionsForm.getAttribute('action'));
        if (!payload.ok) throw Object.assign(new Error(payload.message), { payload });

        if (refEl) refEl.textContent = payload.reference || '—';
        if (successPanel) successPanel.classList.add('visible');
        admissionsForm.style.display = 'none';
        if (statusEl) statusEl.className = 'form-status';
        if (successPanel) successPanel.scrollIntoView({ behavior: 'smooth', block: 'center' });
        admissionsForm.reset();
        $$('.field-error', admissionsForm).forEach((el) => { el.textContent = ''; el.classList.remove('visible'); });
        $$('.is-invalid', admissionsForm).forEach((el) => el.classList.remove('is-invalid'));
      } catch (error) {
        const payload = error.payload || {};
        if (payload.errors) {
          Object.keys(payload.errors).forEach((fieldName) => {
            const input = admissionsForm.querySelector('[name="' + fieldName + '"]');
            if (input) setFieldError(input, payload.errors[fieldName]);
          });
        }
        const message = payload.message || error.message || 'We could not submit your application right now.';
        showFormStatus(statusEl, 'error',
          '<i class="fa-solid fa-circle-exclamation me-2"></i>' + message +
          ' You can also call <a href="tel:+256705199900">+256 705 199 900</a> or email <a href="mailto:lighthighschoolseguku@gmail.com">lighthighschoolseguku@gmail.com</a>.');
      } finally {
        setButtonLoading(submitBtn, false);
      }
    });

    const newApplicationBtn = $('#newApplicationBtn');
    if (newApplicationBtn) {
      newApplicationBtn.addEventListener('click', () => {
        if (successPanel) successPanel.classList.remove('visible');
        admissionsForm.style.display = '';
        admissionsForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
      });
    }
  }

  /* ---------- Contact form ---------- */
  const contactForm = $('#contactForm');
  if (contactForm) {
    attachLiveValidation(contactForm);
    const statusEl = $('#contactStatus');
    const submitBtn = $('[type="submit"]', contactForm);

    contactForm.addEventListener('submit', async (event) => {
      event.preventDefault();
      if (!validateForm(contactForm)) {
        showFormStatus(statusEl, 'error', '<i class="fa-solid fa-circle-exclamation me-2"></i>Please check the highlighted fields above and try again.');
        return;
      }
      setButtonLoading(submitBtn, true, 'Sending message…');
      if (statusEl) statusEl.className = 'form-status';

      try {
        const payload = await submitJson(contactForm, contactForm.getAttribute('action'));
        if (!payload.ok) throw Object.assign(new Error(payload.message), { payload });
        showFormStatus(statusEl, 'success',
          '<i class="fa-solid fa-circle-check me-2"></i>' + (payload.message || 'Thank you! Your message has been received.') +
          (payload.reference ? ' <span class="d-inline-block mt-1">Reference: <strong>' + payload.reference + '</strong></span>' : ''));
        contactForm.reset();
      } catch (error) {
        const payload = error.payload || {};
        if (payload.errors) {
          Object.keys(payload.errors).forEach((fieldName) => {
            const input = contactForm.querySelector('[name="' + fieldName + '"]');
            if (input) setFieldError(input, payload.errors[fieldName]);
          });
        }
        showFormStatus(statusEl, 'error',
          '<i class="fa-solid fa-circle-exclamation me-2"></i>' + (payload.message || 'Your message could not be sent right now.') +
          ' Please call <a href="tel:+256705199900">+256 705 199 900</a> or email <a href="mailto:lighthighschoolseguku@gmail.com">lighthighschoolseguku@gmail.com</a>.');
      } finally {
        setButtonLoading(submitBtn, false);
      }
    });
  }

  /* ---------- Copy reference number ---------- */
  const copyBtn = $('#copyReferenceBtn');
  if (copyBtn) {
    copyBtn.addEventListener('click', async () => {
      const refEl = $('#applicationReference');
      if (!refEl) return;
      const text = refEl.textContent || '';
      try {
        await navigator.clipboard.writeText(text);
        const original = copyBtn.innerHTML;
        copyBtn.innerHTML = '<i class="fa-solid fa-check"></i> Copied';
        setTimeout(() => { copyBtn.innerHTML = original; }, 2000);
      } catch (error) {
        /* Clipboard may be unavailable on non-HTTPS origins — ignore */
      }
    });
  }

  /* ---------- School videos (C-LHS-005) ----------
     A poster button stands in for each YouTube video, so nothing loads
     from YouTube until someone chooses to play it. */
  $$('.video-play[data-yt]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const id = btn.getAttribute('data-yt');
      if (!/^[A-Za-z0-9_-]{11}$/.test(id)) return;
      const title = btn.getAttribute('data-title') || 'Light High School Seguku video';
      const frame = document.createElement('iframe');
      frame.src = 'https://www.youtube-nocookie.com/embed/' + id + '?autoplay=1&rel=0&modestbranding=1&playsinline=1';
      frame.title = title;
      frame.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
      frame.allowFullscreen = true;
      frame.referrerPolicy = 'strict-origin-when-cross-origin';
      btn.replaceWith(frame);
    });
  });

  /* The official TikTok feed loads only when its panel comes near the screen. */
  const tiktokFeed = $('#tiktokFeed');
  if (tiktokFeed) {
    const loadTikTok = () => {
      if (tiktokFeed.dataset.loaded) return;
      tiktokFeed.dataset.loaded = '1';
      const script = document.createElement('script');
      script.src = 'https://www.tiktok.com/embed.js';
      script.async = true;
      document.body.appendChild(script);
    };
    if ('IntersectionObserver' in window) {
      const io = new IntersectionObserver((entries) => {
        if (entries.some((entry) => entry.isIntersecting)) { io.disconnect(); loadTikTok(); }
      }, { rootMargin: '400px 0px' });
      io.observe(tiktokFeed);
    } else {
      loadTikTok();
    }
  }
})();
