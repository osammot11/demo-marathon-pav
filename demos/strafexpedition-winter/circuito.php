<?php

/*
 * Le gare di UISP Vicenza usate dal pannello del circuito (simulato). Letto a dicembre 2026 sui siti ufficiali:
 * strafexpedition.it, 10migliasultesina.it, lacorsadeltrenino.it, lavacamora.it, dragovaiatrail.it e sportdolomiti.it (tetto Vicenza Est Run).
 * - 'open' => false: edizione 2027 non ancora annunciata. Data, quote e regole sono quelle del 2026.
 * - tiers: quote individuali per scaglione; 'until' è l'ultimo giorno valido.
 * - clubs: quote società; 'club_applies' => false quando oggi la quota individuale è più bassa di quella società.
 * - bands: categorie di premiazione per età, dalla più alta.
 * - people: quanti iscritti inventati generare. [codice, società o null, canale, persona iniziale, quantità].
 *   Le stesse persone iniziali in gare diverse sono gli stessi atleti: serve a mostrare chi corre più gare.
 * UISP Vicenza parla di sette eventi: sui siti ne risultano sei, quindi il settimo non è stato inventato.
 */

$a = 'Atletica Prova Altopiano';
$b = 'Runners di Fantasia';
$c = 'Gruppo Amici della Neve';
$d = 'Marciatori di Valle Inventata';
$standard = [[60, null], [50, '50-59'], [40, '40-49']];

return [
    [
        'slug' => 'winter', 'code' => 'SXW27', 'name' => 'StrafeXpedition Winter', 'place' => 'Gallio (VI)', 'date' => '2027-02-07', 'open' => true, 'cap' => 500,
        'races' => ['10k' => '10K', '20k' => '20K'],
        'tiers' => [['until' => '2027-01-24', 'fees' => ['10k' => 25, '20k' => 30]], ['until' => '2027-02-07', 'fees' => ['10k' => 30, '20k' => 35]]],
        'clubs' => [['min' => 12, 'until' => '2027-01-24', 'fees' => ['10k' => 20, '20k' => 25]]], 'club_applies' => true,
        'bands' => $standard,
        'people' => [['B4KT', $a, 'club', 0, 16], ['H8NC', $b, 'club', 16, 12], ['M2QX', $c, 'club', 28, 7], ['S', null, 'online', 35, 9], ['N', null, 'shop', 44, 6]],
    ],
    [
        'slug' => 'vicenza-est-run', 'code' => 'VER27', 'name' => 'La Vicenza Est Run', 'place' => 'Torri di Quartesolo (VI)', 'date' => '2027-04-25', 'open' => true, 'cap' => 500,
        'races' => ['7k' => '7 km', '16k' => '10 miglia'],
        'tiers' => [['until' => '2026-12-31', 'fees' => ['7k' => 10, '16k' => 15]], ['until' => '2027-03-31', 'fees' => ['7k' => 15, '16k' => 20]], ['until' => '2027-04-25', 'fees' => ['7k' => 20, '16k' => 25]]],
        'clubs' => [['min' => 10, 'until' => null, 'fees' => 17], ['min' => 20, 'until' => null, 'fees' => 15]], 'club_applies' => false,
        'bands' => $standard, 'race_bands' => ['7k' => [[50, null], [40, '40-49']]],
        'people' => [['T5RA', $b, 'club', 16, 12], ['K9WE', $d, 'club', 60, 8], ['P3LU', $a, 'club', 0, 6], ['S', null, 'online', 35, 4], ['R', null, 'online', 72, 7], ['N', null, 'shop', 46, 3]],
    ],
    [
        'slug' => 'corsa-del-trenino', 'code' => 'TRE27', 'name' => 'La Corsa del Trenino', 'place' => 'Asiago (VI)', 'date' => '2027-06-06', 'open' => true, 'cap' => 1000,
        'races' => ['10k' => '10K', '21k' => '21K'],
        'tiers' => [['until' => '2027-05-23', 'fees' => ['10k' => 20, '21k' => 25]], ['until' => '2027-06-06', 'fees' => ['10k' => 25, '21k' => 30]]],
        'clubs' => [['min' => 10, 'until' => '2027-05-23', 'fees' => ['10k' => 18, '21k' => 22]]], 'club_applies' => true,
        'bands' => [[56, null], [46, '46-55'], [35, '35-45']],
        'people' => [['C7YD', $a, 'club', 0, 14], ['F2MS', $d, 'club', 60, 11], ['W6HB', $c, 'club', 28, 5], ['S', null, 'online', 35, 3], ['R', null, 'online', 80, 8]],
    ],
    [
        'slug' => 'strafexpedition', 'code' => 'STX27', 'name' => 'StrafeXpedition', 'place' => 'Asiago (VI)', 'date' => '2026-07-05', 'open' => false, 'cap' => null,
        'races' => ['12k' => '12K', '22k' => '22K'],
        'tiers' => [['until' => '2026-06-15', 'fees' => ['12k' => 25, '22k' => 30]], ['until' => '2026-07-05', 'fees' => ['12k' => 30, '22k' => 40]]],
        'clubs' => [['min' => 10, 'until' => '2026-06-15', 'fees' => ['12k' => 22, '22k' => 27]]], 'club_applies' => true, 'bands' => [], 'people' => [],
    ],
    [
        'slug' => 'vaca-mora', 'code' => 'VAC27', 'name' => 'La Vaca Mora', 'place' => 'Roana (VI)', 'date' => '2026-08-01', 'open' => false, 'cap' => 700,
        'races' => ['10k' => '10K'],
        'tiers' => [['until' => '2026-07-15', 'fees' => ['10k' => 22]], ['until' => '2026-08-01', 'fees' => ['10k' => 28]]],
        'clubs' => [['min' => 12, 'until' => '2026-07-22', 'fees' => ['10k' => 18]]], 'club_applies' => true, 'bands' => [], 'people' => [],
    ],
    [
        'slug' => 'drago-vaia-trail', 'code' => 'DVT27', 'name' => 'Drago Vaia Trail', 'place' => 'Lavarone (TN)', 'date' => '2026-10-18', 'open' => false, 'cap' => 500,
        'races' => ['12k' => '12K', '20k' => '20K'],
        'tiers' => [['until' => '2026-09-30', 'fees' => ['12k' => 20, '20k' => 25]], ['until' => '2026-10-18', 'fees' => ['12k' => 25, '20k' => 30]]],
        'clubs' => [['min' => 10, 'until' => '2026-10-05', 'fees' => ['12k' => 18, '20k' => 22]]], 'club_applies' => true, 'bands' => [], 'people' => [],
    ],
];
