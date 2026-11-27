{{-- Öffentlich: Gäste sehen das schlanke Layout ohne App-Navigation --}}
@extends(auth()->check() ? 'layouts.app' : 'layouts.guest')

@section('title', 'Impressum')

@section('width', 'max-w-[760px]')

@section('content')
    <x-page-header title="Impressum" subtitle="Offenlegung gemäß § 5 ECG und § 25 MedienG" />

    <article class="tk-card flex flex-col gap-5 p-6 text-base leading-relaxed text-ink">
        <section>
            <h2 class="font-display text-xl font-bold">Medieninhaberin und Betreiberin</h2>
            <address class="mt-2 not-italic">
                {{ $legal['name'] }}<br>
                {{ $legal['zip_city'] }}<br>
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

        <section>
            <h2 class="font-display text-xl font-bold">Blattlinie</h2>
            <p class="mt-2">Private, nicht kommerzielle Web-Anwendung zur Organisation von Todos, Einkäufen sowie Einnahmen und Ausgaben.</p>
        </section>

        <section>
            <h2 class="font-display text-xl font-bold">Haftung für Inhalte</h2>
            <p class="mt-2">Die Inhalte dieser Anwendung wurden mit größter Sorgfalt erstellt. Für die Richtigkeit, Vollständigkeit und Aktualität der Inhalte kann jedoch keine Gewähr übernommen werden.</p>
        </section>
    </article>
@endsection
