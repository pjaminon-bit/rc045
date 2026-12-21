const test=require('node:test');
const assert=require('node:assert/strict');
const fs=require('node:fs');
const path=require('node:path');

const root=path.resolve(__dirname,'..');
const read=relative=>fs.readFileSync(path.join(root,relative),'utf8');
const pages=['index','aanmelden','baanreglement','fotoboek','media','ontstaan','bedankt'];

test('alle publieke pagina’s hebben één gedeelde en één eigen externe CSS-bron',()=>{
  for(const page of pages){
    const html=read(page+'.php');
    const shared='href="site-styles.php?v=';
    const own='href="page-styles.php?page='+page+'&amp;v=';
    assert.equal(html.split(shared).length-1,1,page+': geen unieke gedeelde stylesheet');
    assert.equal(html.split(own).length-1,1,page+': geen unieke pagina-CSS');
    assert.ok(html.indexOf(shared)<html.indexOf(own),page+': onjuiste cascadevolgorde');
    assert.doesNotMatch(html,/<style\b/i,page+': er staat nog pagina-CSS inline');
    const css=read('page-styles/'+page+'.css');
    assert.ok(css.length>500,page+': stylesheet leeg');
    assert.doesNotMatch(css,/<\?php|<\/style>/i,page+': HTML/PHP in CSS');
  }
});

test('alleen bestaande publieke pagina’s zijn opvraagbaar via de veilige CSS-router',()=>{
  const endpoint=read('page-styles.php');
  for(const page of pages) assert.ok(endpoint.includes("'"+page+"'"),'Pagina niet op whitelist: '+page);
  assert.match(endpoint,/in_array\(\$pagina,\s*\$toegestaan,\s*true\)/);
  assert.match(endpoint,/'\/page-styles\/'\s*\.\s*\$pagina/);
  assert.match(endpoint,/rc045CssCacheHeaders/);
  const cache=read('site-css-version.php');
  assert.match(cache,/Content-Type: text\/css/);
  assert.match(cache,/Cache-Control: public, max-age=31536000, immutable/);
  assert.match(cache,/Cache-Control: no-store/);
  assert.match(endpoint,/readfile\(\$bestand\)/);
});

test('gedeelde hero-geometrie is één keer gedefinieerd en achtergronden blijven pagina-specifiek',()=>{
  const shared=read('styles.css');
  const hero=shared.match(/\.page-hero-bg\s*\{([^}]+)\}/);
  assert.ok(hero,'Gemeenschappelijke hero-achtergrond ontbreekt');
  for(const property of ['position: absolute','top: -80px','bottom: -80px','background-size: cover','opacity: 0.35']){
    assert.ok(hero[1].includes(property),'Hero eigenschap ontbreekt: '+property);
  }
  for(const page of ['aanmelden','baanreglement']){
    const css=read('page-styles/'+page+'.css');
    assert.doesNotMatch(css,/\.page-hero-bg\s*\{/);
    assert.doesNotMatch(css,/hero-achtergrond\.jpg/);
  }
  for(const [page,image] of [['fotoboek','crawlercollage.jpg'],['media','crawlergroep.jpg'],['ontstaan','crawlergroen.jpg']]){
    const css=read('page-styles/'+page+'.css');
    assert.match(css,new RegExp('background-image:\\s*url\\([\\x27\\x22]?images/'+image.replace('.','\\.')+'[\\x27\\x22]?\\)'));
    assert.doesNotMatch(css,/top:\s*-80px|background-size:\s*cover/,'Hero-geometrie opnieuw gedefinieerd op '+page);
  }
});

