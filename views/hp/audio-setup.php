<?php
$pageTitle = 'Identify Your Audio & Peripherals - Software and Drivers';
$pageDescription = 'Download drivers, companion software, and firmware updates for your headsets, webcams, docks, and accessories.';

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

          <a href="/hp/desktop-setup" class="w-10 h-10 rounded-full border border-gray-200 bg-white text-gray-600 flex items-center justify-center hover:bg-gray-50 transition-colors" title="Desktop">
            <i data-lucide="monitor" class="w-4 h-4"></i>
          </a>

          <a href="/hp/audio-setup" class="w-10 h-10 rounded-full border border-gray-200 bg-[#3A76D2] text-white flex items-center justify-center" title="Audio">
            <i data-lucide="headphones" class="w-4 h-4"></i>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- 4. IDENTIFICATION WORKSPACE SUB-GRID SYSTEM -->
  <section class="max-w-7xl mx-auto px-6 py-4">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start border-b border-gray-200 pb-16">
      <div class="lg:col-span-6 space-y-6">
        <h2 class="text-[34px] font-normal text-black tracking-wide font-heading">
          Let's identify your audio product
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
            href="/hp/download/Audio-Device-Detected"
            class="inline-flex items-center space-x-2 text-[#006699] font-medium hover:underline text-[14px]"
          >
            <i data-lucide="scan" class="w-4 h-4 text-[#3A76D2]"></i>
            <span>Find your product model</span>
          </a>
        </div>
      </div>

      <div class="lg:col-span-6 lg:border-l lg:border-gray-200 lg:pl-8 relative">
        <h3 class="text-[15px] font-medium text-black font-heading mb-4">
          Examples of where to find your product name
        </h3>

        <div class="flex items-center">
          <img src="/audio-setup2.png" alt="Hardware tag labeling chart" class="w-full h-auto object-contain">
        </div>
      </div>
    </div>
  </section>

  <!-- 5. POPULAR PERIPHERALS DIRECTORY LISTINGS -->
  <section class="max-w-7xl mx-auto px-6 py-12 space-y-8">
    <h2 class="text-[26px] font-normal text-black tracking-wide font-heading">
      Or select from popular accessories and peripherals
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-y-4 gap-x-12 text-[14px]">
      <div class="space-y-3.5">
        <a href="/hp/download/Logitech-MX-Master-3S" class="text-[#006699] hover:underline font-medium block text-left">
          Logitech MX Master 3S
        </a>
        <a href="/hp/download/HyperX-Cloud-III-Gaming-Headset" class="text-[#006699] hover:underline font-medium block text-left">
          HyperX Cloud III Gaming Headset
        </a>
        <a href="/hp/download/Dell-WD22TB4-Thunderbolt-Dock" class="text-[#006699] hover:underline font-medium block text-left">
          Dell WD22TB4 Thunderbolt Dock
        </a>
      </div>

      <div class="space-y-3.5">
        <a href="/hp/download/Logitech-MX-Keys-S" class="text-[#006699] hover:underline font-medium block text-left">
          Logitech MX Keys S
        </a>
        <a href="/hp/download/Razer-BlackShark-V2-Pro" class="text-[#006699] hover:underline font-medium block text-left">
          Razer BlackShark V2 Pro
        </a>
        <a href="/hp/download/Anker-PowerConf-C200-Webcam" class="text-[#006699] hover:underline font-medium block text-left">
          Anker PowerConf C200 Webcam
        </a>
      </div>

      <div class="space-y-3.5">
        <a href="/hp/download/SteelSeries-Arctis-Nova-7" class="text-[#006699] hover:underline font-medium block text-left">
          SteelSeries Arctis Nova 7
        </a>
        <a href="/hp/download/Bose-QuietComfort-Ultra" class="text-[#006699] hover:underline font-medium block text-left">
          Bose QuietComfort Ultra
        </a>
        <a href="/hp/download/Blue-Yeti-USB-Microphone" class="text-[#006699] hover:underline font-medium block text-left">
          Blue Yeti USB Microphone
        </a>
      </div>
    </div>
  </section>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>

