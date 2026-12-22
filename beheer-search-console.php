<?php
// Google Search Console: alleen lezen vanuit het bestaande afgeschermde CMS.
if (!defined('RC045_BEHEER_MODULES') || !in_array('statistieken',$toegestaneTabs ?? [],true)) {
    http_response_code(404);
    exit;
}

// Accepteer uitsluitend een serviceaccount voor het vaste Google-tokenendpoint.
function rc045GscCredentials($value): ?array {
    if (!is_string($value) || strlen($value)>32768) return null;
    $data = json_decode($value,true);
    if (!is_array($data) || ($data['type'] ?? null)!=='service_account' ||
        !is_string($data['client_email'] ?? null) ||
        !preg_match('/^[A-Za-z0-9._+-]+@[A-Za-z0-9.-]+\.gserviceaccount\.com$/D',$data['client_email']) ||
        !is_string($data['private_key'] ?? null) ||
        !str_starts_with($data['private_key'],"-----BEGIN PRIVATE KEY-----") ||
        ($data['token_uri'] ?? null)!=='https://oauth2.googleapis.com/token') return null;
    return ['client_email'=>$data['client_email'],'private_key'=>$data['private_key']];
}

function rc045GscProperty($value): ?string {
    if ($value===false || $value==='') return 'sc-domain:rc045.nl';
    return in_array($value,['sc-domain:rc045.nl','https://rc045.nl/'],true) ? $value : null;
}

function rc045GscBase64(string $bytes): string {
    return rtrim(strtr(base64_encode($bytes),'+/','-_'),'=');
}

function rc045GscAssertion(array $credentials, int $now): ?string {
    if (!function_exists('openssl_sign')) return null;
    $key = @openssl_pkey_get_private($credentials['private_key']);
    if ($key===false) return null;
    $details = openssl_pkey_get_details($key);
    if (!is_array($details) || $details['type']!==OPENSSL_KEYTYPE_RSA || $details['bits']<2048) return null;
    $input = rc045GscBase64(json_encode(['alg'=>'RS256','typ'=>'JWT'],JSON_THROW_ON_ERROR)).'.'.
        rc045GscBase64(json_encode([
            'iss'=>$credentials['client_email'],
            'scope'=>'https://www.googleapis.com/auth/webmasters.readonly',
            'aud'=>'https://oauth2.googleapis.com/token',
            'iat'=>$now,'exp'=>$now+300,
        ],JSON_THROW_ON_ERROR));
    return @openssl_sign($input,$signature,$key,OPENSSL_ALGO_SHA256)
        ? $input.'.'.rc045GscBase64($signature) : null;
}

// Gebruik de tijdzone van Search Console en sla de laatste drie kalenderdagen
// (inclusief vandaag) over vanwege de gebruikelijke rapportagevertraging.
function rc045GscPeriod(int $days, ?DateTimeImmutable $now = null): array {
    if (!in_array($days,[7,30,90,365],true)) throw new InvalidArgumentException('Ongeldige periode.');
    $zone = new DateTimeZone('America/Los_Angeles');
    $end = ($now ?? new DateTimeImmutable('now',$zone))->setTimezone($zone)->setTime(0,0)->modify('-3 days');
    return ['startDate'=>$end->modify('-'.($days-1).' days')->format('Y-m-d'),'endDate'=>$end->format('Y-m-d')];
}

function rc045GscDays($value): ?int {
    return is_string($value) && in_array($value,['7','30','90','365'],true) ? (int)$value : null;
}

