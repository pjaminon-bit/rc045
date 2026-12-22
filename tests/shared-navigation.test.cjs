// De publieke navigatie blijft centraal in site-nav.php.
// Uit te voeren met: node --test tests/shared-navigation.test.cjs
const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');

const root = path.join(__dirname, '..');
const read = name => fs.readFileSync(path.join(root, name), 'utf8');
const shared = read('site-nav.php');
const publicPages = ['index', 'aanmelden', 'baanreglement', 'fotoboek', 'media', 'ontstaan', 'bedankt'];

test('iedere publieke pagina gebruikt de gedeelde menutemplate', () => {
  for (const page of publicPages) {
    const file = read(page + '.php');
    const include = "$rc045NavPage = '" + page + "'; require __DIR__ . '/site-nav.php';";
    assert.ok(file.includes(include), 'Include ontbreekt in ' + page);
    assert.doesNotMatch(file, /<nav class="nav"/);
  }
});

test('beheerpaneel en ledenadministratie blijven gescheiden van de publieke navigatie', () => {
  for (const name of ['beheer.php', 'leden.php']) {
    assert.doesNotMatch(read(name), /require __DIR__ \. '\/site-nav\.php';/);
  }
});

test('alle menu-items, taalkeuze en mobiel menu staan één keer centraal', () => {
  assert.equal((shared.match(/<nav\b/g) || []).length, 1);
  for (const id of ['nav-about', 'nav-membership', 'nav-track', 'nav-location', 'nav-photobook', 'nav-contact', 'nav-join', 'lang-switch', 'hamburger']) {
    assert.ok(shared.includes('id="' + id + '"'), 'Menu-element ontbreekt: ' + id);
  }
  assert.ok(shared.includes("$rc045NavPage === 'aanmelden'"));
  assert.ok(shared.includes("$rc045NavPage === 'fotoboek'"));
  assert.ok(shared.includes("$rc045NavPage === 'index'"));
});


test('alle zeven pagina\'s laden de gedeelde CSS met een inhoudshash', () => {
  for (const page of publicPages) {
    const file = read(page + '.php');
    assert.ok(file.includes('href="site-styles.php?v='), page + ' CSS-link ontbreekt');
    assert.ok(file.includes("rc045CssVersion('styles.css')"), page + ' gedeelde versie ontbreekt');
    assert.ok(!file.includes('href="styles.css'), 'Oude CSS-link in ' + page);
  }
});

test('alleen CSS met de huidige inhoudshash wordt lang gecachet', () => {
  const endpoint = read('site-styles.php');
  const cache = read('site-css-version.php');
  const stylesheet = read('styles.css');
  assert.ok(endpoint.includes('rc045CssCacheHeaders'));
  assert.ok(cache.includes('Cache-Control: public, max-age=31536000, immutable'));
  assert.ok(cache.includes('Cache-Control: no-store'));
  assert.ok(cache.includes('Content-Type: text/css'));
  assert.ok(stylesheet.includes('.nav-links .nav-lid.nav-active a'));
  assert.ok(stylesheet.includes('@keyframes navJoinGlow'));
});

test('landingspagina’s delen exact één template, navigatie en footer', () => {
  for (const page of ['crawlerbaan','basherbaan','jump-track','gastrijden']) {
    const file = read(page + '.php');
    assert.ok(file.includes("$rc045LandingPage = '" + page + "';"));
    assert.ok(file.includes("require __DIR__ . '/site-landing.php';"));
    assert.doesNotMatch(file, /<nav|<footer|<html/);
  }
  const template = read('site-landing.php');
  assert.ok(template.includes("require __DIR__ . '/site-nav.php';"));
  assert.ok(template.includes("require __DIR__ . '/site-footer.php';"));
  assert.ok(template.includes('href="site-styles.php?v='));
  assert.ok(template.includes("rc045CssVersion('styles.css')"));
  assert.equal((template.match(/require __DIR__ \. '\/site-nav\.php';/g) || []).length, 1);
});


