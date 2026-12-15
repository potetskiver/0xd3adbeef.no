<?php
defined('AERO') || exit;

$months = ['januar', 'februar', 'mars', 'april', 'mai', 'juni', 'juli',
    'august', 'september', 'oktober', 'november', 'desember'];
$archive = array_slice(archive_months(), 0, 8, true);
$tags = array_slice(all_tags(), 0, 15, true);
?>
    </div><!-- /#main -->

    <div id="sidebar">

      <div class="box">
        <h3 class="box-head">Om meg</h3>
        <div class="box-body">
          <p>Hei! Jeg er <b><?= e(cfg('author')) ?></b>, og står bak
          <a href="https://www.curseforge.com/minecraft/mc-mods/sprinting-key" target="_blank" rel="noopener">Sprinting Key</a>,
          <a href="https://bsod.no" target="_blank" rel="noopener">BSOD.no</a> og en
          <a href="http://cydia.0xd3adbeef.no">Cydia-repo</a>.</p>
          <p>Her skriver jeg om det jeg roter med.</p>
        </div>
      </div>

      <div class="window">
        <div class="window-bar">
          <span>matrix.exe</span>
          <span class="window-btns" aria-hidden="true"><i></i><i></i><i class="x"></i></span>
        </div>
        <canvas id="matrix" width="168" height="110" aria-hidden="true"></canvas>
      </div>

<?php if ($archive): ?>
      <div class="box box-green">
        <h3 class="box-head">Bloggarkiv</h3>
        <div class="box-body">
          <ul class="arrows">
<?php foreach ($archive as $ym => $count):
    [$y, $m] = explode('-', $ym); ?>
            <li><a href="<?= e(url('blog/?m=' . $ym)) ?>"><?= e(ucfirst($months[(int) $m - 1]) . ' ' . $y) ?></a> <span class="muted">(<?= $count ?>)</span></li>
<?php endforeach; ?>
          </ul>
        </div>
      </div>
<?php endif; ?>

<?php if ($tags): ?>
      <div class="box">
        <h3 class="box-head">Tagger</h3>
        <div class="box-body tagcloud">
<?php $max = max($tags);
foreach ($tags as $tag => $count):
    $size = 0.8 + 0.7 * ($count / $max); ?>
          <a href="<?= e(url('blog/?tag=' . rawurlencode($tag))) ?>" style="font-size:<?= number_format($size, 2, '.', '') ?>em"><?= e($tag) ?></a>
<?php endforeach; ?>
        </div>
      </div>
<?php endif; ?>

      <div class="box box-orange">
        <h3 class="box-head">Støtt siden!</h3>
        <div class="box-body center">
          <a href="https://buymeacoffee.com/0xd3adbeef" target="_blank" rel="noopener" class="coffee">
            <img src="<?= e(url('images/buymeacoffee.png')) ?>" alt="">
            <span>Buy me a coffee!</span>
          </a>
        </div>
      </div>

      <div class="box">
        <h3 class="box-head">Psst...</h3>
        <div class="box-body small">
          Denne siden har hemmeligheter. Prøv å <i>skrive</i> noe på tastaturet.
          Eller kanskje en viss kode fra 1986... ↑↑↓↓
        </div>
      </div>

      <div class="badges">
        <a href="<?= e(url('blog/rss.php')) ?>" class="badge"><b>RSS</b><span class="b-orange">FEED</span></a>
        <span class="badge"><b>PHP</b><span class="b-blue"><?= PHP_MAJOR_VERSION ?>.X</span></span>
        <span class="badge"><b>WEB</b><span class="b-green">2.0</span></span>
        <?php if ($isJul): ?>
        <span class="badge"><b>JUL</b><span class="b-red">ON</span></span>
<?php else: ?>
        <span class="badge"><b>AERO</b><span class="b-aqua">ON</span></span>
<?php endif; ?>
        <span class="badge"><b>NO</b><span class="b-red">IE6</span></span>
      </div>

    </div><!-- /#sidebar -->
  </div><!-- /#cols -->

  <div id="footer">
    <div class="topnav">
      <a href="<?= e(url('/')) ?>">HJEM</a> |
      <a href="<?= e(url('blog/')) ?>">BLOGG</a> |
      <a href="<?= e(url('/')) ?>#prosjekter">PROSJEKTER</a> |
      <a href="<?= e(url('blog/rss.php')) ?>">RSS</a> |
      <a href="mailto:<?= e(cfg('email')) ?>">KONTAKT</a>
    </div>
    <div class="rule" aria-hidden="true"></div>
    <div class="footer-flex">
      <div>
        <p><a href="mailto:<?= e(cfg('email')) ?>">© <?= date('Y') ?> <?= e(cfg('site_name')) ?></a> · Made with ❤️ by <?= e(cfg('author')) ?></p>
        <p class="muted small">Siden vises best i 1024×768 med Aero slått på. Alle varemerker tilhører sine respektive eiere.</p>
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
