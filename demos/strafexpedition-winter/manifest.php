<?php

// StrafeXpedition Winter 2027, demo per UISP Vicenza. Quote, tetto e date: vedi support.php.
// Il modulo condiviso serve ai singoli (massimo 10 per ordine). Le società usano la pagina "societa", simulata nel browser.
$live = require __DIR__.'/support.php';
$open = $live['left'] > 0;

// Competitiva: il certificato si carica subito oppure si consegna al ritiro pettorali (art. 4), quindi non è obbligatorio.
// Il valore null corrisponde a "nessun tipo di tessera", perché qui il tesseramento non è richiesto.
$competitive = ['open' => $open, 'medical_certificate' => true, 'medical_certificate_optional_for' => [null]];
$leisure = ['open' => $open, 'medical_certificate' => false];

return [
    'name' => 'StrafeXpedition Winter 2027',
    'locales' => ['it', 'en'],
    'pages' => [
        'societa' => 'societa',
        'segreteria' => 'segreteria',
        'circuito' => 'circuito',
        'vostre-richieste' => 'richieste',
        'regolamento' => 'regolamento',
        'contatti' => 'contact',
        'privacy' => 'privacy',
    ],
    'races' => [
        '10k' => ['price' => $live['price']['10k'], 'registration' => $competitive],
        '10k-non-competitiva' => ['price' => $live['price']['10k'], 'registration' => $leisure],
        '20k' => ['price' => $live['price']['20k'], 'registration' => $competitive],
        '20k-non-competitiva' => ['price' => $live['price']['20k'], 'registration' => $leisure],
    ],
    'registration' => [
        'open' => $open,
        'fields' => ['first_name', 'last_name', 'dob', 'city', 'email', 'phone'],
        'optional_fields' => ['phone'],
        'membership' => ['enabled' => false, 'types' => [], 'non_member_surcharge' => 0],
        'medical_certificate' => false,
        'privacy_page' => 'privacy',
        'privacy_url' => '/strafexpedition-winter/privacy',
    ],
    'group_registration' => ['enabled' => true, 'max_participants' => 10],
];
