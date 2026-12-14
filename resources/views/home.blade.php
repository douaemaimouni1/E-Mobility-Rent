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
         2. IMAGES REELLES DES CATEGORIES
    ========================================== --}}

    @php

        $categoryImages = [

            'trottinette-electrique' =>
                'trottinette-electrique.jpg',

            'velo-electrique' =>
                'velo-electrique.jpg',

            'scooter-electrique' =>
                'scooter-electrique.jpg',

            'casque' =>
                'casque.jpg',

            'gants' =>
                'gants.jpg',

            'autres-equipements' =>
                'autres-equipements.jpg',

            'skateboard-electrique' =>
                'skateboard-electrique.jpg',

        ];

    @endphp


    {{-- ==========================================
         3. NOS CATEGORIES
    ========================================== --}}

    <section class="ui-home-section">

        <div class="ui-page-heading">

            <div>

                <h2>Nos catégories</h2>

                <p>
                    Choisissez votre moyen de transport.
                </p>

            </div>

            <a href="{{ route('recherche.index') }}"
               class="ui-home-link">

                Tout explorer →

            </a>

        </div>

        <div class="ui-category-grid">

            @forelse($categories as $cat)

                @php

                    $slug = \Illuminate\Support\Str::slug(
                        $cat->nom
                    );

                    $imageName = $categoryImages[$slug]
                        ?? null;

                    $imagePath = $imageName
                        ? 'images/categories/' . $imageName
                        : null;

                @endphp

                <a href="{{ route('recherche.index', [
                    'categorie' => $cat->id_categorie
                ]) }}"
                   class="ui-category">

                    {{-- PHOTO DE LA CATEGORIE --}}

                    <div class="ui-category-photo">

                        @if($imagePath && is_file(public_path($imagePath)))

                            <img src="{{ asset($imagePath) }}"
                                 alt="{{ $cat->nom }}"
                                 loading="lazy">

                        @else

                            <span class="ui-image-unavailable">

                                Photo indisponible

                            </span>

                        @endif

                    </div>

                    {{-- NOM DE LA CATEGORIE --}}

                    <span class="ui-category-name">

                        {{ $cat->nom }}

                    </span>

                </a>

            @empty

                <p class="ui-muted">

                    Aucune catégorie disponible.

                </p>

            @endforelse

        </div>

    </section>


    {{-- ==========================================
         4. PRESENTATION PREMIUM
    ========================================== --}}

    <section class="ui-premium-promo">

        {{-- PRESENTATION A GAUCHE --}}

        <div class="ui-premium-intro">

            <span class="ui-eyebrow">

                BOOSTEZ VOTRE ACTIVITÉ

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


        {{-- AVANTAGES PREMIUM AVEC PHOTOS --}}

        <div class="ui-premium-features">

            {{-- CARTE 1 : ANNONCE PREMIUM --}}

            <article class="ui-premium-feature">

                <div class="ui-premium-photo">

                    <img src="{{ asset('images/premium/annonce-premium.jpg') }}"
                         alt="Présentation d'une annonce Premium"
                         loading="lazy">

                </div>

                <div class="ui-premium-description">

                    <h3>Annonce Premium</h3>

                    <p>

                        Mise en avant de votre annonce

                    </p>

                </div>

            </article>


            {{-- CARTE 2 : PLUS DE VISIBILITE --}}

            <article class="ui-premium-feature">

                <div class="ui-premium-photo">

                    <img src="{{ asset('images/premium/visibilite.jpg') }}"
                         alt="Visibilité des annonces"
                         loading="lazy">

                </div>

                <div class="ui-premium-description">

                    <h3>Plus de visibilité</h3>

                    <p>

                        Une meilleure exposition

                    </p>

                </div>

            </article>


            {{-- CARTE 3 : PLUS D'OPPORTUNITES --}}

            <article class="ui-premium-feature">

                <div class="ui-premium-photo">

                    <img src="{{ asset('images/premium/opportunites.jpg') }}"
                         alt="Opportunités de location"
                         loading="lazy">

                </div>

                <div class="ui-premium-description">

                    <h3>Plus d'opportunités</h3>

                    <p>

                        Attirez davantage de locataires

                    </p>

                </div>

            </article>

        </div>

    </section>


    {{-- ==========================================
         5. ANNONCES PREMIUM
    ========================================== --}}

    <section class="ui-home-section">

        <div class="ui-page-heading">

            <div>

                <span class="ui-eyebrow">

                    NOTRE SÉLECTION

                </span>

                <h2>Annonces Premium</h2>

                <p>

                    Découvrez les annonces mises en avant.

                </p>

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
         6. DERNIERES ANNONCES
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
         7. COMMENT CA MARCHE
    ========================================== --}}

    <section class="ui-home-section">

        <div class="ui-page-heading">

            <div>

                <h2>Comment ça marche ?</h2>

                <p>

                    Louez un véhicule en trois étapes.

                </p>

            </div>

        </div>

        <div class="ui-grid-3">

            {{-- ETAPE 1 --}}

            <article class="ui-step-card">

                <span class="ui-step-number">
                    01
                </span>

                <h3>Rechercher</h3>

                <p>

                    Trouvez un véhicule correspondant
                    à vos besoins et à votre budget.

                </p>

            </article>


            {{-- ETAPE 2 --}}

            <article class="ui-step-card">

                <span class="ui-step-number">
                    02
                </span>

                <h3>Réserver</h3>

                <p>

                    Choisissez vos dates et envoyez
                    votre demande de réservation.

                </p>

            </article>


            {{-- ETAPE 3 --}}

            <article class="ui-step-card">

                <span class="ui-step-number">
                    03
                </span>

                <h3>Profiter et évaluer</h3>

                <p>

                    Profitez de votre location après confirmation
                    et partagez votre expérience.

                </p>

            </article>

        </div>

    </section>


    {{-- ==========================================
         8. BANNIERE DEVENIR PARTENAIRE
    ========================================== --}}

    @guest

        <section class="ui-partner-banner">

            <div>

                <span class="ui-eyebrow">

                    REJOIGNEZ NOTRE COMMUNAUTÉ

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

        {{-- BANNIERE POUR UN PARTENAIRE CONNECTE --}}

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

    const debut = document.getElementById(
        'home-date-debut'
    );

    const fin = document.getElementById(
        'home-date-fin'
    );

    if (!debut || !fin) {

        return;

    }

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


    debut.addEventListener(
        'change',
        actualiserDates
    );

    fin.addEventListener(
        'change',
        actualiserDates
    );

    actualiserDates();

});

</script>

@endpush