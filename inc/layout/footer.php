<?php
defined('AERO') || exit;
?>
  <div id="footer">
    <div class="topnav">
      <a href="<?= e(url('/')) ?>">HJEM</a> |
      <a href="<?= e(url('blog/')) ?>">BLOGG</a> |
      <a href="<?= e(url('/')) ?>#prosjekter">PROSJEKTER</a> |
      <a href="mailto:<?= e(cfg('email')) ?>">KONTAKT</a>
    </div>
    <div class="rule" aria-hidden="true"></div>
    <div class="footer-flex">
      <div>
        <p><a href="mailto:<?= e(cfg('email')) ?>">© <?= date('Y') ?> <?= e(cfg('site_name')) ?></a> · Made with ❤️ by <?= e(cfg('author')) ?></p>
      </div>
      <div class="counter" title="Antall besøkende">
        <span class="counter-label">Besøkende:</span>
        <span class="counter-digits"><?php foreach (str_split(counter_digits()) as $d): ?><i><?= e($d) ?></i><?php endforeach; ?></span>
      </div>
    </div>
  </div>

</div><!-- /#wrap -->
</body>
</html>
