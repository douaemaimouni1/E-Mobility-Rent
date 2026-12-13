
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

        <aside class="em-sidebar">

            <a href="{{ route('home') }}" class="em-brand">
                <img
                    src="{{ asset('images/logo-emobility.png') }}"
                    alt="E-Mobility Rent"
                    class="em-brand-image"
                >
            </a>

            <nav class="em-nav">

                <a href="{{ route('home') }}"
                    class="{{ request()->routeIs('home') ? 'active' : '' }}">
                    Accueil
                </a>

                @if(Auth::user()?->role !== 'ADMIN')
                    <a href="{{ route('recherche.index') }}"
                        class="{{ request()->routeIs('recherche.*', 'annonces.show', 'reservations.create') ? 'active' : '' }}">
                        Recherche
                    </a>
                @endif

                @auth

                    @php
                        $nbNotifs = \App\Models\Notification::where('id_utilisateur', Auth::id())
                            ->where('est_lue', false)
                            ->count();
                    @endphp

                    @if(Auth::user()?->role !== 'ADMIN')
                        <a href="#">Mes Locations</a>
                    @endif

                    @if(Auth::user()->role === 'ADMIN')

                        <a href="{{ route('admin.dashboard') }}"
                            class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            Tableau de bord
                        </a>

                        <a href="{{ route('admin.categories.index') }}"
                            class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                            Catégories
                        </a>

                        <a href="{{ route('admin.utilisateurs.index') }}"
                            class="{{ request()->routeIs('admin.utilisateurs.*') ? 'active' : '' }}">
                            Utilisateurs
                        </a>

                    @elseif(Auth::user()->role === 'PARTENAIRE')

                        <a href="{{ route('partenaire.annonces.index') }}"
                            class="{{ request()->routeIs('partenaire.annonces.index') ? 'active' : '' }}">
                            Mes annonces
                        </a>

                        <a href="{{ route('partenaire.demandes.index') }}"
                            class="{{ request()->routeIs('partenaire.demandes.*') ? 'active' : '' }}">
                            Réservations
                        </a>

                    @else

                        <a href="{{ route('reservations.index') }}"
                            class="{{ request()->routeIs('reservations.index') ? 'active' : '' }}">
                            Réservations
                        </a>

                    @endif

                    @if(Auth::user()->role !== 'ADMIN')
                        <a href="{{ route('avis.index') }}"
                            class="{{ request()->routeIs('avis.*') ? 'active' : '' }}">
                            Évaluations
                        </a>

                        <a href="{{ route('notifications.index') }}"
                            class="{{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                            Notifications
                            <span id="badge-notifs" class="badge bg-warning text-dark {{ $nbNotifs ? '' : 'd-none' }}">{{ $nbNotifs }}</span>
                        </a>
                    @endif

                    <a href="{{ route('profil.show') }}"
                        class="{{ request()->routeIs('profil.*') ? 'active' : '' }}">
                        Mon profil
                    </a>

                    @if(Auth::user()?->role !== 'ADMIN')
                        <a href="#">Paramètres</a>
                    @endif

                @else

                    <a href="{{ route('login') }}"
                        class="{{ request()->routeIs('login') ? 'active' : '' }}">
                        Connexion
                    </a>

                    <a href="{{ route('register') }}"
                        class="{{ request()->routeIs('register') ? 'active' : '' }}">
                        Inscription
                    </a>

                @endauth

            </nav>
        </aside>

        <div class="em-main">

            <header class="em-topbar">

                @unless(request()->routeIs('home', 'login', 'register', '2fa.*'))

                    <form action="{{ route('recherche.index') }}" method="GET">
                        <input
                            type="text"
                            name="ville"
                            placeholder="Rechercher par ville..."
                            value="{{ request('ville') }}"
                        >
                    </form>

                @endunless

                <div class="em-user">

                    @auth

                        <div class="text-end">
                            <div>
                                {{ Auth::user()->prenom }}
                                {{ strtoupper(substr(Auth::user()->nom, 0, 1)) }}.
                            </div>

                            <small class="text-muted">
                                {{ ucfirst(strtolower(Auth::user()->role)) }}
                            </small>
                        </div>

                        <a href="{{ route('profil.show') }}" style="text-decoration:none">
                            <span class="em-avatar">
                                {{ strtoupper(substr(Auth::user()->prenom, 0, 1)) }}{{ strtoupper(substr(Auth::user()->nom, 0, 1)) }}
                            </span>
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-outline-dark btn-sm">
                                Déconnexion
                            </button>
                        </form>

                    @else

                        <a href="{{ route('login') }}" class="em-btn em-btn-yellow">
                            Connexion / Inscription
                        </a>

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

    @auth
        @include('partials.notifications-direct')
    @endauth

</body>
</html>
