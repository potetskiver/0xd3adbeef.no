<?php
defined('AERO') || exit;

/** @var Post[] $posts */
/** @var string $heading */
/** @var int $page */
/** @var int $pages */
/** @var array $query */

$pageUrl = fn(int $p) => url('blog/?' . http_build_query($query + ['page' => $p]));
?>
<div class="panel">
  <h2 class="panel-head"><?= e($heading) ?></h2>

<?php if ($query): ?>
  <p class="filter-note">
    Viser <?= $total ?> treff. <a href="<?= e(url('blog/')) ?>">× Nullstill filter</a>
  </p>
<?php endif; ?>

<?php if (!$posts): ?>
  <p class="muted">Fant ingen innlegg her. 🫧</p>
<?php endif; ?>

<?php foreach ($posts as $i => $post): ?>
<?php if ($i > 0): ?>  <div class="rule" aria-hidden="true"></div><?php endif; ?>
  <div class="post">
    <div class="post-date" aria-hidden="true">
      <span class="d"><?= $post->date->format('j') ?></span>
      <span class="m"><?= e(no_month_short($post->date)) ?></span>
    </div>
    <div class="post-main">
      <h3><a href="<?= e($post->url()) ?>"><?= e($post->title) ?></a></h3>
      <div class="post-meta">
        <?= e(no_date($post->date)) ?>
<?php if ($post->mood !== ''): ?>        · Humør: <?= e($post->mood) ?><?php endif; ?>
<?php if ($post->tags): ?>
        · Tagger:
<?php foreach ($post->tags as $t): ?>
        <a class="tag" href="<?= e(url('blog/?tag=' . rawurlencode($t))) ?>"><?= e($t) ?></a>
<?php endforeach; ?>
<?php endif; ?>
      </div>
      <div class="post-body"><?= $post->excerptHtml() ?></div>
<?php if ($post->hasMore()): ?>
      <a class="more" href="<?= e($post->url()) ?>">Les hele innlegget »</a>
<?php endif; ?>
    </div>
  </div>
<?php endforeach; ?>

<?php if ($pages > 1): ?>
  <div class="pager">
<?php if ($page > 1): ?>
    <a class="btn btn-aqua" href="<?= e($pageUrl($page - 1)) ?>">« Nyere</a>
<?php endif; ?>
    <span class="pager-info">Side <?= $page ?> av <?= $pages ?></span>
<?php if ($page < $pages): ?>
    <a class="btn btn-aqua" href="<?= e($pageUrl($page + 1)) ?>">Eldre »</a>
<?php endif; ?>
  </div>
<?php endif; ?>
</div>
