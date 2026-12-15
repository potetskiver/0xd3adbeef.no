<?php
defined('AERO') || exit;

$homeUrl  = url('/');
$blogUrl  = url('blog/');
$writeupsUrl = url('writeups/');
$email    = cfg('email');
$siteName = cfg('site_name');
$author   = cfg('author');
$year     = date('Y');
$digits   = str_split(counter_digits());
?>
  <div id="footer">
    <div class="topnav">
      <a href="<?= e($homeUrl) ?>">HJEM</a> |
      <a href="<?= e($blogUrl) ?>">BLOGG</a> |
      <a href="<?= e($writeupsUrl) ?>">WRITEUPS</a> |
      <a href="<?= e($homeUrl) ?>#prosjekter">PROSJEKTER</a> |
      <a href="mailto:<?= e($email) ?>">KONTAKT</a>
    </div>
    <div class="rule" aria-hidden="true"></div>
    <div class="footer-flex">
      <div>
        <p><a href="mailto:<?= e($email) ?>">© <?= e($year) ?> <?= e($siteName) ?></a> · Made with ❤️ by <?= e($author) ?></p>
      </div>
      <div class="counter" title="Antall besøkende">
        <span class="counter-label">Besøkende:</span>
        <span class="counter-digits">
<?php foreach ($digits as $d): ?>
          <i><?= e($d) ?></i>
<?php endforeach; ?>
        </span>
      </div>
    </div>
  </div>

</div><!-- /#wrap -->
</body>
</html>
