# Amis del Teàter — sito web

Codice del sito [amisdelteater.org](https://www.amisdelteater.org): un unico repository con il tema e i plugin dell'associazione. Ogni cartella si installa separatamente con **WP Pusher** usando il campo "Repository subdirectory".

| Cartella | Cosa è | Installazione in WP Pusher |
|---|---|---|
| `plugins/amis-coming-soon/` | Plugin "Coming soon": i visitatori vedono il sipario, chi ha fatto l'accesso o ha il link di anteprima vede il sito vero | Install Plugin · repository `monicavit164/amisdelteater` · branch `main` · subdirectory `plugins/amis-coming-soon` |
| `themes/amis-teater/` | Tema figlio di Ollie con lo stile di Amis | Install Theme · repository `monicavit164/amisdelteater` · branch `main` · subdirectory `themes/amis-teater` |

Push-to-Deploy è **spento** per tutti: il sito si aggiorna solo premendo "Update" in WP Pusher. Dopo ogni aggiornamento svuotare la cache di Aruba HiSpeed Cache.

Nel repository non vanno mai password, token o dati del database: il repository è pubblico.
