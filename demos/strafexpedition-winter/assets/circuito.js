// Pannello del circuito, simulato: somma gli iscritti inventati di tutte le gare. Tutto resta nel browser.
(() => {
  const root = document.querySelector('[data-circuit]');
  if (!root) return;
  const X = window.StrafeX, { s, make, fill, money, day } = X, { urls, today } = X.config, SHORT = 6;
  const $ = name => root.querySelector('[data-' + name + ']');
  const open = X.events.filter(e => e.open);
  let data, showAll;

  const link = (text, href, name) => { const node = make('a', text, 'text-link'); node.href = href; node.setAttribute('aria-label', text + ', ' + name); return node; };
  const sum = (items, value) => items.reduce((total, item) => total + value(item), 0);
  const people = ({ event, orders }) => orders.flatMap(order => order.athletes.map(a => ({ a, order, event })));
  const paid = ({ event, orders }) => sum(orders, order => X.total(order.athletes, order.early, X.rulesOf(event)));
  const todo = entry => people(entry).filter(({ a, event }) => X.todoOn(a, event.date)).length;

  function render() {
    data = open.map(event => ({ event, orders: X.ordersOf(event) }));
    X.totals($('totals'), [[s.ci_open, open.length], [s.of_total, sum(data, d => people(d).length)], [s.of_money, money(sum(data, paid))], [s.of_certs, sum(data, todo)]]);
    races(); shared(); renewals();
  }

  function races() {
    const added = X.read(X.ADDED, []);
    const rows = [
      ...data.map(d => ({ cells: [title(d.event), day(d.event.date), people(d).length + ' ' + s.of + ' ' + d.event.cap, money(paid(d)), String(todo(d)), s.ci_is_open, link(s.ci_enter, urls.office + '?gara=' + d.event.slug, d.event.name)] })),
      ...X.events.filter(e => !e.open).map(e => ({ cells: [title(e), s.ci_no_date, '-', '-', '-', s.ci_is_prep, link(s.ci_enter_prep, urls.office + '?gara=' + e.slug, e.name)] })),
      ...added.map((e, i) => {
        const drop = X.button(s.ci_remove, 'plain-button', () => { X.write(X.ADDED, added.filter((_, at) => at !== i)); $('add-message').textContent = ''; races(); });
        drop.setAttribute('aria-label', s.ci_remove + ', ' + e.name);
        return { own: true, cells: [title(e), e.date ? day(e.date) : s.ci_no_date, e.cap ? '0 ' + s.of + ' ' + e.cap : '-', '-', '-', s.ci_is_prep, drop] };
      }),
    ];
    $('races').replaceChildren(make('h2', s.ci_races), X.grid([s.ci_race, s.ci_date, s.of_total, s.of_money, s.of_certs, s.ci_state, ''], rows, 'is-races'));
  }
  const title = e => { const box = make('span', e.name); if (e.place) box.append(make('small', e.place)); return box; };

  // Una riga per società: gli atleti di ogni gara, le persone contate una volta sola, il totale pagato.
  function shared() {
    const clubs = new Map();
    data.forEach((d, at) => d.orders.filter(order => order.club).forEach(order => {
      const name = order.club + (order.own ? ' (' + s.you + ')' : ''), club = clubs.get(name) || { name, own: order.own, counts: data.map(() => 0), people: new Set(), paid: 0 };
      club.counts[at] += order.athletes.length; club.paid += X.total(order.athletes, order.early, X.rulesOf(d.event)); order.athletes.forEach(a => club.people.add(X.person(a)));
      clubs.set(name, club);
    }));
    const rows = [...clubs.values()].map(club => ({ own: club.own, cells: [club.name, ...club.counts.map(n => n ? String(n) : '-'), String(club.people.size), money(club.paid)] }));
    $('shared').replaceChildren(make('h2', s.ci_clubs), make('p', s.ci_clubs_text, 'panel-lead'), X.grid([s.club, ...open.map(e => e.name), s.ci_people, s.paid], rows, 'is-shared'));
  }

  // Chi corre più gare con un certificato che scade tra l'una e l'altra.
  function renewals() {
    const runners = new Map();
    data.forEach(d => people(d).forEach(entry => { const key = X.person(entry.a); runners.set(key, [...(runners.get(key) || []), entry]); }));
    const found = [...runners.values()].map(entries => ({ a: entries[0].a, club: entries.map(e => e.order.club).find(Boolean), ok: entries.filter(e => X.certOn(e.a, e.event.date) === 'ok'), renew: entries.filter(e => X.certOn(e.a, e.event.date) === 'expired') }))
      .filter(r => r.ok.length && r.renew.length).sort((p, q) => p.a.cert.localeCompare(q.a.cert));
    const names = list => list.map(e => e.event.name).join(', ');
    const rows = (showAll ? found : found.slice(0, SHORT)).map(r => ({ cells: [r.a.last + ' ' + r.a.first, r.club || s.ci_alone, day(r.a.cert), names(r.ok), names(r.renew), (() => { const mark = X.button(s.ci_mark, 'plain-button', () => { X.deliver(r.a); render(); }); mark.setAttribute('aria-label', s.ci_mark + ', ' + r.a.last + ' ' + r.a.first); return mark; })()] }));
    const box = $('renewals');
    box.replaceChildren(make('h2', s.ci_certs), make('p', found.length ? s.ci_certs_text : s.ci_certs_none, 'panel-lead'));
    if (!found.length) return;
    box.append(X.grid([s.athlete, s.club, s.ci_expiry, s.ci_valid_for, s.ci_renew_for, ''], rows, 'is-renewals'));
    if (rows.length < found.length) box.append(X.button(fill(s.more, { n: found.length }), 'button button-line button-small list-more', () => { showAll = true; renewals(); }));
  }

  function deadlines() {
    const list = open.flatMap(e => [
      ...e.tiers.slice(0, -1).map(tier => ({ date: tier.until, event: e, text: e.clubs.some(club => club.until === tier.until) ? s.ci_dl_both : s.ci_dl_fee })),
      { date: e.date, event: e, text: fill(s.ci_dl_race, { place: e.place }) },
    ]).filter(item => item.date >= today).sort((p, q) => p.date.localeCompare(q.date)).slice(0, 5);
    const node = make('dl', null, 'status-rows deadline-rows');
    list.forEach(item => { const row = make('div'), text = make('dd'); text.append(make('strong', item.event.name), make('span', item.text)); row.append(make('dt', X.longDay(item.date)), text); node.append(row); });
    $('deadlines').hidden = !list.length;
    $('deadlines').replaceChildren(make('h2', s.ci_deadlines), node);
  }

  $('add').addEventListener('submit', submit => {
    submit.preventDefault();
    const form = submit.target, message = $('add-message'), value = name => form.elements[name].value.trim(), name = value('name'), added = X.read(X.ADDED, []);
    const problem = !name ? s.ci_need : [...X.events, ...added].some(e => e.name.toLowerCase() === name.toLowerCase()) ? s.ci_double : '';
    message.className = problem ? 'form-problem' : 'notice';
    if (problem) { message.textContent = problem; form.elements.name.focus(); return; }
    X.write(X.ADDED, [...added, { name, place: value('place'), date: value('date'), cap: Math.max(0, parseInt(value('cap'), 10) || 0) }]);
    form.reset(); races(); message.textContent = fill(s.ci_added, { name });
  });
  $('csv').addEventListener('click', () => X.download(s.ci_csv, [[s.ci_race, s.ci_date, s.last, s.first, s.sex, s.birth_year, s.race, s.section, s.club, s.code], ...data.flatMap(people).map(({ a, order, event }) => [event.name, day(event.date), a.last, a.first, a.sex, a.dob.slice(0, 4), event.races[a.race], a.section === 'leisure' || X.todoOn(a, event.date) ? s.leisure : s.competitive, order.club || '', order.code])]));
  const start = () => { showAll = false; $('add-message').textContent = ''; render(); };
  $('reset').addEventListener('click', () => { X.forget(); start(); });
  // Tornando indietro dalla segreteria di una gara, i conteggi si aggiornano.
  window.addEventListener('pageshow', event => { if (event.persisted) render(); });
  deadlines(); start();
})();
