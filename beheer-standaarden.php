<?php
// Intern CMS-onderdeel, uitsluitend laden vanuit beheer.php.
if (!defined('RC045_BEHEER_MODULES')) { http_response_code(404); exit; }

// Agenda tags: sleutel => label voor dit formulier. Dezelfde sleutel
// bepaalt op de website automatisch de kleur en de vertaling.
$agendaTags = ['leden' => 'Ledenevenement', 'opendag' => 'Open dag', 'wedstrijd' => 'Wedstrijd'];

// Standaardinhoud voor de agenda, alleen gebruikt zolang data/agenda.json
// nog niet bestaat. Dit zijn de vier evenementen die nu al op de site staan,
// inclusief de originele Engelse en Duitse vertaling, zodat het formulier
// meteen goed gevuld is en opslaan geen zichtbare wijziging geeft.
$agendaStandaard = [
  [
    'date' => '2026-07-19', 'tag' => 'leden', 'time' => '10:00 - 15:00',
    'title' => ['nl' => 'RC045 Clubkampioenschappen (voor leden)', 'en' => 'RC045 Club Championships (members only)', 'de' => 'RC045 Vereinsmeisterschaften (nur für Mitglieder)'],
    'desc'  => ['nl' => 'Een besloten evenement alleen voor leden, de baan is gesloten voor gasten.', 'en' => 'A closed event for members only, the track is closed to guests.', 'de' => 'Eine geschlossene Veranstaltung nur für Mitglieder, die Strecke ist für Gäste geschlossen.'],
  ],
  [
    'date' => '2026-08-23', 'tag' => 'leden', 'time' => '10:00 - 17:00',
    'title' => ['nl' => 'ZomerBBQ met F1 Zandvoort', 'en' => 'Summer BBQ with F1 Zandvoort', 'de' => 'Sommer-BBQ mit F1 Zandvoort'],
    'desc'  => ['nl' => 'Exclusief voor leden. Gezellige BBQ terwijl we de Formule 1 in Zandvoort volgen.', 'en' => 'Exclusive for members. A relaxed BBQ while we watch the Formula 1 race in Zandvoort.', 'de' => 'Exklusiv für Mitglieder. Ein gemütliches BBQ, während wir die Formel 1 in Zandvoort verfolgen.'],
  ],
  [
    'date' => '2026-10-31', 'tag' => 'leden', 'time' => '10:00 - 15:00',
    'title' => ['nl' => 'Onderhoudsdag + Halloweenevent', 'en' => 'Maintenance day + Halloween event', 'de' => 'Wartungstag + Halloween-Event'],
    'desc'  => ['nl' => 'Onderhoud aan de baan gecombineerd met een gezellig Halloween-evenement, exclusief voor leden.', 'en' => 'Track maintenance combined with a fun Halloween event, exclusively for members.', 'de' => 'Streckenwartung kombiniert mit einem gemütlichen Halloween-Event, exklusiv für Mitglieder.'],
  ],
  [
    'date' => '2026-12-13', 'tag' => 'leden', 'time' => '10:00 - 15:00',
    'title' => ['nl' => 'Snert/Kerst-rit', 'en' => 'Pea Soup & Christmas Ride', 'de' => 'Erbsensuppe & Weihnachtsfahrt'],
    'desc'  => ['nl' => 'Gezellige winterrit voor leden, afgesloten met warme snert en kerstsfeer.', 'en' => 'A cosy winter ride for members, finished off with warm pea soup and Christmas cheer.', 'de' => 'Eine gemütliche Winterfahrt für Mitglieder, abgeschlossen mit warmer Erbsensuppe und Weihnachtsstimmung.'],
  ],
];

// Standaardinhoud voor de FAQ, alleen gebruikt zolang data/faq.json nog niet
// bestaat. Dit zijn de vijf vragen die nu al op aanmelden.html staan, inclusief
// de originele Engelse en Duitse vertaling, zodat het formulier meteen goed
// gevuld is en opslaan geen zichtbare wijziging geeft.
$faqStandaard = [
  [
    'q' => ['nl' => 'Wanneer ben ik officieel lid?', 'en' => 'When am I officially a member?', 'de' => 'Wann bin ich offiziell Mitglied?'],
    'a' => [
      'nl' => 'Je bent officieel lid zodra je aanmelding is bevestigd door het bestuur én de contributie is ontvangen op onze bankrekening. Je ontvangt dan een bevestiging per e-mail of via de WhatsApp groep.',
      'en' => 'You are officially a member once your registration has been confirmed by the board and the membership fee has been received in our bank account. You will then receive a confirmation by email or via the WhatsApp group.',
      'de' => 'Du bist offiziell Mitglied, sobald deine Anmeldung vom Vorstand bestätigt wurde und der Mitgliedsbeitrag auf unserem Konto eingegangen ist. Du erhältst dann eine Bestätigung per E-Mail oder über die WhatsApp-Gruppe.',
    ],
  ],
  [
    'q' => ['nl' => 'Hoe bereken ik mijn contributie?', 'en' => 'How is my membership fee calculated?', 'de' => 'Wie wird mein Mitgliedsbeitrag berechnet?'],
    'a' => [
      'nl' => 'De contributie wordt berekend op basis van de maand waarin je je aanmeldt. Je betaalt voor de resterende maanden van het jaar. De exacte berekening zie je automatisch zodra je je geboortedatum invult.',
      'en' => 'The fee is calculated based on the month you register. You pay for the remaining months of the year. The exact amount is shown automatically once you enter your date of birth.',
      'de' => 'Der Beitrag wird anhand des Monats berechnet, in dem du dich anmeldest. Du zahlst für die verbleibenden Monate des Jahres. Den genauen Betrag siehst du automatisch, sobald du dein Geburtsdatum eingibst.',
    ],
  ],
  [
    'q' => ['nl' => 'Wat als ik later in het jaar lid word?', 'en' => 'What if I join later in the year?', 'de' => 'Was ist, wenn ich erst später im Jahr beitrete?'],
    'a' => [
      'nl' => 'Dan betaal je een pro-rata bedrag voor de resterende maanden. Schrijf je in december in? Dan betaal je geen contributie voor het lopende jaar, maar wel direct de eenmalige inschrijfkosten en de volledige contributie voor het volgende jaar.',
      'en' => 'You pay a pro-rata amount for the remaining months. Joining in December? You pay no membership fee for the current year, but the one-time registration fee and the full membership fee for the following year are due immediately.',
      'de' => 'Du zahlst dann einen anteiligen Betrag für die verbleibenden Monate. Wenn du im Dezember beitrittst, zahlst du keinen Mitgliedsbeitrag für das laufende Jahr, aber die einmalige Anmeldegebühr und den vollen Mitgliedsbeitrag für das nächste Jahr sofort.',
    ],
  ],
  [
    'q' => ['nl' => 'Moet ik elk jaar opnieuw betalen?', 'en' => 'Do I need to pay every year?', 'de' => 'Muss ich jedes Jahr erneut zahlen?'],
    'a' => [
      'nl' => 'Ja, de contributie wordt jaarlijks geïnd. Je ontvangt hierover tijdig bericht via de WhatsApp groep of nieuwsbrief.',
      'en' => 'Yes, membership fees are collected annually. You will be notified in time via the WhatsApp group or newsletter.',
      'de' => 'Ja, der Mitgliedsbeitrag wird jährlich erhoben. Du wirst rechtzeitig über die WhatsApp-Gruppe oder den Newsletter informiert.',
    ],
  ],
  [
    'q' => ['nl' => 'Kan ik eerst komen kijken voor ik lid word?', 'en' => 'Can I come and have a look before joining?', 'de' => 'Kann ich erst vorbeischauen, bevor ich Mitglied werde?'],
    'a' => [
      'nl' => 'Ja, je kunt altijd eerst als gastrijder langskomen. Volwassenen betalen €10, jeugd t/m 15 jaar betaalt €5 per dag. Meld je bij aankomst bij een bestuurslid.',
      'en' => 'Yes, you can always come as a guest rider first. Adults pay €10, youth up to 15 years pay €5 per day. Check in with a board member on arrival.',
      'de' => 'Ja, du kannst jederzeit als Gastfahrer vorbeikommen. Erwachsene zahlen €10, Jugendliche bis 15 Jahre zahlen €5 pro Tag. Melde dich bei einem Vorstandsmitglied.',
    ],
  ],
];

// Standaardinhoud voor de sponsors, alleen gebruikt zolang data/sponsors.json
// nog niet bestaat. Dit zijn de vijf sponsors die nu al op de site staan.
$sponsorStandaard = [
  ['name' => 'Traxxas', 'url' => '', 'logo' => 'traxxas.png'],
  ['name' => 'Kok Lexmond', 'url' => '', 'logo' => 'kok-lexmond.png'],
  ['name' => 'Toemen', 'url' => '', 'logo' => 'toemen.png'],
  ['name' => 'Shamrock', 'url' => '', 'logo' => 'shamrock.png'],
  ['name' => 'Rothy', 'url' => '', 'logo' => 'rothy.png'],
];

// Standaardtekst voor de "sponsor worden"-oproep onderaan elke pagina, onder
// de sponsorlogo's. Het woord "contactformulier" (of de vertaling ervan) wordt
// op de website automatisch een link naar het contactformulier op de homepage;
// dat gebeurt puur op basis van dat woord in de tekst, dus het moet er letterlijk
// in blijven staan.
$sponsorCtaStandaard = [
  'nl' => 'Sponsor worden? Neem contact op via het contactformulier.',
  'en' => 'Want to become a sponsor? Get in touch via the contact form.',
  'de' => 'Sponsor werden? Kontaktieren Sie uns über das Kontaktformular.',
];

// Standaardinhoud voor de mediaberichten op media.html, alleen gebruikt zolang
// data/media.json nog niet bestaat. Dit zijn de zeven items die nu al op de
// site staan, inclusief de originele Engelse en Duitse vertaling. 'date' is
// steeds de canonieke datum (jjjj-mm-dd); de website zet dat zelf om naar de
// juiste datumnotatie per taal, dus hier hoeft maar één datum ingevuld te worden.
$mediaStandaard = [
  [
    'date' => '2020-11-08', 'bron' => 'Omroep Landgraaf', 'icoon' => '📺',
    'title' => ['nl' => 'Interview Omroep Landgraaf', 'en' => 'Interview Omroep Landgraaf', 'de' => 'Interview Omroep Landgraaf'],
    'desc'  => ['nl' => 'Omroep Landgraaf bracht een interview over onze RC-autoclub, nog voordat we een eigen baan hadden.', 'en' => 'Omroep Landgraaf aired an interview about our RC car club, before we had our own track.', 'de' => 'Omroep Landgraaf brachte ein Interview über unseren RC-Auto-Verein, noch bevor wir eine eigene Strecke hatten.'],
    'link' => 'https://www.facebook.com/OmroepLandgraaf/videos/3636393673049251/',
    'linktekst' => ['nl' => 'Bekijk op Facebook →', 'en' => 'Watch on Facebook →', 'de' => 'Auf Facebook ansehen →'],
  ],
  [
    'date' => '2020-12-06', 'bron' => 'Omroep Landgraaf', 'icoon' => '📺',
    'title' => ['nl' => 'Interview Omroep Landgraaf: Caravanrace', 'en' => 'Interview Omroep Landgraaf: Caravanrace', 'de' => 'Interview Omroep Landgraaf: Caravanrace'],
    'desc'  => ['nl' => 'Een tweede interview met Omroep Landgraaf, ditmaal over de Caravanrace die onze leden organiseerden.', 'en' => 'A second interview with Omroep Landgraaf, this time about the Caravanrace organised by our members.', 'de' => 'Ein zweites Interview mit Omroep Landgraaf, diesmal über das Caravanrennen, das unsere Mitglieder organisierten.'],
    'link' => 'https://www.facebook.com/OmroepLandgraaf/videos/739268850304412/',
    'linktekst' => ['nl' => 'Bekijk op Facebook →', 'en' => 'Watch on Facebook →', 'de' => 'Auf Facebook ansehen →'],
  ],
  [
    'date' => '2021-04-25', 'bron' => 'Omroep Landgraaf', 'icoon' => '📰',
    'title' => ['nl' => 'Artikel Omroep Landgraaf', 'en' => 'Article Omroep Landgraaf', 'de' => 'Artikel Omroep Landgraaf'],
    'desc'  => ['nl' => 'Omroep Landgraaf schreef een artikel over RC045 en de groeiende populariteit van onze hobby in de regio.', 'en' => 'Omroep Landgraaf wrote an article about RC045 and the growing popularity of our hobby in the region.', 'de' => 'Omroep Landgraaf schrieb einen Artikel über RC045 und die wachsende Beliebtheit unseres Hobbys in der Region.'],
    'link' => 'https://www.facebook.com/OmroepLandgraaf/posts/4235498243148100',
    'linktekst' => ['nl' => 'Lees het artikel →', 'en' => 'Read the article →', 'de' => 'Artikel lesen →'],
  ],
  [
    'date' => '2021-04-29', 'bron' => 'ZO-NWS', 'icoon' => '📰',
    'title' => ['nl' => 'Artikel ZO-NWS: Club RC-auto\'s groeit uit jasje', 'en' => 'Article ZO-NWS: RC car club outgrows itself', 'de' => 'Artikel ZO-NWS: RC-Auto-Club wächst aus den Nähten'],
    'desc'  => ['nl' => 'ZO-NWS berichtte over de snelle groei van RC045 en de zoektocht naar een eigen locatie voor onze baan.', 'en' => 'ZO-NWS reported on the rapid growth of RC045 and the search for a dedicated location for our track.', 'de' => 'ZO-NWS berichtete über das schnelle Wachstum von RC045 und die Suche nach einem eigenen Gelände für unsere Strecke.'],
    'link' => 'https://www.zo-nws.nl/video-club-rc-autos-groeit-uit-jasje',
    'linktekst' => ['nl' => 'Lees het artikel →', 'en' => 'Read the article →', 'de' => 'Artikel lesen →'],
  ],
  [
    'date' => '2021-05-04', 'bron' => 'L1mburg', 'icoon' => '📺',
    'title' => ['nl' => 'Route Regio: op zoek naar een nieuwe locatie', 'en' => 'Route Regio: looking for a new location', 'de' => 'Route Regio: auf der Suche nach einem neuen Gelände'],
    'desc'  => ['nl' => 'L1 volgde RC045 in de zoektocht naar een nieuwe locatie voor de club.', 'en' => "L1 followed RC045's search for a new location for the club.", 'de' => 'L1 begleitete RC045 bei der Suche nach einem neuen Gelände für den Verein.'],
    'link' => 'https://www.l1.nl/nieuws/2535856/route-regio-rc-045-is-op-zoek-naar-een-nieuwe-locatie',
    'linktekst' => ['nl' => 'Bekijk de reportage →', 'en' => 'Watch the report →', 'de' => 'Reportage ansehen →'],
  ],
  [
    'date' => '2022-11-20', 'bron' => 'Omroep Landgraaf', 'icoon' => '📺',
    'title' => ['nl' => 'Interview Omroep Landgraaf: opening nieuwe locatie', 'en' => 'Omroep Landgraaf interview: new location opening', 'de' => 'Interview Omroep Landgraaf: Eröffnung des neuen Geländes'],
    'desc'  => ['nl' => 'Omroep Landgraaf was aanwezig bij de opening van onze nieuwe baan aan de Wijngaardsberg in Kerkrade, nadat we waren verhuisd vanaf het veldje bij sporthal Strijthagen.', 'en' => 'Omroep Landgraaf attended the opening of our new track at the Wijngaardsberg in Kerkrade, after our move from the field near sports hall Strijthagen.', 'de' => 'Omroep Landgraaf war bei der Eröffnung unserer neuen Bahn am Wijngaardsberg in Kerkrade dabei, nachdem wir vom Feld bei der Sporthalle Strijthagen umgezogen waren.'],
    'link' => 'https://www.facebook.com/watch/?v=828115825105155',
    'linktekst' => ['nl' => 'Bekijk op Facebook →', 'en' => 'Watch on Facebook →', 'de' => 'Auf Facebook ansehen →'],
  ],
  [
    'date' => '2024-02-13', 'bron' => 'L1mburg', 'icoon' => '📺',
    'title' => ['nl' => 'Route Regio: eindelijk een eigen terrein', 'en' => 'Route Regio: finally our own site', 'de' => 'Route Regio: endlich ein eigenes Gelände'],
    'desc'  => ['nl' => 'Ruim twee jaar later keerde L1 terug: RC045 had eindelijk een eigen terrein gevonden.', 'en' => 'Over two years later, L1 returned: RC045 had finally found its own site.', 'de' => 'Über zwei Jahre später kehrte L1 zurück: RC045 hatte endlich ein eigenes Gelände gefunden.'],
    'link' => 'https://www.l1.nl/nieuws/2542087/route-regio-rc045-heeft-eindelijk-een-eigen-terrein',
    'linktekst' => ['nl' => 'Bekijk de reportage →', 'en' => 'Watch the report →', 'de' => 'Reportage ansehen →'],
  ],
];

