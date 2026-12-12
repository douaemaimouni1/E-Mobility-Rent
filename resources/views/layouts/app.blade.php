<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'E-Mobility Rent')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
<div class="em-app">

    {{-- Barre latérale --}}
    <aside class="em-sidebar">
        <a href="{{ route('home') }}" class="em-brand">
            <span class="em-logo"></span>
            <span><strong>E-Mobility</strong><small>Rent Maroc</small></span>
        </a>

        <nav class="em-nav">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Accueil</a>

            @auth
           @if(Auth::user()->role === 'ADMIN')
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Tableau de bord</a>
        <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">Catégories</a>
        <a href="{{ route('admin.utilisateurs.index') }}" class="{{ request()->routeIs('admin.utilisateurs.*') ? 'active' : '' }}">Utilisateurs</a>
         @else
        {{-- TODO: brancher les routes quand les pages existent --}}
        <a href="#">Mes Locations</a>
        <a href="#">Réservations</a>
        <a href="#">Évaluations</a>
        <a href="#">Notifications</a>
    @endif
    <a href="{{ route('profil.show') }}" class="{{ request()->routeIs('profil.*') ? 'active' : '' }}">Mon profil</a>
@else
    <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">Connexion</a>
    <a href="{{ route('register') }}" class="{{ request()->routeIs('register') ? 'active' : '' }}">Inscription</a>
@endauth
        </nav>
    </aside>

    <div class="em-main">
        {{-- Barre du haut --}}
        <header class="em-topbar">
            <form action="{{ route('recherche.index') }}" method="GET">
                <input type="text" name="q" placeholder="Rechercher un véhicule, une réservation...">
            </form>

            <div class="em-user">
                @auth
                    <div class="text-end">
                        <div>{{ Auth::user()->prenom }} {{ strtoupper(substr(Auth::user()->nom, 0, 1)) }}.</div>
                        <small class="text-muted">{{ ucfirst(strtolower(Auth::user()->role)) }}</small>
                    </div>
                    <a href="{{ route('profil.show') }}" style="text-decoration:none">
                        <span class="em-avatar">{{ strtoupper(substr(Auth::user()->prenom, 0, 1)) }}{{ strtoupper(substr(Auth::user()->nom, 0, 1)) }}</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-outline-dark btn-sm">Déconnexion</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="em-btn em-btn-yellow">Connexion / Inscription</a>
                @endauth
            </div>
        </header>

        <div class="em-content">
            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>