# StrafeXpedition Winter 2027, demo

Demo per UISP Vicenza, chiesta da Franco Morello il 21/12/2026 insieme a una proposta economica per il circuito annuale. Chiede "particolare attenzione alla gestione delle iscrizioni cumulative delle società sportive e dei gruppi": per questo il centro della demo è l'iscrizione società, seguita dalla segreteria.

URL: `/strafexpedition-winter` e `/strafexpedition-winter/en`.

## Percorso da mostrare in call
1. `/societa`: si parte da 11 atleti inventati. Aggiungendone uno la quota passa a quella società per tutti. "Incolla da Excel" ha un elenco di esempio con una riga sbagliata.
2. Pagamento simulato e ricevuta unica.
3. `/segreteria`: l'ordine appena provato compare tra le società. Certificati da sistemare, promemoria, file CSV per il cronometraggio.
4. `/vostre-richieste`: i punti della mail e lo stato di ogni funzione.

## Richieste della mail

| Richiesta | Stato | Note |
|---|---|---|
| Iscrizioni cumulative di società e gruppi | ⚠️ | Calcolo, controlli e importazione funzionano nel browser. Invio e pagamento sono simulati |
| Certificati medici | ✅ / ⚠️ | Caricamento nel modulo singolo; stato e promemoria simulati in segreteria |
| Pagamenti | ✅ / ⚠️ | Singoli con carta Stripe di prova; società con pagamento simulato |
| Integrazione cronometraggio | ⚠️ | Esportazione CSV, non un collegamento automatico |
| Costi, commissioni, assistenza | nel preventivo | Nessun prezzo di Produce a Value nella demo |

## Scelte da conoscere
- **Perché la società è simulata:** il checkout condiviso accetta al massimo 10 partecipanti e non ha una quota di gruppo. La quota società parte da 12.
- **Accordo con Sport Dolomiti:** vale per tutto il 2027. La demo parla di gestione futura e rimanda alle iscrizioni ufficiali.
- **Date:** la quota società vale fino al 24 gennaio 2027. In `/societa` si può scegliere "entro il 24" o "dal 25 gennaio". Il modulo singolo cambia quota da solo. `STRAFEX_DEMO_NOW=2027-02-01` simula una data.
- **Tetto unico di 500:** conta le iscrizioni singole pagate nella demo. A 500 il modulo si chiude. Il controllo avviene all'invio, quindi un ordine di più persone inviato con pochi posti liberi può superare il tetto.
- **Certificato facoltativo all'iscrizione**, come da regolamento (si può consegnare al ritiro del pettorale). `site.js` corregge lo script condiviso, che lo renderebbe obbligatorio.
- **Grafica:** il riferimento scelto da Tommaso è day1-run.webflow.io (fondo quasi nero, Outfit, titoli grandi, pulsanti bianchi, barra fissa con la prossima gara). Del marchio restano logo, foto e il rosso. Il checkout e la ricevuta sono chiari perché il modulo carta di Stripe è chiaro.
- **Nomi inventati** per atleti e società. L'elenco società resta nel `localStorage` del browser.

## Da verificare con l'organizzazione
- Il sito ufficiale indica edizioni diverse (11ª, 12ª, 13ª) e tempi massimi diversi per la 10K: non sono riportati.
- Dislivello: 570 e 850 m sul sito ufficiale, 532 e 863 m su Sport Dolomiti. Usati i primi.
- Diritti d'uso di logo, foto e mappe, presi dal sito ufficiale.

## Fonti
https://www.strafexpedition.it/strafexpedition-winter-ghel/ e https://sportdolomiti.it/ds_event/strafexpeditionw_27
