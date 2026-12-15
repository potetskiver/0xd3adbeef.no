# CLAUDE.md

Personlig hjemmeside for 0xd3adbeef.no (eier: Alexander, GitHub `potetskiver`).
Branchen `web-2007` er v2.0: en Frutiger Aero / 2007-inspirert side med en liten
blogg i PHP og et juletema som kan slås av og på.

## Branches. Viktig

- **`web-2007`** er den nye siden. All jobb på v2.0 skjer her.
- **`main`** er den gamle statiske siden (index.html + matrix). Den skal ikke røres
  med mindre eieren ber om det, og v2.0-endringer skal ikke merges inn dit.
- `deploy.sh` kloner `web-2007` **fra GitHub**, så endringer må pushes for å bli
  deployet. Commit og push bare når eieren ber om det.

## Stack

- PHP 8.6 på serveren (nginx + PHP-FPM). Koden holdes kompatibel med **PHP 8.1+**:
  ingen property hooks, ingen andre 8.4+-ting.
- Ingen Composer, npm eller byggesteg. Ren PHP, én CSS-fil og vanilla JS.
- Ingen database. Innlegg er markdown-filer, og besøkstelleren er en tekstfil.
- All tekst på siden er på **norsk (bokmål)**.

## Kjøre lokalt

```sh
php -S 127.0.0.1:8000
for f in $(git ls-files '*.php'); do php -l "$f"; done   # syntakssjekk
```

Merk: PHP sin innebygde server faller tilbake til nærmeste `index.php` når en fil
ikke finnes. En URL som skulle gitt 404 kan derfor gi 200 lokalt. nginx gjør ikke det.

## Filkart

```
index.php                 forside (render 'home')
404.php                   404-side, til nginx error_page
blog/index.php            bloggliste: søk ?q=, tag ?tag=, måned ?m=ÅÅÅÅ-MM, ?page=
blog/post.php             enkeltinnlegg ?p=<slug>
inc/bootstrap.php         lastes først overalt: config, hjelpefunksjoner, render(), not_found()
inc/config.php            site_name, tagline, author, email, base_path, christmas, posts_per_page, timezone
inc/markdown.php          egen liten markdown-renderer (md_to_html, md_inline)
inc/posts.php             Post-klassen, all_posts(), find_post(), all_tags(), archive_months()
inc/counter.php           besøksteller (data/counter.txt)
inc/layout/page.php       setter sammen siden: header -> #cols(#main + sidebar) -> footer
inc/layout/header.php     <head>, header, faner (#tabs), nyhetsticker. Setter $isJul
inc/layout/sidebar.php    sidebar-boksene (Om meg, matrix.exe, arkiv, tagger, støtt, psst, sjekk ut)
inc/layout/footer.php     footer + besøksteller, lukker #wrap/body/html
inc/views/*.php           innholdet til hver side (home, blog, post, 404)
posts/*.md                blogginnlegg
assets/css/aero.css       ALL styling, med juletemaet nederst
assets/js/aero.js         skrivemaskin, tastesnarveier, Konami-kode, matrix.exe
assets/js/christmas.js    snøfall, lastes bare når $isJul
data/                     skrivbar for PHP, holdes utenfor git (bare .gitignore/.htaccess)
images/ fonts/ meme/      statiske filer (fonts/Minecraft.ttf brukes av hero-tekst og teller)
deploy.sh                 deploy-skript, se under
```

`inc/`, `posts/` og `data/` skal aldri serveres direkte. De har `.htaccess`
(Apache), men serveren kjører nginx, så nginx-configen må stenge dem ute
(`location ~ ^/(inc|posts|data)(/|$) { return 404; }`). nginx-configen ligger ikke
i repoet. Eieren har den på serveren.

## Hvordan en side bygges

