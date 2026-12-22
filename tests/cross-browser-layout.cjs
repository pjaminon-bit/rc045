// Echte browserengines met desktop- en telefoonemulatie, zonder externe requests.
const assert=require('node:assert/strict');
const path=require('node:path');
const fs=require('node:fs');
const {execFileSync}=require('node:child_process');
const {chromium,firefox,webkit,devices}=require(path.join(process.env.RC045_BROWSER_TOOLS,'node_modules','playwright'));
const base='http://127.0.0.1:8123';
const engine=process.argv[2];
const browserType={chromium,firefox,webkit}[engine];
assert.ok(browserType,'Onbekende browserengine');
const landingPages=['crawlerbaan','basherbaan','jump-track','gastrijden'];
const pages=['index','aanmelden','baanreglement','fotoboek','media','ontstaan','bedankt',...landingPages];
(async()=>{
 const browser=await browserType.launch({headless:true});
 try {

  // HEIC-proef met een zelfgemaakte 32×32 afbeelding, zonder EXIF of echte foto's.
  // Geen upload of externe verbinding. Gebruik echte lokale HTTP-responses,
  // zodat WebKit de worker niet vanuit een gemockt document hoeft te starten.
  const heicFixture='AAAAGGZ0eXBoZWljAAAAAG1pZjFoZWljAAABSm1ldGEAAAAAAAAAL2hkbHIAAAAAAAAAAHBpY3QAAAAAAAAAAAAAAABQaWN0dXJlSGFuZGxlcgAAAAAOcGl0bQAAAAAAAQAAAB5pbG9jAAAAAEQAAAEAAQAAAAEAAAFqAAAAMgAAAChpaW5mAAAAAAABAAAAGmluZmUCAAAAAAEAAGh2YzFJbWFnZQAAAAC7aXBycAAAAJ1pcGNvAAAAcWh2Y0MBBAgAAACfqAAAAAAe8AD8/fj4AAAPA6AAAQAXQAEMAf//BAgAAAMAn6gAAAMAAB66AkChAAEAJkIBAQQIAAADAJ+oAAADAAAeoEIIWW6uTK5oCAAAAwAIAAADAMhAogABAAZEAcFzwIkAAAAUaXNwZQAAAAAAAAAgAAAAIAAAABBwaXhpAAAAAAMICAgAAAAWaXBtYQAAAAAAAAABAAEDgYIDAAAAOm1kYXQAAAAuKAGveMZ2Uos9vx40yzE3v92tsS09iM/4FXUdrNP5/sS/0iqT8jf13tckrdFX/g==';
  const heicResults={};
  for(const mode of ['baseline','strict']){
    const probe=await browser.newContext();
    try{
      await probe.route(/^https?:\/\/(?!127\.0\.0\.1:8123(?:\/|$))/,route=>route.abort());
      const page=await probe.newPage();
      const errors=[];
      page.on('pageerror',error=>errors.push(String(error).slice(0,250)));
      page.on('console',message=>{if(message.type()==='error')errors.push(message.text().slice(0,250));});
      const workerResponse=await probe.request.get(base+'/vendor/heic2any/rc045-decoder-worker.js');
      assert.ok(workerResponse.ok(),'HEIC-worker HTTP');
      assert.equal(workerResponse.headers()['content-security-policy'],"script-src 'self'; object-src 'none'; base-uri 'none'",'Worker heeft eigen afgedwongen CSP');
      const response=await page.goto(base+'/tests/heic-csp-fixture.php?mode='+mode,{waitUntil:'domcontentloaded'});
      assert.ok(response.ok(),'HEIC fixture HTTP '+response.status());
      if(mode==='strict') assert.match(response.headers()['content-security-policy']||'',/script-src 'self';/,'Strikte CSP daadwerkelijk actief');
      const result=await page.evaluate(async encoded=>{
        const data=Uint8Array.from(atob(encoded),c=>c.charCodeAt(0));
        const convert=async()=>{
          if(typeof window.rc045HeicToJpeg!=='function')return {ok:false,reason:'converter unavailable'};
          try{
            const jpeg=await window.rc045HeicToJpeg(new Blob([data],{type:'image/heic'}));
            const bytes=new Uint8Array(await jpeg.arrayBuffer());
            const url=URL.createObjectURL(jpeg);
            try{
              const image=new Image();
              await new Promise((resolve,reject)=>{image.onload=resolve;image.onerror=reject;image.src=url;});
              return {ok:jpeg.type==='image/jpeg'&&bytes[0]===255&&bytes[1]===216&&image.naturalWidth===32&&image.naturalHeight===32,type:jpeg.type,width:image.naturalWidth,height:image.naturalHeight};
            }finally{URL.revokeObjectURL(url);}
          }catch(error){return {ok:false,reason:String(error?.message||error).slice(0,250)};}
        };
        let timer;
        try{return await Promise.race([convert(),new Promise(resolve=>{timer=setTimeout(()=>resolve({ok:false,reason:'conversion timed out'}),45000);})]);}
        finally{clearTimeout(timer);}
      },heicFixture);
      heicResults[mode]={...result,errors:errors.slice(0,6)};
      console.log('HEIC CSP '+engine+' '+mode+' '+JSON.stringify(heicResults[mode]));
    }finally{await probe.close();}
  }
  assert.equal(heicResults.baseline.ok,true,'HEIC zonder CSP moet een echte 32x32 JPEG opleveren: '+JSON.stringify(heicResults.baseline));
  assert.equal(heicResults.strict.ok,true,'HEIC onder strikte CSP moet een echte 32x32 JPEG opleveren: '+JSON.stringify(heicResults.strict));

  // Actual browser requests under the complete policy. No external traffic,
  // real messages, registrations or financial transactions leave this fixture.
  const integrations=await browser.newContext({viewport:{width:1440,height:900}});
  try {
    const seen={weather:0,style:0,font:0,analytics:0,map:0,contact:0,registration:0,local:0};
    const cors={'access-control-allow-origin':'*'};
    const adult={jaar:2026,jeugd:false,contributie:0,inschrijfgeld:10,volgend_jaar:2027,volgend_jeugd:false,volgend_bedrag:115,volgend_nu_te_betalen:true,totaal:125};
    await integrations.route('**/*',async route=>{
      const req=route.request(),url=new URL(req.url());
      const json=(data,status=200)=>route.fulfill({status,contentType:'application/json',headers:cors,body:JSON.stringify(data)});
      if(url.origin===base){
        if(req.method()==='POST'){
          if(url.pathname==='/aanmelden-ontvangst.php'){seen.local++;return json({ok:true,contributie:adult});}
          return route.abort();
        }
        return route.continue();
      }
      if(url.hostname==='api.open-meteo.com'){
        seen.weather++;return json({current:{temperature_2m:12,weathercode:0,windspeed_10m:5,relativehumidity_2m:60}});
      }
      if(url.hostname==='fonts.googleapis.com'){
        seen.style++;return route.fulfill({contentType:'text/css',headers:cors,body:'@font-face{font-family:RC045CspFixtureFont;src:url(https://fonts.gstatic.com/rc045-csp-fixture.woff2) format("woff2");font-weight:100 900;}'});
      }
      if(url.hostname==='fonts.gstatic.com'){
        seen.font++;return route.fulfill({contentType:'font/woff2',headers:cors,body:fs.readFileSync(path.join(__dirname,'..','fonts','InterVariable.woff2'))});
      }
      if(url.hostname==='gc.zgo.at'){
        return route.fulfill({contentType:'application/javascript',body:"window.goatcounter={count:function(){fetch('https://rc045.goatcounter.com/count',{mode:'cors'}).catch(function(){});}};window.goatcounter.count();"});
      }
      if(url.hostname==='rc045.goatcounter.com'){
        seen.analytics++;return route.fulfill({status:200,contentType:'text/plain',headers:cors,body:'fixture'});
      }
      if(url.hostname==='www.openstreetmap.org'){
        seen.map++;return route.fulfill({contentType:'text/html',body:'<!doctype html><title>Kaartfixture</title><p id="csp-map">Fictieve kaart</p>'});
      }
      if(url.hostname==='formspree.io'&&req.method()==='POST'){
        if(url.pathname==='/f/xbdevlzw')seen.contact++;
        else if(url.pathname==='/f/mgobjlkl')seen.registration++;
        else return route.abort();
        return json({ok:true});
      }
      return route.abort();
    });
    const page=await integrations.newPage();
    const diagnostics=[];
    page.on('pageerror',error=>diagnostics.push('JS: '+String(error).slice(0,200)));
    page.on('requestfailed',request=>diagnostics.push('Request: '+request.url()+' '+(request.failure()?.errorText||'')));
    await page.addInitScript(()=>document.addEventListener('securitypolicyviolation',event=>{
      console.warn('CSP fixture: '+event.effectiveDirective+' '+event.blockedURI);
    }));
    page.on('console',message=>{if(message.text().startsWith('CSP fixture:'))diagnostics.push(message.text());});
    try {
    await page.goto(base+'/index.php',{waitUntil:'domcontentloaded'});
    await page.waitForFunction(()=>document.getElementById('weather-temp')?.textContent==='12°C');
    await page.evaluate(()=>document.fonts.load('400 16px RC045CspFixtureFont'));
    assert.ok(await page.evaluate(()=>Array.from(document.fonts).some(f=>f.family==='RC045CspFixtureFont'&&f.status==='loaded')),'Toegestane externe stylesheet en font');
    await page.waitForFunction(()=>typeof window.goatcounter?.count==='function');
    await page.locator('iframe[src*="openstreetmap.org"]').scrollIntoViewIfNeeded();
    await page.frameLocator('iframe[src*="openstreetmap.org"]').locator('#csp-map').waitFor();
    const social=page.locator('#footer-facebook-link img');
    await social.scrollIntoViewIfNeeded();
    await social.evaluate(img=>{img.loading='eager';});
    await page.waitForFunction(()=>document.querySelector('#footer-facebook-link img')?.naturalWidth>0);
    assert.equal(await social.evaluate(img=>img.currentSrc),base+'/images/facebook.svg','Facebook-icoon wordt lokaal geladen');
    assert.equal(await page.locator('.footer-social-soon').count(),0,'Geen inactieve Instagram-placeholder');
    const contactIcon=page.locator('#contact-facebook-link img');
    await contactIcon.evaluate(img=>{img.loading='eager';});
    await page.waitForFunction(()=>document.querySelector('#contact-facebook-link img')?.naturalWidth>0);
    assert.equal(await contactIcon.evaluate(img=>img.currentSrc),base+'/images/facebook.svg','Contacticoon is lokaal');
    assert.equal(await page.locator('.contact-channels .channel-unavailable').count(),0,'Geen inactief Instagram-kanaal');
    await page.locator('#naam').fill('Fictieve CSP-test');
    await page.locator('#bericht').fill('Uitsluitend lokale test');
    await page.locator('#form-btn').click();
    await page.locator('#contact-warning').waitFor({state:'visible'});
    assert.equal(await page.locator('#email').getAttribute('aria-invalid'),'true');
    assert.equal(await page.locator('#telefoon').getAttribute('aria-invalid'),'true');
    assert.ok(await page.locator('#email').evaluate(el=>document.activeElement===el),'Focus bij ontbrekende contactgegevens');
    assert.equal(seen.contact,0,'Ongeldig contactformulier wordt niet verzonden');
    await page.locator('#email').fill('csp@example.invalid');
    await page.locator('#form-btn').click();
    await page.locator('#form-success').waitFor({state:'visible'});
    assert.equal(await page.locator('#email').getAttribute('aria-invalid'),'false');
    assert.equal(await page.locator('#telefoon').getAttribute('aria-invalid'),'false');
    assert.ok(await page.locator('#contact-warning').isHidden(),'Oude contactmelding verdwenen');
    assert.equal(seen.contact,1,'Contactformulier via gemockte Formspree-request');
    for(const key of ['weather','style','font','analytics','map'])assert.ok(seen[key]>0,'Toegestane bron bereikt: '+key);

    // A non-allowlisted script must be rejected before the route or network.
    const rejected=await page.evaluate(()=>new Promise(resolve=>{
      const script=document.createElement('script');
      const timer=setTimeout(()=>{document.removeEventListener('securitypolicyviolation',onViolation);resolve(false);},5000);
      function onViolation(event){
        if(!event.blockedURI.startsWith('https://csp-fixture.invalid'))return;
        clearTimeout(timer);
        document.removeEventListener('securitypolicyviolation',onViolation);
        resolve(event.effectiveDirective.startsWith('script-src'));
      }
      document.addEventListener('securitypolicyviolation',onViolation);
      script.src='https://csp-fixture.invalid/blocked.js';
      document.head.appendChild(script);
    }));
    assert.equal(rejected,true,'Niet-toegestane scriptbron wordt door de browser geweigerd');
    await page.goto(base+'/aanmelden.php',{waitUntil:'domcontentloaded'});
    await page.waitForFunction(()=>typeof window.setLang==='function');
    await page.evaluate(()=>{
      for(const [id,value] of Object.entries({voornaam:'Test',achternaam:'Test',geboortedatum:'01 / 01 / 2000',straat:'Teststraat',huisnummer:'1',postcode:'1234 AB',stad:'Teststad'}))document.getElementById(id).value=value;
      document.getElementById('aanmeld-form').dispatchEvent(new Event('submit',{cancelable:true,bubbles:true}));
    });
    await page.locator('#contact-warning').waitFor({state:'visible'});
    assert.equal(await page.locator('#email').getAttribute('aria-invalid'),'true');
    assert.equal(await page.locator('#mobiel').getAttribute('aria-invalid'),'true');
    assert.ok(await page.locator('#email').evaluate(el=>document.activeElement===el),'Aanmelding: focus op ontbrekend contactveld');
    await page.evaluate(()=>{
      document.getElementById('email').value='csp@example.invalid';
      document.getElementById('aanmeld-form').dispatchEvent(new Event('submit',{cancelable:true,bubbles:true}));
    });
    await page.locator('#akkoord-warning').waitFor({state:'visible'});
    assert.equal(await page.locator('#email').getAttribute('aria-invalid'),'false');
    assert.equal(await page.locator('#akkoord-reglement').getAttribute('aria-invalid'),'true');
    assert.ok(await page.locator('#akkoord-reglement').evaluate(el=>document.activeElement===el),'Aanmelding: focus op ontbrekend akkoord');
    assert.equal(seen.local,0,'Onvolledige aanmelding niet opgeslagen');
    assert.equal(seen.registration,0,'Onvolledige aanmelding niet gemaild');
    await page.evaluate(()=>{
      document.getElementById('akkoord-reglement').checked=true;
      document.getElementById('akkoord-betaling').checked=true;
      document.getElementById('aanmeld-form').dispatchEvent(new Event('submit',{cancelable:true,bubbles:true}));
    });
    await page.locator('[data-payment-total]').waitFor({state:'visible'});
    assert.equal(new URL(page.url()).pathname,'/bedankt.html','Aanmelding bereikt betalingsbevestiging onder volledige CSP');
    assert.equal(seen.local,1,'Lokale registratie gemockt');
    assert.equal(seen.registration,1,'Aanmelding via gemockte Formspree-request');
    console.log(engine+' volledige CSP: gemockte externe bronnen, contact en aanmelding geslaagd');
    } catch(error) {
      console.error(engine+' CSP integratie: '+JSON.stringify({seen,diagnostics:diagnostics.slice(-20)}));
      throw error;
    }
  } finally {await integrations.close();}

  // Render the actual login and authenticated templates with a fictitious
  // master session in an isolated temporary copy of tracked PHP source.
  // Never read configuration, user files, backups or production data.
  const adminDir=fs.mkdtempSync(path.join(require('node:os').tmpdir(),'rc045-csp-admin-'));
  const adminContext=await browser.newContext({viewport:{width:1440,height:900}});
  try {
    const root=path.join(__dirname,'..');
    const tracked=execFileSync('git',['ls-files','-z','--','*.php'],{cwd:root,encoding:'utf8'}).split('\0');
    for(const file of tracked.filter(file=>/^[^/]+\.php$/.test(file)&&!/(?:-data|-config)\.php$/.test(file))){
      fs.copyFileSync(path.join(root,file),path.join(adminDir,file));
    }
    for(const dir of ['data','data-backups','images','images/fotoboek','images/sponsors','sessions'])fs.mkdirSync(path.join(adminDir,dir),{recursive:true});
    for(const file of fs.readdirSync(path.join(root,'tests','seo-content-fixtures')).filter(name=>name.endsWith('.json'))){
      fs.copyFileSync(path.join(root,'tests','seo-content-fixtures',file),path.join(adminDir,'data',file));
    }
    fs.writeFileSync(path.join(adminDir,'beheer-config.php'),"<?php $BEHEER_WACHTWOORD = 'Uitsluitend-CSP-fixture-123';\n");
    const render=(name,loggedIn)=>execFileSync('php',['-d','session.save_path='+path.join(adminDir,'sessions'),'-d','display_errors=0','-r',
      '$_SERVER["REQUEST_METHOD"]="GET"; $_SERVER["SCRIPT_NAME"]="/".$argv[1]; $_SERVER["REQUEST_URI"]=$_SERVER["SCRIPT_NAME"]; $_SERVER["HTTP_HOST"]="localhost"; $_SERVER["DOCUMENT_ROOT"]=getcwd(); session_id(bin2hex(random_bytes(16))); session_start(); if ($argv[2]==="1") { $_SESSION["gebruiker"]="beheerder"; $_SESSION["is_master"]=true; } session_write_close(); require $argv[1];',
      name,loggedIn?'1':'0'],{cwd:adminDir,encoding:'utf8',maxBuffer:8*1024*1024});
    const adminPolicy="default-src 'self'; base-uri 'self'; object-src 'none'; script-src 'self'; style-src 'self'; font-src 'self'; img-src 'self' data: blob:; connect-src 'self'; frame-src 'none'; media-src 'self' blob:; worker-src 'self' blob:; form-action 'self'; frame-ancestors 'none'";
    const rendered=new Map();
    for(const name of ['beheer.php','leden.php'])for(const state of ['login','master']){
      const html=render(name,state==='master');
      assert.ok(html.includes('</html>'),name+' volledig gerenderd');
      rendered.set('/'+name+'?csp-fixture='+state,html);
    }
    await adminContext.route('**/*',route=>{
      const url=new URL(route.request().url()),key=url.pathname+url.search;
      if(url.origin!==base||route.request().method()!=='GET')return route.abort();
      if(rendered.has(key))return route.fulfill({contentType:'text/html; charset=utf-8',headers:{'Content-Security-Policy':adminPolicy},body:rendered.get(key)});
      if(/\.(?:css|js|woff2|ttf|png|jpg|jpeg|webp|svg|ico)$/i.test(url.pathname))return route.continue();
      return route.abort();
    });
    const page=await adminContext.newPage();
    await page.addInitScript(()=>{window.rc045CspViolations=[];document.addEventListener('securitypolicyviolation',e=>window.rc045CspViolations.push({directive:e.violatedDirective,uri:e.blockedURI}));});
    for(const [name,tab] of [['beheer.php','homepage'],['leden.php','leden']]){
      await page.goto(base+'/'+name+'?csp-fixture=login',{waitUntil:'domcontentloaded'});
      await page.locator('#login-wachtwoord').waitFor({state:'visible'});
      await page.waitForFunction(()=>!!document.querySelector('link[href^="paneel.css"]')?.sheet);
      await page.goto(base+'/'+name+'?csp-fixture=master',{waitUntil:'domcontentloaded'});
      await page.waitForFunction(()=>!!document.querySelector('link[href^="paneel.css"]')?.sheet);
      await page.locator('.menu-item[data-tab="'+tab+'"]').evaluate(button=>button.click());
      await page.locator('#tab-'+tab).waitFor({state:'visible'});
      assert.deepEqual(await page.evaluate(()=>window.rc045CspViolations),[],name+' geen CSP-blokkades bij echte beheertemplate');
    }
    console.log(engine+' volledige CSP: login en beheertemplates met fictieve mastersessie geslaagd');
  } finally {await adminContext.close();fs.rmSync(adminDir,{recursive:true,force:true});}

  const cases=[{name:'desktop',options:{viewport:{width:1440,height:900}}},{name:'smal',options:{viewport:{width:320,height:720}}},{name:'tablet',options:{viewport:{width:1000,height:800}}}];
  if(engine==='webkit')cases.push({name:'iPhone',options:{...devices['iPhone 13']}});
  if(engine==='chromium')cases.push({name:'Android',options:{...devices['Pixel 7']}});
  for(const {name,options} of cases){
   const context=await browser.newContext({...options,reducedMotion:'reduce'});
   await context.route('**/*',route=>route.request().url().startsWith(base+'/')?route.continue():route.abort());
   const page=await context.newPage();
   const cmsRequests=[];
   page.on('request',req=>{const url=new URL(req.url()); if(url.origin===base && url.pathname.startsWith('/data/'))cmsRequests.push(url.pathname);});
   for(const slug of pages){
    cmsRequests.length=0;
    const res=await page.goto(base+'/'+slug+'.php',{waitUntil:'domcontentloaded'});
    assert.ok(res.ok(),slug+' HTTP '+res.status());
    assert.equal(res.headers()['content-security-policy'],"default-src 'self'; base-uri 'self'; object-src 'none'; script-src 'self' https://gc.zgo.at; style-src 'self' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; img-src 'self' data: blob: https://rc045.goatcounter.com; connect-src 'self' https://formspree.io https://api.open-meteo.com https://rc045.goatcounter.com; frame-src https://www.openstreetmap.org; media-src 'self' blob:; worker-src 'self' blob:; form-action 'self' https://formspree.io; frame-ancestors 'self'",slug+' afgedwongen CSP');
    await page.waitForFunction(()=>!!document.querySelector("link[href^='site-styles.php?v=']")?.sheet&&!!document.querySelector("link[href^='page-styles.php?page=']")?.sheet);
    await page.waitForFunction(()=>typeof window.setLang==='function');
    if(slug==='index') {
      await page.waitForFunction(()=>typeof rc045PublicJson==='function');
      await page.evaluate(()=>Promise.all([rc045PublicJson('data/homepage.json'),rc045PublicJson('data/contact.json')]));
      assert.equal(cmsRequests.filter(p=>p==='/data/homepage.json').length,1,'Homepage JSON één keer');
      assert.equal(cmsRequests.filter(p=>p==='/data/contact.json').length,1,'Contact JSON één keer');
    }
    await page.evaluate(()=>document.fonts.load('400 16px Inter'));
    assert.ok(await page.evaluate(()=>Array.from(document.fonts).some(f=>f.family.replace(/['"]/g,'')==='Inter'&&f.status==='loaded')),'Lokaal Inter-lettertype geladen');
    assert.equal(await page.locator('footer.footer').count(),1,slug+' gedeelde footer');
    const footerHref=await page.locator('#footer-link-about').evaluate(el=>({raw:el.getAttribute('href'),path:new URL(el.href).pathname,hash:new URL(el.href).hash}));
    assert.equal(footerHref.hash,'#over-ons',slug+' footerlink sectie');
    if(slug==='index')assert.equal(footerHref.raw,'#over-ons','Homepage blijft lokale link');
    else assert.ok(['/','/index.html','/index.php'].includes(footerHref.path),slug+' footerlink homepage '+footerHref.path);
    for(const lang of ['nl','en','de']){
     await page.evaluate(lang=>setLang(lang),lang);
     assert.equal(await page.locator('#footer-link-guesttag').getAttribute('href'),
       'gastrijden.html'+(lang==='nl'?'':'?lang='+lang),slug+' gastrijdenlink '+lang);
     const currentPage=await page.locator('.nav-links a[aria-current="page"]').evaluateAll(links=>links.map(link=>link.id));
     assert.deepEqual(currentPage,slug==='fotoboek'?['nav-photobook']:slug==='aanmelden'?['nav-join']:[],slug+' juiste huidige pagina');
     for(const theme of ['licht','donker']){
      await page.evaluate(theme=>document.documentElement.dataset.thema=theme,theme);
      const m=await page.evaluate(()=>{
       const d=document.documentElement,nav=document.querySelector('#main-nav');
       const r=s=>document.querySelector(s)?.getBoundingClientRect();
       return {width:d.clientWidth,scroll:d.scrollWidth,navWidth:nav.clientWidth,navScroll:nav.scrollWidth,sticky:getComputedStyle(nav).position,phone:r('#telefoon')?.width,location:document.querySelector('.location-grid')?.scrollWidth,locationClient:document.querySelector('.location-grid')?.clientWidth};
      });
      const label=engine+'/'+name+'/'+slug+'/'+lang+'/'+theme;
      assert.ok(m.scroll<=m.width+2,label+' horizontale overflow '+JSON.stringify(m));
      assert.ok(m.navScroll<=m.navWidth+2,label+' menu te breed');
      assert.equal(m.sticky,'sticky',label+' sticky menu');
      if(slug==='index'){
        assert.ok(m.phone>=45,label+' telefoonveld');assert.ok(m.location<=m.locationClient+2,label+' locatiepaneel');
        const intro=await page.evaluate(()=>{
          const paragraphs=[...document.querySelectorAll('.track-intro > p')];
          const styles=paragraphs.map(p=>{const c=getComputedStyle(p);return {color:c.color,font:c.fontFamily,size:c.fontSize,weight:c.fontWeight,line:c.lineHeight,margin:c.marginBottom}});
          const list=document.querySelector('.track-feature-list');
          const boxes=[...paragraphs,list].map(el=>el.getBoundingClientRect());
          const gaps=boxes.slice(1).map((box,i)=>box.top-boxes[i].bottom);
          return {ids:paragraphs.map(p=>p.id),styles,gaps,overflow:document.querySelector('.track-intro').scrollWidth-document.querySelector('.track-intro').clientWidth,links:list.querySelectorAll('a.landing-inline-link').length};
        });
        assert.deepEqual(intro.ids,['hp-track-p1','hp-track-p2','hp-track-region','hp-track-regional-search'],label+' alle locatiealinea’s behouden');
        for(const style of intro.styles){
          assert.deepEqual(style,intro.styles[0],label+' uniforme locatie-typografie');
          assert.equal(style.margin,'24px',label+' consistente alinea-afstand');
        }
        assert.ok(intro.gaps.every(g=>Math.abs(g-24)<=1),label+' witruimte tussen alinea’s en banenlijst '+JSON.stringify(intro.gaps));
        assert.ok(intro.overflow<=1,label+' locatie-intro past binnen kolom');
        assert.equal(intro.links,3,label+' alle baanlinks behouden');
      }
      const touch=await page.evaluate(()=>['.lang-trigger','.thema-switch','#hamburger','.iban-copy-btn'].flatMap(s=>[...document.querySelectorAll(s)].filter(el=>el.getClientRects().length).map(el=>({selector:s,height:el.getBoundingClientRect().height,width:el.getBoundingClientRect().width}))));
      for(const target of touch) assert.ok(target.height>=43.5 && target.width>=43.5,label+' aanraakdoel '+JSON.stringify(target));
      if(landingPages.includes(slug)){
        assert.equal(await page.locator('h1').count(),1,label+' unieke H1');
        assert.equal(await page.locator('html').getAttribute('lang'),lang,label+' taal');
        assert.equal(await page.locator('.landing-related-links a').count(),4,label+' verwante links');
        assert.ok(await page.locator('#landing-photo').getAttribute('alt'),label+' alt');
        const fit=await page.locator('.landing-layout').evaluate(el=>el.scrollWidth<=el.clientWidth+2);
        assert.ok(fit,label+' landingspagina overflow');
        const canonical=await page.locator('link[rel=canonical]').getAttribute('href');
        assert.equal(canonical,'https://rc045.nl/'+slug+'.html'+(lang==='nl'?'':'?lang='+lang),label+' canonical');
      }
      if(slug==='bedankt'){
        const colors=await page.locator('.iban-copy-btn').evaluate(el=>{const previous=el.style.transition;el.style.transition='none';getComputedStyle(el).backgroundColor;el.classList.add('copied');const cs=getComputedStyle(el);const colors=[cs.color,cs.backgroundColor];el.classList.remove('copied');el.style.transition=previous;return colors});
        const luminance=rgb=>rgb.match(/\d+(?:\.\d+)?/g).slice(0,3).map(Number).map(v=>v/255).map(v=>v<=0.04045?v/12.92:((v+0.055)/1.055)**2.4).reduce((s,v,i)=>s+v*[.2126,.7152,.0722][i],0);
        const [a,b]=colors.map(luminance);assert.ok((Math.max(a,b)+.05)/(Math.min(a,b)+.05)>=4.5,label+' IBAN contrast '+colors);
      }
     }
    }
    if(slug==='index'){
      // Back-to-top is bound externally so a strict script-attribute CSP can allow it.
      const backTop = page.locator('#backToTop');
      assert.equal(await backTop.getAttribute('onclick'), null, 'Geen inline terugknop-handler');
      await page.evaluate(()=>window.scrollTo({top:900,behavior:'instant'}));
      await page.waitForFunction(()=>window.scrollY>400 && document.getElementById('backToTop').classList.contains('visible'));
      await backTop.click();
      await page.waitForFunction(()=>window.scrollY<2);
      // Native FAQ details: keyboard-operable, translated, no layout overflow.
      const visitorQuestions=page.locator('.visit-faq-item');
      assert.equal(await visitorQuestions.count(),5,'Vijf bezoekersvragen');
      for(const lang of ['nl','en','de']){
        await page.evaluate(lang=>setLang(lang),lang);
        const first=visitorQuestions.first();
        const summary=first.locator('summary');
        await summary.focus();
        await summary.press('Enter');
        assert.equal(await first.getAttribute('open'),'','FAQ opent met toetsenbord');
        assert.ok(await first.locator('.visit-faq-answer p').isVisible(),'Antwoord zichtbaar');
        const fit=await first.evaluate(el=>el.scrollWidth<=el.clientWidth+2);
        assert.ok(fit,lang+' FAQ geen horizontale overflow');
        await summary.press('Enter');
        assert.equal(await first.getAttribute('open'),null,'FAQ sluit met toetsenbord');
      }
      // Content stays visible even before scrolling; decorative motion is not required.
      for(const motion of ['no-preference','reduce']){
        await page.emulateMedia({reducedMotion:motion});
        const staticState=await page.evaluate(()=>{
          const grid=document.createElement('div');
          grid.innerHTML='<div class="agenda-card">Fixture</div><div class="nieuws-card">Fixture</div>';
          document.body.appendChild(grid);
          const nodes=[document.querySelector('.pricing-panel'),document.querySelector('.contact-form'),...grid.children];
          const states=nodes.map(el=>{const c=getComputedStyle(el);return {opacity:c.opacity,transform:c.transform,animation:c.animationName}});
          grid.remove();return states;
        });
        for(const state of staticState)assert.deepEqual(state,{opacity:'1',transform:'none',animation:'none'},motion+' directe inhoud');
      }
      await page.emulateMedia({reducedMotion:'reduce'});
      assert.equal(await page.locator('main#main-content').count(),1,'Hoofdinhoud landmark');
      await page.locator('.lang-trigger').click();
      await page.locator('.lang-flag[data-code="DE"]').click();
      assert.equal(await page.locator('html').getAttribute('lang'),'de','Duits via taalmenu');
      assert.ok(await page.locator('.lang-trigger').evaluate(el=>document.activeElement===el),'Focus hersteld na taalkeuze');
      const themeButton=page.locator('.thema-switch');
      for(let i=0;i<3 && await themeButton.getAttribute('aria-label')!=='Thema: hell';i++)await themeButton.click();
      assert.equal(await themeButton.getAttribute('aria-label'),'Thema: hell','Duitse lichte themastand');
      assert.equal(await page.locator('html').getAttribute('data-thema'),'licht','Lichte modus via bediening');
      await themeButton.click();
      assert.equal(await page.locator('html').getAttribute('data-thema'),'donker','Donkere modus via bediening');
      await page.locator('.lang-trigger').click();
      await page.locator('.lang-flag[data-code="EN"]').click();
      assert.equal(await themeButton.getAttribute('aria-label'),'Theme: dark','Themalabel vertaald zonder reset');
      assert.equal(await page.locator('html').getAttribute('data-thema'),'donker','Thema behouden bij taalwisseling');
      const carousel=page.locator('#photo-carousel');
      await carousel.scrollIntoViewIfNeeded();
      await page.waitForFunction(()=>document.querySelector('#photo-carousel .carousel-slide.active')?.dataset.geladen==='1');
      const current=await carousel.locator('.carousel-slide').evaluateAll(slides=>slides.findIndex(s=>s.classList.contains('active')));
      await carousel.locator('.carousel-next').click();
      assert.equal(await carousel.locator('.carousel-slide').evaluateAll(slides=>slides.findIndex(s=>s.classList.contains('active'))),(current+1)%await carousel.locator('.carousel-slide').count(),'Carrousel blijft handmatig bedienbaar');
      const toggle=carousel.locator('.carousel-toggle');
      assert.equal(await toggle.getAttribute('data-paused'),'true','Reduced motion pauzeert autoplay');
      await toggle.click();
      assert.equal(await toggle.getAttribute('data-paused'),'false','Expliciet afspelen mogelijk');
      await toggle.click();
      assert.equal(await toggle.getAttribute('data-paused'),'true','Pauzeren mogelijk');
      const dots=await carousel.locator('.carousel-dot').evaluateAll(ds=>ds.map(d=>({w:d.offsetWidth,h:d.offsetHeight})));
      assert.equal(dots.length,await carousel.locator('.carousel-slide').count(),'Precies één selectieknop per bestaande foto');
      assert.equal(dots.length,16,'Alle bestaande foto’s direct selecteerbaar');
      const dotIndexes=await carousel.locator('.carousel-dot').evaluateAll(ds=>ds.map(d=>Number(d.dataset.index)));
      assert.deepEqual(dotIndexes,Array.from({length:dots.length},(_,i)=>i),'Geen verweesde of ontbrekende fotoknop');
      for(const d of dots)assert.ok(d.w>=24&&d.h>=24,'Carrousel aanraakdoel');
      await carousel.locator('.carousel-prev').click();
      assert.equal(await carousel.locator('.carousel-slide').evaluateAll(slides=>slides.findIndex(s=>s.classList.contains('active'))),current,'Carrousel terug');
      assert.equal(await toggle.getAttribute('data-paused'),'true','Pauze blijft na handmatige navigatie');
      if(name==='desktop'){
        await page.waitForTimeout(5200);
        assert.equal(await carousel.locator('.carousel-slide').evaluateAll(slides=>slides.findIndex(s=>s.classList.contains('active'))),current,'Geen automatische wissel tijdens pauze');
      }
    }
    if(slug==='index'||slug==='ontstaan'){
      await page.evaluate(()=>window.scrollTo({top:250,behavior:'instant'}));
      await page.evaluate(()=>new Promise(resolve=>requestAnimationFrame(()=>requestAnimationFrame(resolve))));
      assert.equal(await page.locator('#hero-bg').evaluate(el=>getComputedStyle(el).transform),'none','Geen parallax tijdens scrollen');
    }
    if(slug==='ontstaan'||slug==='index'){
      const photo=page.locator('button.lightbox-trigger').first(), dialog=page.locator('#lightbox'), close=page.locator('#lightbox-close');
      assert.equal(await page.locator('button.lightbox-trigger').count(),slug==='index'?12:6,'Alle fotoknoppen');
      const originalOverflow=await page.evaluate(()=>document.body.style.overflow);
      await photo.focus(); await page.keyboard.press('Enter');
      assert.ok(await dialog.evaluate(el=>el.open),'Lightbox opent met Enter');
      assert.equal(await close.evaluate(el=>document.activeElement===el),true,'Focus op sluiten');
      await page.keyboard.press('Tab');
      assert.equal(await close.evaluate(el=>document.activeElement===el),true,'Focus blijft in dialoog');
      await page.keyboard.press('Escape');
      await page.waitForFunction(()=>!document.getElementById('lightbox').open && document.activeElement===document.querySelector('button.lightbox-trigger'));
      await page.keyboard.press('Space');
      assert.ok(await dialog.evaluate(el=>el.open),'Lightbox opent met spatie');
      await page.evaluate(()=>new Promise(resolve=>requestAnimationFrame(()=>requestAnimationFrame(resolve))));
      assert.ok(await close.isVisible(),'Sluitknop blijft zichtbaar na snel heropenen');
      assert.equal(await page.evaluate(()=>document.body.style.overflow),'hidden','Scroll blijft vergrendeld na heropenen');
      await close.click();
      await page.waitForFunction(()=>!document.getElementById('lightbox').open && document.activeElement===document.querySelector('button.lightbox-trigger'));
      assert.equal(await page.evaluate(()=>document.body.style.overflow),originalOverflow,'Scroll hersteld na sluiten');
    }
    if(slug==='fotoboek'){
      const hidden=await page.evaluate(()=>{const el=document.querySelector('#album-grid');const old=el.hidden;el.hidden=true;const result=getComputedStyle(el).display;el.hidden=old;return result});
      assert.equal(hidden,'none','Verborgen album-grid blijft verborgen');
    }
    if(slug==='baanreglement'){
      const result=await page.evaluate(()=>{const el=document.querySelectorAll('details.artikel')[1];el.open=false;el.querySelector('summary').click();return el.open});
      assert.ok(result,'Reglement openklappen');
    }
    if(slug==='aanmelden'){
      assert.equal(await page.locator('#bedankt-modal').count(),0,'Geen dubbele bevestiging op aanmeldpagina');
    }
    if(name!=='desktop'){
      await page.locator('#hamburger').click();
      assert.equal(await page.locator('#hamburger').getAttribute('aria-expanded'),'true','Mobiel menu opent');
      await page.locator('#hamburger').click();
      assert.equal(await page.locator('#hamburger').getAttribute('aria-expanded'),'false','Mobiel menu sluit');
    }
   }
   // Werkelijke CMS-detailroutes, uitsluitend met fictieve CI-data.
   await page.goto(base+'/index.php?lang=en',{waitUntil:'domcontentloaded'});
   const newsLink=page.locator('.nieuws-card a.content-card-title').first();
   assert.equal(await newsLink.textContent(),'Fixture news');
   const newsHref=await newsLink.getAttribute('href');
   assert.ok(newsHref.includes('id=111111111111111111111111')&&newsHref.includes('lang=en'));
   await Promise.all([
     page.waitForURL(base+'/bericht.html?id=111111111111111111111111&lang=en',{waitUntil:'domcontentloaded'}),
     newsLink.click()
   ]);
   await page.waitForFunction(()=>typeof window.setLang==='function');
   assert.equal(await page.locator('#content-title').textContent(),'Fixture news');
   await page.evaluate(()=>setLang('de'));
   assert.equal(await page.locator('#content-title').textContent(),'Testnachricht');
   assert.ok((await page.locator('#canonical-link').getAttribute('href')).endsWith('&lang=de'));
   await page.goto(base+'/activiteit.html?id=222222222222222222222222&lang=en',{waitUntil:'domcontentloaded'});
   assert.equal(await page.locator('#content-title').textContent(),'Fixture open day');
   await page.goto(base+'/fotoboek.php?lang=en',{waitUntil:'domcontentloaded'});
   assert.equal(await page.locator('.album-card').count(),1);
   assert.equal(await page.locator('link[href="vendor/photoswipe/photoswipe.css"],script[src^="fotoboek-lightbox.js"]').count(),0,'Geen lightbox-assets op albumoverzicht');
   await Promise.all([
     page.waitForURL(base+'/fotoboek.html?album=seo-fixture&lang=en',{waitUntil:'domcontentloaded'}),
     page.locator('.album-card').click()
   ]);
   await page.waitForFunction(()=>typeof window.setLang==='function');
   assert.equal(await page.locator('#album-hero-title').textContent(),'Fixture album');
   assert.equal(await page.locator('#photo-grid a').count(),1);
   assert.equal(await page.locator('link[href="vendor/photoswipe/photoswipe.css"],script[src^="fotoboek-lightbox.js"]').count(),2,'Lightbox-assets aanwezig in albumdetail');
   assert.ok(await page.evaluate(()=>{const image=document.querySelector('#photo-grid img');setLang('en');return image===document.querySelector('#photo-grid img');}),'Dezelfde taal behoudt bestaande albumafbeelding');
   await page.evaluate(()=>setLang('de'));
   assert.equal(await page.locator('#photo-grid img').getAttribute('alt'),'Testfoto');
   assert.ok((await page.locator('#canonical-link').getAttribute('href')).endsWith('album=seo-fixture&lang=de'));
   for(const theme of ['licht','donker']){
     await page.evaluate(theme=>document.documentElement.dataset.thema=theme,theme);
     assert.ok(await page.evaluate(()=>document.documentElement.scrollWidth<=document.documentElement.clientWidth+2),'Albumdetail geen overflow');
   }
   await Promise.all([
     page.waitForURL(url=>url.pathname==='/fotoboek.html'&&!url.searchParams.has('album'),{waitUntil:'domcontentloaded'}),
     page.locator('#back-to-albums').click()
   ]);
   assert.equal(await page.locator('.album-card').count(),1);
   // Test een echte externe albumlink in een schone browsercontext.
   // Laat lokale HTTP-navigaties rechtstreeks door de browser afhandelen:
   // onderschep uitsluitend externe resources, zoals bij de HEIC-proef.
   for(const [suffix,canonicalSuffix,title,lang] of [
     ['#album=seo-fixture','?album=seo-fixture','Fictief album','nl'],
     ['?lang=en#album=seo-fixture','?album=seo-fixture&lang=en','Fixture album','en']
   ]){
     const legacyContext=await browser.newContext({...options,reducedMotion:'reduce'});
     try {
       await legacyContext.route(/^https?:\/\/(?!127\.0\.0\.1:8123(?:\/|$))/,route=>route.abort());
       const legacyPage=await legacyContext.newPage();
       const canonical=base+'/fotoboek.html'+canonicalSuffix;
       const navigation=[];
       legacyPage.on('framenavigated',frame=>{if(frame===legacyPage.mainFrame())navigation.push('commit '+frame.url());});
       legacyPage.on('response',response=>{if(response.request().isNavigationRequest())navigation.push('HTTP '+response.status()+' '+response.url());});
       legacyPage.on('requestfailed',request=>{if(request.isNavigationRequest())navigation.push('failed '+request.url()+' '+request.failure()?.errorText);});
       legacyPage.on('pageerror',error=>navigation.push('pageerror '+String(error).slice(0,200)));
       try {
         // Registreer de verwachting vóór de hash-link wordt geopend. De eerste
         // pagina vervangt zichzelf; wacht expliciet op de uiteindelijke URL.
         await Promise.all([
           legacyPage.waitForURL(canonical,{waitUntil:'domcontentloaded'}),
           legacyPage.goto(base+'/fotoboek.html'+suffix,{waitUntil:'commit'})
         ]);
         await legacyPage.locator('#album-hero-title').waitFor({state:'visible'});
         assert.equal(legacyPage.url(),canonical,'Oude hash leidt naar de echte album-URL');
         assert.equal(await legacyPage.locator('html').getAttribute('lang'),lang,'Taal blijft behouden');
         assert.equal(await legacyPage.locator('#album-hero-title').textContent(),title);
         assert.equal(await legacyPage.locator('#photo-grid a').count(),1,'Oude link toont het album');
         if(lang==='en') assert.equal(await legacyPage.locator('#photo-grid img').getAttribute('alt'),'Fixture photo');
       } catch(error) {
         console.error('Legacy album navigatie '+engine+'/'+name+'/'+lang+': '+JSON.stringify(navigation));
         throw error;
       }
     } finally { await legacyContext.close(); }
   }
   // Alleen synthetische paneelcomponenten; geen login of echte ledengegevens.
   await page.route(base+'/__paneel-design-fixture',route=>route.fulfill({contentType:'text/html',body:`<!doctype html><html lang="nl"><head><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="/paneel.css"></head><body><main class="wrap"><div class="kaart"><h1>Testpaneel</h1><div class="melding ok">Fictieve bevestiging</div><div class="melding fout">Fictieve fout</div><div class="leden-filters"><input type="search" placeholder="Zoeken"><select><option>Alle statussen</option></select></div><button class="knop-toevoegen">Toevoegen</button><button class="knop-klein">Verwijderen</button><div class="leden-tabel-wrap"><table class="leden-tabel"><thead><tr><th>Naam</th><th>Status</th><th></th></tr></thead><tbody><tr data-href="#testlid-bewerken"><td class="lc-kop"><span class="lc">Testlid</span></td><td data-label="Status"><span class="lc"><span class="leden-badge lb-actief">Actief</span></span></td><td class="lc-actie"><a class="knop-klein" href="#testlid-bewerken">Bewerken</a></td></tr><tr data-href="#testtaak-openen"><td class="lc-kop"><span class="lc">Testtaak</span></td><td data-label="Status"><span class="lc">Open</span></td><td class="lc-actie"><a class="knop-klein" href="#testtaak-openen">Openen</a></td></tr></tbody></table></div></div></main></body></html>`}));
   await page.goto(base+'/__paneel-design-fixture');
   await page.waitForFunction(()=>!!document.querySelector('link[rel=stylesheet]').sheet);
   const loadedFonts=await page.evaluate(async()=>{const fonts=await Promise.all([document.fonts.load('400 16px Inter'),document.fonts.load('700 20px Poppins')]);return fonts.map(list=>list.some(f=>f.status==='loaded'))});
   assert.deepEqual(loadedFonts,[true,true],'Beide lokale paneellettertypen laden');
   for(const theme of ['licht','donker']){
     await page.evaluate(theme=>document.documentElement.dataset.thema=theme,theme);
     const state=await page.evaluate(()=>{
       const css=s=>getComputedStyle(document.querySelector(s)), d=document.documentElement;
       const rgb=s=>s.match(/[0-9.]+/g).slice(0,3).map(Number);
       const lum=s=>rgb(s).map(x=>x/255).map(x=>x<=.04045?x/12.92:((x+.055)/1.055)**2.4).reduce((a,b,i)=>a+b*[.2126,.7152,.0722][i],0);
       const contrast=(a,b)=>(Math.max(lum(a),lum(b))+.05)/(Math.min(lum(a),lum(b))+.05);
       return {scroll:d.scrollWidth,width:d.clientWidth,search:css('input').fontSize,radius:css('input').borderRadius,add:contrast(css('.knop-toevoegen').color,css('.knop-toevoegen').backgroundColor),remove:contrast(css('.knop-klein').color,css('.kaart').backgroundColor),row:css('.leden-tabel tbody tr').display};
     });
     assert.ok(state.scroll<=state.width+2,'Paneel overflow '+theme+JSON.stringify(state));
     assert.equal(state.search,'16px','Zoekveld voorkomt mobiele zoom');
     assert.equal(state.radius,'10px','Zoekveld gedeelde radius');
     assert.ok(state.add>=4.5&&state.remove>=4.5,'Paneel actiecontrast '+theme+JSON.stringify(state));
     assert.equal(state.row,state.width<=760?'flex':'table-row','Mobiele tabelkaarten behouden');
     for(const [label,href] of [['Bewerken','#testlid-bewerken'],['Openen','#testtaak-openen']]){
       const link=page.getByRole('link',{name:label,exact:true});
       assert.ok(await link.isVisible(),engine+'/'+name+'/'+theme+' '+label+' zichtbaar op alle schermen');
       assert.equal(await link.getAttribute('href'),href,'Actie blijft een echte link');
       const box=await link.boundingBox();
       if(state.width<=760)assert.ok(box.height>=43.5&&box.width>=43.5,'Mobiel aanraakdoel '+label);
       await link.evaluate(el=>{el.dataset.testActivated='0';el.addEventListener('click',event=>{event.preventDefault();el.dataset.testActivated='1';},{once:true});});
       await link.focus();
       assert.ok(await link.evaluate(el=>document.activeElement===el),'Actie kan toetsenbordfocus krijgen');
       await link.press('Enter');
       assert.equal(await link.getAttribute('data-test-activated'),'1','Native Enter activeert '+label);
     }
   }
   // Ledenpaneel: de actieve groep blijft bereikbaar en de terugmelding krijgt focus.
   await page.route(base+'/__leden-feedback-fixture',route=>route.fulfill({contentType:'text/html; charset=utf-8',body:`<!doctype html><html lang="nl"><head><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="/paneel.css"></head><body><main class="wrap"><div class="beheer-layout"><button type="button" class="beheer-menu-knop" id="beheer-menu-knop" aria-expanded="false"><span id="beheer-menu-huidig">Menu</span></button><nav class="menu" id="beheer-menu"><div class="menu-groep"><button type="button" class="menu-groep-label" data-groep="0" aria-expanded="false">Mijn RC045</button><div class="menu-groep-items" id="menu-groep-items-0" hidden><button type="button" class="menu-item" data-tab="mijn">Mijn RC045</button></div></div><div class="menu-groep"><button type="button" class="menu-groep-label" data-groep="1" aria-expanded="false">Ledenadministratie</button><div class="menu-groep-items" id="menu-groep-items-1" hidden><button type="button" class="menu-item" data-tab="leden">Leden</button></div></div></nav><div class="beheer-inhoud"><div class="tab-paneel" id="tab-mijn"><div class="kaart"><h1>Mijn RC045</h1></div></div><div class="tab-paneel" id="tab-leden"><div class="kaart"><h1>Leden</h1><div class="melding ok" role="status" tabindex="-1" data-leden-feedback>Fictieve opslag geslaagd.</div></div></div></div></div></main><script src="/paneel.js"></script></body></html>`}));
   await page.goto(base+'/__leden-feedback-fixture#leden',{waitUntil:'domcontentloaded'});
   assert.equal(await page.locator('.menu-groep-label[data-groep="1"]').getAttribute('aria-expanded'),'true','Actieve ledengroep geopend');
   assert.equal(await page.locator('[data-tab="leden"]').getAttribute('aria-current'),'page');
   assert.ok(await page.locator('[data-leden-feedback]').evaluate(el=>document.activeElement===el),'Serverfeedback krijgt focus');
   if(await page.locator('#beheer-menu-knop').isVisible())await page.locator('#beheer-menu-knop').click();
   await page.locator('.menu-groep-label[data-groep="0"]').click();
   await page.locator('[data-tab="mijn"]').click();
   assert.ok(await page.locator('#tab-mijn h1').evaluate(el=>document.activeElement===el),'Focus naar nieuw zichtbaar tabblad');
   assert.ok(await page.locator('[data-leden-feedback]').isHidden(),'Andere feedback niet zichtbaar');
   await page.reload({waitUntil:'domcontentloaded'});
   assert.ok(await page.locator('[data-leden-feedback]').evaluate(el=>document.activeElement!==el),'Verborgen feedback krijgt geen focus');
   // Werkelijke CMS-navigatie en overzicht met beperkte rechten en fictieve inhoud.
   const cmsMarkup=execFileSync('php',['-r','define("RC045_BEHEER_MODULES",true); require "beheer-overzicht.php"; $tabs=["agenda","nieuws"]; rc045BeheerMenu($tabs,["agenda"=>"Agenda","nieuws"=>"Nieuws","seo"=>"SEO","log"=>"Log"]); rc045BeheerOverzicht($tabs,[],"PRIVE-MEDEDELING",[["title"=>["nl"=>"Testbericht"]]],[["title"=>["nl"=>"Testactiviteit"],"date"=>"2099-01-01"]],[["actie"=>"PRIVE-LOG"]]);'],{encoding:'utf8'});
   assert.ok(!cmsMarkup.includes('PRIVE-LOG')&&!cmsMarkup.includes('PRIVE-MEDEDELING')&&!cmsMarkup.includes('data-tab="seo"')&&!cmsMarkup.includes('data-tab="statistieken"'),'Overzicht toont geen onbevoegde gegevens of links');
   await page.route(base+'/__cms-overzicht-fixture',route=>route.fulfill({contentType:'text/html',body:'<!doctype html><html lang="nl"><head><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="/paneel.css"></head><body><main class="wrap"><div class="beheer-layout"><button id="beheer-menu-knop" class="beheer-menu-knop"><span id="beheer-menu-huidig">Menu</span></button>'+cmsMarkup.replace('</nav>','</nav><div class="beheer-inhoud">')+'<div class="tab-paneel" id="tab-agenda"><h1>Agenda</h1><form method="post"><label for="cms-test-agenda">Activiteit</label><input id="cms-test-agenda" name="title" value="Oorspronkelijk"><button type="submit">Agenda opslaan</button></form></div><div class="tab-paneel" id="tab-nieuws"><h1>Nieuws</h1><form method="post"><input name="title" value="Nieuws"><button type="submit">Nieuws opslaan</button></form></div></div></div></main><script src="/paneel.js"></script></body></html>'}));
   await page.goto(base+'/__cms-overzicht-fixture',{waitUntil:'domcontentloaded'});
   assert.ok(await page.locator('#tab-overzicht').isVisible(),'Overzicht is startpagina');
   assert.ok(await page.locator('#tab-overzicht').innerText().then(s=>s.includes('Testactiviteit')),'Komende activiteit zichtbaar');
   for(const theme of ['licht','donker']){
     await page.evaluate(theme=>document.documentElement.dataset.thema=theme,theme);
     assert.ok(await page.evaluate(()=>document.documentElement.scrollWidth<=document.documentElement.clientWidth+2),'CMS overzicht overflow '+theme);
   }
   assert.equal(await page.locator('[data-tab="overzicht"]').getAttribute('aria-current'),'page');
   await page.locator('.cms-taak[data-cms-tab="agenda"]').click();
   assert.ok(await page.locator('#tab-agenda').isVisible(),'Taaklink opent juiste tab');
   assert.equal(await page.locator('.menu-groep-label[data-groep="dagelijks"]').getAttribute('aria-expanded'),'true','Actieve groep opent');
   assert.equal(await page.locator('[data-tab="agenda"]').getAttribute('aria-current'),'page');
   await page.locator('#cms-test-agenda').fill('Gewijzigd');
   assert.ok(await page.locator('#tab-agenda .cms-dirty-note').isVisible(),'Niet-opgeslagen wijzigingen zichtbaar');
   assert.ok(await page.locator('[data-tab="agenda"]').evaluate(el=>el.classList.contains('cms-tab-dirty')),'Menu toont conceptstatus');
   let confirmed=false;
   page.once('dialog',async dialog=>{confirmed=true;await dialog.dismiss();});
   assert.equal(await page.locator('#tab-nieuws form').evaluate(form=>form.dispatchEvent(new Event('submit',{bubbles:true,cancelable:true}))),false,'Andere opslag kan worden geannuleerd');
   assert.ok(confirmed,'Waarschuwing voor ander formulier');
   await page.locator('#cms-test-agenda').fill('Oorspronkelijk');
   assert.ok(await page.locator('#tab-agenda .cms-dirty-note').isHidden(),'Terugzetten oorspronkelijke waarde wist waarschuwing');
   await page.reload({waitUntil:'domcontentloaded'});
   assert.ok(await page.locator('#tab-agenda').isVisible(),'Hash blijft werken bij herladen');
   if(await page.locator('#beheer-menu-knop').isVisible()) await page.locator('#beheer-menu-knop').click();
   await page.locator('[data-tab="overzicht"]').click();
   assert.ok(await page.locator('#tab-overzicht').isVisible(),'Terug naar overzicht via menu');
   if(await page.locator('#beheer-menu-knop').isVisible()) await page.locator('#beheer-menu-knop').click();
   const daily=page.locator('.menu-groep-label[data-groep="dagelijks"]');
   if(await daily.getAttribute('aria-expanded')!=='true')await daily.click();
   await daily.click(); await daily.click();
   await page.reload({waitUntil:'domcontentloaded'});
   assert.equal(await daily.getAttribute('aria-expanded'),'true','Menustand onthouden tijdens sessie');
   // Fictieve beheerevents onder een afdwingende script-CSP; geen echte POST.
   await page.route(base+'/__csp-admin-fixture',route=>route.fulfill({
     contentType:'text/html; charset=utf-8',
     headers:{'Content-Security-Policy':"default-src 'self'; base-uri 'self'; object-src 'none'; script-src 'self'; style-src 'self'; font-src 'self'; img-src 'self' data: blob:; connect-src 'self'; frame-src 'none'; media-src 'self' blob:; worker-src 'self' blob:; form-action 'self'; frame-ancestors 'none'"},
     body:`<!doctype html><html lang="nl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="/paneel.css"></head><body>
       <button type="button" data-item-lijst="agenda-lijst" data-item-label="Kaart" id="csp-add">Toevoegen</button>
       <div id="agenda-lijst"><div class="item-blok"><span class="item-blok-nr">Kaart 1</span><input name="agenda[0][titel]"><input type="checkbox" data-agenda-afgelopen name="agenda[0][past]"><span class="afgelopen-badge" hidden>Afgelopen</span></div></div>
       <textarea id="csp-textarea" data-paneel-opmaak="tekst-60"></textarea>
       <div class="fotoboek-foto-blok"><div class="fotoboek-video-thumb" id="csp-poster"><img src="/images/crawlergroen.jpg" alt=""><span aria-hidden="true">▶</span></div></div>
       <input id="csp-album" type="checkbox" data-confirm-check="Album O'Connor verwijderen?">
       <form id="csp-delete" data-confirm="Gebruiker O'Connor verwijderen?"><button type="submit">Verwijderen</button></form>
       <form id="csp-commission" data-confirm="Commissies verwijderen?" data-confirm-if-checked="1"><input type="checkbox" id="csp-selected"></form>
       <form id="csp-repeat" method="post"><input type="hidden" name="formulier" value="leden_opslaan"><button type="submit" name="test_submitter" value="save">Opslaan</button></form>
       <form id="csp-export" method="post"><input type="hidden" name="formulier" value="leden_export"><button type="submit">Download CSV</button></form>
       <script src="/paneel.js"></script></body></html>`
   }));
   await page.goto(base+'/__csp-admin-fixture',{waitUntil:'domcontentloaded'});
   await page.waitForFunction(()=>!!document.querySelector('link[rel=stylesheet]').sheet);
   assert.equal(await page.locator('#csp-textarea').evaluate(el=>getComputedStyle(el).minHeight),'60px','Externe veldopmaak onder CSP');
   assert.ok(await page.locator('#agenda-lijst .afgelopen-badge').isHidden(),'Onafgeronde agenda heeft geen badge');
   await page.waitForFunction(()=>document.querySelector('#csp-poster img').naturalWidth>0);
   const poster=await page.locator('#csp-poster').evaluate(el=>{
     const image=el.querySelector('img'),rect=el.getBoundingClientRect(),img=image.getBoundingClientRect();
     return {width:rect.width,height:rect.height,imageWidth:img.width,imageHeight:img.height,fit:getComputedStyle(image).objectFit};
   });
   assert.equal(poster.width,poster.height,'Vierkante videoposter');
   assert.ok(Math.abs(poster.width-poster.imageWidth)<=2&&Math.abs(poster.height-poster.imageHeight)<=2,'Poster vult dezelfde tegel');
   assert.equal(poster.fit,'cover','Poster behoudt uitsnede');
   await page.locator('#csp-add').click();
   assert.equal(await page.locator('#agenda-lijst .item-blok').count(),2,'Kaart toevoegen zonder inline JavaScript');
   await page.locator('#agenda-lijst .item-blok').last().locator('[data-agenda-afgelopen]').check();
   assert.ok(await page.locator('#agenda-lijst .item-blok').last().evaluate(el=>el.classList.contains('is-afgelopen')),'Gekloonde kaart reageert op wijziging');
   const lastAgenda=page.locator('#agenda-lijst .item-blok').last();
   assert.ok(await lastAgenda.locator('.afgelopen-badge').isVisible(),'Afgelopen-badge wordt zichtbaar');
   await lastAgenda.locator('[data-agenda-afgelopen]').uncheck();
   assert.ok(await lastAgenda.locator('.afgelopen-badge').isHidden(),'Afgelopen-badge verdwijnt opnieuw');
   page.once('dialog',async dialog=>{assert.equal(dialog.message(),"Album O'Connor verwijderen?");await dialog.dismiss();});
   await page.locator('#csp-album').click();
   assert.equal(await page.locator('#csp-album').isChecked(),false,'Annuleren maakt albumvinkje ongedaan');
   // Firefox can perform a real form submission even for a synthetic submit
   // event. Observe the production capture listener first, then prevent the
   // default action at the form itself. A rejected confirmation must never
   // reach that listener. This keeps the complete CSP enabled and tests the
   // original confirmation path without allowing a navigation or request.
   async function probeAdminSubmit(selector,decision,message) {
     const dialogs=[];
     const handle=async dialog=>{
       dialogs.push(dialog.message());
       if(decision==='accept')await dialog.accept();
       else await dialog.dismiss();
     };
     page.on('dialog',handle);
     try {
       const result=await page.locator(selector).evaluate(form=>{
         let reached=false,allowed=false;
         const observe=event=>{
           reached=true;
           allowed=!event.defaultPrevented;
           event.preventDefault();
         };
         form.addEventListener('submit',observe,{once:true});
         try {
           const event=new Event('submit',{bubbles:true,cancelable:true});
           form.dispatchEvent(event);
           return {reached,allowed,prevented:event.defaultPrevented};
         } finally {
           form.removeEventListener('submit',observe);
         }
       });
       assert.equal(result.prevented,true,'Fixture mag nooit echt verzenden');
       assert.deepEqual(dialogs,message?[message]:[],'Verwachte bevestigingsvensters');
       assert.equal(page.url(),base+'/__csp-admin-fixture','Geen navigatie door fictieve verzending');
       return result.reached&&result.allowed;
     } finally {page.off('dialog',handle);}
   }
   assert.equal(await probeAdminSubmit('#csp-delete','dismiss',"Gebruiker O'Connor verwijderen?"),false,'Geannuleerde verwijderactie wordt gestopt');
   assert.equal(await probeAdminSubmit('#csp-delete','accept',"Gebruiker O'Connor verwijderen?"),true,'Bevestigde verwijderactie blijft toegestaan');
   assert.equal(await probeAdminSubmit('#csp-commission',null,null),true,'Geen bevestiging zonder aangevinkte commissie');
   await page.locator('#csp-selected').check();
   assert.equal(await probeAdminSubmit('#csp-commission','dismiss','Commissies verwijderen?'),false,'Commissieverwijdering kan worden geannuleerd');
   // Observeer na de window-listeners; voorkom altijd de echte POST.
   const repeat=await page.locator('#csp-repeat').evaluate(form=>{
     const button=form.querySelector('button');
     function probe(){
       let allowed=false;
       const observe=event=>{allowed=!event.defaultPrevented;event.preventDefault();};
       window.addEventListener('submit',observe,{once:true});
       try {
         const event=new SubmitEvent('submit',{bubbles:true,cancelable:true,submitter:button});
         form.dispatchEvent(event);
         if(!event.defaultPrevented)throw Error('Fixture mag niet werkelijk verzenden');
         return allowed;
       }finally{window.removeEventListener('submit',observe);}
     }
     const first=probe(),second=probe();
     const feedback=form.querySelector('[role="status"]');
     const state={first,second,disabled:button.disabled,aria:button.getAttribute('aria-disabled'),
       name:button.name,value:button.value,note:feedback?.textContent};
     window.dispatchEvent(new Event('pageshow'));
     state.restored=button.getAttribute('aria-disabled')===null&&!form.querySelector('[role="status"]');
     state.retry=probe();
     return state;
   });
   assert.deepEqual(repeat,{first:true,second:false,disabled:false,aria:'true',name:'test_submitter',value:'save',note:'Bezig met verwerken… Wacht op de terugmelding.',restored:true,retry:true},'Dubbele POST geweerd, herstel en submitter behouden');
   const exportsAllowed=await page.locator('#csp-export').evaluate(form=>{
     const allowed=[];
     for(let i=0;i<2;i++){
       const observe=event=>{allowed.push(!event.defaultPrevented);event.preventDefault();};
       window.addEventListener('submit',observe,{once:true});
       try{form.dispatchEvent(new SubmitEvent('submit',{bubbles:true,cancelable:true,submitter:form.querySelector('button')}));}
       finally{window.removeEventListener('submit',observe);}
     }
     return allowed;
   });
   assert.deepEqual(exportsAllowed,[true,true],'CSV-export blijft herhaalbaar');
   // Werkelijke referentietabel, fictieve vastgestelde en voorlopige bedragen.
   const rekenMarkup=execFileSync('php',['-r','require "paneel-hulp.php"; define("RC045_BEHEER_MODULES",true); $toegestaneTabs=["rekentabel"]; require "beheer-rekentabel.php"; $rt=rekentabelNormaliseer([],new DateTimeImmutable("2026-12-01")); rc045RekentabelToon($rt,$maandNamen,12);'],{encoding:'utf8'});
   await page.route(base+'/__cms-reken-fixture',route=>route.fulfill({contentType:'text/html; charset=utf-8',body:'<!doctype html><html lang="nl"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="/paneel.css"></head><body><main class="wrap"><div class="beheer-layout"><div class="beheer-inhoud">'+rekenMarkup+'</div></div></main></body></html>'}));
   await page.goto(base+'/__cms-reken-fixture');
   assert.equal(await page.evaluate(()=>document.characterSet),'UTF-8','Referentietabel fixture gebruikt UTF-8');
   assert.equal(await page.locator('[data-reken-jaar="2026"] [data-reken-totaal="jeugd"]').textContent(),'€68');
   assert.equal(await page.locator('[data-reken-jaar="2026"] [data-reken-totaal="volwassenen"]').textContent(),'€125');
   assert.equal(await page.locator('[data-reken-jaar="2027"] .cms-reken-totaal .cms-reken-voorlopig').count(),2,'December 2028-tarief voorlopig');
   for(const theme of ['licht','donker']){
     await page.evaluate(theme=>document.documentElement.dataset.thema=theme,theme);
     assert.ok(await page.evaluate(()=>document.documentElement.scrollWidth<=document.documentElement.clientWidth+2),'Referentietabel overflow '+theme);
   }
   // Werkelijke statistiekencomponent, zonder een API-sleutel of externe requests.
   const statsMarkup=execFileSync('php',['-r','define("RC045_BEHEER_MODULES",true); $toegestaneTabs=["statistieken"]; require "beheer-statistieken.php"; $data=rc045StatsData(7,static fn($q)=>["current"=>["total"=>12,"stats"=>[["day"=>"2026-01-01","daily"=>12]]],"previous"=>["total"=>8],"hits"=>["hits"=>[["path"=>"/".str_repeat("lang",100),"count"=>12]]],"toprefs"=>["stats"=>[]]]); rc045StatsRender(true,7,$data);'],{encoding:'utf8'});
   await page.route(base+'/__stats-fixture',route=>route.fulfill({contentType:'text/html; charset=utf-8',body:'<!doctype html><html lang="nl"><head><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="/paneel.css"></head><body><main class="wrap">'+statsMarkup.replace('class="tab-paneel"','class="tab-paneel" style="display:flex"')+'</main></body></html>'}));
   await page.goto(base+'/__stats-fixture',{waitUntil:'domcontentloaded'});
   assert.equal(await page.locator('#stats-total').textContent(),'12');
   assert.equal(await page.locator('#stats-change').textContent(),'+50,0%');
   assert.equal(await page.locator('#stats-days').inputValue(),'7');
   assert.equal(await page.locator('#stats-days option').count(),4);
   assert.ok(await page.getByText('Geen gegevens voor deze periode.',{exact:true}).isVisible());
   assert.ok(await page.getByText('Niet beschikbaar. Probeer de statistieken opnieuw op te halen.',{exact:true}).first().isVisible());
   for(const theme of ['licht','donker']){
     await page.evaluate(theme=>document.documentElement.dataset.thema=theme,theme);
     assert.ok(await page.evaluate(()=>document.documentElement.scrollWidth<=document.documentElement.clientWidth+2),'Statistieken overflow '+theme);
   }
   await page.locator('#stats-days').focus();
   assert.ok(await page.locator('#stats-days').evaluate(el=>document.activeElement===el),'Statistiekfilter toetsenbordtoegang');
   // Google Search Console: dezelfde bestaande CMS-stijl, uitsluitend fixtures.
   const gscMarkup=execFileSync('php',['-r','define("RC045_BEHEER_MODULES",true); $toegestaneTabs=["statistieken"]; require "beheer-statistieken.php"; $data=rc045GscData(30,static fn($request)=>["data"=>["rows"=>[["clicks"=>12,"impressions"=>240,"ctr"=>0.05,"position"=>4.2]+(isset($request["dimensions"])?["keys"=>[str_repeat("test",100)]]:[])]]]); rc045GscRender(true,30,$data);'],{encoding:'utf8'});
   await page.route(base+'/__gsc-fixture',route=>route.fulfill({contentType:'text/html; charset=utf-8',body:'<!doctype html><html lang="nl"><head><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="/paneel.css"></head><body><main class="wrap">'+gscMarkup+'</main></body></html>'}));
   await page.goto(base+'/__gsc-fixture',{waitUntil:'domcontentloaded'});
   assert.equal(await page.locator('#gsc-clicks').textContent(),'12');
   assert.equal(await page.locator('#gsc-ctr').textContent(),'5,00%');
   assert.equal(await page.locator('#gsc-days').inputValue(),'30');
   assert.equal(await page.locator('.gsc-table').count(),3);
   for(const theme of ['licht','donker']){
     await page.evaluate(theme=>document.documentElement.dataset.thema=theme,theme);
     assert.ok(await page.evaluate(()=>document.documentElement.scrollWidth<=document.documentElement.clientWidth+2),'Search Console overflow '+theme);
   }
   await page.locator('#gsc-days').focus();
   assert.ok(await page.locator('#gsc-days').evaluate(el=>document.activeElement===el),'Google-filter toetsenbordtoegang');
   // Render the actual SEO CMS component with synthetic CI data, no login or live data.
   const seoFixturePhp='require "seo-head.php"; require "site-content.php"; define("RC045_BEHEER_MODULES",true); $toegestaneTabs=["seo"]; $homepageBestand=__DIR__."/data/homepage.json"; $csrfToken="fixture"; ';
   const seoMarkup=execFileSync('php',['-r',seoFixturePhp+'require "beheer-seo.php";'],{encoding:'utf8'});
   const returnedMarkup=execFileSync('php',['-r',seoFixturePhp+'$melding=["seo"=>"Testfout"]; $meldingType=["seo"=>"fout"]; $_POST=["seo_page"=>"index","seo"=>["titel"=>["nl"=>"Testconcept"],"omschrijving"=>["nl"=>"Conceptomschrijving"]]]; require "beheer-seo.php";'],{encoding:'utf8'});
   assert.ok(/id="seo-page-index"[^>]*open data-seo-return/.test(returnedMarkup),'Bewerkte SEO-pagina heropent na opslagfout');
   assert.ok(/id="seo-index-nl-title"[^>]*value="Testconcept"/.test(returnedMarkup),'SEO-concept blijft na opslagfout behouden');
   await page.route(base+'/__seo-design-fixture',route=>route.fulfill({contentType:'text/html',body:'<!doctype html><html lang="nl"><head><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="/paneel.css"></head><body><main class="wrap">'+seoMarkup+'</main><script src="/paneel.js"></script><script>document.getElementById("tab-seo").style.display="flex";</script></body></html>'}));
   await page.goto(base+'/__seo-design-fixture',{waitUntil:'domcontentloaded'});
   await page.locator('#seo-search').fill('homepage');
   assert.ok(await page.locator('#seo-page-index').isVisible(),'SEO zoeken op paginanaam');
   const homeCategory=await page.locator('#seo-page-index').getAttribute('data-seo-category');
   assert.ok(homeCategory,'Homepage heeft een categorie');
   assert.ok(await page.locator('#seo-category option').evaluateAll((options,value)=>options.some(o=>o.value===value),homeCategory),'Categorie van homepage staat in filter');
   await page.locator('#seo-category').selectOption({value:homeCategory});
   await page.locator('#seo-page-index > summary').click();
   await page.locator('#seo-index-nl-title').fill('Fixture SEO title');
   assert.equal(await page.locator('#seo-page-index [data-seo-preview="titel"][data-seo-lang="nl"]').textContent(),'Fixture SEO title');
   await page.locator('#seo-page-index [data-seo-language="en"]').click();
   assert.equal(await page.locator('#seo-page-index [data-seo-preview="titel"][data-seo-lang="en"]').textContent(),'Fixture SEO title','SEO preview NL fallback');
   assert.equal(await page.locator('#seo-page-index [data-seo-origin="titel"][data-seo-lang="en"]').textContent(),'Automatisch uit Nederlands');
   await page.locator('#seo-search').fill('Fixture SEO title');
   assert.equal(await page.locator('.seo-page:visible').count(),1,'SEO zoeken in effectieve titels');
   const otherCategory=await page.locator('#seo-category option').evaluateAll((options,current)=>options.map(o=>o.value).find(v=>v&&v!==current),homeCategory);
   assert.ok(otherCategory,'Testgegevens bevatten een tweede categorie');
   await page.locator('#seo-category').selectOption({value:otherCategory});
   assert.equal(await page.locator('.seo-page:visible').count(),0,'SEO categoriefilter');
   assert.ok(await page.locator('#seo-empty').isVisible(),'SEO lege resultaatmelding');
   await page.locator('#seo-category').selectOption('');
   await page.locator('#seo-search').fill('');
   await page.locator('#seo-status').selectOption('noindex');
   assert.equal(await page.locator('.seo-page:visible').count(),1,'SEO noindex-filter');
   await page.locator('#seo-status').selectOption('');
   await page.locator('#seo-search').fill('homepage');
   await page.locator('#seo-page-index [data-seo-language="nl"]').click();
   await page.locator('#seo-index-nl-title').fill('x'.repeat(70));
   assert.ok(await page.locator('#seo-page-index [data-seo-count="titel"][data-seo-lang="nl"]').evaluate(el=>el.classList.contains('seo-count-long')),'SEO lengtesignaal');
   await page.locator('#seo-index-image').selectOption('/images/crawlergroen.jpg');
   assert.equal(await page.locator('#seo-page-index [data-seo-image-preview]').getAttribute('src'),'images/crawlergroen.jpg');
   for(const theme of ['licht','donker']){
     await page.evaluate(theme=>document.documentElement.dataset.thema=theme,theme);
     assert.ok(await page.evaluate(()=>document.documentElement.scrollWidth<=document.documentElement.clientWidth+2),'SEO beheer overflow '+theme);
   }
   await context.close();
   console.log(engine+' '+name+': zeven pagina’s, NL/EN/DE, licht/donker geslaagd');
  }
 } finally {await browser.close();}
})().catch(err=>{console.error(err);process.exitCode=1;});
