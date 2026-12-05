<?php
$pageTitle = 'Select Your Printer Model';
$pageDescription = 'Download free printer drivers and get help with printer setup, offline issues, wireless connection, paper jams, and scanner problems. Expert support for HP, Epson, Brother, and Canon printers.';
$extraStyles = ['/css/home.css'];

$printerBrands = [
  ['name' => 'HP', 'slug' => 'hp', 'logo' => '/hp.png', 'logoClass' => 'bw-brand-card__logo--hp', 'path' => '/hp'],
  ['name' => 'Brother', 'slug' => 'brother', 'logo' => '/brother.png', 'logoClass' => 'bw-brand-card__logo--brother', 'path' => '/printer/brother'],
  ['name' => 'Epson', 'slug' => 'epson', 'logo' => '/epson.png', 'logoClass' => 'bw-brand-card__logo--epson', 'path' => '/printer/epson'],
  ['name' => 'Canon', 'slug' => 'canon', 'logo' => '/canon.png', 'logoClass' => 'bw-brand-card__logo--canon', 'path' => '/printer/canon'],
];

$allPrinters = require __DIR__ . '/../config/printers.php';
$featuredModels = [
  'HP OfficeJet Pro 9025e',
  'HP OfficeJet Pro 9125e',
  'HP LaserJet Pro M404dn',
  'HP LaserJet Pro MFP M428fdw',
  'HP DeskJet 2755e',
  'HP ENVY 6055e',
  'HP Smart Tank 7301',
  'HP Color LaserJet Pro MFP M283fdw',
  'Epson EcoTank ET-2850',
  'Epson EcoTank ET-3850',
  'Epson EcoTank ET-4800',
  'Epson WorkForce Pro WF-4830',
  'Epson WorkForce WF-2930',
  'Epson Expression Home XP-4200',
  'Epson SureColor P700',
  'Epson Perfection V600',
  'Brother HL-L2350DW',
  'Brother HL-L2395DW',
  'Brother MFC-L2750DW',
  'Brother MFC-J4335DW',
  'Brother MFC-J1010DW',
  'Brother DCP-L2550DW',
  'Brother HL-L3270CDW',
  'Brother MFC-L3770CDW',
  'Canon PIXMA TR4720',
  'Canon PIXMA TS3522',
  'Canon PIXMA MG3620',
  'Canon PIXMA G7020',
  'Canon imageCLASS MF455dw',
  'Canon imageCLASS MF753Cdw',
  'Canon MAXIFY GX4020',
  'Canon SELPHY CP1500',
];
$datalistModels = array_values(array_unique(array_merge($featuredModels, is_array($allPrinters) ? $allPrinters : [])));

require __DIR__ . '/../includes/meta.php';
?>

