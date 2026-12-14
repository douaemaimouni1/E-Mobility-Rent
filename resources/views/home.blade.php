@extends('layouts.app')

@section('title', 'Accueil - E-Mobility Rent')

@section('content')

<div class="ui-home">

    {{-- ==========================================
         1. GRANDE BANNIERE PRINCIPALE
    ========================================== --}}

    <section class="ui-hero">

        <div class="ui-hero-content">

            <span class="ui-eyebrow">
                UNE NOUVELLE FAÇON DE BOUGER
            </span>

            <h1>
                Louez facilement des moyens
                de transport électriques
            </h1>

            <p>
                Trottinettes, vélos, scooters et équipements
                entre particuliers, près de chez vous !
            </p>

        </div>

        {{-- FORMULAIRE DE RECHERCHE --}}

        <form action="{{ route('recherche.index') }}"
              method="GET"
              class="ui-hero-search">

            {{-- Destination --}}

            <div class="ui-search-field">

                <label for="home-ville">
                    Destination
                </label>

                <input type="text"
                       id="home-ville"
                       name="ville"
                       class="ui-input"
                       placeholder="Ex : Tétouan">

            </div>

            {{-- Catégorie --}}

            <div class="ui-search-field">

                <label for="home-categorie">
                    Catégorie
                </label>

                <select name="categorie"
                        id="home-categorie"
                        class="ui-input">

                    <option value="">
                        Toutes les catégories
                    </option>

                    @foreach($categories as $cat)

                        <option value="{{ $cat->id_categorie }}">
                            {{ $cat->nom }}
                        </option>

                    @endforeach

                </select>

            </div>

            {{-- Date de début --}}

            <div class="ui-search-field">

                <label for="home-date-debut">
                    Date de début
                </label>

                <input type="date"
                       name="date_debut"
                       id="home-date-debut"
                       class="ui-input"
                       min="{{ now()->toDateString() }}">

            </div>

            {{-- Date de fin --}}

            <div class="ui-search-field">

                <label for="home-date-fin">
                    Date de fin
                </label>

                <input type="date"
                       name="date_fin"
                       id="home-date-fin"
                       class="ui-input"
                       min="{{ now()->toDateString() }}">

            </div>

            {{-- Bouton de recherche --}}

            <button type="submit"
                    class="ui-btn ui-btn-primary">

                <svg width="19"
                     height="19"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     aria-hidden="true">

                    <circle cx="11" cy="11" r="7"/>

                    <path d="m16 16 5 5"/>

                </svg>

                Rechercher un véhicule

            </button>

        </form>

    </section>


    {{-- ==========================================
         2. NOS CATEGORIES
    ========================================== --}}

    @php

        $categoryImages = [

            'trottinette' => [
                'vehicules/trottinette-xiaomi.jpg'
            ],

            'pliant' => [
                'vehicules/velo-pliant.jpg'
            ],

            'vélo' => [
                'vehicules/velo-decathlon.jpg',
                'vehicules/velo-urbain.jpg'
            ],

            'velo' => [
                'vehicules/velo-decathlon.jpg'
            ],

            'scooter' => [
                'vehicules/scooter-niu.jpg'
            ],

            'skate' => [
                'vehicules/skate-electrique.jpg',
                'vehicules/skate-electrique (2).jpg'
            ],

            'casque' => [
                'equipements/casque.jpg'
            ],

        ];

    @endphp

    <section class="ui-home-section">

        <div class="ui-page-heading">

            <div>

                <h2>Nos catégories</h2>

                <p>Choisissez votre moyen de transport.</p>

            </div>

            <a href="{{ route('recherche.index') }}"
               class="ui-home-link">

                Tout explorer →

            </a>

        </div>

        <div class="ui-category-grid">

            @forelse($categories as $cat)

                @php

                    $image = null;

                    $nomCategorie = mb_strtolower($cat->nom);

                    foreach ($categoryImages as $keyword => $paths) {

                        if (str_contains($nomCategorie, $keyword)) {

                            foreach ($paths as $path) {

                                $candidate = 'images/demo/' . $path;

                                if (is_file(public_path($candidate))) {

                                    $image = $candidate;

                                    break;

                                }

                            }

                            break;

                        }

                    }

                @endphp

                <a href="{{ route('recherche.index', [
                    'categorie' => $cat->id_categorie
                ]) }}"
                   class="ui-category">

                    @if($image)

                        <img src="{{ asset($image) }}"
                             alt="{{ $cat->nom }}"
                             loading="lazy">

                    @else

                        <span class="ui-category-placeholder">

                            <svg width="40"
                                 height="40"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.5"
                                 aria-hidden="true">

                                <rect x="3" y="3" width="7" height="7" rx="1"/>
                                <rect x="14" y="3" width="7" height="7" rx="1"/>
                                <rect x="3" y="14" width="7" height="7" rx="1"/>
                                <rect x="14" y="14" width="7" height="7" rx="1"/>

                            </svg>

                        </span>

                    @endif

                    <span>{{ $cat->nom }}</span>

                </a>

            @empty

                <p>Aucune catégorie disponible.</p>

            @endforelse

        </div>

    </section>


    {{-- ==========================================
         3. PRESENTATION PREMIUM
    ========================================== --}}

    <section class="ui-premium-promo">

        <div class="ui-premium-intro">

            <span class="ui-eyebrow">
                BOOSTEZ VOTRE ACTIVITE
            </span>

            <h2>Passez au Premium</h2>

            <p>

                Mettez vos annonces en avant et augmentez
                leur visibilité auprès des locataires.

            </p>

            @guest

                <a href="{{ route('register') }}"
                   class="ui-btn ui-btn-primary">

                    Rejoindre la communauté →

                </a>

            @else

                @if(auth()->user()->role === 'PARTENAIRE')

                    <a href="{{ route('partenaire.annonces.index') }}"
                       class="ui-btn ui-btn-primary">

                        Découvrir Premium →

                    </a>

                @endif

            @endguest

        </div>

        <div class="ui-premium-features">

            <article class="ui-premium-feature">

                <svg width="36"
                     height="36"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linejoin="round"
                     aria-hidden="true">

                    <path d="m2 8 5 4 5-8 5 8 5-4-3 12H5Z"/>

                </svg>

                <h3>Annonce Premium</h3>

                <p>Mise en avant de votre annonce</p>

            </article>

            <article class="ui-premium-feature">

                <svg width="36"
                     height="36"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">

                    <path d="M3 3v18h18"/>
                    <path d="m7 14 5-5 4 3 5-7"/>

                </svg>

                <h3>Plus de visibilité</h3>

                <p>Une meilleure exposition</p>

            </article>

            <article class="ui-premium-feature">

                <svg width="36"
                     height="36"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linejoin="round"
                     aria-hidden="true">

                    <path d="m13 2-9 12h7l-1 8 10-12h-8Z"/>

                </svg>

                <h3>Plus d'opportunités</h3>

                <p>Attirez davantage de locataires</p>

            </article>

        </div>

    </section>


    {{-- ==========================================
         4. ANNONCES PREMIUM
    ========================================== --}}

    <section class="ui-home-section">

        <div class="ui-page-heading">

            <div>

                <span class="ui-eyebrow">
                    NOTRE SELECTION
                </span>

                <h2>Annonces Premium</h2>

                <p>Découvrez les annonces mises en avant.</p>

            </div>

        </div>

        @if($premium->isEmpty())

            <div class="ui-card">

                <p class="em-empty mb-0">

                    Aucune annonce Premium pour le moment.

                </p>

            </div>

        @else

            <div class="em-grid-3">

                @foreach($premium as $annonce)

                    @include('partials.annonce-card', [

                        'annonce' => $annonce,

                        'premium' => true

                    ])

                @endforeach

            </div>

        @endif

    </section>


    {{-- ==========================================
         5. DERNIERES ANNONCES
    ========================================== --}}

    <section class="ui-home-section">

        <div class="ui-page-heading">

            <div>

                <h2>Dernières annonces</h2>

                <p>

                    Découvrez les véhicules et équipements
                    récemment publiés.

                </p>

            </div>

            <a href="{{ route('recherche.index') }}"
               class="ui-home-link">

                Voir toutes les annonces →

            </a>

        </div>

        @if($dernieres->isEmpty())

            <div class="ui-card">

                <p class="em-empty mb-0">

                    Aucune annonce publiée pour le moment.

                </p>

            </div>

        @else

            <div class="em-grid-4">

                @foreach($dernieres as $annonce)

                    @include('partials.annonce-card', [

                        'annonce' => $annonce,

                        'premium' => $premium->contains(
                            'id_annonce',
                            $annonce->id_annonce
                        )

                    ])

                @endforeach

            </div>

        @endif

    </section>


    {{-- ==========================================
         6. COMMENT CA MARCHE
    ========================================== --}}

    <section class="ui-home-section">

        <div class="ui-page-heading">

            <div>

                <h2>Comment ça marche ?</h2>

                <p>Louez un véhicule en trois étapes.</p>

            </div>

        </div>

        <div class="ui-grid-3">

            <article class="ui-step-card">

                <span class="ui-step-number">01</span>

                <h3>Rechercher</h3>

                <p>

                    Trouvez un véhicule correspondant
                    à vos besoins et à votre budget.

                </p>

            </article>

            <article class="ui-step-card">

                <span class="ui-step-number">02</span>

                <h3>Réserver</h3>

                <p>

                    Choisissez vos dates et envoyez
                    votre demande de réservation.

                </p>

            </article>

            <article class="ui-step-card">

                <span class="ui-step-number">03</span>

                <h3>Profiter et évaluer</h3>

                <p>

                    Profitez de votre location après confirmation
                    et partagez votre expérience.

                </p>

            </article>

        </div>

    </section>


    {{-- ==========================================
         7. DEVENIR PARTENAIRE
    ========================================== --}}

    @guest

        <section class="ui-partner-banner">

            <div>

                <span class="ui-eyebrow">
                    REJOIGNEZ NOTRE COMMUNAUTE
                </span>

                <h2>

                    Vous possédez un véhicule électrique ?

                </h2>

                <p>

                    Proposez votre véhicule à la location
                    et participez à une mobilité responsable.

                </p>

                <a href="{{ route('register') }}"
                   class="ui-btn ui-btn-primary">

                    Créer un compte

                </a>

            </div>

        </section>

        <p class="ui-muted text-center mt-3">

            Vous pouvez consulter les annonces sans compte.
            La connexion est nécessaire pour réserver.

        </p>

    @else

        @if(auth()->user()->role === 'PARTENAIRE')

            <section class="ui-partner-banner">

                <div>

                    <span class="ui-eyebrow">
                        ESPACE PARTENAIRE
                    </span>

                    <h2>

                        Développez votre activité de location.

                    </h2>

                    <p>

                        Publiez vos véhicules et gérez
                        vos demandes de réservation.

                    </p>

                    <div class="d-flex gap-2 flex-wrap">

                        <a href="{{ route('partenaire.annonces.create') }}"
                           class="ui-btn ui-btn-primary">

                            + Déposer une annonce

                        </a>

                        <a href="{{ route('partenaire.annonces.index') }}"
                           class="ui-btn ui-btn-outline">

                            Mes annonces

                        </a>

                    </div>

                </div>

            </section>

        @endif

    @endguest

</div>

@endsection


{{-- ==========================================
     JAVASCRIPT : VALIDATION DES DATES
========================================== --}}

@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    const debut = document.getElementById('home-date-debut');

    const fin = document.getElementById('home-date-fin');

    if (!debut || !fin) return;

    const minimum = debut.min;

    function actualiserDates() {

        fin.min = debut.value || minimum;

        if (
            debut.value &&
            fin.value &&
            fin.value < debut.value
        ) {

            fin.value = debut.value;

        }

        fin.required = Boolean(debut.value);

        debut.required = Boolean(fin.value);

    }

    debut.addEventListener('change', actualiserDates);

    fin.addEventListener('change', actualiserDates);

    actualiserDates();

});

</script>

@endpush