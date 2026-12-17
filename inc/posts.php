<?php
defined('AERO') || exit;

/**
 * Hvert innlegg er en mappe ÅÅÅÅ-MM-DD-slug/ med én markdown-fil (vilkårlig
 * navn, *.md) og eventuelle bilder. Bilder lenkes relativt i markdown:
 * ![tekst](bilde.png). Markdown-fila har en enkel header:
 *
 *   ---
 *   title: God jul!
 *   date: 2026-12-24 18:00      (valgfri, ellers datoen i filnavnet)
 *   tags: jul, meta             (valgfri)
 *   mood: 🎄 festlig             (valgfri, veldig 2007)
 *   draft: true                 (valgfri, skjuler innlegget)
 *   ---
 *   Selve teksten i markdown...
 *
 * Det finnes to seksjoner med samme format, men helt adskilt:
 *   blog      posts/blog-posts/<mappe>/ vises på /blog/
 *   writeups  posts/writeups/<mappe>/   vises på /writeups/
 */

/**
 * Seksjonene. Nøkkelen er også URL-mappa (blog/, writeups/).
 * @return array<string, array{dir: string, name: string, heading: string, active: string}>
 */
function sections(): array
{
    return [
        'blog'     => ['dir' => 'posts/blog-posts', 'name' => 'Blogg',    'heading' => 'Weblogg',  'active' => 'blog'],
        'writeups' => ['dir' => 'posts/writeups',   'name' => 'Writeups', 'heading' => 'Writeups', 'active' => 'writeups'],
    ];
}
final class Post
{
    public function __construct(
        public readonly string $slug,
        public readonly string $title,
        public readonly DateTimeImmutable $date,
        public readonly array $tags,
        public readonly string $mood,
        public readonly string $body,
        public readonly string $section = 'blog',
        public readonly string $dir = '',
    ) {}

    public function html(): string
    {
        return md_to_html($this->fullSource(), $this->imageBase());
    }

    /** URL-prefiks for bilder i innleggsmappa. Filnavnet legges til bak. */
    public function imageBase(): string
    {
        return url($this->section . '/img.php?p=' . rawurlencode($this->slug) . '&f=');
    }

    /**
     * Full sti til et bilde i innleggsmappa, eller null om det ikke finnes,
     * ikke er et bilde eller ligger utenfor mappa.
     */
    public function imageFile(string $rel): ?string
    {
        if (!preg_match(POST_IMAGE_RE, $rel)) {
            return null;
        }
        $dir  = realpath($this->dir);
        $file = realpath($this->dir . '/' . $rel);
        if ($dir === false || $file === false || !is_file($file) || !str_starts_with($file, $dir . DIRECTORY_SEPARATOR)) {
            return null;
        }
        return $file;
    }

    /** Tekst før <!-- more -->, eller første avsnitt. */
    private function excerptSource(): string
    {
        $parts = preg_split('/^<!--\s*more\s*-->\s*$/mu', $this->body, 2);
        if (count($parts) === 2) {
            return trim($parts[0]);
        }
        return trim(preg_split('/\R\s*\R/u', $this->body, 2)[0]);
    }

    public function excerptHtml(): string
    {
        return md_to_html($this->excerptSource(), $this->imageBase());
    }

    public function hasMore(): bool
    {
        return $this->excerptSource() !== $this->body;
    }

    /** Full tekst uten <!-- more -->-markøren. */
    private function fullSource(): string
    {
        return preg_replace('/^<!--\s*more\s*-->\s*$/mu', '', $this->body);
    }

    public function url(): string
    {
        return url($this->section . '/post.php?p=' . rawurlencode($this->slug));
    }

    public function plainText(): string
    {
        return trim(preg_replace('/\s+/u', ' ', strip_tags($this->html())));
    }
}

/** @return Post[] nyeste først */
function all_posts(string $section = 'blog'): array
{
    static $cache = [];
    if (isset($cache[$section])) {
        return $cache[$section];
    }

    $dir = sections()[$section]['dir'];
    $posts = [];
    foreach (post_folders(ROOT . '/' . $dir) as $folder) {
        $post = load_post($folder, $section);
        if ($post !== null) {
            $posts[] = $post;
        }
    }
    usort($posts, fn(Post $a, Post $b) => $b->date <=> $a->date);

    // Innlegg datert fram i tid vises ikke før tiden er inne.
    $now = new DateTimeImmutable();
    return $cache[$section] = array_values(array_filter($posts, fn(Post $p) => $p->date <= $now));
}

