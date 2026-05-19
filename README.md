### Royal Blue Casino – Gambling Room

PHP spletna aplikacija za igro s kockami za tri igralce. Vsak met animirano prikaže kocke in seštevek, na koncu pa se prikaže zmagovalni oder s konfeti ognjemetom.

---

## 🕹️ Potek igre

1. Na začetni strani trije igralci vnesejo svoje **ime, priimek in naslov**.
2. Izberejo **število iger** (1–5) in **število kock** (1–6).
3. Kliknejo **"Vrzi kocke!"** — za vsako igro kliknejo gumb **"Vrži"**.
4. Animacija prikaže metanje kock, nato razkrije rezultate in posodobi skupni seštevek.
5. Ko so vse igre odigrane, se odpre zaključna stran z **zmagovalnim odrom** in ognjemetom.
6. Po 10 sekundah se aplikacija samodejno vrne na začetek.

---

## 🛠️ Tehnologije

| Tehnologija | Namen |
|---|---|
| PHP | Logika, seje (`$_SESSION`), generiranje naključnih vrednosti |
| HTML5 / CSS3 | Vmesnik in animacije |
| JavaScript | Animacija kock, odštevalnik, redirect |
| SweetAlert2 | Pojavno okno (credits) |
| canvas-confetti | Ognjemet na zaključni strani |

---

## 🚀 Zagon

Aplikacija zahteva PHP strežnik (npr. XAMPP, WAMP ali MAMP).

Kloniraj repozitorij v mapo strežnika:
```bash
git clone https://github.com/gajcermelj/gambling_room.git
```

Premakni mapo v `htdocs` (XAMPP):
```
C:/xampp/htdocs/gamblingRoom/
```

Zaženi Apache in odpri v brskalniku:
```
http://localhost/gamblingRoom/index.php
```

---

## 👤 Avtor

Gaj Čermelj, 4.RA