test('homepage: ontbrekende of ongeldige uren worden niet ingevuld met fictieve tijden', () => {
  const vm = require('node:vm');
  const bron = read('homepage.js');
  const start = bron.indexOf('    function tijdInMinuten(');
  const eind = bron.indexOf('    function tijdelijkeBlokken(', start);
  assert.ok(start >= 0 && eind > start, 'Roosterfuncties aanwezig');
  const weekrooster = vm.runInNewContext(bron.slice(start, eind) + '\nweekrooster');
  const onbekend = {van:'--:--',tot:'--:--',status:'bekend_vrijdag',status_tot:''};
  const gelijk = (a,b) => assert.deepEqual(JSON.parse(JSON.stringify(a)), b);
  for (const contact of [null, {}, {openingstijden:null}, {openingstijden:'ongeldig'}]) {
    const uren = weekrooster(contact);
    for (const dag of ['woensdag','zaterdag','zondag']) gelijk(uren[dag], onbekend);
  }
  const uren = weekrooster({openingstijden:{
    woensdag:{van:'19:00',tot:'22:00',status:'animo'},
    zaterdag:{van:'10:00'}, zondag:{van:'15:00',tot:'10:00',status:'open'}
  }});
  assert.equal(uren.woensdag.van, '19:00');
  gelijk(uren.zaterdag, onbekend);
  gelijk(uren.zondag, onbekend);
  gelijk(weekrooster({openingstijden:{zaterdag:{van:'10:00',tot:'15:00',status:'onbekend'}}}).zaterdag, onbekend);
  for (const datum of ['31-02-2026 10:00', 'geen datum', ['ongeldig']]) {
    gelijk(weekrooster({openingstijden_bijgewerkt:datum,openingstijden:{zaterdag:{van:'10:00',tot:'15:00',status:'open'}}}).zaterdag, onbekend);
  }
});

test('terug naar boven werkt zonder inline event-handler', () => {
  const vm = require('node:vm');
  const pages = [...publicPages, 'site-landing', 'site-content-detail'];
  for (const page of pages) {
    const button = read(page + '.php').match(/<button\b[^>]*\bid="backToTop"[^>]*>/);
    assert.ok(button, page + ': terugknop ontbreekt');
    assert.doesNotMatch(button[0], /\bonclick\s*=/i, page + ': inline handler');
  }
  const source = read('site-i18n.js');
  const start = source.indexOf('// ===== TERUG NAAR BOVEN =====');
  const end = source.indexOf('// ===== SPONSORS IN DE FOOTER', start);
  assert.ok(start >= 0 && end > start);
  for (const [behavior, reduced, expected] of [['auto', false, 'auto'], ['smooth', false, 'smooth'], ['smooth', true, 'auto']]) {
    const events = {};
    let result;
    const button = {dataset:{scrollBehavior:behavior}, classList:{toggle(){}}, addEventListener(name, fn){events[name]=fn;}};
    const window = {addEventListener(){}, matchMedia(){return {matches:reduced};}, scrollTo(options){result=options;}};
    const document = {readyState:'complete',getElementById(){return button;}};
    vm.runInNewContext(source.slice(start,end), {window,document});
    assert.equal(typeof events.click, 'function');
    events.click();
    assert.equal(result.top,0);
    assert.equal(result.behavior,expected);
  }
});


