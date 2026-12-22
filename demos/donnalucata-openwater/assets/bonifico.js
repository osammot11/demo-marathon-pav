// Bonifico guidato: importo, causale e QR si aggiornano mentre si scrive. Nessun dato lascia il browser.
(() => {
  const form = document.querySelector('[data-transfer]');
  if (!form) return;
  const { locale, prices, strings, office } = JSON.parse(document.getElementById('demo-config').textContent);
  // IBAN inventato: ABI e CAB 00000 non esistono, quindi il bonifico non può partire.
  const IBAN = 'IT08P00000000000000DEMO2027', PAYEE = 'ASD Water Sun Comiso (demo)';
  const $ = name => form.querySelector('[data-' + name + ']');
  const money = v => new Intl.NumberFormat(locale === 'en' ? 'en-GB' : 'it-IT', { style: 'currency', currency: 'EUR' }).format(v);
  const LETTERS = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';
  const ref = 'WSO27-' + Array.from(crypto.getRandomValues(new Uint8Array(5)), n => LETTERS[n % LETTERS.length]).join('');
  const rows = $('rows'), team = $('team');

  const addRow = (name = '', race = '4km') => {
    const row = document.createElement('div');
    row.className = 'athlete-row';
    const input = Object.assign(document.createElement('input'), { type: 'text', maxLength: 60, autocomplete: 'off', value: name, required: true });
    input.setAttribute('aria-label', strings.name); input.placeholder = strings.name;
    const select = document.createElement('select');
    select.setAttribute('aria-label', strings.race_label);
    Object.entries(strings.races).forEach(([slug, label]) => select.add(new Option(label + ', ' + money(prices[slug]), slug, false, slug === race)));
    const remove = Object.assign(document.createElement('button'), { type: 'button', className: 'plain-button', textContent: strings.remove });
    remove.addEventListener('click', () => { if (rows.children.length > 1) { row.remove(); update(); } });
    row.append(input, select, remove);
    rows.append(row);
    return input;
  };
  const athletes = () => [...rows.children].map(row => ({ name: row.querySelector('input').value.trim(), race: row.querySelector('select').value }));
  const total = () => athletes().reduce((sum, a) => sum + prices[a.race], 0);

  function update() {
    $('amount').textContent = money(total());
    $('qr').innerHTML = window.DemoQr.svg(window.DemoQr.epc({ name: PAYEE, iban: IBAN, amount: total(), reason: ref }));
    rows.querySelectorAll('.plain-button').forEach(button => { button.hidden = rows.children.length < 2; });
  }

  team.value = strings.sample_team;
  [['Giulia Prova', '4km'], ['Marco Prova', 'combinata'], ['Sara Prova', 'miglio']].forEach(([name, race]) => addRow(name, race));
  $('ref').textContent = ref;
  $('payee').textContent = PAYEE;
  $('iban').textContent = IBAN.replace(/(.{4})/g, '$1 ').trim();
  update();

  rows.addEventListener('input', update);
  $('add').addEventListener('click', () => { addRow().focus(); update(); });
  form.querySelectorAll('[data-copy]').forEach(button => {
    const label = button.textContent;
    button.addEventListener('click', async () => {
      try { await navigator.clipboard.writeText(button.dataset.copy === 'ref' ? ref : IBAN); button.textContent = strings.copied; setTimeout(() => { button.textContent = label; }, 1600); } catch (error) { /* appunti non disponibili: il testo resta selezionabile */ }
    });
  });
  form.addEventListener('submit', event => {
    event.preventDefault();
    try { localStorage.setItem('donnalucata-demo-order', JSON.stringify({ ref, team: team.value.trim(), athletes: athletes() })); } catch (error) { /* archivio del browser non disponibile */ }
    location.href = office;
  });
})();
