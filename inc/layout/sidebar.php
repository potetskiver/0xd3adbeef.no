<?php
defined('AERO') || exit;

$author    = cfg('author');
$coffeeImg = url('images/buymeacoffee.png');
?>
    <div id="sidebar">

      <div class="box">
        <h3 class="box-head">Om meg</h3>
        <div class="box-body">
          <p>Hei! Jeg er <b><?= e($author) ?></b>, og står bak blant annet
          <a href="https://www.curseforge.com/minecraft/mc-mods/sprinting-key" target="_blank" rel="noopener">Sprinting Key</a>,
          <a href="https://bsod.no" target="_blank" rel="noopener">BSOD.no</a>
          <p>Her skriver jeg om det jeg roter med.</p>
        </div>
      </div>

      <div class="window">
        <div class="window-bar">
          <span class="window-title">matrix.exe</span>
          <span class="window-btns" aria-hidden="true"><i class="min"></i><i class="max"></i><i class="x"></i></span>
        </div>
        <canvas id="matrix" width="168" height="110" aria-hidden="true"></canvas>
      </div>

      <div class="box box-orange">
        <h3 class="box-head">Støtt siden!</h3>
        <div class="box-body center">
          <a href="https://buymeacoffee.com/0xd3adbeef" target="_blank" rel="noopener" class="coffee">
            <img src="<?= e($coffeeImg) ?>" alt="">
            <span>Buy me a coffee!</span>
          </a>
        </div>
      </div>

      <div class="box">
        <h3 class="box-head">Psst...</h3>
        <div class="box-body small">
          Denne siden har hemmeligheter. Prøv å <i>skrive</i> noe på tastaturet
        </div>
      </div>

      <div class="box">
        <h3 class="box-head">Sjekk ut!</h3>
        <div class="box-body small">
          <ul class="arrows">
            <li><a href="https://sakerhetssm.se" target="_blank" rel="noopener">SäkerhetsSM</a></li>
            <li><a href="https://minfangst.no" target="_blank" rel="noopener">MinFangst</a></li>
            <li><a href="https://minfangst.se" target="_blank" rel="noopener">MinFångst</a></li>
          </ul>
        </div>
      </div>

    </div><!-- /#sidebar -->
