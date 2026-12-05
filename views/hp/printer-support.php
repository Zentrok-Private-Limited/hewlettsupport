<?php
$pageTitle = 'Printer Support | HP & Multi-Brand Assistance';
$pageDescription = 'Fix print queue errors, offline printer issues, wireless connectivity, and scanning problems.';

require __DIR__ . '/../../includes/meta.php';
require __DIR__ . '/../../includes/header.php';
?>

<div class="min-h-screen bg-white antialiased text-[#333333] font-subheading font-normal text-[15px]">
  <!-- 2. SUB HEADER TAB TITLE -->
  <div class="w-full bg-white border-b border-gray-200 py-3.5 px-6">
    <div class="max-w-6xl mx-auto">
      <h1 class="text-[15px] font-bold text-[#333333] uppercase tracking-wider font-heading">
        Printer Support
      </h1>
    </div>
  </div>

  <!-- 3. FOUR-COLUMN INNER ACTION SUB-NAV STRIP -->
  <section class="w-full bg-white border-b border-gray-200">
    <div class="max-w-6xl mx-auto grid grid-cols-2 md:grid-cols-4 divide-x divide-gray-200">
      <a href="/hp/printer-setup" class="py-5 px-4 flex flex-col items-center justify-center group hover:bg-gray-50 transition-colors">
        <i data-lucide="download" class="w-5 h-5 text-gray-400 mb-2 group-hover:text-[#3A76D2]"></i>
        <span class="text-[13px] text-[#1A74F2] font-medium group-hover:underline flex items-center">
          Download drivers <i data-lucide="chevron-right" class="w-3 h-3 ml-0.5"></i>
        </span>
      </a>

      <a href="/contact" class="py-5 px-4 flex flex-col items-center justify-center group hover:bg-gray-50 transition-colors">
        <i data-lucide="shield-check" class="w-5 h-5 text-gray-400 mb-2 group-hover:text-[#3A76D2]"></i>
        <span class="text-[13px] text-[#1A74F2] font-medium group-hover:underline flex items-center">
          Warranty &amp; Repair <i data-lucide="chevron-right" class="w-3 h-3 ml-0.5"></i>
        </span>
      </a>

      <a href="/contact" class="py-5 px-4 flex flex-col items-center justify-center group hover:bg-gray-50 transition-colors">
        <i data-lucide="user" class="w-5 h-5 text-gray-400 mb-2 group-hover:text-[#3A76D2]"></i>
        <span class="text-[13px] text-[#1A74F2] font-medium group-hover:underline flex items-center">
          Contact us <i data-lucide="chevron-right" class="w-3 h-3 ml-0.5"></i>
        </span>
      </a>

      <a href="/contact" class="py-5 px-4 flex flex-col items-center justify-center group hover:bg-gray-50 transition-colors">
        <i data-lucide="message-square" class="w-5 h-5 text-gray-400 mb-2 group-hover:text-[#3A76D2]"></i>
        <span class="text-[13px] text-[#1A74F2] font-medium group-hover:underline flex items-center">
          Live Assistance <i data-lucide="chevron-right" class="w-3 h-3 ml-0.5"></i>
        </span>
      </a>
    </div>
  </section>

  <!-- 4. MAIN HERO INTERACTIVE HERO BANNER SET -->
  <section class="max-w-6xl mx-auto px-6 py-12">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-center">
      <!-- Left Side: Product Picture Frame -->
      <div class="w-full h-72 rounded-sm overflow-hidden bg-gray-50 border border-gray-100 shadow-sm">
        <img src="/home2.avif" alt="How to setup your printer" class="w-full h-full object-cover">
      </div>

      <!-- Right Side: Setup Instructions -->
      <div class="space-y-4">
        <h2 class="text-[32px] font-normal text-black tracking-tight font-heading leading-tight">
          How to setup your printer
        </h2>
        <p class="text-[15px] text-gray-700 leading-relaxed max-w-md">
          Click Printer Setup for step by step guidance on how to setup, configure and register your printer.
        </p>

        <div class="pt-2">
          <a href="/hp/printer-setup" class="inline-block bg-[#3A76D2] text-white px-6 py-2.5 text-[15px] font-medium rounded-sm hover:bg-[#2C5EB0] transition-colors font-heading shadow-sm">
            Printer Setup
          </a>
        </div>

        <div class="pt-4 space-y-1">
          <p class="text-[13px] font-bold text-gray-900 uppercase tracking-wide">More support options for this topic:</p>
          <a href="/contact" class="text-[14px] text-[#1A74F2] underline hover:text-[#004466] flex items-center font-medium">
            Wireless Print Support <i data-lucide="chevron-right" class="w-3 h-3 ml-0.5"></i>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- 5. THREE COLUMN CRITICAL TROUBLESHOOTING CARDS -->
  <section class="w-full bg-white border-t border-gray-100 pt-16 pb-20 px-6">
    <div class="max-w-6xl mx-auto">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-10 text-center">
        <!-- Trouble Block 1 -->
        <div class="flex flex-col items-center px-4">
          <div class="w-16 h-16 flex items-center justify-center text-[#3A76D2] mb-5">
            <i data-lucide="monitor" class="w-12 h-12 stroke-[1.5]"></i>
          </div>
          <h3 class="text-[20px] font-normal text-black mb-3 font-heading leading-snug">
            Scan / Print stopped working after updates?
          </h3>
          <p class="text-[14px] text-gray-600 leading-relaxed mb-5 max-w-xs">
            Try these troubleshooting steps to fix the scan and/or print issues immediately.
          </p>
          <a href="/hp/printer-setup" class="bg-[#3A76D2] text-white px-5 py-2 text-[14px] font-medium rounded-sm hover:bg-[#2C5EB0] transition-colors mb-4 font-heading">
            Fix Scan/Print
          </a>
          <div class="text-[13px] text-gray-500 font-normal">
            <span class="block font-semibold text-gray-800 mb-0.5">More support options for this topic:</span>
            <a href="/contact" class="text-[#1A74F2] hover:underline inline-flex items-center">
              Fix issues with system updates <i data-lucide="chevron-right" class="w-3 h-3 ml-0.5"></i>
            </a>
          </div>
        </div>

        <!-- Trouble Block 2 -->
        <div class="flex flex-col items-center px-4">
          <div class="w-16 h-16 flex items-center justify-center mb-5 overflow-hidden rounded-sm border border-gray-100 shadow-sm bg-gray-50">
            <img src="/home2.avif" alt="How to print" class="w-full h-full object-cover">
          </div>
          <h3 class="text-[20px] font-normal text-black mb-3 font-heading leading-snug">
            How to print, scan and fax
          </h3>
          <p class="text-[14px] text-gray-600 leading-relaxed mb-5 max-w-xs">
            Instructions on how to print, scan and fax with your printer using Windows or Mac OS.
          </p>
          <a href="/hp/printer-setup" class="bg-[#1A74F2] text-white px-5 py-2 text-[14px] font-medium rounded-sm hover:bg-[#2C5EB0] transition-colors mb-4 font-heading">
            Print Scan Fax
          </a>
          <div class="text-[13px] text-gray-500 font-normal">
            <span class="block font-semibold text-gray-800 mb-0.5">More support options for this topic:</span>
            <a href="/contact" class="text-[#1A74F2] hover:underline inline-flex items-center">
              View setup instructions <i data-lucide="chevron-right" class="w-3 h-3 ml-0.5"></i>
            </a>
          </div>
        </div>

        <!-- Trouble Block 3 -->
        <div class="flex flex-col items-center px-4">
          <div class="w-16 h-16 bg-gradient-to-r from-[#0081B4] to-[#0096D6] rounded-sm mb-5 shadow-sm"></div>
          <h3 class="text-[20px] font-normal text-black mb-3 font-heading leading-snug">
            Printer offline or print job stuck in queue?
          </h3>
          <p class="text-[14px] text-gray-600 leading-relaxed mb-5 max-w-xs">
            Use our automated tool to diagnose and fix printer problems such as offline status and stuck jobs.
          </p>
          <a href="/hp/printer-setup" class="bg-[#3A76D2] text-white px-5 py-2 text-[14px] font-medium rounded-sm hover:bg-[#2C5EB0] transition-colors mb-4 font-heading">
            Diagnose &amp; Fix
          </a>
          <div class="text-[13px] text-gray-500 font-normal">
            <span class="block font-semibold text-gray-800 mb-0.5">More support options for this topic:</span>
            <a href="/contact" class="text-[#1A74F2] hover:underline inline-flex items-center">
              Professional diagnostic assistance <i data-lucide="chevron-right" class="w-3 h-3 ml-0.5"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 6. BOTTOM CONTENT BAR: SERIAL IDENTIFICATION LOOKUP MODULE -->
  <section class="w-full bg-[#F3F7FA] border-t border-gray-200 py-16 px-6">
    <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
      <div class="space-y-6">
        <div class="flex items-start space-x-4">
          <div class="w-11 h-11 rounded-full border-2 border-[#3A76D2] flex items-center justify-center text-[#3A76D2] shrink-0 mt-1">
            <span class="text-xl font-bold">âœ“</span>
          </div>
          <div>
            <h3 class="text-[24px] font-normal text-black tracking-tight font-heading leading-tight">
              Identify your printer for manuals and specific product information
            </h3>
          </div>
        </div>

        <div class="space-y-3 pt-2">
          <label class="block text-[14px] font-medium text-gray-800 font-subheading">
            Enter your serial number, product number or product name
          </label>
          <div class="search-container flex items-center gap-3 relative max-w-md">
            <input
              type="text"
              placeholder="Example: HP OfficeJet 4630"
              class="flex-1 bg-white border border-gray-400 rounded-sm px-4 h-11 text-base text-gray-800 placeholder-gray-400 focus:outline-none focus:border-gray-600"
            >
            <button
              type="button"
              class="search-btn bg-[#3A76D2] hover:bg-[#2C5EB0] text-white px-6 h-11 text-base font-medium rounded-sm font-heading flex items-center justify-center cursor-pointer transition-colors"
            >
              Submit
            </button>
            <div class="search-dropdown hidden absolute top-12 left-0 w-full bg-white border border-gray-200 shadow-2xl rounded-lg overflow-hidden z-50"></div>
          </div>
        </div>

        <div class="pt-2">
          <a href="/hp/printer-setup" class="inline-block border border-[#3A76D2] text-[#3A76D2] px-5 py-2.5 text-[14px] font-medium rounded-sm hover:bg-blue-50 transition-colors font-heading">
            Or, let us help identify your product
          </a>
        </div>
      </div>

      <div class="lg:border-l lg:border-gray-300 lg:pl-12 pt-4 lg:pt-2 space-y-4">
        <h4 class="text-[15px] font-semibold text-gray-900 font-heading">
          Examples of where to find your product name, product number, or serial number
        </h4>
        <ul class="space-y-3 text-[15px]">
          <li>
            <a href="/contact" class="text-[#1A74F2] underline hover:text-[#004466] font-medium">
              Locate your product's information label
            </a>
          </li>
          <li>
            <a href="/contact" class="text-[#1A74F2] underline hover:text-[#004466] font-medium">
              Watch setup video
            </a>
          </li>
        </ul>
      </div>
    </div>
  </section>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>

