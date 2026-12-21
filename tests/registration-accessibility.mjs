// Chromium CDP: registratieformulier op iPhone en toetsenbordtoegankelijke FAQ.
import assert from 'node:assert/strict';

const delay=ms=>new Promise(r=>setTimeout(r,ms));
let target;
for(let i=0;i<120;i++){
  try{
    const res=await fetch('http://127.0.0.1:9222/json');
    if(res.ok){target=(await res.json()).find(v=>v.type==='page');if(target?.webSocketDebuggerUrl)break;}
  }catch{}
  await delay(250);
}
assert.ok(target?.webSocketDebuggerUrl,'Chrome debugendpoint niet bereikbaar');
const ws=new WebSocket(target.webSocketDebuggerUrl);
await new Promise((resolve,reject)=>{
  ws.addEventListener('open',resolve,{once:true});
  ws.addEventListener('error',reject,{once:true});
});
let id=0;
const pending=new Map();
ws.addEventListener('message',e=>{
  const msg=JSON.parse(e.data),job=pending.get(msg.id);
  if(!job)return;
  pending.delete(msg.id);
  msg.error?job.reject(msg.error):job.resolve(msg.result);
});
const cmd=(method,params={})=>new Promise((resolve,reject)=>{
  const k=++id;pending.set(k,{resolve,reject});ws.send(JSON.stringify({id:k,method,params}));
});
const evaluate=async expression=>{
  const res=await cmd('Runtime.evaluate',{expression,returnByValue:true,awaitPromise:true});
  if(res.exceptionDetails)throw Error(res.exceptionDetails.exception?.description || res.exceptionDetails.text);
  return res.result?.value;
};
const viewport=async width=>{
  await cmd('Emulation.setDeviceMetricsOverride',{width,height:800,deviceScaleFactor:1,mobile:false});
  await delay(70);
};
function faqState(){
  const buttons=[...document.querySelectorAll('#faq-items button.faq-question')];
  return buttons.map(b=>{
    const a=document.getElementById(b.getAttribute('aria-controls'));
    const bs=getComputedStyle(b),as=getComputedStyle(a);
    return {tag:b.tagName,type:b.type,question:b.textContent,aria:b.getAttribute('aria-expanded'),
      controls:b.getAttribute('aria-controls'),answerId:a?.id,hidden:a?.hidden,
      display:as.display,fullHeight:a?.scrollHeight,shownHeight:a?.clientHeight,
      outline:bs.outlineStyle,focused:document.activeElement===b};
  });
}
const faq=()=>evaluate('('+faqState.toString()+')()');
async function press(key,code,windowsVirtualKeyCode){
  // CDP laat bij Enter/spatie de karaktergebeurtenis afzonderlijk
  // doorlopen; een losse keyDown is niet altijd een volledige toetsaanslag.
  if (key === 'Enter' || key === ' ') {
    const text = key === 'Enter' ? '\r' : ' ';
    await cmd('Input.dispatchKeyEvent',{type:'rawKeyDown',key,code,windowsVirtualKeyCode});
    await cmd('Input.dispatchKeyEvent',{type:'char',key,code,windowsVirtualKeyCode,text,unmodifiedText:text});
    await cmd('Input.dispatchKeyEvent',{type:'keyUp',key,code,windowsVirtualKeyCode});
  } else {
    await cmd('Input.dispatchKeyEvent',{type:'keyDown',key,code,windowsVirtualKeyCode});
    await cmd('Input.dispatchKeyEvent',{type:'keyUp',key,code,windowsVirtualKeyCode});
  }
  await delay(70);
}
try{
  await cmd('Page.enable');
  await cmd('Runtime.enable');
  // De voorgaande browsertest kan Duits in localStorage achterlaten.
  // Kies de taal expliciet voor de Nederlandse controles.
  await cmd('Page.navigate',{url:'http://127.0.0.1:8123/aanmelden.php?lang=nl'});
  let ready=false;
  for(let i=0;i<100;i++){
    await delay(150);
    ready=await evaluate("document.readyState==='complete' && document.querySelectorAll('#faq-items button.faq-question').length===3 && !!document.querySelector('.nav-tools')");
    if(ready)break;
  }
  assert.ok(ready,'Aanmeldpagina en drie FAQ-testitems niet correct geladen');
  assert.equal(await evaluate('document.documentElement.lang'),'nl','Nederlandse testtaal expliciet geladen');
  const intro = await evaluate("(()=>{const el=document.getElementById('am-contrib-placeholder');const cs=getComputedStyle(el);return {tekst:document.getElementById('contributie-card').innerText.trim(),font:cs.fontFamily,weight:cs.fontWeight,size:cs.fontSize,oldTitle:!!document.getElementById('am-contrib-title')}})()");
  assert.equal(intro.tekst,'Vul je geboortedatum in om de contributie te berekenen.');
  assert.match(intro.font,/Poppins/);
  assert.equal(intro.weight,'700');
  assert.equal(intro.size,'16px');
  assert.equal(intro.oldTitle,false);
  const bericht = await evaluate("(()=>{const q={jaar:2026,jeugd:true,contributie:0,inschrijfgeld:10,totaal:68,volgend_jaar:2027,volgend_jeugd:true,volgend_bedrag:58,volgend_nu_te_betalen:true};return Object.fromEntries(formspreeGegevens(document.getElementById('aanmeld-form'),q))})()");
  assert.ok(await evaluate("document.querySelector('[data-i18n=\"form.agree2b\"]').textContent.includes('contributie RC045 '+tarieven.betaaljaren)"),'Aanmeldformulier juiste betaaljaren');
  assert.equal(bericht.contributiejaren,'2026 en 2027');
  assert.equal(bericht.contributiejaar,'2026');
  assert.equal(bericht.contributie,'0.00');
  assert.equal(bericht.totaalbedrag,'68.00');
  assert.equal(bericht.volgend_jaar,'2027');
  assert.equal(bericht.volgend_bedrag,'58.00');
  assert.equal(bericht.volgend_nu_te_betalen,'Ja');
  assert.ok(bericht.contributiebedrag.includes('2026') && bericht.contributiebedrag.includes('2027') && bericht.contributiebedrag.includes('58'));
  assert.equal(await evaluate("document.getElementById('geboortedatum').placeholder"),'dd / mm / jjjj');
  assert.equal(await evaluate("document.getElementById('geboortedatum').type"),'text');
  const datumTest = async (value) => evaluate("(()=>{const f=document.getElementById('geboortedatum');f.value="+JSON.stringify(value)+";f.dispatchEvent(new Event('input',{bubbles:true}));return {iso:new FormData(document.getElementById('aanmeld-form')).get('geboortedatum'),contributie:document.querySelector('.contributie-bedrag')?.textContent||null}})()");
  assert.equal(await evaluate("document.getElementById('am-contrib-placeholder').hidden"),false,'Instructie zichtbaar zonder geboortedatum');
  assert.equal((await datumTest('31 / 12 / 2000')).iso,'2000-12-31');
  assert.equal(await evaluate("getComputedStyle(document.getElementById('am-contrib-placeholder')).display"),'none','Instructie verdwijnt na geldige datum');
  assert.ok((await datumTest('29022000')).contributie,'Geldige schrikkeldatum berekent contributie');
  assert.equal((await datumTest('29/02/2001')).iso,'');
  assert.equal(await evaluate("document.getElementById('am-contrib-placeholder').hidden"),false,'Instructie keert terug bij ongeldige datum');
  assert.equal((await datumTest('31/04/2000')).contributie,null);
  assert.equal((await datumTest('01/01/9999')).iso,'');
  assert.equal((await datumTest('1-2-2000')).iso,'2000-02-01');
  assert.equal(await evaluate("(()=>{const f=document.getElementById('geboortedatum');f.dispatchEvent(new Event('blur'));return f.value})()"),'01 / 02 / 2000');
  assert.equal(await evaluate("(()=>{const k=document.getElementById('geboortedatum-kalender');k.value='2000-03-04';k.dispatchEvent(new Event('change'));return document.getElementById('geboortedatum').value})()"),'04 / 03 / 2000');
  const columns = await evaluate("(()=>{const cols=[...document.querySelectorAll('.contributie-jaar')];return {widths:cols.map(c=>c.getBoundingClientRect().width),total:document.querySelector('.contributie-totaal')?.textContent}})()");
  assert.equal(columns.widths.length,2,'Twee jaarblokken');
  assert.ok(Math.abs(columns.widths[0]-columns.widths[1])<=1,'Gelijke breedte');
  assert.ok(columns.total,'Totaal verschuldigd zichtbaar');
  const jaren = await evaluate("(()=>({jaar:tarieven.jaar,koppen:[...document.querySelectorAll('.contributie-jaar h4')].map(e=>e.textContent)}))()");
  assert.ok(jaren.koppen[0].includes(String(jaren.jaar)) && jaren.koppen[1].includes(String(jaren.jaar+1)),'Beide jaarkoppen behouden');
  // Keep the summary populated at narrow widths; compare shared row baselines.
  for (const width of [320,375,768,1000]) {
    await viewport(width);
    const layout = await evaluate("(()=>{const cols=[...document.querySelectorAll('.contributie-jaar')];return {rows:cols.map(c=>['h4','.contributie-sub','.contributie-breakdown'].map(s=>c.querySelector(s).getBoundingClientRect().top)),widths:cols.map(c=>c.getBoundingClientRect().width),page:document.documentElement.scrollWidth,client:document.documentElement.clientWidth}})()");
    assert.ok(Math.abs(layout.widths[0]-layout.widths[1])<=1,'Gelijke kolommen bij '+width);
    assert.ok(layout.rows[0].every((y,i)=>Math.abs(y-layout.rows[1][i])<=1),'Uitgelijnde jaarregels bij '+width);
    assert.ok(layout.page<=layout.client+1,'Geen horizontale overflow in contributieblok bij '+width);
  }
  await datumTest('');
  assert.equal(await evaluate("document.getElementById('am-contrib-placeholder').hidden"),false,'Instructie keert terug bij gewiste datum');
  function formMetrics(){
    const fields=[...document.querySelectorAll('.form-group input:not([type="hidden"]):not([type="checkbox"]),.form-group select')];
    return {width:innerWidth,fonts:fields.map(el=>({id:el.id,font:getComputedStyle(el).fontSize})),
      page:document.documentElement.scrollWidth,client:document.documentElement.clientWidth};
  }
  for(const width of [320,375,390,600,768,900,1000]){
    await viewport(width);
    const data=await evaluate('('+formMetrics.toString()+')()');
    assert.ok(data.fonts.length>=10,'Niet alle invoervelden aangetroffen');
    assert.ok(data.fonts.every(el=>Number.parseFloat(el.font)>=16),
      'Mogelijke Safari-focuszoom bij '+width+': '+JSON.stringify(data.fonts));
    assert.ok(data.page<=data.client+1,'Horizontale overflow bij '+width+': '+JSON.stringify(data));
  }
  await viewport(1100);
  await cmd('Emulation.setTouchEmulationEnabled',{enabled:true,maxTouchPoints:1});
  await delay(100);
  const coarse=await evaluate("({coarse:matchMedia('(pointer: coarse)').matches,fontsize:getComputedStyle(document.querySelector('#voornaam')).fontSize})");
  assert.ok(coarse.coarse,'Touch-emulatie activeerde pointer: coarse niet');
  assert.ok(Number.parseFloat(coarse.fontsize)>=16,'Touch 1100px gebruikte te kleine tekst');
  await cmd('Emulation.setTouchEmulationEnabled',{enabled:false});
  await viewport(375);

  let items=await faq();
  assert.equal(items.length,3);
  for(const i of items){
    assert.equal(i.tag,'BUTTON');
    assert.equal(i.type,'button');
    assert.equal(i.aria,'false');
    assert.equal(i.hidden,true);
    assert.equal(i.display,'none');
    assert.equal(i.controls,i.answerId);
  }
  await evaluate("document.querySelector('#faq-items button.faq-question').focus()");
  assert.ok((await faq())[0].focused,'FAQ niet focusbaar');
  // Gebruik echte Tab-navigatie: focus-visible wordt pas na toetsenbordfocus
  // verwacht, niet bij een programmatische .focus() na muis/touch-emulatie.
  await press('Tab','Tab',9);
  assert.ok((await faq())[1].focused,'Tab bereikt volgende FAQ-vraag niet');
  await cmd('Input.dispatchKeyEvent',{type:'keyDown',key:'Tab',code:'Tab',windowsVirtualKeyCode:9,modifiers:8});
  await cmd('Input.dispatchKeyEvent',{type:'keyUp',key:'Tab',code:'Tab',windowsVirtualKeyCode:9,modifiers:8});
  await delay(70);
  assert.ok((await faq())[0].focused,'Shift+Tab keert niet terug naar eerste vraag');
  assert.equal((await faq())[0].outline,'solid','Focusrand ontbreekt bij toetsenbordnavigatie');

  await press('Enter','Enter',13);
  items=await faq();
  assert.equal(items[0].aria,'true','Enter opent niet');
  assert.equal(items[0].hidden,false,'Antwoord verborgen na Enter');
  await press(' ','Space',32);
  items=await faq();
  assert.equal(items[0].aria,'false','Spatie sluit niet');
  assert.equal(items[0].hidden,true);

  await evaluate("document.querySelectorAll('#faq-items button.faq-question')[1].click()");
  items=await faq();
  assert.equal(items[1].hidden,false);
  assert.ok(items[1].fullHeight>600,'FAQ-fixture mist lang antwoord');
  assert.ok(items[1].shownHeight>=items[1].fullHeight,'Lang antwoord wordt afgekapt');

  for(const lang of ['en','de','nl']){
    await evaluate("setLang("+JSON.stringify(lang)+")");
    const instruction=await evaluate("document.getElementById('contributie-card').innerText.trim()");
    assert.equal(instruction,({nl:'Vul je geboortedatum in om de contributie te berekenen.',en:'Enter your date of birth to calculate the membership fee.',de:'Gib dein Geburtsdatum ein, um den Mitgliedsbeitrag zu berechnen.'})[lang],'Enige contributie-instructie in '+lang);
    items=await faq();
    assert.equal(items.length,3);
    assert.equal(items[1].aria,'true','Open FAQ-status verloren bij '+lang);
    assert.equal(items[1].hidden,false,'Open antwoord verdwijnt bij '+lang);
    assert.equal(items[0].question,({nl:'Hoe werkt het?',en:'How does it work?',de:'Wie funktioniert es?'})[lang]);
    assert.equal(items[2].question,'Vraag zonder vertaling?','NL-terugval ontbreekt in '+lang);
  }
  const safe=await evaluate("({form:!!document.querySelector('#faq-items button.faq-question').closest('form'),script:!!document.querySelector('#faq-items script')})");
  assert.equal(safe.form,false);
  assert.equal(safe.script,false);
  // Test de echte submit-handler, maar onderschep alle POST-verzoeken.
  const adult={jaar:2026,jeugd:false,contributie:0,inschrijfgeld:10,volgend_jaar:2027,volgend_jeugd:false,volgend_bedrag:115,volgend_nu_te_betalen:true,totaal:125};
  const {jeugd,volgend_jeugd,...payment}=adult;
  assert.equal(await evaluate("!!document.getElementById('bedankt-modal')"),false);
  await evaluate(`(()=>{
    const realFetch=window.fetch.bind(window);
    window.testSubmission={mode:'local-fail',local:0,mail:0};
    window.fetch=async (input,options={})=>{
      if ((options.method||'GET').toUpperCase()!=='POST') return realFetch(input,options);
      const state=window.testSubmission;
      if(String(input).endsWith('aanmelden-ontvangst.php')){
        state.local++;
        sessionStorage.setItem('rc045_test_submit_counts',JSON.stringify({local:state.local,mail:state.mail}));
        const ok=state.mode!=='local-fail';
        if(state.mode==='mail-fail')document.getElementById('voornaam').value='Gewijzigd';
        return new Response(JSON.stringify(ok?{ok:true,contributie:${JSON.stringify(adult)}}:{ok:false}),{status:ok?200:503});
      }
      if(String(input).startsWith('https://formspree.io/')){
        state.mail++;
        sessionStorage.setItem('rc045_test_submit_counts',JSON.stringify({local:state.local,mail:state.mail}));
        const payload=Object.fromEntries(options.body);
        if(payload.totaalbedrag!=='125.00'||payload.volgend_jaar!=='2027') throw Error('Onjuist Formspree-bedrag');
        if(payload.voornaam!=='Test'){state.payloadMismatch=true;throw Error('Formspree-persoonsgegevens wijken af van lokale inzending');}
        const ok=state.mode==='success';
        return new Response('{}',{status:ok?200:500});
      }
      throw Error('Onverwacht POST-verzoek');
    };
    for(const [id,value] of Object.entries({voornaam:'Test',achternaam:'Test',geboortedatum:'01 / 01 / 2000',straat:'Teststraat',huisnummer:'1',postcode:'1234 AB',stad:'Teststad',email:'test@example.invalid'})) document.getElementById(id).value=value;
    document.getElementById('akkoord-reglement').checked=true;
    document.getElementById('akkoord-betaling').checked=true;
    document.getElementById('aanmeld-form').dispatchEvent(new Event('submit',{cancelable:true,bubbles:true}));
  })()`);
  async function waitFailure() {
    for(let i=0;i<60;i++){
      if(await evaluate("getComputedStyle(document.getElementById('form-error')).display!=='none' && !document.getElementById('submit-btn').disabled"))return;
      await delay(100);
    }
    assert.fail('Foutmelding ontbreekt of formulier blijft vergrendeld');
  }
  await waitFailure();
  assert.deepEqual(await evaluate('window.testSubmission'),{mode:'local-fail',local:1,mail:0});
  assert.equal(await evaluate("document.getElementById('voornaam').disabled"),false,'Lokale fout geeft invoer vrij');
  assert.equal(await evaluate('RC045PaymentConfirmation.read()'),null);
  await evaluate("window.testSubmission.mode='mail-fail'; document.getElementById('aanmeld-form').dispatchEvent(new Event('submit',{cancelable:true,bubbles:true}))");
  await waitFailure();
  assert.deepEqual(await evaluate('window.testSubmission'),{mode:'mail-fail',local:2,mail:1});
  assert.equal(await evaluate("document.getElementById('voornaam').value"),'Gewijzigd','Test wijzigt het formulier programmatisch tijdens lokale opslag');
  assert.ok(await evaluate("['voornaam','email','geboortedatum','geboortedatum-kalenderknop','land','akkoord-reglement'].every(id=>document.getElementById(id).disabled)"),'Na lokale opslag blijft invoer geblokkeerd');
  assert.equal(await evaluate('RC045PaymentConfirmation.read()'),null);
  for(const lang of ['en','de','nl']){
    await evaluate("setLang("+JSON.stringify(lang)+")");
    // The shared icon renderer replaces the leading emoji with an aria-hidden SVG.
    // Check both the full message and the actual rendered error icon.
    const error=await evaluate("(()=>{const el=document.querySelector('#form-error span');const icon=el.querySelector(':scope > svg.rc045-ui-icon');return {text:el.textContent.trim(),icon:icon?.getAttribute('aria-hidden'),path:icon?.querySelector('path')?.getAttribute('d'),key:el.getAttribute('data-i18n')}})()");
    const label=await evaluate("document.getElementById('submit-btn').textContent");
    assert.equal(error.text,({"nl":"Je aanmelding is opgeslagen, maar de e-mail aan het bestuur kon niet worden bevestigd. Je kunt alleen de e-mail opnieuw verzenden; mogelijk is die al ontvangen. Neem voor wijzigingen contact op via bestuur@rc045.nl.","en":"Your registration was saved, but delivery of the email to the board could not be confirmed. You can resend only the email; it may already have been received. For changes, contact bestuur@rc045.nl.","de":"Deine Anmeldung wurde gespeichert, aber der Versand der E-Mail an den Vorstand konnte nicht bestätigt werden. Du kannst nur die E-Mail erneut senden; möglicherweise wurde sie bereits empfangen. Für Änderungen wende dich an bestuur@rc045.nl."})[lang],'Gedeeltelijk geslaagde aanmelding blijft herkenbaar na taalwissel');
    assert.equal(error.key,'warn.mail_unconfirmed','Specifieke foutstatus blijft behouden');
    assert.equal(error.icon,'true','Fouticoon is decoratief voor schermlezers');
    assert.equal(error.path,'m9 9 6 6m0-6-6 6','Gedeeld fouticoon blijft zichtbaar na taalwisseling');
    assert.equal(label,({"nl":"E-mail opnieuw verzenden","en":"Resend email","de":"E-Mail erneut senden"})[lang],'Opnieuw proberen blijft vertaald');
  }
  // Laat de programmatisch gewijzigde naam staan: retry moet de opgeslagen
  // gegevens gebruiken, ook als het DOM afwijkt van de oorspronkelijke aanvraag.
  await evaluate("document.getElementById('email').value='ongeldig'");
  // Dubbele submit tijdens de verwerking mag geen tweede verzoek starten.
  await evaluate("window.testSubmission.mode='success'; const event=()=>new Event('submit',{cancelable:true,bubbles:true}); document.getElementById('aanmeld-form').dispatchEvent(event()); document.getElementById('aanmeld-form').dispatchEvent(event());");
  let betalingReady=false;
  for(let i=0;i<60;i++){
    betalingReady=await evaluate("!!document.querySelector('.bedankt-card [data-payment-total]')");
    if(betalingReady)break;
    await delay(100);
  }
  assert.ok(betalingReady,'Persoonlijke serverbedragen op bedanktpagina na navigatie');
  assert.equal(await evaluate("location.pathname"),'/bedankt.html','Succesvolle aanmelding leidt direct naar publieke bevestigingspagina');
  assert.deepEqual(await evaluate('RC045PaymentConfirmation.read()'),payment,'Uitsluitend bedragen en betaaljaren bewaren');
  assert.deepEqual(await evaluate("JSON.parse(sessionStorage.getItem('rc045_test_submit_counts'))"),{local:2,mail:2},'Dubbele submit veroorzaakt geen extra verzoek');
  assert.equal(await evaluate("document.getElementById('bd-confirmation-steps').hidden"),false);
  assert.match(await evaluate("document.querySelector('[data-payment-total]').textContent"),/125,00/);
  assert.ok(await evaluate("document.getElementById('bd-general-payment').hidden && document.getElementById('bd-iban-ref').textContent.includes('2026 / 2027')"));
  for (const lang of ['en','de','nl']) {
    await evaluate("setLang("+JSON.stringify(lang)+")");
    assert.ok(await evaluate("document.getElementById('bd-iban-ref').textContent.includes('2026 / 2027')"));
    assert.match(await evaluate("document.querySelector('[data-payment-total]').textContent"),/125[,.]00/);
  }
  // Herladen moet dezelfde specificatie tonen en mag geen tweede inzending doen.
  await cmd('Page.reload',{});
  let reloaded=false;
  for(let i=0;i<60;i++){
    await delay(100);
    reloaded=await evaluate("document.readyState==='complete' && !!document.querySelector('[data-payment-total]')");
    if(reloaded)break;
  }
  assert.ok(reloaded,'Betaalgegevens blijven beschikbaar na herladen');
  assert.deepEqual(await evaluate("JSON.parse(sessionStorage.getItem('rc045_test_submit_counts'))"),{local:2,mail:2},'Herladen veroorzaakt geen extra verzoek');
  await evaluate("sessionStorage.removeItem('rc045_test_submit_counts')");
  assert.match(await evaluate("document.querySelector('[data-payment-total]')?.textContent"),/125,00/);
  await evaluate("RC045PaymentConfirmation.clear()");
  await cmd('Page.navigate',{url:'http://127.0.0.1:8123/bedankt.php?lang=nl'});
  let generalReady=false;
  for(let i=0;i<60;i++){
    generalReady=await evaluate("document.readyState==='complete' && !!document.querySelector('.bedankt-card') && typeof RC045PaymentConfirmation!=='undefined' && !document.getElementById('bd-general-payment').hidden");
    if(generalReady)break;
    await delay(100);
  }
  assert.ok(generalReady,'Rechtstreeks bezoek zonder persoonlijke betaalgegevens');
  assert.equal(await evaluate("!!document.querySelector('[data-payment-total]')"),false);
  assert.equal(await evaluate("document.getElementById('bd-confirmation-steps').hidden"),true);
  assert.equal(await evaluate("document.getElementById('bd-title').textContent"),'Betalingsinformatie RC045');
  const youth={jaar:2027,contributie:53,inschrijfgeld:10,volgend_jaar:2028,volgend_bedrag:58,volgend_nu_te_betalen:false,totaal:63};
  assert.ok(await evaluate("RC045PaymentConfirmation.save("+JSON.stringify(youth)+")"));
  assert.equal(await evaluate("RC045PaymentConfirmation.years(RC045PaymentConfirmation.read())"),'2027');
  assert.equal(await evaluate("RC045PaymentConfirmation.save("+JSON.stringify({...youth,totaal:999})+")"),false,'Ongeldige bedragen worden geweigerd');
  assert.equal(await evaluate("RC045PaymentConfirmation.read()"),null);
  console.log('Aanmelden: invoervelden, FAQ, foutafhandeling, doorverwijzing en persoonlijke betaalgegevens GESLAAGD');
}finally{
  ws.close();
}