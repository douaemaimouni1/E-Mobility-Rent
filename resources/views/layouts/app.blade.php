
<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>@yield('title', 'E-Mobility Rent')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="{{ asset('css/app.css') }}"
          rel="stylesheet">

    @stack('styles')

    <link href="{{ asset('css/redesign.css') }}"
          rel="stylesheet">
<link href="{{ asset('css/home-layout.css') }}"
      rel="stylesheet">
</head>

<body class="ui-site">

    @php

        $layoutUser = Auth::user();

        $nbNotifs = 0;

        if ($layoutUser && $layoutUser->role !== 'ADMIN') {

            $nbNotifs = \App\Models\Notification::where(
                'id_utilisateur',
                Auth::id()
            )
            ->where('est_lue', false)
            ->count();

        }

    @endphp

    {{-- ==========================================
         NAVIGATION PRINCIPALE
    ========================================== --}}

    <header class="ui-site-header">

        <nav class="navbar navbar-expand-xl navbar-dark">

            <div class="container-fluid ui-navbar-inner">

                {{-- LOGO --}}

                <a href="{{ route('home') }}"
                   class="navbar-brand ui-navbar-brand">

                    <img src="{{ asset('images/logo-emobility.png') }}"
                         alt="E-Mobility Rent">

                </a>

                {{-- MENU MOBILE --}}

                <button class="navbar-toggler"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#mainNavigation"
                        aria-controls="mainNavigation"
                        aria-expanded="false"
                        aria-label="Afficher le menu">

                    <span class="navbar-toggler-icon"></span>

                </button>

                <div class="collapse navbar-collapse"
                     id="mainNavigation">

                    <ul class="navbar-nav ui-navbar-links mx-auto">

                        {{-- ACCUEIL --}}

                        <li class="nav-item">

                            <a href="{{ route('home') }}"
                               class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">

                                Accueil

                            </a>

                        </li>

                        {{-- ANNONCES ET CARTE --}}

                        @if($layoutUser?->role !== 'ADMIN')

                            <li class="nav-item">

                                <a href="{{ route('recherche.index') }}"
                                   class="nav-link {{ request()->routeIs('recherche.*', 'annonces.show', 'reservations.create') && request('vue') !== 'carte' ? 'active' : '' }}">

                                    Annonces

                                </a>

                            </li>

                            <li class="nav-item">

                                <a href="{{ route('recherche.index', ['vue' => 'carte']) }}"
                                   class="nav-link {{ request()->routeIs('recherche.*') && request('vue') === 'carte' ? 'active' : '' }}">

                                    Carte

                                </a>

                            </li>

                        @endif

                        @auth

                            {{-- ==================================
                                 ADMINISTRATEUR
                            ================================== --}}

                            @if($layoutUser->role === 'ADMIN')

                                <li class="nav-item">

                                    <a href="{{ route('admin.dashboard') }}"
                                       class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

                                        Tableau de bord

                                    </a>

                                </li>

                                <li class="nav-item">

                                    <a href="{{ route('admin.categories.index') }}"
                                       class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">

                                        Catégories

                                    </a>

                                </li>

                                <li class="nav-item">

                                    <a href="{{ route('admin.utilisateurs.index') }}"
                                       class="nav-link {{ request()->routeIs('admin.utilisateurs.*') ? 'active' : '' }}">

                                        Utilisateurs

                                    </a>

                                </li>

                            {{-- ==================================
                                 PARTENAIRE
                            ================================== --}}

                            @elseif($layoutUser->role === 'PARTENAIRE')

                                <li class="nav-item dropdown">

                                    <a class="nav-link dropdown-toggle {{ request()->routeIs('partenaire.*') ? 'active' : '' }}"
                                       href="#"
                                       role="button"
                                       data-bs-toggle="dropdown"
                                       aria-expanded="false">

                                        Espace partenaire

                                    </a>

                                    <ul class="dropdown-menu ui-navbar-dropdown">

                                        <li>

                                            <a class="dropdown-item"
                                               href="{{ route('partenaire.annonces.index') }}">

                                                Mes annonces

                                            </a>

                                        </li>

                                        <li>

                                            <a class="dropdown-item"
                                               href="{{ route('partenaire.annonces.create') }}">

                                                Déposer une annonce

                                            </a>

                                        </li>

                                        <li>

                                            <hr class="dropdown-divider">

                                        </li>

                                        <li>

                                            <a class="dropdown-item"
                                               href="{{ route('partenaire.demandes.index') }}">

                                                Demandes de réservation

                                            </a>

                                        </li>

                                    </ul>

                                </li>

                            {{-- ==================================
                                 CLIENT
                            ================================== --}}

                            @else

                                <li class="nav-item">

                                    <a href="{{ route('reservations.index') }}"
                                       class="nav-link {{ request()->routeIs('reservations.index') ? 'active' : '' }}">

                                        Mes réservations

                                    </a>

                                </li>

                            @endif

                            {{-- EVALUATIONS --}}

                            @if($layoutUser->role !== 'ADMIN')

                                <li class="nav-item">

                                    <a href="{{ route('avis.index') }}"
                                       class="nav-link {{ request()->routeIs('avis.*') ? 'active' : '' }}">

                                        Évaluations

                                    </a>

                                </li>

                            @endif

                        @endauth

                    </ul>

                    {{-- ==================================
                         ACTIONS UTILISATEUR
                    ================================== --}}

                    <div class="ui-navbar-actions">

                        @guest

                            <a href="{{ route('login') }}"
                               class="ui-btn ui-navbar-login">

                                Connexion

                            </a>

                            <a href="{{ route('register') }}"
                               class="ui-btn ui-btn-primary">

                                Inscription

                            </a>

                        @else

                            {{-- NOTIFICATIONS --}}

                            @if($layoutUser->role !== 'ADMIN')

                                <a href="{{ route('notifications.index') }}"
                                   class="ui-navbar-notification"
                                   aria-label="Notifications"
                                   title="Notifications">

                                    <svg width="23"
                                         height="23"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="1.8"
                                         stroke-linecap="round"
                                         stroke-linejoin="round"
                                         aria-hidden="true">

                                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>

                                        <path d="M10 21h4"/>

                                    </svg>

                                    <span id="badge-notifs"
                                          class="badge bg-warning text-dark {{ $nbNotifs ? '' : 'd-none' }}">

                                        {{ $nbNotifs }}

                                    </span>

                                </a>

                            @endif

                            {{-- MENU DU PROFIL --}}

                            <div class="dropdown">

                                <button type="button"
                                        class="ui-account-button dropdown-toggle"
                                        data-bs-toggle="dropdown"
                                        aria-expanded="false">

                                    <span class="ui-account-info">

                                        <strong>

                                            {{ $layoutUser->prenom }}
                                            {{ mb_strtoupper(mb_substr($layoutUser->nom, 0, 1)) }}.

                                        </strong>

                                        <small>

                                            {{ ucfirst(strtolower($layoutUser->role)) }}

                                        </small>

                                    </span>

                                    <span class="ui-account-avatar">

                                        {{ mb_strtoupper(mb_substr($layoutUser->prenom, 0, 1)) }}{{ mb_strtoupper(mb_substr($layoutUser->nom, 0, 1)) }}

                                    </span>

                                </button>

                                <ul class="dropdown-menu dropdown-menu-end ui-navbar-dropdown">

                                    <li>

                                        <a class="dropdown-item"
                                           href="{{ route('profil.show') }}">

                                            Mon profil

                                        </a>

                                    </li>

                                    <li>

                                        <hr class="dropdown-divider">

                                    </li>

                                    <li>

                                        <form method="POST"
                                              action="{{ route('logout') }}">

                                            @csrf

                                            <button type="submit"
                                                    class="dropdown-item text-danger">

                                                Déconnexion

                                            </button>

                                        </form>

                                    </li>

                                </ul>

                            </div>

                        @endguest

                    </div>

                </div>

            </div>

        </nav>

    </header>


    {{-- ==========================================
         CONTENU PRINCIPAL
    ========================================== --}}

    <main class="em-content ui-site-content">

        @yield('content')

    </main>


    {{-- ==========================================
         FOOTER
    ========================================== --}}

    <footer class="ui-footer ui-site-footer">

        <div class="ui-footer-inner">

            <div class="ui-grid-3">

                <div>

                    <h3>E-Mobility Rent</h3>

                    <p>

                        Plateforme de location de moyens de
                        transport électriques entre particuliers.

                    </p>

                </div>

                <div>

                    <h4>Navigation</h4>

                    <p>

                        <a href="{{ route('home') }}">
                            Accueil
                        </a>

                    </p>

                    @if($layoutUser?->role !== 'ADMIN')

                        <p>

                            <a href="{{ route('recherche.index') }}">
                                Toutes les annonces
                            </a>

                        </p>

                        <p>

                            <a href="{{ route('recherche.index', ['vue' => 'carte']) }}">
                                Carte interactive
                            </a>

                        </p>

                    @endif

                </div>

                <div>

                    <h4>Notre engagement</h4>

                    <p>Mobilité électrique</p>

                    <p>Location entre particuliers</p>

                    <p>Mobilité responsable</p>

                </div>

            </div>

            <div class="ui-footer-bottom">

                © {{ date('Y') }} E-Mobility Rent.
                Tous droits réservés.

            </div>

        </div>

    </footer>


    {{-- ==========================================
         SCRIPTS
    ========================================== --}}

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('js/redesign.js') }}"
            defer></script>

    @stack('scripts')

    @auth

        @include('partials.notifications-direct')

    @endauth

</body>

</html>
