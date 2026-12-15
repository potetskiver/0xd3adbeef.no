<?php
defined('AERO') || exit;

// Telleren setter cookie, så den må kjøre før noe output.
visitor_count();

$title  = $title ?? '';
$active = $active ?? '';
$q      = $_GET['q'] ?? '';
$q      = is_string($q) ? $q : '';
$latest = all_posts()[0] ?? null;

$jul    = cfg('christmas');
$isJul  = $jul === 'auto'
    ? ((int) date('n') === 12 || ((int) date('n') === 1 && (int) date('j') <= 6))
    : (bool) $jul;

$tabs = [
    'home' => ['Hjem',          url('/'),                                                    '⌂', null],
    'blog' => ['Blogg',         url('blog/'),                                                '✎', null],
    'sk'   => ['Sprinting Key', 'https://www.curseforge.com/minecraft/mc-mods/sprinting-key', null, 'images/SprintingKey.png'],
    'bsod' => ['BSOD',          'https://bsod.no',                                           null, 'images/bsod.png'],
    'cyd'  => ['Cydia',         'http://cydia.0xd3adbeef.no',                                null, 'images/cydia.png'],
    'gh'   => ['GitHub',        'https://github.com/potetskiver',                            null, 'images/github.png'],
];
?>
<!DOCTYPE html>
<html lang="no" class="no-js">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="author" content="0xd3adbeef">
  <meta name="keywords" content="0xd3adbeef, blogg, snake, cydia, minecraft, forge, maven">
  <meta name="description" content="<?= e($description ?? '0xd3adbeef - ' . cfg('tagline')) ?>">
  <title><?= e(cfg('site_name')) ?><?= $title !== '' ? ' :: ' . e($title) : '' ?></title>
  <link rel="icon" href="<?= e(url('favicon.ico')) ?>">
  <link rel="stylesheet" href="<?= e(url('assets/css/aero.css')) ?>?v=1">
  <link rel="alternate" type="application/rss+xml" title="<?= e(cfg('site_name')) ?> RSS" href="<?= e(url('blog/rss.php')) ?>">
  <script>document.documentElement.className = 'js';</script>
  <script src="<?= e(url('assets/js/aero.js')) ?>" defer></script>
<?php if ($isJul): ?>
  <!-- JULETEMA (styres av 'christmas' i inc/config.php) -->
  <script src="<?= e(url('assets/js/christmas.js')) ?>" defer></script>
<?php endif; ?>
</head>
<body data-base="<?= e(url('/')) ?>"<?= $isJul ? ' class="jul"' : '' ?>>

<div id="wrap">

  <div id="header">
    <div class="swoosh" aria-hidden="true"></div>
    <a href="<?= e(url('/')) ?>" class="logo">
      <span class="orb" aria-hidden="true"></span>
      <span class="logo-text"><?= e(cfg('site_name')) ?></span>
      <span class="logo-sub"><?= e(cfg('tagline')) ?></span>
    </a>
<?php if ($isJul): ?>
    <span class="beta" aria-hidden="true">God<br>jul!</span>
<?php else: ?>
    <span class="beta" aria-hidden="true">v2.0<br><small>beta</small></span>
<?php endif; ?>

    <div class="header-right">
      <form class="search" action="<?= e(url('blog/')) ?>" method="get" role="search">
        <input type="search" name="q" value="<?= e($q) ?>" placeholder="Søk i bloggen..." aria-label="Søk i bloggen">
        <button type="submit" class="btn btn-aqua">Søk</button>
      </form>
      <div class="topnav">
        <a href="<?= e(url('/')) ?>">HJEM</a> |
        <a href="<?= e(url('blog/')) ?>">BLOGG</a> |
        <a href="<?= e(url('/')) ?>#prosjekter">PROSJEKTER</a> |
        <a href="<?= e(url('blog/rss.php')) ?>">RSS</a> |
        <a href="mailto:<?= e(cfg('email')) ?>">KONTAKT</a>
      </div>
    </div>
<?php if ($isJul): ?>
    <div class="lights" aria-hidden="true"><?= str_repeat('<i></i>', 26) ?></div>
<?php endif; ?>
  </div>

  <ul id="tabs">
<?php foreach ($tabs as $key => [$label, $href, $glyph, $icon]):
    $ext = str_starts_with($href, 'http');
    $target = $ext && $key !== 'cyd' ? ' target="_blank" rel="noopener"' : ''; ?>
    <li<?= $key === $active ? ' class="active"' : '' ?>><a href="<?= e($href) ?>"<?= $target ?>><?php if ($icon): ?><img src="<?= e(url($icon)) ?>" alt=""><?php else: ?><span class="glyph"><?= $glyph ?></span><?php endif; ?><?= e($label) ?></a></li>
<?php endforeach; ?>
  </ul>

  <div id="ticker">
    <span class="ticker-label"><?= $isJul ? 'GOD JUL!' : 'NYTT!' ?></span>
    <div class="ticker-track">
      <div class="ticker-text">
<?php if ($latest): ?>
        ★ Siste blogginnlegg: <a href="<?= e($latest->url()) ?>"><?= e($latest->title) ?></a> (<?= e(no_date($latest->date)) ?>)
<?php endif; ?>
        ★ Velkommen til <?= e(cfg('site_name')) ?> v2.0!
        ★ Nå med 100% mer blank glass<?= $isJul ? ' og julepynt' : '' ?>
        ★ Abonner på RSS-feeden for å aldri gå glipp av et innlegg
        ★ Optimalisert for 1024×768
<?php if ($isJul): ?>
        ★ God jul &amp; godt nyttår! 🎄
<?php endif; ?>
      </div>
    </div>
  </div>

  <div id="cols">
    <div id="main">
