<?php
defined('AERO') || exit;

/*
 * Felles sidelogikk for seksjonene i sections() (blogg og writeups).
 * blog/index.php og writeups/index.php kaller post_list_page(),
 * blog/post.php og writeups/post.php kaller post_page().
 */

/** Liste med søk ?q=, tag ?tag=, måned ?m=ÅÅÅÅ-MM og sider ?page=. */
function post_list_page(string $section): never
{
    $info = sections()[$section];
    $str  = fn(string $k) => is_string($_GET[$k] ?? null) ? trim($_GET[$k]) : '';

    $q     = mb_substr_safe($str('q'), 100);
    $tag   = strtolower($str('tag'));
    $month = preg_match('/^\d{4}-\d{2}$/u', $str('m')) ? $str('m') : '';

    $posts   = all_posts($section);
    $query   = [];
    $heading = $info['heading'];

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
        'title'       => $heading,
        'active'      => $info['active'],
        'heading'     => $heading,
        'section'     => $section,
        'sectionName' => $info['name'],
        'posts'       => array_slice($posts, ($page - 1) * $per, $per),
        'total'       => $total,
        'page'        => $page,
        'pages'       => $pages,
        'query'       => $query,
    ]);
    exit;
}

/** Ett innlegg, ?p=<slug>. */
function post_page(string $section): never
{
    $info = sections()[$section];
    $slug = is_string($_GET['p'] ?? null) ? $_GET['p'] : '';
    if (!preg_match('/^[a-z0-9-]{1,120}$/', $slug)) {
        not_found('Det innlegget finnes ikke.');
    }

    $posts = all_posts($section);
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
        'active'      => $info['active'],
        'section'     => $section,
        'sectionName' => $info['name'],
        'post'        => $post,
        'newer'       => $posts[$idx - 1] ?? null,
        'older'       => $posts[$idx + 1] ?? null,
    ]);
    exit;
}

function mb_substr_safe(string $s, int $len): string
{
    return function_exists('mb_substr') ? mb_substr($s, 0, $len, 'UTF-8') : substr($s, 0, $len);
}

function mb_strimwidth_safe(string $s, int $w): string
{
    return function_exists('mb_strimwidth') ? mb_strimwidth($s, 0, $w, '…', 'UTF-8') : substr($s, 0, $w);
}

/** Bilde fra innleggsmappa, ?p=<slug>&f=<fil>. posts/ er stengt i nginx, så bildene går via PHP. */
function post_image(string $section): never
{
    $slug = is_string($_GET['p'] ?? null) ? $_GET['p'] : '';
    $rel  = is_string($_GET['f'] ?? null) ? $_GET['f'] : '';
    $post = preg_match('/^[a-z0-9-]{1,120}$/', $slug) ? find_post($slug, $section) : null;
    $file = $post?->imageFile($rel);
    if ($file === null) {
        http_response_code(404);
        header('Content-Type: text/plain; charset=utf-8');
        exit('Fant ikke bildet.');
    }

    $mtime = (int) filemtime($file);
    $etag  = '"' . dechex($mtime) . '-' . dechex((int) filesize($file)) . '"';
    header('Content-Type: ' . image_mime($file));
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: public, max-age=86400');
    header('Last-Modified: ' . gmdate('D, d M Y H:i:s', $mtime) . ' GMT');
    header('ETag: ' . $etag);
    if (($_SERVER['HTTP_IF_NONE_MATCH'] ?? '') === $etag) {
        http_response_code(304);
        exit;
    }
    header('Content-Length: ' . filesize($file));
    readfile($file);
    exit;
}
