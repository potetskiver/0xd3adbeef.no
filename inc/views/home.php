<?php
defined('AERO') || exit;

$projects = [
    ['Sprinting Key', 'Minecraft-mod for eldre versjoner som gir deg en egen løpeknapp', 'https://www.curseforge.com/minecraft/mc-mods/sprinting-key', 'images/SprintingKey.png', true],
    ['BSOD',          'Spillstudioet jeg er en del av. Lightswitch kommer snart!',          'https://bsod.no',                                             'images/bsod.png',         true],
    ['Cydia Repo',    'Min egen repo for jailbreak-tweaks',             'http://cydia.0xd3adbeef.no',                                  'images/cydia.png',        false],
    ['GitHub',        'GitHub profilen min',             'https://github.com/potetskiver',                              'images/github.png',       true],
];
$games = [
    ['Snake',  'https://0xd3adbeef.no/snake',  'images/snake.png'],
    ['Tetris', 'https://0xd3adbeef.no/tetris', 'images/tetris.png'],
];
?>
<div class="panel hero">
  <a id="maintext" class="hero-text" href="https://0xd3adbeef.cloud/old" data-text="<?= e(cfg('site_name')) ?>"><?= e(cfg('site_name')) ?></a>
  <p class="hero-sub fade"><?= ($isJul ?? false) ? 'Mærry Krissmass, vælkømmin åt mej!' : 'Vælkømmin åt mej!' ?></p>
</div>

<div class="panel fade" id="prosjekter">
  <h2 class="panel-head">Mine prosjekter</h2>
  <div class="cards">
<?php foreach ($projects as [$name, $desc, $href, $img, $blank]): ?>
    <a class="card" href="<?= e($href) ?>"<?= $blank ? ' target="_blank" rel="noopener"' : '' ?>>
      <span class="card-icon"><img src="<?= e(url($img)) ?>" alt=""></span>
      <span class="card-title"><?= e($name) ?></span>
      <span class="card-desc"><?= e($desc) ?></span>
    </a>
<?php endforeach; ?>
  </div>

  <div class="rule" aria-hidden="true"></div>
</div>

<div class="panel fade">
  <h2 class="panel-head panel-head-green">Siste fra bloggen</h2>
<?php if (!$posts): ?>
  <p class="muted">Ingen innlegg enda. Kom tilbake snart!</p>
<?php endif; ?>
<?php foreach ($posts as $i => $post): ?>
<?php if ($i > 0): ?>  <div class="rule" aria-hidden="true"></div><?php endif; ?>
  <div class="post-mini">
    <h3><a href="<?= e($post->url()) ?>"><?= e($post->title) ?></a></h3>
    <div class="post-meta">📅 <?= e(no_date($post->date)) ?><?php if ($post->mood !== ''): ?> · Humør: <?= e($post->mood) ?><?php endif; ?></div>
    <div class="post-body"><?= $post->excerptHtml() ?></div>
    <a class="more" href="<?= e($post->url()) ?>">Les mer »</a>
  </div>
<?php endforeach; ?>
  <p class="right"><a class="btn btn-green" href="<?= e(url('blog/')) ?>">Alle innlegg »</a></p>
</div>
