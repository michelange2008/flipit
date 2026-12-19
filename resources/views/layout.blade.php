<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#4e3d6f">
    <meta name="description"
        content="Votre rendez-vous avec l’italien. Créez vos cartes et révisez votre vocabulaire à votre rythme.">
    <title>@yield('title', 'Votre vocabulaire italien') · Flipit</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preload" href="{{ asset('fonts/Roboto-Medium.ttf') }}" as="font" type="font/ttf" crossorigin>
    <link rel="stylesheet" href="{{ asset('app.css') }}">
    <script src="{{ asset('app.js') }}" defer></script>
    @stack('head')
</head>

<body class="@yield('body-class')">
    <a class="skip-link" href="#main">Aller au contenu</a>
    @unless (View::hasSection('no-header'))
        <header class="site-header shell">
            <a class="brand" href="{{ route('home') }}" aria-label="Flipit, accueil">Flip<span>’</span>It<span
                    class="brand-dot">.</span></a>
            <nav class="header-actions" aria-label="Navigation principale">
                @auth
                    <form action="{{ route('game.start') }}" method="post">@csrf<button
                            class="button primary play-button"><x-icon name="play" /> Jouer</button></form>
                    <details class="account">
                        <summary class="button quiet"><x-icon name="user" /><span>{{ auth()->user()->name }}</span></summary>
                        <div class="account-menu"><span>{{ auth()->user()->email }}</span>
                            <form action="{{ route('logout') }}" method="post">@csrf<button class="button quiet">Se
                                    déconnecter</button></form>
                        </div>
                    </details>
                @else
                    <a class="button primary play-button" href="{{ route('login') }}"><x-icon name="play" /> Jouer</a>
                    <a class="button quiet login-link" href="{{ route('login') }}"><x-icon name="user" /><span>Se
                            connecter</span></a>
                @endauth
            </nav>
        </header>
    @endunless
    <main id="main" class="shell @yield('main-clœass')">
        @if (session('status'))
            <div class="notice" role="status"><x-icon name="check" />{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>
    @unless (View::hasSection('no-footer'))
        <footer class="site-footer shell"><span>Un mot après l’autre.</span><span class="language-pair">FR <span>↔</span>
                IT</span></footer>
    @endunless
</body>

</html>
