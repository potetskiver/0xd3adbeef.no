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
- Ingen Composer, npm eller byggesteg. Ren PHP, vanlige CSS-filer og vanilla JS.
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
blog/index.php            bloggliste: post_list_page('blog')
blog/post.php             enkeltinnlegg: post_page('blog')
blog/img.php              bilde fra innleggsmappa: post_image('blog') (?p=<slug>&f=<fil>)
writeups/index.php        writeups-liste: post_list_page('writeups')
writeups/post.php         enkelt-writeup: post_page('writeups')
writeups/img.php          bilde fra writeup-mappa: post_image('writeups')
inc/bootstrap.php         lastes først overalt: config, hjelpefunksjoner, render(), not_found()
inc/config.php            site_name, tagline, author, email, base_path, christmas, posts_per_page, timezone
inc/markdown.php          egen liten markdown-renderer (md_to_html, md_inline)
inc/posts.php             sections(), Post-klassen, all_posts($section), find_post(), all_tags(), archive_months()
inc/post_pages.php        post_list_page() (søk ?q=, tag ?tag=, måned ?m=ÅÅÅÅ-MM, ?page=), post_page() (?p=<slug>) og post_image()
inc/counter.php           besøksteller (data/counter.txt)
inc/layout/page.php       setter sammen siden: header -> #cols(sidebar | #main | sidebar-right) -> footer
inc/layout/header.php     <head>, header, faner (#tabs), nyhetsticker. Setter $isJul
inc/layout/sidebar.php    venstre sidebar (Om meg, matrix.exe, støtt, psst, sjekk ut)
inc/layout/sidebar-right.php  høyre sidebar (Mine prosjekter, bloggarkiv, tagger)
inc/layout/footer.php     footer + besøksteller, lukker #wrap/body/html
inc/views/*.php           innholdet til hver side (home, blog, post, 404)
posts/blog-posts/<dato-slug>/   blogginnlegg: én .md-fil + eventuelle bilder
posts/writeups/<dato-slug>/     writeups, samme format som blogginnleggene
assets/css/*.css          styling, delt per område (se Styling)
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

1. Inngangsfila (`index.php`, `blog/*.php`, `writeups/*.php`) gjør `require .../inc/bootstrap.php`.
2. Den henter data og kaller `render('<view>', [...vars])`. Blogg og writeups går via
   `post_list_page()`/`post_page()` i `inc/post_pages.php`, som kaller `render()`.
3. `render()` gjør `extract()` på variablene og laster `inc/layout/page.php`, som
   laster header, `inc/views/<view>.php`, sidebar, sidebar-right og footer, **alle i samme
   scope**. Variabler fra `render()` og fra header.php (`$isJul`, `$active`, `$title`, `$latest`)
   er derfor tilgjengelige i view, sidebarene og footer.
4. Vanlige variabler til `render()`: `title` (fanetittel, tom = bare site_name),
   `active` (hvilken fane som lyser: `home`, `blog`, `writeups` eller tom), `description` (meta).

**Ny side:** lag `foo.php` i rot (eller en undermappe) som krever bootstrap og
kaller `render('foo', [...])`, og lag `inc/views/foo.php` som starter med
`defined('AERO') || exit;`. Fanen legges til i `$tabs` i header.php, eventuelt
også i `.topnav` i header og footer. Trenger siden egen CSS, lag `assets/css/foo.css`
og legg den til i `$css` i header.php.

**404:** kall `not_found('melding')`. Den setter status 404, rendrer og avslutter.

## Blogg og writeups

To seksjoner med samme format og samme kode, men helt adskilt (egne lister,
innleggssider, tagger og Forrige/Neste). De er definert i `sections()` i
`inc/posts.php`, og nøkkelen er også URL-mappa:

- `blog`: `posts/blog-posts/`, vises på `/blog/` og under writeups på forsiden
- `writeups`: `posts/writeups/`, vises på `/writeups/` og øverst i midten av forsiden

Views `blog` og `post` brukes av begge og får `$section` og `$sectionName`.
Bloggarkivet og taggskyen i høyre sidebar gjelder bare bloggen.

Hvert innlegg er en mappe: `posts/blog-posts/ÅÅÅÅ-MM-DD-slug/` (eller `posts/writeups/…`),
der slug matcher `[a-z0-9-]+`. Mapper med andre navn letes gjennom (opptil 5 nivåer), så
innlegg kan grupperes, f.eks. `posts/writeups/cybertalent/2026-12-17-oppgave1/`. Gruppemappa
vises ikke noe sted og påvirker ikke URL-en, så slugen må være unik i hele seksjonen
(ved like slugs vinner den nyeste). I mappa ligger én
markdown-fil (navnet spiller ingen rolle; er det flere, brukes den første alfabetisk)
og eventuelle bilder, gjerne i undermapper:

```
posts/blog-posts/2026-12-24-god-jul/
  innlegg.md
  tre.jpg
  bilder/sno.png        (bildenavn: bare A-Z a-z 0-9 . _ -)
```

**Bilder:** skriv relativ sti i markdown: `![Juletreet](tre.jpg)` eller `![x](./bilder/sno.png)`.
Siden nginx stenger `posts/`, blir de servert via `blog/img.php` / `writeups/img.php`
(`post_image()`), som bare gir ut png/jpg/gif/webp/avif inne i mappa til et publisert
innlegg (ikke drafts eller framtidige). Mønsteret er `POST_IMAGE_RE` i `inc/posts.php`.
Relative stier gjøres om i `md_to_html($src, $imageBase)`. Absolutte URL-er og `/images/…`
virker som før. Ikke SVG (kan inneholde script).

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
- URL til et innlegg: `$post->url()` (gir `blog/post.php?p=<slug>` eller `writeups/post.php?p=<slug>`). Ingen pretty
  URLs eller rewrite-regler.

## Styling (assets/css/)

- Ingen preprocessor. Delt i filer som alle lastes på alle sider, i denne rekkefølgen
  (`$css` i header.php):
  - `base.css`: variabler (`:root`), reset, ramme, knapper, kolonner, paneler, footer
  - `header.css`: header, logo, beta-stjerna, faner, ticker
  - `home.css`: forsiden (hero, skrivemaskin, kort, spill)
  - `blog.css`: innlegg, tagger, pager (brukes også på forsiden)
  - `sidebar.css`: sidebar-boksene, matrix-vinduet
  - `404.css`: 404-dialogen
  - `christmas.css`: juletemaet, lastes **bare** når `$isJul`
- Mobil- og reduced-motion-regler ligger nederst i filen til komponenten de gjelder.
- Seksjoner i filene er merket med `/* ---------- Navn ---------- */`.
- Fargene ligger som CSS-variabler i `:root`: `--aqua-1..4/--aqua-edge`, `--green-*`,
  `--orange-*`, `--link`, `--link-hover`, `--panel`, `--panel-edge`.
- Det blanke Aero-mønsteret er en gradient med hard kant på midten:
  `linear-gradient(to bottom, LYS 0%, MID 49%, MØRK 50%, LYS2 100%)` pluss
  `inset 0 1px 0 rgba(255,255,255,.75)`. Brukes på `.btn`, `.panel-head`,
  `.box-head`, faner og ticker.
- **Juletema:** `body.jul` (satt av header.php når `$isJul`). `christmas.css`
  **redefinerer `--aqua-*` til rødt** og `--orange-*` til gull, så alt som
  bruker de variablene blir julefarget av seg selv. Spesifikke ting (header,
  `.lights`, snø, hero-tekst) overstyres med `.jul …`.
- Snøen oppå headeren er `.jul #wrap::before`: et snølag (480px-flis som gjentas) og
  én snøhaug, begge innebygde SVG-er (data-URI). Den har flat bunn som hviler på
  overkanten av det røde header-feltet. `.jul #wrap::after` er endene: snøen renner
  over hjørnene og henger litt ned langs ytterkanten på begge sider. Laget kuttes
  12px inn med `mask` så det ikke får firkantede kanter under endene.
  Eieren ville ikke ha runde snøballer. `body` har 40px padding øverst så haugen
  ikke kuttes. I juletemaet har `#header` ekstra `padding-bottom` så innholdet
  ligger over julelysene.
  Nye komponenter bør bruke variablene, så de virker i begge temaene.
- `config.php` → `christmas`: `true` (alltid), `false` (av), `'auto'` (1. des–6. jan).
- Bakgrunnen er bevisst en flat farge (`#1a3552`). Eieren ville ikke ha himmel,
  skyer eller bobler.
- Tre kolonner: `#wrap` er 1000px, `#cols` er `190px 1fr 190px`. `#wrap` har
  `margin: 0 auto` og står øverst (40px ned via `body`-padding), også på høye skjermer.
  Eieren ville ikke ha siden midt på skjermen i høyden.
- Mobil: én breakpoint, `@media (max-width: 760px)`. Der stables kolonnene, fanene
  brytes over flere rader, beta-stjerna blir mindre, og toppmenyen (`#header .topnav`)
  skjules (de samme lenkene ligger i fanene og footeren). Eieren vil at siden skal
  fungere på mobil uten at noe overlapper.
  `prefers-reduced-motion` skrur av animasjoner.
- `matrix.exe` er stylet som et Windows 7-vindu (`.window` i sidebar.css):
  halvgjennomsiktig blått glass og knapper som henger fra toppkanten med kant rundt
  hele gruppen. Ikonene på `.min`/`.max`/`.x` er innebygde SVG-er. Selve matrix-flaten
  er svart. Eieren vil ha glasset lyst og gjennomsiktig, ikke mørkt.
- Logoen er bare tekst (`.logo-text` over `.logo-sub`). Den gamle orben er fjernet.
- **Cache-busting:** stilarkene og JS-filene lastes som `?v=N` med `$assetVersion` i
  header.php. Øk den når CSS eller JS endres.

## JavaScript (assets/js/aero.js)

- `BASE` hentes fra `<body data-base>`. Bruk den for interne URL-er.
- Skrivemaskin: skriver ut `#maintext` på forsiden, legger så `.in` på alle `.fade`.
  `.fade` er bare skjult når `<html class="js">`, så siden virker uten JS.
- Tastesnarveier: lista `shortcuts`, der `keys` er en streng eller en array av
  `KeyboardEvent.key`. Ignoreres når fokus er i input/textarea.
  Nå: `cydia`, `maven`, `github`, `old`, `snake`, `tetris`, `blogg`, Konami → `images/bonnie.webp`.
- `matrix.exe`: canvas `#matrix` i venstre sidebar, tegnes på svart bakgrunn.

## Konvensjoner og fallgruver

- **Escape alt output** med `e()`. Unntak er HTML fra `md_to_html()`/`excerptHtml()`,
  som allerede er trygg.
- **Logikk øverst, HTML under** i alle filer i `inc/layout/` og `inc/views/`. Alle kall
  (`url()`, `cfg()`, `no_date()`, metoder på `Post`) og ternærer regnes ut i
  PHP-blokka øverst. Lister bygges om til arrays med ferdige verdier der (f.eks.
  `$postItems`, `$tabItems`). I HTML-en står bare `<?= e($var) ?>`, egenskapsoppslag
  og enkle `if`/`foreach` med `:`/`endif;`-syntaks. Ferdig HTML ligger i variabler
  eller nøkler som slutter på `Html` (`$bodyHtml`, `'excerptHtml'`) og skrives ut uten `e()`.
  Ikke bryt linjer inni attributtverdier. Alle malene deler scope (se over), så unngå
  å gjenbruke navn som `$tags` eller `$archive` fra sidebar til midlertidige variabler.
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
  - forsiden: Snake/Tetris-knappene → `/snake`, `/tetris` (`inc/views/home.php`).
    Den store teksten går til `https://0xd3adbeef.cloud/old`.
  - tastesnarveiene `old`, `snake`, `tetris` (`assets/js/aero.js`)

  De går til 404 så lenge ingenting serverer de stiene.
- README.md beskriver fortsatt `nginx/0xd3adbeef.no.conf` og `setup`-kommandoer,
  men nginx-configen er ikke lenger i repoet.
- `.badges`/`.badge` i `sidebar.css` brukes ikke lenger (badges-boksen er fjernet).
- `posts/writeups/` er tom. Git sporer ikke tomme mapper, så den forsvinner ved
  kloning (og i deploy) til den får en fil.

## Eierens preferanser

- Vil ha det enkelt og konkret. Ikke lag hjelpeskript, oppsettsskript eller
  ekstra verktøy uten at det er bedt om. Gjør det som spørres om.
- Endre ikke serveroppsettet (nginx, PHP, certbot). Det styrer eieren selv.
