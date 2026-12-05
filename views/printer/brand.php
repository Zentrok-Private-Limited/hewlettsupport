<?php
$rawBrand = isset($brand) ? strtolower(trim($brand)) : 'hp';

$brandData = [
  'hp' => [
    'name' => 'HP',
    'themeBg' => 'bg-[#2f57a4]',
    'logo' => '/hp.png',
    'heroImage' => '/hp1.png',
    'modelImage' => '/hp3.png',
  ],
  'canon' => [
    'name' => 'Canon',
    'themeBg' => 'bg-[#d60000]',
    'logo' => '/canon.png',
    'heroImage' => '/canon1.png',
    'modelImage' => '/canon2.png',
  ],
  'epson' => [
    'name' => 'Epson',
    'themeBg' => 'bg-[#003399]',
    'logo' => '/epson.png',
    'heroImage' => '/epson1.png',
    'modelImage' => '/epson2.png',
  ],
  'brother' => [
    'name' => 'Brother',
    'themeBg' => 'bg-[#0d4aa2]',
    'logo' => '/brother.png',
    'heroImage' => '/brother1.png',
    'modelImage' => '/brother2.png',
  ],
];

if (!isset($brandData[$rawBrand])) {
  http_response_code(404);
  $pageTitle = 'Brand Not Found';
  require __DIR__ . '/../../includes/meta.php';
  ?>
  <div class="flex h-screen flex-col items-center justify-center gap-2 font-sans bg-gray-50">
    <h1 class="text-xl font-bold text-gray-800">Brand Not Found</h1>
    <p class="text-sm text-gray-500 font-medium">The requested manufacturer "<?= htmlspecialchars($rawBrand) ?>" is currently unconfigured.</p>
    <a href="/" class="mt-4 px-4 py-2 bg-blue-600 text-white rounded text-sm font-medium">Back to Home</a>
  </div>
  </body></html>
  <?php
  exit;
}

$data = $brandData[$rawBrand];
$pageTitle = $data['name'] . ' Printer Setup & Drivers';
$pageDescription = 'Download and install ' . $data['name'] . ' printer drivers. Automated wizard and troubleshooting.';

require __DIR__ . '/../../includes/meta.php';
?>