test('functionele toestandsstijlen zijn behouden',()=>{
  const homepage=read('page-styles/index.css');
  assert.doesNotMatch(homepage,/\.reveal\b|@keyframes (?:cardDrop|navActivate)/);
  assert.doesNotMatch(read('homepage.js'),/revealObserver|agendaObserver/);
  for(const name of ['homepage.js','aanmelden.php','baanreglement.php','fotoboek.php','media.php','ontstaan.php','baanreglement-page.js','media-page.js','ontstaan-page.js','landing-page.js','content-detail-page.js','aanmelden-page.js','bedankt-page.js','fotoboek-page.js','fotoboek-lightbox.js','fotoboek-legacy.js'])assert.doesNotMatch(read(name),/heroBg\.style\.transform/,name+' parallax');
  assert.match(read('styles.css'),/@keyframes navJoinGlow/);
  assert.match(homepage,/\.carousel-slide-bg/);
  assert.match(homepage,/\.contact-grid/);
  const aanmelden=read('page-styles/aanmelden.css');
  assert.match(aanmelden,/\.faq-question:focus-visible/);
  assert.match(aanmelden,/\.faq-item\.open/);
  assert.match(aanmelden,/@media\s*\(max-width:\s*1000px\),\s*\(pointer:\s*coarse\)/);
  const fotoboek=read('page-styles/fotoboek.css');
  assert.match(fotoboek,/\.photo-grid/);
  const bedankt=read('page-styles/bedankt.css');
  assert.match(bedankt,/\.bedankt-card/);
});

