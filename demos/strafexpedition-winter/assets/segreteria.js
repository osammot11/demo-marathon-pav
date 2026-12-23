// Segreteria simulata: società, negozi e singoli inventati, più l'ordine appena provato. Tutto resta nel browser.
(() => {
  const root = document.querySelector('[data-office]');
  if (!root) return;
  const X = window.StrafeX, { s, make, fill, money, day } = X, { cap, clubMin } = X.config;
  const $ = name => root.querySelector('[data-' + name + ']');
  const RACES = { '10k': '10K', '20k': '20K' }, SHORT = 12;

  // Nomi composti da due elenchi: cognomi di fantasia ispirati alla montagna.
  const LAST = ['Abetaia', 'Bivacchi', 'Cornice', 'Dossalto', 'Forcellino', 'Galaverna', 'Lamponi', 'Malgabella', 'Nevischio', 'Orsogna', 'Pendio', 'Rifugini', 'Slavini', 'Tornantes', 'Valanghino', 'Zoccolini'];
  const MEN = ['Aldo', 'Bruno', 'Carlo', 'Dino', 'Elia', 'Fabio', 'Gino', 'Ivan'], WOMEN = ['Ada', 'Bianca', 'Chiara', 'Diana', 'Elsa', 'Franca', 'Gaia', 'Irma'];
  let seed = 0;
  const invent = () => {
    const i = seed++, sex = i % 5 < 3 ? 'M' : 'F', two = n => String(n).padStart(2, '0');
    // Un certificato ogni undici manca, uno ogni diciassette scade prima della gara, uno ogni sette corre la non competitiva.
    const leisure = i % 7 === 3, cert = leisure || i % 11 === 5 ? '' : i % 17 === 8 ? '2027-01-' + two(10 + i % 15) : '2027-' + two(3 + i % 9) + '-' + two(1 + (i * 7) % 27);
    return { last: LAST[(i * 5 + Math.floor(i / 16)) % 16], first: (sex === 'M' ? MEN : WOMEN)[(i * 3 + Math.floor(i / 8)) % 8], sex, dob: (1957 + (i * 13) % 46) + '-' + two(1 + (i * 5) % 12) + '-' + two(1 + (i * 11) % 28), race: i % 3 === 0 ? '20k' : '10k', section: leisure ? 'leisure' : 'competitive', cert };
  };
  const group = n => Array.from({ length: n }, invent);

  let orders, filter, notes, all;
  const start = () => {
    seed = 0; notes = {}; all = false; filter = { club: '', race: '', text: '' };
    orders = [
      { code: 'SXW27-B4KT', club: 'Atletica Prova Altopiano', channel: 'club', early: true, athletes: group(16) },
      { code: 'SXW27-H8NC', club: 'Runners di Fantasia', channel: 'club', early: true, athletes: group(12) },
      { code: 'SXW27-M2QX', club: 'Gruppo Amici della Neve', channel: 'club', early: true, athletes: group(7) },
      ...Array.from({ length: 9 }, (_, i) => ({ code: 'SXW27-S' + (101 + i), channel: 'online', early: true, athletes: group(1) })),
      ...Array.from({ length: 6 }, (_, i) => ({ code: 'SXW27-N' + (201 + i), channel: 'shop', early: true, athletes: group(1) })),
    ];
    try {
      const own = JSON.parse(localStorage.getItem(X.KEY));
      if (own && Array.isArray(own.athletes) && own.athletes.length) orders.unshift({ ...own, channel: 'club', own: true, athletes: own.athletes.map(a => ({ ...a })) });
    } catch (error) { /* nessun ordine salvato */ }
    render();
  };

  const people = () => orders.flatMap(order => order.athletes.map(a => ({ a, order })));
  const clubName = order => order.club ? order.club + (order.own ? ' (' + s.you + ')' : '') : '';
  const fullName = a => a.last + ' ' + a.first;
  const officialSection = a => a.section === 'leisure' || X.certTodo(a) ? s.leisure : s.competitive;
  const certState = a => ({ ok: s.valid, none: s.not_needed, done: s.delivered, missing: s.missing, expired: fill(s.expires, { date: a.cert && day(a.cert) }) })[X.cert(a)];

  // Le celle portano l'intestazione in data-label: da telefono la tabella diventa un elenco.
  const table = (heads, rows, className) => {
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

  function render() {
    const everyone = people(), todo = everyone.filter(({ a }) => X.certTodo(a));
    const count = race => everyone.filter(({ a }) => a.race === race).length;
    const money_in = orders.reduce((sum, o) => sum + X.total(o.athletes, o.early), 0);
    $('totals').replaceChildren(...[[s.of_total, everyone.length + ' ' + s.of + ' ' + cap], ['10K', count('10k')], ['20K', count('20k')], [s.of_money, money(money_in)], [s.of_certs, todo.length]].map(([label, value]) => { const box = make('div'); box.append(make('dt', label), make('dd', value)); return box; }));
    clubs(); certificates(todo); list();
  }

  function clubs() {
    const rows = orders.filter(o => o.club).map(order => {
      const n = order.athletes.length, need = order.athletes.filter(a => a.section !== 'leisure'), ok = need.filter(a => !X.certTodo(a)).length;
      const see = X.button(s.see, 'plain-button', () => { filter = { club: order.code, race: '', text: '' }; all = false; list(); $('list').scrollIntoView({ block: 'start' }); $('list').querySelector('select').focus({ preventScroll: true }); });
      see.setAttribute('aria-label', s.see + ', ' + order.club);
      return { own: order.own, cells: [clubName(order), String(n), order.athletes.filter(a => a.race === '10k').length + ' + ' + order.athletes.filter(a => a.race === '20k').length, X.isClub(n, order.early) ? s.rate_c : s.rate_s, money(X.total(order.athletes, order.early)), ok + ' ' + s.of + ' ' + need.length, see] };
    });
    const heads = [s.club, s.of_total, s.mix, s.rate, s.paid, s.certs, ''];
    $('clubs').replaceChildren(make('h2', s.of_clubs), table(heads, rows, 'is-clubs'));
  }

  function certificates(todo) {
    const blocks = [];
    orders.forEach(order => {
      const mine = todo.filter(item => item.order === order);
      if (!mine.length) return;
      const block = make('div', null, 'todo-block'), head = make('div', null, 'todo-head');
      head.append(make('h3', order.club ? clubName(order) : fullName(order.athletes[0])));
      const names = mine.map(({ a }) => fullName(a));
      if (!notes[order.code]) head.append(X.button(s.remind, 'button button-line button-small', () => { notes[order.code] = true; render(); }));
      block.append(head);
      const items = make('ul');
      mine.forEach(({ a }) => {
        const item = make('li'), mark = X.button(s.mark, 'plain-button', () => { a.delivered = true; render(); });
        mark.setAttribute('aria-label', s.mark + ', ' + fullName(a));
        item.append(make('span', (order.club ? fullName(a) + ', ' : '') + RACES[a.race] + ', ' + certState(a)), mark); items.append(item);
      });
      block.append(items);
      if (notes[order.code]) block.append(make('p', order.club ? fill(s.reminder, { club: order.club, names: names.join(', ') }) : fill(s.reminder_single, { names: order.athletes[0].first }), 'message'));
      blocks.push(block);
    });
    $('todo').replaceChildren(make('h2', s.todo_title), make('p', blocks.length ? s.todo_text : s.todo_none, 'panel-lead'), ...blocks);
  }

  function list() {
    const box = $('list');
    const pick = (label, options, key) => {
      const wrap = make('label', label), node = make('select');
      options.forEach(([value, text]) => node.add(new Option(text, value, false, value === filter[key])));
      node.addEventListener('change', () => { filter[key] = node.value; rows(); });
      wrap.append(node); return wrap;
    };
    const search = make('label', s.search), text = Object.assign(make('input'), { type: 'search', value: filter.text });
    text.addEventListener('input', () => { filter.text = text.value; rows(); });
    search.append(text);
    const controls = make('div', null, 'list-filters'), result = make('div');
    controls.append(pick(s.show, [['', s.all], ...orders.filter(o => o.club).map(o => [o.code, clubName(o)]), ['online', s.online], ['shop', s.shop]], 'club'), pick(s.race, [['', s.all], ...Object.entries(RACES)], 'race'), search);
    function rows() {
      const words = filter.text.trim().toLowerCase();
      const found = people().filter(({ a, order }) => (!filter.club || filter.club === order.code || filter.club === order.channel) && (!filter.race || filter.race === a.race) && (!words || (fullName(a) + ' ' + (order.club || '')).toLowerCase().includes(words)));
      const shown = all || filter.club ? found : found.slice(0, SHORT);
      result.replaceChildren(make('p', found.length === 1 ? s.result_one : fill(s.results, { n: found.length }), 'list-count'), table([s.athlete, s.race, s.category, s.section, s.cert, s.club, s.channel], shown.map(({ a, order }) => ({ own: order.own, cells: [fullName(a), RACES[a.race], X.category(a), officialSection(a), make('span', certState(a), X.certTodo(a) ? 'is-check' : ''), order.club || '-', order.channel === 'shop' ? s.shop : s.online] })), 'is-people'));
      if (shown.length < found.length) result.append(X.button(fill(s.more, { n: found.length }), 'button button-line button-small list-more', () => { all = true; rows(); }));
    }
    rows();
    box.replaceChildren(make('h2', s.list), controls, result);
  }

  $('reset').addEventListener('click', start);
  $('csv').addEventListener('click', () => {
    // Un valore che inizia con = + - @ verrebbe letto da Excel come formula: l'apostrofo lo evita.
    const cell = value => '"' + String(value).replace(/^([=+\-@])/, "'$1").replace(/"/g, '""') + '"';
    const lines = [[s.last, s.first, s.sex, s.birth_year, s.category, s.race, s.section, s.club, s.code], ...people().sort((p, q) => p.a.race.localeCompare(q.a.race) || fullName(p.a).localeCompare(fullName(q.a))).map(({ a, order }) => [a.last, a.first, a.sex, a.dob.slice(0, 4), X.category(a), RACES[a.race], officialSection(a), order.club || '', order.code])];
    const link = make('a');
    link.href = URL.createObjectURL(new Blob(['\ufeff' + lines.map(line => line.map(cell).join(';')).join('\r\n')], { type: 'text/csv;charset=utf-8' }));
    link.download = s.csv_name + '.csv'; link.click(); setTimeout(() => URL.revokeObjectURL(link.href), 1000);
  });
  start();
})();
