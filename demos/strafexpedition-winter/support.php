<?php

/*
 * Dati dinamici della demo StrafeXpedition Winter 2027: quote per data e posti disponibili.
 * Fonte: https://www.strafexpedition.it/strafexpedition-winter-ghel/ (dicembre 2026).
 * - Quota individuale: 10K 25/30 €, 20K 30/35 €, con cambio il 25 gennaio 2027.
 * - Quota società, da 12 iscritti totali: 10K 20 €, 20K 25 €, solo entro il 24 gennaio.
 * - Tetto unico di 500 iscritti (art. 5). Conta i biglietti pagati di QUESTA demo, che parte da zero.
 * - STRAFEX_DEMO_NOW (variabile d'ambiente, facoltativa) simula una data.
 * Tutto dentro una funzione anonima: le variabili non devono sfuggire nello scope di chi include il file.
 */

return (function (): array {
    $tz = new DateTimeZone('Europe/Rome');
    try {
        $now = new DateTimeImmutable(getenv('STRAFEX_DEMO_NOW') ?: 'now', $tz);
    } catch (Throwable $e) {
        $now = new DateTimeImmutable('now', $tz);
    }
    $early = $now <= new DateTimeImmutable('2027-01-24 23:59:59', $tz);

    $fees = [
        'early' => ['10k' => 25.0, '20k' => 30.0],
        'late' => ['10k' => 30.0, '20k' => 35.0],
        'club' => ['10k' => 20.0, '20k' => 25.0],
    ];

    $cap = 500;
    $taken = 0;
    try {
        $taken = \Illuminate\Support\Facades\DB::table('tickets')
            ->where('demo_slug', 'strafexpedition-winter')->whereIn('status', ['active', 'pending_review'])->count();
    } catch (Throwable $e) {
        // Database non disponibile (per esempio in fase di installazione): contatore a zero.
    }

    return [
        'early' => $early,
        'fees' => $fees,
        'price' => $fees[$early ? 'early' : 'late'],
        'club_min' => 12,
        'race_day' => '2027-02-07',
        'today' => $now->format('Y-m-d'),
        'days' => (int) $now->setTime(0, 0)->diff(new DateTimeImmutable('2027-02-07', $tz))->format('%r%a'),
        'cap' => $cap,
        'left' => max(0, $cap - $taken),
    ];
})();
