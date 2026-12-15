<?php
defined('AERO') || exit;

/** @var Post $post */
/** @var ?Post $newer */
/** @var ?Post $older */
?>
<div class="panel">
  <p class="crumbs"><a href="<?= e(url('/')) ?>">Hjem</a> » <a href="<?= e(url('blog/')) ?>">Blogg</a> » <?= e($post->title) ?></p>

  <div class="post post-full">
    <h1 class="post-title"><?= e($post->title) ?></h1>
    <div class="post-meta">
      📅 <?= e(no_date($post->date)) ?> kl. <?= $post->date->format('H:i') ?>
<?php if ($post->mood !== ''): ?>      · Humør: <?= e($post->mood) ?><?php endif; ?>
    </div>
    <div class="post-body"><?= $post->html() ?></div>
<?php if ($post->tags): ?>
    <div class="post-tags">Tagger:
<?php foreach ($post->tags as $t): ?>
      <a class="tag" href="<?= e(url('blog/?tag=' . rawurlencode($t))) ?>"><?= e($t) ?></a>
<?php endforeach; ?>
    </div>
<?php endif; ?>
  </div>

  <div class="rule" aria-hidden="true"></div>

  <div class="pager">
<?php if ($older): ?>
    <a class="btn btn-aqua" href="<?= e($older->url()) ?>" title="<?= e($older->title) ?>">« Forrige</a>
<?php endif; ?>
    <a class="btn btn-green" href="<?= e(url('blog/')) ?>">Alle innlegg</a>
<?php if ($newer): ?>
    <a class="btn btn-aqua" href="<?= e($newer->url()) ?>" title="<?= e($newer->title) ?>">Neste »</a>
<?php endif; ?>
  </div>
</div>
