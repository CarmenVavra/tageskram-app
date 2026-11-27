<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Rechtliche Angaben (Impressum / Datenschutzerklärung) – Privatperson
|--------------------------------------------------------------------------
|
| Platzhalter, die vor dem Go-Live über die .env-Datei befüllt werden müssen
| (Offenlegung gem. § 5 ECG, § 25 MedienG, Art. 13 DSGVO).
| Für eine private Website genügen Name und Wohnort, eine Straße ist nicht nötig.
|
*/

return [
    'name' => env('LEGAL_NAME') ?: 'LEGAL_NAME',
    'zip_city' => env('LEGAL_ZIP_CITY') ?: 'LEGAL_ZIP_CITY',
    'country' => env('LEGAL_COUNTRY') ?: 'Österreich',
    'email' => env('LEGAL_EMAIL') ?: 'LEGAL_EMAIL',
    'phone' => env('LEGAL_PHONE') ?: null,
    'supervisory_authority' => env('LEGAL_SUPERVISORY_AUTHORITY') ?: 'Österreichische Datenschutzbehörde, www.dsb.gv.at',
    'hosting_provider' => env('LEGAL_HOSTING_PROVIDER') ?: 'netcup GmbH, Daimlerstraße 25, 76185 Karlsruhe, Deutschland',
];
