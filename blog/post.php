<?php
require dirname(__DIR__) . '/inc/bootstrap.php';

$slug = is_string($_GET['p'] ?? null) ? $_GET['p'] : '';
if (!preg_match('/^[a-z0-9-]{1,120}$/', $slug)) {
    not_found('Det innlegget finnes ikke.');
}

$posts = all_posts();
$idx = null;
foreach ($posts as $i => $p) {
    if ($p->slug === $slug) {
        $idx = $i;
        break;
    }
}
if ($idx === null) {
    not_found('Det innlegget finnes ikke (lenger?).');
}

$post = $posts[$idx];
render('post', [
    'title'       => $post->title,
    'description' => mb_strimwidth_safe($post->plainText(), 160),
    'active'      => 'blog',
    'post'        => $post,
    'newer'       => $posts[$idx - 1] ?? null,
    'older'       => $posts[$idx + 1] ?? null,
]);

function mb_strimwidth_safe(string $s, int $w): string
{
    return function_exists('mb_strimwidth') ? mb_strimwidth($s, 0, $w, '…', 'UTF-8') : substr($s, 0, $w);
}