// Standaardinhoud voor het nieuwsblok op de homepage, alleen gebruikt zolang
// data/nieuws.json nog niet bestaat. Leeg: het nieuwsblok toont zichzelf
// pas zodra er via het tabblad "Nieuws" een eerste item is toegevoegd.
$nieuwsStandaard = [];

// Standaardinhoud voor de homepage-teksten, alleen gebruikt zolang
// data/homepage.json nog niet bestaat. Zelfde tekst als voorheen hardcoded
// in index.html stond (NL/EN/DE), zodat er bij de allereerste keer laden
// niets verandert aan wat bezoekers zien totdat iemand dit tabblad
// gebruikt.
$homepageStandaard = [
  'landing_crawlerbaan_meta_title' => ['nl' => 'RC-crawlerbaan in Kerkrade | RC045', 'en' => 'RC crawler course in South Limburg | RC045', 'de' => 'RC-Crawler-Parcours bei Aachen | RC045'],
  'landing_crawlerbaan_meta_description' => ['nl' => 'Ontdek het offroad crawlerparcours van RC045 in Eygelshoven (Kerkrade). Rijd met je elektrische crawler over obstakels en bekijk hoe je als gast kunt komen rijden.', 'en' => 'Explore RC045’s off-road crawler course in Eygelshoven, Kerkrade. Drive your electric crawler over obstacles and find out how to visit as a guest.', 'de' => 'Entdecke den Offroad-Crawler-Parcours von RC045 in Eygelshoven bei Kerkrade. Fahre mit deinem Elektro-Crawler über Hindernisse und informiere dich zum Gastfahren.'],
  'landing_basherbaan_meta_title' => ['nl' => 'RC-basherbaan en offroad rijden | RC045', 'en' => 'RC bashing and off-road track | RC045', 'de' => 'RC-Basher- und Offroad-Strecke | RC045'],
  'landing_basherbaan_meta_description' => ['nl' => 'Rijd met je elektrische buggy of truggy op de offroad basherbaan van RC045 in Eygelshoven, Zuid-Limburg. Bekijk de baanregels en plan je bezoek.', 'en' => 'Drive your electric buggy or truggy on RC045’s off-road bashing track in Eygelshoven, South Limburg. Check the rules and plan your visit.', 'de' => 'Fahre mit deinem Elektro-Buggy oder Truggy auf der Offroad-Basher-Strecke von RC045 in Eygelshoven. Beachte die Regeln und plane deinen Besuch.'],
  'landing_jump_track_meta_title' => ['nl' => 'RC-jump-track met schans in Kerkrade | RC045', 'en' => 'RC jump track in Kerkrade | RC045', 'de' => 'RC-Jump-Track bei Aachen | RC045'],
  'landing_jump_track_meta_description' => ['nl' => 'Ontdek de RC-jump-track met schans bij RC045 in Eygelshoven. Oefen sprongen met elektrische RC-auto’s en lees de veiligheidsregels voor je bezoek.', 'en' => 'Discover the RC jump track at RC045 in Eygelshoven. Practise jumps with electric RC cars and read the safety rules before visiting.', 'de' => 'Entdecke den RC-Jump-Track mit Schanze bei RC045 in Eygelshoven. Übe Sprünge mit Elektro-RC-Autos und lies vorab die Sicherheitsregeln.'],
  'landing_gastrijden_meta_title' => ['nl' => 'RC gastrijden in Zuid-Limburg | RC045', 'en' => 'Guest RC driving in South Limburg | RC045', 'de' => 'RC-Gastfahren bei Kerkrade und Aachen | RC045'],
  'landing_gastrijden_meta_description' => ['nl' => 'Kom een dag gastrijden bij RC045 in Eygelshoven zonder lidmaatschap. Bekijk de actuele tarieven, openbare openingstijden en voorwaarden voor je eerste bezoek.', 'en' => 'Visit RC045 in Eygelshoven for a day of guest driving without membership. Check current rates, public opening hours and conditions for your first visit.', 'de' => 'Komm zum Gastfahren zu RC045 in Eygelshoven, auch ohne Mitgliedschaft. Informiere dich über aktuelle Preise, öffentliche Öffnungszeiten und Bedingungen.'],
  'landing_crawlerbaan_title' => ['nl' => 'RC-crawlerbaan in Eygelshoven', 'en' => 'RC crawler course in Eygelshoven', 'de' => 'RC-Crawler-Parcours in Eygelshoven'],
  'landing_crawlerbaan_intro' => ['nl' => 'Bij RC045 draait crawlen om controle, grip en het kiezen van een goede lijn. Op ons offroadparcours in Zuid-Limburg kun je met je elektrische RC-crawler oefenen en nieuwe uitdagingen ontdekken.', 'en' => 'Crawling at RC045 is about control, grip and choosing a good line. Practise with your electric RC crawler and discover new challenges on our off-road course in South Limburg.', 'de' => 'Beim Crawlen bei RC045 geht es um Kontrolle, Grip und die richtige Linie. Übe mit deinem Elektro-Crawler auf unserem Offroad-Parcours in Südlimburg.'],
  'landing_crawlerbaan_heading' => ['nl' => 'Technisch rijden over obstakels', 'en' => 'Technical driving over obstacles', 'de' => 'Technisches Fahren über Hindernisse'],
  'landing_crawlerbaan_body' => ['nl' => 'Het crawlerparcours is speciaal bedoeld voor crawlerauto’s. Probeer verschillende lijnen, rijd beheerst en geef andere rijders voldoende ruimte. Beginners kunnen ervaring opdoen met de obstakels; ervaren rijders kunnen hun techniek verder ontwikkelen.', 'en' => 'The course is specifically for crawler vehicles. Try different lines, drive with control and leave space for other drivers. Beginners can learn to tackle obstacles, while experienced drivers can refine their technique.', 'de' => 'Der Parcours ist speziell für Crawler vorgesehen. Probiere verschiedene Linien aus, fahre kontrolliert und lass anderen Fahrern ausreichend Platz. Anfänger können Erfahrungen sammeln, Fortgeschrittene ihre Technik verbessern.'],
  'landing_crawlerbaan_prepare' => ['nl' => 'Neem je eigen elektrische crawler, accu’s en geschikte laadapparatuur mee. Andere voertuigtypen horen niet op de crawlerbaan. Volg het baanreglement en houd als toeschouwer gepaste afstand.', 'en' => 'Bring your own electric crawler, batteries and suitable charging equipment. Other vehicle types are not permitted on the crawler course. Follow the track regulations and keep a suitable distance as a spectator.', 'de' => 'Bringe deinen eigenen Elektro-Crawler, Akkus und geeignete Ladegeräte mit. Andere Fahrzeugtypen gehören nicht auf den Crawler-Parcours. Beachte die Streckenordnung und halte als Zuschauer ausreichend Abstand.'],
  'landing_basherbaan_title' => ['nl' => 'RC-basherbaan in Kerkrade', 'en' => 'RC bashing track in Kerkrade', 'de' => 'RC-Basher-Strecke in Kerkrade'],
  'landing_basherbaan_intro' => ['nl' => 'Hou je van offroad rijden met elektrische RC-auto’s? Op de basherbaan van RC045 in Eygelshoven kun je met bochten en wisselend terrein aan de slag, samen met andere liefhebbers.', 'en' => 'Enjoy off-road driving with electric RC cars? At RC045’s bashing track in Eygelshoven you can tackle corners and varied terrain alongside other enthusiasts.', 'de' => 'Du fährst gerne mit elektrischen RC-Autos im Gelände? Auf der Basher-Strecke von RC045 in Eygelshoven kannst du mit anderen Hobbyfahrern Kurven und wechselndes Gelände meistern.'],
  'landing_basherbaan_heading' => ['nl' => 'Bochten, controle en rijplezier', 'en' => 'Corners, control and driving fun', 'de' => 'Kurven, Kontrolle und Fahrspaß'],
  'landing_basherbaan_body' => ['nl' => 'De baan is bedoeld voor elektrisch aangedreven RC-auto’s, zoals buggy’s en truggies. Leer de baan kennen voordat je sneller gaat rijden, houd rekening met andere rijders en volg de aanwijzingen van de baanmeester. Er gelden aparte regels voor de crawlerbaan en jump-track.', 'en' => 'The track is for electric RC cars such as buggies and truggies. Learn the layout before increasing speed, consider other drivers and follow the track marshal’s instructions. Separate rules apply to the crawler course and jump track.', 'de' => 'Die Strecke ist für Elektro-RC-Autos wie Buggys und Truggys vorgesehen. Lerne den Streckenverlauf kennen, bevor du schneller fährst, nimm Rücksicht und befolge die Anweisungen des Streckenpostens. Für Crawler-Parcours und Jump-Track gelten eigene Regeln.'],
  'landing_basherbaan_prepare' => ['nl' => 'Controleer vooraf of je auto technisch in orde is. Nitro- en benzineauto’s zijn niet toegestaan. Laad accu’s buiten op de daarvoor bestemde plek en lees het baanreglement voordat je gaat rijden.', 'en' => 'Check that your car is in good working order. Nitro and petrol cars are not allowed. Charge batteries outdoors in the designated area and read the track regulations before driving.', 'de' => 'Prüfe vorab den technischen Zustand deines Autos. Nitro- und Benzinfahrzeuge sind nicht erlaubt. Lade Akkus draußen am vorgesehenen Ladeplatz und lies vor dem Fahren die Streckenordnung.'],
  'landing_jump_track_title' => ['nl' => 'RC-jump-track in Zuid-Limburg', 'en' => 'RC jump track in South Limburg', 'de' => 'RC-Jump-Track in Südlimburg'],
  'landing_jump_track_intro' => ['nl' => 'Op de jump-track van RC045 in Eygelshoven staat springen met elektrische RC-auto’s centraal. Met de schans kun je oefenen met aanrijden, controle in de lucht en gecontroleerd landen.', 'en' => 'Jumping with electric RC cars is the focus of RC045’s jump track in Eygelshoven. Practise your approach, control in the air and controlled landings on the ramp.', 'de' => 'Auf dem Jump-Track von RC045 in Eygelshoven dreht sich alles um Sprünge mit Elektro-RC-Autos. Übe Anfahrt, Kontrolle in der Luft und kontrollierte Landungen an der Schanze.'],
  'landing_jump_track_heading' => ['nl' => 'Springen met aandacht voor veiligheid', 'en' => 'Jumping with safety in mind', 'de' => 'Springen mit Blick auf die Sicherheit'],
  'landing_jump_track_body' => ['nl' => 'Bouw je sprongen rustig op en stem snelheid af op je auto en ervaring. Alleen aangewezen personen mogen rondom de schans staan. Rijders staan aan de voorzijde en volgen de aanwijzingen van de baanmeester. Stop direct met rijden als de baanmeester een signaal geeft of gaat bewegen.', 'en' => 'Build up your jumps gradually and adapt speed to your car and experience. Only designated people may stand around the ramp. Drivers stand at the front and follow the track marshal’s instructions. Stop immediately when the marshal signals or starts moving.', 'de' => 'Steigere die Sprünge langsam und passe die Geschwindigkeit deinem Auto und deiner Erfahrung an. Nur eingewiesene Personen dürfen sich um die Schanze aufhalten. Fahrer stehen vorne und befolgen die Anweisungen des Streckenpostens. Halte sofort an, wenn dieser ein Signal gibt oder sich in Bewegung setzt.'],
  'landing_jump_track_prepare' => ['nl' => 'Zorg dat onderdelen en accu’s goed vastzitten. Is een auto beschadigd of stilgevallen bij de schans? Laat de baanmeester deze ophalen. Lees de volledige veiligheidsregels in het baanreglement.', 'en' => 'Make sure components and batteries are secure. If a car is damaged or stops near the ramp, let the track marshal retrieve it. Read the full safety rules in the track regulations.', 'de' => 'Achte darauf, dass Bauteile und Akkus fest sitzen. Bleibt ein Auto beschädigt an der Schanze stehen, lass es vom Streckenposten bergen. Lies die vollständigen Sicherheitsregeln in der Streckenordnung.'],
  'landing_gastrijden_title' => ['nl' => 'Een dag RC rijden als gastrijder', 'en' => 'A day of RC driving as a guest', 'de' => 'Ein Tag RC-Fahren als Gast'],
  'landing_gastrijden_intro' => ['nl' => 'Wil je kennismaken met onze RC-club zonder meteen lid te worden? Tijdens openbare openingstijden kun je bij RC045 in Eygelshoven een dag met je eigen elektrische RC-auto komen rijden.', 'en' => 'Want to get to know our RC club before becoming a member? During public opening hours, bring your own electric RC car for a day of guest driving at RC045 in Eygelshoven.', 'de' => 'Du möchtest unseren RC-Verein kennenlernen, bevor du Mitglied wirst? Während der öffentlichen Öffnungszeiten kannst du mit deinem eigenen Elektro-RC-Auto einen Tag als Gast bei RC045 in Eygelshoven fahren.'],
  'landing_gastrijden_heading' => ['nl' => 'Zo werkt je eerste bezoek', 'en' => 'How your first visit works', 'de' => 'So läuft dein erster Besuch ab'],
  'landing_gastrijden_body' => ['nl' => 'Bekijk eerst de actuele openingstijden en tarieven op de homepage. Meld je bij aankomst bij een bestuurslid of sleuteldrager. Het baanreglement wordt met je besproken. Tijdens besloten evenementen en ledenactiviteiten is gastrijden niet mogelijk. Kom je met vier of meer personen, neem dan vooraf contact op.', 'en' => 'Check current opening hours and rates on the homepage first. On arrival, check in with a board member or keyholder, who will discuss the track rules with you. Guest driving is unavailable at private or members-only events. Contact us in advance if you are coming with four or more people.', 'de' => 'Prüfe zuerst die aktuellen Öffnungszeiten und Preise auf der Startseite. Melde dich bei der Ankunft bei einem Vorstandsmitglied oder Schlüsselinhaber; die Streckenordnung wird mit dir besprochen. Bei geschlossenen Veranstaltungen und Mitgliederaktivitäten ist Gastfahren nicht möglich. Bei Gruppen ab vier Personen nimm bitte vorher Kontakt auf.'],
  'landing_gastrijden_prepare' => ['nl' => 'Neem je eigen elektrisch aangedreven RC-auto, accu’s en laadapparatuur mee. Kinderen vanaf vier jaar zijn welkom; rijders jonger dan zestien jaar moeten begeleid worden door een ouder of verzorger. Bevalt het rijden? Dan kun je je online aanmelden als lid.', 'en' => 'Bring your own electric RC car, batteries and charging equipment. Children aged four and above are welcome; drivers under sixteen must be accompanied by a parent or guardian. Enjoyed your visit? You can sign up online to become a member.', 'de' => 'Bringe dein eigenes Elektro-RC-Auto, Akkus und Ladegeräte mit. Kinder ab vier Jahren sind willkommen; Fahrer unter sechzehn Jahren müssen von einem Elternteil oder Erziehungsberechtigten begleitet werden. Gefällt dir das Fahren? Dann kannst du dich online als Mitglied anmelden.'],
  'track_region' => ['nl' => 'Onze RC-baan ligt in Eygelshoven (gemeente Kerkrade), in Parkstad Limburg. Zoek je een plek om met je RC-auto te rijden vanuit Heerlen, Landgraaf of elders in Zuid-Limburg? Ook bezoekers uit Belgisch Limburg en de Duitse grensregio rond Herzogenrath en Aken zijn welkom.', 'en' => 'Our RC track is in Eygelshoven, Kerkrade, in the Parkstad region of South Limburg. If you are looking for somewhere to drive your RC car from Heerlen, Landgraaf or elsewhere in South Limburg, come and visit us. Visitors from Belgian Limburg and the German border region around Herzogenrath and Aachen are welcome too.', 'de' => 'Unsere RC-Car-Strecke liegt in Eygelshoven bei Kerkrade in der Region Parkstad (Südlimburg, Niederlande). Sie ist ein Anlaufpunkt für RC-Fahrer aus Heerlen, Landgraaf, dem belgischen Limburg sowie dem deutschen Grenzgebiet rund um Herzogenrath und Aachen.'],
  'visit_title' => ['nl' => 'Veelgestelde vragen over RC rijden bij RC045', 'en' => 'Frequently asked questions about driving RC cars at RC045', 'de' => 'Häufige Fragen zum RC-Fahren bei RC045'],
  'visit_intro' => ['nl' => 'Voor je eerste bezoek aan onze RC-baan in Zuid-Limburg: dit is handig om te weten.', 'en' => 'Planning your first visit to our RC track in South Limburg? Here is what you need to know.', 'de' => 'Du planst deinen ersten Besuch auf unserer RC-Strecke in Südlimburg? Das solltest du wissen.'],
  'visit_q1' => ['nl' => 'Waar kan ik met mijn RC-auto rijden in Zuid-Limburg?', 'en' => 'Where can I drive my RC car in South Limburg?', 'de' => 'Wo kann ich in Südlimburg mit meinem RC-Auto fahren?'],
  'visit_a1' => ['nl' => 'Bij RC045 in Eygelshoven (Kerkrade) kun je met elektrische RC-auto’s rijden. We hebben een offroad race- en basherbaan, een crawlerparcours en een jump-track. Bekijk de actuele openingstijden en de route op deze pagina.', 'en' => 'At RC045 in Eygelshoven (Kerkrade), you can drive electric RC cars on our off-road racing and bashing track, crawler course and jump track. Check the current opening hours and directions on this page.', 'de' => 'Bei RC045 in Eygelshoven (Kerkrade) kannst du mit elektrischen RC-Autos auf unserer Offroad-Renn- und Basher-Strecke, dem Crawler-Parcours und der Jump-Track fahren. Aktuelle Öffnungszeiten und Anfahrt findest du auf dieser Seite.'],
  'visit_q2' => ['nl' => 'Kan ik een dag gastrijden zonder lid te zijn?', 'en' => 'Can I drive as a guest without joining the club?', 'de' => 'Kann ich ohne Mitgliedschaft als Gastfahrer fahren?'],
  'visit_a2' => ['nl' => 'Ja, tijdens openbare openingstijden kun je als gastrijder kennismaken met onze banen. Meld je bij aankomst bij een bestuurslid of sleuteldrager. Tijdens besloten evenementen en ledenactiviteiten is gastrijden niet mogelijk. De actuele tarieven staan bij lidmaatschap en gastrijden.', 'en' => 'Yes, during public opening hours you can try our tracks as a guest. Check in with a board member or keyholder on arrival. Guest driving is not available during private or members-only events. Current rates are listed in the membership and guest driving section.', 'de' => 'Ja, während der öffentlichen Öffnungszeiten kannst du unsere Strecken als Gastfahrer ausprobieren. Melde dich bei der Ankunft bei einem Vorstandsmitglied oder Schlüsselinhaber an. Bei geschlossenen Veranstaltungen und Mitgliederaktivitäten ist Gastfahren nicht möglich. Die aktuellen Preise findest du im Bereich Mitgliedschaft und Gastfahren.'],
  'visit_q3' => ['nl' => 'Welke RC-auto’s zijn toegestaan op de banen?', 'en' => 'Which RC cars are allowed on the tracks?', 'de' => 'Welche RC-Autos sind auf den Strecken erlaubt?'],
  'visit_a3' => ['nl' => 'Alleen elektrisch aangedreven RC-auto’s zijn toegestaan; nitro en benzine niet. Op de crawlerbaan mag je alleen met crawlerauto’s rijden. Lees het baanreglement voor de voorwaarden en veiligheidsregels per baan.', 'en' => 'Only electric RC cars are permitted; nitro and petrol cars are not allowed. The crawler course is reserved for crawler vehicles. Read the track regulations for the conditions and safety rules for each track.', 'de' => 'Nur elektrisch angetriebene RC-Autos sind erlaubt; Nitro- und Benzinfahrzeuge nicht. Auf dem Crawler-Parcours sind ausschließlich Crawler zugelassen. Die Bedingungen und Sicherheitsregeln findest du in der Streckenordnung.'],
  'visit_q4' => ['nl' => 'Is RC045 ook geschikt voor beginners en kinderen?', 'en' => 'Is RC045 suitable for beginners and children?', 'de' => 'Ist RC045 auch für Anfänger und Kinder geeignet?'],
  'visit_a4' => ['nl' => 'Ja, beginners en ervaren hobbyisten zijn welkom. Kinderen vanaf 4 jaar kunnen kennismaken met de hobby; rijders jonger dan 16 jaar moeten worden begeleid door een ouder of verzorger. Houd je altijd aan de veiligheidsregels op het terrein.', 'en' => 'Yes, beginners and experienced hobbyists are welcome. Children aged four and above can discover the hobby; drivers under 16 must be accompanied by a parent or guardian. Always follow the safety rules on site.', 'de' => 'Ja, Anfänger und erfahrene Modellbauer sind willkommen. Kinder ab vier Jahren können das Hobby kennenlernen; Fahrer unter 16 Jahren müssen von einem Elternteil oder Erziehungsberechtigten begleitet werden. Beachte stets die Sicherheitsregeln auf dem Gelände.'],
  'visit_q5' => ['nl' => 'Wanneer is de RC-baan open?', 'en' => 'When is the RC track open?', 'de' => 'Wann ist die RC-Strecke geöffnet?'],
  'visit_a5' => ['nl' => 'Bekijk altijd de actuele openingstijden op deze website voordat je vertrekt. Het weer, onderhoud en besloten evenementen kunnen invloed hebben op de openingstijden en de toegang voor gastrijders.', 'en' => 'Always check the current opening hours on this website before travelling. Weather, maintenance and private events can affect opening times and guest access.', 'de' => 'Prüfe vor der Anreise stets die aktuellen Öffnungszeiten auf dieser Website. Wetter, Wartungsarbeiten und geschlossene Veranstaltungen können die Öffnungszeiten und den Zugang für Gastfahrer beeinflussen.'],
  'hero_intro' => [
    'nl' => "Wij zijn een gezellige vereniging uit het zuiden van Limburg voor liefhebbers van elektrisch aangedreven, radiografisch bestuurbare auto's. Voor beginners én ervaren hobbyisten. Jong én oud.",
    'en' => "We are a friendly club from the south of Limburg for enthusiasts of electrically powered, radio-controlled cars. For beginners and experienced hobbyists alike. Young and old.",
    'de' => "Wir sind ein freundlicher Verein aus dem Süden von Limburg für Liebhaber von elektrisch angetriebenen, ferngesteuerten Autos. Für Anfänger und erfahrene Hobbyisten. Jung und Alt.",
  ],
  'about_p1' => [
    'nl' => "RC045 is een actieve vereniging voor liefhebbers van radiografisch bestuurbare auto's. We rijden met elektrische RC-auto's in alle schalen. Of je nu net begint of al jaren rijdt: bij ons ben je welkom.",
    'en' => "RC045 is an active club for enthusiasts of radio-controlled cars. We drive electric RC cars in all scales. Whether you're just starting out or have been racing for years: you're welcome here.",
    'de' => "RC045 ist ein aktiver Verein für Liebhaber von ferngesteuerten Autos. Wir fahren elektrische RC-Autos in allen Maßstäben. Ob Anfänger oder Erfahrener, bei uns bist du willkommen.",
  ],
  'about_p2' => [
    'nl' => "We beschikken over een eigen baan in Eygelshoven, op het terrein van Kok Lexmond. Naast de basher baan hebben we ook een enorm crawler-parcours en een jump-track.",
    'en' => "We have our own track in Eygelshoven, on the grounds of Kok Lexmond. Besides the basher track, we also have a huge crawler course and a jump track.",
    'de' => "Wir haben eine eigene Strecke in Eygelshoven auf dem Gelände von Kok Lexmond. Neben der Basher-Strecke gibt es auch einen riesigen Crawler-Parcours und eine Sprungstrecke.",
  ],
  'feat1_title' => ['nl' => 'Alleen elektrisch', 'en' => 'Electric only', 'de' => 'Nur elektrisch'],
  'feat1_text' => [
    'nl' => "Nitro en benzine zijn niet toegestaan. Alle electrische auto's zijn welkom!",
    'en' => "Nitro and petrol are not allowed. All electric cars are welcome!",
    'de' => "Nitro und Benzin sind nicht erlaubt. Alle elektrischen Autos sind willkommen!",
  ],
  'feat2_title' => ['nl' => 'Crawler-baan', 'en' => 'Crawler track', 'de' => 'Crawler-Strecke'],
  'feat2_text' => [
    'nl' => "Speciaal terrein voor crawlers en uitdagende obstakels, we breiden ons parcours regelmatig uit",
    'en' => "Dedicated terrain for crawlers and challenging obstacles, we regularly expand the course.",
    'de' => "Spezielles Gelände für Crawler und anspruchsvolle Hindernisse, wir erweitern den Parcours regelmäßig.",
  ],
  'feat3_title' => ['nl' => 'Jump-track', 'en' => 'Jump track', 'de' => 'Sprungstrecke'],
  'feat3_text' => [
    'nl' => "Volle gas over de schans! Voor wie van actie houdt",
    'en' => "Full throttle over the ramp! For those who love action.",
    'de' => "Vollgas über die Rampe! Für alle, die Action lieben.",
  ],
  'feat4_title' => ['nl' => 'Voor iedereen', 'en' => 'For everyone', 'de' => 'Für alle'],
  'feat4_text' => [
    'nl' => "Vanaf 4 jaar is iedereen welkom!",
    'en' => "From age 4, everyone is welcome!",
    'de' => "Ab 4 Jahren ist jeder willkommen!",
  ],
  'track_p1' => [
    'nl' => "Ons terrein bevindt zich op het perceel van Kok Lexmond in Eygelshoven (Kerkrade). We beschikken over meerdere banen: een race-circuit, een crawler-parcours, en een jump-track voor de echte thrill-seekers.",
    'en' => "Our grounds are located on the Kok Lexmond site in Eygelshoven (Kerkrade). We have multiple tracks: a race circuit, a crawler course, and a jump track for the real thrill-seekers.",
    'de' => "Unser Gelände befindet sich auf dem Kok Lexmond Grundstück in Eygelshoven (Kerkrade). Wir haben mehrere Strecken: einen Rennkurs, einen Crawler-Parcours und eine Sprungstrecke für echte Adrenalin-Junkies.",
  ],
  'track_p2' => [
    'nl' => "Volg bij aankomst de pijlen met het RC045-logo en je ziet ons vanzelf. Er is voldoende gratis parkeergelegenheid.",
    'en' => "Follow the RC045 arrows on arrival and you'll find us easily. There is plenty of free parking.",
    'de' => "Folge beim Ankommen den RC045-Schildern und du findest uns sofort. Es gibt ausreichend kostenlose Parkplätze.",
  ],
  'track_f1' => ['nl' => "Race-circuit voor buggy's, truggies en meer", 'en' => "Race circuit for buggies, truggies and more", 'de' => "Rennstrecke für Buggys, Truggies und mehr"],
  'track_f2' => ['nl' => "Off-road crawler-parcours", 'en' => "Off-road crawler course", 'de' => "Offroad-Crawler-Parcours"],
  'track_f3' => ['nl' => "Jump-track met schans", 'en' => "Jump track with ramp", 'de' => "Sprungstrecke mit Rampe"],
  'track_f4' => ['nl' => "Kantine & werkruimte aanwezig", 'en' => "Canteen & workshop available", 'de' => "Kantine & Werkraum vorhanden"],
  'track_f5' => ['nl' => "Voldoende parkeerruimte", 'en' => "Ample parking", 'de' => "Ausreichend Parkplätze"],
  'pricing_title' => [
    'nl' => "Lid worden of een keer komen kijken?",
    'en' => "Become a member or come and have a look?",
    'de' => "Mitglied werden oder einfach vorbeischauen?",
  ],
  'pricing_sub' => [
    'nl' => "Je kunt altijd eerst als gast komen rijden om te ervaren of het iets voor jou is. Daarna kun je eventueel lid worden en volop genieten van onze banen.",
    'en' => "You can always come as a guest first to see if it suits you. After that, you can become a member and enjoy our tracks to the fullest.",
    'de' => "Du kannst zunächst als Gast fahren, um zu sehen, ob es dir gefällt. Danach kannst du Mitglied werden und unsere Strecken in vollen Zügen genießen.",
  ],
  'guest_title' => [
    'nl' => "Kom eens gastrijden!",
    'en' => "Come for a guest ride!",
    'de' => "Komm mal als Gast fahren!",
  ],
  'guest_text' => [
    'nl' => "Rij een hele dag mee op onze baan zonder lidmaatschap. Check onze openingstijden en kom gewoon langs, meld je wel even bij een (bestuurs)lid als je er bent!",
    'en' => "Ride all day on our track without a membership. Check our opening hours and just show up, and check in with a club member when you arrive!",
    'de' => "Fahre einen ganzen Tag auf unserer Strecke ohne Mitgliedschaft. Schau einfach vorbei, melde dich beim Ankommen kurz bei einem Vereinsmitglied!",
  ],
  'guest_note' => [
    'nl' => "Begeleiding door ouder/verzorger verplicht voor -16 jaar. Tijdens besloten- of ledenevenementen is gastrijden niet mogelijk.",
    'en' => "Supervision by a parent or guardian required for under 16. Not available during private or members-only events.",
    'de' => "Begleitung durch Elternteil oder Erziehungsberechtigte für unter 16 Jahre erforderlich. Nicht möglich bei geschlossenen Veranstaltungen.",
  ],
  'member_title' => [
    'nl' => "Word lid van RC045",
    'en' => "Become a member of RC045",
    'de' => "Werde Mitglied bei RC045",
  ],
  'member_text' => [
    'nl' => "Onbeperkt rijden op alle banen, toegang tot de groepsapp, kennis delen met medehobbyisten en altijd iemand om je mee te helpen.",
    'en' => "Unlimited riding on all tracks, access to the group app, sharing knowledge with fellow hobbyists, and always someone to help you out.",
    'de' => "Unbegrenztes Fahren auf allen Strecken, Zugang zur Gruppen-App, Wissensaustausch mit Gleichgesinnten und immer jemand zum Helfen.",
  ],
  'member_note' => [
    'nl' => "Contributie pro-rata: je betaalt alleen voor de resterende maanden van het jaar.",
    'en' => "Pro-rata membership: you only pay for the remaining months of the year.",
    'de' => "Anteilige Mitgliedschaft: Du zahlst nur für die verbleibenden Monate des Jahres.",
  ],
  'hero_btn_member' => [
    'nl' => "Lid worden!",
    'en' => "Become a member!",
    'de' => "Mitglied werden!",
  ],
  'hero_btn_more' => [
    'nl' => "Meer over ons",
    'en' => "More about us",
    'de' => "Mehr über uns",
  ],
  'update_label' => [
    'nl' => "📣 Actueel:",
    'en' => "📣 Update:",
    'de' => "📣 Aktuell:",
  ],
  'info_hours' => [
    'nl' => "Openingstijden",
    'en' => "Opening hours",
    'de' => "Öffnungszeiten",
  ],
  'info_location' => [
    'nl' => "Locatie",
    'en' => "Location",
    'de' => "Standort",
  ],
  'info_membership' => [
    'nl' => "Lidmaatschap",
    'en' => "Membership",
    'de' => "Mitgliedschaft",
  ],
  'info_weather' => [
    'nl' => "Weer in Eygelshoven",
    'en' => "Weather in Eygelshoven",
    'de' => "Wetter in Eygelshoven",
  ],
  'about_label' => [
    'nl' => "Wie zijn wij",
    'en' => "Who we are",
    'de' => "Wer wir sind",
  ],
  'about_title' => [
    'nl' => "Dé RC-vereniging van Zuid-Limburg",
    'en' => "The RC club of South Limburg",
    'de' => "Der RC-Verein in Südlimburg",
  ],
  'about_medialink' => [
    'nl' => "RC045 in de media →",
    'en' => "RC045 in the media →",
    'de' => "RC045 in den Medien →",
  ],
  'about_storylink' => [
    'nl' => "Lees het ontstaansverhaal →",
    'en' => "Read our story →",
    'de' => "Unsere Geschichte →",
  ],
  'about_photos_title' => [
    'nl' => "Crawlerparcours",
    'en' => "Crawler course",
    'de' => "Crawler-Parcours",
  ],
  'track_label' => [
    'nl' => "Onze locatie",
    'en' => "Our location",
    'de' => "Unser Standort",
  ],
  'track_title' => [
    'nl' => "De baan in Eygelshoven",
    'en' => "The track in Eygelshoven",
    'de' => "Die Strecke in Eygelshoven",
  ],
  'hours_title' => [
    'nl' => "🕐 Openingstijden",
    'en' => "🕐 Opening hours",
    'de' => "🕐 Öffnungszeiten",
  ],
  'hours_sat' => [
    'nl' => "Zaterdag",
    'en' => "Saturday",
    'de' => "Samstag",
  ],
  'hours_sun' => [
    'nl' => "Zondag",
    'en' => "Sunday",
    'de' => "Sonntag",
  ],
  'hours_wed' => [
    'nl' => "Woensdag",
    'en' => "Wednesday",
    'de' => "Mittwoch",
  ],
  'hours_weather' => [
    'nl' => "Bij slecht weer kunnen we besluiten eerder te sluiten of helemaal niet open te gaan.",
    'en' => "In bad weather we may decide to close early or not open at all.",
    'de' => "Bei schlechtem Wetter können wir früher schließen oder gar nicht öffnen.",
  ],
  'hours_note_attention' => [
    'nl' => "Let op:",
    'en' => "Please note:",
    'de' => "Hinweis:",
  ],
  'hours_note_text' => [
    'nl' => "We zijn de eerste zaterdag of zondag van de maand gesloten wegens onderhoud.",
    'en' => "We are closed the first Saturday or Sunday of the month for maintenance.",
    'de' => "Wir sind am ersten Samstag oder Sonntag des Monats wegen Wartungsarbeiten geschlossen.",
  ],
  'rules_label' => [
    'nl' => "Reglement",
    'en' => "Rules",
    'de' => "Reglement",
  ],
  'rules_title' => [
    'nl' => "Veiligheid staat voorop",
    'en' => "Safety comes first",
    'de' => "Sicherheit geht vor",
  ],
  'rules_sub' => [
    'nl' => "We hebben duidelijke regels zodat iedereen veilig en met plezier kan rijden. Hieronder lees je de belangrijkste punten.",
    'en' => "We have clear rules so everyone can ride safely and have fun. Below you can read the most important points.",
    'de' => "Wir haben klare Regeln, damit alle sicher und mit Freude fahren können. Im Folgenden liest du die wichtigsten Punkte.",
  ],
  'rules_link' => [
    'nl' => "Volledig (statutair) baanreglement lezen →",
    'en' => "Read the full (statutory) track regulations →",
    'de' => "Vollständiges (satzungsgemäßes) Streckenreglement lesen →",
  ],
  'rule1_title' => [
    'nl' => "Alleen elektrisch",
    'en' => "Electric only",
    'de' => "Nur elektrisch",
  ],
  'rule1_text' => [
    'nl' => "Nitro en benzine zijn niet toegestaan op ons terrein. Alleen elektrisch aangedreven voertuigen zijn welkom.",
    'en' => "Nitro and petrol are not permitted on our grounds. Only electrically powered vehicles are welcome.",
    'de' => "Nitro und Benzin sind auf unserem Gelände nicht erlaubt. Nur elektrisch angetriebene Fahrzeuge sind willkommen.",
  ],
  'rule2_title' => [
    'nl' => "Veiligheid baan",
    'en' => "Track safety",
    'de' => "Streckensicherheit",
  ],
  'rule2_text' => [
    'nl' => "Alleen rijders mogen zich op het rijderspodium begeven. Kijken doe je achter het hek. De baanmeester (oranje hesje) bepaalt of er gereden mag worden.",
    'en' => "Only riders are allowed on the driver's platform. Spectators watch from behind the fence. The track marshal (orange vest) decides whether riding is permitted.",
    'de' => "Nur Fahrer dürfen das Fahrerpodium betreten. Zuschauer bleiben hinter dem Zaun. Der Streckenmarschall (orangene Weste) entscheidet, ob gefahren werden darf.",
  ],
  'rule3_title' => [
    'nl' => "Gastrijders",
    'en' => "Guest riders",
    'de' => "Gastfahrer",
  ],
  'rule3_text' => [
    'nl' => "Aanmelden bij een bestuurslid verplicht. Onder 16 jaar altijd begeleid door ouder/verzorger.",
    'en' => "Check-in with a board member is mandatory. Under 16 must always be accompanied by a parent or guardian.",
    'de' => "Anmeldung bei einem Vorstandsmitglied erforderlich. Unter 16 Jahren immer mit Elternteil oder Erziehungsberechtigtem.",
  ],
  'rule4_title' => [
    'nl' => "Laden van accu's",
    'en' => "Charging batteries",
    'de' => "Akkus laden",
  ],
  'rule4_text' => [
    'nl' => "Accu's laden we alleen buiten, bij de daarvoor bestemde laadplek te herkennen aan het laadpaal-bord. Defecte accu's mag je niet weggooien in onze emmers, neem ze mee naar huis en voer ze zelf af.",
    'en' => "Batteries are only charged outside, at the designated charging area marked with the charging point sign. Do not throw defective batteries in our bins, take them home and dispose of them yourself.",
    'de' => "Akkus werden nur draußen geladen, an dem dafür vorgesehenen Ladeplatz, erkennbar am Ladesäulen-Schild. Defekte Akkus nicht in unsere Eimer werfen, nimm sie mit nach Hause und entsorge sie selbst.",
  ],
  'rule5_title' => [
    'nl' => "Opgeruimd staat netjes",
    'en' => "Tidy up after yourself",
    'de' => "Aufgeräumt ist besser",
  ],
  'rule5_text' => [
    'nl' => "Ieder lid ruimt mee op. Afval scheiden we in de daarvoor aangewezen bakken. De kantine laten we schoon achter.",
    'en' => "Every member helps clean up. We separate waste in the designated bins. We leave the canteen as we found it.",
    'de' => "Jedes Mitglied räumt mit auf. Müll trennen wir in die vorgesehenen Behälter. Wir hinterlassen die Kantine sauber.",
  ],
  'rule6_title' => [
    'nl' => "Geen alcohol of drugs",
    'en' => "No alcohol or drugs",
    'de' => "Kein Alkohol oder Drogen",
  ],
  'rule6_text' => [
    'nl' => "Alcoholhoudende dranken en verdovende middelen zijn ten allen tijden verboden op het gehele terrein.",
    'en' => "Alcoholic beverages and narcotics are strictly prohibited at all times on the entire premises.",
    'de' => "Alkoholische Getränke und Betäubungsmittel sind zu jeder Zeit auf dem gesamten Gelände verboten.",
  ],
  'rule7_title' => [
    'nl' => "We rijden nooit op het asfalt",
    'en' => "We never ride on the asphalt",
    'de' => "Wir fahren nie auf dem Asphalt",
  ],
  'rule7_text' => [
    'nl' => "Het is verboden om te rijden op het asfalt. Van de kantine naar het rijderspodium rijd je stapvoets.",
    'en' => "It is forbidden to ride on the asphalt. From the canteen to the driver's platform, you ride at walking pace.",
    'de' => "Es ist verboten, auf dem Asphalt zu fahren. Von der Kantine zum Fahrerpodium fährst du Schrittgeschwindigkeit.",
  ],
  'nieuws_label' => [
    'nl' => "Nieuws",
    'en' => "News",
    'de' => "Neuigkeiten",
  ],
  'nieuws_title' => [
    'nl' => "Laatste updates",
    'en' => "Latest updates",
    'de' => "Letzte Updates",
  ],
  'nieuws_sub' => [
    'nl' => "Het laatste nieuws van RC045.",
    'en' => "The latest news from RC045.",
    'de' => "Die neuesten Nachrichten von RC045.",
  ],
  'agenda_label' => [
    'nl' => "Agenda",
    'en' => "Events",
    'de' => "Veranstaltungen",
  ],
  'agenda_title' => [
    'nl' => "Activiteiten",
    'en' => "Activities",
    'de' => "Aktivitäten",
  ],
  'agenda_sub' => [
    'nl' => "Kijk hier wat er op de planning staat bij RC045. Check onze Facebook-pagina voor de meest actuele informatie.",
    'en' => "Check what is planned at RC045. Follow our Facebook page for the most up-to-date information.",
    'de' => "Schau hier, was bei RC045 geplant ist. Folge unserer Facebook-Seite für die aktuellsten Informationen.",
  ],
  'loc_label' => [
    'nl' => "Bezoek ons",
    'en' => "Visit us",
    'de' => "Besuche uns",
  ],
  'loc_title' => [
    'nl' => "Hoe vind je ons?",
    'en' => "How to find us?",
    'de' => "Wie findest du uns?",
  ],
  'addr_title' => [
    'nl' => "Adres",
    'en' => "Address",
    'de' => "Adresse",
  ],
  'addr_text' => [
    'nl' => "Onze baan ligt op het terrein van Kok Lexmond, bij aankomst volg je de pijlen RC045.",
    'en' => "Our track is on the Kok Lexmond site, follow the RC045 arrows on arrival.",
    'de' => "Unsere Strecke liegt auf dem Gelände von Kok Lexmond, folge beim Ankommen den RC045-Schildern.",
  ],
  'addr_route' => [
    'nl' => "Routebeschrijving openen →",
    'en' => "Open directions →",
    'de' => "Route öffnen →",
  ],
  'instagram_soon' => [
    'nl' => "Binnenkort beschikbaar",
    'en' => "Coming soon",
    'de' => "Bald verfügbar",
  ],
  'contact_label' => [
    'nl' => "Contact",
    'en' => "Contact",
    'de' => "Kontakt",
  ],
  'contact_title' => [
    'nl' => "Heb je een vraag?",
    'en' => "Got a question?",
    'de' => "Hast du eine Frage?",
  ],
  'contact_text' => [
    'nl' => "Wil je meer weten over een lidmaatschap, gastrijden, eens komen kijken, of heb je gewoon een vraag? Stuur ons een bericht en we reageren zo snel mogelijk.",
    'en' => "Want to know more about membership, guest riding, or just have a question? Send us a message and we'll get back to you as soon as possible.",
    'de' => "Möchtest du mehr über die Mitgliedschaft, Gastfahren oder hast du einfach eine Frage? Schick uns eine Nachricht und wir antworten so schnell wie möglich.",
  ],
];