1. Inngangsfila (`index.php`, `blog/*.php`) gjør `require .../inc/bootstrap.php`.
2. Den henter data og kaller `render('<view>', [...vars])`.
3. `render()` gjør `extract()` på variablene og laster `inc/layout/page.php`, som
   laster header, `inc/views/<view>.php`, sidebar og footer, **alle i samme scope**.
   Variabler fra `render()` og fra header.php (`$isJul`, `$active`, `$title`, `$latest`)
   er derfor tilgjengelige i view, sidebar og footer.
4. Vanlige variabler til `render()`: `title` (fanetittel, tom = bare site_name),
   `active` (hvilken fane som lyser: `home`, `blog` eller tom), `description` (meta).

**Ny side:** lag `foo.php` i rot (eller en undermappe) som krever bootstrap og
kaller `render('foo', [...])`, og lag `inc/views/foo.php` som starter med
`defined('AERO') || exit;`. Fanen legges til i `$tabs` i header.php, eventuelt
også i `.topnav` i header og footer.

**404:** kall `not_found('melding')`. Den setter status 404, rendrer og avslutter.

## Blogg

Filnavn: `posts/ÅÅÅÅ-MM-DD-slug.md`, der slug matcher `[a-z0-9-]+`. Filer med
andre navn ignoreres.

```markdown
---
title: Tittel
date: 2026-12-24 18:00      # valgfri, ellers datoen i filnavnet
tags: jul, meta             # valgfri, lagres i små bokstaver
mood: 🎄 festlig             # valgfri, vises som "Humør:"
draft: true                 # valgfri, skjuler innlegget
---
Utdrag som vises i lister.

<!-- more -->

Resten.
```

- Uten `<!-- more -->` er utdraget første avsnitt.
- Innlegg med dato fram i tid vises ikke før tiden er inne.
- Markdown som støttes: overskrifter (`#` blir `<h2>`, siden h1 er sidetittel), avsnitt,
  `**fet**`, `*kursiv*`/`_kursiv_`, `~~stryk~~`, `` `kode` ``, ```` ``` ````-blokker,
  lenker, bilder, `-`/`1.`-lister, `>`-sitater, `---`, to mellomrom gir `<br>`.
- **Rå HTML escapes alltid.** Lenker/bilder med `javascript:`, `data:` o.l. blir `#`.
  Ikke legg til HTML-passthrough uten at eieren ber om det.
- URL til et innlegg: `$post->url()` (gir `blog/post.php?p=<slug>`). Ingen pretty
  URLs eller rewrite-regler.

## Styling (assets/css/aero.css)

- Én fil, ingen preprocessor. Seksjoner merket med `/* ---------- Navn ---------- */`.
- Fargene ligger som CSS-variabler i `:root`: `--aqua-1..4/--aqua-edge`, `--green-*`,
  `--orange-*`, `--link`, `--link-hover`, `--panel`, `--panel-edge`.
- Det blanke Aero-mønsteret er en gradient med hard kant på midten:
  `linear-gradient(to bottom, LYS 0%, MID 49%, MØRK 50%, LYS2 100%)` pluss
  `inset 0 1px 0 rgba(255,255,255,.75)`. Brukes på `.btn`, `.panel-head`,
  `.box-head`, faner og ticker.
- **Juletema:** `body.jul` (satt av header.php når `$isJul`). Juleblokken nederst
  i filen **redefinerer `--aqua-*` til rødt** og `--orange-*` til gull, så alt som
  bruker de variablene blir julefarget av seg selv. Spesifikke ting (header,
  julekule-orb, `.lights`, snø på rammen, hero-tekst) overstyres med `.jul …`.
  Nye komponenter bør bruke variablene, så de virker i begge temaene.
- `config.php` → `christmas`: `true` (alltid), `false` (av), `'auto'` (1. des–6. jan).
- Bakgrunnen er bevisst en flat farge (`#1a3552`). Eieren ville ikke ha himmel,
  skyer eller bobler.
- Mobil: én breakpoint, `@media (max-width: 760px)`, der kolonnene stables.
  `prefers-reduced-motion` skrur av animasjoner.
