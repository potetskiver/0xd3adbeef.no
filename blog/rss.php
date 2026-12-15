<?php
require dirname(__DIR__) . '/inc/bootstrap.php';

header('Content-Type: application/rss+xml; charset=UTF-8');

$x = fn(string $s) => htmlspecialchars($s, ENT_XML1 | ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$posts = array_slice(all_posts(), 0, 20);

echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
?>
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
  <channel>
    <title><?= $x(cfg('site_name')) ?></title>
    <link><?= $x(abs_url('blog/')) ?></link>
    <description><?= $x(cfg('tagline')) ?></description>
    <language>no</language>
    <atom:link href="<?= $x(abs_url('blog/rss.php')) ?>" rel="self" type="application/rss+xml"/>
<?php if ($posts): ?>
    <lastBuildDate><?= $posts[0]->date->format(DATE_RSS) ?></lastBuildDate>
<?php endif; ?>
<?php foreach ($posts as $p): ?>
    <item>
      <title><?= $x($p->title) ?></title>
      <link><?= $x(abs_url($p->path())) ?></link>
      <guid isPermaLink="true"><?= $x(abs_url($p->path())) ?></guid>
      <pubDate><?= $p->date->format(DATE_RSS) ?></pubDate>
<?php foreach ($p->tags as $t): ?>
      <category><?= $x($t) ?></category>
<?php endforeach; ?>
      <description><?= $x($p->html()) ?></description>
    </item>
<?php endforeach; ?>
  </channel>
</rss>