// Later (na de eerste versie hierboven) toegevoegde CMS-velden: het
// lidmaatschapsblok-detail, het navigatiemenu, de footer en het
// contactformulier. Overgenomen uit index.html/site-i18n.js, op dezelfde
// manier als hierboven. Als een sleutel hierboven al bestaat, wint die
// versie: de += operator laat bestaande sleutels links onaangeroerd.
$homepageStandaard += json_decode('{"hero_intro": {"nl": "Wij zijn een gezellige vereniging uit het zuiden van Limburg voor liefhebbers van elektrisch aangedreven, radiografisch bestuurbare auto\'s. Voor beginners én ervaren hobbyisten. Jong én oud.", "en": "We are a friendly club from the south of Limburg for enthusiasts of electrically powered, radio-controlled cars. For beginners and experienced hobbyists alike. Young and old.", "de": "Wir sind ein freundlicher Verein aus dem Süden von Limburg für Liebhaber von elektrisch angetriebenen, ferngesteuerten Autos. Für Anfänger und erfahrene Hobbyisten. Jung und Alt."}, "hero_btn_member": {"nl": "Lid worden!", "en": "Become a member!", "de": "Mitglied werden!"}, "hero_btn_more": {"nl": "Meer over ons", "en": "More about us", "de": "Mehr über uns"}, "update_label": {"nl": "📣 Actueel:", "en": "📣 Update:", "de": "📣 Aktuell:"}, "info_hours": {"nl": "Openingstijden", "en": "Opening hours", "de": "Öffnungszeiten"}, "info_location": {"nl": "Locatie", "en": "Location", "de": "Standort"}, "info_membership": {"nl": "Lidmaatschap", "en": "Membership", "de": "Mitgliedschaft"}, "info_weather": {"nl": "Weer in Eygelshoven", "en": "Weather in Eygelshoven", "de": "Wetter in Eygelshoven"}, "about_label": {"nl": "Wie zijn wij", "en": "Who we are", "de": "Wer wir sind"}, "about_title": {"nl": "Dé RC-vereniging van Zuid-Limburg", "en": "The RC club of South Limburg", "de": "Der RC-Verein in Südlimburg"}, "about_medialink": {"nl": "RC045 in de media →", "en": "RC045 in the media →", "de": "RC045 in den Medien →"}, "about_storylink": {"nl": "Lees het ontstaansverhaal →", "en": "Read our story →", "de": "Unsere Geschichte →"}, "about_photos_title": {"nl": "Crawlerparcours", "en": "Crawler course", "de": "Crawler-Parcours"}, "track_label": {"nl": "Onze locatie", "en": "Our location", "de": "Unser Standort"}, "track_title": {"nl": "De baan in Eygelshoven", "en": "The track in Eygelshoven", "de": "Die Strecke in Eygelshoven"}, "hours_title": {"nl": "🕐 Openingstijden", "en": "🕐 Opening hours", "de": "🕐 Öffnungszeiten"}, "hours_sat": {"nl": "Zaterdag", "en": "Saturday", "de": "Samstag"}, "hours_sun": {"nl": "Zondag", "en": "Sunday", "de": "Sonntag"}, "hours_wed": {"nl": "Woensdag", "en": "Wednesday", "de": "Mittwoch"}, "hours_weather": {"nl": "Bij slecht weer kunnen we besluiten eerder te sluiten of helemaal niet open te gaan.", "en": "In bad weather we may decide to close early or not open at all.", "de": "Bei schlechtem Wetter können wir früher schließen oder gar nicht öffnen."}, "hours_note_attention": {"nl": "Let op:", "en": "Please note:", "de": "Hinweis:"}, "hours_note_text": {"nl": "We zijn de eerste zaterdag of zondag van de maand gesloten wegens onderhoud.", "en": "We are closed the first Saturday or Sunday of the month for maintenance.", "de": "Wir sind am ersten Samstag oder Sonntag des Monats wegen Wartungsarbeiten geschlossen."}, "rules_label": {"nl": "Reglement", "en": "Rules", "de": "Reglement"}, "rules_title": {"nl": "Veiligheid staat voorop", "en": "Safety comes first", "de": "Sicherheit geht vor"}, "rules_sub": {"nl": "We hebben duidelijke regels zodat iedereen veilig en met plezier kan rijden. Hieronder lees je de belangrijkste punten.", "en": "We have clear rules so everyone can ride safely and have fun. Below you can read the most important points.", "de": "Wir haben klare Regeln, damit alle sicher und mit Freude fahren können. Im Folgenden liest du die wichtigsten Punkte."}, "rules_link": {"nl": "Volledig (statutair) baanreglement lezen →", "en": "Read the full (statutory) track regulations →", "de": "Vollständiges (satzungsgemäßes) Streckenreglement lesen →"}, "rule1_title": {"nl": "Alleen elektrisch", "en": "Electric only", "de": "Nur elektrisch"}, "rule1_text": {"nl": "Nitro en benzine zijn niet toegestaan op ons terrein. Alleen elektrisch aangedreven voertuigen zijn welkom.", "en": "Nitro and petrol are not permitted on our grounds. Only electrically powered vehicles are welcome.", "de": "Nitro und Benzin sind auf unserem Gelände nicht erlaubt. Nur elektrisch angetriebene Fahrzeuge sind willkommen."}, "rule2_title": {"nl": "Veiligheid baan", "en": "Track safety", "de": "Streckensicherheit"}, "rule2_text": {"nl": "Alleen rijders mogen zich op het rijderspodium begeven. Kijken doe je achter het hek. De baanmeester (oranje hesje) bepaalt of er gereden mag worden.", "en": "Only riders are allowed on the driver\'s platform. Spectators watch from behind the fence. The track marshal (orange vest) decides whether riding is permitted.", "de": "Nur Fahrer dürfen das Fahrerpodium betreten. Zuschauer bleiben hinter dem Zaun. Der Streckenmarschall (orangene Weste) entscheidet, ob gefahren werden darf."}, "rule3_title": {"nl": "Gastrijders", "en": "Guest riders", "de": "Gastfahrer"}, "rule3_text": {"nl": "Aanmelden bij een bestuurslid verplicht. Onder 16 jaar altijd begeleid door ouder/verzorger.", "en": "Check-in with a board member is mandatory. Under 16 must always be accompanied by a parent or guardian.", "de": "Anmeldung bei einem Vorstandsmitglied erforderlich. Unter 16 Jahren immer mit Elternteil oder Erziehungsberechtigtem."}, "rule4_title": {"nl": "Laden van accu\'s", "en": "Charging batteries", "de": "Akkus laden"}, "rule4_text": {"nl": "Accu\'s laden we alleen buiten, bij de daarvoor bestemde laadplek te herkennen aan het laadpaal-bord. Defecte accu\'s mag je niet weggooien in onze emmers, neem ze mee naar huis en voer ze zelf af.", "en": "Batteries are only charged outside, at the designated charging area marked with the charging point sign. Do not throw defective batteries in our bins, take them home and dispose of them yourself.", "de": "Akkus werden nur draußen geladen, an dem dafür vorgesehenen Ladeplatz, erkennbar am Ladesäulen-Schild. Defekte Akkus nicht in unsere Eimer werfen, nimm sie mit nach Hause und entsorge sie selbst."}, "rule5_title": {"nl": "Opgeruimd staat netjes", "en": "Tidy up after yourself", "de": "Aufgeräumt ist besser"}, "rule5_text": {"nl": "Ieder lid ruimt mee op. Afval scheiden we in de daarvoor aangewezen bakken. De kantine laten we schoon achter.", "en": "Every member helps clean up. We separate waste in the designated bins. We leave the canteen as we found it.", "de": "Jedes Mitglied räumt mit auf. Müll trennen wir in die vorgesehenen Behälter. Wir hinterlassen die Kantine sauber."}, "rule6_title": {"nl": "Geen alcohol of drugs", "en": "No alcohol or drugs", "de": "Kein Alkohol oder Drogen"}, "rule6_text": {"nl": "Alcoholhoudende dranken en verdovende middelen zijn ten allen tijden verboden op het gehele terrein.", "en": "Alcoholic beverages and narcotics are strictly prohibited at all times on the entire premises.", "de": "Alkoholische Getränke und Betäubungsmittel sind zu jeder Zeit auf dem gesamten Gelände verboten."}, "rule7_title": {"nl": "We rijden nooit op het asfalt", "en": "We never ride on the asphalt", "de": "Wir fahren nie auf dem Asphalt"}, "rule7_text": {"nl": "Het is verboden om te rijden op het asfalt. Van de kantine naar het rijderspodium rijd je stapvoets.", "en": "It is forbidden to ride on the asphalt. From the canteen to the driver\'s platform, you ride at walking pace.", "de": "Es ist verboten, auf dem Asphalt zu fahren. Von der Kantine zum Fahrerpodium fährst du Schrittgeschwindigkeit."}, "nieuws_label": {"nl": "Nieuws", "en": "News", "de": "Neuigkeiten"}, "nieuws_title": {"nl": "Laatste updates", "en": "Latest updates", "de": "Letzte Updates"}, "nieuws_sub": {"nl": "Het laatste nieuws van RC045.", "en": "The latest news from RC045.", "de": "Die neuesten Nachrichten von RC045."}, "agenda_label": {"nl": "Agenda", "en": "Events", "de": "Veranstaltungen"}, "agenda_title": {"nl": "Activiteiten", "en": "Activities", "de": "Aktivitäten"}, "agenda_sub": {"nl": "Kijk hier wat er op de planning staat bij RC045. Check onze Facebook-pagina voor de meest actuele informatie.", "en": "Check what is planned at RC045. Follow our Facebook page for the most up-to-date information.", "de": "Schau hier, was bei RC045 geplant ist. Folge unserer Facebook-Seite für die aktuellsten Informationen."}, "loc_label": {"nl": "Bezoek ons", "en": "Visit us", "de": "Besuche uns"}, "loc_title": {"nl": "Hoe vind je ons?", "en": "How to find us?", "de": "Wie findest du uns?"}, "addr_title": {"nl": "Adres", "en": "Address", "de": "Adresse"}, "addr_text": {"nl": "Onze baan ligt op het terrein van Kok Lexmond, bij aankomst volg je de pijlen RC045.", "en": "Our track is on the Kok Lexmond site, follow the RC045 arrows on arrival.", "de": "Unsere Strecke liegt auf dem Gelände von Kok Lexmond, folge beim Ankommen den RC045-Schildern."}, "addr_route": {"nl": "Routebeschrijving openen →", "en": "Open directions →", "de": "Route öffnen →"}, "instagram_soon": {"nl": "Binnenkort beschikbaar", "en": "Coming soon", "de": "Bald verfügbar"}, "contact_label": {"nl": "Contact", "en": "Contact", "de": "Kontakt"}, "contact_title": {"nl": "Heb je een vraag?", "en": "Got a question?", "de": "Hast du eine Frage?"}, "contact_text": {"nl": "Wil je meer weten over een lidmaatschap, gastrijden, eens komen kijken, of heb je gewoon een vraag? Stuur ons een bericht en we reageren zo snel mogelijk.", "en": "Want to know more about membership, guest riding, or just have a question? Send us a message and we\'ll get back to you as soon as possible.", "de": "Möchtest du mehr über die Mitgliedschaft, Gastfahren oder hast du einfach eine Frage? Schick uns eine Nachricht und wir antworten so schnell wie möglich."}, "about_p1": {"nl": "RC045 is een actieve vereniging voor liefhebbers van radiografisch bestuurbare auto\'s. We rijden met elektrische RC-auto\'s in alle schalen. Of je nu net begint of al jaren rijdt: bij ons ben je welkom.", "en": "RC045 is an active club for enthusiasts of radio-controlled cars. We drive electric RC cars in all scales. Whether you\'re just starting out or have been racing for years: you\'re welcome here.", "de": "RC045 ist ein aktiver Verein für Liebhaber von ferngesteuerten Autos. Wir fahren elektrische RC-Autos in allen Maßstäben. Ob Anfänger oder Erfahrener, bei uns bist du willkommen."}, "about_p2": {"nl": "We beschikken over een eigen baan in Eygelshoven, op het terrein van Kok Lexmond. Naast de basher baan hebben we ook een enorm crawler-parcours en een jump-track.", "en": "We have our own track in Eygelshoven, on the grounds of Kok Lexmond. Besides the basher track, we also have a huge crawler course and a jump track.", "de": "Wir haben eine eigene Strecke in Eygelshoven auf dem Gelände von Kok Lexmond. Neben der Basher-Strecke gibt es auch einen riesigen Crawler-Parcours und eine Sprungstrecke."}, "feat1_title": {"nl": "Alleen elektrisch", "en": "Electric only", "de": "Nur elektrisch"}, "feat1_text": {"nl": "Nitro en benzine zijn niet toegestaan. Alle electrische auto\'s zijn welkom!", "en": "Nitro and petrol are not allowed. All electric cars are welcome!", "de": "Nitro und Benzin sind nicht erlaubt. Alle elektrischen Autos sind willkommen!"}, "feat2_title": {"nl": "Crawler-baan", "en": "Crawler track", "de": "Crawler-Strecke"}, "feat2_text": {"nl": "Speciaal terrein voor crawlers en uitdagende obstakels, we breiden ons parcours regelmatig uit", "en": "Dedicated terrain for crawlers and challenging obstacles, we regularly expand the course.", "de": "Spezielles Gelände für Crawler und anspruchsvolle Hindernisse, wir erweitern den Parcours regelmäßig."}, "feat3_title": {"nl": "Jump-track", "en": "Jump track", "de": "Sprungstrecke"}, "feat3_text": {"nl": "Volle gas over de schans! Voor wie van actie houdt", "en": "Full throttle over the ramp! For those who love action.", "de": "Vollgas über die Rampe! Für alle, die Action lieben."}, "feat4_title": {"nl": "Voor iedereen", "en": "For everyone", "de": "Für alle"}, "feat4_text": {"nl": "Vanaf 4 jaar is iedereen welkom!", "en": "From age 4, everyone is welcome!", "de": "Ab 4 Jahren ist jeder willkommen!"}, "track_p1": {"nl": "Ons terrein bevindt zich op het perceel van Kok Lexmond in Eygelshoven (Kerkrade). We beschikken over meerdere banen: een race-circuit, een crawler-parcours, en een jump-track voor de echte thrill-seekers.", "en": "Our grounds are located on the Kok Lexmond site in Eygelshoven (Kerkrade). We have multiple tracks: a race circuit, a crawler course, and a jump track for the real thrill-seekers.", "de": "Unser Gelände befindet sich auf dem Kok Lexmond Grundstück in Eygelshoven (Kerkrade). Wir haben mehrere Strecken: einen Rennkurs, einen Crawler-Parcours und eine Sprungstrecke für echte Adrenalin-Junkies."}, "track_p2": {"nl": "Volg bij aankomst de pijlen met het RC045-logo en je ziet ons vanzelf. Er is voldoende gratis parkeergelegenheid.", "en": "Follow the RC045 arrows on arrival and you\'ll find us easily. There is plenty of free parking.", "de": "Folge beim Ankommen den RC045-Schildern und du findest uns sofort. Es gibt ausreichend kostenlose Parkplätze."}, "track_f1": {"nl": "Race-circuit voor buggy\'s, truggies en meer", "en": "Race circuit for buggies, truggies and more", "de": "Rennstrecke für Buggys, Truggies und mehr"}, "track_f2": {"nl": "Off-road crawler-parcours", "en": "Off-road crawler course", "de": "Offroad-Crawler-Parcours"}, "track_f3": {"nl": "Jump-track met schans", "en": "Jump track with ramp", "de": "Sprungstrecke mit Rampe"}, "track_f4": {"nl": "Kantine & werkruimte aanwezig", "en": "Canteen & workshop available", "de": "Kantine & Werkraum vorhanden"}, "track_f5": {"nl": "Voldoende parkeerruimte", "en": "Ample parking", "de": "Ausreichend Parkplätze"}, "pricing_title": {"nl": "Lid worden of een keer komen kijken?", "en": "Become a member or come and have a look?", "de": "Mitglied werden oder einfach vorbeischauen?"}, "pricing_sub": {"nl": "Je kunt altijd eerst als gast komen rijden om te ervaren of het iets voor jou is. Daarna kun je eventueel lid worden en volop genieten van onze banen.", "en": "You can always come as a guest first to see if it suits you. After that, you can become a member and enjoy our tracks to the fullest.", "de": "Du kannst zunächst als Gast fahren, um zu sehen, ob es dir gefällt. Danach kannst du Mitglied werden und unsere Strecken in vollen Zügen genießen."}, "guest_tag": {"nl": "Gastrijden", "en": "Guest riding", "de": "Gastfahren"}, "guest_title": {"nl": "Kom eens gastrijden!", "en": "Come for a guest ride!", "de": "Komm mal als Gast fahren!"}, "guest_text": {"nl": "Rij een hele dag mee op onze baan zonder lidmaatschap. Check onze openingstijden en kom gewoon langs, meld je wel even bij een (bestuurs)lid als je er bent!", "en": "Ride all day on our track without a membership. Check our opening hours and just show up, and check in with a club member when you arrive!", "de": "Fahre einen ganzen Tag auf unserer Strecke ohne Mitgliedschaft. Schau einfach vorbei, melde dich beim Ankommen kurz bei einem Vereinsmitglied!"}, "guest_adult": {"nl": "Volwassene (16+)", "en": "Adult (16+)", "de": "Erwachsener (16+)"}, "guest_youth": {"nl": "Jeugd (t/m 15 jaar)", "en": "Youth (up to 15)", "de": "Jugend (bis 15 Jahre)"}, "guest_group": {"nl": "Groepen krijgen korting!", "en": "Groups get a discount!", "de": "Gruppen bekommen Rabatt!"}, "guest_btn": {"nl": "Stuur ons een berichtje", "en": "Send us a message", "de": "Schick uns eine Nachricht"}, "guest_note": {"nl": "Begeleiding door ouder/verzorger verplicht voor -16 jaar. Tijdens besloten- of ledenevenementen is gastrijden niet mogelijk.\\nKom je met 4 of meer personen? Meld je dan van te voren via het contactformulier of bestuur@rc045.nl", "en": "Supervision by a parent or guardian required for under 16. Not available during private or members-only events.\\nComing with 4 or more people? Please let us know in advance via the contact form or bestuur@rc045.nl", "de": "Begleitung durch Elternteil oder Erziehungsberechtigte für unter 16 Jahre erforderlich. Nicht möglich bei geschlossenen Veranstaltungen.\\nKommst du mit 4 oder mehr Personen? Melde dich dann immer vorher über das Kontaktformular oder bestuur@rc045.nl"}, "member_tag": {"nl": "Lidmaatschap", "en": "Membership", "de": "Mitgliedschaft"}, "member_title": {"nl": "Word lid van RC045", "en": "Become a member of RC045", "de": "Werde Mitglied bei RC045"}, "member_text": {"nl": "Onbeperkt rijden op alle banen, toegang tot de groepsapp, kennis delen met medehobbyisten en altijd iemand om je mee te helpen.", "en": "Unlimited riding on all tracks, access to the group app, sharing knowledge with fellow hobbyists, and always someone to help you out.", "de": "Unbegrenztes Fahren auf allen Strecken, Zugang zur Gruppen-App, Wissensaustausch mit Gleichgesinnten und immer jemand zum Helfen."}, "member_youth": {"nl": "Jeugdlid (t/m 15 jaar)", "en": "Youth member (up to 15)", "de": "Jugendmitglied (bis 15 Jahre)"}, "member_senior": {"nl": "Lid (16+)", "en": "Member (16+)", "de": "Mitglied (16+)"}, "member_fee": {"nl": "Eenmalige inschrijfkosten", "en": "One-time registration fee", "de": "Einmalige Anmeldegebühr"}, "member_btn": {"nl": "Lid worden!", "en": "Become a member!", "de": "Mitglied werden!"}, "member_note": {"nl": "Contributie pro-rata: je betaalt alleen voor de resterende maanden van het jaar.", "en": "Pro-rata membership: you only pay for the remaining months of the year.", "de": "Anteilige Mitgliedschaft: Du zahlst nur für die verbleibenden Monate des Jahres."}, "nav_about": {"nl": "Over ons", "en": "About us", "de": "Über uns"}, "nav_membership": {"nl": "Lidmaatschap", "en": "Membership", "de": "Mitgliedschaft"}, "nav_track": {"nl": "De baan", "en": "The track", "de": "Die Strecke"}, "nav_location": {"nl": "Locatie", "en": "Location", "de": "Standort"}, "nav_photobook": {"nl": "Fotoboek", "en": "Photo book", "de": "Fotobuch"}, "nav_contact": {"nl": "Contact", "en": "Contact", "de": "Kontakt"}, "nav_join": {"nl": "Lid worden", "en": "Become a member", "de": "Mitglied werden"}, "footer_brand": {"nl": "Een gezellige vereniging voor liefhebbers van elektrisch aangedreven RC-auto\'s in de regio Zuid-Limburg. Voor beginners én ervaren rijders.", "en": "A friendly club for enthusiasts of electrically powered RC cars in the South Limburg region. For beginners and experienced riders alike.", "de": "Ein freundlicher Verein für Liebhaber von elektrisch angetriebenen RC-Autos in der Region Südlimburg. Für Anfänger und erfahrene Fahrer."}, "footer_nav": {"nl": "Navigatie", "en": "Navigation", "de": "Navigation"}, "footer_origin": {"nl": "Het ontstaan", "en": "Our history", "de": "Unsere Geschichte"}, "footer_media": {"nl": "Media", "en": "Media", "de": "Medien"}, "footer_photobook": {"nl": "Fotoboek", "en": "Photo book", "de": "Fotobuch"}, "footer_calendar": {"nl": "Activiteitenkalender", "en": "Events calendar", "de": "Veranstaltungskalender"}, "footer_join": {"nl": "Meedoen", "en": "Get involved", "de": "Mitmachen"}, "footer_become": {"nl": "Lid worden", "en": "Become a member", "de": "Mitglied werden"}, "footer_rules": {"nl": "Baanreglement", "en": "Track regulations", "de": "Streckenreglement"}, "footer_sponsor": {"nl": "Sponsoring", "en": "Sponsorship", "de": "Sponsoring"}, "footer_sponsors_title": {"nl": "Met dank aan onze sponsoren", "en": "With thanks to our sponsors", "de": "Mit Dank an unsere Sponsoren"}, "footer_credit": {"nl": "Website door", "en": "Website by", "de": "Website von"}, "form_name": {"nl": "Naam *", "en": "Name *", "de": "Name *"}, "form_email": {"nl": "E-mailadres", "en": "Email address", "de": "E-Mail-Adresse"}, "form_phone": {"nl": "Telefoonnummer", "en": "Phone number", "de": "Telefonnummer"}, "form_subject": {"nl": "Onderwerp", "en": "Subject", "de": "Betreff"}, "form_select": {"nl": "Selecteer een onderwerp...", "en": "Select a subject...", "de": "Betreff auswählen..."}, "form_opt1": {"nl": "Vraag over lidmaatschap", "en": "Question about membership", "de": "Frage zur Mitgliedschaft"}, "form_opt4": {"nl": "Sponsoring", "en": "Sponsorship", "de": "Sponsoring"}, "form_opt5": {"nl": "Overige vragen", "en": "Other questions", "de": "Sonstige Fragen"}, "form_message": {"nl": "Bericht *", "en": "Message *", "de": "Nachricht *"}, "form_send": {"nl": "Verstuur bericht →", "en": "Send message →", "de": "Nachricht senden →"}}', true) ?: [];

