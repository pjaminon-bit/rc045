const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');
const { execFileSync } = require('node:child_process');

const root = path.join(__dirname, '..');
const source = fs.readFileSync(path.join(root, 'aanmelden-page.js'), 'utf8');
const start = source.indexOf('  function bedragTekst(');
// The payment serializer is followed by the date parsing helpers, not an overlay.
const end = source.indexOf('  function geboortedatumNaarIso(', start);
assert.ok(start >= 0 && end > start);
const payload = source.slice(start, end);

function quote(birth, date) {
  const php = String.raw`
    require 'leden-opslag.php';
    require 'paneel-hulp.php';
    $date = new DateTimeImmutable($argv[1], new DateTimeZone('Europe/Amsterdam'));
    $old = ['jaar'=>2026,'jeugd_jaarbedrag'=>50,'senior_jaarbedrag'=>100,
      'jeugd_jaarbedrag_volgend'=>50,'senior_jaarbedrag_volgend'=>100,'tariefversie'=>2027];
    echo json_encode(rekentabelAanmelding(rekentabelNormaliseer($old,$date),$argv[2],$date));
  `;
  return JSON.parse(execFileSync('php', ['-r', php, date, birth], {cwd:root,encoding:'utf8'}));
}

class TestFormData extends Map {}

function fields(q) {
  const context = {
    FormData: TestFormData, Intl, Number, currentLang:'nl',
    i18n:{nl:{'contrib.jeugd':'Jeugd','contrib.senior':'Lid',
      'contrib.label':'Contributie','contrib.inschrijfkosten':'Inschrijfgeld',
      'contrib.totaal':'Totaal','contrib.niet_overmaken':'Nog niet overmaken','contrib.nu_overmaken':'Nu overmaken'}}
  };
  return vm.runInNewContext(payload +
    '\nformspreeGegevens([["volgend_bedrag","0.01"],["contributie","0.01"]], quote);',
    {...context,quote:q});
}

test('Formspree ontvangt de juiste definitieve 2027 bedragen vanuit de PHP-server', () => {
  for (const [birth, expected, youth] of [
    ['2000-01-01','115.00','Nee'], ['2015-01-01','58.00','Ja'],
    ['2010-07-01','115.00','Nee']
  ]) {
    const q = quote(birth, '2026-12-09');
    const f = fields(q);
    assert.equal(f.get('volgend_jaar'), 2027);
    assert.equal(f.get('volgend_bedrag'), expected);
    assert.equal(f.get('volgend_jeugdlid'), youth);
    assert.equal(f.get('volgend_nu_te_betalen'), 'Ja');
    assert.equal(f.get('contributie'), '0.00');
    assert.equal(f.get('totaalbedrag'), (Number(expected)+10).toFixed(2));
    assert.match(f.get('contributiebedrag'), /Nu overmaken/);
    assert.match(f.get('contributiebedrag'), new RegExp('2027.*'+Number(expected)));
  }
});
test('Formspree volgt in 2027 de bestaande pro-rataberekening', () => {
  for (const [birth, expected] of [['2000-01-01','105.00'],['2015-01-01','53.00']]) {
    const q = quote(birth, '2027-01-01');
    const f = fields(q);
    assert.equal(f.get('contributiejaar'), 2027);
    assert.equal(f.get('volgend_nu_te_betalen'), 'Nee');
    assert.equal(f.get('contributie'), expected);
    assert.equal(f.get('totaalbedrag'), (Number(expected)+10).toFixed(2));
  }
});
