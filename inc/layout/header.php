<?php
defined('AERO') || exit;

// Telleren setter cookie, så den må kjøre før noe output.
visitor_count();

$title  = $title ?? '';
$active = $active ?? '';
$q      = $_GET['q'] ?? '';
$q      = is_string($q) ? $q : '';
$latest = all_posts('blog')[0] ?? null;
$latest_writeup = all_posts('writeups')[0] ?? null;

$jul    = cfg('christmas');
$isJul  = $jul === 'auto'
    ? ((int) date('n') === 12 || ((int) date('n') === 1 && (int) date('j') <= 6))
    : (bool) $jul;

// Tekst og lenker som brukes i HTML-en under.
$siteName    = cfg('site_name');
$tagline     = cfg('tagline');
$email       = cfg('email');
$pageTitle   = $title !== '' ? $siteName . ' :: ' . $title : $siteName;
$metaDesc    = $description ?? '0xd3adbeef - ' . $tagline;
$homeUrl     = url('/');
$blogUrl     = url('blog/');
$writeupsUrl = url('writeups/');
$faviconUrl  = url('favicon.ico');
// Øk $assetVersion når CSS eller JS endres, så nettleseren henter filene på nytt.
$assetVersion = 18;
$aeroJsUrl   = url('assets/js/aero.js') . '?v=' . $assetVersion;
$julJsUrl    = url('assets/js/christmas.js') . '?v=' . $assetVersion;
$bodyClass   = $isJul ? 'jul' : '';
$lightCount  = 40; // julelys langs bunnen av headeren
$tickerLabel = $isJul ? 'GOD JUL!' : 'NYTT!';
$glassText   = $isJul ? 'Nå med 100% mer blank glass og julepynt' : 'Nå med 100% mer blank glass';

if ($latest) {
    $latestUrl  = $latest->url();
    $latestDate = no_date($latest->date);
}

if ($latest_writeup) {
    $latestWriteup_Url  = $latest_writeup->url();
    $latestWriteup_Date = no_date($latest_writeup->date);
}
// Stilark, i denne rekkefølgen.
$css = ['base', 'header', 'home', 'blog', 'sidebar', '404'];
if ($isJul) {
    $css[] = 'christmas';
}
$cssUrls = [];
foreach ($css as $f) {
    $cssUrls[] = url('assets/css/' . $f . '.css') . '?v=' . $assetVersion;
}

// Fanene: nøkkel => [tekst, lenke, tegn, ikon]. Nøkkelen matches mot $active.
$tabs = [
    'home' => ['Hjem',          url('/'),                                                    '⌂', null],
    'blog' => ['Blogg',         url('blog/'),                                                '✎', null],
    'writeups' => ['Writeups',  url('writeups/'),                                            '⚑', null],
    'mf'   => ['MinFangst',     'https://minfangst.no',                                      null, 'images/minfangst.png'],
    'sk'   => ['Sprinting Key', 'https://www.curseforge.com/minecraft/mc-mods/sprinting-key', null, 'images/SprintingKey.png'],
    'bsod' => ['BSOD',          'https://bsod.no',                                           null, 'images/bsod.png'],
    'cyd'  => ['Cydia',         'http://cydia.0xd3adbeef.no',                                null, 'images/cydia.png'],
    'gh'   => ['GitHub',        'https://github.com/potetskiver',                            null, 'images/github.png'],
];
$tabItems = [];
foreach ($tabs as $key => [$label, $href, $glyph, $icon]) {
    $tabItems[] = [
        'label'   => $label,
        'href'    => $href,
        'glyph'   => $glyph,
        'icon'    => $icon ? url($icon) : null,
        'class'   => $key === $active ? 'active' : '',
        // Eksterne lenker åpnes i ny fane, unntatt Cydia.
        'newTab'  => str_starts_with($href, 'http') && $key !== 'cyd',
    ];
}
?>
<!DOCTYPE html>
<html lang="no" class="no-js">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Alltid lyst tema: hindrer at telefonens mørk modus mørklegger siden automatisk -->
  <meta name="color-scheme" content="light only">
  <meta name="author" content="0xd3adbeef">
  <meta name="keywords" content="0xd3adbeef, blogg, cydia, minecraft">
  <meta name="description" content="<?= e($metaDesc) ?>">
  <title><?= e($pageTitle) ?></title>
  <link rel="icon" href="<?= e($faviconUrl) ?>">
