# Amis del Teàter — tema figlio di Ollie

Tema del sito [amisdelteater.org](https://www.amisdelteater.org). È un **tema figlio** di [Ollie](https://wordpress.org/themes/ollie/): Ollie fornisce struttura, template e sezioni pronte; questo tema aggiunge solo lo stile di Amis.

## Stile

- **Colori** (`theme.json`): sfondo sabbia `#f2efeb` e `#e8e2dc`, testo `#1d1f25`, accento e pulsanti **rosso sipario `#a02c2c`** (hover `#7f2020`), più giallo luna, lavanda, menta, ruggine, palco e carta. Gli stessi nomi dei colori di Ollie (`primary`, `main`, `base`…) sono ridefiniti, così tutte le sezioni di Ollie prendono i colori di Amis.
- **Caratteri**: Londrina Solid per i titoli, Readex Pro per i testi. Entrambi sono **incorporati** nel tema (`assets/fonts/`, licenza OFL): niente Google Fonts.
- **Pulsanti** squadrati (raggio 2px), colonna di testo 740px, area larga 1040px.
- **Logo** ufficiale con la tendina: scuro nell'intestazione (`patterns/logo.php`), bianco nel piè di pagina (`patterns/logo-bianco.php`). File in `assets/logo/`.

## Struttura

```
style.css          intestazione del tema (Template: ollie) e pochi ritocchi CSS
theme.json         colori, caratteri, misure, stile di titoli e pulsanti
functions.php      carica style.css del tema figlio (Ollie carica solo il suo)
parts/header.html  intestazione: logo + menu
parts/footer.html  piè di pagina (usa patterns/footer.php)
patterns/          logo scuro, logo bianco, piè di pagina
assets/fonts/      Londrina Solid e Readex Pro (woff2) con licenze
assets/logo/       logo orizzontale e verticale, scuro e bianco
```

## Installazione

Richiede il tema **Ollie** installato (non attivo). Il tema sta nella cartella `themes/amis-teater/` del repository [`monicavit164/amisdelteater`](https://github.com/monicavit164/amisdelteater).

Con WP Pusher: **Install Theme**, repository `monicavit164/amisdelteater`, branch `main`, subdirectory `themes/amis-teater`, Push-to-Deploy disattivato. Poi **Aspetto → Temi → Attiva** "Amis del Teàter".
