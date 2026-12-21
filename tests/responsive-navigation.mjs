// Echte Chromium/CDP-viewportmeting, zonder externe browserbibliotheken.
// NAV_DIAGNOSTICS_ONLY=1 verzamelt eerst de oorspronkelijke geometrie.
import assert from 'node:assert/strict';

const diagnostic = process.env.NAV_DIAGNOSTICS_ONLY === '1';
const widths = [320,360,375,390,480,600,700,701,768,820,900,960,1000,1024,1080,1100,1120,1150,1200,1201,1440];
const delay = ms => new Promise(r => setTimeout(r,ms));
let target;
for (let i=0;i<120;i++) {
  try {
    const res=await fetch('http://127.0.0.1:9222/json');
    if(res.ok){target=(await res.json()).find(x=>x.type==='page');if(target?.webSocketDebuggerUrl)break;}
  } catch {}
  await delay(250);
}
assert.ok(target?.webSocketDebuggerUrl,'Chrome niet bereikbaar (30 seconden lang geen CDP-endpoint)');
const ws=new WebSocket(target.webSocketDebuggerUrl);
await new Promise((resolve,reject)=>{ws.addEventListener('open',resolve,{once:true});ws.addEventListener('error',reject,{once:true});});
let id=0;
const pending=new Map();
ws.addEventListener('message', event=>{
  const m=JSON.parse(event.data);
  if(!m.id)return;
  const p=pending.get(m.id);if(!p)return;
  pending.delete(m.id);m.error?p.reject(m.error):p.resolve(m.result);
});
const cmd=(method,params={})=>new Promise((resolve,reject)=>{
  const k=++id;pending.set(k,{resolve,reject});ws.send(JSON.stringify({id:k,method,params}));
});
await cmd('Page.enable');
await cmd('Runtime.enable');
async function evaluate(expression){
  const x=await cmd('Runtime.evaluate',{expression,returnByValue:true,awaitPromise:true});
  if(x.exceptionDetails)throw Error(x.exceptionDetails.exception?.description || x.exceptionDetails.text);
  return x.result?.value;
}
async function viewport(width){
  await cmd('Emulation.setDeviceMetricsOverride',{width,height:900,deviceScaleFactor:1,mobile:false});
  await delay(65);
}
function browserMetrics(){
  const ids=['.nav-inner','.nav-logo','.nav-links','.nav-tools','.lang-switch','#hamburger','#nav-join'];
  const rect=el=>{
    const r=el.getBoundingClientRect(),s=getComputedStyle(el);
    return {left:Math.round(r.left*10)/10,right:Math.round(r.right*10)/10,
      top:Math.round(r.top*10)/10,bottom:Math.round(r.bottom*10)/10,
      width:Math.round(r.width*10)/10,display:s.display};
  };
  const nav=document.querySelector('#main-nav');
  const out={width:innerWidth,navScrollWidth:nav.scrollWidth,navClientWidth:nav.clientWidth,
    lang:document.documentElement.lang,theme:document.documentElement.dataset.thema};
  for(const selector of ids){
    const el=document.querySelector(selector);
    if(el)out[selector]=rect(el);
  }
  const links=document.querySelector('.nav-links');
  out.items=Array.from(links?.querySelectorAll('li')||[],el=>({
    text:el.innerText,rect:rect(el),textRect:rect(el.querySelector('a')),lineBoxes:el.querySelector('a').getClientRects().length
  }));
  out.joinGlow=getComputedStyle(document.querySelector('#nav-join')).boxShadow;
  out.open=links?.classList.contains('open')||false;
  out.expanded=document.querySelector('#hamburger')?.getAttribute('aria-expanded');
  return out;
}
const metrics=()=>evaluate('('+browserMetrics.toString()+')()');
// Gebruik voorspelbare publieke openingsgegevens zonder het echte CMS te wijzigen.
// De homepagefuncties en vertalingen blijven privé binnen hun lifecycle;
// test daarom de echte gerenderde tekst, niet interne variabelen.
const fridayFixture = await cmd('Page.addScriptToEvaluateOnNewDocument',{source:`(() => {
  const originalFetch = window.fetch.bind(window);
  window.fetch = (input, options) => {
    const url = new URL(typeof input === 'string' ? input : input.url || String(input), location.href);
    // A real weather API failure is a supported state, not an icon regression.
    // The layout/icon scenario must be independent of external network access.
    if (url.origin === 'https://api.open-meteo.com' && url.pathname === '/v1/forecast') {
      return Promise.resolve(new Response(JSON.stringify({current:{
        temperature_2m:12,weathercode:0,windspeed_10m:5,relativehumidity_2m:60
      }}),{status:200,headers:{'Content-Type':'application/json'}}));
    }
    if (url.origin === location.origin && url.pathname === '/data/contact.json') {
      return Promise.resolve(new Response(JSON.stringify({openingstijden:{
        woensdag:{van:'18:00',tot:'22:00',status:'animo_leden'},
        zaterdag:{van:'14:00',tot:'20:00',status:'leden'},
        zondag:{van:'10:00',tot:'12:00',status:'bekend_vrijdag'}
      }}),{status:200,headers:{'Content-Type':'application/json'}}));
    }
    return originalFetch(input,options);
  };
})()`});
await cmd('Page.navigate',{url:'http://127.0.0.1:8123/index.php?lang=nl'});
let loaded=false;
for(let i=0;i<70;i++){
  await delay(200);
  loaded=await evaluate(`!!document.querySelector('#nav-join') && !!document.querySelector('.nav-tools') && !!document.querySelector("link[href^='site-styles.php?v=']")?.sheet`);
  if(loaded)break;
}
assert.ok(loaded,'Lokale site of CSS niet geladen');
if (!diagnostic) {
  let fridayReady=false;
  for(let i=0;i<50;i++){
    fridayReady=await evaluate("!!document.querySelector('#info-weekend-unknown.is-visible')?.textContent.trim()");
    if(fridayReady)break;
    await delay(100);
  }
  assert.ok(fridayReady,'Vrijdagmelding niet gerenderd vanuit testgegevens');
  let weatherReady=false;
  for(let i=0;i<50;i++){
    weatherReady=await evaluate("document.getElementById('weather-temp')?.textContent==='12°C' && !!document.querySelector('#weather-icon svg.rc045-ui-icon')");
    if(weatherReady)break;
    await delay(100);
  }
  assert.ok(weatherReady,'Fictieve weermeting en SVG-icoon niet gerenderd');
}
await cmd('Page.removeScriptToEvaluateOnNewDocument',{identifier:fridayFixture.identifier});
for(const width of widths){
  await viewport(width);
  const m=await metrics();
  if (!diagnostic) {
    const prijzen = await evaluate(`(()=>{const panel=document.querySelector('#lidmaatschap .pricing-panel');const table=panel?.querySelector('.pricing-comparison');return {panels:document.querySelectorAll('#lidmaatschap .pricing-panel').length,width:panel?.clientWidth,scroll:panel?.scrollWidth,columns:table?.tHead.rows[0].cells.length,rows:table?.tBodies[0].rows.length,senior:document.querySelector('#prijs-senior')?.textContent,jeugd:document.querySelector('#prijs-jeugd')?.textContent,guest:document.querySelector('#hp-guest-btn')?.getAttribute('href'),member:document.querySelector('#hp-member-btn')?.getAttribute('href')}})()`);
    assert.equal(await evaluate("document.querySelectorAll('.info-bar-inner > .info-item').length"),2,'Alleen openingstijden en locatie in infobalk');
    assert.equal(await evaluate("document.getElementById('info-membership-value') === null"),true,'Geen contributiebedrag in infobalk');
    const info = await evaluate(`(()=>{const panel=document.querySelector('.info-bar-inner');const items=[...panel.children];return {overflow:panel.scrollWidth-panel.clientWidth,links:items.map(e=>e.getAttribute('href')),targets:items.every(e=>document.querySelector(e.getAttribute('href'))),stacked:items[1].getBoundingClientRect().top>items[0].getBoundingClientRect().top+1,days:!!document.getElementById('info-sat-value')&&!!document.getElementById('info-sun-value'),status:!!document.getElementById('status-indicator')&&!!document.getElementById('info-weekend-unknown')}})()`);
    assert.ok(info.overflow<=1,'Infobalk overflow op '+width+'px');
    assert.deepEqual(info.links,['#hp-hours-title','#locatie']);
    assert.ok(info.targets && info.days && info.status,'Dynamische openingstijden en bestemmingen behouden');
    const statusLayout = await evaluate(`(()=>{const label=document.getElementById('hp-info-hours');const status=document.getElementById('status-indicator');const cs=getComputedStyle(status);return {sameRow:label.parentElement===status.parentElement,flex:getComputedStyle(label.parentElement).display,font:cs.fontSize,labelFont:getComputedStyle(label).fontSize,border:cs.borderTopWidth,padding:cs.paddingTop,background:cs.backgroundColor,overflow:label.parentElement.scrollWidth-label.parentElement.clientWidth}})()`);
    assert.ok(statusLayout.sameRow && statusLayout.flex==='flex','Baanstatus naast het openingslabel');
    assert.equal(statusLayout.font,statusLayout.labelFont,'Status zelfde lettergrootte als openingslabel');
    assert.equal(statusLayout.border,'0px','Geen statusomlijning');
    assert.equal(statusLayout.padding,'0px','Geen pilpadding');
    assert.equal(statusLayout.background,'rgba(0, 0, 0, 0)','Geen statusachtergrond');
    assert.ok(statusLayout.overflow<=1,'Statuskop past bij '+width+'px');
    const lowerStatus = await evaluate(`(()=>{const label=document.getElementById('hp-hours-title');const status=document.querySelector('.opening-hours [data-baanstatus]');const upper=document.getElementById('status-indicator');const c=getComputedStyle(status),u=getComputedStyle(upper);return {sameRow:label.parentElement===status.parentElement,flex:getComputedStyle(label.parentElement).display,font:c.fontSize,border:c.borderTopWidth,padding:c.paddingTop,background:c.backgroundColor,dot:getComputedStyle(status,'::before').width,color:c.color===u.color,text:status.textContent===upper.textContent,overflow:label.parentElement.scrollWidth-label.parentElement.clientWidth}})()`);
    assert.ok(lowerStatus.sameRow && lowerStatus.flex==='flex','Ook onderste baanstatus naast de titel');
    assert.equal(lowerStatus.font,statusLayout.font,'Beide statussen dezelfde lettergrootte');
    assert.equal(lowerStatus.border,'0px');
    assert.equal(lowerStatus.padding,'0px');
    assert.equal(lowerStatus.background,'rgba(0, 0, 0, 0)');
    assert.equal(lowerStatus.dot,'5px');
    assert.equal(await evaluate("getComputedStyle(document.querySelector('.opening-hours .info-hours-heading')).alignItems"),'center');
    assert.equal(await evaluate("getComputedStyle(document.querySelector('.opening-hours [data-baanstatus]')).alignItems"),'center');
    assert.ok(await evaluate("document.querySelector('.hours-intro-note').nextElementSibling.id==='hours-weekend-unknown' && document.getElementById('info-hours-note').nextElementSibling.id==='info-weekend-unknown' && document.getElementById('hours-sun-closed').hidden && document.querySelector('#hours-sun-row').classList.contains('is-onbekend') && document.querySelector('#hours-sat-row').classList.contains('is-leden') && document.getElementById('hours-weekend-unknown').classList.contains('is-visible')"),'Vrijdagmelding boven de tabel bij één onbekende weekenddag');
    assert.equal(await evaluate("document.getElementById('hours-wed-closed').textContent"),'Woensdag alleen bij voldoende animo en alleen voor leden');
    assert.ok(lowerStatus.color && lowerStatus.text && lowerStatus.overflow<=1,'Beide statussen consistent bij '+width+'px');
    assert.equal(await evaluate("document.getElementById('info-weekend-unknown').textContent.trim()"),"Vrijdag voor 20.00 uur maken we de actuele openingstijden voor het weekend bekend.",'Actuele vrijdagmelding in de DOM');
    const fridayStyle = await evaluate(`(()=>{const el=document.getElementById('info-weekend-unknown');const single=document.createElement('span');single.className='info-closed-note is-onbekend';el.parentElement.appendChild(single);const styles=[el,single].map(e=>{const c=getComputedStyle(e);return {border:c.borderTopWidth,padding:c.paddingTop,font:c.fontSize,weight:c.fontWeight,background:c.backgroundColor}});single.remove();return styles})()`);
    for(const style of fridayStyle) {
      assert.equal(style.border,'0px','Vrijdagmelding zonder omlijning');
      assert.equal(style.padding,'0px','Vrijdagmelding zonder badgepadding');
      assert.equal(style.font,'11px','Subtiele vrijdagmelding');
      assert.equal(style.weight,'400','Normale letterdikte');
      assert.equal(style.background,'rgba(0, 0, 0, 0)','Geen gekleurde achtergrond');
    }
    const badgeStyles = await evaluate(`(()=>{const root=document.documentElement;const old=root.getAttribute('data-thema');const wrap=document.createElement('div');wrap.style.cssText='position:absolute;visibility:hidden;max-width:100%;';document.body.appendChild(wrap);const results=[];for(const theme of ['licht','donker']){root.setAttribute('data-thema',theme);for(const [state,bgToken,colorToken] of [['is-leden','--teal-light','--teal-dark'],['is-animo','--gold-light','--gold-text'],['','--hours-closed-bg','--hours-closed-text']]){const e=document.createElement('span');e.className='info-closed-note '+state;e.textContent='Status';wrap.appendChild(e);const ref=document.createElement('span');ref.style.backgroundColor='var('+bgToken+')';ref.style.color='var('+colorToken+')';wrap.appendChild(ref);const c=getComputedStyle(e),r=getComputedStyle(ref);results.push({theme,state,bg:c.backgroundColor===r.backgroundColor,color:c.color===r.color,padding:c.paddingTop,radius:c.borderTopLeftRadius,font:c.fontSize,border:c.borderTopWidth});e.remove();ref.remove();}}wrap.remove();if(old===null)root.removeAttribute('data-thema');else root.setAttribute('data-thema',old);return results;})()`);
    for(const style of badgeStyles){
      assert.ok(style.bg && style.color,'Zacht statuslabel in '+style.theme+' '+style.state);
      assert.equal(style.padding,'2px');
      assert.equal(style.radius,'5px');
      assert.equal(style.font,'11px');
      assert.equal(style.border,'1px');
    }
    const hoursType = await evaluate(`(()=>{const q=s=>document.querySelector(s);const fields=['#info-sat-value .hours-day','#hours-sat-row .hours-day','#info-sat-value .info-time','#hours-sat-time','#info-hours-note','.hours-intro-note','#info-weekend-unknown','#hours-weekend-unknown'];return {styles:fields.map(s=>{const el=q(s),c=getComputedStyle(el);return {font:c.fontFamily,size:c.fontSize,weight:c.fontWeight,line:c.lineHeight,align:c.textAlign,numerals:c.fontVariantNumeric}}),rightEdges:['#info-sat-value .info-time','#info-sun-value .info-time','#hours-sat-time','#hours-sun-time'].map(s=>q(s).getBoundingClientRect().right),overflow:['.info-days','.hours-table'].map(s=>q(s).scrollWidth-q(s).clientWidth)}})()`);
    for(const [a,b] of [[0,1],[2,3],[4,5],[6,7]]) assert.deepEqual(hoursType.styles[a],hoursType.styles[b],'Gelijke typografie per informatietype '+width+'px');
    assert.match(hoursType.styles[0].font,/Inter/);
    assert.equal(hoursType.styles[0].size,'14px');
    assert.equal(hoursType.styles[2].align,'right');
    assert.equal(hoursType.styles[2].numerals,'tabular-nums');
    assert.ok(Math.abs(hoursType.rightEdges[0]-hoursType.rightEdges[1])<=1 && Math.abs(hoursType.rightEdges[2]-hoursType.rightEdges[3])<=1,'Tijden rechts uitgelijnd bij '+width+'px');
    assert.ok(hoursType.overflow.every(n=>n<=1),'Geen overflow in openingstijden '+width+'px');
    const leaders=await evaluate(`(()=>['#info-sat-value','#info-sun-value','#hours-wed-row','#hours-sat-row','#hours-sun-row'].map(selector=>{const row=document.querySelector(selector),cell=row.querySelector('.hours-day-cell'),time=row.querySelector('.info-time,.hours-time'),leader=getComputedStyle(cell,'::after');return {style:leader.borderTopStyle,thickness:leader.borderTopWidth,opacity:leader.opacity,ordered:cell.getBoundingClientRect().right<=time.getBoundingClientRect().left+1}}))()`);
    for(const leader of leaders){
      assert.deepEqual(leader,{style:'dotted',thickness:'1px',opacity:'0.4',ordered:true},'Subtiele verbindingslijn zonder overlap '+width+'px');
    }
    assert.equal(info.stacked,width<=900,'Infobalk responsive bij '+width+'px');
    assert.ok(await evaluate("!!document.querySelector('#status-indicator[role=status]') && !!document.querySelector('.feature-card-icon svg.rc045-ui-icon') && !!document.querySelector('#weather-icon svg.rc045-ui-icon')"),'Baanstatus en SVG-interface-iconen zichtbaar');
    assert.equal(await evaluate("document.querySelectorAll('#lidmaatschap .section-header .section-label, #nieuws .section-header .section-label').length"),0,'Geen dubbele sectielabels bij nieuws en lidmaatschap');
    assert.equal(await evaluate("document.getElementById('hp-nieuws-title').textContent.trim()"),'Nieuws','Vaste nieuwskop');
    assert.equal(await evaluate("document.getElementById('hp-agenda-title').textContent.trim()"),'Agenda','Vaste agendakop');
    assert.equal(await evaluate("document.getElementById('hp-rules-title').textContent.trim()"),'Reglement','Vaste reglementkop');
    assert.equal(await evaluate("document.querySelectorAll('#hp-agenda-label, #hp-rules-label, #hp-loc-label').length"),0,'Geen dubbele labels bij agenda, reglement en locatie');
    assert.ok(await evaluate("!!document.getElementById('hp-loc-title')"),'Locatiehoofdkop behouden');
    assert.equal(prijzen.panels,1,'Prijzen horen in één paneel');
    assert.equal(prijzen.columns,2,'Twee vergelijkbare tariefkolommen');
    assert.equal(prijzen.rows,3,'Beide leeftijdsgroepen en extra kosten');
    assert.ok(prijzen.scroll<=prijzen.width+1,'Prijzenpaneel loopt buiten beeld bij '+width);
    assert.ok(prijzen.guest?.includes('#contact') && prijzen.member?.includes('aanmelden.html'),'Acties behouden');
    assert.ok(prijzen.senior?.startsWith('€') && prijzen.jeugd?.startsWith('€'),'Dynamische tarieven zichtbaar');
    const prijsLabels = await evaluate(`(()=>({header:[...document.querySelectorAll('.pricing-comparison thead .pricing-unit')].map(e=>e.textContent.trim()),units:[...document.querySelectorAll('.pricing-price-unit')].map(e=>e.textContent.trim()),adult:document.querySelector('#hp-member-senior').textContent,guest:document.querySelector('#hp-guest-btn').textContent,member:document.querySelector('#hp-member-btn').textContent}))()`);
    assert.equal(prijsLabels.header.length,0,'Geen los jaartal in de prijskoppen');
    assert.equal(await evaluate("document.querySelectorAll('.pricing-comparison thead .pricing-eyebrow, #hp-guest-tag, #hp-member-tag').length"),0,'Geen dubbele labels in de prijskoppen');
    assert.equal(await evaluate("document.querySelectorAll('.pricing-comparison thead h3').length"),2,'Beide hoofdkoppen behouden');
    assert.deepEqual(prijsLabels.units,['per jaar','per jaar']);
    assert.equal(prijsLabels.adult,'Lid (16+)');
    assert.equal(prijsLabels.guest,'Stuur ons een berichtje');
    assert.equal(prijsLabels.member,'Lid worden!');
  }
  const desktop=m['.nav-links'].display!=='none';
  const logo=m['.nav-logo'],links=m['.nav-links'],tools=m['.nav-tools'],hamb=m['#hamburger'],inner=m['.nav-inner'];
  const between=desktop?links.left-logo.right:tools.left-logo.right;
  const after=desktop?tools.left-links.right:hamb.left-tools.right;
  const overlap=between< -0.5||after< -0.5;
  const compressed=desktop&&m.items.some(i=>i.rect.width+0.5<i.textRect.width||i.lineBoxes>1);
  const broken=overlap||compressed||m.navScrollWidth>m.navClientWidth+1;
  console.log(JSON.stringify({width,desktop,between:+between.toFixed(1),after:+after.toFixed(1),innerWidth:inner.width,
    logoRight:logo.right,toolsLeft:tools.left,menuWidth:links.width,navScroll:m.navScrollWidth,navClient:m.navClientWidth,broken}));
  if(!diagnostic){
    assert.equal(broken,false,'Overlap/overflow op '+width+'px');
    assert.equal(desktop,width>1200,'Onjuist breakpoint op '+width+'px');
    if(!desktop)assert.ok(after<=16,'Taal/thema en menuknop staan te ver uiteen: '+width+'px');
    assert.ok(m.joinGlow!=='none','Lid worden glow ontbreekt bij '+width+'px');
  }
}
if(!diagnostic){
  for (const width of [320, 390, 700, 701, 1440]) {
    await viewport(width);
    await evaluate("document.getElementById('lidmaatschap').scrollIntoView({block:'start',behavior:'instant'})");
    await delay(800);
    const anchor = await evaluate("(()=>({gap:document.getElementById('hp-pricing-title').getBoundingClientRect().top-document.getElementById('main-nav').getBoundingClientRect().bottom,hashTarget:document.querySelector('#lidmaatschap')!==null}))()");
    assert.ok(anchor.hashTarget && anchor.gap>=12 && anchor.gap<=45,'Anchorpositie lidmaatschap bij '+width+'px: '+JSON.stringify(anchor));
  }
  for (const width of [390,1440]) {
    await viewport(width);
    for(const id of ['baan','activiteiten','locatie','contact']){
      await evaluate("document.getElementById("+JSON.stringify(id)+").scrollIntoView({block:'start',behavior:'instant'})");
      await delay(800);
      const gap=await evaluate("(()=>{const el=document.getElementById("+JSON.stringify(id)+");return el.getBoundingClientRect().top+parseFloat(getComputedStyle(el).paddingTop)-document.getElementById('main-nav').getBoundingClientRect().bottom})()");
      assert.ok(gap>=12 && gap<=45,'Anchor '+id+' / '+width+': '+gap);
    }
  }
  await evaluate("window.scrollTo({top:0,behavior:'instant'})");
  for(const width of [320,375,700,900,1100,1200]){
    await viewport(width);
    for(const theme of ['licht','donker']){
      await evaluate("document.documentElement.setAttribute('data-thema',"+JSON.stringify(theme)+")");
      await evaluate("document.querySelector('#hamburger').click()");
      let m=await metrics();
      assert.ok(m.open&&m.expanded==='true','Mobiel menu opent niet: '+width+'/'+theme);
      assert.equal(m['.nav-links'].display,'flex');
      assert.ok(m.items.every(i=>i.textRect.left>=0&&i.textRect.right<=width+1),'Mobiel item buiten scherm: '+width+'/'+theme);
      await evaluate("document.querySelector('#hamburger').click()");
      m=await metrics();
      assert.ok(!m.open&&m.expanded==='false','Mobiel menu sluit niet: '+width+'/'+theme);
    }
  }
  await viewport(1200);
  await evaluate("document.querySelector('#hamburger').click()");
  assert.ok((await metrics()).open);
  await viewport(1201);
  assert.equal((await metrics()).expanded,'false','Open mobiel menu reset niet na vergroten');
  await viewport(1200);
  assert.equal((await metrics()).open,false,'Mobiel menu heropent onbedoeld');
  for(const lang of ['nl','en','de']){
    await viewport(1201);
    await evaluate("setLang("+JSON.stringify(lang)+")");
    const m=await metrics();
    console.log('Locale desktop '+lang+' '+JSON.stringify({menuWidth:m['.nav-links'].width,available:m['.nav-inner'].width,items:m.items.map(i=>({text:i.text,lineBoxes:i.lineBoxes,width:i.rect.width}))}));
    assert.equal(m['.nav-links'].display,'flex');
    assert.ok(m['.nav-logo'].right<=m['.nav-links'].left+0.5,'Logo raakt menu in '+lang);
    assert.ok(m['.nav-links'].right<=m['.nav-tools'].left+0.5,'Menu raakt knoppen in '+lang);
    assert.ok(m.items.every(i=>i.rect.width+0.5>=i.textRect.width&&i.lineBoxes===1),'Menu-item te smal in '+lang);
    assert.ok(m.navScrollWidth<=m.navClientWidth+1,'Navbar te breed in '+lang);
    await viewport(1440);
    const wide=await metrics();
    assert.ok(wide['.nav-logo'].right<=wide['.nav-links'].left+0.5,'Logo raakt menu op groot scherm in '+lang);
  }

  // Alle publieke templates delen het menu. Test de daadwerkelijke rendering,
  // inclusief de actieve menu-items, in plaats van alleen de include-string.
  const pages=['index','aanmelden','baanreglement','fotoboek','media','ontstaan','bedankt'];
  for(const page of pages){
    await cmd('Page.navigate',{url:'http://127.0.0.1:8123/'+page+'.php'});
    let ready=false;
    for(let i=0;i<50;i++){
      await delay(150);
      ready=await evaluate(`!!document.querySelector('#nav-join') && !!document.querySelector('.nav-tools') && !!document.querySelector("link[href^='site-styles.php?v=']")?.sheet && !!document.querySelector("link[href^='page-styles.php?page=${page}&v=']")?.sheet`);
      if(ready)break;
    }
    assert.ok(ready,'Gedeelde navigatie of pagina-CSS niet geladen op '+page);
    const cssCount=await evaluate(`document.querySelector("link[href^='page-styles.php?page=${page}&v=']").sheet.cssRules.length`);
    assert.ok(cssCount>5,page+': pagina-stylesheet bevat te weinig CSS-regels');
    if (['aanmelden','baanreglement','fotoboek','media','ontstaan'].includes(page)) {
      for (const lang of ['nl','en','de']) {
        await evaluate("setLang("+JSON.stringify(lang)+")");
        const hero=await evaluate("({heads:document.querySelectorAll('.page-hero h1').length,labels:document.querySelectorAll('.page-hero .section-label').length,title:document.querySelector('.page-hero h1').textContent.trim()})");
        assert.equal(hero.heads,1,page+': één hoofdkop');
        assert.equal(hero.labels,0,page+': geen dubbel label in '+lang);
        assert.ok(hero.title,page+': titel blijft zichtbaar');
      }
    }
    if(page==='aanmelden') assert.equal(await evaluate("document.querySelectorAll('h2.form-section-title').length"),4,'Vier formulierkoppen');
    if(page==='ontstaan') assert.equal(await evaluate("document.querySelector('h2.photos-title')?.tagName"),'H2','Fotosectie heeft een echte kop');
    const spotchecks={
      index:['.track-feature-list','display','flex'],
      aanmelden:['.faq-card','border-top-style','solid'],
      baanreglement:['.artikel','display','block'],
      fotoboek:['.album-grid','display','grid'],
      media:['.media-grid','display','grid'],
      ontstaan:['.ontstaan-grid','display','grid'],
      bedankt:['.bedankt-card','display','block']
    };
    const [selector,property,expected]=spotchecks[page];
    const actual=await evaluate('(() => { const el=document.querySelector('+
      JSON.stringify(selector)+'); return el ? getComputedStyle(el).getPropertyValue('+
      JSON.stringify(property)+').trim() : null; })()');
    assert.equal(actual,expected,page+': pagina-CSS niet actief ('+selector+'/'+property+')');
    if(page==='baanreglement'){
      const reglement = await evaluate("(()=>{const a=[...document.querySelectorAll('details.artikel')];document.getElementById('br-open-all').click();const all=a.every(x=>x.open);document.getElementById('br-close-all').click();const closed=a.every(x=>!x.open);a[1].querySelector('summary').click();return {count:a.length,all,closed,single:a[1].open,body:!!a[1].querySelector('#br-a2-body')};})()");
      assert.deepEqual(reglement,{count:10,all:true,closed:true,single:true,body:true},'Alle artikelen blijven leesbaar en uitklapbaar');
    }
    for(const width of [320,768,1200,1201,1440]){
      await viewport(width);
      const m=await metrics();
      if(width===320 && ['aanmelden','baanreglement','fotoboek','media','ontstaan'].includes(page)) {
        const gutter=await evaluate("getComputedStyle(document.querySelector('main.main')).paddingLeft");
        assert.equal(gutter,'16px',page+': uniforme mobiele buitenmarge');
      }
      const desktop=m['.nav-links'].display!=='none';
      assert.equal(desktop,width>1200,page+': verkeerd omslagpunt '+width);
      assert.ok(m.navScrollWidth<=m.navClientWidth+1,page+': menu te breed '+width);
      assert.ok(m.joinGlow!=='none',page+': gloed ontbreekt '+width);
      if(desktop){
        assert.ok(m['.nav-logo'].right<=m['.nav-links'].left+0.5,page+': logo overlapt '+width);
        assert.ok(m['.nav-links'].right<=m['.nav-tools'].left+0.5,page+': tools overlappen '+width);
      }else{
        assert.ok(m['#hamburger'].left-m['.nav-tools'].right<=16,page+': te grote knoppengroepafstand '+width);
      }
    }
    await viewport(375);
    for(const theme of ['licht','donker']){
      await evaluate("document.documentElement.setAttribute('data-thema',"+JSON.stringify(theme)+")");
      await evaluate("document.querySelector('#hamburger').click()");
      const opened=await metrics();
      assert.ok(opened.open&&opened.expanded==='true',page+': menu opent niet in '+theme);
      await evaluate("document.dispatchEvent(new KeyboardEvent('keydown',{key:'Escape',bubbles:true}))");
      const closed=await metrics();
      assert.ok(!closed.open&&closed.expanded==='false',page+': Escape sluit niet in '+theme);
    }
    const active=await evaluate("document.querySelector('#nav-join').parentElement.classList.contains('nav-active')");
    assert.equal(active,page==='aanmelden',page+': verkeerde Lid worden actieve status');
    console.log('Gedeelde navigatie getest: '+page);
  }
}
// Controleer ook de volledige bedanktpagina, inclusief uniforme footer,
// betaalkaart en leesbare IBAN in beide thema's en alle drie de talen.
await cmd('Page.navigate',{url:'http://127.0.0.1:8123/bedankt.php'});
let thanksReady=false;
for(let i=0;i<75;i++){
  await delay(150);
  thanksReady=await evaluate("!!document.querySelector('.bedankt-card') && !!document.querySelector('.footer-sponsors') && !!document.querySelector(\"link[href^='page-styles.php?page=bedankt&v=']\")?.sheet");
  if(thanksReady)break;
}
assert.ok(thanksReady,'Bedanktpagina met volledige footer/CSS is niet geladen');
const expectedBetaaljaren = await evaluate("betaaljaren");
const decPayment = await evaluate("({count:document.querySelectorAll('.bedankt-card .iban-card').length,dec:!!document.getElementById('bd-dec-payment'),text:document.querySelector('.bedankt-card').innerText})");
assert.equal(decPayment.count,1,'Eén betaalkaart');
assert.equal(decPayment.dec,expectedBetaaljaren.includes(' / '),'Decemberinformatie alleen in december');
assert.ok(!/nog niet overmaken|not due yet|noch nicht fällig/i.test(decPayment.text),'Geen oude betaalinstructie');
for(const lang of ['nl','en','de']){
  await evaluate("setLang("+JSON.stringify(lang)+")");
  assert.ok((await evaluate("document.getElementById('bd-iban-ref').textContent")).includes('contributie RC045 '+expectedBetaaljaren),'Betaalreferentie '+lang);
  for(const theme of ['licht','donker']){
    await evaluate("document.documentElement.setAttribute('data-thema',"+JSON.stringify(theme)+")");
    for(const width of [320,375,390,600,768,1200,1440]){
      await viewport(width);
      const data=await evaluate("(() => {const $=s=>document.querySelector(s);const css=s=>getComputedStyle($(s));const r=$('.iban-number').getBoundingClientRect();const foot=$('.footer-inner').getBoundingClientRect();return {scroll:document.documentElement.scrollWidth,client:document.documentElement.clientWidth,footerVisible:foot.width>0,numberLeft:r.left,numberRight:r.right,cardBg:css('.iban-card').backgroundColor,goldLight:css('html').getPropertyValue('--gold-light').trim(),goldBorder:css('.iban-card').borderTopColor,btnBg:css('.btn-primary').backgroundColor,footerCols:css('.footer-top').display,logo:!!$('.footer-brand img'),sponsors:!!$('#sponsors-grid'),credit:!!$('#footer-credit-text')}})()");
      assert.ok(data.scroll<=data.client+1,'Bedankt heeft horizontale overflow '+lang+'/'+theme+'/'+width+': '+JSON.stringify(data));
      assert.ok(data.numberLeft>=-1 && data.numberRight<=data.client+1,'IBAN buiten scherm '+lang+'/'+theme+'/'+width);
      assert.ok(data.footerVisible && data.logo && data.sponsors && data.credit && data.footerCols==='grid','Footer niet gelijk aan publieke pagina: '+JSON.stringify(data));
      assert.ok(data.btnBg!=='rgba(0, 0, 0, 0)','Primaire knop zonder achtergrond '+lang+'/'+theme);
    }
  }
}
console.log('Bedanktpagina: uniforme footer, responsieve IBAN en licht/donker in NL/EN/DE geslaagd');

