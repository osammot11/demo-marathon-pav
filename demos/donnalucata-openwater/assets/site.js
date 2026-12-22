// Menu mobile
(() => {
  const button = document.querySelector('.menu-toggle');
  const menu = document.querySelector('.mobile-nav');
  if (!button || !menu) return;
  const set = open => { menu.hidden = !open; button.setAttribute('aria-expanded', String(open)); button.setAttribute('aria-label', open ? button.dataset.closeLabel : button.dataset.openLabel); };
  button.addEventListener('click', () => set(menu.hidden));
  menu.querySelectorAll('a').forEach(link => link.addEventListener('click', () => set(false)));
  document.addEventListener('keydown', event => { if (event.key === 'Escape') set(false); });
})();

// Il modulo condiviso aggiunge una freccia al pulsante di pagamento e al link privacy: qui si toglie (regole in CLAUDE.md).
document.querySelectorAll('.form-submit, .check-line a').forEach(el => {
  el.childNodes.forEach(node => { if (node.nodeType === 3) node.textContent = node.textContent.replace(/\s*\u2197\s*$/, ''); });
});

// Una sola federazione possibile: la si seleziona da sola, anche negli atleti aggiunti dopo.
(() => {
  const form = document.querySelector('[data-demo-group]');
  if (!form) return;
  const pick = () => form.querySelectorAll('select[name$="[membership_type]"]').forEach(select => {
    if (select.value === '' && select.options.length === 2) { select.selectedIndex = 1; select.dispatchEvent(new Event('change', { bubbles: true })); }
  });
  pick();
  form.addEventListener('click', event => { if (event.target.closest('[data-group-add]')) setTimeout(pick, 0); });
})();
