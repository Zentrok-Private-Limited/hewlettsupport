/**
 * Brand Wizard & Interactive Diagnostic Terminal Engine
 */
document.addEventListener('DOMContentLoaded', () => {
  const wizardOverlay = document.getElementById('wizard-modal-overlay');
  if (!wizardOverlay) return;

  const brandName = wizardOverlay.getAttribute('data-brand-name') || 'HP';
  const rawBrand = wizardOverlay.getAttribute('data-brand-id') || 'hp';

  // Step containers
  const stepGetStarted = document.getElementById('step-get-started');
  const stepConfirmModel = document.getElementById('step-confirm-model');
  const stepSelectConnection = document.getElementById('step-select-connection');
  const stepLoader = document.getElementById('step-loader');
  const stepTerminal = document.getElementById('step-terminal');
  const stepFinalError = document.getElementById('step-final-error');

  const modelInputs = document.querySelectorAll('.wizard-model-input');
  const terminalLogContainer = document.getElementById('terminal-log-stream');
  const terminalActiveView = document.getElementById('terminal-active-view');
  const terminalFailedView = document.getElementById('terminal-failed-view');

  const loaderTitle = document.getElementById('loader-dynamic-title');
  const loaderSub = document.getElementById('loader-dynamic-subtitle');
  const loaderCheckBadge = document.getElementById('loader-check-badge');
  const loaderTargetImg = document.getElementById('loader-target-img');

  const statusDriver = document.getElementById('status-driver');
  const statusConnection = document.getElementById('status-connection');
  const statusSpooler = document.getElementById('status-spooler');

  let currentModel = '';
  let connectionType = 'usb'; // 'usb' | 'wifi'
  let activeTimers = [];

  function clearAllTimers() {
    activeTimers.forEach(t => clearTimeout(t));
    activeTimers = [];
  }

  function hideAllSteps() {
    [stepGetStarted, stepConfirmModel, stepSelectConnection, stepLoader, stepTerminal, stepFinalError].forEach(step => {
      if (step) step.classList.add('hidden');
    });
  }

  window.openWizardStep = function (stepName) {
    clearAllTimers();
    wizardOverlay.classList.remove('hidden');
    hideAllSteps();

    if (stepName === 'GET_STARTED' && stepGetStarted) {
      stepGetStarted.classList.remove('hidden');
    } else if (stepName === 'CONFIRM_MODEL' && stepConfirmModel) {
      stepConfirmModel.classList.remove('hidden');
    } else if (stepName === 'SELECT_CONNECTION' && stepSelectConnection) {
      stepSelectConnection.classList.remove('hidden');
    } else if (stepName === 'LOADER' && stepLoader) {
      stepLoader.classList.remove('hidden');
      startLoaderSequence();
    } else if (stepName === 'TERMINAL' && stepTerminal) {
      stepTerminal.classList.remove('hidden');
      startTerminalSequence();
    } else if (stepName === 'FINAL_ERROR' && stepFinalError) {
      stepFinalError.classList.remove('hidden');
    }
  };

  window.closeWizard = function () {
    clearAllTimers();
    wizardOverlay.classList.add('hidden');
    hideAllSteps();
  };

  // Sync inputs
  modelInputs.forEach(input => {
    input.addEventListener('input', (e) => {
      currentModel = e.target.value.trim();
      modelInputs.forEach(other => { if (other !== input) other.value = currentModel; });
      updateConfirmModelBtn();
    });
  });

  function updateConfirmModelBtn() {
    document.querySelectorAll('.confirm-model-btn').forEach(btn => {
      btn.disabled = !currentModel;
      if (currentModel) {
        btn.classList.remove('opacity-50', 'cursor-not-allowed');
      } else {
        btn.classList.add('opacity-50', 'cursor-not-allowed');
      }
    });
  }

  // Trigger from hero/page buttons
  document.querySelectorAll('.trigger-download-hero').forEach(btn => {
    btn.addEventListener('click', () => openWizardStep('GET_STARTED'));
  });

  document.querySelectorAll('.trigger-download-form').forEach(btn => {
    btn.addEventListener('click', () => {
      if (currentModel) {
        openWizardStep('SELECT_CONNECTION');
      } else {
        openWizardStep('CONFIRM_MODEL');
      }
    });
  });

  // Let's start from GET_STARTED
  const startToConfirmBtn = document.getElementById('start-to-confirm-btn');
  if (startToConfirmBtn) {
    startToConfirmBtn.addEventListener('click', () => openWizardStep('CONFIRM_MODEL'));
  }

  // Confirm model to SELECT_CONNECTION
  document.querySelectorAll('.confirm-model-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      if (currentModel) openWizardStep('SELECT_CONNECTION');
    });
  });

  // Connection selection buttons
  const selectUsbBtn = document.getElementById('select-conn-usb');
  const selectWifiBtn = document.getElementById('select-conn-wifi');

  if (selectUsbBtn) {
    selectUsbBtn.addEventListener('click', () => {
      connectionType = 'usb';
      openWizardStep('LOADER');
    });
  }

  if (selectWifiBtn) {
    selectWifiBtn.addEventListener('click', () => {
      connectionType = 'wifi';
      openWizardStep('LOADER');
    });
  }

  // Multi-stage loader steps
  function startLoaderSequence() {
    const isUsb = connectionType === 'usb';
    if (loaderCheckBadge) loaderCheckBadge.textContent = isUsb ? 'USB CHECK' : 'WIFI CHECK';
    if (loaderTargetImg) loaderTargetImg.src = isUsb ? '/usb.png' : '/wifi.png';

    const stages = [
      { text: "Checking Printer Spooler...", sub: isUsb ? "Verify your printer's USB connection for a seamless setup process." : "Verify your printer's Wi-Fi network for a seamless setup process." },
      { text: "Verifying printer services...", sub: isUsb ? "Verify your printer's USB connection for a seamless setup process." : "Verify your printer's Wi-Fi network for a seamless setup process." },
      { text: isUsb ? "Checking USB printer response..." : "Checking network printer response...", sub: isUsb ? "Verify your printer's USB connection for a seamless setup process." : "Verify your printer's Wi-Fi network for a seamless setup process." },
      { text: "Preparing driver installation...", sub: isUsb ? "Verify your printer's USB connection for a seamless setup process." : "Verify your printer's Wi-Fi network for a seamless setup process." }
    ];

    let currentStage = 0;
    function setStage(idx) {
      if (loaderTitle) loaderTitle.textContent = stages[idx].text;
      if (loaderSub) loaderSub.textContent = stages[idx].sub;
    }

    setStage(0);

    const stepInterval = setInterval(() => {
      currentStage++;
      if (currentStage < stages.length) {
        setStage(currentStage);
      } else {
        clearInterval(stepInterval);
        openWizardStep('TERMINAL');
      }
    }, 4000);

    activeTimers.push(stepInterval);
  }

  // Terminal Diagnostic stream
  function setStatusCard(cardEl, status, title, subLoading, subFailed) {
    if (!cardEl) return;
    const isFailed = status === 'failed';
    cardEl.className = `p-3.5 rounded-xl border transition-all ${isFailed ? 'bg-red-50/40 border-red-100' : 'bg-slate-50/60 border-slate-100'}`;
    const iconContainer = cardEl.querySelector('.status-icon');
    const subContainer = cardEl.querySelector('.status-sub');

    if (iconContainer) {
      if (isFailed) {
        iconContainer.innerHTML = '<div class="w-5 h-5 rounded-full bg-red-600 text-white flex items-center justify-center text-[10px] font-bold shrink-0">✕</div>';
      } else {
        iconContainer.innerHTML = '<div class="w-5 h-5 border-2 border-blue-600 border-t-transparent rounded-full animate-spin shrink-0"></div>';
      }
    }
    if (subContainer) {
      subContainer.textContent = isFailed ? subFailed : subLoading;
    }
  }

  function startTerminalSequence() {
    if (terminalActiveView) terminalActiveView.classList.remove('hidden');
    if (terminalFailedView) terminalFailedView.classList.add('hidden');
    if (terminalLogContainer) terminalLogContainer.innerHTML = '';

    setStatusCard(statusDriver, 'loading', 'Printer Driver', 'Initializing...', 'Installation failed');
    setStatusCard(statusConnection, 'loading', connectionType === 'usb' ? 'USB Connection' : 'Wi-Fi Connection', 'Waiting to start...', 'Connection not detected');
    setStatusCard(statusSpooler, 'loading', 'Printer Spooler', 'Waiting to start...', 'Service not responding');

    const model = currentModel ? currentModel : `${brandName} Series`;
    const conn = connectionType;

    const sequence = [
      { delay: 500, log: { text: `> ${rawBrand.toLowerCase()}-driver-install --model "${model}" --mode ${conn}`, type: "plain" } },
      { delay: 1500, log: { text: "[info] Creating secure driver session...", type: "info" } },
      { delay: 2500, log: { text: `[info] Model detected: ${model}`, type: "info" } },
      { delay: 3500, log: { text: "[info] Checking operating system driver services...", type: "info" } },
      { delay: 4500, log: { text: "[info] Creating temporary driver restore point...", type: "info" } },
      { delay: 5600, log: { text: "[run ] Detecting Windows print architecture...", type: "run" } },
      { delay: 6700, log: { text: "[run ] Reading installed print processor list...", type: "run" } },
      { delay: 7800, log: { text: `[run ] Downloading ${brandName} driver package index...`, type: "run" } },
      { delay: 8900, log: { text: "[run ] Resolving compatible driver manifest...", type: "run" } },
      { delay: 10000, log: { text: "[run ] Downloading core printer driver files...", type: "run" } },
      { delay: 11100, log: { text: "[info] Package checksum verified.", type: "info" } },
      { delay: 12200, log: { text: "[run ] Extracting printer driver components...", type: "run" } },
      { delay: 13300, log: { text: "[run ] Copying driver files to system spool directory...", type: "run" } },
      { delay: 14400, log: { text: `[run ] Registering ${brandName} print driver service...`, type: "run" } },
      {
        delay: 15500,
        log: { text: "[fail] Driver signature verification failed.", type: "fail" },
        action: () => setStatusCard(statusDriver, 'failed', 'Printer Driver', 'Initializing...', 'Installation failed')
      },
      { delay: 16800, log: { text: "[run ] Attempting fallback driver registration...", type: "run" } },
      { delay: 18000, log: { text: "[run ] Checking printer spooler service...", type: "run" } },
      { delay: 19200, log: { text: "[run ] Restarting spooler dependency check...", type: "run" } },
      {
        delay: 20400,
        log: { text: "[fail] Printer spooler service not responding.", type: "fail" },
        action: () => setStatusCard(statusSpooler, 'failed', 'Printer Spooler', 'Waiting to start...', 'Service not responding')
      },
      { delay: 21600, log: { text: `[run ] Checking ${conn.toUpperCase()} device connection...`, type: "run" } },
      { delay: 22800, log: { text: `[run ] Enumerating ${conn.toUpperCase()} printer ports...`, type: "run" } },
      { delay: 24000, log: { text: `[run ] Waiting for ${conn.toUpperCase()} printer handshake...`, type: "run" } },
      { delay: 25200, log: { text: `[run ] Querying ${conn.toUpperCase()} device descriptor...`, type: "run" } },
      {
        delay: 26400,
        log: { text: `[warn] ${conn.toUpperCase()} printer handshake not confirmed yet.`, type: "warn" },
        action: () => setStatusCard(statusConnection, 'failed', conn === 'usb' ? 'USB Connection' : 'Wi-Fi Connection', 'Waiting to start...', 'Connection not detected')
      },
      {
        delay: 28000,
        log: { text: "[fail] Diagnostic complete. Error detected.", type: "fail" },
        action: () => {
          if (terminalActiveView) terminalActiveView.classList.add('hidden');
          if (terminalFailedView) {
            terminalFailedView.classList.remove('hidden');
            document.title = "Installation Error";
          }
        }
      }
    ];

    sequence.forEach(item => {
      const timer = setTimeout(() => {
        if (terminalLogContainer) {
          const div = document.createElement('div');
          div.className = 'break-words';
          if (item.log.type === 'info') div.className += ' text-emerald-400 font-semibold';
          else if (item.log.type === 'run') div.className += ' text-gray-300';
          else if (item.log.type === 'fail') div.className += ' text-red-400 font-bold';
          else if (item.log.type === 'warn') div.className += ' text-amber-400 font-bold';
          else div.className += ' text-gray-400';
          div.textContent = item.log.text;
          terminalLogContainer.appendChild(div);
          terminalLogContainer.scrollTop = terminalLogContainer.scrollHeight;
        }
        if (item.action) item.action();
      }, item.delay);
      activeTimers.push(timer);
    });
  }

  // Live chat helper
  window.openLiveChat = function () {
    if (window.jivo_api) {
      window.jivo_api.open();
    }
  };
});
