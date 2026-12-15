<?php
defined('AERO') || exit;

/** @var Post[] $posts */
/** @var string $heading */
/** @var int $total */
/** @var int $page */
/** @var int $pages */
/** @var array $query */
/** @var string $section      'blog' eller 'writeups', se sections() */

$listUrl   = url($section . '/');
$filtered  = (bool) $query;
$showPager = $pages > 1;
$pageUrl   = fn(int $p) => url($section . '/?' . http_build_query($query + ['page' => $p]));
$newerUrl  = $page > 1 ? $pageUrl($page - 1) : null;
$olderUrl  = $page < $pages ? $pageUrl($page + 1) : null;
$pageInfo  = 'Side ' . $page . ' av ' . $pages;
$hitCount  = (string) $total;

// Innleggene. Nøkler som slutter på Html er ferdig, trygg HTML og skrives ut uten e().
$postItems = [];
foreach ($posts as $i => $post) {
    $postTags = [];
    foreach ($post->tags as $t) {
        $postTags[] = ['name' => $t, 'url' => url($section . '/?tag=' . rawurlencode($t))];
    }
    $postItems[] = [
        'title'       => $post->title,
        'url'         => $post->url(),
        'day'         => $post->date->format('j'),
        'monthShort'  => no_month_short($post->date),
        'date'        => no_date($post->date),
        'mood'        => $post->mood,
        'tags'        => $postTags,
        'excerptHtml' => $post->excerptHtml(),
        'hasMore'     => $post->hasMore(),
        'first'       => $i === 0,
    ];
}
?>
<div class="panel">
  <h2 class="panel-head"><?= e($heading) ?></h2>

<?php if ($filtered): ?>
  <p class="filter-note">
    Viser <?= e($hitCount) ?> treff. <a href="<?= e($listUrl) ?>">× Nullstill filter</a>
  </p>
<?php endif; ?>

<?php if (!$postItems): ?>
  <p class="muted">Fant ingen innlegg her. 🫧</p>
<?php endif; ?>

<?php foreach ($postItems as $post): ?>
<?php if (!$post['first']): ?>
  <div class="rule" aria-hidden="true"></div>
<?php endif; ?>
  <div class="post">
    <div class="post-date" aria-hidden="true">
      <span class="d"><?= e($post['day']) ?></span>
      <span class="m"><?= e($post['monthShort']) ?></span>
    </div>
    <div class="post-main">
      <h3><a href="<?= e($post['url']) ?>"><?= e($post['title']) ?></a></h3>
      <div class="post-meta">
        <?= e($post['date']) ?>
<?php if ($post['mood'] !== ''): ?>
        · Humør: <?= e($post['mood']) ?>
<?php endif; ?>
<?php if ($post['tags']): ?>
        · Tagger:
<?php foreach ($post['tags'] as $tag): ?>
        <a class="tag" href="<?= e($tag['url']) ?>"><?= e($tag['name']) ?></a>
<?php endforeach; ?>
<?php endif; ?>
      </div>
      <div class="post-body"><?= $post['excerptHtml'] ?></div>
<?php if ($post['hasMore']): ?>
      <a class="more" href="<?= e($post['url']) ?>">Les hele innlegget »</a>
<?php endif; ?>
    </div>
  </div>
<?php endforeach; ?>

<?php if ($showPager): ?>
  <div class="pager">
<?php if ($newerUrl): ?>
    <a class="btn btn-aqua" href="<?= e($newerUrl) ?>">« Nyere</a>
<?php endif; ?>
    <span class="pager-info"><?= e($pageInfo) ?></span>
<?php if ($olderUrl): ?>
    <a class="btn btn-aqua" href="<?= e($olderUrl) ?>">Eldre »</a>
<?php endif; ?>
  </div>
<?php endif; ?>
</div>
