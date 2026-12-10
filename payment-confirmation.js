// RC045: alleen de door de server teruggegeven betaalbedragen van deze aanmelding.
(function () {
  'use strict';
  const key = 'rc045_payment_confirmation_v1';
  const lifetime = 24 * 60 * 60 * 1000;
  function normalize(q) {
    if (!q || !Number.isInteger(q.jaar) || q.jaar < 2000 || q.jaar > 9998 ||
        q.volgend_jaar !== q.jaar + 1 || typeof q.volgend_nu_te_betalen !== 'boolean') return null;
    const result = {jaar:q.jaar, volgend_jaar:q.volgend_jaar, volgend_nu_te_betalen:q.volgend_nu_te_betalen};
    for (const field of ['contributie','inschrijfgeld','volgend_bedrag','totaal']) {
      if (typeof q[field] !== 'number' || !Number.isFinite(q[field]) || q[field] < 0 ||
          Math.abs(q[field]*100-Math.round(q[field]*100)) > 0.00001 ||
          !Number.isSafeInteger(Math.round(q[field]*100))) return null;
      result[field] = q[field];
    }
    const cents = field => Math.round(result[field]*100);
    if (cents('totaal') !== cents('contributie') + cents('inschrijfgeld') +
        (result.volgend_nu_te_betalen ? cents('volgend_bedrag') : 0)) return null;
    return result;
  }
  function clear() { try { sessionStorage.removeItem(key); } catch (_) {} }
  function save(q) {
    clear();
    const payment = normalize(q);
    if (!payment) return false;
    try {
      sessionStorage.setItem(key, JSON.stringify({savedAt:Date.now(),payment}));
      return true;
    } catch (_) { return false; }
  }
  function read() {
    try {
      const entry = JSON.parse(sessionStorage.getItem(key) || 'null');
      if (!entry || !Number.isFinite(entry.savedAt) || entry.savedAt > Date.now() ||
          Date.now() - entry.savedAt >= lifetime) { clear(); return null; }
      const payment = normalize(entry.payment);
      if (!payment) clear();
      return payment;
    } catch (_) { clear(); return null; }
  }
  const translations = {
    nl:{heading:'Jouw contributie',fee:'Contributie',registration:'Eenmalige inschrijfkosten',total:'Totaal over te maken',future:'Niet inbegrepen: contributie',later:'nog niet overmaken',locale:'nl-NL'},
    en:{heading:'Your membership fee',fee:'Membership fee',registration:'One-time registration fee',total:'Total to transfer',future:'Not included: membership fee',later:'not due yet',locale:'en-GB'},
    de:{heading:'Dein Mitgliedsbeitrag',fee:'Mitgliedsbeitrag',registration:'Einmalige Anmeldegebühr',total:'Zu überweisender Gesamtbetrag',future:'Nicht enthalten: Mitgliedsbeitrag',later:'noch nicht fällig',locale:'de-DE'}
  };
  function years(q) { return String(q.jaar) + (q.volgend_nu_te_betalen ? ' / ' + q.volgend_jaar : ''); }
  function render(el, q, lang) {
    const payment = normalize(q);
    if (!el || !payment) return false;
    const t = translations[lang] || translations.nl;
    const format = new Intl.NumberFormat(t.locale,{style:'currency',currency:'EUR',minimumFractionDigits:2,maximumFractionDigits:2});
    const rows = document.createElement('dl');
    rows.className = 'payment-summary-rows';
    const row = (label, amount, total) => {
      const div = document.createElement('div'), dt = document.createElement('dt'), dd = document.createElement('dd');
      dt.textContent = label;
      dd.textContent = format.format(amount);
      if (total) { div.className = 'payment-summary-total'; dd.setAttribute('data-payment-total',''); }
      div.append(dt,dd); rows.appendChild(div);
    };
    const heading = document.createElement('h4');
    heading.textContent = t.heading;
    row(t.fee+' '+payment.jaar,payment.contributie,false);
    row(t.registration,payment.inschrijfgeld,false);
    if (payment.volgend_nu_te_betalen) row(t.fee+' '+payment.volgend_jaar,payment.volgend_bedrag,false);
    row(t.total,payment.totaal,true);
    el.replaceChildren(heading,rows);
    if (!payment.volgend_nu_te_betalen) {
      const later = document.createElement('p');
      later.className = 'payment-summary-later';
      later.textContent = t.future+' '+payment.volgend_jaar+' ('+format.format(payment.volgend_bedrag)+') — '+t.later+'.';
      el.appendChild(later);
    }
    el.hidden = false;
    return true;
  }
  window.RC045PaymentConfirmation = {save,read,clear,render,years};
})();
