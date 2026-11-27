{{-- Installierbare App (PWA): Manifest, Icons, Statusleisten-Farbe --}}
<link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('app-icons/favicon-32.png') }}">
<link rel="apple-touch-icon" href="{{ asset('app-icons/apple-touch-icon.png') }}">
<meta name="theme-color" content="#FFFFFF" media="(prefers-color-scheme: light)">
<meta name="theme-color" content="#1F1726" media="(prefers-color-scheme: dark)">
<meta name="application-name" content="Tageskram">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="Tageskram">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