// Alleen vaste Google-hosts; geen redirects, ruwe foutmeldingen of logging
// van credentials. De volledige response blijft begrensd in geheugen.
function rc045GscPost(string $kind, string $property, string $body, ?string $token = null): array {
    if (!function_exists('curl_init')) return ['error'=>'curl_missing'];
    if ($kind==='token') {
        $url = 'https://oauth2.googleapis.com/token';
        $headers = ['Content-Type: application/x-www-form-urlencoded'];
    } elseif ($kind==='analytics' && rc045GscProperty($property)===$property &&
        is_string($token) && preg_match('/^[A-Za-z0-9._~+\/=-]{1,8192}$/D',$token)) {
        $url = 'https://www.googleapis.com/webmasters/v3/sites/'.rawurlencode($property).'/searchAnalytics/query';
        $headers = ['Content-Type: application/json','Authorization: Bearer '.$token];
    } else return ['error'=>'configuration'];
    $headers[] = 'Accept: application/json';
    $ch = curl_init($url);
    if ($ch===false) return ['error'=>'transport'];
    $response = '';
    try {
        $ok = curl_setopt_array($ch,[
            CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>$body,CURLOPT_HTTPHEADER=>$headers,
            CURLOPT_PROTOCOLS=>CURLPROTO_HTTPS,CURLOPT_FOLLOWLOCATION=>false,
            CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,
            CURLOPT_CONNECTTIMEOUT_MS=>1500,CURLOPT_TIMEOUT_MS=>4000,
            CURLOPT_WRITEFUNCTION=>static function($ch,$chunk) use (&$response) {
                if (strlen($response)+strlen($chunk)>1024*1024) return 0;
                $response .= $chunk;
                return strlen($chunk);
            },
        ]);
        if (!$ok || curl_exec($ch)===false) return ['error'=>curl_errno($ch)===CURLE_OPERATION_TIMEDOUT?'timeout':'transport'];
        $status = curl_getinfo($ch,CURLINFO_RESPONSE_CODE);
        if ($status!==200) return ['error'=>match ($status) {
            400=>$kind==='token'?'credentials':'bad_request',
            401=>'unauthorized',403=>'forbidden',404=>'property',429=>'rate_limit',
            default=>$status>=500?'provider_error':'transport',
        }];
        $decoded = json_decode($response,true);
        return is_array($decoded)?['data'=>$decoded]:['error'=>'invalid_response'];
    } finally { curl_close($ch); }
}

// Google geeft getallen terug als doubles. Geen omzetting van ontbrekende
// velden naar nul en geen optelling van een beperkte lijst zoekopdrachten.
function rc045GscMetrics($row): ?array {
    if (!is_array($row)) return null;
    $out = [];
    foreach (['clicks','impressions','ctr','position'] as $name) {
        $n = $row[$name] ?? null;
        if ((!is_int($n) && !is_float($n)) || !is_finite((float)$n) || $n<0 || ($name==='ctr' && $n>1)) return null;
        $out[$name] = $n;
    }
    return $out;
}

function rc045GscRows($data, bool $dimension): ?array {
    if (!is_array($data)) return null;
    // Een geslaagde response zonder rows betekent geen gerapporteerde data.
    $rows = $data['rows'] ?? [];
    if (!is_array($rows) || !array_is_list($rows) || count($rows)>($dimension?10:1)) return null;
    $result = [];
    foreach ($rows as $row) {
        $metrics = rc045GscMetrics($row);
        if ($metrics===null) return null;
        if ($dimension) {
            if (!is_array($row['keys'] ?? null) || !array_is_list($row['keys']) || count($row['keys'])!==1 || !is_string($row['keys'][0])) return null;
            $metrics['label'] = substr(trim(preg_replace('/[\x00-\x1f\x7f]/',' ',$row['keys'][0])),0,320);
        }
        $result[] = $metrics;
    }
    return $result;
}

function rc045GscData(int $days, callable $query, ?DateTimeImmutable $now = null): array {
    $period = rc045GscPeriod($days,$now);
    $base = $period+['type'=>'web','dataState'=>'final'];
    $result = ['period'=>$period,'total'=>null,'queries'=>null,'pages'=>null,'devices'=>null,'errors'=>[]];
    foreach (['total'=>null,'queries'=>'query','pages'=>'page','devices'=>'device'] as $key=>$dimension) {
        $request = $base+['rowLimit'=>$dimension===null?1:10];
        if ($dimension!==null) $request['dimensions'] = [$dimension];
        $response = $query($request);
        $rows = rc045GscRows($response['data'] ?? null,$dimension!==null);
        $result[$key] = $key==='total' && $rows!==null ? ($rows[0] ?? []) : $rows;
        if ($rows===null) $result['errors'][$key] = $response['error'] ?? 'invalid_response';
        if ($key==='total' && isset($result['errors'][$key])) break;
    }
    return $result;
}

