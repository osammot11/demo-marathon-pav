// Funzioni comuni a iscrizione società, segreteria e circuito: quote, certificati, categorie, iscritti inventati. Nessun dato lascia il browser.
window.StrafeX = (() => {
  const config = JSON.parse(document.getElementById('demo-config').textContent);
  const { locale, strings: s } = config;
  // Nel pannello ogni gara porta le sue regole; la pagina per le società usa solo quelle della StrafeXpedition Winter.
  const events = config.events || [];
  const event = events.find(e => e.slug === new URLSearchParams(location.search).get('gara')) || events[0] || null;
  const rulesOf = e => ({ fees: { early: e.tiers[0].fees, late: e.tiers[e.tiers.length - 1].fees, club: e.clubs[0].fees }, clubMin: e.club_applies ? e.clubs[0].min : Infinity, raceDay: e.date });
  const rules = event ? rulesOf(event) : config, { raceDay } = rules;
  const lang = locale === 'en' ? 'en-GB' : 'it-IT';
  const KEY = 'strafexpedition-demo-order';
  const money = v => new Intl.NumberFormat(lang, { style: 'currency', currency: 'EUR', minimumFractionDigits: 0 }).format(v);
  const day = iso => iso.split('-').reverse().join('/');
  const fill = (text, values) => text.replace(/:(\w+)/g, (all, key) => key in values ? values[key] : all);
  const make = (tag, text, className) => { const node = document.createElement(tag); if (text !== undefined && text !== null) node.textContent = text; if (className) node.className = className; return node; };
  const button = (text, className, action) => { const node = make('button', text, className); node.type = 'button'; node.addEventListener('click', action); return node; };

  // La quota società vale da 12 iscritti totali, solo entro il 24 gennaio. Dopo resta la quota individuale.
  const isClub = (count, early, r = rules) => early && count >= r.clubMin;
  const table = (count, early, r = rules) => isClub(count, early, r) ? r.fees.club : early ? r.fees.early : r.fees.late;
  const total = (athletes, early, r = rules) => athletes.reduce((sum, a) => sum + table(athletes.length, early, r)[a.race], 0);

  // Il certificato deve essere valido il giorno della gara, non oggi.
  const certOn = (a, date) => a.section === 'leisure' ? 'none' : a.delivered ? 'done' : !a.cert ? 'missing' : a.cert < date ? 'expired' : 'ok';
  const todoOn = (a, date) => ['missing', 'expired'].includes(certOn(a, date));
  const cert = a => certOn(a, raceDay), certTodo = a => todoOn(a, raceDay);
  const certText = a => ({ none: s.cert_none, done: s.cert_done, missing: s.cert_missing, expired: fill(s.cert_expired, { date: a.cert && day(a.cert) }), ok: fill(s.cert_ok, { date: a.cert && day(a.cert) }) })[cert(a)];

  // Categorie del regolamento, con l'età compiuta il giorno della gara.
  const age = dob => { const [y, m, d] = dob.split('-').map(Number), [ry, rm, rd] = raceDay.split('-').map(Number); return ry - y - (rm < m || (rm === m && rd < d) ? 1 : 0); };
  const bands = race => (event && ((event.race_bands || {})[race] || event.bands)) || [];
  const category = a => { const years = age(a.dob), band = bands(a.race).find(([from]) => years >= from); return (band ? band[1] || fill(s.over, { n: band[0] }) : s.open_cat) + ' ' + a.sex; };

  // Accetta gg/mm/aaaa, gg-mm-aaaa, gg.mm.aaaa e aaaa-mm-gg. Restituisce null se la data non esiste.
  const parseDate = text => {
    const value = text.trim();
    let match = value.match(/^(\d{1,2})[\/.\-](\d{1,2})[\/.\-](\d{4})$/), y, m, d;
    if (match) [, d, m, y] = match.map(Number);
    else if ((match = value.match(/^(\d{4})-(\d{1,2})-(\d{1,2})$/))) [, y, m, d] = match.map(Number);
    else return null;
    const date = new Date(Date.UTC(y, m - 1, d));
    if (date.getUTCFullYear() !== y || date.getUTCMonth() !== m - 1 || date.getUTCDate() !== d) return null;
    return date.toISOString().slice(0, 10);
  };
  const validDob = iso => Boolean(iso) && iso > '1920-01-01' && iso < raceDay;
  const same = (a, b) => [a.last, a.first, a.dob].join('|').toLowerCase() === [b.last, b.first, b.dob].join('|').toLowerCase();

  // Iscritti inventati. La persona numero i è sempre la stessa, quindi chi corre più gare si riconosce. Cognomi di fantasia ispirati alla montagna.
  const LAST = ['Abetaia', 'Bivacchi', 'Cornice', 'Dossalto', 'Forcellino', 'Galaverna', 'Lamponi', 'Malgabella', 'Nevischio', 'Orsogna', 'Pendio', 'Rifugini', 'Slavini', 'Tornantes', 'Valanghino', 'Zoccolini'];
  const MEN = ['Aldo', 'Bruno', 'Carlo', 'Dino', 'Elia', 'Fabio', 'Gino', 'Ivan'], WOMEN = ['Ada', 'Bianca', 'Chiara', 'Diana', 'Elsa', 'Franca', 'Gaia', 'Irma'];
  const two = n => String(n).padStart(2, '0');
  const invent = (i, races) => {
    // Un certificato ogni undici manca, uno ogni diciassette scade a gennaio, uno ogni sette corre la non competitiva.
    const sex = i % 5 < 3 ? 'M' : 'F', leisure = i % 7 === 3, until = leisure || i % 11 === 5 ? '' : i % 17 === 8 ? '2027-01-' + two(10 + i % 15) : '2027-' + two(3 + i % 9) + '-' + two(1 + (i * 7) % 27);
    return { last: LAST[(i * 5 + Math.floor(i / 16)) % 16], first: (sex === 'M' ? MEN : WOMEN)[(i * 3 + Math.floor(i / 8)) % 8], sex, dob: (1957 + (i * 13) % 46) + '-' + two(1 + (i * 5) % 12) + '-' + two(1 + (i * 11) % 28), race: races[i % 3 === 0 ? races.length - 1 : 0], section: leisure ? 'leisure' : 'competitive', cert: until };
  };
  const read = (key, empty) => { try { return JSON.parse(localStorage.getItem(key)) || empty; } catch (error) { return empty; } };
  const write = (key, value) => { try { localStorage.setItem(key, JSON.stringify(value)); } catch (error) { /* archivio del browser non disponibile */ } };
  const person = a => [a.last, a.first, a.dob].join('|').toLowerCase();

  // Un certificato consegnato vale per la persona, quindi per tutte le sue gare.
  const DELIVERED = 'strafexpedition-demo-certificati', ADDED = 'strafexpedition-demo-gare';
  const deliver = a => { a.delivered = true; write(DELIVERED, [...new Set([...read(DELIVERED, []), person(a)])]); };
  const forget = () => [DELIVERED, ADDED].forEach(key => { try { localStorage.removeItem(key); } catch (error) { /* niente da togliere */ } });
  const ordersOf = e => {
    const races = Object.keys(e.races), done = read(DELIVERED, []);
    const orders = e.people.flatMap(([code, club, channel, from, n]) => {
      const group = Array.from({ length: n }, (_, i) => invent(from + i, races));
      return club ? [{ code: e.code + '-' + code, club, channel, early: true, athletes: group }] : group.map((a, i) => ({ code: e.code + '-' + code + (101 + i), channel, early: true, athletes: [a] }));
    });
    const own = e.slug === 'winter' && read(KEY, null);
    if (own && Array.isArray(own.athletes) && own.athletes.length) orders.unshift({ ...own, channel: 'club', own: true, athletes: own.athletes.map(a => ({ ...a })) });
    orders.forEach(order => order.athletes.forEach(a => { if (done.includes(person(a))) a.delivered = true; }));
    return orders;
  };

  // Le celle portano l'intestazione in data-label: da telefono la tabella diventa un elenco.
  const grid = (heads, rows, className) => {
    const node = make('table', null, 'office-table ' + className), head = make('tr'), thead = make('thead'), tbody = make('tbody');
    heads.forEach(text => head.append(make('th', text))); thead.append(head);
    rows.forEach(({ cells, own }) => {
      const tr = make('tr', null, own ? 'is-own' : '');
      cells.forEach((cell, i) => { const td = make(i ? 'td' : 'th'); if (!i) td.scope = 'row'; td.dataset.label = heads[i]; if (cell instanceof Node) td.append(cell); else td.textContent = cell; tr.append(td); });
      tbody.append(tr);
    });
    node.append(thead, tbody);
    return node;
  };
  const totals = (box, rows) => box.replaceChildren(...rows.map(([label, value]) => { const cell = make('div'); cell.append(make('dt', label), make('dd', value)); return cell; }));
  const longDay = iso => new Intl.DateTimeFormat(lang, { day: 'numeric', month: 'long', year: 'numeric', timeZone: 'UTC' }).format(new Date(iso + 'T00:00:00Z'));
  const download = (name, lines) => {
    // Un valore che inizia con = + - @ verrebbe letto da Excel come formula: l'apostrofo lo evita.
    const cell = value => '"' + String(value).replace(/^([=+\-@])/, "'$1").replace(/"/g, '""') + '"', link = make('a');
    link.href = URL.createObjectURL(new Blob(['\ufeff' + lines.map(line => line.map(cell).join(';')).join('\r\n')], { type: 'text/csv;charset=utf-8' }));
    link.download = name + '.csv'; link.click(); setTimeout(() => URL.revokeObjectURL(link.href), 1000);
  };

  // Scelta della gara in cima al pannello: la prima voce porta al circuito.
  const picker = document.querySelector('[data-event-select]');
  if (picker) picker.addEventListener('change', () => { location.href = picker.value; });

  return { events, event, rulesOf, certOn, todoOn, read, write, person, deliver, forget, ordersOf, grid, totals, longDay, download, ADDED, config, s, KEY, money, day, fill, make, button, isClub, table, total, cert, certTodo, certText, category, parseDate, validDob, same };
})();
