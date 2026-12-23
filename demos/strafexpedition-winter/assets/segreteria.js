// Segreteria simulata di una gara (?gara=...): società, negozi e singoli inventati, più l'ordine appena provato. Tutto resta nel browser.
(() => {
  const root = document.querySelector('[data-office]');
  if (!root) return;
  const X = window.StrafeX, { s, make, fill, money, day, event } = X;
  const $ = name => root.querySelector('[data-' + name + ']');
  const RACES = event.races, KEYS = Object.keys(RACES), SHORT = 12;

  // Intestazione e regole della gara scelta.
  root.querySelector('h1').textContent = event.name;
  document.title = event.name + ' | ' + document.title.split(' | ')[0];
  $('lead').textContent = (event.open ? X.longDay(event.date) + ', ' + event.place + '. ' + s.ev_lead : event.place + '. ' + s.ev_prep_lead);
  document.querySelectorAll('.lang-link').forEach(link => { link.href += location.search; });
  const fees = value => typeof value === 'number' ? money(value) : KEYS.map(key => (KEYS.length > 1 ? RACES[key] + ' ' : '') + money(value[key])).join(', ');
  const rows = event.tiers.map(tier => [fill(s.ev_fee_until, { date: day(tier.until) }), fees(tier.fees)]);
  event.clubs.forEach(club => rows.push([fill(s.ev_club_from, { n: club.min }), fees(club.fees) + (club.until ? ', ' + fill(s.ev_until, { date: day(club.until) }) : '')]));
  rows.push([s.ev_cap, event.cap ? String(event.cap) : s.ev_cap_none]);
  const settings = make('dl', null, 'status-rows');
  rows.forEach(([label, value]) => { const row = make('div'); row.append(make('dt', label), make('dd', value)); settings.append(row); });
  $('rules').append(make('h2', s.ev_rules), make('p', !event.open ? s.ev_rules_prep : event.club_applies ? s.ev_rules_text : s.ev_rules_text + ' ' + fill(s.ev_club_note, { date: day(event.tiers[0].until) }), 'panel-lead'), settings);
  if (!event.open) { root.querySelectorAll('[data-csv], [data-reset], [data-totals], [data-clubs], [data-todo], [data-list]').forEach(node => { node.hidden = true; }); return; }

  let orders, filter, notes, all;
  const start = () => {
    notes = {}; all = false; filter = { club: '', race: '', text: '' }; orders = X.ordersOf(event);
    render();
  };

  const people = () => orders.flatMap(order => order.athletes.map(a => ({ a, order })));
  const clubName = order => order.club ? order.club + (order.own ? ' (' + s.you + ')' : '') : '';
  const fullName = a => a.last + ' ' + a.first;
  const officialSection = a => a.section === 'leisure' || X.certTodo(a) ? s.leisure : s.competitive;
  const certState = a => ({ ok: s.valid, none: s.not_needed, done: s.delivered, missing: s.missing, expired: fill(s.expires, { date: a.cert && day(a.cert) }) })[X.cert(a)];

  function render() {
    const everyone = people(), todo = everyone.filter(({ a }) => X.certTodo(a));
    const count = race => everyone.filter(({ a }) => a.race === race).length;
    const money_in = orders.reduce((sum, o) => sum + X.total(o.athletes, o.early), 0);
    X.totals($('totals'), [[s.of_total, everyone.length + ' ' + s.of + ' ' + event.cap], ...KEYS.map(key => [RACES[key], count(key)]), [s.of_money, money(money_in)], [s.of_certs, todo.length]]);
    clubs(); certificates(todo); list();
  }

  function clubs() {
    const rows = orders.filter(o => o.club).map(order => {
      const n = order.athletes.length, need = order.athletes.filter(a => a.section !== 'leisure'), ok = need.filter(a => !X.certTodo(a)).length;
      const see = X.button(s.see, 'plain-button', () => { filter = { club: order.code, race: '', text: '' }; all = false; list(); $('list').scrollIntoView({ block: 'start' }); $('list').querySelector('select').focus({ preventScroll: true }); });
      see.setAttribute('aria-label', s.see + ', ' + order.club);
      return { own: order.own, cells: [clubName(order), String(n), KEYS.map(key => order.athletes.filter(a => a.race === key).length).join(' + '), X.isClub(n, order.early) ? s.rate_c : s.rate_s, money(X.total(order.athletes, order.early)), ok + ' ' + s.of + ' ' + need.length, see] };
    });
    const heads = [s.club, s.of_total, KEYS.map(key => RACES[key]).join(' + '), s.rate, s.paid, s.certs, ''];
    $('clubs').replaceChildren(make('h2', s.of_clubs), X.grid(heads, rows, 'is-clubs'));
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
        const item = make('li'), mark = X.button(s.mark, 'plain-button', () => { X.deliver(a); render(); });
        mark.setAttribute('aria-label', s.mark + ', ' + fullName(a));
        item.append(make('span', (order.club ? fullName(a) + ', ' : '') + RACES[a.race] + ', ' + certState(a)), mark); items.append(item);
      });
      block.append(items);
      if (notes[order.code]) block.append(make('p', order.club ? fill(s.reminder, { club: order.club, names: names.join(', '), event: event.name, date: X.longDay(event.date) }) : fill(s.reminder_single, { names: order.athletes[0].first, event: event.name, date: X.longDay(event.date) }), 'message'));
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
      result.replaceChildren(make('p', found.length === 1 ? s.result_one : fill(s.results, { n: found.length }), 'list-count'), X.grid([s.athlete, s.race, s.category, s.section, s.cert, s.club, s.channel], shown.map(({ a, order }) => ({ own: order.own, cells: [fullName(a), RACES[a.race], X.category(a), officialSection(a), make('span', certState(a), X.certTodo(a) ? 'is-check' : ''), order.club || '-', order.channel === 'shop' ? s.shop : s.online] })), 'is-people'));
      if (shown.length < found.length) result.append(X.button(fill(s.more, { n: found.length }), 'button button-line button-small list-more', () => { all = true; rows(); }));
    }
    rows();
    box.replaceChildren(make('h2', s.list), controls, result);
  }

  $('reset').addEventListener('click', () => { X.forget(); start(); });
  $('csv').addEventListener('click', () => {
    const lines = [[s.last, s.first, s.sex, s.birth_year, s.category, s.race, s.section, s.club, s.code], ...people().sort((p, q) => p.a.race.localeCompare(q.a.race) || fullName(p.a).localeCompare(fullName(q.a))).map(({ a, order }) => [a.last, a.first, a.sex, a.dob.slice(0, 4), X.category(a), RACES[a.race], officialSection(a), order.club || '', order.code])];
    X.download(event.slug + '-' + s.csv_name, lines);
  });
  start();
})();