- **Cache-busting:** stilarket lastes som `aero.css?v=N` i header.php. Øk `N`
  når CSS-en endres. JS-filene har ingen versjon.

## JavaScript (assets/js/aero.js)

- `BASE` hentes fra `<body data-base>`. Bruk den for interne URL-er.
- Skrivemaskin: skriver ut `#maintext` på forsiden, legger så `.in` på alle `.fade`.
  `.fade` er bare skjult når `<html class="js">`, så siden virker uten JS.
- Tastesnarveier: lista `shortcuts`, der `keys` er en streng eller en array av
  `KeyboardEvent.key`. Ignoreres når fokus er i input/textarea.
  Nå: `cydia`, `maven`, `github`, `old`, `snake`, `tetris`, `blogg`, Konami → `images/bonnie.webp`.
- `matrix.exe`: canvas `#matrix` i sidebaren.

## Konvensjoner og fallgruver

- **Escape alt output** med `e()`. Unntak er HTML fra `md_to_html()`/`excerptHtml()`,
  som allerede er trygg.
- **Alle `preg_*`-mønstre som leser tekst må ha `/u`.** Uten den matcher `\R` og `\s`
  enkeltbytes i UTF-8 og ødelegger æøå (`Å` = `C3 85`, og `0x85` er NEL).
- Ikke anta mbstring. Bruk `contains_ci()` til søk, eller `function_exists`-fallback.
- `visitor_count()` setter en cookie og må kjøre **før noe output**. Det skjer
  øverst i header.php. Ikke flytt det. Telleren øker én gang per nettleser per
  døgn (cookie `aero_seen`). Er `data/` ikke skrivbar, viser den `------` uten å feile.
- Filer i `inc/` starter med `defined('AERO') || exit;`.
- Datoer på norsk: `no_date()` gir «24. desember 2026», `no_month_short()` gir «DES».
- Interne lenker går gjennom `url('sti')`, så `base_path` virker.
- Det finnes ingen tester. Verifiser med `php -l`, `php -S` + `curl`, og helst ved å se
  på siden.

## Deploy

`deploy.sh` er frittstående. Eieren kjører det fra en egen deploy-mappe på serveren:

- kloner `web-2007` fra `https://github.com/potetskiver/0xd3adbeef.no.git` til en tmp-mappe
- sletter filer som ikke skal ut (se `rm -rf "$stage/…"` i skriptet), og kjører `php -l`
- rsyncer til `/var/www/html/public-2007` som brukeren `potetskiver` (bytter selv med sudo)
- `data/` blir aldri slettet eller overskrevet, og settes skrivbar for gruppen `www-data`
- `--dry-run` viser hva som ville skjedd

**Legger du til filer i rot som ikke skal være offentlige** (docs, skript, config),
må de legges til i `rm -rf "$stage/…"`-lista i deploy.sh. Ellers blir de servert.

## Kjente løse tråder

- `old/` er fjernet fra branchen, men lenkene lever fortsatt:
  - forsiden: klikk på den store teksten → `/old`, og Snake/Tetris-knappene
    → `/snake`, `/tetris` (`inc/views/home.php`)
  - tastesnarveiene `old`, `snake`, `tetris` (`assets/js/aero.js`)

  De går til 404 så lenge ingenting serverer de stiene.
- README.md beskriver fortsatt `nginx/0xd3adbeef.no.conf` og `setup`-kommandoer,
  men nginx-configen er ikke lenger i repoet.
- Ubrukte bilder: `images/example.gif`, `images/forge.jpg`, `images/githubw.png`.

## Eierens preferanser

- Vil ha det enkelt og konkret. Ikke lag hjelpeskript, oppsettsskript eller
  ekstra verktøy uten at det er bedt om. Gjør det som spørres om.
- Endre ikke serveroppsettet (nginx, PHP, certbot). Det styrer eieren selv.