// Standaardinhoud voor de "Ontstaan"-pagina, alleen gebruikt zolang
// data/ontstaan.json nog niet bestaat. De Nederlandse tekst is de tekst die
// nu al vast in ontstaan.html staat (en dus standaard te zien is, want deze
// pagina toont NL zonder setLang aan te roepen); Engels en Duits komen uit
// hetzelfde i18n-blok in ontstaan.html. Zo verandert er niets aan wat
// bezoekers zien totdat iemand dit tabblad gebruikt.
$ontstaanStandaard = [
  'hero_sub' => [
    'nl' => "Van een vakantie met vrienden tot een bloeiende vereniging, dit is ons verhaal.",
    'en' => "From a holiday with friends to a thriving club, this is our story.",
    'de' => "Von einem Urlaub mit Freunden zu einem blühenden Verein, das ist unsere Geschichte.",
  ],
  'story_p1' => [
    'nl' => "In 2020 zijn de oorspronkelijke oprichters samen op vakantie geweest, waarbij ook enkele RC-auto's werden meegenomen. Het RC-virus werd al snel overgedragen, en kort na deze vakantie had iedereen al één of meerdere RC-auto's aangeschaft.",
    'en' => "In 2020 the original founders went on holiday together, bringing along a few RC cars. The RC virus spread quickly, and shortly after this holiday everyone already had one or more RC cars of their own.",
    'de' => "Im Jahr 2020 waren die ursprünglichen Gründer gemeinsam im Urlaub und hatten dabei auch einige RC-Autos mitgenommen. Das RC-Virus wurde schnell übertragen, und kurz nach diesem Urlaub hatte bereits jeder eines oder mehrere RC-Autos gekauft.",
  ],
  'story_p2' => [
    'nl' => "Tijdens de zoektocht naar een locatie om te kunnen rijden kwamen wij al snel uit op het grasveld bij sportpark Strijthagen (naast het MTB parcours). Al snel bleek dat hier meer hobbyisten met hun RC-auto hun rondje kwamen rijden.",
    'en' => "While searching for a location to drive, we soon found the grass field at Sportpark Strijthagen (next to the MTB course). It quickly became clear that other hobbyists were already coming there with their RC cars too.",
    'de' => "Bei der Suche nach einem Ort zum Fahren landeten wir schnell auf der Wiese beim Sportpark Strijthagen (neben der MTB-Strecke). Schnell stellte sich heraus, dass auch andere Hobbyisten hier mit ihren RC-Autos ihre Runden drehten.",
  ],
  'story_p3' => [
    'nl' => "Dit groeide al snel uit tot een wekelijkse samenkomst op zondag, en de groep hobbyisten én toeschouwers werd steeds groter.",
    'en' => "This soon grew into a weekly gathering on Sundays, and the group of hobbyists and spectators kept getting bigger.",
    'de' => "Daraus wuchs schnell ein wöchentliches Treffen sonntags, und die Gruppe von Hobbyisten und Zuschauern wurde immer größer.",
  ],
  'story_p4' => [
    'nl' => "We kregen ook steeds meer aandacht van de media, o.a. RTV Parkstad, Omroep Landgraaf en L1 hebben ons één of meerdere keren bezocht en hebben eraan meegeholpen dat onze activiteiten steeds meer bekendheid kregen.",
    'en' => "We also received more and more media attention. RTV Parkstad, Omroep Landgraaf, and L1 visited us on several occasions and helped our activities become increasingly well known.",
    'de' => "Wir bekamen auch immer mehr Aufmerksamkeit von den Medien, u.a. haben uns RTV Parkstad, Omroep Landgraaf und L1 mehrmals besucht und dazu beigetragen, dass unsere Aktivitäten immer bekannter wurden.",
  ],
  'story_p5' => [
    'nl' => "Door de steeds groter wordende belangstelling en omdat wij één en ander op een goede, gezellige en veilige manier wilden faciliteren hebben wij al snel onze vereniging RC045 opgericht.",
    'en' => "Because of the growing interest, and because we wanted to facilitate everything in a proper, friendly, and safe way, we soon founded our club RC045.",
    'de' => "Wegen des wachsenden Interesses und weil wir alles auf eine gute, gesellige und sichere Weise gestalten wollten, gründeten wir bald unseren Verein RC045.",
  ],
  'story_p6' => [
    'nl' => "In 2022 kregen we de mogelijkheid om een mooi stukje terrein in Eygelshoven te huren. Na heel hard ploeteren konden we daar eindelijk onze RC-baan realiseren.",
    'en' => "In 2022 we got the opportunity to rent a beautiful piece of land in Eygelshoven. After a lot of hard work, we were finally able to build our RC track there.",
    'de' => "Im Jahr 2022 bekamen wir die Möglichkeit, ein schönes Stück Gelände in Eygelshoven zu mieten. Nach harter Arbeit konnten wir dort endlich unsere RC-Strecke verwirklichen.",
  ],
  'story_p7' => [
    'nl' => "Nog steeds voegen we optimalisaties en veranderingen door aan onze baan, het is nooit af.",
    'en' => "We are still adding improvements and changes to our track, it is never truly finished.",
    'de' => "Wir fügen unserer Strecke noch immer Verbesserungen und Änderungen hinzu, sie ist nie wirklich fertig.",
  ],
];

