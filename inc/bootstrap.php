<?php
declare(strict_types=1);

const AERO = true;

define('ROOT', dirname(__DIR__));

$CONFIG = require ROOT . '/inc/config.php';
date_default_timezone_set($CONFIG['timezone']);

require ROOT . '/inc/markdown.php';
require ROOT . '/inc/posts.php';
require ROOT . '/inc/counter.php';

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Frame-Options: SAMEORIGIN');

function cfg(string $key): mixed
{
    global $CONFIG;
    return $CONFIG[$key] ?? null;
}

/** HTML-escape. */
function e(?string $s): string
{
    return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Rot-relativ URL som respekterer base_path. */
function url(string $path = '/'): string
{
    return rtrim((string) cfg('base_path'), '/') . '/' . ltrim($path, '/');
}

/** Absolutt URL (for RSS). */
function abs_url(string $path = '/'): string
{
    $base = (string) cfg('base_url');
    if ($base === '') {
        $https = ($_SERVER['HTTPS'] ?? '') !== '' && ($_SERVER['HTTPS'] ?? '') !== 'off'
            || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
        $host = preg_replace('/[^A-Za-z0-9.\-:]/', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
        $base = ($https ? 'https' : 'http') . '://' . $host;
    }
    return rtrim($base, '/') . url($path);
}

/** Norsk datoformat: 24. desember 2026 */
function no_date(DateTimeImmutable $d): string
{
    static $months = ['januar', 'februar', 'mars', 'april', 'mai', 'juni', 'juli',
        'august', 'september', 'oktober', 'november', 'desember'];
    return $d->format('j') . '. ' . $months[(int) $d->format('n') - 1] . ' ' . $d->format('Y');
}

function no_month_short(DateTimeImmutable $d): string
{
    return ['JAN', 'FEB', 'MAR', 'APR', 'MAI', 'JUN', 'JUL', 'AUG', 'SEP', 'OKT', 'NOV', 'DES'][(int) $d->format('n') - 1];
}

/** Case-insensitiv søk som funker med æøå, med eller uten mbstring. */
function contains_ci(string $haystack, string $needle): bool
{
    return function_exists('mb_stripos')
        ? mb_stripos($haystack, $needle, 0, 'UTF-8') !== false
        : stripos($haystack, $needle) !== false;
}

function render(string $view, array $vars = []): void
{
    extract($vars, EXTR_SKIP);
    require ROOT . '/inc/layout/header.php';
    require ROOT . '/inc/views/' . $view . '.php';
    require ROOT . '/inc/layout/footer.php';
}

function not_found(string $msg = 'Fant ikke siden du lette etter.'): never
{
    http_response_code(404);
    render('404', ['title' => '404', 'active' => '', 'msg' => $msg]);
    exit;
}
