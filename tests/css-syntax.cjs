// Parseer de acht eigen publieke CSS-bestanden; radio, paneel en vendor vallen buiten scope.
const assert=require('node:assert/strict');
const fs=require('node:fs');
const path=require('node:path');
const postcss=require(path.join(process.env.RC045_BROWSER_TOOLS,'node_modules','postcss'));
const pages=['index','aanmelden','baanreglement','fotoboek','media','ontstaan','bedankt','landing'];
const files=['styles.css',...pages.map(p=>'page-styles/'+p+'.css')];
const roots=files.map(file=>postcss.parse(fs.readFileSync(file,'utf8'),{from:file}));
const tokens=new Set();
for(const root of roots)root.walkDecls(/^--/,d=>tokens.add(d.prop));
for(const root of roots){
  root.walkDecls(d=>{
    for(const m of d.value.matchAll(/var\(\s*(--[\w-]+)\s*\)/g))assert.ok(tokens.has(m[1]),d.source.input.file+': ontbrekende variabele '+m[1]);
  });
  root.walkRules(rule=>{
    const seen=new Set();
    rule.walkDecls(d=>{
      if(d.parent!==rule)return;
      const key=d.prop+'='+d.value+'!'+!!d.important;
      assert.ok(!seen.has(key),d.source.input.file+': dubbele declaratie '+rule.selector+' '+d.prop);
      seen.add(key);
    });
  });
}
console.log('CSS syntaxis, variabelen en identieke dubbele declaraties: '+files.length+' stylesheets geslaagd');
