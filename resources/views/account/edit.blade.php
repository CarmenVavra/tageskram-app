@extends('layouts.app')

@section('title', 'Konto')

@section('content')
    <x-page-header title="Konto" subtitle="Angemeldet als {{ $user->email }}" />

    <div class="grid gap-4 wide:grid-cols-[minmax(0,1fr)_minmax(0,340px)] wide:gap-6">
        <section class="tk-card p-6" aria-labelledby="password-heading">
            <h2 id="password-heading" class="font-display text-xl font-bold">Passwort ändern</h2>
            <p class="mt-1 text-[15px] text-ink2">Nach dem Ändern wirst du auf allen anderen Geräten abgemeldet.</p>

            <form method="POST" action="{{ route('account.password') }}" class="mt-5 flex max-w-[460px] flex-col gap-[18px]" novalidate>
                @csrf
                @method('PUT')

                <x-password-field name="current_password" label="Aktuelles Passwort" />
                <x-password-field name="password" label="Neues Passwort" autocomplete="new-password" hint="Mindestens 8 Zeichen." />
                <x-password-field name="password_confirmation" label="Neues Passwort wiederholen" autocomplete="new-password" />

                <div>
                    <button type="submit" class="tk-btn tk-btn-primary">Passwort ändern</button>
                </div>
            </form>
        </section>

        <div class="flex flex-col gap-4 self-start wide:gap-6">
            <section class="tk-card flex flex-col gap-3 p-6" aria-labelledby="session-heading">
                <h2 id="session-heading" class="font-display text-xl font-bold">Abmelden</h2>
                <p class="text-[15px] text-ink2">Beendet die Sitzung auf diesem Gerät.</p>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="tk-btn tk-btn-secondary">
                        <x-app-icon name="logout" class="size-5" /> Abmelden
                    </button>
                </form>
            </section>

            <section class="tk-card flex flex-col gap-3 p-6" x-data="pwaInstall" aria-labelledby="install-heading">
                <h2 id="install-heading" class="flex items-center gap-2 font-display text-xl font-bold">
                    <x-app-icon name="phone" class="size-6 text-pri-txt" /> App installieren
                </h2>

                <p class="text-[15px] text-ink2" x-show="installed" x-cloak>Tageskram ist auf diesem Gerät als App installiert.</p>

                <div class="flex flex-col gap-3" x-show="!installed">
                    <p class="text-[15px] text-ink2">Lege Tageskram auf den Startbildschirm – es öffnet sich dann wie eine eigene App, ohne Browserleiste.</p>

                    <div x-show="canPrompt" x-cloak>
                        <button type="button" class="tk-btn tk-btn-primary" @click="install()">
                            <x-app-icon name="plus" class="size-5" /> Jetzt installieren
                        </button>
                    </div>

                    <ol class="list-decimal space-y-1 pl-5 text-[15px] text-ink2" x-show="ios" x-cloak>
                        <li>In <strong class="text-ink">Safari</strong> unten auf <x-app-icon name="share" class="inline size-[18px] align-[-3px]" /><strong class="text-ink">Teilen</strong> tippen.</li>
                        <li><strong class="text-ink">„Zum Home-Bildschirm“</strong> wählen.</li>
                        <li>Mit <strong class="text-ink">„Hinzufügen“</strong> bestätigen.</li>
                    </ol>

                    <p class="text-[15px] text-ink2" x-show="!canPrompt && !ios">
                        Am Android-Handy in <strong class="text-ink">Chrome</strong> oben rechts das Menü <span aria-hidden="true">⋮</span> öffnen und <strong class="text-ink">„App installieren“</strong> bzw. <strong class="text-ink">„Zum Startbildschirm hinzufügen“</strong> wählen.
                    </p>
                </div>
            </section>
        </div>
    </div>
@endsection
