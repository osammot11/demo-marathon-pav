// Iscrizione di società e gruppi: elenco atleti, quota ricalcolata a ogni modifica, ricevuta. Il pagamento è simulato.
(() => {
  const root = document.querySelector('[data-club]');
  if (!root) return;
  const X = window.StrafeX, { s, make, fill, money, day } = X, { cap, office, clubMin } = X.config;
  const $ = name => root.querySelector('[data-' + name + ']');
  const RACES = { '10k': '10K', '20k': '20K' };

  const person = (last, first, sex, dob, race, cert = '', section = 'competitive') => ({ last, first, sex, dob, race, cert, section, file: '' });
  let athletes = [
    person('Pinetti', 'Alberto', 'M', '1974-05-18', '20k', '2027-10-02'),
    person('Quotalta', 'Beatrice', 'F', '1988-01-27', '10k', '2027-06-11'),
    person('Vallenera', 'Claudio', 'M', '1965-09-03', '10k', '2027-04-22'),
    person('Neveforte', 'Daniela', 'F', '1981-12-14', '20k', '2027-09-15'),
    person('Rampicorta', 'Enrico', 'M', '1992-07-08', '20k', '2027-01-20'),
    person('Scarpinelli', 'Federica', 'F', '1979-03-30', '10k', '2027-11-05'),
    person('Boscofitto', 'Giorgio', 'M', '1958-10-21', '10k', '', 'leisure'),
    person('Mulattieri', 'Ilaria', 'F', '1995-06-02', '20k', '2027-08-19'),
    person('Cengialta', 'Lorenzo', 'M', '1984-02-11', '20k', ''),
    person('Pascolini', 'Marta', 'F', '1970-08-25', '10k', '2027-05-07'),
    person('Ghiaccini', 'Nicola', 'M', '1990-04-16', '10k', '2027-12-01'),
  ];
  let editing = null, early = X.config.early; // editing: indice dell'atleta aperto, oppure 'new'

  $('name').value = s.sample_club; $('contact').value = s.sample_contact; $('email').value = s.sample_email;

  const field = (label, input) => { const node = make('label', label); node.append(input); return node; };
  const input = (type, value, props = {}) => Object.assign(document.createElement('input'), { type, value, autocomplete: 'off' }, props);
  const select = (options, value) => { const node = document.createElement('select'); options.forEach(([v, text]) => node.add(new Option(text, v, false, v === value))); return node; };

  function editor(index) {
    const a = index === 'new' ? person('', '', '', '', '10k') : athletes[index];
    const form = make('form', null, 'athlete-form');
    const last = input('text', a.last, { required: true, maxLength: 60 }), first = input('text', a.first, { required: true, maxLength: 60 });
    const sex = select([['', ''], ['M', 'M'], ['F', 'F']], a.sex); sex.required = true;
    const dob = input('date', a.dob, { required: true, min: '1920-01-02', max: '2027-02-06' });
    const race = select(Object.entries(RACES), a.race), section = select([['competitive', s.competitive], ['leisure', s.leisure]], a.section);
    const cert = input('date', a.cert), file = input('file', '', { accept: '.pdf,.jpg,.jpeg,.png' });
    const certFields = [field(s.cert_exp, cert), field(s.cert_file, file)];
    const sync = () => certFields.forEach(node => { node.hidden = section.value === 'leisure'; });
    section.addEventListener('change', sync); sync();
    const grid = make('div', null, 'form-grid');
    grid.append(field(s.last, last), field(s.first, first), field(s.sex, sex), field(s.dob, dob), field(s.race, race), field(s.section, section), ...certFields);
    const problem = make('p', '', 'form-problem'); problem.setAttribute('role', 'alert');
    const actions = make('div', null, 'actions'), save = make('button', s.save, 'button button-small'); save.type = 'submit';
    actions.append(save, X.button(s.cancel, 'button button-line button-small', () => { editing = null; render(); focusRow(index); }));
    form.append(grid, problem, actions);
    form.addEventListener('submit', event => {
      event.preventDefault();
      const next = { ...a, last: last.value.trim(), first: first.value.trim(), sex: sex.value, dob: dob.value, race: race.value, section: section.value, cert: section.value === 'leisure' ? '' : cert.value, file: section.value === 'leisure' ? '' : file.files[0]?.name || a.file };
      if (athletes.some((other, i) => i !== index && X.same(other, next))) { problem.textContent = s.double; return; }
      if (index === 'new') athletes.push(next); else athletes[index] = next;
      editing = null; notice(''); render(); focusRow(index === 'new' ? athletes.length - 1 : index);
    });
    setTimeout(() => last.focus(), 0);
    return form;
  }
  const focusRow = index => { const target = index === 'new' ? $('add') : $('athletes').children[index]?.querySelector('.plain-button'); target?.focus(); };
  const notice = text => { $('notice').textContent = text; };

  function row(a, index) {
    const item = make('li');
    if (editing === index) { item.className = 'is-open'; item.append(make('h3', a.last + ' ' + a.first), editor(index)); return item; }
    const who = make('div', null, 'athlete-who');
    who.append(make('strong', a.last + ' ' + a.first), make('span', a.sex + ', ' + day(a.dob)));
    const race = select(Object.entries(RACES), a.race);
    race.setAttribute('aria-label', s.race + ', ' + a.last + ' ' + a.first);
    race.addEventListener('change', () => { a.race = race.value; summary(); });
    const state = make('p', X.certText(a) + (a.file ? ', ' + a.file : ''), 'athlete-cert' + (X.certTodo(a) ? ' is-check' : ''));
    const tools = make('div', null, 'athlete-tools');
    const edit = X.button(s.edit, 'plain-button', () => { editing = index; render(); }), remove = X.button(s.remove, 'plain-button', () => { athletes.splice(index, 1); if (typeof editing === 'number') editing = null; render(); $('add').focus(); });
    edit.setAttribute('aria-label', s.edit + ' ' + a.last + ' ' + a.first); remove.setAttribute('aria-label', s.remove + ' ' + a.last + ' ' + a.first);
    tools.append(edit, remove);
    item.append(who, race, state, tools);
    return item;
  }

  function summary() {
    const n = athletes.length, club = X.isClub(n, early), rates = X.table(n, early), sum = X.total(athletes, early);
    const label = n + ' ' + (n === 1 ? s.athlete_one : s.athletes);
    $('count').textContent = n;
    const [title, text] = club
      ? [s.rate_club, fill(s.rate_club_text, { n, save: money(athletes.reduce((t, a) => t + X.config.fees.early[a.race], 0) - sum) })]
      : early ? [n === clubMin - 1 ? s.rate_missing_one : fill(s.rate_missing, { n: clubMin - n }), s.rate_missing_text] : [s.rate_late, s.rate_late_text];
    const box = $('rate');
    // Si riscrive solo se cambia, così i lettori di schermo annunciano il passaggio di quota una volta sola.
    if (box.textContent !== title + text) box.replaceChildren(make('strong', title), make('p', text));
    box.classList.toggle('is-club', club);
    $('lines').replaceChildren(...Object.keys(RACES).map(key => [key, athletes.filter(a => a.race === key).length]).filter(([, count]) => count).map(([key, count]) => {
      const line = make('div'); line.append(make('dt', RACES[key] + ', ' + count + ' x ' + money(rates[key])), make('dd', money(count * rates[key]))); return line;
    }));
    $('total').textContent = money(sum);
    const todo = athletes.filter(X.certTodo).length;
    $('certs').textContent = !n ? '' : todo === 1 ? s.certs_todo_one : todo ? fill(s.certs_todo, { n: todo }) : s.certs_all;
    $('bar-total').textContent = money(sum); $('bar-count').textContent = label;
    $('problem').textContent = '';
  }

  function render() {
    const rows = athletes.map(row);
    if (editing === 'new') { const item = make('li', null, 'is-open'); item.append(make('h3', s.athlete + ' ' + (athletes.length + 1)), editor('new')); rows.push(item); }
    $('athletes').replaceChildren(...rows);
    root.querySelectorAll('[data-period]').forEach(radio => { radio.checked = radio.value === (early ? 'early' : 'late'); });
    summary();
  }

  // Lettura dell'elenco: colonne separate da tabulazione (copia da Excel), punto e virgola o virgola.
  function readLines(text) {
    const good = [], bad = [];
    text.replace(/^\ufeff/, '').split(/\r?\n/).forEach((line, i) => {
      if (!line.trim()) return;
      const mark = line.includes('\t') ? '\t' : line.includes(';') ? ';' : ',';
      const [last = '', first = '', sex = '', dob = '', race = '', cert = ''] = line.split(mark).map(cell => cell.trim().replace(/^"(.*)"$/, '$1'));
      if (i === 0 && /^(cognome|surname|last name)$/i.test(last)) return; // riga di intestazione
      const fail = why => bad.push({ n: i + 1, why, line });
      if (!last || !first || !race) return fail(s.err_columns);
      if (!/^[mf]$/i.test(sex)) return fail(s.err_sex);
      const born = X.parseDate(dob);
      if (!X.validDob(born)) return fail(s.err_dob);
      const distance = race.toLowerCase().replace(/\s|km|k/g, '');
      if (!['10', '20'].includes(distance)) return fail(s.err_race);
      const until = cert ? X.parseDate(cert) : '';
      if (until === null) return fail(s.err_cert);
      const next = person(last, first, sex.toUpperCase(), born, distance + 'k', until);
      if ([...athletes, ...good].some(other => X.same(other, next))) return fail(s.err_double);
      good.push(next);
    });
    return { good, bad };
  }
  const openPaste = open => { $('paste').hidden = !open; $('paste-open').setAttribute('aria-expanded', String(open)); if (open) $('paste-text').focus(); };
  $('paste-open').addEventListener('click', () => openPaste($('paste').hidden));
  $('paste-close').addEventListener('click', () => { openPaste(false); $('paste-open').focus(); });
  $('paste-sample').addEventListener('click', () => { $('paste-text').value = s.paste_sample; $('paste-errors').replaceChildren(); });
  $('paste-file').addEventListener('change', async event => {
    const file = event.target.files[0];
    if (!file) return;
    // Excel in italiano salva i CSV in Windows-1252: se il testo non è UTF-8 valido si rilegge così.
    const bytes = await file.arrayBuffer();
    try { $('paste-text').value = new TextDecoder('utf-8', { fatal: true }).decode(bytes); } catch (error) { $('paste-text').value = new TextDecoder('windows-1252').decode(bytes); }
    event.target.value = '';
  });
  $('paste-add').addEventListener('click', () => {
    const { good, bad } = readLines($('paste-text').value);
    athletes.push(...good);
    notice(!good.length ? s.pasted_none : good.length === 1 ? s.pasted_one : fill(s.pasted, { n: good.length }));
    if (bad.length) {
      const list = make('ul'); bad.forEach(item => list.append(make('li', fill(s.line, item))));
      $('paste-errors').replaceChildren(make('p', s.paste_errors), list);
      $('paste-text').value = bad.map(item => item.line).join('\n');
    } else { $('paste-errors').replaceChildren(); $('paste-text').value = ''; if (good.length) openPaste(false); }
    render();
  });

  $('add').addEventListener('click', () => { editing = 'new'; notice(''); render(); $('athletes').lastElementChild.scrollIntoView({ block: 'center' }); });
  root.querySelectorAll('[data-period]').forEach(radio => radio.addEventListener('change', () => { early = radio.value === 'early'; summary(); }));

  $('pay').addEventListener('click', () => {
    const problem = editing !== null ? s.need_save : !$('name').value.trim() ? s.need_club : !athletes.length ? s.need_athletes : athletes.length > cap ? s.over_cap : '';
    $('problem').textContent = problem;
    if (problem) return;
    const order = { code: 'SXW27-' + Array.from(crypto.getRandomValues(new Uint8Array(4)), n => 'ABCDEFGHJKMNPQRSTUVWXYZ23456789'[n % 31]).join(''), club: $('name').value.trim(), contact: $('contact').value.trim(), early, date: new Date().toLocaleDateString('sv-SE'), athletes };
    try { localStorage.setItem(X.KEY, JSON.stringify(order)); } catch (error) { /* archivio del browser non disponibile: la ricevuta si vede lo stesso */ }
    receipt(order);
  });

  function receipt(order) {
    const box = $('done'), rates = X.table(order.athletes.length, order.early);
    const title = make('h1', s.done_title); title.tabIndex = -1;
    const actions = make('div', null, 'actions no-print'), link = make('a', s.to_office, 'button'); link.href = office;
    actions.append(link, X.button(s.print, 'button button-line', () => window.print()), X.button(s.again, 'plain-button', () => { box.hidden = true; $('editor').hidden = false; $('pay').focus(); }));
    const paper = make('div', null, 'receipt-paper');
    const facts = make('dl', null, 'facts');
    [[s.order, order.code], [s.club, order.club], [s.contact, order.contact || '-'], [s.rate, X.isClub(order.athletes.length, order.early) ? s.rate_c : s.rate_s]].forEach(([label, value]) => { const cell = make('div'); cell.append(make('dt', label), make('dd', value)); facts.append(cell); });
    const table = make('table', null, 'receipt-table'), head = make('tr'), body = make('tbody'), thead = make('thead');
    [s.athlete, s.race, s.fee].forEach(text => head.append(make('th', text))); thead.append(head);
    order.athletes.forEach(a => { const tr = make('tr'); tr.append(make('td', a.last + ' ' + a.first), make('td', RACES[a.race]), make('td', money(rates[a.race]))); body.append(tr); });
    const foot = make('tfoot'), sum = make('tr'), name = make('th', s.total); name.colSpan = 2; sum.append(name, make('td', money(X.total(order.athletes, order.early)))); foot.append(sum);
    table.append(thead, body, foot);
    paper.append(make('h2', s.receipt), make('p', fill(s.paid_on, { date: day(order.date) })), facts, table);
    box.replaceChildren(title, make('p', fill(s.done_text, { email: $('email').value.trim() || s.sample_email }), 'lead'), actions, paper);
    $('editor').hidden = true; box.hidden = false; scrollTo(0, 0); title.focus({ preventScroll: true });
  }
  render();
})();
