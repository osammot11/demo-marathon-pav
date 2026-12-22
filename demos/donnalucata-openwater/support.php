<?php

/*
 * Posti disponibili della demo Donnalucata Openwater.
 * Tetto da regolamento 2026: 250 iscritti per gara. La combinata occupa un posto in tutte e due le gare.
 * Conta i biglietti pagati di QUESTA demo (parte da zero). A tetto raggiunto il modulo della gara si chiude da solo.
 * Tutto dentro una funzione anonima: le variabili non devono sfuggire nello scope di chi include il file.
 */

return (function (): array {
    $cap = 250;
    $taken = ['4km' => 0, 'miglio' => 0, 'combinata' => 0];
    try {
        $rows = \Illuminate\Support\Facades\DB::table('tickets')
            ->where('demo_slug', 'donnalucata-openwater')->whereIn('status', ['active', 'pending_review'])
            ->selectRaw('race_slug, count(*) as total')->groupBy('race_slug')->pluck('total', 'race_slug');
        foreach ($rows as $slug => $total) {
            if (isset($taken[$slug])) $taken[$slug] = (int) $total;
        }
    } catch (Throwable $e) {
        // Database non disponibile (per esempio in fase di installazione): contatori a zero.
    }

    $left = [
        '4km' => max(0, $cap - $taken['4km'] - $taken['combinata']),
        'miglio' => max(0, $cap - $taken['miglio'] - $taken['combinata']),
    ];
    $left['combinata'] = min($left['4km'], $left['miglio']);

    return ['cap' => $cap, 'left' => $left];
})();