function rc045GscError(?string $error): string {
    return match ($error) {
        'configuration'=>'Controleer de serverconfiguratie van Search Console.',
        'credentials'=>'Google weigert de serviceaccountsleutel. Controleer de sleutel en de klok van de server.',
        'unauthorized'=>'Google weigert de authenticatie (HTTP 401).',
        'forbidden'=>'Geen toegang (HTTP 403). Controleer of de Search Console API is ingeschakeld en het serviceaccount toegang heeft tot de property.',
        'property'=>'De ingestelde property is niet beschikbaar (HTTP 404).',
        'bad_request'=>'Google weigert het zoekstatistiekverzoek (HTTP 400).',
        'rate_limit'=>'De Google-aanvraaglimiet is bereikt (HTTP 429). Probeer later opnieuw.',
        'timeout'=>'Google reageert niet binnen de ingestelde tijd.',
        'curl_missing'=>'De PHP-cURL-extensie ontbreekt.',
        'provider_error'=>'Google Search Console is tijdelijk niet beschikbaar.',
        'invalid_response'=>'Google gaf een onverwacht gegevensformaat terug.',
        default=>'Er kon geen verbinding met Google worden gemaakt.',
    };
}

function rc045GscTable(string $title, ?array $rows): void {
    ?>
    <div class="kaart">
      <h2 class="cms-overzicht-kop"><?= rc045StatsEscape($title) ?></h2>
      <?php if ($rows===null): ?>
        <p class="hint" role="status">Niet beschikbaar. Probeer opnieuw op te halen.</p>
      <?php elseif (!$rows): ?>
        <p class="hint">Geen gerapporteerde gegevens voor deze periode.</p>
      <?php else: ?>
        <table class="reken gsc-table">
          <thead><tr><th scope="col">Onderdeel</th><th scope="col">Klikken</th><th scope="col">Vertoningen</th></tr></thead>
          <tbody><?php foreach ($rows as $row): ?>
            <tr><th scope="row"><?= rc045StatsEscape($row['label']) ?></th><td><?= number_format($row['clicks'],0,',','.') ?></td><td><?= number_format($row['impressions'],0,',','.') ?></td></tr>
          <?php endforeach; ?></tbody>
        </table>
      <?php endif; ?>
    </div>
    <?php
}