<?php foreach ($cssUrls as $cssUrl): ?>
  <link rel="stylesheet" href="<?= e($cssUrl) ?>">
<?php endforeach; ?>
  <script>document.documentElement.className = 'js';</script>
  <script src="<?= e($aeroJsUrl) ?>" defer></script>
<?php if ($isJul): ?>
  <!-- JULETEMA (styres av 'christmas' i inc/config.php) -->
  <script src="<?= e($julJsUrl) ?>" defer></script>
<?php endif; ?>
</head>
<body data-base="<?= e($homeUrl) ?>" class="<?= e($bodyClass) ?>">

<div id="wrap">

  <div id="header">
    <a href="<?= e($homeUrl) ?>" class="logo">
      <span class="logo-text"><?= e($siteName) ?></span>
      <span class="logo-sub"><?= e($tagline) ?></span>
    </a>
<?php if ($isJul): ?>
    <span class="beta" aria-hidden="true">God<br>jul!</span>
<?php else: ?>
    <span class="beta" aria-hidden="true">v2.0<br><small>beta</small></span>
<?php endif; ?>

    <div class="header-right">
      <form class="search" action="<?= e($blogUrl) ?>" method="get" role="search">
        <input type="search" name="q" value="<?= e($q) ?>" placeholder="Søk i bloggen..." aria-label="Søk i bloggen">
        <button type="submit" class="btn btn-aqua">Søk</button>
      </form>
      <div class="topnav">
        <a href="<?= e($homeUrl) ?>">HJEM</a> |
        <a href="<?= e($blogUrl) ?>">BLOGG</a> |
        <a href="<?= e($writeupsUrl) ?>">WRITEUPS</a> |
        <a href="<?= e($homeUrl) ?>#prosjekter">PROSJEKTER</a> |
        <a href="mailto:<?= e($email) ?>">KONTAKT</a>
      </div>
    </div>
<?php if ($isJul): ?>
    <div class="lights" style="--n: <?= e((string) $lightCount) ?>" aria-hidden="true">
<?php for ($i = 0; $i < $lightCount; $i++): ?>
      <i></i>
<?php endfor; ?>
    </div>
<?php endif; ?>
  </div>

  <ul id="tabs">
<?php foreach ($tabItems as $tab): ?>
    <li class="<?= e($tab['class']) ?>">
<?php if ($tab['newTab']): ?>
      <a href="<?= e($tab['href']) ?>" target="_blank" rel="noopener">
<?php else: ?>
      <a href="<?= e($tab['href']) ?>">
<?php endif; ?>
<?php if ($tab['icon']): ?>
        <img src="<?= e($tab['icon']) ?>" alt="">
<?php else: ?>
        <span class="glyph"><?= e($tab['glyph']) ?></span>
<?php endif; ?>
        <?= e($tab['label']) ?>
      </a>
    </li>
<?php endforeach; ?>
  </ul>

  <div id="ticker">
    <span class="ticker-label"><?= e($tickerLabel) ?></span>
    <div class="ticker-track">
      <div class="ticker-text">
<?php if ($latest): ?>
        ★ Siste blogginnlegg: <a href="<?= e($latestUrl) ?>"><?= e($latest->title) ?></a> (<?= e($latestDate) ?>)
<?php endif; ?>
<?php if ($latest_writeup): ?>
        ★ Siste blogginnlegg: <a href="<?= e($latestWriteup_Url) ?>"><?= e($latest_writeup->title) ?></a> (<?= e($latestWriteup_Date) ?>)
<?php endif; ?>
        ★ Velkommen til <?= e($siteName) ?> v2.0!
        ★ <?= e($glassText) ?>
<?php if ($isJul): ?>
        ★ God jul &amp; godt nyttår!
<?php endif; ?>
      </div>
    </div>
  </div>
