@extends('layouts.guest')

@section('title', 'Registrieren')

@section('content')
    <section class="tk-card p-6 desk:p-8" aria-labelledby="register-heading">
        <h1 id="register-heading" class="font-display text-[28px] leading-tight font-bold tracking-[-0.02em]">Konto erstellen</h1>
        <p class="mt-1 text-base text-ink2">Todos, Einkäufe und Finanzen an einem Ort – nur für dich sichtbar.</p>

        <form method="POST" action="{{ route('register.store') }}" class="mt-6 flex flex-col gap-[18px]" novalidate>
            @csrf

            <div>
                <label for="field-name" class="tk-label">Name</label>
                <input id="field-name" name="name" type="text" value="{{ old('name') }}" required maxlength="255" autocomplete="name" autofocus
                       @class(['tk-field', 'tk-field-error' => $errors->has('name')])
                       @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                <x-field-error name="name" />
            </div>

            <div>
                <label for="field-email" class="tk-label">E-Mail-Adresse</label>
                <input id="field-email" name="email" type="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email"
                       @class(['tk-field', 'tk-field-error' => $errors->has('email')])
                       @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                <x-field-error name="email" />
            </div>

            <x-password-field name="password" label="Passwort" autocomplete="new-password" hint="Mindestens 8 Zeichen." />
            <x-password-field name="password_confirmation" label="Passwort wiederholen" autocomplete="new-password" />

            <p class="text-sm text-ink2">
                Mit der Registrierung werden Name, E-Mail-Adresse und deine Einträge gespeichert. Details in der
                <a href="{{ route('legal.privacy') }}" class="font-semibold text-pri-txt underline">Datenschutzerklärung</a>.
            </p>

            <button type="submit" class="tk-btn tk-btn-primary w-full">Konto erstellen</button>
        </form>

        <p class="mt-5 text-center text-[15px] text-ink2">
            Schon ein Konto?
            <a href="{{ route('login') }}" class="rounded-lg py-2 font-bold text-pri-txt hover:underline">Anmelden</a>
        </p>
    </section>
@endsection
