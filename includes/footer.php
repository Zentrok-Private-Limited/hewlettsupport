<?php
/**
 * Shared Dark Footer (HP & Category pages)
 */
?>
<footer class="w-full bg-black border-t border-gray-800 py-8">
  <div class="max-w-[1400px] mx-auto px-6 md:px-10 flex flex-col md:flex-row items-center justify-between gap-6">
    <div class="flex items-center gap-6">
      <img src="/hp.png" alt="HP Support" class="h-6 w-auto opacity-80">
      <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest border-l border-gray-800 pl-6 hidden md:block">
        © <?= date('Y') ?> HP Official Support
      </p>
    </div>

    <div class="flex flex-wrap justify-center items-center gap-x-8 gap-y-2">
      <a href="/hp/software-drivers" class="text-[12px] font-bold text-gray-300 hover:text-white transition-all uppercase tracking-wider">Software &amp; Drivers</a>
      <a href="/hp/printer-support" class="text-[12px] font-bold text-gray-300 hover:text-white transition-all uppercase tracking-wider">Printer Support</a>
      <a href="/hp/computer-support" class="text-[12px] font-bold text-gray-300 hover:text-white transition-all uppercase tracking-wider">Computer Support</a>
      <button
        type="button"
        onclick="if(window.jivo_api){window.jivo_api.open();}"
        class="text-[12px] font-bold text-[#007DBD] hover:opacity-80 uppercase tracking-wider cursor-pointer bg-transparent"
      >
        Live Chat
      </button>
    </div>
  </div>
</footer>
<!-- Initialize Lucide Icons -->
<script>
  if (window.lucide) {
    window.lucide.createIcons();
  }
</script>
<script src="/js/search.js"></script>
</body>
</html>
