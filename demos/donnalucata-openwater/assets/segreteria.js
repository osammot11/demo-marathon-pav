// Segreteria simulata: ordini, estratto conto e abbinamenti sono dati inventati, elaborati nel browser.
(() => {
  const root = document.querySelector('[data-office]');
  if (!root) return;
  const { locale, cap, prices, strings: s } = JSON.parse(document.getElementById('demo-config').textContent);
  const $ = name => root.querySelector('[data-' + name + ']');
  const lang = locale === 'en' ? 'en-GB' : 'it-IT';
  const money = v => new Intl.NumberFormat(lang, { style: 'currency', currency: 'EUR' }).format(v);
  const when = iso => new Intl.DateTimeFormat(lang, { day: '2-digit', month: '2-digit', hour: '2-digit', minute: '2-digit' }).format(new Date(iso));
  const fill = (text, values) => text.replace(/:(\w+)/g, (all, key) => key in values ? values[key] : all);
  const due = order => order.athletes.reduce((sum, a) => sum + prices[a.race], 0);
  const count = order => order.athletes.length + ' ' + (order.athletes.length === 1 ? s.athlete_one : s.athletes);
  const make = (tag, text, className) => { const node = document.createElement(tag); if (text !== undefined) node.textContent = text; if (className) node.className = className; return node; };
  const people = list => list.map(([name, race]) => ({ name, race }));

  const sampleOrders = () => [
    { ref: 'WSO27-C4RT8', team: 'Onda Blu Esempio', athletes: people([['Paolo Fittizio', '4km']]), paid: '2027-05-10T09:12', via: 'card' },
    { ref: 'WSO27-H7N2K', team: 'Nuotatori Prova Siracusa', athletes: people([['Elena Inventata', 'combinata'], ['Luca Inventato', '4km'], ['Rita Inventata', 'miglio']]) },
    { ref: 'WSO27-M3XQ9', team: 'Master Demo Catania', athletes: people([['Ivo Simulato', 'combinata'], ['Nora Simulata', 'combinata']]) },
    { ref: 'WSO27-T8VB4', team: 'Delfini di Fantasia', athletes: people([['Ada Campione', '4km'], ['Ugo Campione', 'miglio']]) },
    { ref: 'WSO27-P6JD5', team: 'Mare Finto Modica', athletes: people([['Tina Esempio', 'combinata']]) },
    { ref: 'WSO27-W2KE7', team: 'Boa Rossa Prova', athletes: people([['Dario Modello', 'miglio']]) },
    { ref: 'WSO27-Y9GA3', team: 'Vela Test Gela', athletes: people([['Mia Bozza', '4km'], ['Leo Bozza', '4km']]) },
  ];

  let orders, statement, notes, filter = '', own = null;
  try {
    const saved = JSON.parse(localStorage.getItem('donnalucata-demo-order'));
    if (saved && typeof saved.ref === 'string' && Array.isArray(saved.athletes) && saved.athletes.every(a => a.race in prices)) own = saved;
  } catch (error) { own = null; }

  const start = () => { orders = sampleOrders(); if (own) orders.push({ ...own, own: true }); statement = null; notes = {}; render(); };

  const load = () => {
    statement = [
      { at: '2027-05-11T08:40', payer: 'Nuotatori Prova Siracusa', reason: 'WSO27-H7N2K', amount: 105 },
      { at: '2027-05-11T15:05', payer: 'Nora Simulata', reason: 'quote gara wso27 m3xq9', amount: 90 },
      { at: '2027-05-12T10:22', payer: 'Mare Finto Modica', reason: 'WSO27-P6JD5', amount: 30 },
      { at: '2027-05-12T11:47', payer: 'Modello Dario', reason: 'gara a mare giugno', amount: 30 },
    ];
    if (own) statement.push({ at: '2027-05-13T09:30', payer: own.team, reason: own.ref, amount: due(own) });
    const clean = text => text.toUpperCase().replace(/[^A-Z0-9]/g, '');
    statement.forEach(move => {
      const order = orders.find(o => !o.paid && clean(move.reason).includes(clean(o.ref)));
      if (!order) { move.status = 'noref'; return; }
      move.order = order;
      if (move.amount < due(order)) { move.status = 'short'; return; }
      Object.assign(order, { paid: move.at, via: 'transfer' });
      move.status = 'matched';
    });
    render();
  };

  const table = (heads, body, className) => {
    const wrap = make('div', undefined, 'table-wrap'), node = make('table', undefined, 'office-table ' + (className || '')), head = make('tr');
    heads.forEach(h => head.append(make('th', h)));
    const thead = make('thead'), tbody = make('tbody');
    thead.append(head); body.forEach(row => tbody.append(row)); node.append(thead, tbody); wrap.append(node);
    return wrap;
  };
  const row = (cells, className) => { const tr = make('tr', undefined, className); cells.forEach(cell => { if (cell instanceof Node) { const td = make('td'); td.append(cell); tr.append(td); } else tr.append(make('td', cell)); }); return tr; };
  const teamName = order => order.team + (order.own ? ' (' + s.you + ')' : '');
  const paidRows = () => orders.filter(o => o.paid).sort((a, b) => a.paid.localeCompare(b.paid)).flatMap(o => o.athletes.map(a => ({ ...a, order: o })));

  function render() {
    const paid = orders.filter(o => o.paid), waiting = orders.filter(o => !o.paid), list = paidRows();
    const all = orders.reduce((sum, o) => sum + due(o), 0);
    const got = paid.reduce((sum, o) => sum + due(o), 0) + (statement || []).filter(m => m.status === 'short').reduce((sum, m) => sum + m.amount, 0);
    const seats = race => list.filter(a => a.race === race || a.race === 'combinata').length + ' ' + s.of + ' ' + cap;
    $('totals').replaceChildren(...[[s.expected, money(all)], [s.received, money(got)], [s.missing, money(all - got)], [s.confirmed4, seats('4km')], [s.confirmedM, seats('miglio')]].map(([label, value]) => { const box = make('div'); box.append(make('dt', label), make('dd', value)); return box; }));
    $('load').hidden = Boolean(statement); $('reset').hidden = !statement; $('csv').hidden = !statement;
    const open = (statement || []).filter(m => m.status !== 'matched');
    $('summary').textContent = statement ? fill(s.summary, { ok: statement.filter(m => m.status === 'matched' && !m.manual).length, all: statement.length, ko: open.length }) : '';

    const panels = [];
    const panel = (title, ...content) => { const node = make('section', undefined, 'office-panel'); node.append(make('h2', title), ...content); panels.push(node); };

    if (statement && open.length) panel(s.checks, ...open.map(move => {
      const box = make('div', undefined, 'check-row'), order = move.order;
      if (move.status === 'short') {
        const values = { team: teamName(order), paid: money(move.amount), due: money(due(order)), diff: money(due(order) - move.amount), ref: order.ref };
        box.append(make('p', fill(s.check_short, values)));
        if (notes[order.ref]) box.append(make('p', fill(s.check_short_done, values), 'message'));
        else { const button = make('button', s.check_short_btn, 'button button-line button-small'); button.type = 'button'; button.addEventListener('click', () => { notes[order.ref] = true; render(); }); box.append(button); }
      } else {
        const match = orders.find(o => !o.paid && !o.own && due(o) === move.amount);
        if (!match) { box.append(make('p', move.payer + ', ' + money(move.amount))); return box; }
        box.append(make('p', fill(s.check_noref, { paid: money(move.amount), payer: move.payer, team: match.team })));
        const button = make('button', fill(s.check_noref_btn, { team: match.team }), 'button button-line button-small'); button.type = 'button';
        button.addEventListener('click', () => { Object.assign(match, { paid: move.at, via: 'transfer' }); Object.assign(move, { status: 'matched', order: match, manual: true }); render(); });
        box.append(button);
      }
      return box;
    }));

    panel(s.statement, statement
      ? table([s.date, s.payer, s.reason, s.amount, s.result], statement.map(m => row([when(m.at), m.payer, m.reason, money(m.amount), make('span', m.status === 'matched' ? s.matched + ' ' + m.order.team : s[m.status], 'result ' + (m.status === 'matched' ? 'is-ok' : 'is-check'))], m.order && m.order.own ? 'is-own' : '')))
      : make('p', s.statement_empty));

    // Il tetto vale per ogni gara: con il filtro il numero in elenco è la posizione in quella gara. La combinata conta in tutte e due.
    const shown = filter ? list.filter(a => a.race === filter || a.race === 'combinata') : list;
    const label = make('label', s.filter, 'office-filter'), select = make('select');
    [['', s.all_races], ['4km', s.filter4], ['miglio', s.filterM]].forEach(([value, text]) => select.add(new Option(text, value, false, value === filter)));
    select.addEventListener('change', () => { filter = select.value; render(); $('panels').querySelector('.office-filter select').focus(); });
    label.append(select);
    panel(s.paid_list, label, table([s.position, s.athlete, s.team, s.race, s.via, s.date], shown.map((a, i) => row([String(i + 1), a.name, teamName(a.order), s.races[a.race], s[a.order.via], when(a.order.paid)], a.order.own ? 'is-own' : ''))));

    panel(s.waiting, ...(waiting.length ? waiting.map(order => {
      const box = make('div', undefined, 'check-row'), key = 'r-' + order.ref;
      const partial = (statement || []).find(m => m.status === 'short' && m.order === order);
      const owed = money(due(order) - (partial ? partial.amount : 0)) + (partial ? ' ' + s.partial : '');
      box.append(make('p', [teamName(order), count(order), owed, order.ref].join(', ')));
      if (notes[key]) box.append(make('p', fill(s.reminder, { team: order.team, due: money(due(order)), n: count(order), ref: order.ref }), 'message'));
      else if (!partial) { const button = make('button', s.remind, 'button button-line button-small'); button.type = 'button'; button.addEventListener('click', () => { notes[key] = true; render(); }); box.append(button); }
      return box;
    }) : [make('p', s.waiting_none)]));
    $('panels').replaceChildren(...panels);
  }

  $('load').addEventListener('click', load);
  $('reset').addEventListener('click', start);
  $('csv').addEventListener('click', () => {
    // Un valore che inizia con = + - @ verrebbe letto da Excel come formula: l'apostrofo lo evita.
    const cell = value => '"' + String(value).replace(/^([=+\-@])/, "'$1").replace(/"/g, '""') + '"';
    const lines = [[s.position, s.athlete, s.team, s.race, s.via, s.date], ...paidRows().map((a, i) => [i + 1, a.name, a.order.team, s.races[a.race], s[a.order.via], when(a.order.paid)])];
    const link = make('a');
    link.href = URL.createObjectURL(new Blob(['\ufeff' + lines.map(line => line.map(cell).join(';')).join('\r\n')], { type: 'text/csv;charset=utf-8' }));
    link.download = s.csv_name + '.csv'; link.click(); URL.revokeObjectURL(link.href);
  });
  start();
})();
