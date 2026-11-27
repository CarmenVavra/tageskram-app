<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Rechtliche Angaben (Impressum / Datenschutzerklärung)
|--------------------------------------------------------------------------
|
| Platzhalter, die vor dem Go-Live über die .env-Datei befüllt werden müssen
| (Offenlegung gem. § 5 ECG, § 25 MedienG, § 14 UGB, Art. 13 DSGVO).
|
*/

return [
    'company' => env('LEGAL_COMPANY', 'LEGAL_COMPANY'),
    'owner' => env('LEGAL_OWNER', 'LEGAL_OWNER'),
    'street' => env('LEGAL_STREET', 'LEGAL_STREET'),
    'zip' => env('LEGAL_ZIP', 'LEGAL_ZIP'),
    'city' => env('LEGAL_CITY', 'LEGAL_CITY'),
    'country' => env('LEGAL_COUNTRY', 'Österreich'),
    'email' => env('LEGAL_EMAIL', 'LEGAL_EMAIL'),
    'phone' => env('LEGAL_PHONE'),
    'vat_id' => env('LEGAL_VAT_ID'),
    'register' => env('LEGAL_REGISTER'),
    'hoster' => env('LEGAL_HOSTER', 'LEGAL_HOSTER'),
];
