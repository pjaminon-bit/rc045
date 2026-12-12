// RC045 homepage-app
//
// Alle homepage-specifieke JavaScript staat bewust in één lifecycle.
// Gedeelde sitefunctionaliteit (taalhelpers, thema, mobiel menu, footer/sponsors)
// blijft in site-i18n.js. De homepage initialiseert pas nadat de DOM gereed is.

(function () {
  'use strict';

  function initHomepage() {
    const i18n = window.rc045HomepageI18n;

  

    let currentLang = getInitialLang(i18n);

    function setLang(lang) {
      currentLang = lang;
      const t = i18n[lang];
      document.querySelectorAll('[data-i18n]').forEach(el => {
        const key = el.getAttribute('data-i18n');
        if (t[key]) el.textContent = t[key];
      });
      document.querySelectorAll('[data-i18n-placeholder]').forEach(el => {
        const key = el.getAttribute('data-i18n-placeholder');
        if (t[key]) el.placeholder = t[key];
      });
      rc045UpdateLanguageMenu(lang);
      document.documentElement.lang = lang;
      try { localStorage.setItem('rc045_lang', lang); } catch (_) { /* opslag geblokkeerd */ }
      const currentUrl = new URL(window.location.href);
      if (lang === 'nl') currentUrl.searchParams.delete('lang');
      else currentUrl.searchParams.set('lang', lang);
      history.replaceState(null, '', currentUrl.pathname + currentUrl.search + currentUrl.hash);
      updateInternalLinks(lang);
      updateWeatherDisplay();
      updateStatus();
      renderNieuws();
      renderAgenda();
      renderContact();
      renderSponsorCta();
      renderNavFooterTeksten();
      renderHomepageTeksten();
      updatePhotoLabels();
    }

    // De gedeelde taallinks wisselen met deze hook van taal zonder reload.
    window.setLang = setLang;

    // ===== CONTACTFORMULIER =====
    const form = document.getElementById('contact-form');
    if (form) {
      form.addEventListener('submit', async function(e) {
        e.preventDefault();

        // Honeypot: als dit verborgen veld is ingevuld, is het een bot. Stilletjes niets doen.
        if (document.getElementById('website').value.trim() !== '') {
          return;
        }

        const btn = document.getElementById('form-btn');
        const success = document.getElementById('form-success');
        const error = document.getElementById('form-error');

        const email = document.getElementById('email').value.trim();
        const telefoon = document.getElementById('telefoon').value.trim();
        const landcode = document.getElementById('landcode').value;
        if (telefoon) {
          document.getElementById('telefoon-combined').value = landcode + ' ' + telefoon;
        }

        const warning = document.getElementById('contact-warning');
        if (!email && !telefoon) {
          warning.style.display = 'block';
          return;
        }
        warning.style.display = 'none';

        const emailWarning = document.getElementById('email-warning');
        if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
          emailWarning.style.display = 'block';
          return;
        }
        emailWarning.style.display = 'none';

        const phoneWarning = document.getElementById('phone-warning');
        const telefoonVal = telefoon.replace(/[\s\-()]/g, '');
        if (telefoon && (!/^\d+$/.test(telefoonVal) || telefoonVal.length < 9)) {
          phoneWarning.style.display = 'block';
          return;
        }
        phoneWarning.style.display = 'none';

        btn.textContent = i18n[currentLang]['form.sending'];
        btn.disabled = true;
        success.style.display = 'none';
        error.style.display = 'none';

        try {
          const res = await fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: { 'Accept': 'application/json' }
          });
          if (res.ok) {
            success.style.display = 'block';
            form.reset();
            btn.textContent = i18n[currentLang]['form.sent'];
          } else {
            throw new Error();
          }
        } catch {
          error.style.display = 'block';
          btn.textContent = i18n[currentLang]['form.send'];
          btn.disabled = false;
        }
      });
    }

    // ===== WEER =====
    const weatherCodes = {
      0: ['☀️','Helder'], 1: ['🌤️','Vrijwel helder'], 2: ['⛅','Bewolkt'], 3: ['☁️','Zwaar bewolkt'],
      45: ['🌫️','Mist'], 48: ['🌫️','IJsmist'],
      51: ['🌦️','Lichte motregen'], 53: ['🌦️','Motregen'], 55: ['🌧️','Zware motregen'],
      61: ['🌧️','Lichte regen'], 63: ['🌧️','Regen'], 65: ['🌧️','Zware regen'],
      71: ['❄️','Lichte sneeuw'], 73: ['❄️','Sneeuw'], 75: ['❄️','Zware sneeuw'],
      80: ['🌦️','Buien'], 81: ['🌧️','Zware buien'], 82: ['⛈️','Hevige buien'],
      95: ['⛈️','Onweer'], 96: ['⛈️','Onweer met hagel'], 99: ['⛈️','Zwaar onweer']
    };
    const weatherCodesEN = {
      0: 'Clear', 1: 'Mostly clear', 2: 'Partly cloudy', 3: 'Overcast', 45: 'Fog', 48: 'Icy fog',
      51: 'Light drizzle', 53: 'Drizzle', 55: 'Heavy drizzle', 61: 'Light rain', 63: 'Rain', 65: 'Heavy rain',
      71: 'Light snow', 73: 'Snow', 75: 'Heavy snow', 80: 'Showers', 81: 'Heavy showers', 82: 'Violent showers',
      95: 'Thunderstorm', 96: 'Thunderstorm with hail', 99: 'Heavy thunderstorm'
    };
    const weatherCodesDE = {
      0: 'Klar', 1: 'Meist klar', 2: 'Teilweise bewölkt', 3: 'Bedeckt', 45: 'Nebel', 48: 'Eisnebel',
      51: 'Leichter Nieselregen', 53: 'Nieselregen', 55: 'Starker Nieselregen', 61: 'Leichter Regen', 63: 'Regen', 65: 'Starker Regen',
      71: 'Leichter Schnee', 73: 'Schnee', 75: 'Starker Schnee', 80: 'Schauer', 81: 'Starke Schauer', 82: 'Heftige Schauer',
      95: 'Gewitter', 96: 'Gewitter mit Hagel', 99: 'Schweres Gewitter'
    };
    let weatherData = null;
    async function fetchWeather() {
      try {
        const res = await fetch('https://api.open-meteo.com/v1/forecast?latitude=50.889&longitude=6.072&current=temperature_2m,weathercode,windspeed_10m,relativehumidity_2m&wind_speed_unit=kmh&timezone=Europe/Amsterdam');
        const data = await res.json();
        weatherData = data.current;
        updateWeatherDisplay();
      } catch(e) {
        document.getElementById('weather-desc').textContent = '—';
      }
    }
    function updateWeatherDisplay() {
      if (!weatherData) return;
      const code = weatherData.weathercode;
      const temp = Math.round(weatherData.temperature_2m);
      const wind = Math.round(weatherData.windspeed_10m);
      const [icon, descNL] = weatherCodes[code] || ['🌤️', 'Onbekend'];
      const descEN = weatherCodesEN[code] || 'Unknown';
      const descDE = weatherCodesDE[code] || 'Unbekannt';
      const desc = currentLang === 'en' ? descEN : currentLang === 'de' ? descDE : descNL;
      document.getElementById('weather-icon').textContent = icon;
      document.getElementById('weather-temp').textContent = temp + '°C';
      document.getElementById('weather-desc').textContent = desc;
      const windEl = document.getElementById('weather-wind');
      const humidEl = document.getElementById('weather-humid');
      if (windEl) windEl.textContent = wind + ' km/h';
      if (humidEl) humidEl.textContent = Math.round(weatherData.relativehumidity_2m) + '%';
    }
    fetchWeather();
    setInterval(fetchWeather, 600000);

    // ===== STATUS =====
    // Alle drie de dagen komen uit data/contact.json (van/tot en stand, bijgewerkt
    // via beheer.php). De bezoekersmelding gebruikt hele minuten in de lokale baantijd.
    function tijdInMinuten(tijd) {
      if (typeof tijd !== 'string' || !/^(?:[01]\d|2[0-3]):[0-5]\d$/.test(tijd)) return NaN;
      const [uur, minuut] = tijd.split(':').map(Number);
      return uur * 60 + minuut;
    }

    function tijdelijkeBlokken(tijden, dag, nu = new Date()) {
      const afwijking = tijden && tijden.tijdblokken;
      if (!afwijking || !Array.isArray(afwijking.blokken) || afwijking.blokken.length < 2 || afwijking.blokken.length > 3) return [];
      const delen = Object.fromEntries(new Intl.DateTimeFormat('en-GB', {timeZone:'Europe/Amsterdam',year:'numeric',month:'2-digit',day:'2-digit'}).formatToParts(nu).map(p=>[p.type,p.value]));
      const datum = new Date(Date.UTC(+delen.year, +delen.month - 1, +delen.day));
      datum.setUTCDate(datum.getUTCDate() + (dag - datum.getUTCDay() + 7) % 7);
      if (afwijking.datum !== datum.toISOString().slice(0,10)) return [];
      let vorigTot = -1;
      for (const blok of afwijking.blokken) {
        if (!blok || !['open','leden'].includes(blok.status)) return [];
        const van = tijdInMinuten(blok.van), tot = tijdInMinuten(blok.tot);
        if (!(tot > van) || !(van >= vorigTot)) return [];
        vorigTot = tot;
      }
      return afwijking.blokken;
    }

    function blokStatus(blokken, minuut, t) {
      // Een lopend blok heeft altijd voorrang op een aanstaand blok.
      const actief = blokken.find(b => minuut >= tijdInMinuten(b.van) && minuut < tijdInMinuten(b.tot));
      if (actief) return baanstatusVandaag({stand:actief.status,dicht:false,uren:{van:tijdInMinuten(actief.van),tot:tijdInMinuten(actief.tot)}}, minuut, t);
      const volgend = blokken.find(b => tijdInMinuten(b.van) > minuut);
      // Tussen twee blokken is de baan werkelijk gesloten, ook als het volgende
      // blok binnen een uur begint. Voor het eerste blok blijft 'bijna geopend'.
      if (!volgend || volgend !== blokken[0]) return ['status-closed', t['status.closed']];
      return baanstatusVandaag({stand:volgend.status,dicht:false,uren:{van:tijdInMinuten(volgend.van),tot:tijdInMinuten(volgend.tot)}}, minuut,t);
    }

    function baanstatusVandaag(vandaag, minuut, t) {
      if (!vandaag || vandaag.dicht) return ['status-closed', t['status.closed']];
      const { van, tot } = vandaag.uren;
      if (!(tot > van)) return ['status-animo', t['status.unknown']];
      if (minuut < van - 60 || minuut >= tot) return ['status-closed', t['status.closed']];
      if (isOnbekend(vandaag.stand)) return ['status-animo', t['status.unknown']];

      if (minuut < van || minuut >= tot - 15) {
        const fase = minuut < van ? 'status.openingSoon' : 'status.closingSoon';
        const voorwaarde = t[statusSleutels[vandaag.stand]];
        return ['status-soon', voorwaarde ? t[fase] + ' · ' + voorwaarde : t[fase]];
      }
      if (vandaag.stand === 'leden') return ['status-members', t['status.members']];
      if (isAnimo(vandaag.stand)) {
        return ['status-animo', t[vandaag.stand === 'animo_leden' ? 'status.animo.members' : 'status.animo']];
      }
      return ['status-open', t['status.open']];
    }

    function updateStatus() {
      const t = i18n[currentLang];
      // Baanstatus gebruikt altijd de lokale tijd van de vereniging.
      const klok = Object.fromEntries(new Intl.DateTimeFormat('en-GB',{timeZone:'Europe/Amsterdam',weekday:'short',hour:'2-digit',minute:'2-digit',hourCycle:'h23'}).formatToParts(new Date()).map(p=>[p.type,p.value]));
      const day = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'].indexOf(klok.weekday);
      const minuut = Number(klok.hour) * 60 + Number(klok.minute);
      const oh = (contactData && contactData.openingstijden) || {};
      const dagen = [
        { dag: 3, rij: 'hours-wed-row', tijden: oh.woensdag, terugval: 'animo' },
        { dag: 6, rij: 'hours-sat-row', tijden: oh.zaterdag, terugval: 'open' },
        { dag: 0, rij: 'hours-sun-row', tijden: oh.zondag, terugval: 'open' },
      ].map(dag => {
        const tijden = dag.tijden || {};
        const blokken = tijdelijkeBlokken(tijden, dag.dag);
        const stand = blokken.length ? 'open' : dagStatus(tijden, dag.terugval);
        const laatste = blokken[blokken.length - 1];
        return { ...dag, stand, blokken, dicht: isDicht(stand), uren: { van: tijdInMinuten(blokken[0]?.van ?? tijden.van), tot: tijdInMinuten(laatste?.tot ?? tijden.tot) } };
      });
      const vandaag = dagen.find(d => d.dag === day);
      const morgen = dagen.find(d => d.dag === (day + 1) % 7);
      // Zonder CMS-tijd volgt alleen de rijmarkering het bestaande standaardrooster.
      const totVandaag = vandaag && vandaag.uren.tot;
      const eindeMarkering = Number.isFinite(totVandaag) ? totVandaag : (day === 3 ? 22 : 15) * 60;
      const eerstvolgende = vandaag && !vandaag.dicht && minuut < eindeMarkering
        ? vandaag : morgen;
      for (const dag of dagen) {
        document.getElementById(dag.rij).classList.toggle('is-eerstvolgend', dag === eerstvolgende && !dag.dicht);
      }
      const [klasse, tekst] = contactData && contactData.openingstijden
        ? (vandaag?.blokken.length ? blokStatus(vandaag.blokken, minuut, t) : baanstatusVandaag(vandaag, minuut, t))
        : ['status-animo', t['status.unknown']];
      document.querySelectorAll('[data-baanstatus]').forEach(el => {
        if (el.className !== klasse) el.className = klasse;
        if (el.textContent !== tekst) el.textContent = tekst;
      });
    }
    updateStatus();
    // Werk een openstaande pagina ook op het sluitingsmoment en om middernacht bij.
    function verversOpHeleMinuut() {
      setTimeout(function() {
        updateStatus();
        renderContact();
        verversOpHeleMinuut();
      }, 60000 - Date.now() % 60000);
    }
    verversOpHeleMinuut();
    document.addEventListener('visibilitychange', function() {
      if (!document.hidden) { updateStatus(); renderContact(); }
    });

    // ===== FOOTER JAAR =====
    document.getElementById('footer-year').textContent = new Date().getFullYear();

    // De initiële taal wordt pas helemaal onderaan toegepast, nadat alle
    // renderhelpers en hun gedeelde variabelen zijn geïnitialiseerd.

    // ===== ACTIVE NAV =====
    const navItems = document.querySelectorAll('.nav-links li[data-section]');
    if ('IntersectionObserver' in window) {
    const navObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          navItems.forEach(li => li.classList.remove('active'));
          const active = document.querySelector(`.nav-links li[data-section="${entry.target.id}"]`);
          if (active) active.classList.add('active');
        }
      });
    }, { rootMargin: '-40% 0px -50% 0px' });
    document.querySelectorAll('section[id]').forEach(s => navObserver.observe(s));
    }

    // De labels volgen de gekozen taal, ook wanneer autoplay gepauzeerd is.
    function updatePhotoLabels() {
      const labels = {
        nl: ['Foto bekijken','Sluiten','Vorige foto','Volgende foto','Diavoorstelling pauzeren','Diavoorstelling afspelen','Foto'],
        en: ['View photo','Close','Previous photo','Next photo','Pause slideshow','Play slideshow','Photo'],
        de: ['Foto ansehen','Schließen','Vorheriges Foto','Nächstes Foto','Diashow pausieren','Diashow abspielen','Foto']
      }[currentLang];
      document.getElementById('lightbox').setAttribute('aria-label', labels[0]);
      document.getElementById('lightbox-close').setAttribute('aria-label', labels[1]);
      document.querySelector('.carousel-prev').setAttribute('aria-label', labels[2]);
      document.querySelector('.carousel-next').setAttribute('aria-label', labels[3]);
      const toggle = document.querySelector('.carousel-toggle');
      toggle.setAttribute('aria-label', labels[toggle.dataset.paused === 'true' ? 5 : 4]);
      toggle.title = toggle.getAttribute('aria-label');
      document.querySelectorAll('.carousel-dot').forEach((dot,i) => dot.setAttribute('aria-label', labels[6] + ' ' + (i+1)));
      const alt = {
        nl: ['RC045 leden hun crawlers op een rij','Luchtfoto van de RC045 baan','RC045 crawler collage','RC045 crawler collage','RC045 crawler collage','RC045 crawler collage','RC045 crawler in actie op het parcours','RC045 Ford crawler op het podium','RC045 Bronco crawler op het obstakelparcours','RC045 auto over de jump','RC045 auto in de bocht','RC045 auto’s springen over de jump'],
        en: ['RC045 members’ crawlers lined up','Aerial photo of the RC045 track','RC045 crawler collage','RC045 crawler collage','RC045 crawler collage','RC045 crawler collage','RC045 crawler on the course','RC045 Ford crawler on the platform','RC045 Bronco crawler on the obstacle course','RC045 car jumping','RC045 car in a corner','RC045 cars jumping'],
        de: ['Aufgereihte Crawler der RC045-Mitglieder','Luftbild der RC045-Bahn','RC045-Crawler-Collage','RC045-Crawler-Collage','RC045-Crawler-Collage','RC045-Crawler-Collage','RC045-Crawler auf dem Parcours','RC045-Ford-Crawler auf dem Podest','RC045-Bronco-Crawler auf dem Hindernisparcours','RC045-Auto beim Sprung','RC045-Auto in der Kurve','RC045-Autos beim Sprung']
      }[currentLang];
      document.querySelectorAll('button.lightbox-trigger img').forEach((img,i) => { img.alt = alt[i]; });
    }

    // ===== CAROUSEL =====
    // De foto's zijn losgekoppeld van de HTML (data-src en data-bg). Ze worden pas
    // opgehaald wanneer de carousel in beeld komt, en dan alleen de zichtbare slide
    // plus de eerstvolgende. Zo laadt de pagina niet 17 foto's tegelijk.
    const carousel = document.getElementById('photo-carousel');
    if (carousel) {
      const carImages = carousel.querySelectorAll('.carousel-slide');
      const carDots = carousel.querySelectorAll('.carousel-dot');
      let carIndex = 0;
      let carInterval = null;
      let inRange = false;
      const toggle = carousel.querySelector('.carousel-toggle');
      const beperkteBeweging = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)');
      let autoplay = !(beperkteBeweging && beperkteBeweging.matches);

      function laadSlide(n) {
        const slide = carImages[(n + carImages.length) % carImages.length];
        if (!slide || slide.dataset.geladen) return;
        const bg = slide.querySelector('.carousel-slide-bg');
        const img = slide.querySelector('.carousel-img');
        if (bg && bg.dataset.bg) bg.style.backgroundImage = "url('" + bg.dataset.bg + "')";
        if (img && img.dataset.src) img.src = img.dataset.src;
        slide.dataset.geladen = '1';
      }

      function showSlide(i) {
        carIndex = (i + carImages.length) % carImages.length;
        laadSlide(carIndex);
        laadSlide(carIndex + 1); // volgende alvast klaarzetten voor de overgang
        carImages.forEach((img, n) => { img.classList.toggle('active', n === carIndex); img.setAttribute('aria-hidden', String(n !== carIndex)); });
        carDots.forEach((dot, n) => { dot.classList.toggle('active', n === carIndex); if (n === carIndex) dot.setAttribute('aria-current','true'); else dot.removeAttribute('aria-current'); });
      }
      function startAutoplay() {
        if (carInterval || !autoplay || !inRange || document.hidden) return;
        carInterval = setInterval(() => showSlide(carIndex + 1), 5000);
      }
      function stopAutoplay() {
        clearInterval(carInterval);
        carInterval = null;
      }
      function resetAutoplay() {
        stopAutoplay();
        startAutoplay();
      }
      function updateToggle() {
        toggle.dataset.paused = String(!autoplay);
        toggle.textContent = autoplay ? 'Ⅱ' : '▶';
        updatePhotoLabels();
      }
      toggle.addEventListener('click', () => { autoplay = !autoplay; resetAutoplay(); updateToggle(); });
      if (beperkteBeweging) {
        const motionChanged = e => { if (e.matches) { autoplay = false; stopAutoplay(); updateToggle(); } };
        if (beperkteBeweging.addEventListener) beperkteBeweging.addEventListener('change', motionChanged);
        else if (beperkteBeweging.addListener) beperkteBeweging.addListener(motionChanged);
      }
      updateToggle();
      carousel.querySelector('.carousel-prev').addEventListener('click', () => { showSlide(carIndex - 1); resetAutoplay(); });
      carousel.querySelector('.carousel-next').addEventListener('click', () => { showSlide(carIndex + 1); resetAutoplay(); });
      carDots.forEach(dot => dot.addEventListener('click', () => { showSlide(parseInt(dot.dataset.index)); resetAutoplay(); }));

      // Pas starten als de carousel bijna in beeld is, en pauzeren zodra hij eruit is.
      if ('IntersectionObserver' in window) {
        const carObs = new IntersectionObserver(function(entries) {
          entries.forEach(function(e) {
            inRange = e.isIntersecting;
            if (inRange) { showSlide(carIndex); startAutoplay(); }
            else { stopAutoplay(); }
          });
        }, { rootMargin: '200px' });
        carObs.observe(carousel);
      } else {
        inRange = true;
        showSlide(0);
        startAutoplay();
      }

      // Autoplay ook stilzetten als het tabblad naar de achtergrond gaat.
      document.addEventListener('visibilitychange', function() {
        if (document.hidden) stopAutoplay();
        else startAutoplay();
      });
    }

    // ===== LIGHTBOX =====
    initRc045PhotoDialog();
    updatePhotoLabels();

    // ===== HOMEPAGE TEKSTEN (data/homepage.json, bijwerken via beheer.php) =====
    // Hero-intro, "Wie zijn wij", "De baan" en de beschrijvende teksten bij
    // Lidmaatschap stonden hier als vaste tekst per taal in dit bestand zelf.
    // Nu staat de Nederlandse tekst nog steeds hier als vangnet (zichtbaar
    // zolang het JSON-bestand leeg is of niet laadt), maar overschrijft
    // data/homepage.json 'm zodra dat er is. Net als bij sponsors/agenda/
    // nieuws: leeg gelaten EN/DE valt terug op de Nederlandse tekst.
    var homepageData = null;
    var homepageVelden = [
      'hero_intro', 'hero_btn_member', 'hero_btn_more',
      'update_label', 'info_hours', 'info_location', 'info_membership', 'info_weather',
      'about_label', 'about_title', 'about_p1', 'about_p2', 'about_medialink', 'about_storylink', 'about_photos_title',
      'feat1_title', 'feat1_text', 'feat2_title', 'feat2_text',
      'feat3_title', 'feat3_text', 'feat4_title', 'feat4_text',
      'track_label', 'track_title', 'track_p1', 'track_p2',
      'track_region', 'visit_title', 'visit_intro', 'visit_q1', 'visit_a1', 'visit_q2', 'visit_a2', 'visit_q3', 'visit_a3', 'visit_q4', 'visit_a4', 'visit_q5', 'visit_a5',
      'track_f1', 'track_f2', 'track_f3', 'track_f4', 'track_f5', 'track_detail_1', 'track_detail_2', 'track_detail_3',
      'hours_title', 'hours_sat', 'hours_sun', 'hours_wed', 'hours_weather', 'hours_note_attention', 'hours_note_text',
      'rules_sub', 'rules_link',
      'rule1_title', 'rule1_text', 'rule2_title', 'rule2_text', 'rule3_title', 'rule3_text', 'rule4_title', 'rule4_text',
      'rule5_title', 'rule5_text', 'rule6_title', 'rule6_text', 'rule7_title', 'rule7_text',
      'nieuws_sub',
      'agenda_sub',
      'pricing_title', 'pricing_sub',
      'guest_title', 'guest_text', 'guest_adult', 'guest_youth', 'guest_group', 'guest_btn', 'guest_note',
      'member_title', 'member_text', 'member_youth', 'member_senior', 'member_fee', 'member_btn', 'member_note',
      'loc_title', 'addr_title', 'addr_text', 'addr_route', 'instagram_soon',
      'contact_label', 'contact_title', 'contact_text',
      'form_name', 'form_email', 'form_phone', 'form_subject', 'form_select',
      'form_opt1', 'form_opt4', 'form_opt5', 'form_message', 'form_send'
    ];
    // De notities in het gezamenlijke prijzenpaneel staan als opsomming boven de knop.
    // Bron zijn de velden guest_note en member_note (beheer.php), met de
    // i18n-teksten als terugval. Elke regel en
    // elke afgeronde zin binnen die regel wordt een eigen punt. Op een vraagteken
    // wordt niet gesplitst, zodat vraag en antwoord ("Kom je met 4 of meer
    // personen? Meld je dan...") bij elkaar blijven staan. De losse attentieregel
    // (regel 2 en verder, bijvoorbeeld de melding over groepen) staat bovenaan.
    var GEEN_ZINSEINDE = ['i.v.m.', 'bijv.', 'o.a.', 'ca.', 'evt.', 'nr.', 'incl.', 'excl.', 'max.', 'min.', 'dhr.', 'mevr.'];
    function splitsZinnen(regel) {
      return regel
        .replace(/(\.)\s+(?=[A-Z\u00C0-\u00D6\u00D8-\u00DE])/g, function (match, teken, offset, geheel) {
          var laatsteWoord = (geheel.slice(0, offset + 1).match(/\S+$/) || [''])[0].toLowerCase();
          if (GEEN_ZINSEINDE.indexOf(laatsteWoord) !== -1) return match;
          if (/\.[a-z]{2,4}\.$/.test(laatsteWoord)) return match; // e-mailadres of domeinnaam
          return teken + '\n';
        })
        .split('\n')
        .map(function (zin) { return zin.trim(); })
        .filter(Boolean);
    }
    function notitieTekst(veld, i18nSleutel) {
      var bron = homepageData && homepageData[veld];
      if (bron) {
        var uitCms = (bron[currentLang] && String(bron[currentLang]).trim()) ? bron[currentLang] : (bron.nl || '');
        if (String(uitCms).trim()) return uitCms;
      }
      var t = i18n[currentLang] || i18n.nl;
      return (t && t[i18nSleutel]) || i18n.nl[i18nSleutel] || '';
    }
    // Verwijzingen naar het contactformulier en e-mailadressen worden klikbaar
    // gemaakt. De tekst komt uit het CMS, dus die wordt eerst geescaped: er mag
    // geen HTML uit een tekstveld in de pagina belanden.
    var CONTACT_WOORD = { nl: 'contactformulier', en: 'contact form', de: 'Kontaktformular' };
    function escapeHtml(tekst) {
      return String(tekst).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }
    function maakLinks(tekst) {
      var uit = escapeHtml(tekst);
      uit = uit.replace(/([A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,})/g, '<a href="mailto:$1">$1</a>');
      var woord = CONTACT_WOORD[currentLang] || CONTACT_WOORD.nl;
      uit = uit.replace(new RegExp('(' + woord.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + ')', 'i'), '<a href="#contact">$1</a>');
      return uit;
    }
    function renderNotities(elementId, veld, i18nSleutel) {
      var lijst = document.getElementById(elementId);
      if (!lijst) return;
      var regels = notitieTekst(veld, i18nSleutel).split(/\r?\n/).map(function (r) { return r.trim(); }).filter(Boolean);
      if (!regels.length) return;
      var volgorde = regels.length > 1 ? regels.slice(1).concat(regels.slice(0, 1)) : regels;
      var punten = [];
      volgorde.forEach(function (regel) { punten = punten.concat(splitsZinnen(regel)); });
      lijst.innerHTML = punten.map(function (punt) { return '<li>' + maakLinks(punt) + '</li>'; }).join('');
    }
    function renderHomepageTeksten() {
      renderNotities('hp-guest-notes', 'guest_note', 'guest.notes');
      renderNotities('hp-member-notes', 'member_note', 'member.notes');
      if (!homepageData) return;
      homepageVelden.forEach(function (veld) {
        var bron = homepageData[veld];
        if (!bron) return;
        var tekst = (bron[currentLang] && String(bron[currentLang]).trim()) ? bron[currentLang] : (bron.nl || '');
        if (!tekst) return;
        // guest_note en member_note worden als opsomming gerenderd, zie renderNotities().
        if (veld === 'guest_note' || veld === 'member_note') return;
        // De verzendknop heeft al een id (form-btn, gebruikt door de submit-code
        // verderop), dus die krijgt geen hp-form-send maar hergebruikt dat id.
        var elId = veld === 'form_send' ? 'form-btn' : 'hp-' + veld.replace(/_/g, '-');
        var el = document.getElementById(elId);
        // Oude opgeslagen CMS-teksten mogen de nieuwe benamingen niet terugzetten.
        if (veld === 'member_senior') tekst = String(tekst).replace(/seniorlid/gi, 'Lid').replace(/senior member/gi, 'Member').replace(/seniorenmitglied/gi, 'Mitglied');
        if (veld === 'guest_btn') tekst = String(tekst).replace(/\s*→\s*$/, '').trim();
        if (veld === 'member_btn') {
          const oud = /^(?:Ik wil graag lid worden!|I would like to become a member!|Ich möchte gerne Mitglied werden!)\s*→?\s*$/i;
          if (oud.test(String(tekst).trim())) tekst = i18n[currentLang]['member.btn'];
          else tekst = String(tekst).replace(/\s*→\s*$/, '').trim();
        }
        if (el) el.textContent = tekst;
      });
    }
    fetch('data/homepage.json', { cache: 'no-store' })
      .then(function (r) { return r.ok ? r.json() : null; })
      .then(function (d) {
        if (!d) return;
        homepageData = d;
        renderHomepageTeksten();
      })
      .catch(function () {});

    // Lidmaatschapsprijzen worden server-side uit de gedeelde rekentabel opgebouwd.

    // ===== ACTUELE UPDATE STROOK (data/actueel.json, bijwerken via beheer.php) =====
    fetch('data/actueel.json', { cache: 'no-store' })
      .then(function(r) { return r.ok ? r.json() : null; })
      .then(function(d) {
        if (!d || !d.text || !d.text.trim()) return;
        var tekst = d.text.trim();
        document.getElementById('announce-text').textContent = tekst;
        document.getElementById('announce-bar').style.display = 'flex';
        document.getElementById('actueel-hours-text').textContent = tekst;
        document.getElementById('actueel-hours').style.display = 'block';
      })
      .catch(function() {});

    // ===== AGENDA (data/agenda.json, bijwerken via beheer.php) =====
    // Nederlands is verplicht per kaart; Engels/Duits vallen terug op
    // Nederlands als het bestuur die niet heeft ingevuld. renderAgenda()
    // tekent opnieuw bij elke taalwissel (aangeroepen vanuit setLang).
    var agendaMaanden = ['Jan','Feb','Mrt','Apr','Mei','Jun','Jul','Aug','Sep','Okt','Nov','Dec'];
    var agendaTagInfo = {
      opendag:   { klasse: 'open-dag', key: 'agenda.tag.opendag' },
      leden:     { klasse: 'leden',    key: 'agenda.tag.leden' },
      wedstrijd: { klasse: 'wedstrijd', key: 'agenda.tag.wedstrijd' }
    };
    var agendaData = null;

    function renderAgenda() {
      if (!agendaData) return;
      var grid = document.getElementById('agenda-grid');
      grid.innerHTML = ''; // eigen container, alleen door onszelf gevuld
      var t = i18n[currentLang];

      agendaData.forEach(function(ev, i) {
        if (!ev) return;

        // Ondersteunt zowel het oude platte formaat (title/desc als tekst,
        // van vóór de talenvelden) als het huidige formaat ({nl,en,de}), zodat
        // er nooit "undefined" verschijnt als data/agenda.json nog niet
        // opnieuw is opgeslagen.
        var titelIsTekst = typeof ev.title === 'string';
        var titelNl = titelIsTekst ? ev.title : ((ev.title && ev.title.nl) || '');
        if (!titelNl || !String(titelNl).trim()) return;

        var titelTekst = titelNl;
        var omschrijvingTekst = titelIsTekst ? (ev.desc || '') : '';
        if (!titelIsTekst) {
          titelTekst = (ev.title[currentLang] && String(ev.title[currentLang]).trim()) ? ev.title[currentLang] : titelNl;
          var descBron = (typeof ev.desc === 'object' && ev.desc) ? ev.desc : { nl: ev.desc || '' };
          omschrijvingTekst = (descBron[currentLang] && String(descBron[currentLang]).trim()) ? descBron[currentLang] : (descBron.nl || '');
        }

        var info = agendaTagInfo[ev.tag] || agendaTagInfo.leden;
        var dagTekst = '', maandTekst = '';
        if (ev.date && /^\d{4}-\d{2}-\d{2}$/.test(ev.date)) {
          var delen = ev.date.split('-');
          dagTekst = String(parseInt(delen[2], 10));
          maandTekst = agendaMaanden[parseInt(delen[1], 10) - 1] || '';
        }

        var card = document.createElement('div');
        card.className = 'agenda-card' + (ev.past ? ' afgelopen' : '');

        var dateBox = document.createElement('div');
        dateBox.className = 'agenda-card-date';
        var daySpan = document.createElement('span');
        daySpan.className = 'agenda-card-day'; daySpan.textContent = dagTekst;
        var monthSpan = document.createElement('span');
        monthSpan.className = 'agenda-card-month'; monthSpan.textContent = maandTekst;
        dateBox.appendChild(daySpan); dateBox.appendChild(monthSpan);

        var tagSpan = document.createElement('span');
        tagSpan.className = 'agenda-card-tag ' + info.klasse;
        tagSpan.setAttribute('data-i18n', info.key);
        tagSpan.textContent = t[info.key] || '';

        var h3 = document.createElement('h3');
        h3.textContent = titelTekst;

        var p = document.createElement('p');
        p.textContent = omschrijvingTekst;

        var timeBox = document.createElement('div');
        timeBox.className = 'agenda-card-time';
        timeBox.textContent = ev.time ? ('🕙 ' + ev.time) : '';

        card.appendChild(dateBox);
        card.appendChild(tagSpan);
        card.appendChild(h3);
        card.appendChild(p);
        card.appendChild(timeBox);

        if (ev.past) {
          var pastBadge = document.createElement('span');
          pastBadge.className = 'agenda-card-past-badge';
          pastBadge.setAttribute('data-i18n', 'agenda.past');
          pastBadge.textContent = t['agenda.past'] || '';
          card.appendChild(pastBadge);
        }

        grid.appendChild(card);

      });
    }

    fetch('data/agenda.json', { cache: 'no-store' })
      .then(function(r) { return r.ok ? r.json() : []; })
      .then(function(events) {
        agendaData = Array.isArray(events) ? events : [];
        renderAgenda();
      })
      .catch(function() { agendaData = []; });

    // ===== NIEUWS (data/nieuws.json, bijwerken via beheer.php) =====
    // Zelfde opzet als agenda hierboven: sectie blijft verborgen (zie de
    // inline style="display:none" op <section id="nieuws">) totdat er
    // minstens één item met een Nederlandse titel is.
    var nieuwsData = null;

    function nieuwsFormatDatum(datumStr) {
      var m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(datumStr || '');
      if (!m) return '';
      var maanden = agendaMaanden;
      var dag = parseInt(m[3], 10);
      var maand = maanden[parseInt(m[2], 10) - 1];
      return currentLang === 'de' ? (dag + '. ' + maand + ' ' + m[1]) : (dag + ' ' + maand + ' ' + m[1]);
    }

    function renderNieuws() {
      if (!nieuwsData) return;
      var grid = document.getElementById('nieuws-grid');
      var sectie = document.getElementById('nieuws');
      if (!grid || !sectie) return;
      grid.innerHTML = '';
      var t = i18n[currentLang];
      var zichtbaar = 0;

      nieuwsData.forEach(function(item, i) {
        if (!item) return;
        var titelNl = (item.title && item.title.nl) || '';
        if (!String(titelNl).trim()) return;
        zichtbaar++;

        var titelTekst = (item.title[currentLang] && String(item.title[currentLang]).trim()) ? item.title[currentLang] : titelNl;
        var descBron = item.desc || { nl: '' };
        var descTekst = (descBron[currentLang] && String(descBron[currentLang]).trim()) ? descBron[currentLang] : (descBron.nl || '');
        var linktekstBron = item.linktekst || { nl: '' };
        var linktekstTekst = (linktekstBron[currentLang] && String(linktekstBron[currentLang]).trim()) ? linktekstBron[currentLang] : (linktekstBron.nl || '');

        var card = document.createElement('div');
        card.className = 'nieuws-card';

        if (item.date && /^\d{4}-\d{2}-\d{2}$/.test(item.date)) {
          var datumEl = document.createElement('div');
          datumEl.className = 'nieuws-card-date';
          datumEl.textContent = nieuwsFormatDatum(item.date);
          card.appendChild(datumEl);
        }

        var h3 = document.createElement('h3');
        h3.textContent = titelTekst;
        card.appendChild(h3);

        if (descTekst) {
          var p = document.createElement('p');
          p.textContent = descTekst;
          card.appendChild(p);
        }

        if (item.link) {
          var a = document.createElement('a');
          a.href = item.link;
          a.target = '_blank';
          a.rel = 'noopener';
          a.className = 'nieuws-card-link';
          a.textContent = linktekstTekst || t['nieuws.meer'] || 'Lees meer →';
          card.appendChild(a);
        }

        grid.appendChild(card);
      });

      sectie.style.display = zichtbaar > 0 ? '' : 'none';
    }

    fetch('data/nieuws.json', { cache: 'no-store' })
      .then(function(r) { return r.ok ? r.json() : []; })
      .then(function(items) {
        nieuwsData = Array.isArray(items) ? items : [];
        renderNieuws();
      })
      .catch(function() { nieuwsData = []; renderNieuws(); });

    // ===== CONTACT & OPENINGSTIJDEN (data/contact.json, bijwerken via beheer.php) =====
    // Bestaat het bestand nog niet, dan blijft de hardcoded tekst in de HTML
    // gewoon staan (die is gelijk aan de standaardwaarden in beheer.php).
    // renderContact() tekent opnieuw bij elke taalwissel (aangeroepen vanuit setLang),
    // zodat de vertaalde dagnamen kloppen terwijl de tijden/adres/contactgegevens
    // zelf niet per taal worden opgeslagen.
    // Deze pagina haalt contact.json zelf op (openingstijden, adres, links) en
    // zet daarbij ook de Facebook-link in de footer. Deze vlag zorgt dat
    // site-i18n.js dat bestand niet nog een keer ophaalt.
    window.rc045EigenContact = true;
    var contactData = null;
    function vanTotTekst(vanTot) {
      if (!vanTot || !vanTot.van || !vanTot.tot) return '';
      return vanTot.van + ' – ' + vanTot.tot;
    }
    // De dagstand komt uit beheer.php: 'open', 'leden', 'gesloten', 'onderhoud'
    // of 'weer'. 'leden' betekent dat de baan die dag wel open is, maar alleen
    // voor leden; de andere afwijkende standen zijn echte sluitingen.
    var statusSleutels = { animo: 'hours.animo', animo_leden: 'hours.animo.members', leden: 'hours.members', bekend_vrijdag: 'hours.unknown', gesloten: 'hours.closed', onderhoud: 'hours.closed.maintenance', weer: 'hours.closed.weather' };
    // Het icoon staat los van de vertalingen, zodat het maar op één plek hoeft
    // te staan en in alle drie de talen hetzelfde is.
    var statusIconen = { animo: '🤝', animo_leden: '🤝', leden: '👥', gesloten: '⛔', onderhoud: '🔧', weer: '🌧️' };
    // Alleen deze standen betekenen dat de baan dicht is. 'leden' hoort daar
    // bewust niet bij: die dag telt gewoon als open, met een melding erbij.
    function isDicht(status) {
      return status === 'gesloten' || status === 'onderhoud' || status === 'weer';
    }
    // Elke stand die van "normaal open" afwijkt. Dit is bewust een functie en
    // geen lookup in statusSleutels: updateStatus() draait al bij het laden van
    // de pagina, dus voordat de var hierboven een waarde heeft gekregen.
    function isAfwijkend(status) {
      return status === 'leden' || status === 'bekend_vrijdag' || isAnimo(status) || isDicht(status);
    }
    // De baan gaat die dag waarschijnlijk gewoon open, maar de tijd staat nog
    // niet vast: die wordt daarom gedempt getoond in plaats van doorgestreept.
    function isOnbekend(status) {
      return status === 'bekend_vrijdag';
    }
    // De animo-standen horen bij de vaste opzet van een dag en vervallen dus
    // niet vanzelf. Dit is dezelfde afspraak als contactVasteStanden() in
    // beheer.php.
    function isAnimo(status) {
      return status === 'animo' || status === 'animo_leden';
    }
    // 'terugval' is de stand waar de dag op terugvalt zodra een tijdelijke
    // melding vervalt: voor woensdag 'animo', voor het weekend 'open'. Dat is
    // dezelfde afspraak als in beheer.php.
    function dagStatus(dag, terugval) {
      terugval = terugval || 'open';
      var status = (dag && dag.status) || '';
      if (!isAfwijkend(status)) {
        // Bestanden van vóór het keuzemenu hadden alleen een onderhoudsvinkje.
        if (dag && dag.gesloten) status = 'onderhoud';
        else return status === 'open' ? 'open' : terugval;
      }
      if (isAnimo(status)) return status;
      // beheer.php zet er een vervalmoment bij: de betreffende dag om 20:00.
      // Daarna verdwijnt de melding vanzelf, zodat een afwijkende stand niet
      // blijft staan als iemand vergeet hem terug te zetten. Staat er niets, dan blijft
      // de melding staan tot hij handmatig wordt weggehaald.
      if (dag && dag.status_tot) {
        var verval = new Date(dag.status_tot);
        if (!isNaN(verval.getTime()) && Date.now() > verval.getTime()) return terugval;
      }
      return status;
    }
    // De animo-standen horen bij de vaste opzet van een dag, dus die blijven
    // "Woensdag alleen bij voldoende animo". De overige standen zijn tijdelijk
    // (zie contactVasteStanden() in beheer.php) en gelden alleen voor die ene
    // dag: die worden "Deze zondag alleen open voor leden", zodat het niet lijkt
    // of het elke zondag zo is. De dagnaam met "deze" staat als eigen sleutel in
    // de vertalingen, omdat de hoofdletter per taal verschilt: 'deze zondag',
    // maar 'This Sunday' en 'Diesen Sonntag'.
    function dagTekstVoorStand(status, dagSleutel, t) {
      if (!isAnimo(status)) {
        var deze = t['hours.this.' + dagSleutel];
        if (deze) return deze;
      }
      return t['hours.' + dagSleutel];
    }
    function statusTekst(status, dagSleutel, t) {
      var tekst = t[statusSleutels[status]] || t['hours.closed'];
      var icoon = statusIconen[status] ? statusIconen[status] + ' ' : '';
      // De bekendmakingsstand is al een hele zin en krijgt de dagnaam er dus
      // niet voor: "Deze zaterdag vrijdag voor 20.00 uur ..." leest niet.
      if (isOnbekend(status)) return icoon + tekst;
      return icoon + dagTekstVoorStand(status, dagSleutel, t) + ' ' + tekst;
    }
    // Vult een regel in de info-balk: "Zaterdag 10:00 – 15:00". Is de dag dicht,
    // dan wordt de tijd doorgestreept en komt de melding eronder te staan. Bij
    // 'alleen leden' blijft de tijd normaal staan en komt alleen de melding erbij.
    function zetInfoTijd(id, dagSleutel, tijdTekst, status, t, weekendOnbekend) {
      var el = document.getElementById(id);
      if (!el || !tijdTekst) return;
      var dicht = isDicht(status);
      el.textContent = '';
      var dag = document.createElement('span');
      dag.className = 'hours-day';
      dag.textContent = t['hours.' + dagSleutel];
      var dagGroep = document.createElement('span');
      dagGroep.className = 'hours-day-group';
      dagGroep.appendChild(dag);
      var dagCel = document.createElement('span');
      dagCel.className = 'hours-day-cell';
      dagCel.appendChild(dagGroep);
      el.appendChild(dagCel);
      var tijd = document.createElement('span');
      tijd.className = 'info-time';
      tijd.textContent = tijdTekst;
      if (dicht) tijd.classList.add('tijd-gesloten');
      else if (isOnbekend(status)) tijd.classList.add('tijd-onbekend');
      el.appendChild(tijd);
      // Bij minstens één onbekende weekenddag komt er één algemene melding per blok.
      // De dagen en tijden blijven wel afzonderlijk zichtbaar.
      if (status !== 'open' && !(weekendOnbekend && isOnbekend(status))) {
        var melding = document.createElement('span');
        melding.className = 'info-closed-note' + (status === 'leden' ? ' is-leden' : isOnbekend(status) ? ' is-onbekend' : isAnimo(status) ? ' is-animo' : '');
        melding.textContent = statusTekst(status, dagSleutel, t);
        el.appendChild(melding);
      }
    }
    document.querySelectorAll('.hours-info').forEach(function(knop) {
      knop.addEventListener('click', function() {
        const open = knop.getAttribute('aria-expanded') !== 'true';
        knop.setAttribute('aria-expanded', String(open));
        document.getElementById(knop.getAttribute('aria-controls')).hidden = !open;
      });
    });

    function zetHoursRij(rijId, meldingId, dagSleutel, status, t, weekendOnbekend) {
      const rij = document.getElementById(rijId);
      const knop = rij.querySelector('.hours-info');
      const melding = document.getElementById(meldingId);
      const animo = isAnimo(status);
      rij.classList.toggle('is-gesloten', isDicht(status));
      rij.classList.toggle('is-leden', status === 'leden');
      rij.classList.toggle('is-animo', animo);
      rij.classList.toggle('is-onbekend', isOnbekend(status));
      knop.hidden = !animo;
      knop.setAttribute('aria-label', t['hours.info'] + ', ' + t['hours.' + dagSleutel]);
      if (!animo) knop.setAttribute('aria-expanded', 'false');
      if (animo) {
        melding.textContent = t['hours.' + dagSleutel] + ' ' + t[statusSleutels[status]];
        melding.hidden = knop.getAttribute('aria-expanded') !== 'true';
      } else {
        melding.textContent = status === 'open' ? '' : statusTekst(status, dagSleutel, t);
        melding.hidden = status === 'open' || (weekendOnbekend && isOnbekend(status));
      }
    }
    function toonTijdblokken(el, blokken, t, datum) {
      if (!el) return;
      const dagGroep = el.parentElement.querySelector('.hours-day-group');
      if (dagGroep) dagGroep.querySelector('.hours-block-date')?.remove();
      if (!blokken.length) return;
      el.replaceChildren();
      if (dagGroep) {
        const datumLabel = document.createElement('small');
        datumLabel.className = 'hours-block-date';
        datumLabel.textContent = datum.slice(8,10) + '-' + datum.slice(5,7);
        dagGroep.append(datumLabel);
      }
      for (const blok of blokken) {
        const regel = document.createElement('span');
        regel.className = 'hours-block';
        const tijd = document.createElement('span');
        tijd.textContent = vanTotTekst(blok);
        const label = document.createElement('small');
        label.className = 'hours-access ' + (blok.status === 'leden' ? 'is-leden' : 'is-openbaar');
        label.textContent = t[blok.status === 'leden' ? 'hours.block.members' : 'hours.block.public'];
        regel.append(tijd, label);
        el.append(regel);
      }
    }
    // Structured data komt server-side uit dezelfde contactconfiguratie.
    function renderContact() {
      if (!contactData) return;
      var oh = contactData.openingstijden || {};
      var t = i18n[currentLang];
      var bijgewerkt = contactData.openingstijden_bijgewerkt || '';
      document.querySelectorAll('[data-hours-updated]').forEach(function(note) {
        note.querySelector('[data-hours-updated-value]').textContent = bijgewerkt;
        note.hidden = !bijgewerkt;
      });
      var woensdagTekst = vanTotTekst(oh.woensdag);
      var zaterdagTekst = vanTotTekst(oh.zaterdag);
      var zondagTekst = vanTotTekst(oh.zondag);
      var woensdagBlokken = tijdelijkeBlokken(oh.woensdag, 3);
      var zaterdagBlokken = tijdelijkeBlokken(oh.zaterdag, 6);
      var zondagBlokken = tijdelijkeBlokken(oh.zondag, 0);
      var woensdagStatus = woensdagBlokken.length ? 'open' : dagStatus(oh.woensdag, 'animo');
      var zaterdagStatus = zaterdagBlokken.length ? 'open' : dagStatus(oh.zaterdag);
      var zondagStatus = zondagBlokken.length ? 'open' : dagStatus(oh.zondag);
      // Gebruik de effectieve standen (inclusief vervaltijd uit beheer.php).
      // Ook bij één onbekende weekenddag staat de vrijdagmelding boven de tabel.
      var weekendOnbekend = isOnbekend(zaterdagStatus) || isOnbekend(zondagStatus);

      zetInfoTijd('info-sat-value', 'sat', zaterdagTekst, zaterdagStatus, t, weekendOnbekend);
      zetInfoTijd('info-sun-value', 'sun', zondagTekst, zondagStatus, t, weekendOnbekend);

      var elWed = document.getElementById('hours-wed-time');
      // Woensdag was eerder vrije tekst. Staat er in een oud contact.json nog een
      // losse zin, dan blijft die gewoon leesbaar in plaats van te verdwijnen.
      if (elWed) {
        if (woensdagTekst) elWed.textContent = woensdagTekst;
        else if (typeof oh.woensdag === 'string' && oh.woensdag) elWed.textContent = oh.woensdag;
      }
      var elHoursSat = document.getElementById('hours-sat-time');
      if (elHoursSat && zaterdagTekst) elHoursSat.textContent = zaterdagTekst;
      var elHoursSun = document.getElementById('hours-sun-time');
      if (elHoursSun && zondagTekst) elHoursSun.textContent = zondagTekst;
      toonTijdblokken(elWed, woensdagBlokken, t, oh.woensdag?.tijdblokken?.datum);
      toonTijdblokken(elHoursSat, zaterdagBlokken, t, oh.zaterdag?.tijdblokken?.datum);
      toonTijdblokken(elHoursSun, zondagBlokken, t, oh.zondag?.tijdblokken?.datum);
      toonTijdblokken(document.querySelector('#info-sat-value .info-time'), zaterdagBlokken, t, oh.zaterdag?.tijdblokken?.datum);
      toonTijdblokken(document.querySelector('#info-sun-value .info-time'), zondagBlokken, t, oh.zondag?.tijdblokken?.datum);

      zetHoursRij('hours-wed-row', 'hours-wed-closed', 'wed', woensdagTekst ? woensdagStatus : 'open', t);
      zetHoursRij('hours-sat-row', 'hours-sat-closed', 'sat', zaterdagStatus, t, weekendOnbekend);
      zetHoursRij('hours-sun-row', 'hours-sun-closed', 'sun', zondagStatus, t, weekendOnbekend);
      // Iedere locatie toont de melding één keer, ook na een taalwissel.
      ['info-weekend-unknown', 'hours-weekend-unknown'].forEach(function(id) {
        var weekendMelding = document.getElementById(id);
        if (!weekendMelding) return;
        weekendMelding.classList.toggle('is-visible', weekendOnbekend);
        weekendMelding.textContent = weekendOnbekend
          ? statusTekst('bekend_vrijdag', 'sat', t) : '';
      });

      if (contactData.adres_straat) {
        ['info-adres-straat', 'addr-straat'].forEach(function(id) {
          var el = document.getElementById(id);
          if (el) el.textContent = contactData.adres_straat;
        });
      }
      if (contactData.adres_postcode_plaats) {
        ['info-adres-plaats', 'addr-postcode-plaats'].forEach(function(id) {
          var el = document.getElementById(id);
          if (el) el.textContent = contactData.adres_postcode_plaats;
        });
      }


      if (contactData.facebook) {
        ['contact-facebook-link', 'footer-facebook-link'].forEach(function(id) {
          var el = document.getElementById(id);
          if (el) el.href = contactData.facebook;
        });
        var fbValueEl = document.getElementById('contact-facebook-value');
        if (fbValueEl) fbValueEl.textContent = contactData.facebook.replace(/^https?:\/\//i, '').replace(/\/$/, '');
      }
      if (contactData.email) {
        var emailLink = document.getElementById('contact-email-link');
        if (emailLink) emailLink.href = 'mailto:' + contactData.email;
        var emailValue = document.getElementById('contact-email-value');
        if (emailValue) emailValue.textContent = contactData.email;
      }
    }

    fetch('data/contact.json', { cache: 'no-store' })
      .then(function(r) { return r.ok ? r.json() : null; })
      .then(function(d) {
        if (!d) return;
        contactData = d;
        renderContact();
        updateStatus();
      })
      .catch(function() {});

    // Pas de opgeslagen/URL-taal pas toe nadat alle helpers en gedeelde
    // variabelen hierboven hun initiële waarde hebben gekregen. Bij een directe
    // refresh op ?lang=en of ?lang=de riep setLang() eerder renderHomepageTeksten()
    // aan voordat o.a. CONTACT_WOORD was geïnitialiseerd; die JavaScript-fout
    // voorkwam vervolgens dat de overige homepagecode werd uitgevoerd.
    if (currentLang !== 'nl') setLang(currentLang);
    else updateInternalLinks('nl');
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initHomepage, { once: true });
  } else {
    initHomepage();
  }
})();
