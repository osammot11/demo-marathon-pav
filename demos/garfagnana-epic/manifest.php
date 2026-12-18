<?php

// Garfagnana EPIC 2027 — demo. Quote a scaglioni per data e chiusura al tetto posti: vedi support.php.
// Valuta del checkout condiviso: EUR (pagamenti di prova). Dati dal sito ufficiale (dicembre 2026).
$live = require __DIR__.'/support.php';

$eligibility = function (string $slug, array $membershipTypes, float $surcharge, int $minimumAge) use ($live): array {
    return [
        'open' => $live['open'][$slug],
        'minimum_age' => $minimumAge,
        'membership' => ['enabled' => true, 'types' => $membershipTypes, 'non_member_surcharge' => $surcharge],
        'medical_certificate' => true,
    ];
};

return [
    'name' => 'Garfagnana EPIC 2027',
    'locales' => ['it', 'en'],
    'pages' => [
        'winter' => 'winter',
        'come-arrivare' => 'travel',
        'contatti' => 'contact',
        'privacy' => 'privacy',
        'osservazioni' => 'notes',
    ],
    'races' => [
        // EPIC 160 km, due giorni: la quota dipende dal pernottamento al Monte Argegna.
        'epic-tenda' => ['price' => $live['price']['epic-tenda'], 'registration' => $eligibility('epic-tenda', ['csi', 'fci', 'eps', 'none'], 10.0, 18)],
        'epic-ostello' => ['price' => $live['price']['epic-ostello'], 'registration' => $eligibility('epic-ostello', ['csi', 'fci', 'eps', 'none'], 10.0, 18)],
        'epic-day' => ['price' => $live['price']['epic-day'], 'registration' => $eligibility('epic-day', ['csi', 'fci', 'eps', 'none'], 5.0, 18)],
        'epic-trail' => ['price' => $live['price']['epic-trail'], 'registration' => $eligibility('epic-trail', ['csi', 'fidal', 'eps', 'none'], 5.0, 18)],
        // EPIC Kids: 8–14 anni, liberatoria dei genitori firmata al briefing, nessun certificato.
        'epic-kids' => ['price' => $live['price']['epic-kids'], 'registration' => [
            'open' => $live['open']['epic-kids'],
            'minimum_age' => 8,
            'membership' => ['enabled' => false, 'types' => [], 'non_member_surcharge' => 0],
            'medical_certificate' => false,
        ]],
    ],
    'registration' => [
        'open' => true,
        'fields' => ['first_name', 'last_name', 'dob', 'email', 'phone', 'city', 'province'],
        'optional_fields' => [],
        'membership' => ['enabled' => false, 'types' => [], 'non_member_surcharge' => 0],
        'medical_certificate' => false,
        'privacy_page' => 'privacy',
        'privacy_url' => '/garfagnana-epic/privacy',
    ],
    'group_registration' => ['enabled' => true, 'max_participants' => 10],
];
