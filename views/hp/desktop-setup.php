<?php
$pageTitle = 'Identify Your Desktop - Software and Drivers';
$pageDescription = 'Download the latest drivers, chipset updates, and system software for your desktop PC.';

require __DIR__ . '/../../includes/meta.php';
require __DIR__ . '/../../includes/header.php';
?>

<div class="min-h-screen bg-white antialiased text-[#333333] font-subheading font-normal text-[15px]">
  <!-- 2. SUB-STEPS MULTI-STAGE PROGRESS BAR -->
  <div class="w-full bg-[#FAFAFA] border-b border-gray-200 py-3 px-6">
    <div class="max-w-7xl mx-auto flex items-center space-x-6 text-[14px]">
      <div class="flex items-center space-x-2 text-black font-semibold">
        <span class="w-5 h-5 rounded-full bg-black text-white text-[11px] flex items-center justify-center font-bold font-heading">
          1
        </span>
        <span>Identify</span>
      </div>
      <i data-lucide="chevron-right" class="w-3 h-3 text-gray-400"></i>

      <div class="flex items-center space-x-2 text-gray-400">
        <span class="w-5 h-5 rounded-full border border-gray-300 text-gray-400 text-[11px] flex items-center justify-center font-medium font-heading">
          2
        </span>
        <span>Download</span>
      </div>
      <i data-lucide="chevron-right" class="w-3 h-3 text-gray-400"></i>

      <div class="flex items-center space-x-2 text-gray-400">
        <span class="w-5 h-5 rounded-full border border-gray-300 text-gray-400 text-[11px] flex items-center justify-center font-medium font-heading">
          3
        </span>
        <span>Install</span>
      </div>
    </div>
  </div>

  <!-- 3. WELCOME TITLE BANNER & PRODUCT TOGGLE SELECTION COMPONENT -->
  <section class="max-w-7xl mx-auto px-6 pt-10 pb-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between border-b border-gray-200 pb-8 gap-4">
      <h1 class="text-[28px] md:text-[32px] font-normal text-[#008040] font-heading tracking-wide">
        Welcome to Software and Drivers
      </h1>

      <div class="flex items-center space-x-3">
        <span class="text-[14px] text-gray-700 font-medium">Select a different product type:</span>

        <div class="flex items-center space-x-2.5">
          <a href="/hp/printer-setup" class="w-10 h-10 rounded-full bg-white text-gray-600 flex items-center justify-center shadow-sm border border-gray-200 hover:bg-gray-50 transition-colors" title="Printer">
            <i data-lucide="printer" class="w-4 h-4"></i>
          </a>

          <a href="/hp/laptop-setup" class="w-10 h-10 rounded-full border border-gray-200 bg-white text-gray-600 flex items-center justify-center hover:bg-gray-50 transition-colors" title="Laptop">
            <i data-lucide="laptop" class="w-4 h-4"></i>
          </a>

          <a href="/hp/desktop-setup" class="w-10 h-10 rounded-full border border-gray-200 bg-[#3A76D2] text-white flex items-center justify-center" title="Desktop">
            <i data-lucide="monitor" class="w-4 h-4"></i>
          </a>

          <a href="/hp/audio-setup" class="w-10 h-10 rounded-full border border-gray-200 bg-white text-gray-600 flex items-center justify-center hover:bg-gray-50 transition-colors" title="Audio">
            <i data-lucide="headphones" class="w-4 h-4"></i>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- 4. IDENTIFICATION WORKSPACE SUB-GRID SYSTEM -->
  <section class="max-w-7xl mx-auto px-6 py-4">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start border-b border-gray-200 pb-16">
      <div class="lg:col-span-7 space-y-6">
        <h2 class="text-[34px] font-normal text-black tracking-wide font-heading">
          Let's identify your desktop
        </h2>

        <div class="space-y-3">
          <label class="block text-[15px] font-normal text-gray-800">
            Enter your serial number, product number or product name
          </label>

          <div class="search-container relative max-w-xl">
            <div class="relative flex items-center border border-gray-400 bg-white px-5 h-11 rounded-lg focus-within:border-gray-600 transition-colors">
              <input
                type="text"
                placeholder="Enter your serial number, product number or product name"
                class="w-full pr-10 text-[16px] text-black placeholder-gray-400 focus:outline-none font-subheading font-normal bg-transparent tracking-wide"
                autocomplete="off"
              >
              <button type="button" class="search-btn absolute right-4 text-gray-500 hover:text-black transition-colors">
                <i data-lucide="search" class="w-5 h-5 stroke-[2.5]"></i>
              </button>
            </div>
            <div class="search-dropdown hidden absolute top-12 left-0 w-full bg-white border border-gray-200 shadow-2xl rounded-lg overflow-hidden z-50"></div>
          </div>
        </div>

        <div class="pt-2">
          <a
            href="/hp/download/Desktop-Detected"
            class="inline-flex items-center space-x-2 text-[#006699] font-medium hover:underline text-[14px]"
          >
            <i data-lucide="scan" class="w-4 h-4 text-[#3A76D2]"></i>
            <span>Find your desktop model</span>
          </a>
        </div>
      </div>

      <div class="lg:col-span-5 lg:border-l lg:border-gray-200 lg:pl-10 space-y-4">
        <h3 class="text-[15px] font-medium text-black font-heading">
          Examples of where to find your product name
        </h3>

        <div class="relative w-full max-w-xl pt-2">
          <img
            src="/hero2.png"
            alt="Product visual guide layout matrix"
            class="w-full h-auto object-contain mix-blend-multiply"
          >
        </div>
      </div>
    </div>
  </section>

  <!-- 5. POPULAR DESKTOP DIRECTORY GRID COMPONENT -->
  <section class="max-w-7xl mx-auto px-6 py-12 space-y-8">
    <h2 class="text-[26px] font-normal text-black tracking-wide font-heading">
      Or select your product from popular desktops
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-y-4 gap-x-12 text-[14px]">
      <div class="space-y-3.5">
        <a href="/hp/download/Dell-OptiPlex-7020" class="text-[#006699] hover:underline font-medium block text-left">
          Dell OptiPlex 7020
        </a>
        <a href="/hp/download/HP-EliteDesk-800-G9" class="text-[#006699] hover:underline font-medium block text-left">
          HP EliteDesk 800 G9
        </a>
        <a href="/hp/download/Lenovo-ThinkCentre-M70q" class="text-[#006699] hover:underline font-medium block text-left">
          Lenovo ThinkCentre M70q
        </a>
      </div>

      <div class="space-y-3.5">
        <a href="/hp/download/Apple-Mac-mini-M2" class="text-[#006699] hover:underline font-medium block text-left">
          Apple Mac mini M2
        </a>
        <a href="/hp/download/ASUS-ROG-Strix-GT15" class="text-[#006699] hover:underline font-medium block text-left">
          ASUS ROG Strix GT15
        </a>
        <a href="/hp/download/Acer-Predator-Orion" class="text-[#006699] hover:underline font-medium block text-left">
          Acer Predator Orion
        </a>
      </div>

      <div class="space-y-3.5">
        <a href="/hp/download/HP-Pavilion-Desktop" class="text-[#006699] hover:underline font-medium block text-left">
          HP Pavilion Desktop
        </a>
        <a href="/hp/download/CyberPowerPC-Gamer-Xtreme" class="text-[#006699] hover:underline font-medium block text-left">
          CyberPowerPC Gamer Xtreme
        </a>
        <a href="/hp/download/Dell-Inspiron-Desktop" class="text-[#006699] hover:underline font-medium block text-left">
          Dell Inspiron Desktop
        </a>
      </div>
    </div>
  </section>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>

