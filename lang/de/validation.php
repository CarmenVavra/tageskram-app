<?php

declare(strict_types=1);

return [
    'accepted' => ':attribute muss akzeptiert werden.',
    'after_or_equal' => ':attribute muss ein Datum nach oder gleich :date sein.',
    'array' => ':attribute muss eine Liste sein.',
    'boolean' => ':attribute muss wahr oder falsch sein.',
    'date' => ':attribute muss ein gültiges Datum sein.',
    'date_format' => ':attribute muss dem Format :format entsprechen.',
    'distinct' => ':attribute enthält einen doppelten Wert.',
    'enum' => 'Der gewählte Wert für :attribute ist ungültig.',
    'exists' => 'Der gewählte Wert für :attribute ist ungültig.',
    'in' => 'Der gewählte Wert für :attribute ist ungültig.',
    'integer' => ':attribute muss eine ganze Zahl sein.',
    'max' => [
        'array' => ':attribute darf maximal :max Elemente haben.',
        'numeric' => ':attribute darf maximal :max sein.',
        'string' => ':attribute darf maximal :max Zeichen haben.',
    ],
    'min' => [
        'array' => ':attribute muss mindestens :min Elemente haben.',
        'numeric' => ':attribute muss mindestens :min sein.',
        'string' => ':attribute muss mindestens :min Zeichen lang sein.',
    ],
    'numeric' => ':attribute muss eine Zahl sein.',
    'required' => ':attribute muss ausgefüllt werden.',
    'string' => ':attribute muss ein Text sein.',
    'unique' => ':attribute ist bereits vergeben.',

    'attributes' => [
        'title' => 'Bezeichnung',
        'name' => 'Name',
        'color' => 'Farbe',
        'start_date' => 'Startdatum',
        'start_time' => 'Startzeit',
        'due_date' => 'Fälligkeitsdatum',
        'due_time' => 'Fälligkeitszeit',
        'store_id' => 'Geschäft',
        'quantity' => 'Menge',
        'price' => 'Betrag',
        'amount' => 'Betrag',
        'booked_at' => 'Datum',
        'category' => 'Kategorie',
        'type' => 'Art',
        'item_ids' => 'Artikel',
        'completed' => 'Status',
    ],
];
