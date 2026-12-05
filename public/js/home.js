/**
 * Homepage Interactive Logic:
 * - Smooth scroll triggers (hero CTA & issue shortcut cards)
 * - Live Chat button (JivoChat with /contact fallback)
 * - Driver Download Form validation, model-to-brand routing, and setup modal
 */
document.addEventListener('DOMContentLoaded', () => {
  const pageRoot = document.getElementById('bw-printer-page');
  const modelInput = document.getElementById('bw-model-input');
  const nameInput = document.getElementById('bw-name-input');
  const phoneInput = document.getElementById('bw-phone-input');
  const formMessage = document.getElementById('bw-form-message');
  const driverForm = document.getElementById('bw-home-driver-form');

  // 1. Smooth Scroll Triggers (Hero CTA & 6 Issue Cards)
  document.querySelectorAll('[data-scroll-target]').forEach((el) => {
    el.addEventListener('click', () => {
      const targetId = el.getAttribute('data-scroll-target');
      const targetEl = targetId ? document.getElementById(targetId) : null;
      if (targetEl) {
        targetEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
        if (modelInput) {
          setTimeout(() => modelInput.focus({ preventScroll: true }), 400);
        }
      }
    });
  });

  // 2. Live Chat Button
  const liveChatBtn = document.getElementById('bw-live-chat-btn');
  if (liveChatBtn) {
    liveChatBtn.addEventListener('click', () => {
      if (window.jivo_api && typeof window.jivo_api.open === 'function') {
        window.jivo_api.open();
      } else {
        window.location.href = '/contact';
      }
    });
  }

  // 3. Modal Elements
  const modal = document.getElementById('home-popup-modal');
  const closeModalBtn = document.getElementById('modal-close-btn');
  const modalModelLabel = document.getElementById('modal-model-label');
  const modalConnectionStep = document.getElementById('home-modal-connection');
  const modalProcessingStep = document.getElementById('home-modal-processing');
  const processingTitle = document.getElementById('home-processing-title');
  const processingImg = document.getElementById('home-processing-img');
  const processingStatus = document.getElementById('home-processing-status');

  let activeModel = '';
  let processingTimer = null;

  function openModal(model) {
    if (!modal) return;
    activeModel = model;
    if (modalModelLabel) modalModelLabel.textContent = model;
    if (modalConnectionStep) modalConnectionStep.style.display = 'grid';
    if (modalProcessingStep) modalProcessingStep.style.display = 'none';
    modal.classList.add('is-open');
    if (pageRoot) pageRoot.classList.add('is-modal-open');
  }

  function closeModal() {
    if (!modal) return;
    if (processingTimer) {
      clearTimeout(processingTimer);
      processingTimer = null;
    }
    modal.classList.remove('is-open');
    if (pageRoot) pageRoot.classList.remove('is-modal-open');
  }

  if (closeModalBtn) {
    closeModalBtn.addEventListener('click', closeModal);
  }
  if (modal) {
    modal.addEventListener('click', (e) => {
      if (e.target === modal) closeModal();
    });
  }
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && modal && modal.classList.contains('is-open')) {
      closeModal();
    }
  });

  // 4. Driver Form Submission
  if (driverForm) {
    driverForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const model = modelInput ? modelInput.value.trim() : '';
      const name = nameInput ? nameInput.value.trim() : '';
      const phone = phoneInput ? phoneInput.value.trim() : '';

      if (!model || !name || !phone) {
        if (formMessage) {
          formMessage.textContent = 'Please enter your printer model number, full name, and mobile number.';
          formMessage.className = 'bw-form-message is-error';
        }
        return;
      }

      if (formMessage) {
        formMessage.textContent = '';
        formMessage.className = 'bw-form-message';
      }

      openModal(model);
    });
  }

  // 5. Connection Selection -> Processing -> Route/Support
  document.querySelectorAll('[data-conn-type]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const connType = btn.getAttribute('data-conn-type') || 'USB';
      if (modalConnectionStep) modalConnectionStep.style.display = 'none';
      if (modalProcessingStep) modalProcessingStep.style.display = 'grid';
      if (processingImg) {
        processingImg.src = connType === 'Wi-Fi' ? '/wifi.png' : '/usb.png';
      }
      if (processingTitle) {
        processingTitle.textContent = `Preparing ${connType} Driver Setup...`;
      }
      if (processingStatus) {
        processingStatus.textContent = `Checking drivers for ${activeModel}...`;
      }

      processingTimer = setTimeout(() => {
        const lower = activeModel.toLowerCase();
        if (lower.includes('epson')) {
          window.location.href = '/printer/epson';
        } else if (lower.includes('brother')) {
          window.location.href = '/printer/brother';
        } else if (lower.includes('canon')) {
          window.location.href = '/printer/canon';
        } else if (lower.includes('hp') || lower.includes('officejet') || lower.includes('laserjet') || lower.includes('deskjet') || lower.includes('envy') || lower.includes('smart tank')) {
          window.location.href = '/hp/download/' + encodeURIComponent(activeModel);
        } else {
          window.location.href = '/hp/download/' + encodeURIComponent(activeModel);
        }
      }, 1500);
    });
  });
});
