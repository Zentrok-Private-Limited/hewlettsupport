<?php
$pageTitle = 'Disclaimer - Printer Assistance';
$pageDescription = 'Disclaimer and liability limitations for Printer Assistance independent support services.';

$disclaimerConfig = [
  'companyName' => 'Printer Assistance',
  'email' => 'contact@printerassistance.com',
  'url' => 'http://printerassistance.com/',
  'corporateAddress' => [
    'name' => 'Printer Assistance',
    'building' => '30 N GOULD ST STER,',
    'Address' => 'SHERIDAN WY, 82801',
  ]
];

$tableOfContents = [
  ['id' => 'general', 'label' => 'General Disclaimer'],
  ['id' => 'professional', 'label' => 'Professional Disclaimer'],
  ['id' => 'external', 'label' => 'External Links Disclaimer'],
];

require __DIR__ . '/../includes/meta.php';
?>

<div class="w-full bg-white text-slate-700 min-h-screen font-sans selection:bg-blue-600 selection:text-white relative overflow-x-hidden">
  <!-- Blueprint Grid Lines -->
  <div class="absolute inset-y-0 left-1/2 -translate-x-1/2 w-full max-w-7xl h-full pointer-events-none opacity-[0.03] -z-10 px-6">
    <div class="w-full h-full border-x border-slate-900 grid grid-cols-4 gap-0">
      <div class="border-r border-slate-900 h-full"></div>
      <div class="border-r border-slate-900 h-full"></div>
      <div class="border-r border-slate-900 h-full"></div>
    </div>
  </div>

  <header class="relative pt-24 pb-16 px-6 max-w-5xl mx-auto text-center space-y-4 border-b border-slate-100">
    <div class="inline-flex items-center gap-2 bg-blue-50 text-[#1464D8] border border-blue-100/60 px-3 py-1 rounded-md text-xs font-bold uppercase tracking-widest mx-auto">
      <i data-lucide="alert-octagon" class="w-3.5 h-3.5"></i> Liability Limitations
    </div>

    <h1 class="text-4xl md:text-5xl lg:text-6xl font-light tracking-tight text-slate-900 uppercase">
      Disclaimer
    </h1>
  </header>

  <main class="max-w-7xl mx-auto px-6 grid lg:grid-cols-12 gap-12 py-16">
    <!-- Left Side Navigation Console -->
    <aside class="lg:col-span-4 space-y-8 lg:sticky lg:top-28 lg:h-fit pr-2">
      <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100 space-y-4">
        <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest flex items-center gap-2">
          <i data-lucide="terminal" class="w-3.5 h-3.5 text-[#1464D8]"></i> Clarification Nodes
        </h4>
        <nav class="space-y-1">
          <?php foreach ($tableOfContents as $item): ?>
            <a
              href="#<?= $item['id'] ?>"
              class="w-full text-left text-xs py-2 px-3 rounded-lg border border-transparent text-slate-500 hover:text-slate-900 hover:bg-white/60 transition-all flex items-start gap-2 group block"
            >
              <i data-lucide="chevron-right" class="w-3.5 h-3.5 mt-0.5 text-slate-300 group-hover:text-slate-400"></i>
              <span><?= htmlspecialchars($item['label']) ?></span>
            </a>
          <?php endforeach; ?>
        </nav>
      </div>

      <!-- Quick Legal Links Box -->
      <div class="p-6 rounded-2xl border border-slate-200 bg-white shadow-xs space-y-3">
        <h5 class="text-sm font-semibold text-slate-900">
          Legal Directives
        </h5>
        <p class="text-xs text-slate-500 leading-relaxed">
          This notice delineates boundaries governing information processing across all local modules.
        </p>
        <div class="flex flex-col gap-1.5 pt-1">
          <a href="/PrivacyPolicy" class="inline-flex items-center gap-1.5 text-xs text-[#1464D8] font-medium hover:underline">
            <i data-lucide="file-text" class="w-3 h-3"></i> Privacy Policy
          </a>
          <a href="/TermsofUse" class="inline-flex items-center gap-1.5 text-xs text-[#1464D8] font-medium hover:underline">
            <i data-lucide="file-text" class="w-3 h-3"></i> Terms of Use
          </a>
          <a href="/RefundPolicy" class="inline-flex items-center gap-1.5 text-xs text-[#1464D8] font-medium hover:underline">
            <i data-lucide="file-text" class="w-3 h-3"></i> Refund &amp; Return Policy
          </a>
          <a href="/Disclaimer" class="inline-flex items-center gap-1.5 text-xs text-[#1464D8] font-medium hover:underline font-bold">
            <i data-lucide="file-text" class="w-3 h-3"></i> Disclaimer
          </a>
        </div>
      </div>
    </aside>

    <!-- Right Flow Content Column -->
    <article class="lg:col-span-8 space-y-12 text-slate-600 font-light text-base md:text-lg leading-relaxed">
      <!-- Section 1: General Disclaimer -->
      <section id="general" class="space-y-4 scroll-mt-24">
        <h3 class="text-2xl font-semibold text-slate-900 tracking-tight border-b border-slate-100 pb-2">
          General Disclaimer
        </h3>
        <p class="text-slate-900 font-normal text-lg leading-relaxed">
          The information provided by <strong class="font-semibold"><?= $disclaimerConfig['companyName'] ?></strong> ("we," "us," or "our") on
          <a href="<?= $disclaimerConfig['url'] ?>" class="text-[#1464D8] hover:underline inline-flex items-center gap-0.5">
            <?= $disclaimerConfig['url'] ?> <i data-lucide="external-link" class="w-3 h-3"></i>
          </a>
          (the "Site") is for general informational purposes only.
        </p>
        <p class="text-base">
          All information on the Site is provided in good faith, however we make no representation or warranty of any kind, express or implied, regarding the accuracy, adequacy, validity, reliability, availability or completeness of any information on the Site.
        </p>
        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/60 font-mono text-xs md:text-sm text-slate-600 leading-normal">
          UNDER NO CIRCUMSTANCE SHALL WE HAVE ANY LIABILITY TO YOU FOR ANY LOSS OR DAMAGE OF ANY KIND INCURRED AS A RESULT OF THE USE OF THE SITE OR RELIANCE ON ANY INFORMATION PROVIDED ON THE SITE. YOUR USE OF THE SITE AND YOUR RELIANCE ON ANY INFORMATION ON THE SITE IS SOLELY AT YOUR OWN RISK.
        </div>
      </section>

      <!-- Section 2: Professional Disclaimer -->
      <section id="professional" class="space-y-4 scroll-mt-24">
        <h3 class="text-2xl font-semibold text-slate-900 tracking-tight border-b border-slate-100 pb-2">
          Professional Disclaimer
        </h3>
        <p class="text-base">
          The Site cannot and does not contain legal or medical advice. The information is provided for general informational and educational purposes only and is not a substitute for professional advice.
        </p>
        <div class="text-base font-normal text-slate-900 p-4 rounded-xl bg-blue-50/40 border border-blue-100/40 flex gap-3">
          <i data-lucide="scale" class="w-4.5 h-4.5 text-[#1464D8] shrink-0 mt-0.5"></i>
          <span>
            Accordingly, before taking any actions based upon such information, we encourage you to consult with the appropriate professionals. The use or reliance of any information contained on this site is solely at your own risk.
          </span>
        </div>
      </section>

      <!-- Section 3: External Links Disclaimer -->
      <section id="external" class="space-y-4 scroll-mt-24">
        <h3 class="text-2xl font-semibold text-slate-900 tracking-tight border-b border-slate-100 pb-2">
          External Links Disclaimer
        </h3>
        <p class="text-base">
          The Site may contain (or you may be sent through the Site) links to other websites or content belonging to or originating from third parties or links to websites and features in banners or other advertising.
        </p>
        <p class="text-base">
          Such external links are not investigated, monitored, or checked for accuracy, adequacy, validity, reliability, availability or completeness by us.
        </p>
        <p class="text-base">
          WE DO NOT WARRANT, ENDORSE, GUARANTEE, OR ASSUME RESPONSIBILITY FOR THE ACCURACY OR RELIABILITY OF ANY INFORMATION OFFERED BY THIRD-PARTY WEBSITES LINKED THROUGH THE SITE OR ANY WEBSITE OR FEATURE LINKED IN ANY BANNER OR OTHER ADVERTISING. WE WILL NOT BE A PARTY TO OR IN ANY WAY BE RESPONSIBLE FOR MONITORING ANY TRANSACTION BETWEEN YOU AND THIRD-PARTY PROVIDERS OF PRODUCTS OR SERVICES.
        </p>
      </section>
    </article>
  </main>
</div>

<?php require __DIR__ . '/../includes/legal-footer.php'; ?>

