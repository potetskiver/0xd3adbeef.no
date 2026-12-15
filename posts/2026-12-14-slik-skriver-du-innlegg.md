---
title: Slik skriver du innlegg
date: 2026-12-14 20:00
tags: meta, howto
mood: 🤓 nerdete
---
Innlegg er bare markdown-filer i `posts/`, med navn på formen `ÅÅÅÅ-MM-DD-slug.md`.

<!-- more -->

## Header

Øverst i filen:

```yaml
---
title: Tittelen
date: 2026-12-24 18:00
tags: jul, meta
mood: 🎄 festlig
draft: true
---
```

Alt er valgfritt. `draft: true` skjuler innlegget, og innlegg datert fram i tid dukker opp av seg selv når tiden er inne.

## Formatering

Du kan bruke **fet**, *kursiv*, ~~gjennomstreket~~, `kode`, [lenker](https://0xd3adbeef.no) og bilder:

![Snake](/images/snake.png)

> Sitater fungerer også.

1. Nummererte lister
2. og vanlige lister

Rå HTML blir vist som tekst, så ingen kan sniklegge inn script. Alt før `<!-- more -->` blir utdraget på forsiden.