// Standaardinhoud voor het Baanreglement, alleen gebruikt zolang
// data/baanreglement.json nog niet bestaat. De Nederlandse tekst is exact de
// tekst die nu al vast in baanreglement.html staat; Engels en Duits komen uit
// hetzelfde i18n-blok. Per artikel is de inhoud (voorheen losse bullets/
// subartikelen/alinea's) samengevoegd tot een lopende tekst, met een lege
// regel tussen elk onderdeel: dat wordt bij het opslaan weer als losse
// alinea's op de pagina getoond.
$baanreglementStandaard = [
  'hero_sub' => [
    'nl' => "Dit reglement is in het leven geroepen om onze hobby veilig uit te oefenen. Met het betreden van het RC045-terrein ga je akkoord met de inhoud van dit reglement.",
    'en' => "These regulations were created to ensure our hobby can be practised safely. By entering the RC045 grounds, you agree to the contents of these regulations.",
    'de' => "Dieses Reglement wurde erstellt, um unser Hobby sicher ausüben zu können. Mit dem Betreten des RC045-Geländes stimmst du dem Inhalt dieses Reglements zu.",
  ],
  'intro_bold' => [
    'nl' => "Belangrijk:",
    'en' => "Important:",
    'de' => "Wichtig:",
  ],
  'intro_text' => [
    'nl' => "Er zal niet worden gediscussieerd over de inhoud van dit reglement. Het niet correct opvolgen van deze regels kan leiden tot een reprimande van het bestuur in welke aard dan ook (e.e.a. conform de notarieel vastgelegde statuten).",
    'en' => "These regulations are not open for discussion. Failure to comply may result in a reprimand from the board in any form (in accordance with the notarially recorded statutes).",
    'de' => "Über den Inhalt dieses Reglements wird nicht diskutiert. Die Nichteinhaltung dieser Regeln kann zu einer Abmahnung durch den Vorstand jeglicher Art führen (gemäß den notariell festgelegten Statuten).",
  ],
  'a1_title' => [
    'nl' => "Openingstijden van de baan",
    'en' => "Track Opening Hours",
    'de' => "Öffnungszeiten der Strecke",
  ],
  'a1_body' => [
    'nl' => 'De actuele openingstijden van de baan worden op de website van RC045 gepubliceerd en kunnen indien nodig worden aangepast. De openingstijden voor het betreffende weekend worden uiterlijk vrijdag om 20.00 uur bekendgemaakt.

De woensdagavond is uitsluitend toegankelijk voor leden van RC045.

Wanneer bij een openingstijd ‘tot einde’ wordt vermeld, betekent dit dat het RC045-terrein bij onvoldoende animo eerder kan worden gesloten door de aanwezige sleutelhouder. Een dergelijke sluiting wordt ook via de WhatsApp-groep van RC045 gecommuniceerd.

Bij slecht weer of andere onvoorziene omstandigheden kan het RC045-terrein geheel of gedeeltelijk gesloten blijven. De beslissing hierover wordt genomen door het bestuur van RC045. Controleer daarom voor vertrek altijd de actuele informatie op de website.',
    'en' => 'The current opening hours of the track are published on the RC045 website and may be adjusted when necessary. The opening hours for the relevant weekend will be announced no later than Friday at 20:00.

Wednesday evenings are exclusively for RC045 members.

When an opening time states ‘until closing’, this means that the RC045 premises may close earlier if there is insufficient attendance. The decision to close will be made by the key holder present at the premises and will also be communicated via the RC045 WhatsApp group.

In case of bad weather or other unforeseen circumstances, the RC045 premises may remain fully or partially closed. This decision is made by the RC045 board. Therefore, always check the latest information on the website before travelling to the track.',
    'de' => 'Die aktuellen Öffnungszeiten der Strecke werden auf der RC045-Website veröffentlicht und können bei Bedarf angepasst werden. Die Öffnungszeiten für das jeweilige Wochenende werden spätestens freitags um 20:00 Uhr bekannt gegeben.

Mittwochabends ist die Strecke ausschließlich für Mitglieder von RC045 geöffnet.

Wenn bei einer Öffnungszeit „bis Ende“ angegeben ist, bedeutet dies, dass das RC045-Gelände bei zu geringer Beteiligung früher durch den anwesenden Schlüsselinhaber geschlossen werden kann. Eine solche Schließung wird ebenfalls über die WhatsApp-Gruppe von RC045 bekannt gegeben.

Bei schlechtem Wetter oder anderen unvorhergesehenen Umständen kann das RC045-Gelände ganz oder teilweise geschlossen bleiben. Die Entscheidung darüber trifft der Vorstand von RC045. Bitte prüfe daher vor der Anfahrt immer die aktuellen Informationen auf der Website.',
  ],
  'a2_title' => [
    'nl' => "Veiligheid",
    'en' => "Safety",
    'de' => "Sicherheit",
  ],
  'a2_body' => [
    'nl' => "2.1 Rijderspodium\n\nHet is verboden voor niet-rijders zich op de baan te bevinden. Alleen rijders bevinden zich op de baan (rijderspodium). Aangewezen personen met een hesje mogen op de baan zijn in de rol van baanmeester. Kijkers dienen achter de draad te staan.\n\nDe definitie van rijder is een lid of gastrijder die op dat moment een RC-auto bestuurt.\n\n2.2 Jumptrack\n\nBij de jumptrack mogen alleen aangewezen personen rondom de schans staan. Rijders staan altijd aan de voorzijde. Indien er een auto beschadigd of stuk gaat zal deze door een baanmeester worden opgehaald. Wanneer een baanmeester een signaal geeft of gaat bewegen stopt iedereen met rijden.\n\n2.3 Crawlerbaan\n\nBij en op de crawlerbaan mogen rijders langs het parcours lopen. Kijkers blijven op een gepaste afstand. Wanneer de rijder aangeeft dat iemand opzij moet of van een hindernis af moet dient men hier gehoor aan te geven.\n\nDe crawlerbaan is hoofdzakelijk alleen toegankelijk voor leden en gastrijders. Zonder toestemming van het bestuur is het betreden van de crawlerbaan verboden. Op de crawlerbaan is het alleen toegestaan om met crawler auto's deel te nemen. Kraton, X-Max en dergelijke zijn hier niet toegestaan.\n\n2.4 Accu's en apparatuur\n\nAuto's moeten technisch goed functioneren en alles moet goed vastzitten. Accu's worden buiten geladen en niet in de kantine of op het rijderspodium. Laad-apparatuur is veilig en voorzien van een goed functionerende stekker en stekkermaterialen.\n\n2.5 Rijden op asfalt\n\nHet is niet toegestaan buiten de baan op het asfalt te rijden. Voor het hekwerk gedoseerd rijden met veiligheid op de eerste plaats (alleen rechtstreeks van de baan naar werktafel of v.v.).\n\n2.6 Aansprakelijkheid\n\nHet betreden van het RC045-terrein is op eigen risico. Wij zijn niet aansprakelijk voor diefstal of andere schades aan bv. auto's of materiaal. Dit geldt ook bij schades die onderling veroorzaakt worden op en rondom de banen.\n\n2.7 Verantwoordelijkheid gasten\n\nIeder lid is verantwoordelijk voor het gedrag en de acties van zijn/haar gasten en/of bezoekers.",
    'en' => "2.1 Driver's Platform\n\nNon-drivers are not permitted on the track. Only drivers are allowed on the track (driver's platform). Designated persons wearing a vest may be on the track in the role of track marshal. Spectators must stand behind the barrier.\n\nA driver is defined as a member or guest rider who is actively controlling an RC car at that moment.\n\n2.2 Jump Track\n\nOnly designated persons may stand around the jump ramp. Drivers always stand at the front. If a car is damaged or breaks down, it will be retrieved by a track marshal. When a track marshal gives a signal or begins to move, everyone must stop driving.\n\n2.3 Crawler Track\n\nDrivers may walk alongside the crawler course. Spectators must keep a safe distance. When a driver indicates that someone needs to move aside or step away from an obstacle, this must be respected.\n\nThe crawler track is primarily accessible to members and guest riders only, for safety reasons due to the rough terrain. Entering the crawler track without permission from the board is prohibited. Only crawler vehicles may participate on the crawler track. Kraton, X-Max and similar vehicles are not permitted here.\n\n2.4 Batteries and Equipment\n\nVehicles must be in good technical working order and everything must be securely fastened. Batteries are charged outside only, not in the canteen or on the driver's platform. Charging equipment must be safe and fitted with a properly functioning plug and connector.\n\n2.5 Riding on Asphalt\n\nIt is not permitted to ride on the asphalt outside the designated track area. Near the fence, ride carefully with safety as the top priority (only directly from the track to the work table or vice versa).\n\n2.6 Liability\n\nEntering the RC045 grounds is at your own risk. We are not liable for theft or other damage to vehicles or equipment. This also applies to damage caused between participants on and around the tracks.\n\n2.7 Responsibility for Guests\n\nEach member is responsible for the behaviour and actions of their guests and/or visitors.",
    'de' => "2.1 Fahrerpodium\n\nEs ist Nicht-Fahrern verboten, sich auf der Strecke aufzuhalten. Nur Fahrer befinden sich auf der Strecke (Fahrerpodium). Ausgewiesene Personen mit einer Weste dürfen als Streckenmarschall auf der Strecke sein. Zuschauer müssen hinter der Absperrung stehen.\n\nAls Fahrer gilt ein Mitglied oder Gastfahrer, der zu diesem Zeitpunkt ein RC-Auto steuert.\n\n2.2 Sprungstrecke\n\nBei der Sprungstrecke dürfen nur ausgewiesene Personen rund um die Rampe stehen. Fahrer stehen immer an der Vorderseite. Wenn ein Auto beschädigt wird oder kaputt geht, wird es von einem Streckenmarschall abgeholt. Wenn ein Streckenmarschall ein Signal gibt oder sich bewegt, hört jeder mit dem Fahren auf.\n\n2.3 Crawler-Strecke\n\nAuf und an der Crawler-Strecke dürfen Fahrer entlang des Parcours laufen. Zuschauer halten einen angemessenen Abstand. Wenn der Fahrer angibt, dass jemand zur Seite treten oder von einem Hindernis absteigen soll, muss dem Folge geleistet werden.\n\nDie Crawler-Strecke ist hauptsächlich nur für Mitglieder und Gastfahrer zugänglich. Das Betreten der Crawler-Strecke ohne Genehmigung des Vorstands ist verboten. Auf der Crawler-Strecke dürfen nur Crawler-Fahrzeuge teilnehmen. Kraton, X-Max und ähnliche sind hier nicht erlaubt.\n\n2.4 Akkus und Ausrüstung\n\nFahrzeuge müssen technisch einwandfrei funktionieren und alles muss fest sitzen. Akkus werden nur draußen geladen, nicht in der Kantine oder auf dem Fahrerpodium. Ladegeräte sind sicher und mit einem einwandfrei funktionierenden Stecker und Steckermaterial ausgestattet.\n\n2.5 Fahren auf Asphalt\n\nEs ist nicht erlaubt, außerhalb der Strecke auf dem Asphalt zu fahren. Vor dem Zaun dosiert fahren mit Sicherheit an erster Stelle (nur direkt von der Strecke zum Werktisch oder umgekehrt).\n\n2.6 Haftung\n\nDas Betreten des RC045-Geländes erfolgt auf eigene Gefahr. Wir haften nicht für Diebstahl oder andere Schäden an z.B. Fahrzeugen oder Material. Dies gilt auch für Schäden, die gegenseitig auf und um die Strecken verursacht werden.\n\n2.7 Verantwortung für Gäste\n\nJedes Mitglied ist verantwortlich für das Verhalten und die Handlungen seiner Gäste und/oder Besucher.",
  ],
  'a3_title' => [
    'nl' => "Gastrijders",
    'en' => "Guest Riders",
    'de' => "Gastfahrer",
  ],
  'a3_body' => [
    'nl' => "Een gastrijder moet zich altijd aanmelden bij een bestuurslid of sleuteldrager. De baanregels moeten worden besproken met de gastrijder. Ieder verenigingslid moet zorgdragen dat een gastrijder op de hoogte is van de geldende regels. Gastrijders krijgen het reglement.",
    'en' => "A guest rider must always check in with a board member or key holder. The track rules must be discussed with the guest rider. Every club member must ensure that a guest rider is informed of the applicable rules. Guest riders will receive a copy of the regulations.",
    'de' => "Ein Gastfahrer muss sich immer bei einem Vorstandsmitglied oder Schlüsselträger anmelden. Die Streckenregeln müssen mit dem Gastfahrer besprochen werden. Jedes Vereinsmitglied muss dafür sorgen, dass ein Gastfahrer über die geltenden Regeln informiert ist. Gastfahrer erhalten das Reglement.",
  ],
  'a4_title' => [
    'nl' => "Baanmeester",
    'en' => "Track Marshal",
    'de' => "Streckenmarschall",
  ],
  'a4_body' => [
    'nl' => "De aangewezen baanmeester is herkenbaar door een oranje hesje en heeft op het moment dat hij op de baan staat de leiding. Dat wil zeggen dat alles wat hij zegt moet worden uitgevoerd. Het stil leggen van een race dient per direct opgevolgd te worden.\n\nDe baanmeester kan uit meerdere personen bestaan. Het is een roulerende taak en ieder lid zal zijn rol hierin nemen.",
    'en' => "The designated track marshal is recognisable by an orange vest and has authority when on the track. This means that everything they say must be followed. Stopping a race must be complied with immediately.\n\nThere may be multiple track marshals. It is a rotating role and every member will take on this responsibility.",
    'de' => "Der ausgewiesene Streckenmarschall ist an einer orangenen Weste erkennbar und hat die Leitung, wenn er sich auf der Strecke befindet. Das bedeutet, dass alles, was er sagt, ausgeführt werden muss. Das Stoppen eines Rennens muss sofort befolgt werden.\n\nEs kann mehrere Streckenmarschälle geben. Es ist eine rotierende Aufgabe und jedes Mitglied wird seine Rolle darin übernehmen.",
  ],
  'a5_title' => [
    'nl' => "Rijden en gebruik van brandstof",
    'en' => "Driving and Fuel Use",
    'de' => "Fahren und Kraftstoffnutzung",
  ],
  'a5_body' => [
    'nl' => "Nitro en benzine zijn niet toegestaan. Alleen elektrisch aangedreven voertuigen zijn welkom op ons terrein.",
    'en' => "Nitro and petrol are not permitted. Only electrically powered vehicles are welcome on our grounds.",
    'de' => "Nitro und Benzin sind nicht erlaubt. Nur elektrisch angetriebene Fahrzeuge sind auf unserem Gelände willkommen.",
  ],
  'a6_title' => [
    'nl' => "Verdovende middelen",
    'en' => "Narcotics",
    'de' => "Betäubungsmittel",
  ],
  'a6_body' => [
    'nl' => "Het is verboden op en rond de baan verdovende middelen te gebruiken.",
    'en' => "The use of narcotics on and around the track is prohibited.",
    'de' => "Es ist verboten, auf und um die Strecke Betäubungsmittel zu verwenden.",
  ],
  'a7_title' => [
    'nl' => "Roken en drank",
    'en' => "Smoking and Alcohol",
    'de' => "Rauchen und Alkohol",
  ],
  'a7_body' => [
    'nl' => "Het is niet toegestaan te roken of te drinken op de baan. Alcoholhoudende dranken zijn tijdens openingstijden verboden op het gehele terrein.",
    'en' => "Smoking and drinking on the track are not permitted. Alcoholic beverages are prohibited on the entire grounds during opening hours.",
    'de' => "Es ist nicht erlaubt, auf der Strecke zu rauchen oder zu trinken. Alkoholische Getränke sind während der Öffnungszeiten auf dem gesamten Gelände verboten.",
  ],
  'a8_title' => [
    'nl' => "Opruimen",
    'en' => "Tidying Up",
    'de' => "Aufräumen",
  ],
  'a8_body' => [
    'nl' => "8.1 Terrein netjes houden\n\nIeder lid en gastrijder verplicht zich tot het opruimen en netjes houden van ons terrein. Zwerfafval moet worden voorkomen, waar nodig ruimen we dit met z'n allen op. Afval doen we scheiden in de daarvoor aangewezen prullenbakken en zakken. De kantine wordt door iedereen opgeruimd en schoongemaakt.\n\n8.2 Chemisch afval\n\nElke rijder is verplicht milieubelastende materialen mee naar huis te nemen en zelf in te leveren als chemisch afval (bv. een defecte accu).",
    'en' => "8.1 Keeping the Grounds Tidy\n\nEvery member and guest rider is obliged to help clean up and keep our grounds tidy. Litter must be avoided and we all clean it up together when needed. Waste is separated into the designated bins and bags. The canteen is cleaned up by everyone.\n\n8.2 Chemical Waste\n\nEvery rider is obliged to take environmentally hazardous materials home and dispose of them as chemical waste themselves (e.g. a defective battery).",
    'de' => "8.1 Gelände sauber halten\n\nJedes Mitglied und jeder Gastfahrer verpflichtet sich, unser Gelände aufzuräumen und sauber zu halten. Müll muss vermieden werden; wenn nötig, räumen wir ihn gemeinsam auf. Abfall wird in die dafür vorgesehenen Müllbehälter und Säcke getrennt. Die Kantine wird von allen aufgeräumt und gereinigt.\n\n8.2 Chemischer Abfall\n\nJeder Fahrer ist verpflichtet, umweltbelastende Materialien mit nach Hause zu nehmen und selbst als Sondermüll zu entsorgen (z.B. ein defekter Akku).",
  ],
  'a9_title' => [
    'nl' => "AVG",
    'en' => "GDPR",
    'de' => "DSGVO",
  ],
  'a9_body' => [
    'nl' => "Bij het betreden van het RC045-terrein stem je in met het delen van foto's en video's op social media.",
    'en' => "By entering the RC045 grounds, you consent to the sharing of photos and videos on social media.",
    'de' => "Mit dem Betreten des RC045-Geländes stimmst du der Veröffentlichung von Fotos und Videos in sozialen Medien zu.",
  ],
  'a10_title' => [
    'nl' => "Het bestuur",
    'en' => "The Board",
    'de' => "Der Vorstand",
  ],
  'a10_body' => [
    'nl' => "Indien er een geschil ontstaat over bovengenoemde regels moet dit met het bestuur worden besproken. Een uitspraak van het bestuur is bindend en niet discutabel. Eventuele wijzigingen worden gecommuniceerd via de nieuwsbrief of in een ALV.",
    'en' => "If a dispute arises regarding the above rules, it must be discussed with the board. A decision by the board is binding and not open to discussion. Any changes will be communicated via the newsletter or at a general meeting.",
    'de' => "Wenn ein Streit über die oben genannten Regeln entsteht, muss dieser mit dem Vorstand besprochen werden. Eine Entscheidung des Vorstands ist bindend und nicht diskutierbar. Etwaige Änderungen werden über den Newsletter oder in einer Hauptversammlung kommuniziert.",
  ],
];

