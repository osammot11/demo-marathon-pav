// Menu mobile
(() => {
  const button = document.querySelector('.menu-toggle');
  const menu = document.querySelector('.mobile-nav');
  if (!button || !menu) return;
  const close = () => { menu.hidden = true; button.setAttribute('aria-expanded', 'false'); button.setAttribute('aria-label', button.dataset.openLabel); };
  button.addEventListener('click', () => {
    const open = button.getAttribute('aria-expanded') !== 'true';
    menu.hidden = !open;
    button.setAttribute('aria-expanded', String(open));
    button.setAttribute('aria-label', open ? button.dataset.closeLabel : button.dataset.openLabel);
  });
  menu.querySelectorAll('a').forEach(link => link.addEventListener('click', close));
  document.addEventListener('keydown', event => { if (event.key === 'Escape') close(); });
})();

// Conto alla rovescia all'apertura delle iscrizioni, scritto come una frase: "Mancano 19 giorni, 9 ore e 48 minuti."
// Con data-mode="short" (barra in basso) mostra solo l'unità più grande: "Mancano 19 giorni."
(() => {
  const el = document.querySelector('[data-countdown]');
  if (!el) return;
  const target = Date.parse(el.dataset.countdown);
  const units = JSON.parse(el.dataset.units);
  const word = (n, i) => n + ' ' + units[i][n === 1 ? 0 : 1];
  const render = () => {
    const left = Math.floor((target - Date.now()) / 60000);
    if (left <= 0) { el.textContent = el.dataset.done; return false; }
    const parts = [Math.floor(left / 1440), Math.floor(left % 1440 / 60), left % 60]
      .map((n, i) => n > 0 ? word(n, i) : null).filter(Boolean);
    if (el.dataset.mode === 'short') parts.splice(1);
    const last = parts.pop();
    el.textContent = el.dataset.prefix + ' ' + (parts.length ? parts.join(', ') + ' ' + el.dataset.and + ' ' : '') + last + '.';
    return true;
  };
  if (render()) setInterval(render, 30000);
})();

// Il modulo condiviso aggiunge "↗" al pulsante di pagamento e al link privacy: in questa demo niente frecce (regole in CLAUDE.md).
(() => {
  document.querySelectorAll('.form-submit, .check-line a').forEach(el => {
    el.childNodes.forEach(node => { if (node.nodeType === 3) node.textContent = node.textContent.replace(/\s*↗\s*$/, ''); });
    el.querySelectorAll('span').forEach(span => { if (span.textContent.trim() === '↗') span.remove(); });
  });
})();
