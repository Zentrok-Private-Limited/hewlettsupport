<?php
/**
 * Global Header with Autocomplete Search, Ask Us & Sub-Navigation
 */
?>
<header class="sticky top-0 left-0 w-full z-[999] bg-white shadow-sm">
  <div class="w-full bg-white border-b border-gray-200">
    <div class="max-w-[1400px] mx-auto h-[76px] px-6 md:px-10 flex items-center justify-between gap-10">
      <div class="flex items-center gap-10">
        <a href="/hp" class="shrink-0 flex items-center">
          <img src="/hp.png" alt="HP Support" class="h-12 w-auto">
        </a>
      </div>

      <!-- Desktop Search & Ask Us -->
      <div class="search-container hidden lg:flex items-center gap-8 flex-1 justify-end">
        <div class="relative w-full max-w-[520px]">
          <div class="relative flex items-center">
            <input
              type="text"
              id="header-search-input"
              placeholder="Search Driver Guides (e.g. LaserJet, Pavilion)"
              class="w-full h-[46px] border border-gray-300 px-5 pr-12 text-[15px] outline-none focus:border-[#007aff] transition-all bg-white text-gray-800 placeholder-gray-400"
              autocomplete="off"
            >
            <button type="button" class="search-btn absolute right-4 text-gray-400 hover:text-black transition-colors cursor-pointer" title="Search">
              <i data-lucide="search" class="w-5 h-5"></i>
            </button>
          </div>
          <!-- Dynamic Autocomplete Floating Search Box -->
          <div class="search-dropdown hidden absolute top-[46px] left-0 w-full bg-white border border-gray-200 shadow-xl rounded-md overflow-hidden z-50">
          </div>
        </div>
        <button
          type="button"
          class="ask-btn h-[46px] px-8 bg-black text-white text-[14px] font-bold flex items-center justify-center hover:opacity-90 transition-all cursor-pointer shrink-0"
        >
          Ask Us
        </button>
      </div>

      <!-- Mobile Menu Toggle -->
      <button type="button" id="mobile-menu-btn" class="lg:hidden text-black cursor-pointer" aria-label="Toggle Menu">
        <i data-lucide="menu" id="menu-icon" class="w-7 h-7"></i>
        <i data-lucide="x" id="close-icon" class="w-7 h-7 hidden"></i>
      </button>
    </div>
  </div>

  <!-- Desktop Black Sub-Nav Bar -->
  <div class="hidden lg:block w-full bg-black">
    <div class="max-w-[1800px] mx-auto h-[54px] px-6 md:px-10 flex items-center text-center justify-center gap-10 text-white/90">
      <a href="/hp/software-drivers" class="h-full flex items-center text-[15px] font-medium transition-all hover:text-white border-b-2 border-transparent">Software &amp; Drivers</a>
      <a href="/hp/printer-support" class="h-full flex items-center text-[15px] font-medium transition-all hover:text-white border-b-2 border-transparent">Printer Support</a>
      <a href="/hp/computer-support" class="h-full flex items-center text-[15px] font-medium transition-all hover:text-white border-b-2 border-transparent">Computer Support</a>
    </div>
  </div>

  <!-- Mobile Dropdown Menu -->
  <div id="mobile-menu" class="hidden lg:hidden bg-white border-t border-gray-200 px-6 py-6 space-y-5">
    <div class="search-container relative w-full">
      <div class="relative flex items-center">
        <input
          type="text"
          placeholder="Search Driver Guides (e.g. LaserJet, Pavilion)"
          class="w-full h-[46px] border border-gray-300 px-5 pr-12 text-[15px] outline-none focus:border-[#007aff] transition-all bg-white text-gray-800 placeholder-gray-400"
          autocomplete="off"
        >
        <button type="button" class="search-btn absolute right-4 text-gray-400 hover:text-black transition-colors cursor-pointer" title="Search">
          <i data-lucide="search" class="w-5 h-5"></i>
        </button>
      </div>
      <div class="search-dropdown hidden absolute top-[46px] left-0 w-full bg-white border border-gray-200 shadow-xl rounded-md overflow-hidden z-50">
      </div>
    </div>
    <a href="/hp/software-drivers" class="block text-[15px] font-semibold text-black hover:text-[#007DBD] transition-colors">Software &amp; Drivers</a>
    <a href="/hp/printer-support" class="block text-[15px] font-semibold text-black hover:text-[#007DBD] transition-colors">Printer Support</a>
    <a href="/hp/computer-support" class="block text-[15px] font-semibold text-black hover:text-[#007DBD] transition-colors">Computer Support</a>
    <button
      type="button"
      onclick="if(window.jivo_api){window.jivo_api.open();}"
      class="w-full flex items-center justify-center h-[48px] bg-black text-white text-sm font-bold mt-4 hover:opacity-90 transition-all cursor-pointer"
    >
      Ask Us
    </button>
  </div>
</header>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const menuIcon = document.getElementById('menu-icon');
    const closeIcon = document.getElementById('close-icon');

    if (mobileMenuBtn && mobileMenu) {
      mobileMenuBtn.addEventListener('click', function () {
        const isHidden = mobileMenu.classList.toggle('hidden');
        if (menuIcon && closeIcon) {
          menuIcon.classList.toggle('hidden', !isHidden);
          closeIcon.classList.toggle('hidden', isHidden);
        }
      });
    }
  });
</script>
