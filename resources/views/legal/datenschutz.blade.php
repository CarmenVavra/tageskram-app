@extends('layouts.app')

@section('title', 'Datenschutz')

@section('content')
    <x-page-header title="Datenschutzerklärung" subtitle="Informationen gemäß Art. 13 DSGVO" />

    <article class="tk-card flex flex-col gap-5 p-6 text-base leading-relaxed text-ink">
        <section>
            <h2 class="font-display text-xl font-bold">1. Verantwortlicher</h2>
            <address class="mt-2 not-italic">
                {{ $legal['company'] }}<br>
                {{ $legal['street'] }}, {{ $legal['zip'] }} {{ $legal['city'] }}, {{ $legal['country'] }}<br>
                E-Mail: <a href="mailto:{{ $legal['email'] }}" class="text-pri-txt underline">{{ $legal['email'] }}</a>
            </address>
        </section>

        <section>
            <h2 class="font-display text-xl font-bold">2. Verarbeitete Daten</h2>
            <p class="mt-2">Gespeichert werden ausschließlich die Inhalte, die Sie selbst eingeben: Todos, Einkaufsartikel, Geschäfte sowie Einnahmen und Ausgaben. Rechtsgrundlage ist Art. 6 Abs. 1 lit. b bzw. f DSGVO.</p>
        </section>

        <section>
            <h2 class="font-display text-xl font-bold">3. Server-Logfiles und Hosting</h2>
            <p class="mt-2">Beim Aufruf der Anwendung verarbeitet unser Hosting-Anbieter ({{ $legal['hoster'] }}) technisch notwendige Daten wie IP-Adresse, Datum und Uhrzeit des Zugriffs sowie Browser-Informationen, um den sicheren Betrieb zu gewährleisten (Art. 6 Abs. 1 lit. f DSGVO). Mit dem Anbieter besteht ein Auftragsverarbeitungsvertrag.</p>
        </section>

        <section>
            <h2 class="font-display text-xl font-bold">4. Cookies und lokaler Speicher</h2>
            <p class="mt-2">Es wird ein technisch notwendiges Session-Cookie sowie ein CSRF-Schutz-Cookie gesetzt. Ihre Auswahl für den Hell-/Dunkelmodus wird ausschließlich im lokalen Speicher Ihres Browsers abgelegt. Es kommen keine Tracking- oder Analyse-Dienste zum Einsatz.</p>
        </section>

        <section>
            <h2 class="font-display text-xl font-bold">5. Schriftarten</h2>
            <p class="mt-2">Alle Schriftarten werden lokal von unserem Server ausgeliefert. Es findet keine Verbindung zu Servern Dritter (z. B. Google Fonts) statt.</p>
        </section>

        <section>
            <h2 class="font-display text-xl font-bold">6. Ihre Rechte</h2>
            <p class="mt-2">Sie haben das Recht auf Auskunft, Berichtigung, Löschung, Einschränkung der Verarbeitung, Datenübertragbarkeit und Widerspruch. Beschwerden können Sie an die Österreichische Datenschutzbehörde (www.dsb.gv.at) richten.</p>
        </section>
    </article>
@endsection
