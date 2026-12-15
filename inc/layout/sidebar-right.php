<?php
defined('AERO') || exit;
/** Høyre sidebar: prosjektene, bloggarkivet og taggene. */

$months = ['januar', 'februar', 'mars', 'april', 'mai', 'juni', 'juli',
    'august', 'september', 'oktober', 'november', 'desember'];
// Prosjektkortene: [navn, beskrivelse, lenke, ikon, åpne i ny fane]
$projectList = [
    ['MinFangst',     'Fiskeapp med kart, fiskeprognose og fangstlogg',                  'https://minfangst.no',                                        'images/minfangst.png',    true],
    ['Sprinting Key', 'Minecraft-mod for eldre versjoner som gir deg en egen løpeknapp', 'https://www.curseforge.com/minecraft/mc-mods/sprinting-key', 'images/SprintingKey.png', true],
    ['BSOD',          'Spillstudioet jeg er en del av. Lightswitch kommer snart!',          'https://bsod.no',                                             'images/bsod.png',         true],
    ['Cydia Repo',    'Min egen repo for jailbreak-tweaks',             'http://cydia.0xd3adbeef.no',                                  'images/cydia.png',        false],
    ['GitHub',        'GitHub profilen min',             'https://github.com/potetskiver',                              'images/github.png',       true],
];
$projects = [];
foreach ($projectList as [$name, $desc, $href, $img, $newTab]) {
    $projects[] = [
        'name'   => $name,
        'desc'   => $desc,
        'href'   => $href,
        'icon'   => url($img),
        'newTab' => $newTab,
    ];
}

// Bloggarkiv: de 8 nyeste månedene, f.eks. «Desember 2026 (3)».
$archive = [];
foreach (array_slice(archive_months('blog'), 0, 8, true) as $ym => $count) {
    [$y, $m] = explode('-', $ym);
    $archive[] = [
        'label' => ucfirst($months[(int) $m - 1]) . ' ' . $y,
        'url'   => url('blog/?m=' . $ym),
        'count' => (string) $count,
    ];
}

// Tagger: de 15 mest brukte. Mest brukt blir størst (0.8em til 1.5em).
$tagCounts = array_slice(all_tags('blog'), 0, 15, true);
$tags = [];
if ($tagCounts) {
    $max = max($tagCounts);
    foreach ($tagCounts as $tag => $count) {
        $tags[] = [
            'name' => $tag,
            'url'  => url('blog/?tag=' . rawurlencode($tag)),
            'size' => number_format(0.8 + 0.7 * ($count / $max), 2, '.', ''),
        ];
    }
}
?>
    <div id="sidebar-right">

      <div class="box" id="prosjekter">
        <h3 class="box-head">Mine prosjekter</h3>
        <div class="box-body cards">
<?php foreach ($projects as $project): ?>
<?php if ($project['newTab']): ?>
          <a class="card" href="<?= e($project['href']) ?>" target="_blank" rel="noopener">
<?php else: ?>
          <a class="card" href="<?= e($project['href']) ?>">
<?php endif; ?>
            <span class="card-icon"><img src="<?= e($project['icon']) ?>" alt=""></span>
            <span class="card-title"><?= e($project['name']) ?></span>
            <span class="card-desc"><?= e($project['desc']) ?></span>
          </a>
<?php endforeach; ?>
        </div>
      </div>

<?php if ($archive): ?>
      <div class="box box-green">
        <h3 class="box-head">Bloggarkiv</h3>
        <div class="box-body">
          <ul class="arrows">
<?php foreach ($archive as $month): ?>
            <li><a href="<?= e($month['url']) ?>"><?= e($month['label']) ?></a> <span class="muted">(<?= e($month['count']) ?>)</span></li>
<?php endforeach; ?>
          </ul>
        </div>
      </div>
<?php endif; ?>

<?php if ($tags): ?>
      <div class="box">
        <h3 class="box-head">Tagger</h3>
        <div class="box-body tagcloud">
<?php foreach ($tags as $tag): ?>
          <a href="<?= e($tag['url']) ?>" style="font-size:<?= e($tag['size']) ?>em"><?= e($tag['name']) ?></a>
<?php endforeach; ?>
        </div>
      </div>
<?php endif; ?>

    </div><!-- /#sidebar-right -->
