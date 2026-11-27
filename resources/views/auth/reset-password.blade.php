@extends('layouts.guest')

@section('title', 'Neues Passwort')

@section('content')
    <section class="tk-card p-6 desk:p-8" aria-labelledby="reset-heading">
        <h1 id="reset-heading" class="font-display text-[28px] leading-tight font-bold tracking-[-0.02em]">Neues Passwort festlegen</h1>
        <p class="mt-1 text-base text-ink2">Wähle ein Passwort mit mindestens 8 Zeichen.</p>

        <form method="POST" action="{{ route('password.update') }}" class="mt-6 flex flex-col gap-[18px]" novalidate>
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label for="field-email" class="tk-label">E-Mail-Adresse</label>
                <input id="field-email" name="email" type="email" value="{{ old('email', $email) }}" required autocomplete="username"
                       @class(['tk-field', 'tk-field-error' => $errors->has('email')])
                       @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                <x-field-error name="email" />
            </div>

            <x-password-field name="password" label="Neues Passwort" autocomplete="new-password" :autofocus="true" hint="Mindestens 8 Zeichen." />
            <x-password-field name="password_confirmation" label="Neues Passwort wiederholen" autocomplete="new-password" />

            <button type="submit" class="tk-btn tk-btn-primary w-full">Passwort speichern</button>
        </form>
    </section>
@endsection
