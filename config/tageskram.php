<?php

declare(strict_types=1);

return [
    /*
     | Farb-Hues (OKLCH) für Geschäfts-Badges (Farbauswahl im Geschäft-Modal).
     */
    'store_hues' => [75, 25, 350, 295, 245, 200, 165, 120],

    'default_store_hue' => 245,

    /*
     | Kategorien für Buchungen inkl. Hue für die Badges.
     */
    'categories' => [
        'expense' => ['Lebensmittel', 'Drogerie', 'Wohnen', 'Mobilität', 'Freizeit', 'Gesundheit', 'Sonstiges'],
        'income' => ['Gehalt', 'Nebenverdienst', 'Sonstiges'],
    ],

    'category_hues' => [
        'Lebensmittel' => 150,
        'Drogerie' => 350,
        'Wohnen' => 245,
        'Mobilität' => 75,
        'Freizeit' => 295,
        'Gesundheit' => 25,
        'Sonstiges' => 200,
        'Gehalt' => 165,
        'Nebenverdienst' => 110,
    ],

    /*
     | Geschäfte, deren Einkäufe standardmäßig als „Drogerie“ verbucht werden.
     */
    'drugstore_names' => ['dm', 'bipa'],

    /*
     | Öffentliche Registrierung neuer Konten. Jedes Konto sieht nur seine eigenen Daten.
     | Mit REGISTRATION_ENABLED=false lässt sie sich schließen (Konten dann per `php artisan tageskram:user`).
     */
    'registration' => (bool) env('REGISTRATION_ENABLED', true),
];
