@extends('layouts.guest')

@section('title', 'Anmelden')

@section('content')
    <section class="tk-card p-6 desk:p-8" aria-labelledby="login-heading">
        <h1 id="login-heading" class="font-display text-[28px] leading-tight font-bold tracking-[-0.02em]">Anmelden</h1>
        <p class="mt-1 text-base text-ink2">Schön, dass du da bist.</p>

        @if (session('status'))
            <x-alert class="mt-5">{{ session('status') }}</x-alert>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="mt-6 flex flex-col gap-[18px]" novalidate>
            @csrf

            <div>
                <label for="field-email" class="tk-label">E-Mail-Adresse</label>
                <input id="field-email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username"
                       @unless (old('email')) autofocus @endunless
                       @class(['tk-field', 'tk-field-error' => $errors->has('email')])
                       @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                <x-field-error name="email" />
            </div>

            <x-password-field name="password" label="Passwort" :autofocus="(bool) old('email')" />

            <div class="flex flex-wrap items-center justify-between gap-3">
                <label class="flex min-h-11 cursor-pointer items-center gap-2.5 text-[15px] font-semibold">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember'))
                           class="size-5 cursor-pointer rounded accent-pri focus-visible:ring-3 focus-visible:ring-pri-t">
                    Angemeldet bleiben
                </label>
                <a href="{{ route('password.request') }}" class="rounded-lg py-2 text-[15px] font-bold text-pri-txt hover:underline">Passwort vergessen?</a>
            </div>

            <button type="submit" class="tk-btn tk-btn-primary w-full">Anmelden</button>
        </form>

        @if (config('tageskram.registration'))
            <p class="mt-5 text-center text-[15px] text-ink2">
                Noch kein Konto?
                <a href="{{ route('register') }}" class="rounded-lg py-2 font-bold text-pri-txt hover:underline">Jetzt registrieren</a>
            </p>
        @endif
    </section>
@endsection