test('CMS en ledenadministratie gebruiken geen uitvoerbare inline handlers',()=>{
  for(const name of ['beheer.php','leden.php','auth.php','beheer-overzicht.php','beheer-seo.php','beheer-rekentabel.php','beheer-statistieken.php','beheer-search-console.php']){
    const source=read(name);
    assert.doesNotMatch(source,/\bon(?:click|change|submit|load|error|input|keydown|mouseover|focus|blur)\s*=\s*['"]/i,name);
    assert.doesNotMatch(source,/<script\s*>[\s\S]*?<\/script>/i,name);
  }
  assert.match(read('beheer.php'),/id="rc045-fotoboek-video"/);
});

test('gedelegeerde beheerevents behouden bevestigingen en gekloonde velden',()=>{
  const vm=require('node:vm');
  const source=read('paneel.js');
  const start=source.indexOf('// ===== CSP: gedelegeerde beheerevents =====');
  const end=source.indexOf('// ===== Logboek:',start);
  assert.ok(start>=0&&end>start);
  const events={}, calls=[];
  let accepted=false, questions=0;
  const document={addEventListener(name,fn){events[name]=fn;}};
  const window={confirm(){questions++;return accepted;}};
  const mocks={
    document,window,
    itemBlokToevoegen:(id,label)=>calls.push(['add',id,label]),
    fotoboekVerplaats:(el,richting)=>calls.push(['move',richting]),
    agendaAfgelopenBijwerken:el=>calls.push(['agenda',el.checked])
  };
  vm.runInNewContext(source.slice(start,end),mocks);
  const button=(dataset)=>({dataset,closest(sel){return sel==='button[data-item-lijst], button[data-foto-richting]'?this:null;}});
  events.click({target:button({itemLijst:'agenda-lijst',itemLabel:'Kaart'})});
  events.click({target:button({fotoRichting:'-1'})});
  events.change({target:{checked:true,matches:sel=>sel==='[data-agenda-afgelopen]'}});
  assert.equal(JSON.stringify(calls),JSON.stringify([['add','agenda-lijst','Kaart'],['move',-1],['agenda',true]]));
  const box={checked:true,dataset:{confirmCheck:"Album O'Connor verwijderen?"},matches:sel=>sel==='[data-confirm-check]'};
  events.change({target:box});
  assert.equal(box.checked,false);
  accepted=true;box.checked=true;
  events.change({target:box});
  assert.equal(box.checked,true);
  accepted=false;
  const form={dataset:{confirm:'Verwijderen?'},matches:()=>true,querySelector:()=>null};
  let prevented=false,stopped=false;
  const submit={target:form,defaultPrevented:false,preventDefault(){prevented=true;},stopImmediatePropagation(){stopped=true;}};
  events.submit(submit);
  assert.equal(prevented,true);assert.equal(stopped,true);
  accepted=true;prevented=false;stopped=false;
  events.submit(submit);
  assert.equal(prevented,false);assert.equal(stopped,false);
  accepted=false;form.dataset.confirmIfChecked='1';
  const before=questions;
  events.submit(submit);
  assert.equal(questions,before);assert.equal(prevented,false);
  form.querySelector=()=>({});
  events.submit(submit);
  assert.equal(prevented,true);assert.equal(stopped,true);
});


test('beheer en leden gebruiken externe CSS, inclusief toegangsweigering en videoposter',()=>{
  const beheer=read('beheer.php'), leden=read('leden.php'), css=read('paneel.css');
  for(const [name,source] of [['beheer',beheer],['leden',leden]]){
    assert.doesNotMatch(source,/\bstyle\s*=\s*['"]|<style\b[^>]*>[\s\S]*?<\/style>/i,name);
    for(const [,value] of source.matchAll(/data-paneel-opmaak="([^"]+)"/g)){
      assert.ok(css.includes('[data-paneel-opmaak="'+value+'"]'),name+': CSS ontbreekt voor '+value);
    }
  }
  assert.match(beheer,/href="beheer-geen-toegang\.css\?v=/);
  assert.match(read('beheer-geen-toegang.css'),/\.kaart\s*\{/);
  assert.match(beheer,/class="fotoboek-video-thumb"[^>]*>\s*<img[^>]*src="images\/fotoboek\//);
  assert.match(css,/\.fotoboek-video-thumb\s*>\s*img\s*\{/);
  assert.match(beheer,/class="afgelopen-badge"<\?php/);
  assert.match(read('paneel.js'),/badge\.hidden = !vinkje\.checked/);
});


test('HEIC-worker decodeert zonder dynamische codegeneratie en met gelijkblijvende pixeldata', async()=>{
  const vm=require('node:vm');
  const vendor=read('vendor/heic2any/heic2any.min.js');
  const worker=read('vendor/heic2any/rc045-decoder-worker.js');
  const start=vendor.indexOf("var r=new Blob(['\\nvar Module");
  const end=vendor.indexOf("'],{type:\"application/javascript\"});window.__heic2any__worker",start);
  assert.ok(start>=0&&end>start,'Oorspronkelijke decoder is beschikbaar');
  const literal=vendor.slice(start+"var r=new Blob([".length,end+1);
  assert.match(literal,/^'(?:[^'\\]|\\[\s\S])*'$/);
  const original=vm.runInNewContext(literal);
  const fixture=read('tests/cross-browser-layout.cjs').match(/const heicFixture='([^']+)'/)[1];
  const bytes=Uint8Array.from(Buffer.from(fixture,'base64'));
  async function decode(source,allowStrings,input){
    let timer;
    try{
      return await new Promise((resolve,reject)=>{
        timer=setTimeout(()=>reject(new Error('HEIC-worker antwoordt niet')),15000);
        const context={
          console:{log(){},warn(){},error(){}},
          importScripts(){throw new Error('Geen externe scripts toegestaan');},
          setTimeout,clearTimeout,
          atob:value=>Buffer.from(value,'base64').toString('binary'),
          ImageData:class {constructor(w,h){this.width=w;this.height=h;this.data=new Uint8ClampedArray(w*h*4);}},
          postMessage:resolve,
          onmessage:null
        };
        context.self=context;
        context.fixtureBytes=Array.from(input);
        // Een echte Worker ontvangt een ArrayBuffer uit zijn eigen realm.
        // De oude Embind-decoder controleert instanceof ArrayBuffer/Uint8Array.
        // Maak de buffer daarom binnen de VM, niet in de Node-hostcontext.
        const sandbox=vm.createContext(context,{codeGeneration:{strings:allowStrings,wasm:false}});
        vm.runInContext(source,sandbox);
        vm.runInContext("onmessage({data:{id:'fixture',buffer:Uint8Array.from(fixtureBytes).buffer}})",sandbox);
      });
    }finally{clearTimeout(timer);}
  }
  assert.doesNotMatch(worker,/new Function\(|He\(Function,d\)|\beval\s*\(/);
  const originalImage=await decode(original,true,bytes.slice());
  const strictImage=await decode(worker,false,bytes.slice());
  assert.equal(originalImage.error,'');
  assert.equal(strictImage.error,'');
  const a=originalImage.imageDataArr[0], b=strictImage.imageDataArr[0];
  assert.equal(b.width,32);
  assert.equal(b.height,32);
  assert.deepEqual(Array.from(b.data),Array.from(a.data),'Alle RGBA-pixels blijven identiek');
  const bad=await decode(worker,false,Uint8Array.from([0,1,2,3]));
  assert.ok(bad.error,'Beschadigde HEIC wordt afgewezen');
  assert.match(read('paneel.js'),/window\.rc045HeicToJpeg\(bestand\)/);
  assert.match(read('fotoboek-heic.js'),/worker\.terminate\(\)/);
});


test('GoatCounter gebruikt HTTPS ongeacht het protocol van de pagina',()=>{
  for(const name of [...publicPages,'site-landing','site-content-detail']){
    const source=read(name+'.php');
    const script=source.match(/src="([^"]*gc\.zgo\.at\/count\.js)"/);
    assert.ok(script,name+' analytics-script aanwezig');
    for(const origin of ['http://127.0.0.1:8123/','https://rc045.nl/']){
      assert.equal(new URL(script[1],origin).href,'https://gc.zgo.at/count.js',name+' HTTPS blijft verplicht');
    }
  }
});


test('sociale footer gebruikt alleen het lokale Facebook-icoon en geen inactief Instagram-item',()=>{
  const footer=read('site-footer.php');
  assert.match(footer,/<a href="https:\/\/www\.facebook\.com\/rc045\/"[^>]*id="footer-facebook-link"/);
  assert.match(footer,/<img src="images\/facebook\.svg" alt="" width="28" height="28"/);
  assert.doesNotMatch(footer,/upload\.wikimedia\.org|footer-social-soon|Instagram/);
  const icon=read('images/facebook.svg');
  assert.match(icon,/<svg\b[^>]*viewBox="0 0 32 32"/);
  assert.doesNotMatch(icon,/<(?:script|foreignObject)\b|\bon\w+\s*=|\b(?:href|src)\s*=/i);
  assert.doesNotMatch(read('.htaccess'),/https:\/\/upload\.wikimedia\.org/);
});


test('actieve homepagesectie houdt aria-current gelijk aan visuele toestand',()=>{
  const vm=require('node:vm');
  const source=read('homepage.js');
  const start=source.indexOf('// ===== ACTIVE NAV =====');
  const end=source.indexOf('// De labels volgen',start);
  assert.ok(start>=0&&end>start);
  const items=['over-ons','lidmaatschap','baan','locatie','contact'].map(id=>{
    const attrs=new Map(),classes=new Set();
    const link={setAttribute:(k,v)=>attrs.set(k,v),removeAttribute:k=>attrs.delete(k)};
    return {dataset:{section:id},querySelector:()=>link,attrs,classes,
      classList:{toggle:(name,on)=>on?classes.add(name):classes.delete(name),remove:name=>classes.delete(name),add:name=>classes.add(name)}};
  });
  const sections=items.map(li=>({id:li.dataset.section}));
  let callback;
  const document={querySelectorAll:selector=>selector==='section[id]'?sections:items,
    querySelector:selector=>items.find(li=>selector.includes('"'+li.dataset.section+'"')),
    getElementById:id=>sections.find(s=>s.id===id)};
  class IntersectionObserver {constructor(fn){callback=fn;} observe(){}}
  vm.runInNewContext(source.slice(start,end),{document,window:{IntersectionObserver},IntersectionObserver});
  const check=expected=>{
    assert.deepEqual(items.filter(li=>li.classes.has('active')).map(li=>li.dataset.section),expected);
    assert.deepEqual(items.filter(li=>li.attrs.get('aria-current')==='location').map(li=>li.dataset.section),expected);
  };
  const entry=(i,isIntersecting)=>({target:sections[i],isIntersecting});
  callback([entry(0,true)]); check(['over-ons']);
  callback([entry(1,true),entry(0,false)]); check(['lidmaatschap']);
  callback([entry(2,true)]); check(['baan']);
  callback([entry(2,false)]); check(['lidmaatschap']);
  callback([entry(1,false)]); check([]);
});

test('taalkeuze herstelt focus op de zichtbare taalknop',()=>{
  const vm=require('node:vm');
  const source=read('site-i18n.js');
  const start=source.indexOf('// Crawlbare taallinks;');
  const end=source.indexOf('// ===== THEMAKEUZE',start);
  const listeners={},trigger={addEventListener(){},setAttribute(){},focus(){listeners.focused=true;}};
  const flag={innerHTML:''},code={textContent:''};
  const item={dataset:{code:'DE'},getAttribute:()=> 'DE',querySelector:()=>flag,addEventListener:(name,fn)=>listeners.select=fn};
  const wrap={classList:{add(){},toggle(){}},querySelector:sel=>({
    '.lang-trigger':trigger,'.lang-trigger-flag':flag,'.lang-trigger-code':code,'.lang-flag.active':item
  })[sel],querySelectorAll:()=>[item]};
  const document={readyState:'complete',documentElement:{lang:'de'},getElementById:()=>wrap,addEventListener(){}};
  const window={setLang:lang=>listeners.lang=lang};
  vm.runInNewContext(source.slice(start,end),{document,window,updateLiveDocumentTitle(){}});
  listeners.select({button:0,preventDefault(){listeners.prevented=true;}});
  assert.equal(listeners.lang,'de');
  assert.equal(listeners.prevented,true);
  assert.equal(listeners.focused,true);
});


test('formulieren koppelen invoervelden aan hun bestaande foutmeldingen',()=>{
  const registration=read('aanmelden.php'),contact=read('index.php');
  for(const id of ['voornaam','achternaam','straat','huisnummer','postcode','stad']){
    assert.match(registration,new RegExp('<input[^>]*id="'+id+'"[^>]*aria-required="true"[^>]*aria-describedby="'+id+'-error"'));
  }
  for(const [source,id,descriptions] of [[registration,'email','email-warning contact-warning'],[registration,'mobiel','mobiel-warning contact-warning'],[contact,'email','email-warning contact-warning'],[contact,'telefoon','phone-warning contact-warning']]){
    assert.match(source,new RegExp('<input[^>]*id="'+id+'"[^>]*aria-describedby="'+descriptions+'"'));
  }
  for(const id of ['akkoord-reglement','akkoord-betaling']){
    assert.match(registration,new RegExp('<input[^>]*id="'+id+'"[^>]*aria-required="true"[^>]*aria-describedby="akkoord-warning"'));
  }
  for(const id of ['email-warning','mobiel-warning','contact-warning','akkoord-warning','form-error']){
    assert.match(registration,new RegExp('<div[^>]*id="'+id+'"[^>]*role="alert"'));
  }
  assert.match(registration,/<div[^>]*id="form-success"[^>]*role="status"/);
  assert.match(contact,/<div class="channel-icon"><img src="images\/facebook\.svg"/);
  assert.doesNotMatch(contact,/upload\.wikimedia\.org|class="channel channel-unavailable"/);
});

test('contactformulier herstelt foutstatus en verwijdert eerder ingevoerd telefoonnummer',async()=>{
  const vm=require('node:vm');
  const source=read('homepage.js');
  const start=source.indexOf('// ===== CONTACTFORMULIER =====');
  const end=source.indexOf('// ===== WEER =====',start);
  assert.ok(start>=0&&end>start);
  let submit,focused=null;
  const ids=['website','form-btn','form-success','form-error','email','telefoon','landcode','telefoon-combined','contact-warning','email-warning','phone-warning'];
  const els=Object.fromEntries(ids.map(id=>[id,{value:'',style:{},attrs:{},setAttribute(k,v){this.attrs[k]=v;},removeAttribute(k){delete this.attrs[k];},focus(){focused=id;}}]));
  els.landcode.value='+31';
  const form={action:'https://formspree.io/f/fixture',addEventListener(name,fn){if(name==='submit')submit=fn;},reset(){}};
  const calls=[];
  const document={getElementById:id=>id==='contact-form'?form:els[id]};
  class FormData {constructor(){this.phone=els['telefoon-combined'].value;}}
  const fetch=async(url,options)=>{calls.push(options.body.phone);return {ok:false};};
  vm.runInNewContext(source.slice(start,end),{document,FormData,fetch,i18n:{nl:{'form.sending':'Verzenden','form.send':'Verstuur'}},currentLang:'nl'});
  const send=()=>submit({preventDefault(){}});
  await send();
  assert.equal(els['contact-warning'].style.display,'block');
  assert.equal(focused,'email');
  assert.equal(els.email.attrs['aria-invalid'],'true');
  els.email.value='test@example.invalid';els.telefoon.value='612345678';
  await send();
  assert.deepEqual(calls,['+31 612345678']);
  els.telefoon.value='';
  await send();
  assert.deepEqual(calls,['+31 612345678','']);
  assert.equal(els.email.attrs['aria-invalid'],'false');
  assert.equal(els.telefoon.attrs['aria-invalid'],'false');
  assert.equal(els['contact-warning'].style.display,'none');
  els.telefoon.value='123';
  await send();
  assert.equal(focused,'telefoon');
  assert.equal(els.telefoon.attrs['aria-invalid'],'true');
  assert.equal(calls.length,2);
});


test('weerkaart toont vertaalde laad- en foutstatus, wist ongeldige waarden en herstelt na een volgende meting',async()=>{
  const vm=require('node:vm');
  const source=read('homepage.js');
  const start=source.indexOf('// ===== WEER =====');
  const end=source.indexOf('// ===== STATUS =====',start);
  assert.ok(start>=0&&end>start);
  const i18n=JSON.parse(read('site-translations.json')).index;
  const ids=['weather-icon','weather-temp','weather-desc','weather-wind','weather-humid'];
  const els=Object.fromEntries(ids.map(id=>[id,{textContent:'—'}]));
  let response={ok:true,json:async()=>({current:{temperature_2m:12,weathercode:0,windspeed_10m:5,relativehumidity_2m:60}})};
  const document={hidden:true,getElementById:id=>els[id],addEventListener(){}};
  const fetch=async()=>{if(response instanceof Error)throw response;return response;};
  const ctx=vm.createContext({document,fetch,i18n,currentLang:'nl',setInterval(){}});
  vm.runInContext(source.slice(start,end),ctx);
  const lang=value=>{ctx.currentLang=value;ctx.updateWeatherDisplay();};
  const description=()=>els['weather-desc'].textContent;
  lang('en');assert.equal(description(),'Loading...');
  lang('de');assert.equal(description(),'Wird geladen...');
  document.hidden=false;
  await ctx.fetchWeather();
  assert.equal(els['weather-temp'].textContent,'12°C');
  assert.equal(els['weather-wind'].textContent,'5 km/h');
  assert.equal(els['weather-humid'].textContent,'60%');
  assert.equal(description(),'Klar');
  for(const bad of [{ok:false,json:async()=>({current:{temperature_2m:12,weathercode:0,windspeed_10m:5,relativehumidity_2m:60}})},{ok:true,json:async()=>({})},{ok:true,json:async()=>({current:{temperature_2m:null,weathercode:0,windspeed_10m:5,relativehumidity_2m:60}})},new Error('offline')]){
    response=bad;
    await ctx.fetchWeather();
    assert.equal(description(),'Wetterinformationen nicht verfügbar');
    for(const id of ids.filter(id=>id!=='weather-desc'))assert.equal(els[id].textContent,'—');
  }
  lang('nl');assert.equal(description(),'Weerinformatie niet beschikbaar');
  lang('en');assert.equal(description(),'Weather information unavailable');
  response={ok:true,json:async()=>({current:{temperature_2m:0,weathercode:0,windspeed_10m:0,relativehumidity_2m:0}})};
  await ctx.fetchWeather();
  assert.equal(description(),'Clear');
  assert.equal(els['weather-temp'].textContent,'0°C');
  assert.equal(els['weather-wind'].textContent,'0 km/h');
  assert.equal(els['weather-humid'].textContent,'0%');
  assert.match(read('index.php'),/<div[^>]*id="weather-desc"[^>]*role="status"[^>]*>[^\n]*weather\.loading/);
});

// Simulate the exact carousel block with a deterministic clock and synthetic DOM.
test('carrousel pauzeert bij toetsenbordfocus of handmatige fotokeuze en hervat alleen expliciet',()=>{
  const vm=require('node:vm');
  const source=read('homepage.js');
  const start=source.indexOf('    // ===== CAROUSEL =====');
  const end=source.indexOf('    // ===== LIGHTBOX =====',start);
  assert.ok(start>=0&&end>start);
  const exercise=function(run,assert){
  function control(index=0){
    const attrs={},listeners={},classes=new Set();
    return {attrs,listeners,dataset:{index:String(index)},classList:{toggle:(k,on)=>on?classes.add(k):classes.delete(k)},setAttribute:(k,v)=>attrs[k]=v,removeAttribute:k=>delete attrs[k],addEventListener:(k,fn)=>listeners[k]=fn,querySelector:()=>null,matches:()=>false};
  }
  const slides=[control(),control(),control()],dots=[control(0),control(1),control(2)];
  const prev=control(),next=control(),toggle=control(),events={},docEvents={};let tick=null,observe,mediaChange,labels=0;
  const carousel={querySelector:s=>({'.carousel-prev':prev,'.carousel-next':next,'.carousel-toggle':toggle})[s],querySelectorAll:s=>s==='.carousel-slide'?slides:dots,addEventListener:(k,fn)=>events[k]=fn};
  const media={matches:false,addEventListener:(k,fn)=>mediaChange=fn};
  const document={hidden:false,getElementById:()=>carousel,addEventListener:(k,fn)=>docEvents[k]=fn};
  class IntersectionObserver {constructor(fn){observe=fn;} observe(){}}
  run({document,window:{IntersectionObserver,matchMedia:()=>media},IntersectionObserver,setInterval:fn=>{tick=fn;return 1;},clearInterval:()=>{tick=null;},updatePhotoLabels:()=>{labels++;}});
  observe([{isIntersecting:true}]);assert.equal(typeof tick,'function');
  assert.equal(toggle.dataset.paused,'false');
  const current=()=>dots.findIndex(d=>d.attrs['aria-current']==='true');
  assert.equal(current(),0);
  assert.equal(typeof events.focusin,'function','Keyboard focus must stop automatic rotation');
  events.focusin({target:{matches:()=>true}});
  assert.equal(toggle.dataset.paused,'true');assert.equal(tick,null);
  assert.equal(toggle.textContent,'▶');
  next.listeners.click();assert.equal(current(),1);assert.equal(tick,null);
  observe([{isIntersecting:false}]);observe([{isIntersecting:true}]);assert.equal(tick,null);
  document.hidden=true;docEvents.visibilitychange();document.hidden=false;docEvents.visibilitychange();assert.equal(tick,null);
  toggle.listeners.click();assert.equal(toggle.dataset.paused,'false');assert.equal(typeof tick,'function');
  events.focusin({target:toggle});assert.equal(toggle.dataset.paused,'false','Pointer focus does not change toggle action');
  tick();assert.equal(current(),2);
  prev.listeners.click();assert.equal(current(),1);assert.equal(tick,null);
  toggle.listeners.click();assert.equal(typeof tick,'function');
  dots[2].listeners.click();assert.equal(current(),2);assert.equal(toggle.dataset.paused,'true');assert.equal(tick,null);
  toggle.listeners.click();assert.equal(typeof tick,'function');
  mediaChange({matches:true});assert.equal(tick,null);assert.equal(toggle.dataset.paused,'true');
  mediaChange({matches:false});assert.equal(tick,null);assert.ok(labels>=5);
  for(let i=0;i<slides.length;i++)assert.equal(slides[i].attrs['aria-hidden'],String(i!==2));
};
  exercise(globals=>vm.runInNewContext(source.slice(start,end),globals),assert);
  const markup=read('index.php');
  const inactive=(markup.match(/<div class="carousel-slide" aria-hidden="true">/g)||[]).length;
  assert.equal(inactive,15);
  assert.match(markup,/<div class="carousel-slide active" aria-hidden="false">/);
  const dots=[...markup.matchAll(/class="carousel-dot(?: active)?"[^>]*data-index="(\d+)"/g)].map(m=>Number(m[1]));
  assert.deepEqual(dots,Array.from({length:inactive+1},(_,i)=>i));
});


test('opgeslagen aanmelding probeert alleen de oorspronkelijke e-mail opnieuw',async()=>{
  const vm=require('node:vm');
  const source=read('aanmelden-page.js');
  const start=source.indexOf('  let aanmeldingBezig = false;');
  const end=source.indexOf('  // ===== FAQ',start);
  assert.ok(start>=0&&end>start);
  const values={voornaam:'Test',achternaam:'Test',geboortedatum:'01 / 01 / 2000',straat:'Teststraat',huisnummer:'1',postcode:'1234 AB',stad:'Teststad',email:'test@example.invalid',mobiel:'',landcode:'+31'};
  const ids=['website','submit-btn','email-warning','mobiel-warning','contact-warning','akkoord-warning','form-error','form-success','mobiel-combined','akkoord-reglement','akkoord-betaling','geboortedatum-kalenderknop','geboortedatum-kalender',...Object.keys(values)];
  const elements=Object.fromEntries(ids.map(id=>[id,{value:values[id]||'',disabled:false,checked:true,style:{},setAttribute(){},focus(){},scrollIntoView(){}}]));
  const span={setAttribute(){},textContent:''},link={};
  elements['form-error'].querySelector=()=>span;
  elements['form-success'].querySelector=()=>link;
  const controls=[...Object.keys(values), 'akkoord-reglement','akkoord-betaling','geboortedatum-kalenderknop','geboortedatum-kalender'].map(id=>elements[id]);
  // Een eerder uitgeschakeld veld moet bij een lokale fout uitgeschakeld blijven.
  elements['geboortedatum-kalender'].disabled=true;
  let submit;
  const form={action:'https://formspree.io/f/fixture',addEventListener(name,fn){submit=fn;},querySelectorAll(){return controls;}};
  class FormData {
    constructor(){this.data={voornaam:elements.voornaam.value,email:elements.email.value};}
    set(key,value){this.data[key]=value;}
  }
  const q={jaar:2026,totaal:125};
  let mode='local-fail',redirected='',payment=null;
  const calls=[];
  const fetch=async(url,{body})=>{
    if(url==='aanmelden-ontvangst.php'){
      calls.push({type:'local',name:body.data.voornaam});
      assert.ok(elements.voornaam.disabled,'Persoonsgegevens geblokkeerd tijdens verzending');
      return {ok:mode!=='local-fail',json:async()=>mode==='local-fail'?{ok:false}:{ok:true,contributie:q}};
    }
    calls.push({type:'mail',name:body.data.voornaam,total:body.data.totaal});
    return {ok:mode==='success'};
  };
  const ctx={document:{getElementById:id=>elements[id]},form,FormData,fetch,verplichteVelden:Object.keys(values).slice(0,7),
    setFieldError(){},setInputError(){},synchroniseerGeboortedatum:()=>true,
    i18n:{nl:{'form.sending':'Verzenden','form.submit':'Aanmelden','form.retry':'E-mail opnieuw verzenden','form.sent':'Verzonden','warn.error':'Opslaan mislukt','warn.mail_unconfirmed':'Opgeslagen'}},currentLang:'nl',
    formspreeGegevens:(form,q,data)=>{data.set('totaal',q.totaal);return data;},
    window:{RC045PaymentConfirmation:{clear(){payment=null;},save(value){payment=value;}},location:{replace(url){redirected=url;}}}};
  vm.runInNewContext(source.slice(start,end),ctx);
  const send=()=>submit({preventDefault(){}});
  await send();
  assert.equal(elements.voornaam.disabled,false,'Lokale fout geeft invoer vrij');
  assert.equal(elements['geboortedatum-kalender'].disabled,true,'Bestaande disabled-status behouden');
  mode='mail-fail';
  await send();
  assert.equal(elements.voornaam.disabled,true,'Lokale opslag geslaagd: gegevens blijven vastgezet');
  assert.equal(elements['submit-btn'].disabled,false,'Mailretry blijft mogelijk');
  assert.equal(payment,null);
  // Zelfs een programmatische wijziging mag de oorspronkelijke mail niet aanpassen.
  elements.voornaam.value='Gewijzigd';
  elements.email.value='ongeldig';
  mode='success';
  await Promise.all([send(),send()]);
  assert.deepEqual(calls.map(c=>c.type),['local','local','mail','mail'],'Geen tweede lokale opslag na bevestiging');
  assert.equal(calls[3].name,'Test');
  assert.equal(calls[3].total,125);
  assert.equal(payment.totaal,125);
  assert.equal(redirected,'bedankt.html?lang=nl');
  await send();
  assert.equal(calls.length,4,'Geen verzending na succes');
});


test('fotoboek behoudt servermarkup bij start en bij dezelfde taal',()=>{
  const vm=require('node:vm');
  const source=read('fotoboek-page.js');
  const translations=Object.fromEntries(['nl','en','de'].map(lang=>[lang,{'content.missing':'Missing '+lang}]));
  for(const initial of ['nl','en','de'])for(const detail of [true,false]){
    let replacements=0,prepends=0,subtitleRequests=0;
    const views=Object.fromEntries(['nl','en','de'].map(lang=>[lang,detail?{title:'Title '+lang,desc:'Description '+lang,photos:'Photos '+lang}:{grid:'Grid '+lang}]));
    const grid={set innerHTML(value){replacements++;this.html=value;},prepend(){prepends++;}};
    const nodes={'rc045-i18n-data':{textContent:JSON.stringify(translations)},'rc045-album-views':{textContent:JSON.stringify(views)},'rc045-album-missing':{textContent:JSON.stringify(!detail)},'footer-year':{},'album-hero-title':{},'album-detail-beschrijving':{},'photo-grid':grid,'album-grid':grid,'ft-hero-sub':detail?null:{}};
    const document={documentElement:{lang:initial},getElementById:id=>nodes[id],querySelectorAll:()=>[],createElement:()=>({})};
    const ctx={document,getInitialLang:()=>initial,rc045UpdateLanguageMenu(){},updateInternalLinks(){},renderSponsorCta(){},renderNavFooterTeksten(){},localStorage:{setItem(){}},window:{location:{href:'https://rc045.nl/fotoboek.html'}},URL,history:{replaceState(){}},fetch:()=>{subtitleRequests++;return {then(){return this;},catch(){return this;}};}};
    const setLanguage=vm.runInNewContext(source+'\n;setLang;',ctx);
    assert.equal(replacements,0,'Servermarkup behouden bij eerste '+initial+'-weergave');
    assert.equal(subtitleRequests,detail?0:1,'CMS-ondertitel alleen ophalen in albumoverzicht');
    setLanguage(initial);
    assert.equal(replacements,0,'Dezelfde taal vervangt geen bestaande media');
    const next=initial==='en'?'de':'en';
    setLanguage(next);
    assert.equal(replacements,1,'Werkelijke taalwisseling rendert precies eenmaal');
    assert.equal(grid.html,detail?'Photos '+next:'Grid '+next);
    assert.equal(prepends,detail?0:1,'Ontbrekend-albummelding behouden');
    setLanguage(next);
    assert.equal(replacements,1);
    setLanguage(initial);
    assert.equal(replacements,2,'Terugwisselen blijft mogelijk');
  }
});
