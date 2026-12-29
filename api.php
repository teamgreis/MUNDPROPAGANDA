<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
const HAND = 7, ZIEL = 7, MAXS = 10, MINS = 3;
const SCHUTZ = "<?php exit; ?>\n"; // Spielstände sind per URL nicht lesbar

function ende(string $t) { echo json_encode(['fehler' => $t]); exit; }
function ziehe(array &$s): ?string {
    if (!$s['stapel']) { $s['stapel'] = $s['ablage']; $s['ablage'] = []; shuffle($s['stapel']); }
    return array_pop($s['stapel']);
}
function fuelle(array &$s, string $id) {
    while (count($s['spieler'][$id]['hand']) < HAND && ($k = ziehe($s)) !== null) $s['spieler'][$id]['hand'][] = $k;
}
function runde(array &$s) {
    foreach ($s['abgaben'] as $k) $s['ablage'][] = $k;
    $s['abgaben'] = []; $s['gewinner'] = null; $s['runde']++; $s['phase'] = 'antworten';
    $ids = array_keys($s['spieler']);
    $s['imperator'] = $ids[($s['runde'] - 1) % count($ids)];
    if (!$s['nachrichten']) { $s['nachrichten'] = (require __DIR__.'/karten.php')['nachrichten']; shuffle($s['nachrichten']); }
    $s['nachricht'] = array_pop($s['nachrichten']);
    foreach ($ids as $id) fuelle($s, $id);
}
function aufdecken(array &$s) {
    $r = array_keys($s['abgaben']); shuffle($r);
    $s['reihenfolge'] = $r; $s['phase'] = 'wahl';
}

$in = json_decode(file_get_contents('php://input') ?: '', true);
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !is_array($in)) ende('Ungültige Anfrage.');
$a = (string)($in['aktion'] ?? '');
$dir = __DIR__.'/data';
if (!is_dir($dir) && !@mkdir($dir, 0700)) ende('Ordner „data“ ist nicht beschreibbar.');

if ($a === 'neu') {
    foreach (glob("$dir/*.php") as $f) if (filemtime($f) < time() - 86400) @unlink($f);
    do { $code = ''; for ($i = 0; $i < 5; $i++) $code .= 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'[random_int(0, 31)]; }
    while (file_exists("$dir/$code.php"));
} else {
    $code = strtoupper((string)($in['code'] ?? ''));
    if (!preg_match('/^[A-Z2-9]{5}$/', $code) || !file_exists("$dir/$code.php")) ende('Diesen Spielcode gibt es nicht.');
}
$fh = fopen("$dir/$code.php", 'c+');
if (!$fh || !flock($fh, LOCK_EX)) ende('Spielstand nicht erreichbar.');
$roh = stream_get_contents($fh);
$s = $roh ? json_decode(substr($roh, strlen(SCHUTZ)), true) : null;

if ($a === 'neu') {
    $k = require __DIR__.'/karten.php';
    shuffle($k['antworten']); shuffle($k['nachrichten']);
    $s = ['phase' => 'lobby', 'runde' => 0, 'spieler' => [], 'stapel' => $k['antworten'], 'ablage' => [],
          'nachrichten' => $k['nachrichten'], 'nachricht' => '', 'imperator' => '', 'abgaben' => [], 'reihenfolge' => [], 'gewinner' => null];
}
if (!$s) ende('Spielstand beschädigt.');

$token = (string)($in['token'] ?? '');
$ich = null;
foreach ($s['spieler'] as $id => $p) if ($token !== '' && hash_equals($p['token'], $token)) $ich = $id;

if ($a === 'neu' || $a === 'beitreten') {
    if (!$ich) {
        preg_match('/^.{0,16}/u', trim((string)($in['name'] ?? '')), $m);
        if (($m[0] ?? '') === '') ende('Bitte gib einen Namen ein.');
        if (count($s['spieler']) >= MAXS) ende('Die Runde ist voll.');
        $ich = 'p'.bin2hex(random_bytes(4)); $token = bin2hex(random_bytes(16));
        $s['spieler'][$ich] = ['name' => $m[0], 'token' => $token, 'punkte' => 0, 'hand' => []];
        if ($s['phase'] !== 'lobby') fuelle($s, $ich);
    }
} elseif (!$ich) ende('Du bist in dieser Runde nicht angemeldet.');

$host = array_key_first($s['spieler']);
$aktuell = (int)($in['runde'] ?? -1) === $s['runde']; // veraltete Klicks ignorieren

if ($a === 'start' && $ich === $host && in_array($s['phase'], ['lobby', 'ende'], true)) {
    if (count($s['spieler']) < MINS) ende('Ihr braucht mindestens 3 Personen.');
    foreach ($s['spieler'] as &$p) $p['punkte'] = 0;
    unset($p);
    runde($s);
}
if ($a === 'antwort' && $aktuell && $s['phase'] === 'antworten' && $ich !== $s['imperator'] && !isset($s['abgaben'][$ich])) {
    $i = (int)($in['karte'] ?? -1);
    if (isset($s['spieler'][$ich]['hand'][$i])) {
        $s['abgaben'][$ich] = array_splice($s['spieler'][$ich]['hand'], $i, 1)[0];
        if (count($s['abgaben']) >= count($s['spieler']) - 1) aufdecken($s);
    }
}
// Falls jemand weg ist, kann der Gastgeber die Runde weiterschieben
if ($a === 'weiter' && $aktuell && $ich === $host) {
    if ($s['phase'] === 'antworten' && $s['abgaben']) aufdecken($s);
    else if ($s['phase'] !== 'lobby' && $s['phase'] !== 'ende') runde($s);
}
if ($a === 'wahl' && $aktuell && $s['phase'] === 'wahl' && $ich === $s['imperator']) {
    $w = $s['reihenfolge'][(int)($in['karte'] ?? -1)] ?? null;
    if ($w !== null) {
        $s['spieler'][$w]['punkte']++; $s['gewinner'] = $w;
        $s['phase'] = $s['spieler'][$w]['punkte'] >= ZIEL ? 'ende' : 'ergebnis';
    }
}
if ($a === 'naechste' && $aktuell && $s['phase'] === 'ergebnis' && ($ich === $s['imperator'] || $ich === $host)) runde($s);

rewind($fh); ftruncate($fh, 0); fwrite($fh, SCHUTZ.json_encode($s)); fflush($fh); flock($fh, LOCK_UN);

// Jede Person sieht nur die eigene Hand, Antworten bleiben bis zum Ergebnis anonym
$liste = [];
foreach ($s['spieler'] as $id => $p)
    $liste[] = ['name' => $p['name'], 'punkte' => $p['punkte'], 'imperator' => $id === $s['imperator'], 'fertig' => isset($s['abgaben'][$id])];
echo json_encode([
    'code' => $code, 'token' => $token, 'phase' => $s['phase'], 'runde' => $s['runde'], 'nachricht' => $s['nachricht'],
    'spieler' => $liste, 'host' => $ich === $host, 'imperator' => $ich === $s['imperator'],
    'hand' => $s['spieler'][$ich]['hand'], 'abgegeben' => isset($s['abgaben'][$ich]),
    'offen' => in_array($s['phase'], ['wahl', 'ergebnis', 'ende'], true) ? array_map(fn($id) => $s['abgaben'][$id], $s['reihenfolge']) : [],
    'gewinner' => $s['gewinner'] ? ['name' => $s['spieler'][$s['gewinner']]['name'], 'karte' => $s['abgaben'][$s['gewinner']]] : null,
]);
