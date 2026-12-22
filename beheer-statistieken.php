<?php
// Read-only statistieken, uitsluitend binnen het geautoriseerde CMS.
if (!defined('RC045_BEHEER_MODULES') || !in_array('statistieken', $toegestaneTabs ?? [], true)) {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/beheer-search-console.php';

// Volledige UTC-dagen, dus geen vergelijking met een onvolledige vandaag.
function rc045StatsDays($value): ?int {
    return is_string($value) && in_array($value, ['1','7','30','365'], true) ? (int)$value : null;
}

function rc045StatsPeriods(int $days, ?DateTimeImmutable $now = null): array {
    if (!in_array($days, [1,7,30,365], true)) throw new InvalidArgumentException('Ongeldige periode.');
    $zone = new DateTimeZone('UTC');
    $today = ($now ?? new DateTimeImmutable('now', $zone))->setTimezone($zone)->setTime(0,0);
    $start = $today->modify('-'.$days.' days');
    $previous = $start->modify('-'.$days.' days');
    $range = static fn($from,$until) => [
        'start'=>$from->format('Y-m-d\TH:i:s\Z'),
        'end'=>$until->modify('-1 hour')->format('Y-m-d\TH:i:s\Z'),
    ];
    return ['current'=>$range($start,$today), 'previous'=>$range($previous,$start)];
}

function rc045StatsToken($value): ?string {
    return is_string($value) && preg_match('/^[A-Za-z0-9._~+\/=-]{1,512}$/D',$value) ? $value : null;
}

// GoatCounter staat vier verzoeken per seconde toe. Houd de totalen in
// de eerste groep, en wacht tussen groepen. Geen onbeperkte retries.
function rc045StatsFetchBatches(array $requests, callable $fetch, callable $pause): array {
    $result = []; $errors = [];
    foreach (array_chunk($requests,3,true) as $index=>$batch) {
        if ($index>0) $pause();
        $received = $fetch($batch);
        $errors += $received['_errors'] ?? [];
        unset($received['_errors']);
        $result += $received;
        if (in_array($errors['current'] ?? '', ['unauthorized','forbidden'],true)) break;
    }
    $result['_errors'] = $errors;
    return $result;
}

function rc045StatsFetch(string $token, array $requests): array {
    if (rc045StatsToken($token) === null) return ['_errors'=>['current'=>'unauthorized']];
    if (!function_exists('curl_multi_init')) return ['_errors'=>['current'=>'curl_missing']];
    return rc045StatsFetchBatches($requests,
        static fn($batch)=>rc045StatsFetchBatch($token,$batch),
        static fn()=>usleep(1100000));
}

// Alleen vaste, leesbare API-routes. Nooit een URL of header uit de browser.
function rc045StatsFetchBatch(string $token, array $requests): array {
    $allowed = ['total','hits','toprefs','locations','sizes','languages','systems'];
    $multi = curl_multi_init();
    $handles = []; $bodies = []; $errors = [];
    try {
        foreach ($requests as $key=>$request) {
            [$endpoint,$query] = $request;
            if (!in_array($endpoint,$allowed,true)) continue;
            $handle = curl_init('https://rc045.goatcounter.com/api/v0/stats/'.$endpoint.'?'.http_build_query($query,'','&',PHP_QUERY_RFC3986));
            if ($handle === false) { $errors[$key] = 'transport'; continue; }
            $bodies[$key] = '';
            $ok = curl_setopt_array($handle,[
                CURLOPT_HTTPGET=>true,
                CURLOPT_HTTPHEADER=>['Authorization: Bearer '.$token,'Accept: application/json','Content-Type: application/json'],
                CURLOPT_PROTOCOLS=>CURLPROTO_HTTPS,
                CURLOPT_FOLLOWLOCATION=>false,
                CURLOPT_SSL_VERIFYPEER=>true,
                CURLOPT_SSL_VERIFYHOST=>2,
                CURLOPT_CONNECTTIMEOUT_MS=>2000,
                CURLOPT_TIMEOUT_MS=>6000,
                CURLOPT_WRITEFUNCTION=>static function($ch,$chunk) use (&$bodies,$key) {
                    if (strlen($bodies[$key])+strlen($chunk)>2*1024*1024) return 0;
                    $bodies[$key] .= $chunk;
                    return strlen($chunk);
                },
            ]);
            if (!$ok || curl_multi_add_handle($multi,$handle)!==CURLM_OK) {
                curl_close($handle);
                $errors[$key] = 'transport';
                continue;
            }
            $handles[$key] = $handle;
        }
        // Parallel ophalen, zodat een trage dienst het CMS niet per onderdeel ophoudt.
        do {
            $status = curl_multi_exec($multi,$running);
            if ($status!==CURLM_OK) break;
            if ($running && curl_multi_select($multi,0.2)===-1) usleep(10000);
        } while ($running);
        $result = [];
        $completed = [];
        while ($info = curl_multi_info_read($multi)) {
            if ($info['msg']===CURLMSG_DONE) $completed[spl_object_id($info['handle'])] = $info['result'];
        }
        foreach ($handles as $key=>$handle) {
            $code = $completed[spl_object_id($handle)] ?? curl_errno($handle);
            if ($status!==CURLM_OK || $code!==CURLE_OK) {
                $errors[$key] = $code===CURLE_OPERATION_TIMEDOUT ? 'timeout' : 'transport';
                continue;
            }
            $http = curl_getinfo($handle,CURLINFO_RESPONSE_CODE);
            if ($http!==200) {
                $errors[$key] = match ($http) {
                    400=>'bad_request', 401=>'unauthorized', 403=>'forbidden', 429=>'rate_limit',
                    default=>$http>=500?'provider_error':'transport',
                };
                continue;
            }
            $decoded = json_decode($bodies[$key],true);
            if (is_array($decoded)) $result[$key] = $decoded;
            else $errors[$key] = 'invalid_response';
        }
        $result['_errors'] = $errors;
        return $result;
    } finally {
        foreach ($handles as $handle) {
            curl_multi_remove_handle($multi,$handle);
            curl_close($handle);
        }
        curl_multi_close($multi);
    }
}

function rc045StatsCount($value): ?int {
    return is_int($value) && $value>=0 ? $value : null;
}

// Een ongeldige response blijft onbekend; een expliciete lege lijst is leeg.
function rc045StatsRows($response, string $field, string $labelField, bool $paths = false): ?array {
    if (!is_array($response) || !array_key_exists($field,$response)) return null;
    $rows = $response[$field] ?? [];
    if (!is_array($rows) || !array_is_list($rows)) return null;
    $result = [];
    foreach ($rows as $row) {
        if (!is_array($row) || !is_string($row[$labelField] ?? null) || rc045StatsCount($row['count'] ?? null)===null) return null;
        if ($paths && !empty($row['event'])) continue;
        // Tekst, nooit een klikbare externe URL. Query/fragment van verwijzers
        // en paden weglaten om onnodige gegevens in het overzicht te beperken.
        $label = $row[$labelField];
        if ($paths || $labelField==='name' && preg_match('~^https?://~i',$label)) $label = preg_split('/[?#]/',$label,2)[0];
        $label = trim(preg_replace('/[\x00-\x1f\x7f]/',' ',$label));
        $result[] = ['label'=>substr($label!==''?$label:'Onbekend',0,240),'count'=>$row['count']];
        if (count($result)>=10) break;
    }
    return $result;
}

function rc045StatsTrend($response, int $days): ?array {
    if (!is_array($response) || !array_key_exists('stats',$response)) return null;
    $rows = $response['stats'] ?? [];
    if (!is_array($rows) || !array_is_list($rows) || count($rows)>370) return null;
    $values = []; $seen = [];
    foreach ($rows as $row) {
        if (!is_array($row) || !is_string($row['day'] ?? null) ||
            !preg_match('/^\d{4}-\d{2}-\d{2}$/D',$row['day']) ||
            rc045StatsCount($row['daily'] ?? null)===null || isset($seen[$row['day']])) return null;
        $seen[$row['day']] = true;
        $key = $days===365 ? substr($row['day'],0,7) : $row['day'];
        $values[$key] = ($values[$key] ?? 0)+$row['daily'];
    }
    ksort($values);
    $out = [];
    foreach ($values as $label=>$count) $out[] = ['label'=>$label,'count'=>$count];
    return $out;
}

function rc045StatsData(int $days, callable $fetch, ?DateTimeImmutable $now = null): array {
    $periods = rc045StatsPeriods($days,$now);
    $queries = [
        'current'=>['total',$periods['current']],
        'previous'=>['total',$periods['previous']],
    ];
    foreach (['hits','toprefs','locations','sizes','languages','systems'] as $name) {
        $queries[$name] = [$name,$periods['current']+['limit'=>10]];
    }
    $raw = $fetch($queries);
    $current = $raw['current'] ?? null;
    $previous = $raw['previous'] ?? null;
    $total = rc045StatsCount($current['total'] ?? null);
    $before = rc045StatsCount($previous['total'] ?? null);
    $result = [
        'periods'=>$periods, 'total'=>$total, 'previous'=>$before,
        'total_error'=>$total===null ? ($raw['_errors']['current'] ?? (is_array($current)?'invalid_response':'transport')) : null,
        'change'=>$total!==null && $before!==null && $before>0 ? 100.0*($total-$before)/$before : null,
        'trend'=>rc045StatsTrend($current,$days),
    ];
    foreach (['hits','toprefs','locations','sizes','languages','systems'] as $name) {
        $paths = $name==='hits';
        $result[$name] = rc045StatsRows($raw[$name] ?? null,$paths?'hits':'stats',$paths?'path':'name',$paths);
    }
    return $result;
}

// Alleen vaste, veilige meldingen. Nooit de providerresponse, headers,
// sleutel, of een curl-fouttekst opnemen in de pagina of logs.
function rc045StatsErrorMessage(?string $error): string {
    return match ($error) {
        'unauthorized'=>'GoatCounter weigert de API-sleutel (HTTP 401). Controleer of de actuele sleutel in Coolify staat.',
        'forbidden'=>'GoatCounter weigert de toegang (HTTP 403). Controleer de leesrechten voor Statistics en toegang tot RC045.',
        'rate_limit'=>'GoatCounter ontvangt te veel verzoeken (HTTP 429). Probeer het over enkele seconden opnieuw.',
        'bad_request'=>'GoatCounter weigert het statistiekverzoek (HTTP 400).',
        'provider_error'=>'GoatCounter is tijdelijk niet beschikbaar (serverfout).',
        'timeout'=>'GoatCounter reageert niet binnen de ingestelde tijd.',
        'curl_missing'=>'De PHP-cURL-extensie is niet beschikbaar in de container.',
        'invalid_response'=>'GoatCounter gaf een onverwacht gegevensformaat terug.',
        default=>'Er kon geen verbinding met GoatCounter worden gemaakt. Controleer de verbinding vanuit de container.',
    };
}

function rc045StatsEscape($value): string {
    return htmlspecialchars((string)$value,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
}

function rc045StatsTable(string $title, ?array $rows, bool $trend = false): void {
    ?>
    <div class="kaart">
      <h2 class="cms-overzicht-kop"><?= rc045StatsEscape($title) ?></h2>
      <?php if ($rows === null): ?>
        <p class="hint" role="status">Niet beschikbaar. Probeer de statistieken opnieuw op te halen.</p>
      <?php elseif (!$rows): ?>
        <p class="hint">Geen gegevens voor deze periode.</p>
      <?php else:
        $maximum = max(1,max(array_column($rows,'count'))); ?>
        <table class="reken stats-table">
          <thead><tr><th scope="col"><?= $trend?'Periode':'Onderdeel' ?></th><th scope="col">Aantal</th></tr></thead>
          <tbody>
          <?php foreach ($rows as $row): ?>
            <tr><th scope="row"><?= rc045StatsEscape($row['label']) ?></th><td>
              <span class="stats-count"><?= number_format($row['count'],0,',','.') ?></span>
              <meter min="0" max="<?= $maximum ?>" value="<?= $row['count'] ?>" aria-label="<?= rc045StatsEscape($row['label'].' ten opzichte van hoogste aantal in deze tabel') ?>"></meter>
            </td></tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
    <?php
}

function rc045StatsRender(bool $configured, int $days, ?array $data, bool $invalid = false, bool $showSearchConsole = false): void {
    ?>
    <section class="tab-paneel" id="tab-statistieken" aria-labelledby="statistieken-kop">
      <div class="kaart">
        <h1 id="statistieken-kop">Statistieken</h1>
        <p class="sub">Websitebezoek gemeten door GoatCounter. Alleen samengevoegde statistieken; geen individuele bezoekersprofielen.</p>
        <?php if (!$configured): ?>
          <div class="melding fout" role="status">De koppeling is nog niet ingesteld. Laat de beheerder een GoatCounter-sleutel met leesrechten voor statistieken configureren.</div>
        <?php else: ?>
          <form method="get" action="beheer.php#statistieken" class="stats-filter">
            <div class="veld">
              <label for="stats-days">Periode (volledige dagen)</label>
              <select id="stats-days" name="stats_days">
                <?php foreach ([1=>'Gisteren',7=>'Afgelopen 7 dagen',30=>'Afgelopen 30 dagen',365=>'Afgelopen 365 dagen'] as $n=>$label): ?>
                  <option value="<?= $n ?>"<?= $n===$days?' selected':'' ?>><?= rc045StatsEscape($label) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <button type="submit">Statistieken ophalen</button>
          </form>
          <?php if ($invalid): ?>
            <div class="melding fout" role="alert">Kies een geldige periode.</div>
          <?php elseif ($data === null): ?>
            <p class="hint">Kies een periode en haal de statistieken op. Andere CMS-tabbladen maken geen verbinding met GoatCounter.</p>
          <?php endif; ?>
        <?php endif; ?>
        <p class="hint"><a href="https://rc045.goatcounter.com/" target="_blank" rel="noopener noreferrer">Open GoatCounter</a> voor het volledige dashboard.</p>
      </div>
      <?php if ($configured && $data !== null):
        $format = static fn($value)=>$value===null?'Niet beschikbaar':number_format($value,0,',','.');
        $period = static fn($range)=>substr($range['start'],0,10).' t/m '.substr($range['end'],0,10); ?>
        <div class="kaart">
          <h2 class="cms-overzicht-kop">Bezoekersontwikkeling</h2>
          <p class="sub"><?= rc045StatsEscape($period($data['periods']['current'])) ?> (UTC), vergeleken met <?= rc045StatsEscape($period($data['periods']['previous'])) ?>.</p>
          <dl class="stats-totals">
            <div><dt>Gemeten bezoeken (incl. events)</dt><dd id="stats-total"><?= $format($data['total']) ?></dd></div>
            <div><dt>Vorige periode</dt><dd id="stats-previous"><?= $format($data['previous']) ?></dd></div>
            <div><dt>Verschil</dt><dd id="stats-change"><?= $data['change']===null?'Niet berekenbaar':rc045StatsEscape(($data['change']>0?'+':'').number_format($data['change'],1,',','.').'%') ?></dd></div>
          </dl>
          <?php if ($data['total']===null): ?>
            <div class="melding fout" role="alert">Het totaal kon niet worden opgehaald. <?= rc045StatsEscape(rc045StatsErrorMessage($data['total_error'] ?? null)) ?></div>
          <?php endif; ?>
          <p class="hint">De telling van GoatCounter is geen telling van unieke personen over de hele periode. Verwijzers, landen, schermformaten en browsertaal kunnen een andere telling hebben. De taal betreft de browser, niet de gekozen taalversie van RC045.</p>
        </div>
        <?php rc045StatsTable($days===365?'Ontwikkeling per maand':'Ontwikkeling per dag',$data['trend'],true); ?>
        <div class="stats-grid">
          <?php foreach (['hits'=>'Populaire pagina’s (max. 10)','toprefs'=>'Verwijzers (max. 10)','locations'=>'Landen / locaties (max. 10)','sizes'=>'Schermformaten (max. 10)','languages'=>'Browsertaal (max. 10)','systems'=>'Besturingssystemen (max. 10)'] as $key=>$label)
            rc045StatsTable($label,$data[$key]); ?>
        </div>
      <?php endif; ?>
      <?php if ($showSearchConsole) rc045GscDashboard(); ?>
    </section>
    <?php
}

// Geen achtergrondverzoeken of geheimen in HTML. De echte route roept
// dit alleen aan binnen de ingelogde, expliciet toegestane render-tak.
function rc045StatsDashboard(): void {
    $token = rc045StatsToken(getenv('RC045_GOATCOUNTER_TOKEN'));
    $requested = array_key_exists('stats_days',$_GET);
    $days = rc045StatsDays($_GET['stats_days'] ?? null);
    $data = $token!==null && $requested && $days!==null && ($_SERVER['REQUEST_METHOD'] ?? '')==='GET'
        ? rc045StatsData($days,static fn($queries)=>rc045StatsFetch($token,$queries)) : null;
    rc045StatsRender($token!==null,$days ?? 30,$data,$requested && $days===null,true);
}