/**
 * Alle innleggsmapper (ÅÅÅÅ-MM-DD-slug) under $dir. Andre mapper, f.eks.
 * writeups/cybertalent/, letes gjennom. Innleggsmapper letes ikke videre i,
 * der ligger bildene.
 * @return string[]
 */
function post_folders(string $dir, int $depth = 0): array
{
    $found = [];
    foreach (glob($dir . '/*', GLOB_ONLYDIR) ?: [] as $sub) {
        if (preg_match('/^\d{4}-\d{2}-\d{2}-[a-z0-9-]+$/u', basename($sub))) {
            $found[] = $sub;
        } elseif ($depth < 5) {
            array_push($found, ...post_folders($sub, $depth + 1));
        }
    }
    return $found;
}

/** Leser innleggsmappa ÅÅÅÅ-MM-DD-slug/ og den første *.md-fila i den. */
function load_post(string $folder, string $section = 'blog'): ?Post
{
    if (!preg_match('/^(\d{4}-\d{2}-\d{2})-([a-z0-9-]+)$/u', basename($folder), $m)) {
        return null;
    }
    $mdFiles = glob($folder . '/*.md') ?: [];
    sort($mdFiles);
    $file = $mdFiles[0] ?? null;
    if ($file === null) {
        return null;
    }
    $raw = (string) file_get_contents($file);
    $raw = preg_replace('/^\xEF\xBB\xBF/u', '', $raw); // BOM

    $meta = [];
    $body = $raw;
    if (preg_match('/^---\R(.*?)\R---\R?(.*)$/su', $raw, $fm)) {
        foreach (preg_split('/\R/u', $fm[1]) as $line) {
            if (preg_match('/^\s*([a-z_]+)\s*:\s*(.*?)\s*$/iu', $line, $kv)) {
                $meta[strtolower($kv[1])] = $kv[2];
            }
        }
        $body = $fm[2];
    }

    if (in_array(strtolower($meta['draft'] ?? ''), ['true', 'yes', 'ja', '1'], true)) {
        return null;
    }

    try {
        $date = new DateTimeImmutable($meta['date'] ?? $m[1]);
    } catch (Exception) {
        $date = new DateTimeImmutable($m[1]);
    }

    $tags = array_values(array_filter(array_map(
        fn($t) => strtolower(trim($t)),
        explode(',', $meta['tags'] ?? '')
    ), fn($t) => $t !== ''));

    return new Post(
        slug: $m[2],
        title: $meta['title'] ?? ucfirst(str_replace('-', ' ', $m[2])),
        date: $date,
        tags: $tags,
        mood: $meta['mood'] ?? '',
        body: trim($body),
        section: $section,
        dir: $folder,
    );
}

/** Bildefiler som kan ligge i en innleggsmappe (relativ sti, ev. med undermapper). */
const POST_IMAGE_RE = '#^(?:[A-Za-z0-9_-][A-Za-z0-9._-]*/)*[A-Za-z0-9_-][A-Za-z0-9._-]*\.(?:png|jpe?g|gif|webp|avif)$#iu';

/** Content-Type for bildene over. */
function image_mime(string $file): string
{
    return match (strtolower(pathinfo($file, PATHINFO_EXTENSION))) {
        'png'         => 'image/png',
        'jpg', 'jpeg' => 'image/jpeg',
        'gif'         => 'image/gif',
        'webp'        => 'image/webp',
        'avif'        => 'image/avif',
    };
}

function find_post(string $slug, string $section = 'blog'): ?Post
{
    foreach (all_posts($section) as $p) {
        if ($p->slug === $slug) {
            return $p;
        }
    }
    return null;
}

/** @return array<string,int> tag => antall, sortert etter antall */
function all_tags(string $section = 'blog'): array
{
    $tags = [];
    foreach (all_posts($section) as $p) {
        foreach ($p->tags as $t) {
            $tags[$t] = ($tags[$t] ?? 0) + 1;
        }
    }
    arsort($tags);
    return $tags;
}

/** @return array<string,int> 'ÅÅÅÅ-MM' => antall */
function archive_months(string $section = 'blog'): array
{
    $months = [];
    foreach (all_posts($section) as $p) {
        $k = $p->date->format('Y-m');
        $months[$k] = ($months[$k] ?? 0) + 1;
    }
    return $months;
}