// Standaardinhoud voor de hele bedankt-pagina, alleen gebruikt zolang
// data/bedankt.json nog niet bestaat. iban_number is bewust geen nl/en/de-
// veld: een IBAN-nummer is niet vertaalbaar, dus die is overal hetzelfde.
// iban_ref bevat het token {jaar}: dat wordt op de pagina zelf automatisch
// vervangen door het actuele contributiejaar uit de Rekentabel, dus dat
// token moet blijven staan in de tekst.
$bedanktStandaard = [
  'iban_number' => 'NL51 RABO 0367 6153 63',
  'title' => [
    'nl' => "Welkom bij RC045!",
    'en' => "Welcome to RC045!",
    'de' => "Willkommen bei RC045!",
  ],
  'sub' => [
    'nl' => "Je aanmelding is ontvangen. Het bestuur neemt zo snel mogelijk contact met je op om je aanmelding te bevestigen.",
    'en' => "Your registration has been received. The board will contact you as soon as possible to confirm your membership.",
    'de' => "Deine Anmeldung ist eingegangen. Der Vorstand wird sich so schnell wie möglich bei dir melden, um deine Mitgliedschaft zu bestätigen.",
  ],
  'stap1' => [
    'nl' => "Maak het volledige verschuldigde bedrag (contributie en eenmalige inschrijfkosten) zo spoedig mogelijk over via onderstaande betaalgegevens.",
    'en' => "Transfer the full amount due (membership fee and one-time registration fee) as soon as possible using the payment details below.",
    'de' => "Überweise den gesamten fälligen Betrag (Mitgliedsbeitrag und einmalige Anmeldegebühr) so bald wie möglich mit den untenstehenden Zahlungsdaten.",
  ],
  'stap2' => [
    'nl' => "Wacht op bevestiging van het bestuur per e-mail of WhatsApp.",
    'en' => "Wait for confirmation from the board by email or WhatsApp.",
    'de' => "Warte auf die Bestätigung des Vorstands per E-Mail oder WhatsApp.",
  ],
  'stap3' => [
    'nl' => "Je bent van harte welkom op onze baan zodra je lidmaatschap is bevestigd!",
    'en' => "You are very welcome at our track once your membership is confirmed!",
    'de' => "Du bist herzlich willkommen auf unserer Strecke, sobald deine Mitgliedschaft bestätigt ist!",
  ],
  'iban_title' => [
    'nl' => "Betalingsgegevens",
    'en' => "Payment details",
    'de' => "Zahlungsdaten",
  ],
  'iban_name' => [
    'nl' => "T.n.v. RC045",
    'en' => "In the name of RC045",
    'de' => "Auf den Namen RC045",
  ],
  'iban_ref' => [
    'nl' => "Vermeld bij overboeking: voornaam + achternaam + \"contributie RC045 {betaaljaren}\"",
    'en' => "Reference: first name + last name + \"contributie RC045 {betaaljaren}\"",
    'de' => "Verwendungszweck: Vorname + Nachname + \"contributie RC045 {betaaljaren}\"",
  ],
  'btn_home' => [
    'nl' => "🏠 Naar de hoofdpagina",
    'en' => "🏠 Go to the homepage",
    'de' => "🏠 Zur Hauptseite",
  ],
  'btn_location' => [
    'nl' => "📍 Hoe kom ik er?",
    'en' => "📍 How to find us?",
    'de' => "📍 Wie komme ich hin?",
  ],
];
// Velden van het tabblad Bedankt-pagina (los van iban_number hierboven, die
// blijft een enkel veld). Zelfde opzet als $homepageVelden.
$bedanktVelden = [
  'title' => ['Titel bovenaan de pagina ("Welkom bij RC045!")', 'tekst'],
  'sub' => ['Introtekst onder de titel', 'blok'],
  'stap2' => ['Stap 2', 'blok'],
  'stap3' => ['Stap 3', 'blok'],
  'iban_title' => ['Titel boven de betaalgegevens ("Betalingsgegevens")', 'tekst'],
  'iban_name' => ['Naam rekeninghouder', 'tekst'],
  'btn_home' => ['Knoptekst "Naar de hoofdpagina"', 'tekst'],
  'btn_location' => ['Knoptekst "Hoe kom ik er?"', 'tekst'],
];
$bedanktGroepen = [
  'Introductie' => ['title', 'sub', 'stap2', 'stap3'],
  'Betaalgegevens' => ['iban_title', 'iban_name'],
  'Knoppen' => ['btn_home', 'btn_location'],
];

