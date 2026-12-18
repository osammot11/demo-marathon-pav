<?php

/*
 * Dati dinamici della demo Garfagnana EPIC 2027: scaglioni di prezzo per data e posti disponibili.
 * Restituisce un array. Tutto gira dentro una funzione anonima: le variabili non devono sfuggire nello scope di chi include il file.
 *
 * - Quote e scadenze: dalle pagine "Iscrizione" del sito ufficiale (dicembre 2026).
 * - Posti: tetti dichiarati dall'organizzazione (EPIC 200, EPIC Day 200, EPIC Trail 250, ostello 130 letti).
 *   Il conteggio è reale: biglietti pagati di QUESTA demo (parte da zero). Al tetto il modulo si chiude da solo.
 * - GARFAGNANA_DEMO_NOW (variabile d'ambiente, opzionale) simula una data per provare i cambi di scaglione.
 */

return (function (): array {

$tz = new DateTimeZone('Europe/Rome');
$override = getenv('GARFAGNANA_DEMO_NOW');
try {
    $now = $override ? new DateTimeImmutable($override, $tz) : new DateTimeImmutable('now', $tz);
} catch (Throwable $e) {
    $now = new DateTimeImmutable('now', $tz);
}

// Scaglioni: (da, a, etichetta IT, etichetta EN). Il primo parte con l'apertura del 7 gennaio.
$tiers = [
    ['from' => '2027-01-07', 'to' => '2027-01-31'],
    ['from' => '2027-02-01', 'to' => '2027-02-28'],
    ['from' => '2027-03-01', 'to' => '2027-05-23'],
];

$prices = [
    'epic-tenda' => [110.0, 120.0, 130.0],
    'epic-ostello' => [125.0, 135.0, 145.0],
    'epic-day' => [50.0, 55.0, 60.0],
    'epic-trail' => [30.0, 35.0, 40.0],
    'epic-kids' => [10.0, 10.0, 10.0],
];

$tierIndex = 0;
foreach ($tiers as $i => $tier) {
    $end = new DateTimeImmutable($tier['to'].' 23:59:59', $tz);
    if ($now > $end) {
        $tierIndex = min($i + 1, count($tiers) - 1);
    }
}

// Chiusura iscrizioni: 23 maggio (EPIC, Day, Trail), 25 maggio per EPIC Kids (conferma richiesta entro il 25).
$deadline = ['epic-tenda' => '2027-05-23', 'epic-ostello' => '2027-05-23', 'epic-day' => '2027-05-23', 'epic-trail' => '2027-05-23', 'epic-kids' => '2027-05-25'];
$windowOpen = [];
foreach ($deadline as $slug => $day) {
    $windowOpen[$slug] = $now <= new DateTimeImmutable($day.' 23:59:59', $tz);
}

// Tetti di posti. 'epic' è un tetto condiviso tra tenda e ostello; l'ostello ha 130 letti.
$caps = ['epic' => 200, 'epic-ostello' => 130, 'epic-day' => 200, 'epic-trail' => 250];

// Biglietti pagati di questa demo, per gara.
$taken = ['epic-tenda' => 0, 'epic-ostello' => 0, 'epic-day' => 0, 'epic-trail' => 0, 'epic-kids' => 0];
try {
    $rows = \Illuminate\Support\Facades\DB::table('tickets')
        ->where('demo_slug', 'garfagnana-epic')->whereIn('status', ['active', 'pending_review'])
        ->selectRaw('race_slug, count(*) as total')->groupBy('race_slug')->pluck('total', 'race_slug');
    foreach ($rows as $slug => $total) {
        if (isset($taken[$slug])) {
            $taken[$slug] = (int) $total;
        }
    }
} catch (Throwable $e) {
    // Database non disponibile (per esempio in fase di installazione): contatori a zero.
}

$epicTaken = $taken['epic-tenda'] + $taken['epic-ostello'];
$left = [
    'epic-tenda' => max(0, $caps['epic'] - $epicTaken),
    'epic-ostello' => max(0, min($caps['epic'] - $epicTaken, $caps['epic-ostello'] - $taken['epic-ostello'])),
    'epic-day' => max(0, $caps['epic-day'] - $taken['epic-day']),
    'epic-trail' => max(0, $caps['epic-trail'] - $taken['epic-trail']),
    'epic-kids' => null,
];

$open = [];
$price = [];
foreach ($prices as $slug => $list) {
    $price[$slug] = $list[$tierIndex];
    $open[$slug] = $windowOpen[$slug] && ($left[$slug] === null || $left[$slug] > 0);
}

return [
    'now' => $now,
    'tiers' => $tiers,
    'tier_index' => $tierIndex,
    'prices' => $prices,
    'price' => $price,
    'caps' => $caps,
    'taken' => $taken,
    'epic_taken' => $epicTaken,
    'left' => $left,
    'open' => $open,
    'before_opening' => $now < new DateTimeImmutable('2027-01-07 00:01:00', $tz),
];
})();
