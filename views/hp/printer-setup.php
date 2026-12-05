<?php
$pageTitle = 'Identify Your Printer - Software and Drivers';
$pageDescription = 'Find official software and drivers for your printer. Enter your serial number or select from popular printer models.';

require __DIR__ . '/../../includes/meta.php';
require __DIR__ . '/../../includes/header.php';
?>

<div class="min-h-screen bg-white antialiased text-[#333333] font-subheading font-normal text-[15px]">
  <!-- 2. SUB-STEPS MULTI-STAGE PROGRESS BAR -->
  <div class="w-full bg-[#FAFAFA] border-b border-gray-200 py-3 px-6">
    <div class="max-w-7xl mx-auto flex items-center space-x-6 text-[16px]">
      <!-- Active Step 1 -->
      <div class="flex items-center space-x-2 text-black font-medium tracking-wide">
        <span class="w-5 h-5 rounded-full bg-black text-white text-[14px] flex items-center justify-center font-bold font-heading">
          1
        </span>
        <span>Identify</span>
      </div>

      <i data-lucide="chevron-right" class="w-3 h-3 text-gray-400"></i>

      <!-- Inactive Step 2 -->
      <div class="flex items-center space-x-2 text-gray-400 font-medium tracking-wide">
        <span class="w-5 h-5 rounded-full border border-gray-300 text-gray-400 text-[14px] flex items-center justify-center font-medium font-heading">
          2
        </span>
        <span>Download</span>
      </div>

      <i data-lucide="chevron-right" class="w-3 h-3 text-gray-400"></i>

      <!-- Inactive Step 3 -->
      <div class="flex items-center space-x-2 text-gray-400 font-medium tracking-wide">
        <span class="w-5 h-5 rounded-full border border-gray-300 text-gray-400 text-[14px] flex items-center justify-center font-medium font-heading">
          3
        </span>
        <span>Install</span>
      </div>
    </div>
  </div>

  <!-- 3. WELCOME TITLE BANNER & PRODUCT TOGGLE SELECTION COMPONENT -->
  <section class="max-w-7xl mx-auto px-6 pt-10 pb-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between border-b border-gray-200 pb-8 gap-4">
      <h1 class="text-[28px] md:text-[32px] font-light text-[#008040] font-heading tracking-wide">
        Welcome to Software and Drivers
      </h1>

      <div class="flex items-center space-x-3">
        <span class="text-[14px] text-gray-700 font-medium">Select a different product type:</span>

        <div class="flex items-center space-x-2.5">
          <!-- Printer (Active Circle Theme Highlight) -->
          <a href="/hp/printer-setup" class="w-10 h-10 rounded-full bg-[#3A76D2] text-white flex items-center justify-center shadow-sm hover:bg-[#2C5EB0] transition-colors" title="Printer">
            <i data-lucide="printer" class="w-4 h-4"></i>
          </a>

          <!-- Laptop -->
          <a href="/hp/laptop-setup" class="w-10 h-10 rounded-full border border-gray-200 bg-white text-gray-600 flex items-center justify-center hover:bg-gray-50 transition-colors" title="Laptop">
            <i data-lucide="laptop" class="w-4 h-4"></i>
          </a>

          <!-- Desktop Monitor -->
          <a href="/hp/desktop-setup" class="w-10 h-10 rounded-full border border-gray-200 bg-white text-gray-600 flex items-center justify-center hover:bg-gray-50 transition-colors" title="Desktop">
            <i data-lucide="monitor" class="w-4 h-4"></i>
          </a>

          <!-- Accessories / Headset -->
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
      <!-- Left Block: Search Entry Form -->
      <div class="lg:col-span-7 space-y-5">
        <h2 class="text-[32px] sm:text-[36px] font-light text-black tracking-wide font-subheading">
          Let's identify your printer
        </h2>

        <div class="space-y-2">
          <label class="block text-[15px] font-normal text-gray-800">
            Enter your serial number, product number or product name
          </label>

          <!-- Dropdown Container Context -->
          <div class="search-container relative max-w-xl">
            <div class="relative flex items-center border border-gray-400 bg-white px-5 h-11 shadow-inner rounded-lg focus-within:border-[#007DBD] transition-colors">
              <input
                type="text"
                placeholder="Example: HP OfficeJet 4630"
                class="w-full pr-10 text-[16px] text-black placeholder-gray-400 focus:outline-none font-subheading font-normal bg-transparent tracking-wide"
                autocomplete="off"
              >
              <button type="button" class="search-btn absolute right-4 text-gray-500 hover:text-black transition-colors">
                <i data-lucide="search" class="w-5 h-5 stroke-[2.5]"></i>
              </button>
            </div>

            <!-- DYNAMIC AUTOCOMPLETE FLOATING DROPDOWN PANEL -->
            <div class="search-dropdown hidden absolute top-12 left-0 w-full bg-white border border-gray-200 shadow-2xl rounded-lg overflow-hidden z-50"></div>
          </div>
        </div>
      </div>

      <!-- Right Block: Explanatory Product Label Blueprint -->
      <div class="lg:col-span-5 lg:border-l lg:border-gray-200 lg:pl-10 space-y-4">
        <h3 class="text-[15px] font-medium text-black font-heading">
          Examples of where to find your product name
        </h3>

        <div class="relative w-full max-w-xl pt-2">
          <img
            src="/hero1.png"
            alt="HP DeskJet sticker visual reference"
            class="w-full h-auto object-contain mix-blend-multiply"
          >
        </div>
      </div>
    </div>
  </section>

  <!-- 5. POPULAR GRID DIRECTORY BLOCK SELECTION SECTION -->
  <section class="max-w-7xl mx-auto px-6 py-12 space-y-8">
    <h2 class="text-[26px] font-normal text-black tracking-wide font-heading">
      Or select your product from popular printers
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-y-4 gap-x-12 text-[14px]">
      <!-- Column 1 -->
      <div class="space-y-3.5">
        <a href="/hp/download/HP-DeskJet-2820e-All-in-One-Printer" class="text-[#006699] hover:underline font-medium block text-left">
          HP DeskJet 2820e All-in-One Printer
        </a>
        <a href="/hp/download/Canon-PIXMA-G3770-MegaTank-Printer" class="text-[#006699] hover:underline font-medium block text-left">
          Canon PIXMA G3770 MegaTank Printer
        </a>
        <a href="/hp/download/Epson-EcoTank-L3250" class="text-[#006699] hover:underline font-medium block text-left">
          Epson EcoTank L3250
        </a>
      </div>

      <!-- Column 2 -->
      <div class="space-y-3.5">
        <a href="/hp/download/Brother-DCP-B7535DW" class="text-[#006699] hover:underline font-medium block text-left">
          Brother DCP-B7535DW
        </a>
        <a href="/hp/download/HP-LaserJet-Pro-MFP-M126nw" class="text-[#006699] hover:underline font-medium block text-left">
          HP LaserJet Pro MFP M126nw
        </a>
        <a href="/hp/download/Canon-imageCLASS-MF272dw" class="text-[#006699] hover:underline font-medium block text-left">
          Canon imageCLASS MF272dw
        </a>
      </div>

      <!-- Column 3 -->
      <div class="space-y-3.5">
        <a href="/hp/download/Xerox-B225-Multifunction-Printer" class="text-[#006699] hover:underline font-medium block text-left">
          Xerox B225 Multifunction Printer
        </a>
        <a href="/hp/download/Pantum-M7102DW" class="text-[#006699] hover:underline font-medium block text-left">
          Pantum M7102DW
        </a>
        <a href="/hp/download/Brother-HL-L2440DW" class="text-[#006699] hover:underline font-medium block text-left">
          Brother HL-L2440DW
        </a>
      </div>
    </div>
  </section>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>

