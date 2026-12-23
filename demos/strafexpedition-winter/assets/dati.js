// Funzioni comuni a iscrizione società e segreteria: quote, certificati, categorie. Nessun dato lascia il browser.
window.StrafeX = (() => {
  const config = JSON.parse(document.getElementById('demo-config').textContent);
  const { locale, fees, clubMin, raceDay, strings: s } = config;
  const lang = locale === 'en' ? 'en-GB' : 'it-IT';
  const KEY = 'strafexpedition-demo-order';
  const money = v => new Intl.NumberFormat(lang, { style: 'currency', currency: 'EUR', minimumFractionDigits: 0 }).format(v);
  const day = iso => iso.split('-').reverse().join('/');
  const fill = (text, values) => text.replace(/:(\w+)/g, (all, key) => key in values ? values[key] : all);
  const make = (tag, text, className) => { const node = document.createElement(tag); if (text !== undefined && text !== null) node.textContent = text; if (className) node.className = className; return node; };
  const button = (text, className, action) => { const node = make('button', text, className); node.type = 'button'; node.addEventListener('click', action); return node; };

  // La quota società vale da 12 iscritti totali, solo entro il 24 gennaio. Dopo resta la quota individuale.
  const isClub = (count, early) => early && count >= clubMin;
  const table = (count, early) => isClub(count, early) ? fees.club : early ? fees.early : fees.late;
  const total = (athletes, early) => athletes.reduce((sum, a) => sum + table(athletes.length, early)[a.race], 0);

  // Il certificato deve essere valido il giorno della gara, non oggi.
  const cert = a => a.section === 'leisure' ? 'none' : a.delivered ? 'done' : !a.cert ? 'missing' : a.cert < raceDay ? 'expired' : 'ok';
  const certTodo = a => ['missing', 'expired'].includes(cert(a));
  const certText = a => ({ none: s.cert_none, done: s.cert_done, missing: s.cert_missing, expired: fill(s.cert_expired, { date: a.cert && day(a.cert) }), ok: fill(s.cert_ok, { date: a.cert && day(a.cert) }) })[cert(a)];

  // Categorie del regolamento, con l'età compiuta il giorno della gara.
  const age = dob => { const [y, m, d] = dob.split('-').map(Number), [ry, rm, rd] = raceDay.split('-').map(Number); return ry - y - (rm < m || (rm === m && rd < d) ? 1 : 0); };
  const category = a => { const years = age(a.dob); return (years >= 60 ? s.over60 : years >= 50 ? '50-59' : years >= 40 ? '40-49' : s.open_cat) + ' ' + a.sex; };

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

  return { config, s, KEY, money, day, fill, make, button, isClub, table, total, cert, certTodo, certText, category, parseDate, validDob, same };
})();
