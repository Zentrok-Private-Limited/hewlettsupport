<?php
$printerName = isset($id) && trim($id) !== '' 
  ? htmlspecialchars(urldecode(str_replace('-', ' ', $id))) 
  : 'HP Printer';

$pageTitle = $printerName . ' - Official Driver Download';
$pageDescription = 'Download drivers and setup software for ' . $printerName . '. Fast, secure installation package.';

require __DIR__ . '/../../includes/meta.php';
require __DIR__ . '/../../includes/header.php';
?>

<div class="min-h-screen bg-white antialiased text-[#333333] font-subheading font-normal text-[15px]">
  <div class="max-w-5xl mx-auto px-6 pt-8 pb-20">
    <!-- Breadcrumb Navigation -->
    <div class="flex items-center space-x-2 text-[15px] text-gray-600 mb-8">
      <a href="/hp/printer-setup" class="hover:underline">Home</a>
      <i data-lucide="chevron-right" class="w-3 h-3 text-gray-400"></i>
      <a href="/hp/printer-setup" class="hover:underline">Drivers</a>
      <i data-lucide="chevron-right" class="w-3 h-3 text-gray-400"></i>
      <span class="text-gray-800 font-semibold"><?= $printerName ?></span>
    </div>

    <!-- Main Display Container -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-[0_2px_8px_rgba(0,0,0,0.04)] py-8 md:py-12 space-y-12 relative">
      <!-- Top Panel Brand Row -->
      <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6 border-b border-gray-100 px-8 pb-6">
        <div class="flex items-center space-x-5">
          <div class="w-14 h-14 border border-blue-100 rounded-xl flex items-center justify-center text-[#3A76D2] shadow-xs">
            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0l3 3m-3-3l-3 3M6.75 19.5a4.5 4.5 0 01-1.41-8.775 5.25 5.25 0 0110.233-2.33 3 3 0 013.758 3.848A3.752 3.752 0 0118 19.5H6.75z" />
            </svg>
          </div>

          <div class="space-y-0.5">
            <h2 class="text-[23px] font-semibold text-[#111111] tracking-tight">
              <?= $printerName ?>
            </h2>
            <p class="text-[14px] text-gray-400">
              Version: 24.1.0.103 <span class="mx-1.5 text-gray-300">|</span> File size: 142.5 MB
            </p>
          </div>
        </div>

        <button
          type="button"
          id="dl-start-btn"
          class="w-full md:w-auto font-medium text-[15px] px-7 py-3 rounded-lg flex items-center justify-center space-x-2 transition-all shadow-xs bg-[#007DBD] hover:bg-[#015A8E] text-white cursor-pointer"
        >
          <svg class="w-4 h-4 stroke-[2.5]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
          </svg>
          <span>Download Now</span>
        </button>
      </div>

      <!-- State 1: Idle Guide -->
      <div id="dl-panel-idle" class="flex flex-col items-center justify-center max-w-2xl mx-auto space-y-3 pt-6 py-6 text-center">
        <h3 class="text-[20px] font-medium text-[#222222]">Software Installation Guide</h3>
        <p class="text-gray-500 text-[16px] leading-relaxed max-w-lg">
          Click the download button above to start getting the latest software and drivers for your device.
          Our automated tool will help you set up everything correctly.
        </p>
      </div>

      <!-- State 2: Downloading & Installing Progress -->
      <div id="dl-panel-progress" class="hidden flex-col items-center justify-center px-8 py-4">
        <div
          id="dl-circle-progress"
          class="w-20 h-20 mx-auto rounded-full flex items-center justify-center relative shadow-xs"
          style="background: conic-gradient(#3A76D2 0deg, #E5E7EB 0deg);"
        >
          <div class="w-[74px] h-[74px] bg-white rounded-full absolute"></div>
        </div>

        <div class="text-center mt-6 space-y-2">
          <h3 id="dl-step-title" class="text-[19px] font-semibold text-[#111111] tracking-tight">Step 1: Initializing</h3>
          <p id="dl-step-subtitle" class="text-[14px] text-gray-500">
            Scanning system for hardware compatibility... <span class="text-gray-400">(0%)</span>
          </p>
        </div>

        <div class="w-full max-w-md mx-auto bg-gray-100 h-[7px] rounded-full mt-8 overflow-hidden">
          <div
            id="dl-progress-bar"
            class="h-full transition-all duration-500 rounded-full bg-[#3A76D2]"
            style="width: 0%;"
          ></div>
        </div>

        <p id="dl-footer-note" class="text-[12px] text-gray-400/80 mt-5 text-center">
          Do not refresh or close this page
        </p>
      </div>

      <!-- State 3: Download Success Screen -->
      <div id="dl-panel-success" class="hidden flex-col items-center justify-center px-8 py-6 text-center space-y-6">
        <div class="w-16 h-16 bg-[#DCFCE7] rounded-full flex items-center justify-center text-[#22C55E]">
          <i data-lucide="check" class="w-8 h-8 stroke-[3]"></i>
        </div>

        <div class="space-y-2">
          <h3 class="text-[26px] font-semibold text-[#1E7E34] tracking-tight">
            Download Successful!
          </h3>
          <p class="text-[15px] text-gray-500 max-w-md">
            The driver files have been prepared for your system.
          </p>
        </div>

        <div class="pt-4">
          <button
            type="button"
            id="dl-install-now-btn"
            class="px-14 py-2.5 border-2 border-[#3A76D2] text-[#3A76D2] hover:bg-[#3A76D2] hover:text-white font-medium text-[15px] rounded-full transition-all tracking-wide shadow-xs cursor-pointer"
          >
            Install Now
          </button>
        </div>
      </div>

      <!-- State 4: Critical Installation Error -->
      <div id="dl-panel-error" class="hidden flex-col items-center justify-center px-8 py-6 text-center space-y-5">
        <div class="w-16 h-16 bg-[#FEE2E2] rounded-full flex items-center justify-center text-[#EF4444]">
          <i data-lucide="alert-triangle" class="w-8 h-8 stroke-[2]"></i>
        </div>

        <div class="space-y-2 max-w-lg mx-auto">
          <h3 class="text-[24px] font-bold text-[#DC2626] tracking-tight">
            Critical Installation Error
          </h3>
          <p class="text-[15px] font-semibold text-gray-700">
            Error Code: 0x800F020B
          </p>
          <p class="text-gray-500 text-[14px] leading-relaxed px-4">
            Installation failed because the driver package is incompatible with your current system configuration or a critical dependency is missing.
          </p>
        </div>

        <!-- Error Action Support Buttons -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-6 w-full max-w-md mx-auto">
          <button
            type="button"
            id="dl-chat-support-btn"
            class="w-full sm:w-auto bg-[#3A76D2] hover:bg-[#2C5EB0] text-white px-6 py-2.5 rounded-lg flex items-center justify-center space-x-2 font-medium text-[14px] shadow-xs cursor-pointer transition-colors"
          >
            <i data-lucide="message-square" class="w-4 h-4 fill-white text-[#3A76D2]"></i>
            <span>Chat with Support</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Bottom Verification Badges -->
    <div class="flex items-center justify-center space-x-8 mt-10 text-[11px] font-bold tracking-widest text-gray-400 uppercase">
      <div class="flex items-center space-x-1.5">
        <i data-lucide="shield-check" class="w-4 h-4 text-gray-400 stroke-2"></i>
        <span>Secure Download</span>
      </div>
      <div class="flex items-center space-x-1.5">
        <i data-lucide="lock" class="w-4 h-4 text-gray-400 stroke-2"></i>
        <span>Encrypted Setup</span>
      </div>
    </div>
  </div>
</div>

<script src="/js/download.js"></script>
<?php require __DIR__ . '/../../includes/footer.php'; ?>

