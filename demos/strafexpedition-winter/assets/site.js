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

// Certificato: facoltativo all'iscrizione (si può consegnare al ritiro). Se il file c'è, servono scadenza e conferma.
// Lo script condiviso lo rende obbligatorio a ogni modifica, quindi la correzione passa dopo di lui.
document.addEventListener('DOMContentLoaded', () => {
  const form = document.querySelector('[data-demo-group]');
  if (!form) return;
  const relax = () => form.querySelectorAll('[data-group-panel]').forEach(panel => {
    const file = panel.querySelector('[data-medical-field][type=file]');
    if (!file) return;
    const expiry = panel.querySelector('[data-medical-field][type=date]'), attest = panel.querySelector('[data-medical-attestation]');
    const chosen = file.files.length > 0;
    file.required = false; expiry.required = chosen; attest.required = chosen; expiry.min = '2027-02-07';
  });
  setTimeout(relax, 0);
  form.addEventListener('change', relax);
  form.addEventListener('click', () => setTimeout(relax, 0));
});

// Barra con la prossima gara: resta nascosta finché si vedono i pulsanti dell'apertura e quando si arriva in fondo.
(function () {
  var bar = document.querySelector('.next-bar');
  var hero = document.querySelector('.hero, .page-hero');
  var end = document.querySelector('.ending, .site-footer');
  if (!bar || !hero) return;
  function update() {
    bar.hidden = hero.getBoundingClientRect().bottom > 120 || (end && end.getBoundingClientRect().top < window.innerHeight);
  }
  update();
  window.addEventListener('scroll', update, { passive: true });
  window.addEventListener('resize', update);
})();
