# Demo Maratone — istruzioni per Claude

Un'unica installazione Laravel serve più demo di eventi sportivi in `demos/{slug}/`. Il flusso completo per costruirne una è in `.claude/commands/demo.md` (comando `/demo`). Qui sotto le regole di design che valgono per ogni demo.

## Design: niente aspetto "fatto con l'AI"

Tommaso ha bocciato la demo Garfagnana EPIC perché "si vede che è fatta con l'AI". Questi 20 segnali non devono comparire in nessuna demo. Prima di consegnare, ripassa la lista sulla pagina vera nel browser, non solo sul codice.

1. **Frecce sui pulsanti.** Niente `→`, `←`, `↗` nei pulsanti, nei link "torna a" o nei link esterni. Il testo del pulsante basta.
2. **Puntini tra le parole.** Niente `·` come separatore ("Edizione 13 · Gallicano · Maggio"). Usa virgole o frasi vere.
3. **Eyebrow ovunque.** Niente etichette piccole in maiuscolo sopra ogni titolo. Le etichette mono/maiuscole vanno bene solo come intestazioni di dati (Data, Distanza, Quota) dentro tabelle o righe di dati.
4. **Sfondi crema.** Niente beige/crema/sabbia (`#f6f3ea` e simili). Bianco, nero o un grigio neutro.
5. **Una parola in corsivo nel titolo.** Niente `<em>` o colore diverso su una sola parola del titolo. Se il titolo ha due righe, la seconda può essere in un tono più spento, intera.
6. **Icone sparkle.** Niente ✦ ✨ stelline o icone decorative "magiche".
7. **Tutto in una card.** Non mettere ogni contenuto in un riquadro con bordo e sfondo. Preferisci righe separate da linee sottili, tabelle, testo libero. Le card restano solo dove servono davvero (per esempio un evento con foto e dati).
8. **La parola "quiet".** Mai "quiet", "tranquillo", "silenzioso" come aggettivo di design o di copy.
9. **Sezioni numerate.** Niente "01 / Gli eventi", "02 / Quote".
10. **Pallini verdi pulsanti.** Niente indicatori "live" animati.
11. **Bagliori sfocati dietro l'hero.** Niente glow, `radial-gradient` decorativi, `backdrop-filter: blur`.
12. **Instrument Serif.** Non usarlo (né serif "editoriali" di moda per sembrare eleganti).
13. **Bordi sinistri colorati.** Niente `border-left` colorato su callout, note o card. Vale anche per i bordi superiori colorati spessi sulle card.
14. **Tre card con icona in fila.** Niente griglie di tre riquadri icona + titolo + testo.
15. **Pill sopra il titolo.** Niente badge/pill o kicker sopra l'H1.
16. **La parola "real".** Mai "real" / "reale" / "vero" come rafforzativo ("nessun addebito reale", "dati reali", "in tempo reale"). Riformula: "non viene addebitato nulla", "i tuoi dati personali", "si aggiorna a ogni iscrizione".
17. **Statistiche inventate.** Niente fascia di numeri grandi ("5 eventi", "300+ atleti") se non è un dato pubblicato dall'organizzatore e utile in quel punto. Mai numeri inventati.
18. **Frasi di due parole.** Niente frammenti a effetto ("Un solo modulo. Zero pensieri."). Scrivi frasi complete. Titoli brevi vanno bene, ma non slogan spezzati.
19. **Sezioni che compaiono allo scroll.** Niente fade-in, slide-in o IntersectionObserver per animare l'ingresso delle sezioni.
20. **Dithering.** Niente texture a puntini, grana o retini decorativi.

### Come applicarle
- Parti dal marchio dell'evento (logo, colori, foto vere), non da un template.
- Copy in italiano naturale, da organizzatore che parla ai partecipanti. Niente marketing gonfio, niente frasi da landing page.
- Pulsanti: un'azione principale per blocco, testo chiaro ("Iscriviti", "Dettagli e iscrizione").
- Riferimento estetico apprezzato da Tommaso: https://day1-run.webflow.io/ (fondo quasi nero, sans geometrica in minuscolo, titoli grandi con spaziatura stretta, linee sottili, etichette mono solo nei dati, barra fissa con la prossima iscrizione). Usalo come direzione quando il marchio dell'evento lo permette; la demo `demos/garfagnana-epic/` è il primo esempio.
- Prima di consegnare: `grep` sui file della demo per `→ ← ↗ ·`, `eyebrow`, `border-left`, `blur`, `real`/`reale`, `<em>` nei titoli.

## Spaziature: niente elementi attaccati

Nella demo Garfagnana EPIC Tommaso ha trovato padding mancanti ed elementi attaccati. Regole da rispettare in ogni demo:

- **Intestazioni (hero) delle pagine interne:** il sottotitolo non tocca i pulsanti. Almeno 24-28px tra il testo e il gruppo di pulsanti. Se una regola azzera il margine del sottotitolo nella home, non deve valere anche per le altre intestazioni.
- **Allineamento:** il contenuto delle pagine interne parte dallo stesso margine sinistro dell'intestazione. Per limitare la larghezza del testo limita i figli (`.narrow-block > * { max-width }`), non centrare il contenitore.
- **Titoli dentro una sezione:** un H2 che segue un paragrafo, una tabella o un elenco ha spazio sopra (circa 48-56px). Nelle pagine interne i titoli non sono grandi quanto quelli delle sezioni della home.
- **Modulo di iscrizione condiviso:** i partial in `resources/views/demo` non hanno spazi propri, quindi vanno dati dal CSS della demo:
  - spazio sopra il blocco requisiti (`.eligibility-fields`) e tra il suo titolo e i campi;
  - spazio verticale tra le righe di `.form-grid` (almeno 16-18px) e attorno all'etichetta "Gara";
  - "Fino a 10 partecipanti" separato dal pulsante "Aggiungi un partecipante";
  - spazio attorno a codice sconto, blocco pagamento, consenso privacy e pulsante finale;
  - righe di riepilogo (`.registration-fact`) senza margini che si sommano.
- **Frecce del modulo condiviso:** il partial aggiunge `↗` al pulsante di pagamento e al link privacy. Finché non si corregge il codice condiviso, toglile dal JavaScript della demo.
- **Barra fissa in basso:** se c'è, l'intestazione della home ha abbastanza spazio sotto perché la barra non copra i pulsanti.
- **Come verificare:** nel browser, a 1280px e a 375px, guarda home, pagina evento, iscrizione (anche con due partecipanti), pagine interne e checkout. Uno script che misura lo spazio tra elementi fratelli aiuta: tutto ciò che sta sotto i 10-12px va guardato a occhio.
