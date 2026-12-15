<?php
defined('AERO') || exit;
/** Forsiden. Får: $writeups og $posts (de tre nyeste av hver), $isJul (fra header.php). Prosjektene står i sidebar-right.php. */

$games = [
    ['Snake',  'https://0xd3adbeef.no/snake',  'images/snake.png'],
    ['Tetris', 'https://0xd3adbeef.no/tetris', 'images/tetris.png'],
];

$siteName = cfg('site_name');
$heroSub  = ($isJul ?? false) ? 'Mærry Krissmass, vælkømmin åt mej!' : 'Vælkømmin åt mej!';
$writeupsUrl = url('writeups/');
$blogUrl     = url('blog/');

// Writeups. Nøkler som slutter på Html er ferdig, trygg HTML og skrives ut uten e().
$writeupItems = [];
foreach ($writeups as $i => $post) {
    $writeupItems[] = [
        'title'       => $post->title,
        'url'         => $post->url(),
        'date'        => no_date($post->date),
        'mood'        => $post->mood,
        'excerptHtml' => $post->excerptHtml(),
        'first'       => $i === 0,
    ];
}

// Blogginnleggene, samme oppsett som writeupene.
$postItems = [];
foreach ($posts as $i => $post) {
    $postItems[] = [
        'title'       => $post->title,
        'url'         => $post->url(),
        'date'        => no_date($post->date),
        'mood'        => $post->mood,
        'excerptHtml' => $post->excerptHtml(),
        'first'       => $i === 0,
    ];
}
?>
<div class="panel hero">
  <a id="maintext" class="hero-text" href="https://0xd3adbeef.cloud/old" data-text="<?= e($siteName) ?>"><?= e($siteName) ?></a>
  <p class="hero-sub fade"><?= e($heroSub) ?></p>
</div>

<div class="panel fade">
  <h2 class="panel-head panel-head-green">Siste writeups</h2>
<?php if (!$writeupItems): ?>
  <p class="muted">Ingen writeups enda. Kom tilbake snart!</p>
<?php endif; ?>
<?php foreach ($writeupItems as $post): ?>
<?php if (!$post['first']): ?>
  <div class="rule" aria-hidden="true"></div>
<?php endif; ?>
  <div class="post-mini">
    <h3><a href="<?= e($post['url']) ?>"><?= e($post['title']) ?></a></h3>
    <div class="post-meta">
      📅 <?= e($post['date']) ?>
<?php if ($post['mood'] !== ''): ?>
      · Humør: <?= e($post['mood']) ?>
<?php endif; ?>
    </div>
    <div class="post-body"><?= $post['excerptHtml'] ?></div>
    <a class="more" href="<?= e($post['url']) ?>">Les mer »</a>
  </div>
<?php endforeach; ?>
  <p class="right"><a class="btn btn-green" href="<?= e($writeupsUrl) ?>">Alle writeups »</a></p>
</div>

<div class="panel fade">
  <h2 class="panel-head">Siste fra bloggen</h2>
<?php if (!$postItems): ?>
  <p class="muted">Ingen innlegg enda. Kom tilbake snart!</p>
<?php endif; ?>
<?php foreach ($postItems as $post): ?>
<?php if (!$post['first']): ?>
  <div class="rule" aria-hidden="true"></div>
<?php endif; ?>
  <div class="post-mini">
    <h3><a href="<?= e($post['url']) ?>"><?= e($post['title']) ?></a></h3>
    <div class="post-meta">
      📅 <?= e($post['date']) ?>
<?php if ($post['mood'] !== ''): ?>
      · Humør: <?= e($post['mood']) ?>
<?php endif; ?>
    </div>
    <div class="post-body"><?= $post['excerptHtml'] ?></div>
    <a class="more" href="<?= e($post['url']) ?>">Les mer »</a>
  </div>
<?php endforeach; ?>
  <p class="right"><a class="btn btn-aqua" href="<?= e($blogUrl) ?>">Alle innlegg »</a></p>
</div>
