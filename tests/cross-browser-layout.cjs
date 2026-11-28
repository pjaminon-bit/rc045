// Echte browserengines met desktop- en telefoonemulatie, zonder externe requests.
const assert=require('node:assert/strict');
const path=require('node:path');
const {chromium,firefox,webkit,devices}=require(path.join(process.env.RC045_BROWSER_TOOLS,'node_modules','playwright'));
const base='http://127.0.0.1:8123';
const engine=process.argv[2];
const browserType={chromium,firefox,webkit}[engine];
assert.ok(browserType,'Onbekende browserengine');
const pages=['index','aanmelden','baanreglement','fotoboek','media','ontstaan','bedankt'];
(async()=>{
 const browser=await browserType.launch({headless:true});
 try {
  const cases=[{name:'desktop',options:{viewport:{width:1440,height:900}}},{name:'smal',options:{viewport:{width:320,height:720}}}];
  if(engine==='webkit')cases.push({name:'iPhone',options:{...devices['iPhone 13']}});
  if(engine==='chromium')cases.push({name:'Android',options:{...devices['Pixel 7']}});
  for(const {name,options} of cases){
   const context=await browser.newContext({...options,reducedMotion:'reduce'});
   await context.route('**/*',route=>route.request().url().startsWith(base+'/')?route.continue():route.abort());
   const page=await context.newPage();
   for(const slug of pages){
    const res=await page.goto(base+'/'+slug+'.php',{waitUntil:'domcontentloaded'});
    assert.ok(res.ok(),slug+' HTTP '+res.status());
    await page.waitForFunction(()=>!!document.querySelector("link[href^='site-styles.php?v=']")?.sheet&&!!document.querySelector("link[href^='page-styles.php?page=']")?.sheet);
    await page.waitForFunction(()=>typeof window.setLang==='function');
    for(const lang of ['nl','de']){
     await page.evaluate(lang=>setLang(lang),lang);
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
      if(slug==='index'){assert.ok(m.phone>=45,label+' telefoonveld');assert.ok(m.location<=m.locationClient+2,label+' locatiepaneel');}
     }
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
      const overlay=await page.evaluate(()=>{const el=document.querySelector('.modal-overlay');el.classList.add('open');const r=el.querySelector('.modal-card').getBoundingClientRect();const result={top:r.top,bottom:r.bottom,height:innerHeight};el.classList.remove('open');return result});
      assert.ok(overlay.top>=-2&&overlay.bottom<=overlay.height+2,'Bevestiging buiten scherm '+JSON.stringify(overlay));
    }
    if(name!=='desktop'){
      await page.locator('#hamburger').click();
      assert.equal(await page.locator('#hamburger').getAttribute('aria-expanded'),'true','Mobiel menu opent');
      await page.locator('#hamburger').click();
      assert.equal(await page.locator('#hamburger').getAttribute('aria-expanded'),'false','Mobiel menu sluit');
    }
   }
   await context.close();
   console.log(engine+' '+name+': zeven pagina’s, NL/DE, licht/donker geslaagd');
  }
 } finally {await browser.close();}
})().catch(err=>{console.error(err);process.exitCode=1;});
