<?php
defined('AERO') || exit;

/**
 * Innlegg er markdown-filer i /posts med navn ÅÅÅÅ-MM-DD-slug.md og
 * en enkel header:
 *
 *   ---
 *   title: God jul!
 *   date: 2026-12-24 18:00      (valgfri, ellers datoen i filnavnet)
 *   tags: jul, meta             (valgfri)
 *   mood: 🎄 festlig             (valgfri, veldig 2007)
 *   draft: true                 (valgfri, skjuler innlegget)
 *   ---
 *   Selve teksten i markdown...
 */
final class Post
{
    public function __construct(
        public readonly string $slug,
        public readonly string $title,
        public readonly DateTimeImmutable $date,
        public readonly array $tags,
        public readonly string $mood,
        public readonly string $body,
    ) {}

    public function html(): string
    {
        return md_to_html($this->fullSource());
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
        return md_to_html($this->excerptSource());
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

    public function path(): string
    {
        return 'blog/post.php?p=' . rawurlencode($this->slug);
    }

    public function url(): string
    {
        return url($this->path());
    }

    public function plainText(): string
    {
        return trim(preg_replace('/\s+/u', ' ', strip_tags($this->html())));
    }
}

/** @return Post[] nyeste først */
function all_posts(): array
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }

    $posts = [];
    foreach (glob(ROOT . '/posts/*.md') ?: [] as $file) {
        $post = load_post($file);
        if ($post !== null) {
            $posts[] = $post;
        }
    }
    usort($posts, fn(Post $a, Post $b) => $b->date <=> $a->date);

    // Innlegg datert fram i tid vises ikke før tiden er inne.
    $now = new DateTimeImmutable();
    return $cache = array_values(array_filter($posts, fn(Post $p) => $p->date <= $now));
}

function load_post(string $file): ?Post
{
    if (!preg_match('/^(\d{4}-\d{2}-\d{2})-([a-z0-9-]+)\.md$/u', basename($file), $m)) {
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
    );
}

function find_post(string $slug): ?Post
{
    foreach (all_posts() as $p) {
        if ($p->slug === $slug) {
            return $p;
        }
    }
    return null;
}

/** @return array<string,int> tag => antall, sortert etter antall */
function all_tags(): array
{
    $tags = [];
    foreach (all_posts() as $p) {
        foreach ($p->tags as $t) {
            $tags[$t] = ($tags[$t] ?? 0) + 1;
        }
    }
    arsort($tags);
    return $tags;
}

/** @return array<string,int> 'ÅÅÅÅ-MM' => antall */
function archive_months(): array
{
    $months = [];
    foreach (all_posts() as $p) {
        $k = $p->date->format('Y-m');
        $months[$k] = ($months[$k] ?? 0) + 1;
    }
    return $months;
}
