<?php
$pageTitle = 'Contact Support | Printer Assistance';
$pageDescription = 'Get direct help with your printer drivers, setup, and installation errors. Contact our technical team or start a live chat.';

require __DIR__ . '/../includes/meta.php';
require __DIR__ . '/../includes/header.php';
?>

<div class="min-h-screen bg-[#FAFAFA] antialiased text-[#333333] font-subheading font-normal text-[15px]">
  <!-- HERO CALLOUT SECTION -->
  <section class="w-full bg-white pt-12 pb-14 px-6 text-center border-b border-gray-100">
    <div class="max-w-[800px] mx-auto flex flex-col items-center">
      <div class="w-20 h-20 bg-[#E8F0FE] rounded-full flex items-center justify-center mb-6 shadow-sm ring-8 ring-[#F1F5FE]">
        <i data-lucide="headphones" class="w-9 h-9 text-[#3A76D2] stroke-[1.75]"></i>
      </div>

      <h1 class="text-[36px] sm:text-[42px] font-bold text-[#0F172A] tracking-tight mb-4 font-heading">
        Contact Support
      </h1>

      <p class="text-[17px] text-[#475569] font-normal leading-relaxed max-w-xl">
        Need help with your drivers or installation? Fill out the form below and our technical team will assist you.
      </p>
    </div>
  </section>

  <!-- MAIN WORKSPACE TWO-COLUMN GRID -->
  <main class="max-w-[1200px] mx-auto px-6 py-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
      <!-- LEFT SIDEBAR: SUPPORT CHANNELS & VERIFIED INFO BLOCK -->
      <div class="lg:col-span-4 space-y-8">
        <div>
          <h3 class="text-[13px] font-bold text-[#94A3B8] uppercase tracking-wider font-heading mb-6">
            Support Channels
          </h3>

          <div class="space-y-6">
            <!-- Channel 1: Live Chat -->
            <div class="flex items-start space-x-4">
              <div class="w-11 h-11 rounded-full border border-gray-200 bg-white flex items-center justify-center text-[#3A76D2] shadow-sm shrink-0">
                <i data-lucide="message-square" class="w-5 h-5 stroke-[1.5]"></i>
              </div>
              <div>
                <h4 class="text-[16px] font-semibold text-black font-heading">Live Chat</h4>
                <button
                  type="button"
                  onclick="if(window.jivo_api){window.jivo_api.open();}"
                  class="text-[14px] text-[#3A76D2] font-medium hover:underline block mt-0.5 cursor-pointer"
                >
                  Start Chatting Now
                </button>
              </div>
            </div>

            <!-- Channel 2: Email Support -->
            <div class="flex items-start space-x-4">
              <div class="w-11 h-11 rounded-full border border-gray-200 bg-white flex items-center justify-center text-[#3A76D2] shadow-sm shrink-0">
                <i data-lucide="mail" class="w-5 h-5 stroke-[1.5]"></i>
              </div>
              <div>
                <h4 class="text-[16px] font-semibold text-black font-heading">Email Support</h4>
                <span class="text-[14px] text-[#3A76D2] block mt-0.5">
                  info@printerassistance.com
                </span>
              </div>
            </div>
          </div>
        </div>

        <!-- Blue Verified Information Card -->
        <div class="bg-[#EDF5FF] border border-[#D0E3FF] rounded-sm p-6 space-y-3">
          <div class="flex items-center space-x-2 text-[#1A56DB]">
            <i data-lucide="shield-check" class="w-5 h-5 stroke-[2]"></i>
            <span class="text-[13px] font-bold uppercase tracking-wider font-heading">
              Verified Help
            </span>
          </div>
          <p class="text-[14px] text-[#2F4F7A] leading-relaxed font-subheading">
            Our experts provide direct guidance for resolving 0x800 error codes and driver compatibility issues.
          </p>
        </div>
      </div>

      <!-- RIGHT CONTAINER: CORE INTERACTIVE INPUT TICKET FORM -->
      <div class="lg:col-span-8 bg-white border border-gray-200 shadow-[0_4px_20px_rgba(0,0,0,0.03)] rounded-sm p-8 md:p-10">
        <form onsubmit="event.preventDefault(); if(window.jivo_api){window.jivo_api.open();} alert('Thank you! Our technical support team has received your request and will contact you shortly.');" class="space-y-6">
          <!-- Row 1: Name and Email -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
              <label class="block text-[11px] font-bold text-black uppercase tracking-wider font-heading">
                Full Name
              </label>
              <input
                type="text"
                placeholder="Name"
                required
                class="w-full bg-white border border-gray-300 rounded-sm px-4 h-12 text-[15px] text-gray-800 placeholder-gray-400 focus:outline-none focus:border-gray-500 transition-colors"
              >
            </div>

            <div class="space-y-2">
              <label class="block text-[11px] font-bold text-black uppercase tracking-wider font-heading">
                Email Address
              </label>
              <input
                type="email"
                placeholder="Email"
                required
                class="w-full bg-white border border-gray-300 rounded-sm px-4 h-12 text-[15px] text-gray-800 placeholder-gray-400 focus:outline-none focus:border-gray-500 transition-colors"
              >
            </div>
          </div>

          <!-- Row 2: Phone and Category Select -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
              <label class="block text-[11px] font-bold text-black uppercase tracking-wider font-heading">
                Phone Number
              </label>
              <input
                type="text"
                placeholder="Phone (Optional)"
                class="w-full bg-white border border-gray-300 rounded-sm px-4 h-12 text-[15px] text-gray-800 placeholder-gray-400 focus:outline-none focus:border-gray-500 transition-colors"
              >
            </div>

            <div class="space-y-2">
              <label class="block text-[11px] font-bold text-black uppercase tracking-wider font-heading">
                Category
              </label>
              <div class="relative">
                <select
                  class="w-full bg-white border border-gray-300 rounded-sm px-4 h-12 text-[15px] text-gray-800 appearance-none focus:outline-none focus:border-gray-500 transition-colors cursor-pointer font-subheading"
                >
                  <option value="" disabled selected hidden>Select Category</option>
                  <option value="drivers">Printer Support</option>
                  <option value="laptop">Laptop Support</option>
                  <option value="desktop">Desktop Support</option>
                  <option value="audio">Audio &amp; Accessories</option>
                  <option value="download">Driver Download Issues</option>
                  <option value="error">Installation Error</option>
                  <option value="other">Other</option>
                </select>
                <i data-lucide="chevron-down" class="w-5 h-5 text-gray-400 absolute right-4 top-3.5 pointer-events-none"></i>
              </div>
            </div>
          </div>

          <!-- Row 3: Issue Description Box -->
          <div class="space-y-2">
            <label class="block text-[11px] font-bold text-black uppercase tracking-wider font-heading">
              Describe Your Issue
            </label>
            <textarea
              rows="5"
              required
              placeholder="Please provide your product model and a description of the problem..."
              class="w-full bg-white border border-gray-300 rounded-sm p-4 text-[15px] text-gray-800 placeholder-gray-400 focus:outline-none focus:border-gray-500 transition-colors resize-none font-subheading leading-relaxed"
            ></textarea>
          </div>

          <!-- Row 4: Submit Button Alignment Block -->
          <div class="pt-2">
            <button
              type="submit"
              class="bg-black text-white text-[14px] font-bold tracking-wider uppercase px-8 h-12 rounded-sm hover:bg-gray-900 transition-colors flex items-center justify-center space-x-2 font-heading shadow-sm cursor-pointer"
            >
              <span>Submit Request</span>
              <i data-lucide="send" class="w-4 h-4 transform rotate-45 ml-1"></i>
            </button>
          </div>
        </form>
      </div>
    </div>
  </main>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>

