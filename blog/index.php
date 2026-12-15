<?php
require dirname(__DIR__) . '/inc/bootstrap.php';

$str = fn(string $k) => is_string($_GET[$k] ?? null) ? trim($_GET[$k]) : '';

$q     = mb_substr_safe($str('q'), 100);
$tag   = strtolower($str('tag'));
$month = preg_match('/^\d{4}-\d{2}$/u', $str('m')) ? $str('m') : '';

$posts = all_posts();
$query = [];
$heading = 'Weblogg';

if ($q !== '') {
    $posts = array_filter($posts, fn(Post $p) => contains_ci($p->title, $q) || contains_ci($p->plainText(), $q));
    $query['q'] = $q;
    $heading = 'Søk: «' . $q . '»';
}
if ($tag !== '') {
    $posts = array_filter($posts, fn(Post $p) => in_array($tag, $p->tags, true));
    $query['tag'] = $tag;
    $heading = 'Tagget: ' . $tag;
}
if ($month !== '') {
    $posts = array_filter($posts, fn(Post $p) => $p->date->format('Y-m') === $month);
    $query['m'] = $month;
    $heading = 'Arkiv: ' . ucfirst(substr(no_date(new DateTimeImmutable($month . '-01')), 3));
}

$posts = array_values($posts);
$per   = max(1, (int) cfg('posts_per_page'));
$total = count($posts);
$pages = max(1, (int) ceil($total / $per));
$page  = min($pages, max(1, (int) $str('page')));

render('blog', [
    'title'   => $heading,
    'active'  => 'blog',
    'heading' => $heading,
    'posts'   => array_slice($posts, ($page - 1) * $per, $per),
    'total'   => $total,
    'page'    => $page,
    'pages'   => $pages,
    'query'   => $query,
]);

function mb_substr_safe(string $s, int $len): string
{
    return function_exists('mb_substr') ? mb_substr($s, 0, $len, 'UTF-8') : substr($s, 0, $len);
}