<main class="min-h-screen bg-white font-sans text-gray-800 antialiased relative">
  <!-- HEADER BANNER BLOCK -->
  <header class="bg-white border-b border-gray-100">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-3">
      <div class="relative h-12 w-28 flex items-center">
        <a href="/">
          <img
            src="<?= $data['logo'] ?>"
            alt="<?= $data['name'] ?> logo"
            class="max-h-10 max-w-28 object-contain object-left"
          >
        </a>
      </div>
      <nav class="hidden gap-7 text-sm font-semibold text-slate-700 md:flex">
        <a href="/" class="hover:text-blue-600 transition">Home</a>
        <a href="#" onclick="openWizardStep('GET_STARTED'); return false;" class="hover:text-blue-600 transition">OfficeJet</a>
        <a href="#" onclick="openWizardStep('GET_STARTED'); return false;" class="hover:text-blue-600 transition">InkJet</a>
        <a href="#" onclick="openWizardStep('GET_STARTED'); return false;" class="hover:text-blue-600 transition">LaserJet</a>
        <a href="#" onclick="openWizardStep('GET_STARTED'); return false;" class="hover:text-blue-600 transition">Envy</a>
      </nav>
    </div>
  </header>

  <!-- DYNAMIC BRAND HERO SECTION -->
  <section class="<?= $data['themeBg'] ?> transition-colors duration-300">
    <div class="mx-auto max-w-6xl px-6 py-8 lg:py-14">
      <div class="grid items-center gap-12 lg:grid-cols-12">
        <div class="space-y-6 lg:col-span-7">
          <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-5xl">
            Download Free <?= $data['name'] ?> Printer Drivers
          </h1>
          <ul class="space-y-2 text-sm font-medium text-white/90">
            <li>â€¢ Make sure your printer is powered on</li>
            <li>â€¢ Click on Download to install the drivers</li>
          </ul>
          <div class="pt-2">
            <button
              type="button"
              class="trigger-download-hero rounded-full bg-blue-600 px-7 py-3 text-sm font-bold tracking-wide text-white shadow-lg transition hover:bg-blue-700 cursor-pointer"
            >
              Download Now ↓
            </button>
          </div>
        </div>
        <div class="flex justify-center lg:col-span-5">
          <div class="relative h-64 w-full max-w-md sm:h-80 flex items-center justify-center">
            <img
              src="<?= $data['heroImage'] ?>"
              alt="<?= $data['name'] ?> setup"
              class="max-h-full max-w-full object-contain"
            >
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- DRIVER DOWNLOAD INTERACTIVE REGISTRATION CONTAINER -->
  <section class="bg-[#f3f4f6] py-16">
    <div class="mx-auto max-w-6xl px-6">
      <div class="grid gap-16 lg:grid-cols-2">
        <div class="space-y-6 bg-white p-8 rounded-xl shadow-sm border border-gray-100">
          <h2 class="text-2xl font-extrabold text-slate-900">
            Quick Download Free Drivers
          </h2>
          <p class="text-sm text-gray-500">
            Fill the form and download your <?= $data['name'] ?> printer driver
          </p>

          <div class="space-y-2">
            <label class="block text-sm font-bold uppercase tracking-wider text-slate-700">
              Model Number:
            </label>
            <input
              type="text"
              placeholder="Enter printer model"
              class="wizard-model-input w-full rounded-md border border-gray-300 px-4 py-3 text-sm focus:border-blue-500 outline-none transition"
            >
          </div>

          <div class="pt-2">
            <button
              type="button"
              class="trigger-download-form rounded-md bg-[#003882] px-8 py-3.5 text-sm font-bold text-white transition shadow-md cursor-pointer hover:bg-blue-900"
            >
              Quick Download &amp; Install Drivers
            </button>
          </div>
        </div>

        <div class="space-y-4">
          <h3 class="text-xl font-extrabold text-slate-900">
            How to find printer model number?
          </h3>
          <p class="text-sm text-gray-400">
            The product name is on the front of your device.
          </p>
          <div class="flex justify-center pt-4">
            <div class="relative h-60 w-full max-w-xs flex items-center justify-center">
              <img
                src="<?= $data['modelImage'] ?>"
                alt="Model guide label schematic"
                class="max-h-full max-w-full object-contain"
              >
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- MODAL OVERLAY WIZARD -->
  <div
    id="wizard-modal-overlay"
    data-brand-name="<?= $data['name'] ?>"
    data-brand-id="<?= $rawBrand ?>"
    class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4 backdrop-blur-xs"
  >
    <div class="relative w-full max-w-2xl rounded-2xl bg-white p-6 shadow-2xl transition-all max-h-[90vh] overflow-y-auto">
      <!-- Modal Header -->
      <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-4">
        <h3 class="text-xl font-bold text-gray-900">
          Quick Download Free Drivers
        </h3>
        <button
          type="button"
          onclick="closeWizard()"
          class="text-gray-400 hover:text-gray-600 transition text-xl font-bold p-1 cursor-pointer"
        >
          X
        </button>
      </div>

      <!-- STEP 1: GET STARTED -->
      <div id="step-get-started" class="hidden text-center space-y-6 py-6">
        <button
          type="button"
          id="start-to-confirm-btn"
          class="bg-[#003882] text-white font-semibold text-sm px-8 py-3 rounded-md transition hover:bg-blue-900 cursor-pointer"
        >
          Let's Start ↓
        </button>
        <p class="text-sm text-gray-500 font-medium">
          Start Printer Setup Wizard
        </p>
        <div class="flex justify-center pt-2">
          <img src="/printer.png" alt="printer" class="h-24 object-contain">
        </div>
      </div>

      <!-- STEP 2: CONFIRM MODEL -->
      <div id="step-confirm-model" class="hidden space-y-5 py-2">
        <div class="space-y-2">
          <label class="block text-sm font-bold text-gray-700 uppercase">
            Model Number
          </label>
          <input
            type="text"
            placeholder="Enter model number here"
            class="wizard-model-input w-full bg-white border border-gray-300 focus:border-blue-500 rounded-md px-4 py-3 text-sm font-semibold text-gray-700 outline-none transition"
          >
        </div>
        <button
          type="button"
          class="confirm-model-btn w-full bg-[#003882] text-white text-sm font-bold py-3.5 rounded-md transition shadow-sm hover:bg-blue-900 cursor-pointer opacity-50 cursor-not-allowed"
          disabled
        >
          Quick Download &amp; Install Drivers ↓
        </button>
      </div>

      <!-- STEP 3: SELECT CONNECTION -->
      <div id="step-select-connection" class="hidden space-y-4 py-2">
        <div class="flex items-center justify-between bg-slate-50 border border-slate-200/80 rounded-lg px-4 py-2.5">
          <div class="flex items-center gap-3">
            <span class="font-bold text-xs text-[#003399] tracking-wider uppercase">
              <?= $data['name'] ?>
            </span>
            <span class="text-xs font-semibold text-gray-600">
              Driver setup options
            </span>
          </div>
          <div class="flex items-center gap-1 text-[11px] font-medium text-gray-500">
            <i data-lucide="lock" class="w-3.5 h-3.5 text-gray-400"></i>
            <span>Secure setup</span>
          </div>
        </div>

        <h4 class="text-base font-bold text-gray-900 pt-2">
          Select Wi-Fi or USB connection?
        </h4>

        <div class="space-y-3 pt-1">
          <!-- USB Row -->
          <div class="flex items-center justify-between p-4 rounded-xl border border-gray-100 bg-white shadow-xs hover:border-blue-200 transition">
            <div class="flex items-center gap-4">
              <div class="w-16 h-16 flex items-center justify-center bg-gray-50 rounded-lg p-2">
                <img src="/usb.png" alt="USB connection" class="max-h-full max-w-full object-contain">
              </div>
              <div>
                <p class="text-sm font-bold text-gray-900">USB:</p>
                <p class="text-xs text-gray-500">Connect via USB</p>
              </div>
            </div>
            <button
              type="button"
              id="select-conn-usb"
              class="bg-[#003882] text-white text-xs font-bold px-6 py-2.5 rounded-full hover:bg-blue-900 transition cursor-pointer"
            >
              Let's Start ↓
            </button>
          </div>

          <!-- WIFI Row -->
          <div class="flex items-center justify-between p-4 rounded-xl border border-gray-100 bg-white shadow-xs hover:border-blue-200 transition">
            <div class="flex items-center gap-4">
              <div class="w-16 h-16 flex items-center justify-center bg-gray-50 rounded-lg p-2">
                <img src="/wifi.png" alt="WIFI connection" class="max-h-full max-w-full object-contain">
              </div>
              <div>
                <p class="text-sm font-bold text-gray-900">WIFI:</p>
                <p class="text-xs text-gray-500">Connect via Wifi.</p>
              </div>
            </div>
            <button
              type="button"
              id="select-conn-wifi"
              class="bg-[#003882] text-white text-xs font-bold px-6 py-2.5 rounded-full hover:bg-blue-900 transition cursor-pointer"
            >
              Let's Start ↓
            </button>
          </div>
        </div>
      </div>

      <!-- STEP 4: LOADER WIZARD -->
      <div id="step-loader" class="hidden py-6 text-center space-y-5">
        <p id="loader-dynamic-subtitle" class="text-sm text-gray-600 font-medium">
          Verify your printer's connection for a seamless setup process.
        </p>

        <h4 class="text-xl font-bold text-gray-900 tracking-tight">
          Please wait...
        </h4>

        <div class="bg-slate-50/70 border border-gray-100 rounded-2xl p-6 max-w-md mx-auto flex flex-col items-center justify-center min-h-[170px] shadow-inner">
          <div class="flex items-center justify-center gap-5">
            <div class="w-24 h-20 bg-white border border-gray-200 rounded-xl flex items-center justify-center p-2 shadow-xs">
              <img src="/printer.png" alt="Printer" class="max-h-full max-w-full object-contain">
            </div>

            <div class="flex flex-col items-center gap-1.5">
              <span id="loader-check-badge" class="bg-black text-white text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">
                USB CHECK
              </span>
              <div class="w-16 border-t-2 border-dashed border-gray-400 relative">
                <div class="absolute -top-1 left-1/2 -translate-x-1/2 w-2 h-2 rounded-full bg-black"></div>
              </div>
            </div>

            <div class="w-24 h-20 bg-white border border-gray-200 rounded-xl flex items-center justify-center p-2 shadow-xs">
              <img id="loader-target-img" src="/usb.png" alt="Target" class="max-h-full max-w-full object-contain">
            </div>
          </div>
        </div>

        <div class="inline-flex items-center gap-3 bg-white border border-gray-200/80 rounded-full px-7 py-2.5 shadow-xs">
          <div class="w-4 h-4 border-2 border-slate-800 border-t-transparent rounded-full animate-spin"></div>
          <span id="loader-dynamic-title" class="text-sm font-semibold text-gray-800">
            Checking Printer Spooler...
          </span>
        </div>
      </div>

      <!-- STEP 5: TERMINAL & STATUS DIAGNOSTIC -->
      <div id="step-terminal" class="hidden space-y-6 py-2">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
          <!-- LEFT COLUMN: Terminal Active Stream View -->
          <div id="terminal-active-view" class="md:col-span-7 bg-[#0c1017] rounded-xl p-4 font-mono text-[11px] leading-relaxed text-gray-300 h-64 overflow-y-auto border border-slate-800 shadow-inner">
            <div class="flex items-center gap-1.5 pb-2 mb-3 border-b border-gray-800">
              <span class="w-2.5 h-2.5 rounded-full bg-red-500 inline-block"></span>
              <span class="w-2.5 h-2.5 rounded-full bg-yellow-500 inline-block"></span>
              <span class="w-2.5 h-2.5 rounded-full bg-green-500 inline-block"></span>
              <span class="ml-2 text-[10px] text-gray-500 font-sans">driver-installation.exe</span>
            </div>
            <div id="terminal-log-stream" class="space-y-1"></div>
          </div>

          <!-- LEFT COLUMN: Final Failed View -->
          <div id="terminal-failed-view" class="hidden md:col-span-7 flex flex-col items-center justify-center text-center p-4 min-h-[260px]">
            <div class="flex items-center justify-center gap-3 mb-4">
              <div class="relative w-12 h-10 bg-gray-100 rounded border border-gray-300 flex items-center justify-center">
                <span class="text-red-500 font-bold text-xl">âœ•</span>
              </div>
              <div class="w-8 border-t-2 border-dashed border-gray-300"></div>
              <div class="w-12 h-10 bg-gray-100 rounded border border-gray-300 flex items-center justify-center">
                <div class="w-6 h-3 bg-gray-300 rounded-xs"></div>
              </div>
            </div>

            <div class="mb-4">
              <h4 class="text-xl font-extrabold text-gray-900">
                Connection failed.
              </h4>
              <p class="text-xs font-bold text-red-600 mt-1">
                Error Code: 0x000005b3
              </p>
            </div>

            <div class="bg-red-50/60 border-l-4 border-red-500 p-3 rounded-r-md text-left max-w-sm">
              <div class="flex items-start gap-2">
                <span class="text-red-500 font-bold text-xs mt-0.5">Error:</span>
                <p class="text-[11px] text-red-700 font-medium leading-tight">
                  <?= $data['name'] ?> warranty notice: Repeated failed installation attempts may affect warranty support eligibility.
                </p>
              </div>
            </div>
          </div>

          <!-- RIGHT COLUMN: CONNECTION STATUS STACK -->
          <div class="md:col-span-5 space-y-3">
            <h5 class="text-xs font-bold text-gray-800 uppercase tracking-wider mb-2">
              CONNECTION STATUS
            </h5>

            <!-- 1. Printer Driver Card -->
            <div id="status-driver" class="p-3.5 rounded-xl border bg-slate-50/60 border-slate-100 transition-all">
              <div class="flex items-center gap-3">
                <div class="status-icon">
                  <div class="w-5 h-5 border-2 border-blue-600 border-t-transparent rounded-full animate-spin shrink-0"></div>
                </div>
                <div>
                  <p class="text-xs font-bold text-gray-900">Printer Driver</p>
                  <p class="status-sub text-[11px] text-gray-500 font-medium">Initializing...</p>
                </div>
              </div>
            </div>

            <!-- 2. Connection Card -->
            <div id="status-connection" class="p-3.5 rounded-xl border bg-slate-50/60 border-slate-100 transition-all">
              <div class="flex items-center gap-3">
                <div class="status-icon">
                  <div class="w-5 h-5 border-2 border-blue-600 border-t-transparent rounded-full animate-spin shrink-0"></div>
                </div>
                <div>
                  <p class="text-xs font-bold text-gray-900">Connection</p>
                  <p class="status-sub text-[11px] text-gray-500 font-medium">Waiting to start...</p>
                </div>
              </div>
            </div>

            <!-- 3. Printer Spooler Card -->
            <div id="status-spooler" class="p-3.5 rounded-xl border bg-slate-50/60 border-slate-100 transition-all">
              <div class="flex items-center gap-3">
                <div class="status-icon">
                  <div class="w-5 h-5 border-2 border-blue-600 border-t-transparent rounded-full animate-spin shrink-0"></div>
                </div>
                <div>
                  <p class="text-xs font-bold text-gray-900">Printer Spooler</p>
                  <p class="status-sub text-[11px] text-gray-500 font-medium">Waiting to start...</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- FOOTER SUPPORT ACTION BAR -->
        <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
          <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center">
              <i data-lucide="mail" class="w-5 h-5"></i>
            </div>
            <div>
              <p class="text-[11px] text-gray-400 font-medium">Contact Support</p>
              <p class="text-sm font-bold text-gray-900">Ask an Expert</p>
            </div>
          </div>

          <div class="flex items-center gap-3">
            <div class="hidden sm:flex items-center gap-2 text-xs font-semibold text-gray-600 bg-slate-50 px-3 py-1.5 rounded-full border border-gray-100">
              <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
              <span>Chat with an Expert</span>
              <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
              <span class="text-emerald-600 font-bold">Online Now</span>
            </div>

            <button
              type="button"
              onclick="if(window.jivo_api){window.jivo_api.open();}"
              class="bg-[#00c05a] hover:bg-emerald-600 text-white font-bold text-xs px-6 py-2.5 rounded-full shadow-md transition flex items-center gap-2 cursor-pointer"
            >
              <i data-lucide="message-square" class="w-4 h-4"></i>
              Chat Now
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<script src="/js/wizard.js"></script>
<?php require __DIR__ . '/../../includes/legal-footer.php'; ?>

