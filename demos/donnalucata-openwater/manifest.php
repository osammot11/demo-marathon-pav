<?php

// Donnalucata Openwater, demo per ASD Water Sun Comiso. Quote e regole: regolamento 2026.
// L'iscrizione sportiva resta sul portale FIN: qui si pagano solo le quote.
$live = require __DIR__.'/support.php';

return [
    'name' => 'Donnalucata Openwater',
    'locales' => ['it', 'en'],
    'pages' => [
        'bonifico' => 'bonifico',
        'segreteria' => 'segreteria',
        'cosa-cambia' => 'cosa-cambia',
        'regolamento' => 'regolamento',
        'contatti' => 'contact',
        'privacy' => 'privacy',
    ],
    'races' => [
        '4km' => ['price' => 30.00, 'registration' => ['open' => $live['left']['4km'] > 0]],
        'miglio' => ['price' => 30.00, 'registration' => ['open' => $live['left']['miglio'] > 0]],
        'combinata' => ['price' => 45.00, 'registration' => ['open' => $live['left']['combinata'] > 0]],
    ],
    'registration' => [
        'open' => true,
        // Il campo condiviso "city" qui raccoglie la società di appartenenza: l'etichetta cambia nei file di lingua.
        'fields' => ['first_name', 'last_name', 'dob', 'city', 'email', 'phone'],
        'optional_fields' => ['phone'],
        'minimum_age' => 11, // Esordienti A femmine: 11-12 anni
        'membership' => ['enabled' => true, 'types' => ['fin'], 'non_member_surcharge' => 0],
        'medical_certificate' => false,
        'privacy_page' => 'privacy',
        'privacy_url' => '/donnalucata-openwater/privacy',
    ],
    'group_registration' => ['enabled' => true, 'max_participants' => 10],
];