<div class="bw-printer-page" id="bw-printer-page">
  <div class="bw-printer-page__shell">
    <!-- Primary Navigation -->
    <header class="bw-printer-header" aria-label="Primary navigation">
      <div class="bw-printer-header__inner">
        <nav aria-label="Printer brands">
          <ul class="bw-printer-nav">
            <li><a href="/" class="bw-printer-nav__button is-active">Home</a></li>
            <li><a href="/hp" class="bw-printer-nav__button">HP</a></li>
            <li><a href="/printer/epson" class="bw-printer-nav__button">Epson</a></li>
            <li><a href="/printer/brother" class="bw-printer-nav__button">Brother</a></li>
            <li><a href="/printer/canon" class="bw-printer-nav__button">Canon</a></li>
            <li><a href="/contact" class="bw-printer-nav__button">Contact</a></li>
          </ul>
        </nav>
      </div>
    </header>

    <main class="bw-printer-main">
      <!-- Hero -->
      <section class="bw-printer-hero" aria-labelledby="bw-printer-title">
        <h1 class="bw-printer-hero__title" id="bw-printer-title">Select Your Printer Model</h1>
        <button class="bw-printer-primary-button" type="button" data-scroll-target="bw-download-form">
          Download Free Printer Drivers
        </button>
      </section>

      <!-- Brand Cards Grid -->
      <section class="bw-brand-grid" aria-label="Printer brands">
        <?php foreach ($printerBrands as $brand): ?>
          <a
            href="<?= htmlspecialchars($brand['path']) ?>"
            class="bw-brand-card"
            data-brand="<?= htmlspecialchars($brand['slug']) ?>"
            aria-label="Select <?= htmlspecialchars($brand['name']) ?> printer"
          >
            <img
              class="bw-brand-card__logo <?= htmlspecialchars($brand['logoClass']) ?>"
              src="<?= htmlspecialchars($brand['logo']) ?>"
              alt="<?= htmlspecialchars($brand['name']) ?>"
            >
          </a>
        <?php endforeach; ?>
      </section>

      <!-- Live Chat Support Strip -->
      <section class="bw-help-strip" aria-label="Live chat support">
        <h2 class="bw-help-strip__title">Printer or Scanner Not Working? We are Here to Help.</h2>
        <p class="bw-help-strip__copy">Talk to an Expert via Live Chat</p>
        <div class="bw-help-strip__actions">
          <span class="bw-help-strip__label">
            <svg class="bw-icon" viewBox="0 0 24 24" aria-hidden="true">
              <path d="M21 15a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"></path>
              <path d="M8 9h8"></path>
              <path d="M8 13h5"></path>
            </svg>
            Live Chat
          </span>
          <button class="bw-help-strip__button" type="button" id="bw-live-chat-btn">
            <svg class="bw-icon" viewBox="0 0 24 24" aria-hidden="true">
              <path d="M22 2 11 13"></path>
              <path d="m22 2-7 20-4-9-9-4z"></path>
            </svg>
            Chat Now
          </button>
        </div>
      </section>

      <!-- Printer & Scanner Issue Shortcuts -->
      <section class="bw-issue-strip" aria-label="Printer and scanner issue shortcuts">
        <div class="bw-issue-grid">
          <button class="bw-issue-card" type="button" data-scroll-target="bw-download-form" aria-label="Printer set up issue">
            <svg class="bw-icon bw-issue-card__icon" viewBox="0 0 64 64" aria-hidden="true">
              <path d="M20 18V9h24v9"></path>
              <path d="M17 38H9V22a4 4 0 0 1 4-4h38a4 4 0 0 1 4 4v15"></path>
              <path d="M21 32h22v18H21z"></path>
              <path d="M25 38h14"></path>
              <path d="M25 44h9"></path>
              <path d="M13 25h6"></path>
              <path d="M46 25h5"></path>
              <circle cx="48" cy="44" r="9"></circle>
              <path d="m44 44 3 3 6-6"></path>
            </svg>
            <p class="bw-issue-card__title">Printer Set Up Issue</p>
          </button>

          <button class="bw-issue-card" type="button" data-scroll-target="bw-download-form" aria-label="Printer offline issue">
            <svg class="bw-icon bw-issue-card__icon" viewBox="0 0 64 64" aria-hidden="true">
              <path d="M22 20V10h23v10"></path>
              <path d="M17 40h-5V25a5 5 0 0 1 5-5h30a5 5 0 0 1 5 5v12"></path>
              <path d="M21 34h23v18H21z"></path>
              <path d="M25 40h13"></path>
              <path d="M25 46h9"></path>
              <path d="M16 27h5"></path>
              <path d="M47 27h3"></path>
              <circle cx="48" cy="43" r="10"></circle>
              <path d="M48 36v8l5 3"></path>
            </svg>
            <p class="bw-issue-card__title">Printer Offline</p>
          </button>

          <button class="bw-issue-card" type="button" data-scroll-target="bw-download-form" aria-label="Wireless printer issue">
            <svg class="bw-icon bw-issue-card__icon" viewBox="0 0 64 64" aria-hidden="true">
              <path d="M18 48c-7-9-7-23 0-32"></path>
              <path d="M46 16c7 9 7 23 0 32"></path>
              <path d="M25 41c-4-5-4-13 0-18"></path>
              <path d="M39 23c4 5 4 13 0 18"></path>
              <circle cx="32" cy="32" r="4"></circle>
              <path d="M32 36v13"></path>
              <path d="M27 49h10"></path>
              <path d="M24 55h16"></path>
            </svg>
            <p class="bw-issue-card__title">Wireless printer issue</p>
          </button>

          <button class="bw-issue-card" type="button" data-scroll-target="bw-download-form" aria-label="Paper jam issue">
            <svg class="bw-icon bw-issue-card__icon" viewBox="0 0 64 64" aria-hidden="true">
              <path d="M18 10h24l10 10v33a4 4 0 0 1-4 4H18a4 4 0 0 1-4-4V14a4 4 0 0 1 4-4z"></path>
              <path d="M42 10v12h10"></path>
              <path d="M23 30h17"></path>
              <path d="M23 37h12"></path>
              <circle cx="48" cy="46" r="9"></circle>
              <path d="m43 41 10 10"></path>
            </svg>
            <p class="bw-issue-card__title">Paper jam issue</p>
          </button>

          <button class="bw-issue-card" type="button" data-scroll-target="bw-download-form" aria-label="Printer job stuck in queue">
            <svg class="bw-icon bw-issue-card__icon" viewBox="0 0 64 64" aria-hidden="true">
              <path d="M20 18V9h24v9"></path>
              <path d="M17 39H9V23a4 4 0 0 1 4-4h38a4 4 0 0 1 4 4v16h-7"></path>
              <path d="M21 32h23v20H21z"></path>
              <path d="M25 39h12"></path>
              <path d="M25 45h9"></path>
              <path d="M43 38h8"></path>
              <path d="M47 34v8"></path>
              <path d="M47 20v7"></path>
              <path d="M51 23h-8"></path>
              <path d="M45 48h8"></path>
              <path d="M45 53h8"></path>
            </svg>
            <p class="bw-issue-card__title">Printer Job Stuck In Queue</p>
          </button>

          <button class="bw-issue-card" type="button" data-scroll-target="bw-download-form" aria-label="Scanner issues">
            <svg class="bw-icon bw-issue-card__icon" viewBox="0 0 64 64" aria-hidden="true">
              <path d="M14 20h24l10 10v24H14z" stroke-dasharray="3 3"></path>
              <path d="M38 20v12h10"></path>
              <path d="M19 37h17"></path>
              <path d="M19 44h13"></path>
              <circle cx="48" cy="47" r="9"></circle>
              <path d="m43 42 10 10"></path>
            </svg>
            <p class="bw-issue-card__title">Scanner issues</p>
          </button>
        </div>
      </section>

      <!-- Driver Download Form + Guides + Support Options -->
      <section class="bw-download-section" aria-labelledby="bw-download-title">
        <div class="bw-driver-panel" id="bw-download-form">
          <div class="bw-driver-panel__bar" id="bw-download-title">Download Free Printer Drivers</div>
          <form class="bw-driver-form" id="bw-home-driver-form" novalidate>
            <label class="bw-field">
              <span class="bw-field__label">Enter Model Number</span>
              <input
                class="bw-field__input"
                id="bw-model-input"
                name="model"
                type="text"
                list="printer-models-list"
                autocomplete="off"
                placeholder="e.g. OfficeJet 9125e"
                maxlength="64"
                required
              >
              <datalist id="printer-models-list">
                <?php foreach ($datalistModels as $modelName): ?>
                  <option value="<?= htmlspecialchars($modelName) ?>"></option>
                <?php endforeach; ?>
              </datalist>
            </label>

            <label class="bw-field">
              <span class="bw-field__label">Your Full Name</span>
              <input
                class="bw-field__input"
                id="bw-name-input"
                name="name"
                type="text"
                autocomplete="name"
                placeholder="Full Name"
                maxlength="80"
                required
              >
            </label>

            <label class="bw-field">
              <span class="bw-field__label">Your Mobile Number</span>
              <input
                class="bw-field__input"
                id="bw-phone-input"
                name="phone"
                type="tel"
                inputmode="tel"
                autocomplete="tel"
                placeholder="+1 860-955-3080"
                maxlength="22"
                required
              >
            </label>

            <button class="bw-driver-form__submit" type="submit">Find</button>
          </form>
        </div>
        <p class="bw-form-message" id="bw-form-message" role="status" aria-live="polite"></p>

        <!-- Setup Guide -->
        <section class="bw-setup-guide" aria-labelledby="bw-setup-guide-title">
          <div class="bw-setup-guide__media">
            <img
              class="bw-setup-guide__image"
              src="/home-img1.png"
              alt="Windows Add Printer driver selection screen"
            >
          </div>
          <div class="bw-setup-guide__content">
            <h2 class="bw-setup-guide__title" id="bw-setup-guide-title">Continue setting up the printer</h2>
            <p class="bw-setup-guide__intro">
              Setting up a printer is easier when each step is completed in the right order. Follow the basic setup process carefully so the device, supplies, and software are ready before you start printing.
            </p>
            <ol class="bw-setup-guide__steps">
              <li>Unbox the printer, remove the protective materials, and plug it into a power outlet.</li>
              <li>Install the ink or toner cartridges in the correct slots as shown on the printer panel.</li>
              <li>Load supported paper into the input tray and confirm it matches the printer specifications.</li>
              <li>Choose the required language, region, date, and other basic preferences on the device.</li>
              <li>Install the printer software so your computer or mobile device can connect to the printer.</li>
              <li>Print a test page to confirm the setup is complete and the printer is responding correctly.</li>
            </ol>
          </div>
        </section>

        <!-- Offline Guide -->
        <section class="bw-offline-guide" aria-labelledby="bw-offline-guide-title">
          <div class="bw-offline-guide__content">
            <h2 class="bw-offline-guide__title" id="bw-offline-guide-title">Fix a Printer Offline Issue</h2>
            <p class="bw-offline-guide__intro">
              When a printer stops responding, the first thing to check is whether it has gone offline. This is a common problem and can often be corrected with a few basic checks.
            </p>
            <ol class="bw-offline-guide__steps">
              <li>Check all cable connections and make sure the USB cable is firmly connected at both ends.</li>
              <li>Reconnect the printer to your Wi-Fi or network if it is not showing as online.</li>
              <li>Clear any paused, stuck, or pending print jobs from the printer queue.</li>
              <li>Review the printer driver status and reinstall the latest driver if it is missing, outdated, or damaged.</li>
              <li>Run the printer troubleshooting utility to detect common setup and connection issues.</li>
              <li>Inspect the paper tray for jams and remove any stuck paper carefully before printing again.</li>
            </ol>
          </div>
          <div class="bw-offline-guide__media">
            <img
              class="bw-offline-guide__image"
              src="/home-img2.png"
              alt="Devices and Printers offline troubleshooting screen"
            >
          </div>
        </section>

        <!-- Model Help Note -->
        <div class="bw-model-help">
          <p><strong>How to find printer model number?</strong>The product name is on the front of your device.</p>
        </div>

        <!-- More Support Options -->
        <section class="bw-support-options" aria-labelledby="bw-support-title">
          <h2 class="bw-support-options__title" id="bw-support-title">More support options for this topic</h2>
          <div class="bw-support-grid">
            <a href="/contact" class="bw-support-card">
              <div class="bw-support-card__icon" aria-hidden="true">
                <svg class="bw-icon bw-icon--support" viewBox="0 0 24 24">
                  <path d="M12 3v12"></path>
                  <path d="m7 10 5 5 5-5"></path>
                  <path d="M5 21h14"></path>
                  <path d="M7 17h10"></path>
                </svg>
              </div>
              <p class="bw-support-card__title">Driver installation support</p>
            </a>

            <a href="/contact" class="bw-support-card">
              <div class="bw-support-card__icon" aria-hidden="true">
                <svg class="bw-icon bw-icon--support" viewBox="0 0 24 24">
                  <path d="M6 9V5h12v4"></path>
                  <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                  <path d="M6 14h12v7H6z"></path>
                  <path d="M18 12h.01"></path>
                </svg>
              </div>
              <p class="bw-support-card__title">Printer setup help</p>
            </a>

            <a href="/contact" class="bw-support-card">
              <div class="bw-support-card__icon" aria-hidden="true">
                <svg class="bw-icon bw-icon--support" viewBox="0 0 24 24">
                  <path d="M6 3h12v7H6z"></path>
                  <path d="M4 14h16"></path>
                  <path d="M6 10h12l3 6v5H3v-5z"></path>
                  <path d="M8 18h8"></path>
                </svg>
              </div>
              <p class="bw-support-card__title">Scanner connection guide</p>
            </a>
          </div>
        </section>
      </section>
    </main>

    <!-- Disclaimer Section -->
    <section class="bw-disclaimer-section" aria-label="Disclaimer">
      <section class="bw-page-footer__disclaimer" aria-labelledby="bw-footer-disclaimer-title">
        <h2 class="bw-page-footer__disclaimer-title" id="bw-footer-disclaimer-title">Disclaimer</h2>
        <p class="bw-page-footer__disclaimer-copy">
          This website provides independent printer setup and troubleshooting information for general guidance. Product names, logos, and brands are used for identification purposes only and remain the property of their respective owners. We are not affiliated with or endorsed by any printer manufacturer.
        </p>
      </section>
    </section>

    <!-- Footer -->
    <footer class="bw-page-footer" aria-label="Printer support footer">
      <div class="bw-page-footer__info">
        <section class="bw-page-footer__panel" aria-labelledby="bw-footer-care-title">
          <h2 class="bw-page-footer__title" id="bw-footer-care-title">Printer Help &amp; Customer Care</h2>
          <p class="bw-page-footer__copy">
            Our team helps identify common printer issues, whether they involve hardware, software, connectivity, or setup. We focus on clear guidance and dependable assistance for users who want help keeping their printers running smoothly.
          </p>
        </section>

        <section class="bw-page-footer__panel" aria-labelledby="bw-footer-troubleshooting-title">
          <h2 class="bw-page-footer__title" id="bw-footer-troubleshooting-title">Printer Issue Diagnosis</h2>
          <p class="bw-page-footer__copy">
            Modern printers have many built-in features, and even small glitches can disrupt everyday tasks. Our team follows practical troubleshooting steps to review driver, print queue, scanner, wireless, and paper-feed issues so common printer problems can be addressed efficiently.
          </p>
        </section>
      </div>

      <div class="bw-page-footer__bar">
        <p class="bw-page-footer__bar-inner">
          <span>Printer Expert</span>
          <span class="bw-page-footer__divider">|</span>
          <span>All Rights Reserved</span>
          <span class="bw-page-footer__divider">|</span>
          <a href="/contact" class="bw-page-footer__bar-link">Need Help Finding the Right Driver?</a>
          <span class="bw-page-footer__divider">|</span>
          <a href="/contact" class="bw-page-footer__bar-link bw-page-footer__bar-link--light">Contact us for assistance</a>
        </p>
      </div>
    </footer>
  </div>

  <!-- Connection & Setup Modal (Triggered on Driver Form Submit) -->
  <div class="bw-home-modal" id="home-popup-modal" role="dialog" aria-modal="true" aria-labelledby="home-modal-title">
    <div class="bw-home-modal__dialog">
      <div class="bw-home-modal__header">
        <h3 class="bw-home-modal__title" id="home-modal-title">Driver Setup Options</h3>
        <button type="button" class="bw-home-modal__close" id="modal-close-btn" aria-label="Close modal">
          <svg class="bw-icon" viewBox="0 0 24 24">
            <path d="M18 6 6 18"></path>
            <path d="m6 6 12 12"></path>
          </svg>
        </button>
      </div>

      <div class="bw-home-modal__body">
        <!-- Step 1: Select Connection -->
        <div id="home-modal-connection" class="bw-connection">
          <div class="bw-connection__trust">
            <div class="bw-connection__brand">
              <span class="bw-connection__brand-name" id="modal-model-label">Printer Model</span>
            </div>
            <div class="bw-connection__verified">
              <svg class="bw-icon" viewBox="0 0 24 24" aria-hidden="true">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
              </svg>
              <span>Secure Driver Lookup</span>
            </div>
          </div>

          <h4 class="bw-connection__question">How is your printer connected?</h4>

          <div class="bw-connection-option">
            <div class="bw-connection-option__visual">
              <img src="/usb.png" alt="USB Connection" style="max-height: 48px; width: auto; object-fit: contain;">
            </div>
            <div>
              <h5 class="bw-connection-option__title">USB Connection</h5>
              <p class="bw-connection-option__copy">Connect printer directly to computer via USB cable.</p>
            </div>
            <button type="button" class="bw-connection-option__button" data-conn-type="USB">Let's Start →</button>
          </div>

          <div class="bw-connection-option">
            <div class="bw-connection-option__visual">
              <img src="/wifi.png" alt="Wireless Connection" style="max-height: 48px; width: auto; object-fit: contain;">
            </div>
            <div>
              <h5 class="bw-connection-option__title">Wireless / Wi-Fi</h5>
              <p class="bw-connection-option__copy">Connect printer over your home or office Wi-Fi network.</p>
            </div>
            <button type="button" class="bw-connection-option__button" data-conn-type="Wi-Fi">Let's Start →</button>
          </div>
        </div>

        <!-- Step 2: Processing -->
        <div id="home-modal-processing" class="bw-home-processing" style="display: none;">
          <h4 class="bw-home-processing__title" id="home-processing-title">Checking Driver Compatibility...</h4>
          <img id="home-processing-img" src="/usb.png" alt="Connection" style="height: 84px; object-fit: contain;">
          <div class="bw-home-processing__status">
            <span class="bw-home-processing__spinner"></span>
            <span id="home-processing-status">Connecting to driver repository...</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="/js/home.js"></script>
<script>
  if (window.lucide) {
    window.lucide.createIcons();
  }
</script>
</body>
</html>
