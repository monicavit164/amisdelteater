# Amis del Teàter — Coming soon

Plugin WordPress del sito [amisdelteater.org](https://www.amisdelteater.org).

Finché la modalità è attiva:

- **i visitatori** vedono solo la pagina "Coming soon" (sipario, logo, luna), a qualsiasi indirizzo del sito;
- **chi ha fatto l'accesso** a WordPress vede e modifica il sito vero;
- **chi apre il link segreto di anteprima** vede il sito vero per 30 giorni da quel browser, senza account. In basso compare l'etichetta "Anteprima privata".

Bacheca, pagina di login, REST API, cron e AJAX non vengono toccati.

## Impostazioni

**Impostazioni → Coming soon** in bacheca:

- aprire il sito a tutti / richiudere il sipario;
- copiare il link di anteprima;
- creare un nuovo link (quello vecchio smette subito di funzionare).

Il token del link è generato all'attivazione e vive solo nel database del sito: non è mai nel repository.

## Cache

Le pagine viste da chi ha fatto l'accesso o ha il link di anteprima vengono servite con `Cache-Control: no-store, private`, `X-Accel-Expires: 0` e `DONOTCACHEPAGE`, così non possono finire nella cache pubblica. Dalla versione 1.0.1 anche la pagina Coming soon esce senza cache: la cache di Aruba non riconosce il cookie di anteprima e, se il sipario era in cache, lo serviva anche a chi aveva aperto il link segreto. Dopo aver aperto o chiuso il sipario, svuotare la cache di Aruba HiSpeed Cache.

## Struttura

```
amisdelteater.php         intestazione del plugin
includes/core.php         chi vede cosa, cookie di anteprima, barra in alto
includes/admin.php        pagina Impostazioni → Coming soon
templates/coming-soon.php la pagina pubblica (autonoma, senza tema)
assets/                   CSS, JS e font Londrina Solid (licenza OFL, in assets/fonts/OFL.txt)
```

## Installazione

Il plugin sta nella cartella `plugins/amis-coming-soon/` del repository [`monicavit164/amisdelteater`](https://github.com/monicavit164/amisdelteater). Su WordPress la sua cartella resta `wp-content/plugins/amisdelteater/` (nome del repository), con file principale `amisdelteater.php`.

Con WP Pusher: **Install Plugin** (o **Edit plugin** se è già installato), repository `monicavit164/amisdelteater`, branch `main`, subdirectory `plugins/amis-coming-soon`, Push-to-Deploy disattivato.