// Regressietest: de volledige homepage mag nooit horizontaal scrollen.
await cmd('Page.navigate',{url:'http://127.0.0.1:8123/index.php'});
let homeReady=false;
for(let i=0;i<60;i++){
  await delay(150);
  homeReady=await evaluate("!!document.querySelector('#telefoon') && !!document.querySelector('#contact') && !!document.querySelector('.nav-tools')");
  if(homeReady)break;
}
assert.ok(homeReady,'Homepage of contactformulier ontbreekt');
const contactValidation=await evaluate(`(()=>{const form=document.getElementById('contact-form'),email=document.getElementById('email'),tel=document.getElementById('telefoon');const visible=id=>getComputedStyle(document.getElementById(id)).display!=='none';const submit=()=>form.dispatchEvent(new Event('submit',{bubbles:true,cancelable:true}));email.value='';tel.value='';submit();const missing=visible('contact-warning');email.value='not-an-email';submit();const badEmail=visible('email-warning');email.value='';tel.value='123';submit();const badPhone=visible('phone-warning');form.reset();form.querySelectorAll('.melding').forEach(el=>el.style.display='none');return {missing,badEmail,badPhone};})()`);
assert.deepEqual(contactValidation,{missing:true,badEmail:true,badPhone:true},'Contactvalidatie blijft werken zonder externe inzending');
for(const language of ['nl','en','de']){
  await evaluate("setLang("+JSON.stringify(language)+")");
  for(const theme of ['licht','donker']){
    await evaluate("document.documentElement.setAttribute('data-thema',"+JSON.stringify(theme)+")");
    for(const width of [320,360,375,390,480,600,700,768,900,1200,1440]){
      await viewport(width);
      const result=await evaluate("(() => {const d=document.documentElement;const tel=document.querySelector('#telefoon').getBoundingClientRect();return {width:innerWidth,client:d.clientWidth,scroll:d.scrollWidth,phoneRight:tel.right,phoneLeft:tel.left,formWidth:document.querySelector('#contact-form').getBoundingClientRect().width};})()");
      assert.ok(result.scroll<=result.client+1,
        'Horizontale scroll '+language+'/'+theme+'/'+width+'px: '+JSON.stringify(result));
      assert.ok(result.phoneLeft>=-1 && result.phoneRight<=result.client+1,
        'Telefoonveld buiten scherm '+language+'/'+theme+'/'+width+'px: '+JSON.stringify(result));
      const layout=await evaluate(`(()=>{const q=s=>document.querySelector(s),r=s=>q(s).getBoundingClientRect();const panel=q('.location-grid'),form=q('#contact-form'),rules=[...document.querySelectorAll('.rule-card')];const visit=r('.location-visit'),details=r('.location-details');const formRect=r('#contact-form'),phone=r('#telefoon');return {locationOverflow:panel.scrollWidth-panel.clientWidth,formOverflow:form.scrollWidth-form.clientWidth,stacked:details.top>visit.top+1,phoneWidth:phone.width,phoneContained:phone.left>=formRect.left&&phone.right<=formRect.right,ruleCount:rules.length,columns:getComputedStyle(q('.rules-grid')).gridTemplateColumns.split(' ').length,map:!!q('.location-visit .location-map iframe'),address:!!q('.location-visit #addr-straat'),hours:!!q('.location-details #hp-hours-title'),weather:!!q('.location-details #weather-icon'),messages:[...form.querySelectorAll('.melding')].length,formAction:form.getAttribute('action')}})()`);
      assert.ok(layout.locationOverflow<=1 && layout.formOverflow<=1,'Paneel loopt buiten beeld: '+JSON.stringify(layout));
      assert.ok(layout.phoneWidth>=45 && layout.phoneContained,'Telefoonveld te klein of buiten paneel: '+JSON.stringify(layout));
      assert.equal(layout.stacked,width<=900,'Locatiepaneel breakpoint');
      assert.equal(layout.ruleCount,7);
      assert.equal(layout.columns,width<=700?1:width<=900?2:6);
      assert.ok(layout.map && layout.address && layout.hours && layout.weather,'Locatie-inhoud behouden');
      assert.equal(layout.messages,5);
      assert.equal(layout.formAction,'https://formspree.io/f/xbdevlzw');
    }
    await viewport(320);
    await evaluate("document.querySelector('#hamburger').click()");
    const opened=await evaluate("({scroll:document.documentElement.scrollWidth,client:document.documentElement.clientWidth})");
    assert.ok(opened.scroll<=opened.client+1,'Open mobiel menu veroorzaakt overflow '+language+'/'+theme+': '+JSON.stringify(opened));
    await evaluate("document.querySelector('#hamburger').click()");
  }
  console.log('Homepage horizontale overflow getest in '+language+': 11 breedtes, licht/donker');
}
// Eenmalige tijdsblokken: echte publieke DOM, vaste Amsterdamse klok.
if (!diagnostic) {
  const blockFixture = await cmd('Page.addScriptToEvaluateOnNewDocument',{source:`(() => {
    const OriginalDate=window.Date;
    window.rc045TestClock='2026-12-13T08:30:00Z';
    window.Date=class extends OriginalDate {
      constructor(...args){super(...(args.length?args:[window.rc045TestClock]));}
      static now(){return new OriginalDate(window.rc045TestClock).getTime();}
    };
    const originalFetch=window.fetch.bind(window);
    window.fetch=(input,options)=>{
      const url=new URL(typeof input==='string'?input:input.url||String(input),location.href);
      if(url.origin===location.origin&&url.pathname==='/data/contact.json')return Promise.resolve(new Response(JSON.stringify({openingstijden_bijgewerkt:'07-12-2026 09:00',openingstijden:{
        woensdag:{van:'19:00',tot:'22:00',status:'animo'},
        zaterdag:{van:'10:00',tot:'15:00',status:'open'},
        zondag:{van:'10:00',tot:'15:00',status:'open',tijdblokken:{datum:'2026-12-13',blokken:[
          {van:'10:00',tot:'14:00',status:'open'},{van:'15:00',tot:'19:00',status:'leden'}
        ]}}
      }}),{status:200,headers:{'Content-Type':'application/json'}}));
      return originalFetch(input,options);
    };
  })()`});
  await cmd('Page.navigate',{url:'http://127.0.0.1:8123/index.php?lang=nl'});
  let blocksReady=false;
  for(let i=0;i<60;i++){
    await delay(150);
    blocksReady=await evaluate("document.querySelectorAll('#hours-sun-time .hours-block').length===2");
    if(blocksReady)break;
  }
  assert.ok(blocksReady,'Eenmalige blokken zichtbaar');
  await cmd('Page.removeScriptToEvaluateOnNewDocument',{identifier:blockFixture.identifier});
  for(const [clock,expected] of [
    ['2026-12-13T08:30:00Z','Bijna geopend'],
    ['2026-12-13T09:00:00Z','Nu open'],
    ['2026-12-13T12:45:00Z','Bijna gesloten'],
    ['2026-12-13T13:00:00Z','Nu gesloten'],
    ['2026-12-13T14:00:00Z','Nu open voor leden'],
    ['2026-12-13T17:45:00Z','Bijna gesloten · alleen open voor leden'],
    ['2026-12-13T18:00:00Z','Nu gesloten']
  ]){
    await evaluate("window.rc045TestClock="+JSON.stringify(clock)+";document.dispatchEvent(new Event('visibilitychange'));");
    assert.deepEqual(await evaluate("[...document.querySelectorAll('[data-baanstatus]')].map(e=>e.textContent)"),[expected,expected],clock);
  }
  for(const [lang,label,publicLabel] of [['nl','Alleen voor leden','Iedereen'],['en','Members only','Everyone'],['de','Nur für Mitglieder','Alle']]){
    await evaluate("setLang("+JSON.stringify(lang)+")");
    for(const theme of ['licht','donker']){
      await evaluate("document.documentElement.setAttribute('data-thema',"+JSON.stringify(theme)+")");
      for(const width of [320,390,768,1024,1440]){
        await viewport(width);
        const result=await evaluate("({labels:[...document.querySelectorAll('#info-sun-value .hours-block:last-child small,#hours-sun-time .hours-block:last-child small')].map(e=>e.textContent),overflow:document.documentElement.scrollWidth-document.documentElement.clientWidth})");
        assert.deepEqual(result.labels,[label,label],lang);
        assert.ok(result.overflow<=1,'Tijdsblokken zonder overflow '+lang+'/'+theme+'/'+width);
        const presentation=await evaluate(`(()=>['#info-sun-value','#hours-sun-row'].map(selector=>{const row=document.querySelector(selector),group=row.querySelector('.hours-day-group'),date=group.querySelector('.hours-block-date'),labels=[...row.querySelectorAll('.hours-access')];return {date:date?.textContent,dateNextToDay:date?.previousElementSibling?.classList.contains('hours-day'),dates:row.querySelectorAll('.hours-block-date').length,labels:labels.map(e=>e.textContent),classes:labels.map(e=>e.className),styles:labels.map(e=>{const c=getComputedStyle(e);return [c.fontSize,c.fontWeight,c.backgroundColor,c.borderRadius,c.color]})}}))()`);
        for(const row of presentation){
          assert.equal(row.date,'13-12');
          assert.equal(row.dateNextToDay,true);
          assert.equal(row.dates,1);
          assert.deepEqual(row.labels,[publicLabel,label]);
          assert.deepEqual(row.classes,['hours-access is-openbaar','hours-access is-leden']);
          assert.notEqual(row.styles[0][4],row.styles[1][4],'Toegang visueel onderscheiden');
        }
        assert.deepEqual(presentation[0].styles,presentation[1].styles,'Gelijke labels boven en onder');
        const leaders=await evaluate(`(()=>['#info-sun-value','#hours-sun-row'].map(selector=>{const row=document.querySelector(selector),cell=row.querySelector('.hours-day-cell'),time=row.querySelector('.info-time,.hours-time'),leader=getComputedStyle(cell,'::after');return {style:leader.borderTopStyle,opacity:leader.opacity,ordered:cell.getBoundingClientRect().right<=time.getBoundingClientRect().left+1}}))()`);
        for(const leader of leaders) assert.deepEqual(leader,{style:'dotted',opacity:'0.4',ordered:true},'Verbindingslijn bij eenmalige blokken '+lang+'/'+theme+'/'+width);
      }
    }
  }
  await evaluate("window.rc045TestClock='2026-12-13T18:59:00Z';document.dispatchEvent(new Event('visibilitychange'));");
  assert.equal(await evaluate("document.querySelectorAll('#hours-sun-time .hours-block').length"),2,'Blokken tot zondag 20 uur');
  await evaluate("window.rc045TestClock='2026-12-13T19:00:00Z';document.dispatchEvent(new Event('visibilitychange'));");
  assert.deepEqual(await evaluate("[...document.querySelectorAll('#hours-wed-time,#hours-sat-time,#hours-sun-time,#info-sat-value .info-time,#info-sun-value .info-time')].map(e=>e.textContent)"),Array(5).fill('--:--'),'Zondag 20 uur alle tijden onbekend');
  assert.deepEqual(await evaluate("[...document.querySelectorAll('[data-hours-updated-value]')].map(e=>e.textContent)"),Array(2).fill('07-12-2026 09:00'),'Handmatige wijzigingstijd behouden');
  assert.equal(await evaluate("document.querySelectorAll('#hours-weekend-unknown.is-visible,#info-weekend-unknown.is-visible').length"),2,'Vrijdagmelding zichtbaar');
  await evaluate("window.rc045TestClock='2026-12-14T00:00:00Z';document.dispatchEvent(new Event('visibilitychange'));");
  assert.equal(await evaluate("document.querySelector('#hours-sun-time').textContent"),'--:--','Geen herleving oude tijden na middernacht');
  assert.equal(await evaluate("document.querySelectorAll('#info-sun-value .hours-block').length"),0,'Normale infobalk na middernacht');
  assert.equal(await evaluate("document.querySelectorAll('.hours-block-date').length"),0,'Datum verdwijnt na afloop');
}
ws.close();
console.log('Viewporttests gereed'+(diagnostic?' (diagnostiek)':' (geslaagd)'));
