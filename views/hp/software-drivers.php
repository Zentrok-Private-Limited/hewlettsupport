<?php
$pageTitle = 'Software and Drivers | Printer Assistance';
$pageDescription = 'Select your product type to download official drivers, utilities, and firmware updates.';

$faqData = [
  [
    'question' => 'What is a driver?',
    'answer' => 'A driver is software that allows your operating system to communicate with hardware such as printers, laptops, desktops, audio devices, USB devices, and network adapters.'
  ],
  [
    'question' => 'When might I need to install or update a driver?',
    'answer' => 'You may need to update drivers if you notice performance issues, hardware malfunctions, or after upgrading your operating system to ensure complete system compatibility.'
  ],
  [
    'question' => 'What is a printer firmware update?',
    'answer' => 'A firmware update is an internal software enhancement sent directly to your printer hardware to optimize connection stability, patch security gaps, and fix processing bugs.'
  ],
  [
    'question' => 'What kind of software is available?',
    'answer' => 'Available downloads include full-feature installation packages, diagnostic utility suites, basic stand-alone subsystem drivers, and targeted critical operating updates.'
  ]
];

require __DIR__ . '/../../includes/meta.php';
require __DIR__ . '/../../includes/header.php';
?>

<div class="min-h-screen bg-white antialiased text-[#333333] font-subheading font-normal text-[15px]">
  <!-- 2. DRIVER PROGRESS STEP TIMELINE -->
  <section class="max-w-6xl mx-auto px-6 pt-10 pb-6">
    <div class="flex items-center space-x-4 text-[14px]">
      <div class="flex items-center space-x-2 text-black font-semibold">
        <span class="w-5 h-5 bg-black text-white text-[11px] font-bold rounded-full flex items-center justify-center">1</span>
        <span>Identify</span>
      </div>
      <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400"></i>

      <div class="flex items-center space-x-2 text-gray-400">
        <span class="w-5 h-5 border border-gray-400 text-[11px] font-medium rounded-full flex items-center justify-center">2</span>
        <span>Download</span>
      </div>
      <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400"></i>

      <div class="flex items-center space-x-2 text-gray-400">
        <span class="w-5 h-5 border border-gray-400 text-[11px] font-medium rounded-full flex items-center justify-center">3</span>
        <span>Install</span>
      </div>
    </div>
  </section>

  <!-- 3. CALL TO ACTION HEADERS -->
  <section class="max-w-6xl mx-auto px-6 pt-4 pb-12">
    <h2 class="text-[32px] font-medium text-[#2E8540] tracking-tight mb-2 font-heading">
      Welcome to Software and Drivers
    </h2>
    <h1 class="text-[36px] font-normal text-black tracking-tight font-heading">
      Select your product type below
    </h1>
  </section>

  <!-- 4. RECTANGULAR PRODUCT SELECT CARDS -->
  <section class="max-w-6xl mx-auto px-6 pb-20">
    <div class="grid grid-cols-1 sm:grid-cols-3 md:grid-cols-5 gap-6">
      <!-- Printer Box -->
      <a
        href="/hp/printer-setup"
        class="bg-white border border-gray-100 shadow-[0_4px_25px_rgba(0,0,0,0.05)] rounded-sm py-10 px-4 flex flex-col items-center justify-center group cursor-pointer hover:shadow-md transition-shadow no-underline"
      >
        <i data-lucide="printer" class="w-11 h-11 text-[#1A74F2] mb-4 stroke-[1.5]"></i>
        <span class="text-[17px] font-medium text-black font-heading">Printer</span>
      </a>

      <!-- Laptop Box -->
      <a
        href="/hp/laptop-setup"
        class="bg-white border border-gray-100 shadow-[0_4px_25px_rgba(0,0,0,0.05)] rounded-sm py-10 px-4 flex flex-col items-center justify-center group cursor-pointer hover:shadow-md transition-shadow no-underline"
      >
        <i data-lucide="laptop" class="w-11 h-11 text-[#1A74F2] mb-4 stroke-[1.5]"></i>
        <span class="text-[17px] font-medium text-black font-heading">Laptop</span>
      </a>

      <!-- Desktop Box -->
      <a
        href="/hp/desktop-setup"
        class="bg-white border border-gray-100 shadow-[0_4px_25px_rgba(0,0,0,0.05)] rounded-sm py-10 px-4 flex flex-col items-center justify-center group cursor-pointer hover:shadow-md transition-shadow no-underline"
      >
        <i data-lucide="monitor" class="w-11 h-11 text-[#1A74F2] mb-4 stroke-[1.5]"></i>
        <span class="text-[17px] font-medium text-black font-heading">Desktop</span>
      </a>

      <!-- Audio Box -->
      <a
        href="/hp/audio-setup"
        class="bg-white border border-gray-100 shadow-[0_4px_25px_rgba(0,0,0,0.05)] rounded-sm py-10 px-4 flex flex-col items-center justify-center group cursor-pointer hover:shadow-md transition-shadow no-underline"
      >
        <i data-lucide="headphones" class="w-11 h-11 text-[#1A74F2] mb-4 stroke-[1.5]"></i>
        <span class="text-[17px] font-medium text-black font-heading">Audio</span>
      </a>

      <!-- Other Box -->
      <a
        href="/contact"
        class="bg-white border border-gray-100 shadow-[0_4px_25px_rgba(0,0,0,0.05)] rounded-sm py-10 px-4 flex flex-col items-center justify-center group cursor-pointer hover:shadow-md transition-shadow no-underline"
      >
        <i data-lucide="hard-drive" class="w-11 h-11 text-[#1A74F2] mb-4 stroke-[1.5]"></i>
        <span class="text-[17px] font-medium text-black font-heading">Other</span>
      </a>
    </div>
  </section>

  <!-- 5. ACCORDION (ABOUT DRIVERS SECTION) -->
  <section class="w-full bg-white border-t border-gray-200 pt-14 pb-28 px-6">
    <div class="max-w-6xl mx-auto">
      <h3 class="text-[30px] font-normal text-black tracking-tight mb-8 font-heading">
        About Software and Drivers
      </h3>

      <div class="space-y-1">
        <?php foreach ($faqData as $idx => $faq): ?>
          <div class="faq-item border-b border-gray-100 py-3">
            <button
              type="button"
              onclick="toggleFaq(<?= $idx ?>)"
              class="w-full flex items-center justify-between py-2.5 text-left text-[#1A74F2] hover:text-[#125cc4] font-normal text-[16px] font-heading transition-colors cursor-pointer"
            >
              <span><?= htmlspecialchars($faq['question']) ?></span>
              <i data-lucide="chevron-down" id="faq-icon-<?= $idx ?>" class="w-4 h-4 text-[#1A74F2] transition-transform <?= $idx === 0 ? 'rotate-180' : '' ?>"></i>
            </button>

            <div
              id="faq-content-<?= $idx ?>"
              class="text-gray-600 text-[15px] leading-relaxed font-subheading font-normal <?= $idx === 0 ? '' : 'hidden' ?> pb-5"
            >
              <p class="max-w-3xl text-gray-600 font-normal"><?= htmlspecialchars($faq['answer']) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</div>

<script>
function toggleFaq(idx) {
  const content = document.getElementById('faq-content-' + idx);
  const icon = document.getElementById('faq-icon-' + idx);
  if (!content) return;
  const isHidden = content.classList.contains('hidden');
  content.classList.toggle('hidden');
  if (icon) {
    if (isHidden) {
      icon.classList.add('rotate-180');
    } else {
      icon.classList.remove('rotate-180');
    }
  }
}
</script>

<?php require __DIR__ . '/../../includes/footer.php'; ?>

