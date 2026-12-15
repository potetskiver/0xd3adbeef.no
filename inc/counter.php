<?php
defined('AERO') || exit;

/**
 * Klassisk besøksteller. Teller ett besøk per nettleser per døgn (cookie)
 * og lagrer tallet i data/counter.txt. Hvis data/ ikke er skrivbar for
 * PHP vises bare streker, siden skal aldri knekke av telleren.
 */
function visitor_count(): ?int
{
    static $count = null;
    if ($count !== null) {
        return $count ?: null;
    }

    $file = ROOT . '/data/counter.txt';
    $fh = @fopen($file, 'c+');
    if ($fh === false) {
        $count = 0;
        return null;
    }

    flock($fh, LOCK_EX);
    $n = (int) stream_get_contents($fh);

    if (!isset($_COOKIE['aero_seen']) && !headers_sent()) {
        $n++;
        ftruncate($fh, 0);
        rewind($fh);
        fwrite($fh, (string) $n);
        fflush($fh);
        setcookie('aero_seen', '1', [
            'expires'  => time() + 86400,
            'path'     => url('/'),
            'samesite' => 'Lax',
            'httponly' => true,
        ]);
    }

    flock($fh, LOCK_UN);
    fclose($fh);

    $count = $n;
    return $n;
}

function counter_digits(int $width = 6): string
{
    $n = visitor_count();
    return $n === null ? str_repeat('-', $width) : str_pad((string) $n, $width, '0', STR_PAD_LEFT);
}
