# Donnalucata Openwater, demo

Demo per ASD Water Sun Comiso, dopo la risposta di Rosalba Rosano del 22/12/2026: vuole capire "di cosa stiamo parlando e del vantaggio che ne avrei". Per questo il centro della demo è la segreteria, non il sito dell'evento, che esiste già sul portale del circuito.

URL: `/donnalucata-openwater` e `/donnalucata-openwater/en`.

## Percorso da mostrare in call
1. `/bonifico`: la società sceglie atleti e gare, il QR si aggiorna.
2. `/segreteria`: si carica l'estratto conto di esempio e l'ordine appena creato risulta abbinato.
3. `/cosa-cambia`: confronto con il lavoro di oggi e stato di ogni funzione.

## Promesse della mail

| Promessa | Stato | Note |
|---|---|---|
| Pagamento quote accanto al portale FIN | ✅ | 4 km, Miglio, combinata |
| Carta | ✅ | Checkout condiviso, Stripe di prova, fino a 10 atleti |
| Bonifico con QR SEPA precompilato | ✅ | QR nel formato EPC, generato in `assets/qr.js` senza librerie |
| Riferimento unico per ordine | ✅ | `WSO27-XXXXX` |
| Abbinamento all'estratto conto | ⚠️ | Simulato nel browser con movimenti di esempio |
| Elenco con conteggio, incasso e ordine dei pagamenti | ⚠️ | Simulato, con esportazione CSV |
| Un ordine per tutta la società | ✅ | Senza limite con bonifico, 10 atleti con carta |
| Promemoria | ⚠️ | Si vede il testo, non parte nessuna email |
| Chiusura automatica al tetto | ✅ | Sui pagamenti con carta. La combinata occupa un posto in entrambe le gare |

## Scelte da conoscere
- **IBAN inventato.** ABI e CAB 00000 non esistono. Non inserire mai l'IBAN dell'associazione nella demo.
- **Nomi inventati.** Gli atleti delle start list ufficiali non vanno usati.
- **Tetto 250 per gara**, come nei due regolamenti PDF. La pagina del circuito indica 200 per la 4 km, ma dichiara che fa fede il PDF.
- **Premiazioni 4 km alle 12:30**, come nel PDF (la pagina del circuito indica 13:00).
- **Società di appartenenza:** nel modulo con carta usa il campo condiviso `city`, con etichetta cambiata nei file di lingua.
- **Dati del bonifico:** restano nel `localStorage` del browser. I pagamenti con carta non compaiono nella segreteria simulata.

## Da verificare
- Data 2027: non annunciata. Quote e orari sono quelli del 2026.
- L'app del circuito (`app.siciliaopenwater.com/iscrizioni`) richiede il login: non è verificato se gestisce già quote per altre tappe.
- Diritti d'uso di foto, percorsi e logo, presi dalla pagina ufficiale e dal regolamento.
- Compatibilità del QR con le singole app bancarie: il contenuto è stato letto correttamente con il decodificatore di macOS, non provato con un'app bancaria.

## Fonti
Pagina ufficiale https://siciliaopenwater.com/eventi/donnalucata/ e regolamenti 2026 in PDF.
