<?php
defined('AERO') || exit;

/** @var Post $post */
/** @var ?Post $newer */
/** @var ?Post $older */
/** @var string $section      'blog' eller 'writeups', se sections() */
/** @var string $sectionName  'Blogg' eller 'Writeups' */

$homeUrl  = url('/');
$listUrl  = url($section . '/');
$date     = no_date($post->date);
$time     = $post->date->format('H:i');
$bodyHtml = $post->html(); // ferdig, trygg HTML fra markdown, skrives ut uten e()

$postTags = [];
foreach ($post->tags as $t) {
    $postTags[] = ['name' => $t, 'url' => url($section . '/?tag=' . rawurlencode($t))];
}

$olderUrl   = $older ? $older->url() : null;
$olderTitle = $older ? $older->title : '';
$newerUrl   = $newer ? $newer->url() : null;
$newerTitle = $newer ? $newer->title : '';
?>
<div class="panel">
  <p class="crumbs"><a href="<?= e($homeUrl) ?>">Hjem</a> » <a href="<?= e($listUrl) ?>"><?= e($sectionName) ?></a> » <?= e($post->title) ?></p>

  <div class="post post-full">
    <h1 class="post-title"><?= e($post->title) ?></h1>
    <div class="post-meta">
      📅 <?= e($date) ?> kl. <?= e($time) ?>
<?php if ($post->mood !== ''): ?>
      · Humør: <?= e($post->mood) ?>
<?php endif; ?>
    </div>
    <div class="post-body"><?= $bodyHtml ?></div>
<?php if ($postTags): ?>
    <div class="post-tags">Tagger:
<?php foreach ($postTags as $tag): ?>
      <a class="tag" href="<?= e($tag['url']) ?>"><?= e($tag['name']) ?></a>
<?php endforeach; ?>
    </div>
<?php endif; ?>
  </div>

  <div class="rule" aria-hidden="true"></div>

  <div class="pager">
<?php if ($olderUrl): ?>
    <a class="btn btn-aqua" href="<?= e($olderUrl) ?>" title="<?= e($olderTitle) ?>">« Forrige</a>
<?php endif; ?>
    <a class="btn btn-green" href="<?= e($listUrl) ?>">Alle innlegg</a>
<?php if ($newerUrl): ?>
    <a class="btn btn-aqua" href="<?= e($newerUrl) ?>" title="<?= e($newerTitle) ?>">Neste »</a>
<?php endif; ?>
  </div>
</div>
