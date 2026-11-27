{{-- Öffentlich: Gäste sehen das schlanke Layout ohne App-Navigation --}}
@extends(auth()->check() ? 'layouts.app' : 'layouts.guest')

@section('title', 'Datenschutz')

@section('width', 'max-w-[760px]')

@section('content')
    <x-page-header title="Datenschutzerklärung" subtitle="Informationen gemäß Art. 13 DSGVO" />

    <article class="tk-card flex flex-col gap-5 p-6 text-base leading-relaxed text-ink">
        <section>
            <h2 class="font-display text-xl font-bold">1. Verantwortlicher</h2>
            <address class="mt-2 not-italic">
                {{ $legal['name'] }}<br>
                {{ $legal['zip_city'] }}, {{ $legal['country'] }}<br>
                E-Mail: <a href="mailto:{{ $legal['email'] }}" class="text-pri-txt underline">{{ $legal['email'] }}</a>
            </address>
        </section>

        <section>
            <h2 class="font-display text-xl font-bold">2. Verarbeitete Daten</h2>
            <p class="mt-2">Gespeichert werden ausschließlich die Zugangsdaten des Kontos (Name, E-Mail-Adresse und ein verschlüsselter Passwort-Hash) sowie die Inhalte, die Sie selbst eingeben: Todos, Einkaufsartikel, Geschäfte sowie Einnahmen und Ausgaben. Rechtsgrundlage ist Art. 6 Abs. 1 lit. b bzw. f DSGVO.</p>
        </section>

        <section>
            <h2 class="font-display text-xl font-bold">3. Server-Logfiles und Hosting</h2>
            <p class="mt-2">Beim Aufruf der Anwendung verarbeitet unser Hosting-Anbieter ({{ $legal['hosting_provider'] }}) technisch notwendige Daten wie IP-Adresse, Datum und Uhrzeit des Zugriffs sowie Browser-Informationen, um den sicheren Betrieb zu gewährleisten (Art. 6 Abs. 1 lit. f DSGVO). Mit dem Anbieter besteht ein Auftragsverarbeitungsvertrag.</p>
        </section>

        <section>
            <h2 class="font-display text-xl font-bold">4. Cookies und lokaler Speicher</h2>
            <p class="mt-2">Es werden ein technisch notwendiges Session-Cookie für die Anmeldung sowie ein CSRF-Schutz-Cookie gesetzt. Wählen Sie beim Anmelden „Angemeldet bleiben“, wird zusätzlich ein Cookie gespeichert, das Sie wiedererkennt. Ihre Auswahl für den Hell-/Dunkelmodus wird ausschließlich im lokalen Speicher Ihres Browsers abgelegt. Es kommen keine Tracking- oder Analyse-Dienste zum Einsatz.</p>
        </section>

        <section>
            <h2 class="font-display text-xl font-bold">5. E-Mails zum Zurücksetzen des Passworts</h2>
            <p class="mt-2">Wenn Sie „Passwort vergessen“ nutzen, wird an die angegebene Adresse eine E-Mail mit einem zeitlich begrenzt gültigen Link verschickt. Der Versand erfolgt über den Mailserver unseres Hosting-Anbieters.</p>
        </section>

        <section>
            <h2 class="font-display text-xl font-bold">6. Schriftarten</h2>
            <p class="mt-2">Alle Schriftarten werden lokal von unserem Server ausgeliefert. Es findet keine Verbindung zu Servern Dritter (z. B. Google Fonts) statt.</p>
        </section>

        <section>
            <h2 class="font-display text-xl font-bold">7. Ihre Rechte</h2>
            <p class="mt-2">Sie haben das Recht auf Auskunft, Berichtigung, Löschung, Einschränkung der Verarbeitung, Datenübertragbarkeit und Widerspruch. Beschwerden können Sie an die zuständige Aufsichtsbehörde richten: {{ $legal['supervisory_authority'] }}.</p>
        </section>
    </article>
@endsection