function rc045GscRender(bool $configured, int $days, ?array $data, ?string $error = null): void {
    ?>
    <div class="kaart" id="gsc-overzicht">
      <h2 class="cms-overzicht-kop">Google Search Console</h2>
      <p class="sub">Prestaties in de organische Google-zoekresultaten, los van het websitebezoek in GoatCounter.</p>
      <?php if (!$configured): ?>
        <p class="hint" role="status">De Search Console-koppeling is nog niet ingesteld. Laat de beheerder het serviceaccount en de property configureren.</p>
      <?php else: ?>
        <form method="get" action="beheer.php#statistieken" class="stats-filter">
          <div class="veld"><label for="gsc-days">Periode Google (afgeronde dagen)</label>
            <select id="gsc-days" name="gsc_days">
              <?php foreach ([7,30,90,365] as $n): ?>
                <option value="<?= $n ?>"<?= $n===$days?' selected':'' ?>>Afgelopen <?= $n ?> dagen</option>
              <?php endforeach; ?>
            </select>
          </div>
          <button type="submit">Google-statistieken ophalen</button>
        </form>
        <?php if ($data===null && $error===null): ?><p class="hint">Kies een periode om gegevens op te halen.</p><?php endif; ?>
      <?php endif; ?>
      <?php if ($error!==null): ?><div class="melding fout" role="alert"><?= rc045StatsEscape($error) ?></div><?php endif; ?>
      <p class="hint"><a href="https://search.google.com/search-console" target="_blank" rel="noopener noreferrer">Open Google Search Console</a>. Google rapporteert in Pacific Time; de meest recente drie kalenderdagen worden overgeslagen en alleen definitieve gegevens worden opgevraagd.</p>
      <?php if ($data!==null):
        $total = $data['total']; ?>
        <h3 class="cms-overzicht-kop">Zoekprestaties</h3>
        <p class="sub"><?= rc045StatsEscape($data['period']['startDate'].' t/m '.$data['period']['endDate']) ?> (PT)</p>
        <?php if ($total===null): ?>
          <div class="melding fout" role="alert"><?= rc045StatsEscape(rc045GscError($data['errors']['total'] ?? null)) ?></div>
        <?php elseif (!$total): ?>
          <p class="hint">Geen gerapporteerde gegevens voor deze periode.</p>
        <?php else: ?>
          <dl class="stats-totals gsc-totals">
            <div><dt>Klikken</dt><dd id="gsc-clicks"><?= number_format($total['clicks'],0,',','.') ?></dd></div>
            <div><dt>Vertoningen</dt><dd id="gsc-impressions"><?= number_format($total['impressions'],0,',','.') ?></dd></div>
            <div><dt>CTR</dt><dd id="gsc-ctr"><?= number_format(100*$total['ctr'],2,',','.') ?>%</dd></div>
            <div><dt>Gemiddelde positie</dt><dd id="gsc-position"><?= number_format($total['position'],1,',','.') ?></dd></div>
          </dl>
        <?php endif; ?>
        <p class="hint">De toplijsten bevatten maximaal tien resultaten. Google kan zoekopdrachten weglaten; de totalen zijn daarom rechtstreeks opgevraagd en niet uit deze lijsten opgeteld.</p>
      <?php endif; ?>
    </div>
    <?php if ($data!==null && $data['total']!==null): ?>
      <?php rc045GscTable('Populaire zoekopdrachten',$data['queries']); ?>
      <?php rc045GscTable('Populaire landingspagina’s',$data['pages']); ?>
      <?php rc045GscTable('Apparaten (Google-zoekverkeer)',$data['devices']); ?>
    <?php endif;
}

function rc045GscDashboard(): void {
    $raw = getenv('RC045_GSC_SERVICE_ACCOUNT_JSON');
    $credentials = rc045GscCredentials($raw);
    $property = rc045GscProperty(getenv('RC045_GSC_PROPERTY'));
    $requested = array_key_exists('gsc_days',$_GET);
    $days = rc045GscDays($_GET['gsc_days'] ?? null);
    $configured = $credentials!==null && $property!==null;
    $data = null; $error = null;
    if (!$configured && ($raw!==false && $raw!=='' || $property===null)) $error = rc045GscError('configuration');
    elseif ($configured && $requested && $days===null) $error = 'Kies een geldige Google-periode.';
    elseif ($configured && $requested && ($_SERVER['REQUEST_METHOD'] ?? '')==='GET') {
        $assertion = rc045GscAssertion($credentials,time());
        if ($assertion===null) $error = rc045GscError('credentials');
        else {
            $response = rc045GscPost('token',$property,http_build_query([
                'grant_type'=>'urn:ietf:params:oauth:grant-type:jwt-bearer','assertion'=>$assertion,
            ],'','&',PHP_QUERY_RFC3986));
            $token = $response['data']['access_token'] ?? null;
            if (!is_string($token) || !preg_match('/^[A-Za-z0-9._~+\/=-]{1,8192}$/D',$token)) $error = rc045GscError($response['error'] ?? 'invalid_response');
            else $data = rc045GscData($days,static fn($request)=>rc045GscPost('analytics',$property,json_encode($request,JSON_THROW_ON_ERROR),$token));
        }
    }
    rc045GscRender($configured,$days ?? 30,$data,$error);
}
