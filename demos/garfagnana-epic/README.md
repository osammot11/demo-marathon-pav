# Garfagnana EPIC 2027 — demo

Demo per Garfagnana EPIC A.S.D. (Gallicano, LU). Nasce dalla loro risposta del 18/12/2026 ("accettiamo volentieri la possibilità di visionare una demo gratuita") e dalla mail in cui avevamo indicato i problemi da risolvere.

URL: `/garfagnana-epic` (italiano) e `/garfagnana-epic/en`. Pagamenti di prova, nessuna email inviata, non è il sito ufficiale.

## Cosa risponde alla nostra mail

| Punto della mail | Stato | Dove si vede |
|---|---|---|
| Una sola base per tutti gli eventi, una pagina per evento, contenuti comuni aggiornati una volta | ✅ | Home, `/gare/epic-*`, pagina Winter |
| Tenda o ostello scelti nello stesso ordine | ✅ | EPIC tenda e ostello sono due opzioni dello stesso modulo, prezzo diverso |
| Prezzi che cambiano da soli a fine gennaio e fine febbraio | ✅ | `support.php`: scaglione calcolato sulla data (Europe/Rome). Vale per card, pagina evento, modulo e totale al pagamento |
| Contatori pubblici dei posti | ✅ | Card in home e pagina evento. Tetti: EPIC 200 (tenda e ostello insieme), ostello 130 letti, Day 200, Trail 250 |
| Chiusura automatica al raggiungimento dei posti | ✅ | A tetto raggiunto il modulo di quell'opzione si chiude. Il conteggio usa i biglietti pagati di questa demo |
| Tessera CSI evento (10 € EPIC, 5 € Day e Trail) | ✅ | "Non tesserato" aggiunge il supplemento al totale |
| Certificato medico caricato all'iscrizione | ✅ | Modulo condiviso; la verifica resta all'organizzazione |
| Più persone, un solo pagamento | ✅ | Fino a 10 partecipanti, ognuno con la sua gara |
| **Maglia (40 €) e salopette (60 €) nello stesso ordine** | ⚠️ | **Descritte ma non selezionabili.** La piattaforma condivisa non ha ancora extra a pagamento per partecipante |
| Incasso diretto su conto dell'associazione | ⚠️ | Descritto nella pagina "Come risponde alle vostre esigenze". Qui i pagamenti sono di prova |
| Collegamento con ENDU (fase 1 dell'offerta) | ℹ️ | Spiegato nella stessa pagina: sito con una pagina per evento e iscrizioni su ENDU; il flusso integrato è la fase 2 |

## Dati e fonti (garfagnanaepic.com, dicembre 2026)

- EPIC: 29–30 maggio 2027, 160 km / 6.000 m D+, tappe da 80 km, notte al Monte Argegna (tenda o ostello, 130 letti). Partenza sabato alle 8:00 da Gallicano.
- EPIC Day: 29 maggio, 65 km / 2.200 m D+. EPIC Trail: 29 maggio, 22 km / 1.100 m D+. EPIC Kids: 28 maggio, 10 km, 8–14 anni, 10 €.
- Quote per scaglione: EPIC tenda 110/120/130, ostello 125/135/145, Day 50/55/60, Trail 30/35/40. Iscrizioni dal 7 gennaio 2027 alle 00:01 al 23 maggio.
- Regole: maggiorenni, certificato agonistico (ciclismo o atletica), tessera CSI/FSN/EPS/DSA, nessun rimborso né congelamento.
- Winter 2026 (5–6 dicembre, Casone di Profecchia): 300 iscritti da 3 nazioni e 111 comuni.
- Foto e logo sono scaricati dal loro sito: **da confermare i diritti d'uso** prima di un uso diverso dalla demo.

## Come funziona il passaggio di scaglione

`support.php` legge l'ora corrente (Europe/Rome) e sceglie lo scaglione. Per provare un'altra data in locale:

```bash
GARFAGNANA_DEMO_NOW="2027-02-10 12:00" php artisan serve
```

Sul server la variabile non c'è e vale la data vera. Prima del 7 gennaio 2027 vale il primo scaglione.

## Limiti della piattaforma (da decidere con Tommaso)

1. **Extra a pagamento** (maglia, salopette): servono nel codice condiviso una scelta per partecipante, il prezzo e il totale nel checkout. Non modificato in questa demo.
2. **Scaglioni e tetti** sono qui calcolati nel manifest e in `support.php`. Se diventano una funzione della piattaforma, vanno spostati lì.
3. **Valuta:** il checkout condiviso è solo in euro. Va bene per questo evento.
4. **EPIC, tetto condiviso:** tenda e ostello condividono i 200 posti; il conteggio è sommato in `support.php`.
5. **Bug del modulo condiviso:** i radio della navetta ripetuti per ogni gara hanno lo stesso `name`. Non riguarda questa demo (navetta disattivata), ma resta da correggere.

## Da verificare prima di mostrarla

- Telefono e email ufficiali: in pagina c'è solo `info@garfagnanaepic.com`, già pubblico sul loro sito; il telefono rimanda al sito ufficiale.
- Regolamento di EPIC Day, Trail e Kids: non riportato; vale quello del sito ufficiale.
- Date 2027 di EPIC Winter ed EPIC Trail Winter: non annunciate, quindi nessuna quota.
- Orario e luogo del ritiro pettorali: non trovati sul sito, non inventati.

## Design

- Estetica ispirata a https://day1-run.webflow.io/ (scelta di Tommaso, 18/12/2026): fondo quasi nero, Outfit per testi e titoli, IBM Plex Mono solo per le etichette dei dati, linee sottili, barra fissa "Iscrizioni" in basso con il conto alla rovescia.
- Del marchio Garfagnana EPIC restano logo, foto e il verde `#42b63c` come unico accento. Il sito ufficiale usa invece Roboto Condensed maiuscolo.
- Rispetta le regole anti "aspetto AI" di `CLAUDE.md` (niente frecce, puntini, eyebrow, card ovunque, bordi colorati, blur).

## Struttura

- `manifest.php` — gare, quote, requisiti di iscrizione. Carica `support.php`.
- `support.php` — scaglioni di prezzo per data, conteggio posti, chiusura automatica.
- `lang/it`, `lang/en` — tutti i testi.
- `views/` — layout, home, evento, iscrizione, pagine (Winter, Come arrivare, Contatti, Privacy, Come risponde alle vostre esigenze).
- `assets/` — CSS, JS, favicon, immagini.
