// ===== VERTALINGEN =====
  const i18n = JSON.parse(document.getElementById('rc045-i18n-data').textContent);

  

  let currentLang = getInitialLang();
  const maandNamenNL = ['januari','februari','maart','april','mei','juni','juli','augustus','september','oktober','november','december'];
  const maandNamenEN = ['January','February','March','April','May','June','July','August','September','October','November','December'];
  const maandNamenDE = ['Januar','Februar','März','April','Mai','Juni','Juli','August','September','Oktober','November','Dezember'];

  function getMaandNamen() {
    return currentLang === 'en' ? maandNamenEN : currentLang === 'de' ? maandNamenDE : maandNamenNL;
  }

  // Tarieven komen rechtstreeks uit dezelfde PHP-rekentabel als de administratie.
  const tarieven = JSON.parse(document.getElementById('rc045-registration-tariffs').textContent);
  const rekentabelJaar = String(tarieven.jaar);
  const rekentabelLeeftijdGrens = tarieven.grens;
  const rekentabelInschrijfkosten = tarieven.inschrijfgeld;
  const volledigeContributieSenior = tarieven.senior;
  const volledigeContributieJeugd = tarieven.jeugd;
  const volgendJaarContributieSenior = tarieven.seniorVolgend;
  const volgendJaarContributieJeugd = tarieven.jeugdVolgend;
  const tabelSenior = tarieven.tabelSenior;
  const tabelJeugd = tarieven.tabelJeugd;

  // Het bedrag dat een nieuw lid volgend jaar betaalt: het apart ingestelde
  // bedrag voor dat jaar, of anders dat van dit jaar.
  function contributieVolgendJaar(isJeugd) {
    if (isJeugd) {
      return volgendJaarContributieJeugd !== null ? volgendJaarContributieJeugd : volledigeContributieJeugd;
    }
    return volgendJaarContributieSenior !== null ? volgendJaarContributieSenior : volledigeContributieSenior;
  }

  // Vervangt {jaar}/{jaarnext}/{leeftijd}/{leeftijdplus} in een vertaalde
  // tekst door de actuele rekentabelwaarden. Een string zonder die tokens
  // komt ongewijzigd terug.
  function vulRekentabelTokens(tekst) {
    if (!tekst) return tekst;
    return String(tekst)
      .replace(/\{betaaljaren\}/g, tarieven.betaaljaren)
      .replace(/\{jaar\}/g, rekentabelJaar)
      .replace(/\{jaarnext\}/g, String(Number(rekentabelJaar) + 1))
      .replace(/\{leeftijd\}/g, rekentabelLeeftijdGrens)
      .replace(/\{leeftijdplus\}/g, rekentabelLeeftijdGrens + 1);
  }

  // Ververst alle data-i18n-elementen die nog de rauwe (Nederlandse)
  // HTML-tekst tonen: nodig omdat setLang('nl') bij eerste load bewust wordt
  // overgeslagen (zie "if (currentLang !== 'nl')" verderop), dus die
  // elementen krijgen hun tokens pas hier vervangen.
  function vulTokensInDOM() {
    document.querySelectorAll('[data-i18n]').forEach(el => {
      el.textContent = vulRekentabelTokens(el.textContent);
    });
  }

  function setLang(lang) {
    currentLang = lang;
    const t = i18n[lang];
    const kalenderknop = document.getElementById('geboortedatum-kalenderknop');
    kalenderknop.setAttribute('aria-label', t['form.dob.calendar']);
    kalenderknop.title = t['form.dob.calendar'];
    document.querySelectorAll('[data-i18n]').forEach(el => {
      const key = el.getAttribute('data-i18n');
      if (t[key]) el.textContent = vulRekentabelTokens(t[key]);
    });
    rc045UpdateLanguageMenu(lang);
    document.documentElement.lang = lang;
    try { localStorage.setItem('rc045_lang', lang); } catch (_) { /* opslag geblokkeerd */ }
    const currentUrl = new URL(window.location.href);
    if (lang === 'nl') currentUrl.searchParams.delete('lang');
    else currentUrl.searchParams.set('lang', lang);
    history.replaceState(null, '', currentUrl.pathname + currentUrl.search + currentUrl.hash);
    updateInternalLinks(lang);
    berekenContributie();
    renderFaq();
    renderSponsorCta();
    renderNavFooterTeksten();
    renderAanmeldenTekst();
  }

  // ===== TEKST AANMELDPAGINA (data/aanmelden.json, bewerkbaar via beheer.php) =====
  // Hero, contributie-instructie, formulierkoppen, bevestigingsmelding en FAQ-titel
  // gebruiken deze standaardteksten tenzij data/aanmelden.json ze overschrijft.
  var aanmeldenData = null;
  var aanmeldenVelden = ['hero_title', 'hero_sub', 'contrib_placeholder', 'form_personal', 'form_address', 'form_contact', 'form_agreement', 'success_title', 'success_sub', 'faq_title'];
  function renderAanmeldenTekst() {
    if (!aanmeldenData) return;
    aanmeldenVelden.forEach(function (veld) {
      var bron = aanmeldenData[veld];
      if (!bron) return;
      var tekst = (bron[currentLang] && String(bron[currentLang]).trim()) ? bron[currentLang] : (bron.nl || '');
      if (!tekst) return;
      var el = document.getElementById('am-' + veld.replace(/_/g, '-'));
      if (el) el.textContent = vulRekentabelTokens(tekst);
    });
  }
  fetch('data/aanmelden.json', { cache: 'no-store' })
    .then(function (r) { return r.ok ? r.json() : null; })
    .then(function (d) {
      if (!d) return;
      aanmeldenData = d;
      renderAanmeldenTekst();
    })
    .catch(function () {});

  // De bankrekening blijft op het formulier en de bevestigingspagina uit hetzelfde CMS komen.
  var ibanGeformatteerd = 'NL51 RABO 0367 6153 63';
  fetch('data/bedankt.json', { cache: 'no-store' })
    .then(r => r.ok ? r.json() : null)
    .then(d => {
      if (!d || !d.iban_number) return;
      ibanGeformatteerd = d.iban_number;
      document.getElementById('am-iban-number-inline').textContent = ibanGeformatteerd;
    }).catch(() => {});

  document.getElementById('footer-year').textContent = new Date().getFullYear();

  // Vult {jaar}/{leeftijd}-tokens in de rauwe (Nederlandse) HTML-tekst in,
  // ook als setLang() hieronder wordt overgeslagen (nl-standaardgeval).
  vulTokensInDOM();

  // Pas opgeslagen/URL-taal direct toe en update links bij eerste load
  if (currentLang !== 'nl') setLang(currentLang);
  else updateInternalLinks('nl');



  function bedragTekst(bedrag) {
    const locale = {nl:'nl-NL',en:'en-GB',de:'de-DE'}[currentLang] || 'nl-NL';
    return new Intl.NumberFormat(locale, {style:'currency',currency:'EUR', minimumFractionDigits:Number.isInteger(Number(bedrag)) ? 0 : 2, maximumFractionDigits:2}).format(Number(bedrag));
  }

  function contributieRegels(q) {
    const t = i18n[currentLang];
    const volgendCategorie = q.volgend_jeugd ? t['contrib.jeugd'] : t['contrib.senior'];
    return [
      t['contrib.label'] + ' ' + q.jaar + ': ' + bedragTekst(q.contributie),
      t['contrib.inschrijfkosten'] + ': ' + bedragTekst(q.inschrijfgeld),
      t['contrib.label'] + ' ' + q.volgend_jaar + ' (' + volgendCategorie + '): ' + bedragTekst(q.volgend_bedrag) + ' (' + t[q.volgend_nu_te_betalen ? 'contrib.nu_overmaken' : 'contrib.niet_overmaken'] + ')',
      t['contrib.totaal'] + ': ' + bedragTekst(q.totaal)
    ];
  }
  // Gebruik uitsluitend de door de server berekende bedragen voor Formspree.
  function formspreeGegevens(form, q, gegevens = new FormData(form)) {
    gegevens.set('contributiejaar', q.jaar);
    gegevens.set('contributiejaren', q.jaar + ' en ' + q.volgend_jaar);
    gegevens.set('contributie', Number(q.contributie).toFixed(2));
    gegevens.set('inschrijfgeld', Number(q.inschrijfgeld).toFixed(2));
    gegevens.set('totaalbedrag', Number(q.totaal).toFixed(2));
    gegevens.set('volgend_jaar', q.volgend_jaar);
    gegevens.set('volgend_bedrag', Number(q.volgend_bedrag).toFixed(2));
    gegevens.set('volgend_jeugdlid', q.volgend_jeugd ? 'Ja' : 'Nee');
    gegevens.set('volgend_nu_te_betalen', q.volgend_nu_te_betalen ? 'Ja' : 'Nee');
    gegevens.set('jeugdlid', q.jeugd ? 'Ja' : 'Nee');
    gegevens.set('contributiebedrag', contributieRegels(q).join('; '));
    return gegevens;
  }
  // De zichtbare datum is altijd dag/maand/jaar, ongeacht browserlocale.
  // ISO blijft de enige interne en verzonden datumvorm.
  function geboortedatumNaarIso(tekst) {
    tekst = String(tekst || '').trim();
    let m = /^(\d{1,2})\s*[\/.-]\s*(\d{1,2})\s*[\/.-]\s*(\d{4})$/.exec(tekst);
    if (!m) m = /^(\d{2})(\d{2})(\d{4})$/.exec(tekst);
    if (!m) return '';
    const dag = Number(m[1]), maand = Number(m[2]), jaar = Number(m[3]);
    if (jaar < 1 || maand < 1 || maand > 12 || dag < 1) return '';
    const d = new Date(0);
    d.setUTCFullYear(jaar, maand - 1, dag);
    if (d.getUTCFullYear() !== jaar || d.getUTCMonth() !== maand - 1 || d.getUTCDate() !== dag) return '';
    const iso = m[3] + '-' + String(maand).padStart(2, '0') + '-' + String(dag).padStart(2, '0');
    return iso <= tarieven.vandaag ? iso : '';
  }
  function geboortedatumWeergave(iso) {
    return iso.split('-').reverse().join(' / ');
  }
  function synchroniseerGeboortedatum() {
    const veld = document.getElementById('geboortedatum');
    const iso = geboortedatumNaarIso(veld.value);
    document.getElementById('geboortedatum-iso').value = iso;
    return iso;
  }

  function berekenContributie() {
    const t = i18n[currentLang];
    const maandNamen = getMaandNamen();
    const geboortedatum = synchroniseerGeboortedatum();
    const contentEl = document.getElementById('contributie-content');
    const instructie = document.getElementById('am-contrib-placeholder');
    const badge = document.getElementById('jeugdlid-badge');
    if (!geboortedatum || geboortedatum > tarieven.vandaag) {
      instructie.hidden = false;
      badge.className = 'jeugdlid-badge';
      badge.textContent = '';
      contentEl.replaceChildren();
      document.getElementById('jeugdlid-hidden').value = '';
      document.getElementById('contributiebedrag-hidden').value = '';
      return;
    }
    const jaar = tarieven.jaar;
    const maand = tarieven.maand;
    const leeftijdOpPeildatum = y => Math.max(0, y - Number(geboortedatum.slice(0,4)) - (geboortedatum.slice(5) === '01-01' ? 0 : 1));
    const isJeugd = leeftijdOpPeildatum(jaar) <= rekentabelLeeftijdGrens;
    const isJeugdVolgend = leeftijdOpPeildatum(jaar + 1) <= rekentabelLeeftijdGrens;
    const tabel = isJeugd ? tabelJeugd : tabelSenior;
    const contributie = tabel[maand] ?? 0;
    const volgendBedrag = contributieVolgendJaar(isJeugdVolgend);
    const volgendNu = maand === 12;
    const huidigTotaal = Math.round((contributie + rekentabelInschrijfkosten) * 100) / 100;
    const totaal = Math.round((huidigTotaal + (volgendNu ? volgendBedrag : 0)) * 100) / 100;
    const q = {jaar, jeugd:isJeugd, contributie, inschrijfgeld:rekentabelInschrijfkosten, totaal,
      volgend_jaar:jaar+1, volgend_jeugd:isJeugdVolgend, volgend_bedrag:volgendBedrag, volgend_nu_te_betalen:volgendNu};
    badge.className = 'jeugdlid-badge ' + (isJeugd ? 'jeugd' : 'senior');
    badge.textContent = vulRekentabelTokens(isJeugd ? t['jeugd.badge'] : t['senior.badge']);
    document.getElementById('jeugdlid-hidden').value = isJeugd ? 'Ja' : 'Nee';
    const regels = contributieRegels(q);
    document.getElementById('contributiebedrag-hidden').value = regels.join('; ');
    instructie.hidden = true;
    contentEl.replaceChildren();
    const grid = document.createElement('div');
    grid.className = 'contributie-jaren';
    function jaarKolom(j, bedrag, jeugd, regels, status) {
      const col = document.createElement('div');
      col.className = 'contributie-jaar';
      const kop = document.createElement('h4');
      kop.textContent = t['contrib.label'] + ' ' + j;
      const prijs = document.createElement('div');
      prijs.className = 'contributie-bedrag';
      prijs.textContent = bedragTekst(bedrag);
      const sub = document.createElement('div');
      sub.className = 'contributie-sub';
      sub.textContent = (jeugd ? t['contrib.jeugd'] : t['contrib.senior']) + (status ? ' · ' + status : '');
      const details = document.createElement('div');
      details.className = 'contributie-breakdown';
      regels.forEach(([naam, waarde, toelichting]) => {
        const rij = document.createElement('div');
        rij.className = 'contributie-detail';
        const label = document.createElement('span');
        label.textContent = naam;
        const bedrag = document.createElement('span');
        bedrag.className = 'contributie-detail-bedrag';
        bedrag.textContent = bedragTekst(waarde);
        rij.append(label, bedrag);
        if (toelichting) {
          const noot = document.createElement('small');
          noot.className = 'contributie-detail-noot';
          noot.textContent = toelichting;
          rij.appendChild(noot);
        }
        details.appendChild(rij);
      });
      col.append(kop, prijs, sub, details);
      return col;
    }
    const prorata = maand !== 12 ? t['contrib.prorata'] + ' ' + maandNamen[maand] : '';
    grid.append(
      jaarKolom(jaar, huidigTotaal, isJeugd, [
        [t['contrib.label'], contributie, prorata],
        [t['contrib.inschrijfkosten'], rekentabelInschrijfkosten]
      ], t['contrib.inschrijving'] + ' ' + maandNamen[maand-1]),
      jaarKolom(jaar + 1, volgendBedrag, isJeugdVolgend, [
        [t['contrib.label'], volgendBedrag]
      ], t[volgendNu ? 'contrib.nu_overmaken' : 'contrib.niet_overmaken'])
    );
    const samenvatting = document.createElement('div');
    samenvatting.className = 'contributie-totaal';
    const label = document.createElement('strong');
    label.textContent = t['contrib.totaal'];
    const prijs = document.createElement('strong');
    prijs.textContent = bedragTekst(totaal);
    samenvatting.append(label, prijs);
    contentEl.append(grid, samenvatting);
  }

  const datumVeld = document.getElementById('geboortedatum');
  const datumKalender = document.getElementById('geboortedatum-kalender');
  const datumKnop = document.getElementById('geboortedatum-kalenderknop');
  datumVeld.addEventListener('input', berekenContributie);
  datumVeld.addEventListener('change', berekenContributie);
  datumVeld.addEventListener('blur', function() {
    const iso = synchroniseerGeboortedatum();
    if (iso) datumVeld.value = geboortedatumWeergave(iso);
    setFieldError('geboortedatum', datumVeld.value.trim() !== '' && !iso);
  });
  datumKnop.addEventListener('click', function() {
    datumKalender.value = synchroniseerGeboortedatum();
    if (typeof datumKalender.showPicker === 'function') {
      try { datumKalender.showPicker(); return; } catch (e) {}
    }
    datumKalender.focus();
    datumKalender.click();
  });
  datumKalender.addEventListener('change', function() {
    datumVeld.value = datumKalender.value ? geboortedatumWeergave(datumKalender.value) : '';
    berekenContributie();
    setFieldError('geboortedatum', datumVeld.value !== '' && !synchroniseerGeboortedatum());
  });
  // Ook bij herstel door de browser (autofill/terugknop).
  window.addEventListener('pageshow', berekenContributie);

  // ===== FORMULIER VALIDATIE & VERZENDING =====
  const form = document.getElementById('aanmeld-form');
  const verplichteVelden = ['voornaam', 'achternaam', 'geboortedatum', 'straat', 'huisnummer', 'postcode', 'stad'];

  function setFieldError(id, hasError) {
    const input = document.getElementById(id);
    const group = input.closest('.form-group');
    input.setAttribute('aria-invalid', hasError ? 'true' : 'false');
    if (hasError) {
      input.classList.add('input-error');
      group.classList.add('has-error');
    } else {
      input.classList.remove('input-error');
      group.classList.remove('has-error');
    }
  }

  let aanmeldingBezig = false;
  let aanmeldingVerzonden = false;
  let opgeslagenAanmelding = null;
  let vergrendeldeVelden = [];
  form.addEventListener('submit', async function(e) {
    e.preventDefault();
    if (aanmeldingBezig || aanmeldingVerzonden) return;

    // Honeypot: als dit verborgen veld is ingevuld, is het een bot. Stilletjes niets doen.
    if (document.getElementById('website').value.trim() !== '') {
      return;
    }

    const btn = document.getElementById('submit-btn');
    const emailWarning = document.getElementById('email-warning');
    const mobielWarning = document.getElementById('mobiel-warning');
    const contactWarning = document.getElementById('contact-warning');
    const akkoordWarning = document.getElementById('akkoord-warning');
    const formError = document.getElementById('form-error');
    const formSuccess = document.getElementById('form-success');

    // Reset alle meldingen
    [emailWarning, mobielWarning, contactWarning, akkoordWarning, formError, formSuccess].forEach(el => el.style.display = 'none');
    verplichteVelden.forEach(id => setFieldError(id, false));
    ['email', 'mobiel', 'akkoord-reglement', 'akkoord-betaling'].forEach(id => setInputError(id, false));

    if (!opgeslagenAanmelding) {
      let firstErrorEl = null;

      // Check verplichte tekstvelden
      verplichteVelden.forEach(id => {
        const val = document.getElementById(id).value.trim();
        if (!val || (id === 'geboortedatum' && !synchroniseerGeboortedatum())) {
          setFieldError(id, true);
          if (!firstErrorEl) firstErrorEl = document.getElementById(id);
        }
      });

      if (firstErrorEl) {
        firstErrorEl.scrollIntoView({ behavior: 'auto', block: 'center' });
        firstErrorEl.focus();
        return;
      }

      // Email + mobiel: minimaal één verplicht, en als ingevuld moet het geldig zijn
      const email = document.getElementById('email').value.trim();
      const mobielInput = document.getElementById('mobiel').value.trim();
      const mobielCijfers = mobielInput.replace(/[\s\-()]/g, '');

      if (!email && !mobielInput) {
        contactWarning.style.display = 'block';
        setInputError('email', true);
        setInputError('mobiel', true);
        document.getElementById('email').scrollIntoView({ behavior: 'auto', block: 'center' });
        document.getElementById('email').focus();
        return;
      }

      if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        emailWarning.style.display = 'block';
        setInputError('email', true);
        document.getElementById('email').scrollIntoView({ behavior: 'auto', block: 'center' });
        document.getElementById('email').focus();
        return;
      }
      setInputError('email', false);

      if (mobielInput && (!/^\d+$/.test(mobielCijfers) || mobielCijfers.length < 9)) {
        mobielWarning.style.display = 'block';
        setInputError('mobiel', true);
        document.getElementById('mobiel').scrollIntoView({ behavior: 'auto', block: 'center' });
        document.getElementById('mobiel').focus();
        return;
      }
      setInputError('mobiel', false);

      // Combineer landcode + mobiel
      document.getElementById('mobiel-combined').value = '';
      if (mobielInput) {
        const landcode = document.getElementById('landcode').value;
        document.getElementById('mobiel-combined').value = landcode + ' ' + mobielInput;
      }

      // Akkoord validatie
      const akkoordReglement = document.getElementById('akkoord-reglement').checked;
      const akkoordBetaling = document.getElementById('akkoord-betaling').checked;
      if (!akkoordReglement || !akkoordBetaling) {
        akkoordWarning.style.display = 'block';
        setInputError('akkoord-reglement', !akkoordReglement);
        setInputError('akkoord-betaling', !akkoordBetaling);
        const ontbrekend = document.getElementById(!akkoordReglement ? 'akkoord-reglement' : 'akkoord-betaling');
        ontbrekend.scrollIntoView({ behavior: 'auto', block: 'center' });
        ontbrekend.focus();
        return;
      }
    }

    // Verzenden
    aanmeldingBezig = true;
    btn.setAttribute('data-i18n', 'form.sending');
    btn.textContent = (i18n[currentLang] || i18n.nl)['form.sending'];
    btn.disabled = true;

    window.RC045PaymentConfirmation?.clear();
    try {
      if (!opgeslagenAanmelding) {
        // Leg de invoer vast vóór het uitschakelen van de velden. Bij een
        // bevestigde lokale opslag mag alleen de oorspronkelijke mail opnieuw.
        const inzending = new FormData(form);
        vergrendeldeVelden = Array.from(form.querySelectorAll('input:not([type="hidden"]), select, textarea, #geboortedatum-kalenderknop')).filter(veld => !veld.disabled);
        vergrendeldeVelden.forEach(veld => { veld.disabled = true; });
        const lokaal = await fetch('aanmelden-ontvangst.php', {
          method: 'POST', body: inzending, headers: { 'Accept': 'application/json' }
        });
        const registratie = await lokaal.json();
        if (!lokaal.ok || !registratie.ok || !registratie.contributie) throw new Error('Opslaan mislukt');
        // Alleen in het geheugen van deze pagina, nooit in browseropslag.
        opgeslagenAanmelding = { inzending, q: registratie.contributie };
      }
      const { inzending, q } = opgeslagenAanmelding;
      const gegevens = formspreeGegevens(form, q, inzending);
      const res = await fetch(form.action, {
        method: 'POST',
        body: gegevens,
        headers: { 'Accept': 'application/json' }
      });
      if (res.ok) {
        // Beide inzendingen zijn geslaagd. Vergrendel vóór statistieken/navigatie.
        aanmeldingVerzonden = true;
        opgeslagenAanmelding = null;
        window.RC045PaymentConfirmation?.save(q);
        var tt = i18n[currentLang] || i18n.nl;
        btn.setAttribute('data-i18n', 'form.sent');
        btn.textContent = tt['form.sent'];
        // Alleen een inline vangnet als navigatie niet lukt, geen tweede bevestigingsscherm.
        formSuccess.style.display = 'block';
        const bestemming = 'bedankt.html?lang=' + encodeURIComponent(currentLang);
        formSuccess.querySelector('a').href = bestemming;
        // Alleen echte inzendingen tellen als conversie, geen bezoeken aan bedankt.html.
        try {
          if (window.goatcounter && typeof window.goatcounter.count === 'function') {
            window.goatcounter.count({ path: 'aanmelding-verzonden', title: 'Aanmelding verzonden', event: true });
          }
        } catch (_) { /* statistieken mogen een aanmelding nooit blokkeren */ }
        // Vervang de ingediende formulierpagina in de geschiedenis.
        window.location.replace(bestemming);
      } else {
        throw new Error();
      }
    } catch {
      // Een navigatiefout mag een geslaagde aanmelding niet opnieuw activeerbaar maken.
      if (aanmeldingVerzonden) return;
      const opgeslagen = !!opgeslagenAanmelding;
      if (!opgeslagen) {
        vergrendeldeVelden.forEach(veld => { veld.disabled = false; });
        vergrendeldeVelden = [];
      }
      const fout = formError.querySelector('span');
      if (fout) {
        const sleutel = opgeslagen ? 'warn.mail_unconfirmed' : 'warn.error';
        fout.setAttribute('data-i18n', sleutel);
        fout.textContent = (i18n[currentLang] || i18n.nl)[sleutel];
      }
      formError.style.display = 'block';
      const actie = opgeslagen ? 'form.retry' : 'form.submit';
      btn.setAttribute('data-i18n', actie);
      btn.textContent = (i18n[currentLang] || i18n.nl)[actie];
      btn.disabled = false;
      formError.focus();
    } finally {
      aanmeldingBezig = false;
    }
  });
  // ===== FAQ (native knop: klik, Enter en spatie) =====
  document.getElementById('faq-card').addEventListener('click', function(e) {
    var vraag = e.target.closest('button.faq-question');
    if (!vraag || !this.contains(vraag)) return;
    var antwoord = document.getElementById(vraag.getAttribute('aria-controls'));
    if (!antwoord) return;
    var open = vraag.getAttribute('aria-expanded') !== 'true';
    vraag.setAttribute('aria-expanded', String(open));
    antwoord.hidden = !open;
    vraag.closest('.faq-item').classList.toggle('open', open);
  });

  // ===== VEELGESTELDE VRAGEN (data/faq.json, bijwerken via beheer.php) =====
  // Nederlands is verplicht per vraag; Engels/Duits vallen terug op Nederlands
  // als het bestuur die niet heeft ingevuld. renderFaq() tekent opnieuw bij
  // elke taalwissel (aangeroepen vanuit setLang), met de dan geldende taal.
  var faqData = null;

  function renderFaq() {
    if (!faqData) return;
    var container = document.getElementById('faq-items');
    // Behoud opengeklapte vragen bij taalwissels (zelfde itemindex).
    var openIndices = new Set(Array.from(container.querySelectorAll('.faq-question[aria-expanded="true"]'), function(btn) {
      return btn.dataset.faqIndex;
    }));
    container.innerHTML = ''; // eigen container, alleen door onszelf gevuld
    faqData.forEach(function(item, index) {
      if (!item || !item.q) return;

      // Ondersteunt zowel het oude platte formaat (q/a als tekst, van vóór
      // de talenvelden) als het huidige formaat ({nl,en,de}), zodat er nooit
      // "undefined" verschijnt als data/faq.json nog niet opnieuw is opgeslagen.
      var qIsTekst = typeof item.q === 'string';
      var vraagNl = qIsTekst ? item.q : (item.q.nl || '');
      if (!vraagNl || !String(vraagNl).trim()) return;

      var vraagTekst = vraagNl;
      var antwoordTekst = qIsTekst ? (item.a || '') : '';

      if (!qIsTekst) {
        vraagTekst = (item.q[currentLang] && String(item.q[currentLang]).trim()) ? item.q[currentLang] : vraagNl;
        var antwoordBron = (typeof item.a === 'object' && item.a) ? item.a : { nl: item.a || '' };
        antwoordTekst = (antwoordBron[currentLang] && String(antwoordBron[currentLang]).trim()) ? antwoordBron[currentLang] : (antwoordBron.nl || '');
      }

      var open = openIndices.has(String(index));
      var wrap = document.createElement('div');
      wrap.className = open ? 'faq-item open' : 'faq-item';
      var vraag = document.createElement('button');
      vraag.type = 'button'; // niet het aanmeldformulier verzenden
      vraag.className = 'faq-question';
      vraag.id = 'faq-question-' + index;
      vraag.dataset.faqIndex = String(index);
      vraag.setAttribute('aria-expanded', String(open));
      vraag.setAttribute('aria-controls', 'faq-answer-' + index);
      vraag.textContent = vraagTekst;
      var antwoord = document.createElement('div');
      antwoord.className = 'faq-answer';
      antwoord.id = 'faq-answer-' + index;
      antwoord.hidden = !open;
      // Ook reeds opgeslagen oude standaardantwoorden volgen de actuele betaalregeling.
      const correcties = JSON.parse(document.getElementById('rc045-registration-faq').textContent);
      antwoord.textContent = Object.entries(correcties).reduce((tekst, [oud, nieuw]) => String(tekst).replaceAll(oud, nieuw), antwoordTekst);
      wrap.appendChild(vraag);
      wrap.appendChild(antwoord);
      container.appendChild(wrap);
    });
  }

  fetch('data/faq.json', { cache: 'no-store' })
    .then(function(r) { return r.ok ? r.json() : []; })
    .then(function(items) {
      faqData = Array.isArray(items) ? items : [];
      renderFaq();
    })
    .catch(function() { faqData = []; });



  // ===== INPUT ERROR STYLING =====
  function setInputError(id, hasError) {
    const el = document.getElementById(id);
    el.setAttribute('aria-invalid', hasError ? 'true' : 'false');
    if (hasError) el.classList.add('input-error');
    else el.classList.remove('input-error');
  }

  // ===== IBAN KOPIEER KNOP (formulier) =====
  // Gebruikt ibanGeformatteerd (zie hierboven), dat wordt bijgewerkt zodra
  // data/bedankt.json geladen is, zodat een gewijzigd IBAN-nummer via beheer
  // ook meteen hier klopt.
  document.querySelectorAll('.iban-copy-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      var t = i18n[currentLang] || i18n.nl;
      var orig = btn.textContent;
      var gelukt = function() {
        btn.textContent = '✓ ' + (t['iban.copied'] || 'Gekopieerd!');
        btn.classList.add('copied');
        setTimeout(() => { btn.textContent = orig; btn.classList.remove('copied'); }, 2000);
      };
      (navigator.clipboard ? navigator.clipboard.writeText(ibanGeformatteerd) : Promise.reject()).then(gelukt).catch(function() {
        // Terugval voor browsers zonder clipboard-API (of zonder https)
        var hulp = document.createElement('textarea');
        hulp.value = ibanGeformatteerd;
        hulp.style.position = 'fixed';
        hulp.style.opacity = '0';
        document.body.appendChild(hulp);
        hulp.select();
        try { document.execCommand('copy'); gelukt(); } catch (err) { /* stil falen */ }
        document.body.removeChild(hulp);
      });
    });
  });
