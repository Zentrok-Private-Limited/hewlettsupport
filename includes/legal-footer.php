<?php
/**
 * Shared Legal Disclaimer & BW Footer
 */
?>
<div class="bw-disclaimer-section">
  <section class="bw-disclaimer" aria-label="Disclaimer">
    <h2 class="bw-disclaimer-title">Disclaimer</h2>
    <p class="bw-disclaimer-copy">
      Printer Assistance is an independent support provider operated by
      Printer Service LLC. We are not affiliated with, endorsed by,
      sponsored by, or authorized by HP, Canon, Epson, Brother, Xerox,
      Lexmark, Dell, Ricoh, Kyocera, Samsung, or any other printer
      manufacturer. All trademarks, logos, and brand names belong to their
      respective owners and are used solely for identification purposes.
    </p>
  </section>
</div>

<footer class="bw-footer" aria-label="Printer support footer" id="contact-section">
  <div class="bw-footer-info">
    <section>
      <h2 class="bw-footer-title">
        Printer Help &amp; Customer Care
      </h2>
      <p class="bw-footer-copy">
        Our team helps identify common printer issues, whether they
        involve hardware, software, connectivity, or setup. We focus on
        clear guidance and dependable assistance for users who want help
        keeping their printers running smoothly.
      </p>
    </section>

    <section>
      <h2 class="bw-footer-title">Printer Issue Diagnosis</h2>
      <p class="bw-footer-copy">
        Modern printers have many built-in features, and even small
        glitches can disrupt everyday tasks. Our team follows practical
        troubleshooting steps to review driver, print queue, scanner,
        wireless, and paper-feed issues so common printer problems can be
        addressed efficiently.
      </p>
    </section>
  </div>

  <!-- Legal Links -->
  <div class="bw-footer-links">
    <a href="/PrivacyPolicy">Privacy Policy</a>
    <a href="/RefundPolicy">Refund &amp; Return Policy</a>
    <a href="/TermsofUse">Terms of Use</a>
    <a href="/Disclaimer">Disclaimer</a>
  </div>

  <div class="bw-footer-bar">
    <p class="bw-footer-bar-inner">
      <span>Printer Expert</span>
      <span class="bw-footer-divider">|</span>
      <span>All Rights Reserved</span>
      <span class="bw-footer-divider">|</span>
      <button
        type="button"
        class="bw-footer-bar-link"
        onclick="if(typeof scrollToTroubleshooting === 'function'){scrollToTroubleshooting();}else{window.location.href='/#troubleshooting-checklist';}"
      >
        Need Help Finding the Right Driver?
      </button>
      <span class="bw-footer-divider">|</span>
      <a href="/contact" class="bw-footer-bar-link">
        Contact us for assistance
      </a>
    </p>
  </div>
</footer>
<!-- Initialize Lucide Icons -->
<script>
  if (window.lucide) {
    window.lucide.createIcons();
  }
</script>
</body>
</html>
