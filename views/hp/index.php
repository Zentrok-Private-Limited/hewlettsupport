<?php
$pageTitle = 'Official HP Printer Support & Drivers';
$pageDescription = 'Get setup assistance, find software and drivers, and diagnose printer, laptop, and desktop issues.';

require __DIR__ . '/../../includes/meta.php';
require __DIR__ . '/../../includes/header.php';
?>

<div class="min-h-screen bg-white antialiased text-[#333333] font-subheading font-normal text-[15px]">
  <!-- HERO TITLE CONTAINER -->
  <section class="text-center pt-10 pb-12 px-4 bg-white">
    <h1 class="text-[34px] sm:text-[40px] font-medium text-black tracking-wide mb-2 font-heading">
      Welcome to Official Support
    </h1>
    <p class="text-gray-500 text-base tracking-wide font-subheading font-normal">
      How can we help?
    </p>
  </section>

  <!-- MAIN CATEGORY CARDS SECTION -->
  <section class="max-w-6xl mx-auto px-4 pb-14">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <!-- Card 1 -->
      <a
        href="/hp/software-drivers"
        class="block border border-gray-900 rounded-sm overflow-hidden group cursor-pointer hover:shadow-md transition-shadow no-underline"
      >
        <div class="w-full h-48 bg-gradient-to-r from-[#0081B4] to-[#0096D6] flex items-center justify-center text-white/40 text-base font-normal font-subheading">
          <img src="/home1.webp" alt="Software and Drivers" class="w-full h-full object-cover">
        </div>
        <div class="p-5 h-16 flex items-center justify-between bg-white border-t border-gray-200">
          <span class="text-lg font-medium text-black font-heading">Software and Drivers</span>
          <i data-lucide="chevron-right" class="w-6 h-6 text-gray-600 group-hover:translate-x-1 transition-transform"></i>
        </div>
      </a>

      <!-- Card 2 -->
      <a
        href="/hp/printer-support"
        class="block border border-gray-900 rounded-sm overflow-hidden group cursor-pointer hover:shadow-md transition-shadow no-underline"
      >
        <div class="w-full h-48 bg-gray-100 flex items-center justify-center text-gray-400 text-base font-normal font-subheading relative">
          <img src="/home2.avif" alt="Printer Support" class="w-full h-full object-cover">
        </div>
        <div class="p-5 h-16 flex items-center justify-between bg-white border-t border-gray-200">
          <span class="text-lg font-medium text-black font-heading">Printer Support</span>
          <i data-lucide="chevron-right" class="w-6 h-6 text-gray-600 group-hover:translate-x-1 transition-transform"></i>
        </div>
      </a>

      <!-- Card 3 -->
      <a
        href="/hp/computer-support"
        class="block border border-gray-900 rounded-sm overflow-hidden group cursor-pointer hover:shadow-md transition-shadow no-underline"
      >
        <div class="w-full h-48 bg-gray-100 flex items-center justify-center text-gray-400 text-base font-normal font-subheading relative">
          <img src="/home3.avif" alt="Computer Support" class="w-full h-full object-cover">
        </div>
        <div class="p-5 h-16 flex items-center justify-between bg-white border-t border-gray-200">
          <span class="text-lg font-medium text-black font-heading">Computer Support</span>
          <i data-lucide="chevron-right" class="w-6 h-6 text-gray-600 group-hover:translate-x-1 transition-transform"></i>
        </div>
      </a>
    </div>
  </section>

  <!-- QUICK LINKS BANNER -->
  <div class="w-full bg-[#EDF4FA] border-y border-gray-900 text-[13px] py-5 px-4 mb-14">
    <div class="max-w-6xl mx-auto flex flex-wrap items-center justify-center space-x-1 sm:space-x-4 gap-y-2 text-[#333333]">
      <span class="font-medium font-subheading text-black text-[15px]">Other product Support:</span>
      <div class="flex items-center space-x-1">
        <span class="text-[#1A74F2] text-lg">💻</span>
        <a href="/hp/software-drivers" class="text-[#1A74F2] text-sm underline hover:text-[#004466] font-subheading font-normal">Windows Driver Setup</a>
      </div>
      <div class="flex items-center space-x-1">
        <span class="text-[#006699] text-lg">🖨️</span>
        <a href="/hp/printer-setup" class="text-[#1A74F2] text-sm underline hover:text-[#004466] font-subheading font-normal">Printer Driver Setup</a>
      </div>
    </div>
  </div>

  <!-- ACTIONS & SIDEBAR -->
  <section class="max-w-6xl mx-auto px-4 pb-16">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-10 items-start">
      <div class="lg:col-span-3 grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Block 1 -->
        <a
          href="/hp/software-drivers"
          class="border border-black p-6 h-48 flex flex-col justify-between group cursor-pointer hover:bg-gray-50 transition-colors rounded-sm decoration-transparent"
        >
          <div>
            <i data-lucide="activity" class="w-7 h-7 text-black stroke-[1.5] mb-4"></i>
            <p class="text-[17px] font-normal text-black leading-snug font-subheading">
              Use identification tools to find driver issues
            </p>
          </div>
          <div class="flex justify-end">
            <i data-lucide="chevron-right" class="w-5 h-5 text-gray-600 group-hover:translate-x-1 transition-transform"></i>
          </div>
        </a>

        <!-- Block 2 -->
        <a
          href="/contact"
          class="border border-black p-6 h-48 flex flex-col justify-between group cursor-pointer hover:bg-gray-50 transition-colors rounded-sm decoration-transparent"
        >
          <div>
            <i data-lucide="file-text" class="w-7 h-7 text-black stroke-[1.5] mb-4"></i>
            <p class="text-[17px] font-normal text-black leading-snug font-subheading">
              Get official software and driver guides
            </p>
          </div>
          <div class="flex justify-end">
            <i data-lucide="chevron-right" class="w-5 h-5 text-gray-600 group-hover:translate-x-1 transition-transform"></i>
          </div>
        </a>

        <!-- Block 3 -->
        <a
          href="/contact"
          class="border border-black p-6 h-48 flex flex-col justify-between group cursor-pointer hover:bg-gray-50 transition-colors rounded-sm decoration-transparent"
        >
          <div>
            <i data-lucide="handshake" class="w-7 h-7 text-black stroke-[1.5] mb-4"></i>
            <p class="text-[17px] font-normal text-black leading-snug font-subheading">
              Contact us for technical guide feedback
            </p>
          </div>
          <div class="flex justify-end">
            <i data-lucide="chevron-right" class="w-5 h-5 text-gray-600 group-hover:translate-x-1 transition-transform"></i>
          </div>
        </a>
      </div>

      <div class="space-y-4">
        <h3 class="text-xl font-medium text-black tracking-tight font-heading">More Support Resources</h3>
        <ul class="space-y-3.5 text-[14px] font-subheading font-normal">
          <li><a href="/hp/software-drivers" class="text-[#1A74F2] underline hover:text-[#004466]">Software &amp; Driver Information</a></li>
          <li><a href="/contact" class="text-[#1A74F2] underline hover:text-[#004466]">Contact our team</a></li>
        </ul>
      </div>
    </div>
  </section>

  <!-- VALUE PROP TRUST BADGES -->
  <section class="bg-white border-t border-gray-100 py-20 px-4">
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-12 text-center">
      <div class="flex flex-col items-center max-w-sm mx-auto">
        <div class="w-16 h-16 rounded-full bg-[#F4F9FD] flex items-center justify-center text-[#006699] mb-5">
          <i data-lucide="shield" class="w-8 h-8 stroke-2"></i>
        </div>
        <h4 class="text-[20px] font-semibold text-black uppercase tracking-wider mb-6 font-heading">Safe &amp; Secure</h4>
        <p class="text-[15px] text-gray-500 leading-relaxed font-normal font-subheading">All software and driver guides are verified for security and compatibility with your hardware.</p>
      </div>

      <div class="flex flex-col items-center max-w-sm mx-auto">
        <div class="w-16 h-16 rounded-full bg-[#F4F9FD] flex items-center justify-center text-[#006699] mb-5">
          <i data-lucide="zap" class="w-8 h-8 stroke-2"></i>
        </div>
        <h4 class="text-[20px] font-semibold text-black uppercase tracking-wider mb-6 font-heading">Instant Setup</h4>
        <p class="text-[15px] text-gray-500 leading-relaxed font-normal font-subheading">Get step-by-step automated installation guides to get your devices running in minutes.</p>
      </div>

      <div class="flex flex-col items-center max-w-sm mx-auto">
        <div class="w-16 h-16 rounded-full bg-[#F4F9FD] flex items-center justify-center text-[#006699] mb-5">
          <i data-lucide="shield-alert" class="w-8 h-8 stroke-2"></i>
        </div>
        <h4 class="text-[20px] font-semibold text-black uppercase tracking-wider mb-6 font-heading">Expert Help</h4>
        <p class="text-[15px] text-gray-500 leading-relaxed font-normal font-subheading">Our support team is available via live chat to help you solve critical installation errors.</p>
      </div>
    </div>
  </section>

  <!-- PRE-FOOTER STRIP -->
  <section class="w-full bg-[#F9F9F9] border-t border-gray-200 py-10 tracking-wide px-4">
    <div class="max-w-6xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4 text-xs tracking-wider text-gray-700">
      <div class="flex items-center space-x-2">
        <i data-lucide="book-open" class="w-5 h-5 text-gray-500 stroke-2"></i>
        <span class="uppercase text-black font-medium font-heading text-[13px]">Find Manuals and Troubleshooting Guides</span>
      </div>
      <a href="/contact" class="uppercase text-[#006699] hover:underline flex items-center font-semibold font-heading text-[13px]">
        Contact Team <i data-lucide="chevron-right" class="w-4 h-4 ml-0.5"></i>
      </a>
    </div>
  </section>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>

