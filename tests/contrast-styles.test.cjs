// Controleert WCAG-contrast en bewaakt de gedeelde navigatiestijl.
// Uitvoeren: node --test tests/contrast-styles.test.cjs
const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const read = name => fs.readFileSync(path.join(__dirname,'..',name),'utf8');

function lum(hex) {
  assert.match(hex,/^#[0-9a-f]{6}$/i);
  const nums=hex.slice(1).match(/.{2}/g).map(v=>parseInt(v,16)/255);
  const [r,g,b]=nums.map(v=>v<=0.04045?v/12.92:((v+0.055)/1.055)**2.4);
  return 0.2126*r+0.7152*g+0.0722*b;
}
function ratio(a,b) {
  const l=lum(a),r=lum(b);
  return (Math.max(l,r)+0.05)/(Math.min(l,r)+0.05);
}
function contrast(label,foreground,background) {
  const c=ratio(foreground,background);
  assert.ok(c>=4.5,label+': '+c.toFixed(2)+':1, minimum 4.5:1');
  console.log(label+': '+c.toFixed(2)+':1');
}
function block(source,selector) {
  const start=source.indexOf(selector);
  assert.ok(start>=0,'Ontbrekende selector: '+selector);
  const open=source.indexOf('{',start);
  const close=source.indexOf('}',open);
  assert.ok(open>=0 && close>open);
  return source.slice(open+1,close);
}
function token(source,selector,name) {
  const inside=block(source,selector);
  const found=inside.match(new RegExp(name+'\\s*:\\s*(#[a-fA-F0-9]{6})'));
  assert.ok(found,'Ontbrekende kleur '+name+' in '+selector);
  return found[1];
}
test('kleine goudkleurige tekst en groene openstatus in licht thema',()=>{
  const css=read('styles.css'), homepage=read('page-styles/index.css');
  const gold=token(css,':root {','--gold-text');
  for(const [label,bg] of [['papier','#FAF6EC'],['wit','#FFFFFF'],['goudvlak','#FBF4DF'],['tealvlak','#EAF4F3']]) {
    contrast('Goud op '+label,gold,bg);
  }
  contrast('Openstatus op wit',token(css,':root {','--status-open-text'),'#FFFFFF');
  contrast('Geslotenstatus op wit',token(css,':root {','--status-closed-text'),'#FFFFFF');
  for(const name of ['open','closed']){
    const t='--status-'+name+'-text';
    contrast('Status '+name+' donker',token(css,':root[data-thema="donker"] {',t),'#1C2116');
    assert.ok(block(homepage,'.status-'+name+' {').includes('var('+t+')'));
  }
  for(const selector of ['.section-label {'])assert.ok(block(css,selector).includes('var(--gold-text)'));
  for(const selector of ['.about-photos-title {','.agenda-card-tag.leden {','.nieuws-card-date {']){
    assert.ok(block(homepage,selector).includes('var(--gold-text)'),selector);
  }
  for (const [page,selector] of [['aanmelden','.form-section-title {'],['ontstaan','.photos-title {'],['baanreglement','.sub-artikel-title {']]) {
    const heading=block(read('page-styles/'+page+'.css'),selector);
    assert.ok(heading.includes('var(--heading)'),page+' tussenkop gebruikt themakleur');
    assert.ok(!heading.includes('text-transform: uppercase'),page+' tussenkop zonder labelstijl');
  }
});
test('publieke donkere knoppen en footerhover',()=>{
  const css=read('styles.css');
  const bg=token(css,':root[data-thema="donker"] {','--button-bg');
  const hover=token(css,':root[data-thema="donker"] {','--button-bg-hover');
  contrast('Publieke knop', '#FFFFFF', bg);
  contrast('Publieke knop hover', '#FFFFFF', hover);
  contrast('Footerlink hover','#9EDAD5','#1E2C13');
  assert.ok(block(css,'.btn-primary {').includes('var(--button-bg)'));
  assert.ok(block(css,'.btn-primary:hover {').includes('var(--button-bg-hover)'));
  assert.ok(block(css,'.back-to-top {').includes('var(--button-bg)'));
  assert.ok(css.includes(':root[data-thema="donker"] .modal-btn-primary,'));
});
test('beheerknoppen en ledenbadges donker',()=>{
  const css=read('paneel.css');
  contrast('Beheerknop','#FFFFFF',token(css,':root[data-thema="donker"] {','--button-bg'));
  contrast('Beheerknop hover','#FFFFFF',token(css,':root[data-thema="donker"] {','--button-bg-hover'));
  contrast('Ledenbadge goud','#E5C25A','#262112');
  contrast('Ledenbadge persoonlijk','#2A2000','#D3A72B');
  assert.ok(block(css,'\n    button {').includes('var(--button-bg)'));
  assert.ok(block(css,'\n    button:hover {').includes('var(--button-bg-hover)'));
  for(const selector of ['.label.goud','.label.rood','.label.grijs']){
    assert.ok(css.includes(':root[data-thema="donker"] #tab-mijn '+selector));
  }
});
test('navigatieglow en zeven gedeelde pagina-templates blijven bestaan',()=>{
  const css=read('styles.css');
  assert.ok(css.includes('@keyframes navJoinGlow'));
  assert.ok(css.includes('.nav-links .nav-lid.nav-active a'));
  assert.ok(css.includes('--nav-join-glow-rgb: 58, 122, 119'));
  assert.ok(css.includes('.page-hero .section-label, .rules .section-label { color: var(--gold); }'));
  for(const page of ['index','aanmelden','baanreglement','fotoboek','media','ontstaan','bedankt']){
    const html=read(page+'.php');
    assert.ok(html.includes('href="site-styles.php?v='),page+' stylesheet');
    assert.ok(html.includes("require __DIR__ . '/site-nav.php'"),page+' navigation');
  }
});


test('publieke componenten gebruiken dezelfde ontwerpvariabelen zonder fotostijlen te vervangen',()=>{
  const shared=read('styles.css');
  for(const name of ['--panel-radius','--control-radius','--panel-shadow','--section-space','--focus-ring']) assert.ok(shared.includes(name+':'));
  for(const [page,selectors] of Object.entries({index:['.info-bar-inner {','.pricing-panel {','.agenda-card {','.nieuws-card {','.location-grid {','.contact-form {'],aanmelden:['.form-card {','.faq-card {','.contributie-card {'],baanreglement:['.artikel {','.intro-card {'],bedankt:['.bedankt-card {','.iban-card {'],media:['.media-card {'],ontstaan:['.story-card {']})) {
    const css=read('page-styles/'+page+'.css');
    for(const selector of selectors) assert.ok(block(css,selector).includes('var(--panel-radius)'),page+' '+selector);
  }
  for(const [page,selector] of [['index','.form-group input, .form-group textarea, .form-group select {'],['aanmelden','.form-group input, .form-group select {']]) assert.ok(block(read('page-styles/'+page+'.css'),selector).includes('var(--control-radius)'));
  assert.ok(block(shared,'.btn {').includes('var(--control-radius)'));
  assert.ok(block(read('page-styles/fotoboek.css'),'.album-card {').includes('var(--radius)'));
});


test('homepage meldingen en locatiepaneel volgen de gedeelde stijl',()=>{
  const css=read('page-styles/index.css');
  for(const selector of ['.weather-card {','.contact-form .melding {']) assert.ok(block(css,selector).includes('var(--control-radius)'),selector);
  assert.ok(block(css,'.contact-form .melding.warning {').includes('var(--gold-text)'));
  assert.ok(block(css,'.contact-form .melding.success {').includes('var(--teal-dark)'));
  contrast('Contactfout licht','#B91C1C','#FEF0F0');
  contrast('Contactfout donker','#F19393','#2D241D');
});


test('Subtiele openingstijdenlabels behouden leesbaar contrast in beide thema’s',()=>{
  const css=read('styles.css');
  for(const [selector,closedBg,closedText,memberBg,memberText,animoBg,animoText] of [
    [':root {','#F9EEEA','#8B3319','#EAF4F3','#2D6260','#FBF4DF','#80600D'],
    [':root[data-thema="donker"] {','#30221D','#F1B5A2','#1B2C2B','#7FC2BE','#262112','#D3A72B']
  ]){
    assert.equal(token(css,selector,'--hours-closed-bg').toUpperCase(),closedBg);
    assert.equal(token(css,selector,'--hours-closed-text').toUpperCase(),closedText);
    contrast('Gesloten '+selector,closedText,closedBg);
    contrast('Leden '+selector,memberText,memberBg);
    contrast('Animo '+selector,animoText,animoBg);
  }
});

// De bestaande donkere override voor de gekopieerde IBAN blijft gelden.
test('aanmeldfouten en gekopieerde IBAN behouden WCAG AA contrast',()=>{
  const shared=read('styles.css'), registration=read('page-styles/aanmelden.css');
  const err=block(registration,'.melding.error {');
  const colour=name=>err.match(new RegExp(name+'\\s*:\\s*(#[0-9a-f]{6})','i'))[1];
  contrast('Aanmeldfout licht',colour('color'),colour('background'));
  for(const name of ['aanmelden','bedankt']){
    const css=read('page-styles/'+name+'.css');
    assert.doesNotMatch(css,/\.iban-copy-btn(?:[.:][\w-]+)?\s*\{/);
  }
  assert.match(block(shared,'.iban-copy-btn {'),/min-height:\s*44px/);
  assert.match(block(shared,'.iban-copy-btn.copied {'),/background:\s*var\(--button-bg\)/);
  contrast('IBAN gekopieerd licht','#FFFFFF',token(shared,':root {','--teal'));
  contrast('IBAN gekopieerd donker','#FFFFFF',token(shared,':root[data-thema="donker"] {','--button-bg'));
});

 test('paneel: gedeelde kleurrollen, rustige bediening en contrast',()=>{
  const panel=read('paneel.css'), shared=read('styles.css');
  for(const root of [':root {',':root[data-thema="donker"] {']){
    for(const name of ['--teal','--teal-dark','--teal-light','--gold','--bg','--white','--text','--muted','--border'])assert.equal(token(panel,root,name),token(shared,root,name),root+' '+name);
    const gold=token(panel,root,'--gold');
    contrast('Toevoegen '+root,'#2A2000',gold);
    contrast('Verwijdertekst '+root,token(panel,root,'--danger-text'),token(panel,root,'--white'));
  }
  contrast('Toevoegen hover licht','#2A2000','#B08A17');
  contrast('Toevoegen hover donker','#2A2000','#DDB54B');
  contrast('Verwijderen hover','#FFFFFF','#8B3319');
  assert.match(block(panel,'.kaart {'),/var\(--panel-radius\)/);
  assert.match(block(panel,'.melding.ok {'),/var\(--success-text\)/);
  assert.match(block(panel,'.melding.fout {'),/var\(--error-text\)/);
  assert.match(panel,/prefers-reduced-motion: reduce/);
  assert.match(panel,/input\[type="search"\]/);
 });
