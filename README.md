# 0xd3adbeef.no

Homepage. Branchen `web-2007` er v2.0: Frutiger Aero, juletema og en liten blogg i PHP 8.

## Kjøre lokalt

```sh
php -S 127.0.0.1:8000
```

Åpne http://127.0.0.1:8000.

## Blogg

Innlegg er markdown-filer i `posts/`, med navn `ÅÅÅÅ-MM-DD-slug.md`:

```markdown
---
title: God jul!
date: 2026-12-24 18:00
tags: jul, meta
mood: 🎄 festlig
---
Utdrag som vises på forsiden.

<!-- more -->

Resten av innlegget.
```

* `draft: true` skjuler innlegget.
* Innlegg med dato fram i tid dukker opp av seg selv når tiden er inne.
* Rå HTML blir escapet, så skriv i markdown (se `posts/2026-12-14-slik-skriver-du-innlegg.md`).
* RSS: `/blog/rss.php`. Søk, tagger og månedsarkiv ligger på `/blog/`.

Innstillinger, blant annet `christmas` (`true` / `false` / `'auto'`), ligger i `inc/config.php`.

## Deploy

```sh
./deploy.sh min-server.no   # fra egen maskin, via ssh som potetskiver
./deploy.sh                 # direkte på serveren
DRY_RUN=1 ./deploy.sh ...   # se hva som ville skjedd
```

Skriptet deployer **alltid branchen `web-2007`**, uansett hvilken branch du står på. Det rsyncer siste commit på branchen til `/var/www/html/public-2007` som brukeren `potetskiver`. `data/` (besøkstelleren) blir aldri overskrevet.

### nginx

[`nginx/0xd3adbeef.no.conf`](nginx/0xd3adbeef.no.conf) serverer `0xd3adbeef.no` fra `/var/www/html/public-2007`, sender `www.` og http videre til `https://0xd3adbeef.no` og stenger ute `inc/`, `posts/` og `data/`. Den forutsetter et Let's Encrypt-sertifikat og PHP-FPM (8.1 eller nyere) på `/run/php/php-fpm.sock`. Installasjon står øverst i filen. Configen deployes ikke av `deploy.sh`.

Besøkstelleren trenger at PHP kan skrive i `data/`. Deploy-skriptet prøver å sette gruppen til `www-data` (overstyr med `WEB_GROUP=`) og sier fra hvis det ikke går.
