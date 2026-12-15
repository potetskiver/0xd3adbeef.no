# 0xd3adbeef.no

Homepage. Branchen `web-2007` er v2.0: Frutiger Aero, juletema og en liten blogg i PHP 8.

## Kjøre lokalt

```sh
php -S 127.0.0.1:8000
```

Åpne http://127.0.0.1:8000.

## Blogg

Innlegg er markdown-filer i `posts/blog-posts/` (writeups i `posts/writeups/`), med navn `ÅÅÅÅ-MM-DD-slug.md`:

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
* Søk, tagger og månedsarkiv ligger på `/blog/`.

Innstillinger, blant annet `christmas` (`true` / `false` / `'auto'`), ligger i `inc/config.php`.

## Deploy

`deploy.sh` er frittstående og trenger ikke repoet. Kopier det til deploy-mappa på serveren og kjør det derfra:

```sh
./deploy.sh              # deploy
./deploy.sh --dry-run    # se hva som ville skjedd
./deploy.sh --help
```

Skriptet kloner branchen `web-2007` fra GitHub til en tmp-mappe, sjekker PHP-syntaksen og rsyncer resultatet til `/var/www/html/public-2007` som brukeren `potetskiver`. Kjører du det som en annen bruker, bytter det selv til `potetskiver` med sudo. `data/` (besøkstelleren) blir aldri overskrevet. Serveren trenger `git` og `rsync`, og helst `php-cli` for syntakssjekken.

### Førstegangsoppsett på serveren

```sh
# Pakker
sudo apt install git rsync php-fpm php-cli php-mbstring

# Mappa, eid av potetskiver
sudo mkdir -p /var/www/html/public-2007
sudo chown potetskiver:www-data /var/www/html/public-2007

# potetskiver i www-data, så deploy kan gi PHP skrivetilgang til data/
sudo usermod -aG www-data potetskiver

# Sjekk at PHP-FPM faktisk kjører som www-data
grep -E '^(user|group)' /etc/php/*/fpm/pool.d/www.conf

# Sertifikat + nginx
sudo certbot certonly --nginx -d 0xd3adbeef.no -d www.0xd3adbeef.no
sudo cp nginx/0xd3adbeef.no.conf /etc/nginx/sites-available/0xd3adbeef.no
sudo ln -sf /etc/nginx/sites-available/0xd3adbeef.no /etc/nginx/sites-enabled/
sudo nginx -t && sudo systemctl reload nginx
```

### nginx

[`nginx/0xd3adbeef.no.conf`](nginx/0xd3adbeef.no.conf) serverer `0xd3adbeef.no` fra `/var/www/html/public-2007`, sender `www.` og http videre til `https://0xd3adbeef.no` og stenger ute `inc/`, `posts/` og `data/`. Den forutsetter et Let's Encrypt-sertifikat og PHP-FPM (8.1 eller nyere) på `/run/php/php-fpm.sock`. Installasjon står øverst i filen. Configen deployes ikke av `deploy.sh`.

Besøkstelleren trenger at PHP kan skrive i `data/`. Deploy-skriptet prøver å sette gruppen til `www-data` (overstyr med `WEB_GROUP=`) og sier fra hvis det ikke går.