test('alle zeven publieke pagina’s gebruiken één footer met dezelfde componenten',()=>{
  const footer=read('site-footer.php');
  for(const page of ['index','aanmelden','bedankt','baanreglement','fotoboek','media','ontstaan']){
    const html=read(page+'.php');
    assert.ok(html.includes("require __DIR__ . '/site-footer.php';"),page);
    assert.doesNotMatch(html,/<footer\b/);
  }
  for(const id of ['footer-brand-text','footer-nav-title','footer-join-title','footer-sponsors-title','sponsors-grid','footer-sponsors-cta','footer-year','footer-credit-text']){
    assert.ok(footer.includes('id="'+id+'"'),'Footer mist '+id);
  }
  for(const cls of ['footer-inner','footer-top','footer-sponsors','footer-bottom'])assert.ok(footer.includes('class="'+cls+'"'));
  const own=read('page-styles/bedankt.css');
  assert.doesNotMatch(own,/\.footer\s*\{/);
  assert.match(own,/\.iban-card\s*\{[^}]+var\(--gold-light\)/);
  assert.match(own,/\.iban-number-row\s*\{[^}]*flex-wrap:\s*wrap/);
});

test('landingspagina’s delen één geversioneerde pagina-CSS',()=>{
  const html=read('site-landing.php');
  const shared='href="site-styles.php?v=';
  const own='href="page-styles.php?page=landing&amp;v=';
  assert.equal(html.split(shared).length-1,1);
  assert.equal(html.split(own).length-1,1);
  assert.ok(html.indexOf(shared)<html.indexOf(own));
  assert.doesNotMatch(html,/<style\b/i);
  assert.ok(read('page-styles.php').includes("'landing'"));
  const css=read('page-styles/landing.css');
  assert.ok(css.length>500);
  assert.doesNotMatch(css,/<\?php|<\/style>/i);
});


test('publieke pagina’s laden uitvoerbare code extern en houden PHP-data als JSON',()=>{
  const templates=[
    ['index','homepage.js',['rc045-i18n-data','rc045-home-content']],
    ['baanreglement','baanreglement-page.js',['rc045-i18n-data']],
    ['ontstaan','ontstaan-page.js',['rc045-i18n-data']],
    ['media','media-page.js',['rc045-i18n-data','rc045-media-views']],
    ['site-landing','landing-page.js',['rc045-i18n-data','rc045-guest-notes']],
    ['site-content-detail','content-detail-page.js',['rc045-i18n-data','rc045-content-views']],
    ['aanmelden','aanmelden-page.js',['rc045-i18n-data','rc045-registration-tariffs','rc045-registration-faq']],
    ['bedankt','bedankt-page.js',['rc045-i18n-data','rc045-payment-year','rc045-payment-years']],
    ['fotoboek','fotoboek-page.js',['rc045-i18n-data','rc045-album-views','rc045-album-missing']]
  ];
  for(const [page,script,ids] of templates){
    const html=read(page+'.php');
    const blocks=[...html.matchAll(/<script\b([^>]*)>([\s\S]*?)<\/script>/gi)];
    for(const [,attrs] of blocks){
      assert.ok(/\bsrc=/.test(attrs)||/\btype="application\/(?:ld\+)?json"/.test(attrs),page+': uitvoerbaar inline script');
    }
    const source=read(script);
    assert.ok(html.includes('src="'+script+'?v='),page+': extern script ontbreekt');
    for(const id of ids){
      const marker='<script type="application/json" id="'+id+'">';
      assert.equal(html.split(marker).length-1,1,page+': data-eiland '+id);
      assert.ok(html.indexOf(marker)<html.indexOf('src="'+script+'?v='),page+': data moet eerst beschikbaar zijn');
      assert.ok(source.includes("JSON.parse(document.getElementById('"+id+"').textContent)"),page+': data niet gelezen uit JSON');
    }
    assert.doesNotMatch(source,/<\?php|<\?=/,page+': PHP in JavaScript');
  }
});


test('fotoboek behoudt vroege albumredirect en lokale PhotoSwipe-module',()=>{
  const html=read('fotoboek.php');
  assert.ok(html.includes('src="fotoboek-legacy.js?v='));
  assert.ok(html.indexOf('src="fotoboek-legacy.js?v=')<html.indexOf('</head>'));
  assert.ok(html.includes('<script type="module" src="fotoboek-lightbox.js?v='));
  assert.match(read('fotoboek-legacy.js'),/window\.location\.replace\(target\.href\)/);
  assert.ok(read('fotoboek-lightbox.js').includes('./vendor/photoswipe/photoswipe-lightbox.esm.min.js'));
});


test('publieke templates hebben geen inline style-attributen',()=>{
  for(const name of [...pages,'site-landing','site-content-detail','site-nav','site-footer','site-content','site-image']){
    assert.doesNotMatch(read(name+'.php'),/\bstyle\s*=\s*['"]/i,name);
  }
  const css=read('page-styles/index.css');
  assert.match(css,/\.announce-bar\.is-hidden\s*[,\s]/);
  assert.match(css,/\.actueel-hours\.is-visible\s*\{\s*display:\s*block/);
  assert.match(css,/\.contact-form \.melding\s*\{\s*display:\s*none/);
  assert.match(read('homepage.js'),/classList\.toggle\('is-hidden',\s*!content\.nieuws\.trim\(\)\)/);
});


test('legacy albumredirect wacht tot het oorspronkelijke document gereed is',()=>{
  const vm=require('node:vm');
  const source=read('fotoboek-legacy.js');
  for(const [suffix,lang,expected] of [
    ['#album=seo-fixture','nl','?album=seo-fixture'],
    ['?lang=en#album=seo-fixture','en','?album=seo-fixture&lang=en'],
    ['?lang=de#album=test%20album','de','?album=test+album&lang=de'],
    ['#album=%ZZ','nl',null],
    ['?album=seo-fixture','nl',null]
  ]){
    const events={}, redirects=[];
    const location=new URL('https://rc045.nl/fotoboek.html'+suffix);
    location.replace=target=>redirects.push(target);
    const document={readyState:'loading',documentElement:{lang},addEventListener:(name,fn)=>{events[name]=fn;}};
    const window={location,addEventListener:(name,fn)=>{events[name]=fn;}};
    vm.runInNewContext(source,{URL,document,window});
    assert.equal(redirects.length,0,'Geen redirect terwijl HTML nog wordt verwerkt');
    assert.equal(typeof events.DOMContentLoaded,'function');
    document.readyState='interactive';
    events.DOMContentLoaded();
    assert.deepEqual(redirects,expected===null?[]:['https://rc045.nl/fotoboek.html'+expected]);
  }
});


test('ledenfilters houden bulkselectie beperkt tot zichtbare leden',()=>{
  const vm=require('node:vm');
  const source=read('paneel.js');
  const start=source.indexOf('    // ===== Zoeken en filteren in de ledenlijst =====');
  const end=source.indexOf('      // ===== "Gebruik X" knop bij het lidnummer =====',start);
  assert.ok(start>=0&&end>start,'Ledenlijstblok aanwezig');
  const block=source.slice(start,end)+'    })();';
  function element(value=''){
    const events={};
    return {value,checked:false,hidden:false,disabled:false,indeterminate:false,style:{},textContent:'',
      addEventListener(name,fn){events[name]=fn;},fire(name){events[name]();}};
  }
  const attrs=[
    {'data-zoek':'test anna','data-status':'actief','data-contributie':'betaald','data-rol':' bestuur '},
    {'data-zoek':'test bob','data-status':'actief','data-contributie':'open','data-rol':' geen '},
    {'data-zoek':'test charlie','data-status':'nieuw','data-contributie':'open','data-rol':' geen '}
  ];
  const rows=attrs.map(a=>({hidden:false,getAttribute:key=>a[key]||''}));
  const checks=rows.map((row,i)=>Object.assign(element('fixture-'+i),{closest:()=>row}));
  const ids={'leden-zoek':element(),'leden-filter-status':element(),'leden-filter-contributie':element(),
    'leden-filter-rol':element(),'leden-geen-resultaat':element(),'leden-filter-telling':element(),
    'leden-select-alles':element(),'leden-bulk-balk':element(),'leden-bulk-telling':element(),'leden-bulk-ids':element()};
  ids['leden-tabel']={querySelectorAll:s=>s==='tbody tr'?rows:s==='.leden-select-vink'?checks:[],
    querySelector:()=>({addEventListener(){},appendChild(){}})};
  const document={getElementById:id=>ids[id]||null,querySelectorAll:()=>[]};
  vm.runInNewContext(block,{document,localStorage:{getItem:()=>null},window:{}});
  const all=ids['leden-select-alles'],selected=ids['leden-bulk-ids'],bar=ids['leden-bulk-balk'];
  all.checked=true;all.fire('change');
  assert.equal(selected.value,'fixture-0,fixture-1,fixture-2');
  ids['leden-filter-status'].value='actief';ids['leden-filter-status'].fire('change');
  assert.equal(selected.value,'fixture-0,fixture-1','Verborgen lid mag niet in bulkverzoek zitten');
  assert.equal(checks[2].checked,false);
  assert.equal(all.checked,true);
  checks[0].checked=false;checks[0].fire('change');
  assert.equal(all.checked,false);assert.equal(all.indeterminate,true);
  checks[0].checked=true;checks[0].fire('change');
  assert.equal(all.checked,true);assert.equal(all.indeterminate,false);
  ids['leden-filter-status'].value='';ids['leden-filter-status'].fire('change');
  assert.equal(all.indeterminate,true,'Herstelde rij blijft ongeselecteerd');
  assert.equal(selected.value,'fixture-0,fixture-1');
  ids['leden-filter-contributie'].value='betaald';ids['leden-filter-contributie'].fire('change');
  assert.equal(selected.value,'fixture-0');
  ids['leden-filter-rol'].value='geen';ids['leden-filter-rol'].fire('change');
  assert.equal(selected.value,'');assert.equal(bar.style.display,'none');
  assert.equal(all.checked,false);assert.equal(all.indeterminate,false);assert.equal(all.disabled,true);
  assert.equal(ids['leden-geen-resultaat'].hidden,false);
  ids['leden-filter-rol'].value='';ids['leden-filter-contributie'].value='';
  ids['leden-filter-contributie'].fire('change');
  assert.equal(all.disabled,false);assert.equal(selected.value,'');
  all.checked=true;all.fire('change');
  ids['leden-zoek'].value='charlie';ids['leden-zoek'].fire('input');
  assert.equal(selected.value,'fixture-2');assert.equal(all.checked,true);
  assert.equal(ids['leden-filter-telling'].textContent,'1 van 3 leden zichtbaar');
  all.checked=false;all.fire('change');
  assert.equal(selected.value,'');assert.equal(bar.style.display,'none');
});


test('ledenpaneel toont actieve menugroep en focust alleen relevante formulierfeedback',()=>{
  const vm=require('node:vm');
  const source=read('paneel.js');
  const start=source.indexOf('      // De lijst met tabbladen komt uit de menuknoppen zelf.');
  const end=source.indexOf('    })();',start);
  assert.ok(start>=0&&end>start);
  function run(hash,mode){
    let focused=null;
    function element(id,attrs={}){
      const events={},classes=new Set();
      return {id,hidden:false,textContent:id,style:{},classList:{toggle:(k,on)=>{if(on)classes.add(k);else classes.delete(k);},remove:k=>classes.delete(k)},getAttribute:k=>attrs[k]??null,setAttribute:(k,v)=>{attrs[k]=v;},removeAttribute:k=>delete attrs[k],hasAttribute:k=>k in attrs,addEventListener:(k,fn)=>{events[k]=fn;},fire:k=>events[k](),focus(){focused=id;},scrollIntoView(){}};
    }
    const names=['mijn','leden'],ids={},btns=[],labels=[],panels=[];
    for(const [i,name] of names.entries()){
      const label=element('label-'+name,{'data-groep':String(i),'aria-expanded':'false'});
      labels.push(label);
      ids['menu-groep-items-'+i]=element('items-'+name);ids['menu-groep-items-'+i].hidden=true;
      const btn=element(name,{'data-tab':name});btn.closest=()=>({querySelector:()=>label});btns.push(btn);
      const panel=element('tab-'+name),heading=element('kop-'+name),feedback=element('feedback-'+name);
      panel.querySelector=s=>s==='h1,h2'?heading:s==='[data-leden-feedback]'&&(name==='leden'||mode==='hidden')?feedback:null;
      if(name==='leden'&&mode==='none')panel.querySelector=s=>s==='h1,h2'?heading:null;
      ids[panel.id]=panel;panels.push(panel);
    }
    const global=mode==='csrf'?element('csrf'):null;
    const nav=element('beheer-menu');ids['beheer-menu']=nav;
    const document={getElementById:id=>ids[id]||null,querySelectorAll:s=>s==='.menu-item'?btns:s==='.menu-groep-label'?labels:[],querySelector:s=>s==='.wrap > [data-leden-feedback]'?global:null};
    vm.runInNewContext(source.slice(start,end),{document,location:{hash},history:{replaceState(){}},sessionStorage:{}});
    return {get focused(){return focused;},btns,labels,ids};
  }
  const active=run('#leden','success');
  assert.equal(active.labels[1].getAttribute('aria-expanded'),'true','Actieve ledengroep wordt geopend');
  assert.equal(active.ids['menu-groep-items-1'].hidden,false);
  assert.equal(active.btns[1].getAttribute('aria-current'),'page');
  assert.equal(active.focused,'feedback-leden');
  active.btns[0].fire('click');
  assert.equal(active.focused,'kop-mijn');
  assert.equal(active.btns[0].getAttribute('aria-current'),'page');
  assert.equal(active.btns[1].getAttribute('aria-current'),null);
  const none=run('#leden','none');
  assert.equal(none.focused,null,'Geen formulierfeedback: geen automatische focus');
  const other=run('#mijn','success');
  assert.equal(other.focused,null,'Feedback in verborgen tabblad krijgt geen focus');
  assert.equal(run('#leden','csrf').focused,'csrf','Globale sessiefout heeft voorrang');
  assert.equal(run('#onbekend','success').focused,null,'Onbekende hash valt veilig terug');
});

test('alle servermeldingen in ledenadministratie hebben semantische feedback en zijn focusbaar',()=>{
  const php=read('leden.php');
  const meldingen=php.match(/<div class="melding <\?php echo \$meldingType\['[a-z_]+'\][^>]*\?>"[^>]*>/g)||[];
  assert.equal(meldingen.length,15);
  for(const melding of meldingen){
    assert.ok(melding.includes('data-leden-feedback tabindex="-1" role="<?='));
    assert.ok(melding.includes("=== 'fout' ? 'alert' : 'status'"));
  }
});


test('native beheer-POST wordt eenmaal toegelaten en pas na terugkeer weer vrijgegeven',()=>{
  const vm=require('node:vm');
  const source=read('paneel.js');
  const marker='/* Prevent accidental repeat submissions of native administration POST forms. */';
  const start=source.indexOf(marker);
  const listeners={};
  function element(attrs={}){
    return {getAttribute:key=>attrs[key]??null,setAttribute:(key,value)=>{attrs[key]=value;},removeAttribute:key=>{delete attrs[key];}};
  }
  const window={addEventListener:(name,fn,capture)=>{listeners[name+':'+!!capture]=fn;}};
  const document={createElement:()=>Object.assign(element(),{remove(){this.removed=true;}})};
  if(start>=0)vm.runInNewContext(source.slice(start),{window,document});
  function form(action,options={}){
    const button=Object.assign(element(options.buttonAttrs||{}),{disabled:false,name:'named_action',value:'save'});
    const form=Object.assign(element(options.target?{target:options.target}:{}),{
      matches:()=>!options.get,querySelector:()=>action?{value:action}:null,
      querySelectorAll:()=>[button],appendChild(note){this.note=note;}
    });
    return {form,button};
  }
  function submit(f,prevented=false){
    const event={target:f.form,submitter:f.button,defaultPrevented:prevented,
      preventDefault(){this.defaultPrevented=true;},stopImmediatePropagation(){this.stopped=true;}};
    listeners['submit:true']?.(event);
    if(!event.stopped)listeners['submit:false']?.(event);
    return event;
  }
  const a=form('leden_opslaan'),b=form('nieuws'),c=form('leden_export');
  assert.equal(submit(a).defaultPrevented,false,'Eerste POST gaat door');
  assert.equal(submit(a).defaultPrevented,true,'Tweede POST wordt geblokkeerd');
  assert.equal(submit(a).stopped,true,'Geen tweede bevestiging of uploadhandler');
  assert.equal(a.button.getAttribute('aria-disabled'),'true');
  assert.equal(a.button.disabled,false,'Named submitter blijft onderdeel van POST');
  assert.equal(a.button.name,'named_action');assert.equal(a.button.value,'save');
  assert.equal(a.form.note.getAttribute('role'),'status');
  assert.match(a.form.note.textContent,/Bezig met verwerken/);
  assert.equal(submit(b,true).defaultPrevented,true,'Geannuleerde bevestiging');
  assert.equal(b.button.getAttribute('aria-disabled'),null);
  assert.equal(submit(b).defaultPrevented,false,'Na annuleren nog verzendbaar');
  for(const item of [c,form('inloggen'),form('uitloggen'),form('backup_herstellen'),form('leden_opslaan',{get:true}),form('leden_opslaan',{target:'_blank'}),form(null)]){
    assert.equal(submit(item).defaultPrevented,false);
    assert.equal(submit(item).defaultPrevented,false);
    assert.equal(item.button.getAttribute('aria-disabled'),null);
  }
  const existing=form('taak_opslaan',{buttonAttrs:{'aria-disabled':'false'}});
  submit(existing);
  const note=a.form.note;
  listeners['pageshow:false']();
  assert.equal(note.removed,true);
  assert.equal(a.button.getAttribute('aria-disabled'),null);
  assert.equal(existing.button.getAttribute('aria-disabled'),'false');
  assert.equal(submit(a).defaultPrevented,false,'Terug via bfcache: nieuwe verzending mogelijk');
});
test('foto-batch negeert nieuwe submit zolang de bestaande upload actief is',()=>{
  const source=read('paneel.js');
  const start=source.indexOf("    document.querySelectorAll('.fotoboek-album-form').forEach(function(form) {");
  const end=source.indexOf('    // ===== Agenda:',start);
  assert.ok(start>=0&&end>start);
  let listener;
  const form={addEventListener(name,fn){listener=fn;},querySelector(){throw Error('Actieve upload mag niet opnieuw worden gestart');}};
  require('node:vm').runInNewContext(source.slice(start,end),{document:{querySelectorAll:()=>[form]},fotoboekUploadBezig:true});
  let prevented=false;
  listener({preventDefault(){prevented=true;}});
  assert.equal(prevented,true);
});