// Standaardinhoud voor de pagina aanmelden.html, alleen gebruikt zolang
// data/aanmelden.json nog niet bestaat. De betaalreferentie volgt de
// actuele kalenderregeling en is geen vrij CMS-veld.
$aanmeldenStandaard = [
  'hero_title' => [
    'nl' => "Aanmelden als lid",
    'en' => "Register as a member",
    'de' => "Als Mitglied anmelden",
  ],
  'hero_sub' => [
    'nl' => "Vul het formulier in om je aan te melden bij RC045. Na ontvangst nemen we zo snel mogelijk contact met je op.",
    'en' => "Fill in the form to register with RC045. We will contact you as soon as possible after receiving your registration.",
    'de' => "Fülle das Formular aus, um dich bei RC045 anzumelden. Nach Eingang melden wir uns so schnell wie möglich bei dir.",
  ],
  'contrib_placeholder' => [
    'nl' => "Vul je geboortedatum in om de contributie te berekenen.",
    'en' => "Enter your date of birth to calculate the membership fee.",
    'de' => "Gib dein Geburtsdatum ein, um den Mitgliedsbeitrag zu berechnen.",
  ],
  'form_personal' => [
    'nl' => "Persoonsgegevens",
    'en' => "Personal details",
    'de' => "Persönliche Daten",
  ],
  'form_address' => [
    'nl' => "Adresgegevens",
    'en' => "Address details",
    'de' => "Adressdaten",
  ],
  'form_contact' => [
    'nl' => "Contactgegevens",
    'en' => "Contact details",
    'de' => "Kontaktdaten",
  ],
  'form_agreement' => [
    'nl' => "Akkoordverklaring",
    'en' => "Declaration of agreement",
    'de' => "Einverständniserklärung",
  ],
  'success_title' => [
    'nl' => "✅ Aanmelding ontvangen! We nemen zo snel mogelijk contact met je op.",
    'en' => "✅ Registration received! We will contact you as soon as possible.",
    'de' => "✅ Anmeldung erhalten! Wir werden uns so schnell wie möglich bei dir melden.",
  ],
  'success_sub' => [
    'nl' => "Vergeet niet de contributie over te maken via de betalingsinstructies hierboven.",
    'en' => "Don't forget to transfer the membership fee using the payment instructions above.",
    'de' => "Vergiss nicht, den Mitgliedsbeitrag gemäß den obigen Zahlungsanweisungen zu überweisen.",
  ],
  'faq_title' => [
    'nl' => "Veelgestelde vragen",
    'en' => "Frequently asked questions",
    'de' => "Häufig gestellte Fragen",
  ],
];
$aanmeldenVelden = [
  'hero_title' => ['Hero: titel', 'tekst'],
  'hero_sub' => ['Hero: ondertitel', 'blok'],
  'contrib_placeholder' => ['Tekst voordat een geboortedatum is ingevuld', 'blok'],
  'form_personal' => ['Formulier: kop "Persoonsgegevens"', 'tekst'],
  'form_address' => ['Formulier: kop "Adresgegevens"', 'tekst'],
  'form_contact' => ['Formulier: kop "Contactgegevens"', 'tekst'],
  'form_agreement' => ['Formulier: kop "Akkoordverklaring"', 'tekst'],
  'success_title' => ['Melding na versturen: titel', 'blok'],
  'success_sub' => ['Melding na versturen: subtekst', 'blok'],
  'faq_title' => ['Titel boven de veelgestelde vragen', 'tekst'],
];
$aanmeldenGroepen = [
  'Hero' => ['hero_title', 'hero_sub'],
  'Contributie' => ['contrib_placeholder'],
  'Formulier (koppen)' => ['form_personal', 'form_address', 'form_contact', 'form_agreement'],
  'Bevestiging na versturen' => ['success_title', 'success_sub'],
  'FAQ' => ['faq_title'],
];

// Standaardinhoud voor de ondertitel op media.html en fotoboek.html, alleen
// gebruikt zolang de bijbehorende bestanden nog niet bestaan. Los van
// media.json/fotoboek.json (de lijst met items/albums), want dit is puur de
// vaste tekst bovenaan de pagina.
$mediaTekstStandaard = [
  'hero_sub' => [
    'nl' => "Voordat wij een eigen baan hadden, gaf de media ons veelvuldig aandacht. Hier vind je een overzicht van die berichtgevingen.",
    'en' => "Before we had our own track, the media paid us frequent attention. Here you will find an overview of those features.",
    'de' => "Bevor wir eine eigene Strecke hatten, schenkten uns die Medien häufig Aufmerksamkeit. Hier findest du eine Übersicht dieser Berichterstattungen.",
  ],
];
$fotoboekTekstStandaard = [
  'hero_sub' => [
    'nl' => "Foto's van onze evenementen en banen, gerangschikt per album. Klik op een album om de foto's te bekijken.",
    'en' => "Photos from our events and tracks, sorted by album. Click an album to view the photos.",
    'de' => "Fotos von unseren Veranstaltungen und Strecken, sortiert nach Album. Klicke auf ein Album, um die Fotos anzusehen.",
  ],
];

