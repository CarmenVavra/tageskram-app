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

        <section class="tk-card flex flex-col gap-3 self-start p-6" aria-labelledby="session-heading">
            <h2 id="session-heading" class="font-display text-xl font-bold">Abmelden</h2>
            <p class="text-[15px] text-ink2">Beendet die Sitzung auf diesem Gerät.</p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="tk-btn tk-btn-secondary">
                    <x-app-icon name="logout" class="size-5" /> Abmelden
                </button>
            </form>
        </section>
    </div>
@endsection
