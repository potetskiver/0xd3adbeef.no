---
title: Cybertalent CTF Oppgave 1.4
date: 2026-12-17 22:57
tags: cybertalent, ctf
mood: 🤓 lærerik
---
Morsom og enkel liten buffer-overflow challenge i Cybertalent sine introduksjonsoppgaver :O


<!-- more -->
## Standard buffer overflow for å endre naboverdier i struct

Som alltid startet jeg ved å sjekke koden som følger med:
```c
#include <stdio.h>
#include <string.h>

struct bruker {
  char navn[32];
  char rolle[8];
};

void print_flag() {
  char buff[100];

  FILE *fptr = fopen("/flag.txt", "r");
  if (fptr == NULL) {
    printf("Om du nå kjører mot instansen vår, så skal du få ut et flagg her!");
    return;
  }

  while (fgets(buff, sizeof buff, fptr) != NULL)
    printf("%s", buff);

  fclose(fptr);
}

int main() {
  struct bruker b = {.navn = "", .rolle = "bruker"};

  printf("Navn: ");
  if (fgets(b.navn, sizeof(struct bruker), stdin) == NULL)
    return 1;

  b.navn[strcspn(b.navn, "\n")] = '\0';

  if (strcmp(b.rolle, "admin") == 0) {
    printf("Godt jobbet!\n");
    print_flag();
  } else {
    printf("Du har ikke tilgang!\n");
  }

  return 0;
}
```

Her ser vi med en gang at det er en buffer-overflow!

**inputgrensen** til fgets er satt til **sizeof(struct bruker)** som i dette tilfellet er 40 bytes (32+8), og er input-bufferen for `navn` i structen, men `navn` har jo bare plass til **32** bytes. Siden dette er en struct ligger `rolle` ved siden av `navn` i minnet, og kan derfor overskrives. Siden vi må være `admin` ser payloaden slik ut:
`AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAadmin`


