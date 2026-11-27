@extends('layouts.guest')

@section('title', 'Passwort vergessen')

@section('content')
    <section class="tk-card p-6 desk:p-8" aria-labelledby="forgot-heading">
        <h1 id="forgot-heading" class="font-display text-[28px] leading-tight font-bold tracking-[-0.02em]">Passwort vergessen?</h1>
        <p class="mt-1 text-base text-ink2">Gib deine E-Mail-Adresse ein. Wir schicken dir einen Link, mit dem du ein neues Passwort festlegen kannst.</p>

        @if (session('status'))
            <x-alert class="mt-5">{{ session('status') }}</x-alert>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="mt-6 flex flex-col gap-[18px]" novalidate>
            @csrf

            <div>
                <label for="field-email" class="tk-label">E-Mail-Adresse</label>
                <input id="field-email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                       @class(['tk-field', 'tk-field-error' => $errors->has('email')])
                       @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                <x-field-error name="email" />
            </div>

            <button type="submit" class="tk-btn tk-btn-primary w-full">Link zum Zurücksetzen senden</button>
        </form>

        <p class="mt-5 text-center">
            <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 rounded-lg py-2 text-[15px] font-bold text-pri-txt hover:underline">
                <x-app-icon name="chevL" class="size-[18px]" /> Zurück zur Anmeldung
            </a>
        </p>
    </section>
@endsection
