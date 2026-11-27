@extends('layouts.app')

@section('title', 'Impressum')

@section('content')
    <x-page-header title="Impressum" subtitle="Offenlegung gemäß § 5 ECG, § 14 UGB und § 25 MedienG" />

    <article class="tk-card flex flex-col gap-5 p-6 text-base leading-relaxed text-ink">
        <section>
            <h2 class="font-display text-xl font-bold">Medieninhaber und Betreiber</h2>
            <address class="mt-2 not-italic">
                {{ $legal['company'] }}<br>
                @if ($legal['owner'] && $legal['owner'] !== $legal['company'])
                    Inhaber: {{ $legal['owner'] }}<br>
                @endif
                {{ $legal['street'] }}<br>
                {{ $legal['zip'] }} {{ $legal['city'] }}<br>
                {{ $legal['country'] }}
            </address>
        </section>

        <section>
            <h2 class="font-display text-xl font-bold">Kontakt</h2>
            <p class="mt-2">
                E-Mail: <a href="mailto:{{ $legal['email'] }}" class="text-pri-txt underline">{{ $legal['email'] }}</a>
                @if ($legal['phone'])
                    <br>Telefon: {{ $legal['phone'] }}
                @endif
            </p>
        </section>

        @if ($legal['vat_id'] || $legal['register'])
            <section>
                <h2 class="font-display text-xl font-bold">Unternehmensangaben</h2>
                <p class="mt-2">
                    @if ($legal['vat_id']) UID-Nummer: {{ $legal['vat_id'] }}<br>@endif
                    @if ($legal['register']) Firmenbuch: {{ $legal['register'] }}@endif
                </p>
            </section>
        @endif

        <section>
            <h2 class="font-display text-xl font-bold">Blattlinie</h2>
            <p class="mt-2">Private Web-Anwendung zur Organisation von Todos, Einkäufen sowie Einnahmen und Ausgaben.</p>
        </section>

        <section>
            <h2 class="font-display text-xl font-bold">Haftung für Inhalte</h2>
            <p class="mt-2">Die Inhalte dieser Anwendung wurden mit größter Sorgfalt erstellt. Für die Richtigkeit, Vollständigkeit und Aktualität der Inhalte kann jedoch keine Gewähr übernommen werden.</p>
        </section>
    </article>
@endsection
