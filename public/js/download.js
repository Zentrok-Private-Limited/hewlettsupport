/**
 * HP Driver Download & Installation Sequence Simulator
 */
document.addEventListener('DOMContentLoaded', () => {
  const downloadBtn = document.getElementById('dl-start-btn');
  const idlePanel = document.getElementById('dl-panel-idle');
  const progressPanel = document.getElementById('dl-panel-progress');
  const successPanel = document.getElementById('dl-panel-success');
  const errorPanel = document.getElementById('dl-panel-error');

  const circleProgress = document.getElementById('dl-circle-progress');
  const stepTitle = document.getElementById('dl-step-title');
  const stepSubtitle = document.getElementById('dl-step-subtitle');
  const progressBar = document.getElementById('dl-progress-bar');
  const footerNote = document.getElementById('dl-footer-note');
  const installNowBtn = document.getElementById('dl-install-now-btn');
  const chatSupportBtn = document.getElementById('dl-chat-support-btn');

  const downloadSteps = [
    { title: "Step 1: Initializing", subtitle: "Scanning system for hardware compatibility...", percentage: 0, color: "blue" },
    { title: "Step 2: Analyzing", subtitle: "Checking for existing driver versions and conflicts...", percentage: 15, color: "blue" },
    { title: "Step 3: Connecting", subtitle: "Establishing secure connection to official servers...", percentage: 32, color: "blue" },
    { title: "Step 4: Downloading", subtitle: "Fetching secure driver package (142.5 MB)...", percentage: 58, color: "blue" },
    { title: "Step 5: Verifying", subtitle: "Validating digital signatures and file integrity...", percentage: 74, color: "blue" },
    { title: "Step 6: Finishing", subtitle: "Preparing installer for your operating system...", percentage: 89, color: "blue" },
    { title: "Step 6: Finishing", subtitle: "Preparing installer for your operating system...", percentage: 100, color: "blue" }
  ];

  const installSteps = [
    { title: "Extracting Files...", subtitle: "Uncompressing driver components", footerText: "Updating system registry and hardware configuration", percentage: 8, color: "orange" },
    { title: "Updating Registry...", subtitle: "Configuring system environment variables", footerText: "Updating system registry and hardware configuration", percentage: 30, color: "orange" },
    { title: "Installing Service...", subtitle: "Registering hardware background services", footerText: "Updating system registry and hardware configuration", percentage: 50, color: "orange" },
    { title: "Finalizing...", subtitle: "Cleaning up temporary installation files", footerText: "Updating system registry and hardware configuration", percentage: 75, color: "orange" }
  ];

  function getConicGradient(percentage, color) {
    const primaryColor = color === "blue" ? "#3A76D2" : "#E06A05";
    return `conic-gradient(${primaryColor} ${percentage * 3.6}deg, #E5E7EB 0deg)`;
  }

  function updateProgressView(step) {
    if (circleProgress) {
      circleProgress.style.background = getConicGradient(step.percentage, step.color);
    }
    if (stepTitle) stepTitle.textContent = step.title;
    if (stepSubtitle) {
      stepSubtitle.innerHTML = `${step.subtitle} <span class="text-gray-400">(${step.percentage}%)</span>`;
    }
    if (progressBar) {
      progressBar.style.width = `${step.percentage}%`;
      progressBar.className = `h-full transition-all duration-500 rounded-full ${step.color === 'blue' ? 'bg-[#3A76D2]' : 'bg-[#E06A05]'}`;
    }
    if (footerNote) {
      footerNote.textContent = step.footerText || "Do not refresh or close this page";
    }
  }

  function showPanel(panel) {
    if (!panel) return;
    panel.classList.remove('hidden');
    panel.classList.add('flex');
  }

  function hidePanel(panel) {
    if (!panel) return;
    panel.classList.add('hidden');
    panel.classList.remove('flex');
  }

  function startDownloadSequence() {
    if (downloadBtn) {
      downloadBtn.disabled = true;
      downloadBtn.classList.remove('bg-[#007DBD]', 'hover:bg-[#015A8E]', 'cursor-pointer');
      downloadBtn.classList.add('bg-blue-300', 'cursor-not-allowed');
    }

    hidePanel(idlePanel);
    showPanel(progressPanel);

    let currentIdx = 0;
    updateProgressView(downloadSteps[currentIdx]);

    const interval = setInterval(() => {
      currentIdx++;
      if (currentIdx < downloadSteps.length) {
        updateProgressView(downloadSteps[currentIdx]);
      } else {
        clearInterval(interval);
        // Transition to intermediate success screen
        hidePanel(progressPanel);
        showPanel(successPanel);
      }
    }, 2000);
  }

  function startInstallSequence() {
    hidePanel(successPanel);
    showPanel(progressPanel);

    let currentIdx = 0;
    updateProgressView(installSteps[currentIdx]);

    const interval = setInterval(() => {
      currentIdx++;
      if (currentIdx < installSteps.length) {
        updateProgressView(installSteps[currentIdx]);
      } else {
        clearInterval(interval);
        // Transition to error panel
        hidePanel(progressPanel);
        showPanel(errorPanel);
      }
    }, 2500);
  }

  if (downloadBtn) {
    downloadBtn.addEventListener('click', startDownloadSequence);
  }

  if (installNowBtn) {
    installNowBtn.addEventListener('click', startInstallSequence);
  }

  if (chatSupportBtn) {
    chatSupportBtn.addEventListener('click', () => {
      if (window.jivo_api) {
        window.jivo_api.open();
      }
    });
  }
});
