document.addEventListener('DOMContentLoaded', () => {
  // 1. Legacy Mobile Menu Toggle (backward compatibility if custom header is used)
  const mobileBtn = document.getElementById('ag-mobile-toggle');
  const mobileMenu = document.getElementById('ag-mobile-menu');
  if (mobileBtn && mobileMenu) {
    mobileBtn.addEventListener('click', () => {
      const isHidden = mobileMenu.hasAttribute('hidden');
      if (isHidden) {
        mobileMenu.removeAttribute('hidden');
        mobileBtn.setAttribute('aria-expanded', 'true');
      } else {
        mobileMenu.setAttribute('hidden', '');
        mobileBtn.setAttribute('aria-expanded', 'false');
      }
    });
  }

  // 2. Toast Helper
  const toastEl = document.getElementById('ag-toast');
  let toastTimer = null;
  const showToast = (msg) => {
    if (!toastEl) return;
    toastEl.textContent = msg;
    toastEl.removeAttribute('hidden');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toastEl.setAttribute('hidden', ''), 4000);
  };

  // 3. Consultation / Career Modal (supports both [data-open-consultation] and native Gutenberg buttons)
  const modal = document.getElementById('ag-consultation-modal');
  const serviceSelect = document.getElementById('ag-modal-service');
  let lastTriggerEl = null;

  const serviceHashMap = {
    '#konsultasi-strategi': 'Strategi & Transformasi Bisnis',
    '#konsultasi-teknologi': 'Teknologi & Infrastruktur IT',
    '#konsultasi-risiko': 'Manajemen Risiko & Audit',
    '#konsultasi-esg': 'Konsultasi ESG & Keberlanjutan',
    '#konsultasi-korporasi': 'Konsultasi Korporasi',
  };

  const openModal = (prefillService, triggerEl) => {
    if (!modal) return;
    lastTriggerEl = triggerEl || document.activeElement;

    if (prefillService && serviceSelect) {
      let found = false;
      Array.from(serviceSelect.options).forEach((opt) => {
        if (opt.value === prefillService) found = true;
      });
      if (!found) {
        const opt = document.createElement('option');
        opt.value = prefillService;
        opt.textContent = prefillService;
        serviceSelect.appendChild(opt);
      }
      serviceSelect.value = prefillService;
    }

    modal.removeAttribute('hidden');
    document.body.style.overflow = 'hidden';

    const firstInput = modal.querySelector('input[name="name"]');
    if (firstInput) {
      firstInput.focus();
    }
  };

  const closeModal = () => {
    if (!modal || modal.hasAttribute('hidden')) return;
    modal.setAttribute('hidden', '');
    document.body.style.overflow = '';
    if (lastTriggerEl && typeof lastTriggerEl.focus === 'function') {
      lastTriggerEl.focus();
    }
  };

  const modalTriggers = document.querySelectorAll(
    '[data-open-consultation], .ag-trigger-consultation a, a[href^="#konsultasi"]'
  );
  modalTriggers.forEach((trigger) => {
    trigger.addEventListener('click', (e) => {
      e.preventDefault();
      const href = trigger.getAttribute('href') || '';
      const serviceFromAttr =
        trigger.getAttribute('data-service') ||
        (trigger.closest('[data-service]') && trigger.closest('[data-service]').getAttribute('data-service')) ||
        serviceHashMap[href] ||
        '';
      openModal(serviceFromAttr, trigger);
    });
  });

  document.querySelectorAll('[data-close-modal]').forEach((closer) => {
    closer.addEventListener('click', closeModal);
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeModal();
  });

  // 4. REST API Submission (Modal & Contact Page)
  const i18nConfig = (window.AksaraConfig && window.AksaraConfig.i18n) || {};
  document.querySelectorAll('[data-ag-consultation-form]').forEach((form) => {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const btn = form.querySelector('button[type="submit"]');
      const feedback = form.querySelector('.ag-form__feedback');
      const originalText = btn ? btn.textContent : '';

      if (btn) {
        btn.disabled = true;
        btn.textContent = i18nConfig.sending || 'Mengirim...';
      }
      if (feedback) {
        feedback.textContent = '';
        feedback.className = 'ag-form__feedback';
      }

      const payload = Object.fromEntries(new FormData(form).entries());

      try {
        const res = await fetch(window.AksaraConfig.restUrl, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-WP-Nonce': window.AksaraConfig.nonce,
            'X-AG-Nonce': window.AksaraConfig.formNonce || '',
          },
          body: JSON.stringify(payload),
        });
        const data = await res.json();

        if (res.ok && data.success) {
          form.reset();
          if (feedback) {
            feedback.textContent = data.message;
            feedback.classList.add('is-success');
          }
          showToast(i18nConfig.sent || 'Permintaan konsultasi berhasil terkirim.');
          if (form.closest('#ag-consultation-modal')) {
            setTimeout(closeModal, 1800);
          }
        } else {
          throw new Error(data.message || i18nConfig.error || 'Terjadi kesalahan pengiriman.');
        }
      } catch (err) {
        if (feedback) {
          feedback.textContent = err.message;
          feedback.classList.add('is-error');
        }
      } finally {
        if (btn) {
          btn.disabled = false;
          btn.textContent = originalText;
        }
      }
    });
  });

  // 5. Portfolio Sector Filter
  const filterBtns = document.querySelectorAll('[data-portfolio-filter]');
  const caseItems = document.querySelectorAll('[data-portfolio-sector]');
  if (filterBtns.length && caseItems.length) {
    filterBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const sector = btn.getAttribute('data-portfolio-filter');
        filterBtns.forEach((b) => {
          b.classList.remove('is-active');
          b.setAttribute('aria-pressed', 'false');
        });
        btn.classList.add('is-active');
        btn.setAttribute('aria-pressed', 'true');

        caseItems.forEach((item) => {
          const itemSector = item.getAttribute('data-portfolio-sector');
          item.style.display = sector === 'all' || itemSector === sector ? '' : 'none';
        });
      });
    });
  }

  // 6. Language Switcher (ID / EN) supporting both [data-i18n] and native button classes
  const dict = {
    ID: {
      cta_consult: 'Jadwalkan Konsultasi',
      cta_services: 'Eksplorasi Layanan',
      cta_contact: 'Hubungi Kami',
      toast: 'Bahasa diubah ke Bahasa Indonesia (ID).',
    },
    EN: {
      cta_consult: 'Schedule Consultation',
      cta_services: 'Explore Services',
      cta_contact: 'Contact Us',
      toast: 'Language switched to English (EN).',
    },
  };

  const applyLanguage = (lang, announce) => {
    if (!dict[lang]) return;

    document.querySelectorAll('[data-ag-lang]').forEach((b) => {
      const active = b.getAttribute('data-ag-lang') === lang;
      b.classList.toggle('is-active', active);
      b.setAttribute('aria-pressed', active ? 'true' : 'false');
    });

    document.querySelectorAll('[data-i18n]').forEach((el) => {
      const key = el.getAttribute('data-i18n');
      if (dict[lang][key]) {
        el.textContent = dict[lang][key];
      }
    });

    const classMap = {
      cta_consult: '.ag-i18n-cta-consult .wp-block-button__link',
      cta_services: '.ag-i18n-cta-services .wp-block-button__link',
      cta_contact: '.ag-i18n-cta-contact .wp-block-button__link',
    };
    Object.entries(classMap).forEach(([key, selector]) => {
      document.querySelectorAll(selector).forEach((el) => {
        el.textContent = dict[lang][key];
      });
    });

    if (announce) {
      showToast(dict[lang].toast);
    }
  };

  if (window.AksaraConfig && window.AksaraConfig.currentLang === 'EN') {
    applyLanguage('EN', false);
  }

  document.querySelectorAll('[data-ag-lang]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const lang = btn.getAttribute('data-ag-lang');
      document.cookie = `ag_lang=${lang};path=/;max-age=2592000;SameSite=Lax`;
      applyLanguage(lang, true);
    });
  });
});
