<?php
defined('AERO') || exit;

/**
 * Bitteliten Markdown-renderer. All input escapes først, så rå HTML i
 * innlegg blir vist som tekst. Støtter:
 *   # overskrifter, avsnitt, **fet**, *kursiv*, ~~gjennomstreket~~, `kode`,
 *   ```kodeblokker```, [lenker](url), ![bilder](url), - lister, 1. lister,
 *   > sitater og --- skillelinjer.
 *
 * $imageBase: er den satt, blir relative bildestier (bilde.png, ./bilder/x.jpg)
 * til $imageBase . filnavn. Brukes for bilder i innleggsmappa.
 */
function md_to_html(string $src, string $imageBase = ''): string
{
    $lines = preg_split('/\R/u', str_replace("\t", '    ', $src));
    $out = [];
    $para = [];
    $n = count($lines);

    $flush = function () use (&$para, &$out, $imageBase): void {
        if ($para) {
            $out[] = '<p>' . md_inline(implode("\n", $para), $imageBase) . '</p>';
            $para = [];
        }
    };

    for ($i = 0; $i < $n; $i++) {
        $line = $lines[$i];

        // Kodeblokk
        if (preg_match('/^```\s*([\w+-]*)\s*$/u', $line, $m)) {
            $flush();
            $code = [];
            for ($i++; $i < $n && !preg_match('/^```\s*$/u', $lines[$i]); $i++) {
                $code[] = $lines[$i];
            }
            $cls = $m[1] !== '' ? ' class="lang-' . e($m[1]) . '"' : '';
            $out[] = '<pre><code' . $cls . '>' . e(implode("\n", $code)) . '</code></pre>';
            continue;
        }

        if (trim($line) === '') {
            $flush();
            continue;
        }

        if (preg_match('/^(#{1,6})\s+(.*?)\s*#*\s*$/u', $line, $m)) {
            $flush();
            $lvl = min(6, strlen($m[1]) + 1); // h1 er reservert for sidetittelen
            $out[] = "<h$lvl>" . md_inline($m[2], $imageBase) . "</h$lvl>";
            continue;
        }

        if (preg_match('/^\s*([-*_])(\s*\1){2,}\s*$/u', $line)) {
            $flush();
            $out[] = '<hr>';
            continue;
        }

        if (preg_match('/^>\s?/u', $line)) {
            $flush();
            $quote = [];
            for (; $i < $n && preg_match('/^>\s?(.*)$/u', $lines[$i], $m); $i++) {
                $quote[] = $m[1];
            }
            $i--;
            $out[] = '<blockquote>' . md_to_html(implode("\n", $quote), $imageBase) . '</blockquote>';
            continue;
        }

        if (preg_match('/^\s*([-*+]|\d+[.)])\s+/u', $line, $m)) {
            $flush();
            $ordered = ctype_digit($m[1][0]);
            $pattern = $ordered ? '/^\s*\d+[.)]\s+(.*)$/u' : '/^\s*[-*+]\s+(.*)$/u';
            $items = [];
            for (; $i < $n; $i++) {
                if (preg_match($pattern, $lines[$i], $mm)) {
                    $items[] = $mm[1];
                } elseif ($items && preg_match('/^\s{2,}(\S.*)$/u', $lines[$i], $mm)) {
                    $items[count($items) - 1] .= ' ' . $mm[1];
                } else {
                    break;
                }
            }
            $i--;
            $tag = $ordered ? 'ol' : 'ul';
            $out[] = "<$tag>" . implode('', array_map(fn($it) => '<li>' . md_inline($it, $imageBase) . '</li>', $items)) . "</$tag>";
            continue;
        }

        $para[] = $line;
    }
    $flush();

    return implode("\n", $out);
}

function md_safe_url(string $url): string
{
    $url = trim($url);
    if (preg_match('#^(https?:|mailto:|/|\./|\.\./|\#)#i', $url) || !preg_match('#^[a-z][a-z0-9+.\-]*:#i', $url)) {
        return $url;
    }
    return '#';
}

function md_inline(string $text, string $imageBase = ''): string
{
    // Kodespenn tas ut først så ingenting annet rører innholdet.
    $stash = [];
    $text = preg_replace_callback('/`([^`]+)`/u', function ($m) use (&$stash) {
        $stash[] = '<code>' . e($m[1]) . '</code>';
        return "\x1A" . (count($stash) - 1) . "\x1A";
    }, $text);

    $text = e($text);

    // Bilder og lenker (URL-en er allerede escapet; decode for sjekk, escape igjen)
    $text = preg_replace_callback('/!\[([^\]]*)\]\(([^)\s]+)\)/u', function ($m) use (&$stash, $imageBase) {
        $raw = html_entity_decode($m[2], ENT_QUOTES, 'UTF-8');
        $rel = preg_replace('#^\./#u', '', $raw);
        $src = $imageBase !== '' && preg_match(POST_IMAGE_RE, $rel)
            ? e($imageBase . rawurlencode($rel))
            : e(md_safe_url($raw));
        $stash[] = '<img src="' . $src . '" alt="' . $m[1] . '" loading="lazy">';
        return "\x1A" . (count($stash) - 1) . "\x1A";
    }, $text);

    $text = preg_replace_callback('/\[([^\]]+)\]\(([^)\s]+)\)/u', function ($m) {
        $raw = html_entity_decode($m[2], ENT_QUOTES, 'UTF-8');
        $href = e(md_safe_url($raw));
        $ext = preg_match('#^https?://#i', $raw) ? ' target="_blank" rel="noopener"' : '';
        return '<a href="' . $href . '"' . $ext . '>' . $m[1] . '</a>';
    }, $text);

    $text = preg_replace('/\*\*(.+?)\*\*/su', '<strong>$1</strong>', $text);
    $text = preg_replace('/(?<![\w*])\*(?!\s)(.+?)(?<!\s)\*(?![\w*])/su', '<em>$1</em>', $text);
    $text = preg_replace('/(?<!\w)_(?!\s)(.+?)(?<!\s)_(?!\w)/su', '<em>$1</em>', $text);
    $text = preg_replace('/~~(.+?)~~/su', '<del>$1</del>', $text);

    // To mellomrom på slutten av linja = <br>
    $text = preg_replace('/ {2,}\n/u', "<br>\n", $text);

    return preg_replace_callback("/\x1A(\d+)\x1A/u", fn($m) => $stash[(int) $m[1]], $text);
}
