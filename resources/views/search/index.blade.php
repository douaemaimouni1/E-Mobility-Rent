@extends('layouts.app')

@section('title', 'Résultats de recherche - E-Mobility Rent')

@php
    $vueInitiale = in_array(request('vue'), ['liste', 'carte', 'mixte'], true)
        ? request('vue') : 'mixte';
@endphp

@push('styles')

<link rel="stylesheet"
      href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

<style>

    /* ========================================
       CONTENU PRINCIPAL
    ======================================== */

    .emr-content {
        --emr-yellow: #F58220;
        --emr-dark: #171717;
        --emr-bg: #F7F5F2;
        --emr-border: #E7E3DE;

        max-width: 1400px;
        margin: auto;
    }

    .emr-content [hidden] {
        display: none !important;
    }

    .emr-breadcrumb {
        color: #777;
        font-size: 13px;
        margin-bottom: 10px;
    }

    .emr-breadcrumb a {
        color: #777;
        text-decoration: none;
    }

    .emr-breadcrumb a:hover {
        color: var(--emr-dark);
        text-decoration: underline;
    }

    .emr-page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .emr-page-heading h1 {
        margin: 0;
        font-size: 25px;
        font-weight: bold;
    }

    /* ========================================
       BOUTONS LISTE ET CARTE
    ======================================== */

    .emr-view-switch {
        display: flex;
        border: 1px solid var(--emr-dark);
        border-radius: 6px;
        overflow: hidden;
    }

    .emr-view-switch button {
        padding: 9px 17px;
        font-size: 13px;
        border: none;
        background: white;
        color: #777;
        cursor: pointer;
    }

    .emr-view-switch button.selected {
        background: var(--emr-dark);
        color: white;
    }

    .emr-view-switch button:not(.selected):hover {
        background: #FFF0DF;
    }

    .emr-view-switch button:focus-visible {
        outline: 3px solid var(--emr-yellow);
        outline-offset: -3px;
    }

    /* ========================================
       ORGANISATION DE LA RECHERCHE
    ======================================== */

    .emr-search-layout {
        display: grid;
        grid-template-columns: 235px minmax(0, 1fr);
        align-items: start;
        gap: 18px;
    }

    /* ========================================
       FILTRES
    ======================================== */

    .emr-filters {
        background: white;
        padding: 20px;
        border-radius: 10px;
        border: 1px solid var(--emr-border);
    }

    .emr-filters h2 {
        font-size: 15px;
        font-weight: bold;
        margin-bottom: 22px;
    }

    .emr-filter-group {
        margin-bottom: 18px;
    }

    .emr-filter-group label {
        display: block;
        font-size: 11px;
        font-weight: bold;
        margin-bottom: 7px;
        text-transform: uppercase;
    }

    .emr-filter-control {
        width: 100%;
        background: #FFFFFF;
        border: 1px solid var(--emr-border);
        border-radius: 6px;
        padding: 10px;
        font-size: 13px;
    }

    .emr-filter-control:focus {
        outline: 2px solid var(--emr-yellow);
    }

    .emr-apply-button {
        background: var(--emr-yellow);
        color: var(--emr-dark);
        border: none;
        border-radius: 6px;
        padding: 12px;
        width: 100%;
        font-size: 13px;
        font-weight: bold;
        cursor: pointer;
    }

    .emr-apply-button:hover {
        background: #D96B10;
    }

    .emr-reset-button {
        display: block;
        margin-top: 10px;
        padding: 10px;
        border: 1px solid var(--emr-border);
        border-radius: 6px;
        text-align: center;
        text-decoration: none;
        font-size: 12px;
        color: var(--emr-dark);
    }

    .emr-reset-button:hover {
        background: #FFFFFF;
        color: var(--emr-dark);
    }

    .emr-future-filters {
        margin-top: 20px;
        color: #888;
        font-size: 12px;
        line-height: 1.6;
    }

    /* ========================================
       RESULTATS
    ======================================== */

    .emr-results {
        display: flex;
        flex-direction: column;
        gap: 14px;
        min-width: 0;
        container-type: inline-size;
    }

    .emr-list-panel {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .emr-result-card {
        display: grid;
        grid-template-columns: 155px minmax(0, 1fr) 150px;
        gap: 18px;
        align-items: center;
        background: white;
        padding: 14px;
        border: 1px solid var(--emr-border);
        border-radius: 10px;
        min-height: 170px;
        transition: box-shadow 0.2s;
    }

    .emr-result-card:hover {
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
    }

    /* ========================================
       PHOTOS DES ANNONCES
    ======================================== */

    .emr-result-image {
        width: 155px;
        height: 140px;
        padding: 8px;
        box-sizing: border-box;
        background: #FFFFFF;
        border: 1px solid #EEEEEE;
        border-radius: 10px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .emr-result-image img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: contain;
        object-position: center;
        background: #FFFFFF;
    }

    .emr-result-placeholder {
        padding: 8px;
        color: #777777;
        font-size: 12px;
        text-align: center;
    }

    /* ========================================
       INFORMATIONS DE L'ANNONCE
    ======================================== */

    .emr-result-info {
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .emr-result-info h3 {
        font-size: 18px;
        font-weight: bold;
        margin: 0 0 10px;
    }

    .emr-result-info h3 a {
        color: var(--emr-dark);
        text-decoration: none;
    }

    .emr-result-info h3 a:hover {
        text-decoration: underline;
    }

    .emr-result-info p {
        font-size: 13px;
        margin: 6px 0;
        color: #666;
    }

    .emr-result-info .emr-category {
        color: #333;
        font-weight: 500;
    }

    /* ========================================
       PRIX ET BOUTONS
    ======================================== */

    .emr-result-price {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        justify-content: space-between;
        gap: 25px;
    }

    .emr-result-price strong {
        font-size: 19px;
        white-space: nowrap;
    }

    .emr-result-price small {
        color: #666;
        font-size: 11px;
    }

    .emr-details-button {
        display: inline-block;
        border: none;
        background: var(--emr-yellow);
        color: var(--emr-dark);
        padding: 11px 15px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: bold;
        white-space: nowrap;
        text-decoration: none;
        text-align: center;
        cursor: pointer;
    }

    .emr-details-button:hover {
        background: var(--emr-dark);
        color: white;
    }

    /* ========================================
       EVALUATIONS
    ======================================== */

    .emr-rating {
        font-size: 13px;
        color: #555;
        margin: 6px 0;
    }

    .emr-rating strong {
        color: #B95C05;
        font-weight: bold;
    }

    .emr-rating-empty {
        font-size: 13px;
        color: #999;
        margin: 6px 0;
    }

    /* ========================================
       PAGINATION
    ======================================== */

    .emr-pagination {
        margin-top: 20px;
    }

    .emr-pagination .page-link {
        color: var(--emr-dark);
    }

    .emr-pagination .page-item.active .page-link {
        background: var(--emr-yellow);
        border-color: var(--emr-yellow);
        color: var(--emr-dark);
    }

    /* ========================================
       CARTE INTERACTIVE
    ======================================== */

    .emr-map-panel {
        min-width: 0;
        background: white;
        border: 1px solid var(--emr-border);
        padding: 14px;
        border-radius: 10px;
    }

    .emr-map-note {
        color: #666;
        font-size: 13px;
        margin: 0 0 12px;
    }

    #emr-map {
        width: 100%;
        height: 530px;
        border-radius: 8px;
        background: var(--emr-bg);
    }

    .emr-map-popup-item {
        display: flex;
        gap: 10px;
        align-items: center;
        padding: 9px 0;
        border-bottom: 1px solid #EEE;
    }

    .emr-map-popup-item:last-child {
        border-bottom: none;
    }

    .emr-map-popup-item img {
        display: block;
        width: 70px;
        height: 55px;
        flex-shrink: 0;
        object-fit: contain;
        object-position: center;
        border: 1px solid #EEEEEE;
        border-radius: 6px;
        background: #FFFFFF;
    }

    .emr-map-popup-item a {
        display: block;
        color: var(--emr-dark);
        font-weight: bold;
        text-decoration: underline;
    }

    .emr-map-popup-item small {
        color: #666;
    }

    /* ========================================
       RESPONSIVE DESIGN
    ======================================== */

    @media (max-width: 1100px) {

        .emr-search-layout {
            grid-template-columns: 200px minmax(0, 1fr);
        }

        .emr-result-card {
            grid-template-columns: 130px minmax(0, 1fr);
        }

        .emr-result-image {
            width: 130px;
        }

        .emr-result-price {
            grid-column: 2;
            flex-direction: row;
            align-items: center;
            gap: 12px;
        }
    }

    @media (max-width: 800px) {

        .emr-search-layout {
            grid-template-columns: 1fr;
        }

        .emr-page-heading h1 {
            font-size: 22px;
        }
    }

    @media (max-width: 520px) {

        .emr-page-heading {
            flex-wrap: wrap;
        }

        .emr-result-card {
            grid-template-columns: 1fr;
        }

        .emr-result-image {
            width: 100%;
            height: 180px;
        }

        .emr-result-price {
            grid-column: 1;
        }

        #emr-map {
            height: 400px;
        }
    }

    /* Adapter les cartes à la largeur réellement disponible
       après le menu latéral et les filtres. */
    @media (min-width: 521px) {
        @container (max-width: 570px) {
            .emr-result-card {
                grid-template-columns: 130px minmax(0, 1fr);
            }

            .emr-result-image {
                width: 130px;
            }

            .emr-result-price {
                grid-column: 2;
                flex-direction: row;
                align-items: center;
                flex-wrap: wrap;
                gap: 12px;
            }
        }
    }

    @container (max-width: 360px) {
        .emr-result-card {
            grid-template-columns: minmax(0, 1fr);
        }

        .emr-result-image {
            width: 100%;
            height: 180px;
        }

        .emr-result-price {
            grid-column: 1;
        }
    }


    /* Mode Liste + Carte : utilise la largeur réelle des résultats. */
    #emr-split-layout { min-width: 0; }
    #emr-split-layout.is-mixte {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        gap: 16px;
        align-items: start;
    }
    .emr-list-panel { min-width: 0; }
    #emr-split-layout.is-mixte .emr-list-panel { container-type: inline-size; }
    #emr-split-layout.is-mixte .emr-result-card {
        grid-template-columns: 100px minmax(0, 1fr);
        gap: 10px;
        padding: 12px;
    }
    #emr-split-layout.is-mixte .emr-result-image { width: 100px; height: 112px; }
    #emr-split-layout.is-mixte .emr-result-price {
        grid-column: 2; flex-direction: row; align-items: center; flex-wrap: wrap; gap: 9px;
    }
    #emr-split-layout.is-mixte .emr-result-info h3 { font-size: 16px; margin-bottom: 6px; }
    #emr-split-layout.is-mixte .emr-result-price strong { font-size: 15px; white-space: normal; }
    #emr-split-layout.is-mixte .emr-map-panel { position: sticky; top: 90px; }
    #emr-map { isolation: isolate; }
    .emr-map-pin { background: transparent; border: 0; }
    .emr-map-pin span {
        display: grid; place-items: center; width: 30px; height: 30px;
        background: #F58220; border: 2px solid white; border-radius: 50% 50% 50% 0;
        transform: rotate(-45deg); box-shadow: 0 2px 6px #0003;
    }
    .emr-map-pin b { color: #171717; transform: rotate(45deg); font-size: 11px; }
    .emr-filters, .emr-result-card, .emr-map-panel { border-radius: 15px; box-shadow: 0 4px 14px #00000008; }
    .emr-view-switch { border-color: #E7E3DE; border-radius: 10px; flex-wrap: wrap; }
    .emr-view-switch button.selected { background: #171717; color: white; }
    @container (max-width: 680px) {
        #emr-split-layout.is-mixte { grid-template-columns: minmax(0, 1fr); }
        #emr-split-layout.is-mixte .emr-map-panel { position: static; order: -1; }
    }
    @container (max-width: 260px) {
        #emr-split-layout.is-mixte .emr-result-card { grid-template-columns: minmax(0, 1fr); }
        #emr-split-layout.is-mixte .emr-result-image { width: 100%; height: 150px; }
        #emr-split-layout.is-mixte .emr-result-price { grid-column: 1; }
    }
    @media (max-width: 576px) {
        #emr-split-layout.is-mixte .emr-result-card { grid-template-columns: minmax(0, 1fr); }
        #emr-split-layout.is-mixte .emr-result-image { width: 100%; height: 180px; }
        #emr-split-layout.is-mixte .emr-result-price { grid-column: 1; }
    }

</style>

@endpush


@section('content')

<section class="emr-content">

    {{-- ========================================
         FIL D'ARIANE
    ======================================== --}}

    <div class="emr-breadcrumb">

        <a href="{{ route('home') }}">
            Accueil
        </a>

        / Résultats de recherche

    </div>


    {{-- ========================================
         TITRE + LISTE / CARTE
    ======================================== --}}

    <div class="emr-page-heading">

        <h1>

            {{ $annonces->total() }} résultat(s)

            @if(request('ville'))

                à {{ request('ville') }}

            @endif

        </h1>

        <div class="emr-view-switch">

            <button
                type="button"
                id="emr-btn-liste"
                class="{{ $vueInitiale === 'liste' ? 'selected' : '' }}"
                aria-pressed="{{ $vueInitiale === 'liste' ? 'true' : 'false' }}">

                Liste

            </button>

            <button
                type="button"
                id="emr-btn-carte"
                class="{{ $vueInitiale === 'carte' ? 'selected' : '' }}"
                aria-pressed="{{ $vueInitiale === 'carte' ? 'true' : 'false' }}">

                Carte

            </button>

            <button type="button" id="emr-btn-mixte"
                    class="{{ $vueInitiale === 'mixte' ? 'selected' : '' }}"
                    aria-pressed="{{ $vueInitiale === 'mixte' ? 'true' : 'false' }}">
                Liste + Carte
            </button>

        </div>

    </div>


    <div class="emr-search-layout">

        {{-- ========================================
             FILTRES DE RECHERCHE
        ======================================== --}}

        <aside class="emr-filters">

            <h2>FILTRES</h2>

            <form action="{{ route('recherche.index') }}"
                  method="GET">

                <input
                    type="hidden"
                    id="emr-vue-input"
                    name="vue"
                    value="{{ $vueInitiale }}">


                {{-- VILLE --}}

                <div class="emr-filter-group">

                    <label for="ville">
                        Ville
                    </label>

                    <input
                        id="ville"
                        type="text"
                        name="ville"
                        class="emr-filter-control"
                        list="villes-disponibles"
                        value="{{ request('ville') }}"
                        placeholder="Toutes les villes">

                    <datalist id="villes-disponibles">

                        @foreach($villes as $ville)

                            <option value="{{ $ville }}"></option>

                        @endforeach

                    </datalist>

                </div>


                {{-- CATEGORIE --}}

                <div class="emr-filter-group">

                    <label for="categorie">
                        Catégorie
                    </label>

                    <select
                        id="categorie"
                        name="categorie"
                        class="emr-filter-control">

                        <option value="">
                            Toutes
                        </option>

                        @foreach($categories as $categorie)

                            <option
                                value="{{ $categorie->id_categorie }}"
                                @selected(request('categorie') == $categorie->id_categorie)>

                                {{ $categorie->nom }}

                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- PRIX --}}

                <div class="emr-filter-group">

                    <label for="prix_max">
                        Prix maximum par jour
                    </label>

                    <input
                        id="prix_max"
                        type="number"
                        name="prix_max"
                        class="emr-filter-control"
                        min="0"
                        step="0.01"
                        value="{{ request('prix_max') }}"
                        placeholder="Ex : 200 MAD">

                </div>


                {{-- DATE DE DEBUT --}}

                <div class="emr-filter-group">

                    <label for="date_debut">
                        Date de début
                    </label>

                    <input
                        id="date_debut"
                        type="date"
                        name="date_debut"
                        class="emr-filter-control"
                        min="{{ now()->toDateString() }}"
                        value="{{ request('date_debut') }}">

                </div>


                {{-- DATE DE FIN --}}

                <div class="emr-filter-group">

                    <label for="date_fin">
                        Date de fin
                    </label>

                    <input
                        id="date_fin"
                        type="date"
                        name="date_fin"
                        class="emr-filter-control"
                        min="{{ now()->toDateString() }}"
                        value="{{ request('date_fin') }}">

                </div>


                {{-- NOTE DE L'OBJET --}}

                <div class="emr-filter-group">

                    <label for="note_objet_min">
                        Note minimale de l'objet
                    </label>

                    <select
                        id="note_objet_min"
                        name="note_objet_min"
                        class="emr-filter-control">

                        <option value="">
                            Toutes les notes
                        </option>

                        @for($note = 5; $note >= 1; $note--)

                            <option
                                value="{{ $note }}"
                                @selected(request('note_objet_min') == $note)>

                                ⭐ {{ $note }} étoiles et plus

                            </option>

                        @endfor

                    </select>

                </div>


                {{-- NOTE DU PARTENAIRE --}}

                <div class="emr-filter-group">

                    <label for="note_partenaire_min">
                        Note minimale du partenaire
                    </label>

                    <select
                        id="note_partenaire_min"
                        name="note_partenaire_min"
                        class="emr-filter-control">

                        <option value="">
                            Toutes les notes
                        </option>

                        @for($note = 5; $note >= 1; $note--)

                            <option
                                value="{{ $note }}"
                                @selected(request('note_partenaire_min') == $note)>

                                ⭐ {{ $note }} étoiles et plus

                            </option>

                        @endfor

                    </select>

                </div>


                {{-- TRI --}}

                <div class="emr-filter-group">

                    <label for="tri">
                        Trier par
                    </label>

                    <select
                        id="tri"
                        name="tri"
                        class="emr-filter-control">

                        <option
                            value="recent"
                            @selected(request('tri', 'recent') === 'recent')>

                            Plus récentes

                        </option>

                        <option
                            value="prix_asc"
                            @selected(request('tri') === 'prix_asc')>

                            Prix croissant

                        </option>

                        <option
                            value="prix_desc"
                            @selected(request('tri') === 'prix_desc')>

                            Prix décroissant

                        </option>

                    </select>

                </div>


                {{-- BOUTONS --}}

                <button
                    type="submit"
                    class="emr-apply-button">

                    Appliquer les filtres

                </button>

                <a href="{{ route('recherche.index') }}"
                   class="emr-reset-button">

                    Réinitialiser les filtres

                </a>

            </form>

            <div class="emr-future-filters">

                Les filtres par note et par dates de disponibilité
                s'appliquent également à la carte interactive.

            </div>

        </aside>


        {{-- ========================================
             RESULTATS DE RECHERCHE
        ======================================== --}}

        <div class="emr-results">

            {{-- ERREURS DE VALIDATION --}}

            @if($errors->any())

                <div class="alert alert-danger">

                    <strong>
                        Veuillez vérifier les critères saisis.
                    </strong>

                    <ul class="mb-0 mt-2">

                        @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif


            {{-- SUGGESTION LEVENSHTEIN --}}

            @if($annonces->total() === 0 && ($villeSuggeree ?? null))

                <div class="alert alert-warning">

                    Voulez-vous dire

                    <a href="{{ route('recherche.index', array_merge(
                        request()->except(['ville', 'page']),
                        ['ville' => $villeSuggeree]
                    )) }}">

                        <strong>
                            {{ $villeSuggeree }}
                        </strong>

                    </a>

                    ?

                </div>

            @endif


            {{-- ========================================
                 VUE LISTE
            ======================================== --}}

            <div id="emr-split-layout" class="{{ $vueInitiale === 'mixte' ? 'is-mixte' : '' }}">
            <div id="emr-liste-panel"
                 class="emr-list-panel" @if($vueInitiale === 'carte') hidden @endif>

                @forelse($annonces as $annonce)

                    @php

                        $detailUrl = route(
                            'annonces.show',
                            array_merge(
                                ['id' => $annonce->id_annonce],
                                request()->only([
                                    'date_debut',
                                    'date_fin'
                                ])
                            )
                        );

                        $cheminPhoto = $annonce->objet
                            ?->photoPrincipale
                            ?->chemin_photo;

                        $photoUrl = null;

                        if ($cheminPhoto) {

                            $cheminPhoto = ltrim($cheminPhoto, '/');

                            if (\Illuminate\Support\Str::startsWith(
                                $cheminPhoto,
                                'annonces/'
                            )) {

                                $photoUrl = asset(
                                    'storage/' . $cheminPhoto
                                );

                            } else {

                                $photoUrl = asset($cheminPhoto);

                            }
                        }

                    @endphp


                    <article class="emr-result-card">

                        {{-- PHOTO DE L'ANNONCE --}}

                        <div class="emr-result-image">

                            @if($photoUrl)

                                <img
                                    src="{{ $photoUrl }}"
                                    alt="{{ $annonce->titre }}"
                                    loading="lazy">

                            @else

                                <span class="emr-result-placeholder">
                                    Photo indisponible
                                </span>

                            @endif

                        </div>


                        {{-- INFORMATIONS --}}

                        <div class="emr-result-info">

                            <h3>

                                <a href="{{ $detailUrl }}">

                                    {{ $annonce->titre }}

                                </a>

                            </h3>

                            <p class="emr-category">

                                {{ $annonce->objet?->categorie?->nom
                                    ?? 'Catégorie non définie' }}

                            </p>

                            <p>
                                📍 {{ $annonce->ville }}
                            </p>


                            {{-- NOTE DE L'OBJET --}}

                            @if($annonce->note_objet_moyenne !== null)

                                <p class="emr-rating">

                                    ⭐ Objet :

                                    <strong>

                                        {{ number_format(
                                            (float) $annonce->note_objet_moyenne,
                                            1,
                                            ',',
                                            ' '
                                        ) }}/5

                                    </strong>

                                </p>

                            @else

                                <p class="emr-rating-empty">

                                    ☆ Objet : Non évalué

                                </p>

                            @endif


                            {{-- NOTE DU PARTENAIRE --}}

                            @if($annonce->note_partenaire_moyenne !== null)

                                <p class="emr-rating">

                                    ⭐ Partenaire :

                                    <strong>

                                        {{ number_format(
                                            (float) $annonce->note_partenaire_moyenne,
                                            1,
                                            ',',
                                            ' '
                                        ) }}/5

                                    </strong>

                                </p>

                            @else

                                <p class="emr-rating-empty">

                                    ☆ Partenaire : Non évalué

                                </p>

                            @endif

                        </div>


                        {{-- PRIX ET LIEN VERS LA FICHE --}}

                        <div class="emr-result-price">

                            <strong>

                                {{ number_format(
                                    (float) $annonce->prix_jour,
                                    2,
                                    ',',
                                    ' '
                                ) }}

                                MAD<small>/jour</small>

                            </strong>

                            <a href="{{ $detailUrl }}"
                               class="emr-details-button">

                                Voir les détails

                            </a>

                        </div>

                    </article>

                @empty

                    <div class="alert alert-info">

                        Aucune annonce trouvée pour ces critères.

                        <a href="{{ route('recherche.index') }}">

                            Afficher toutes les annonces

                        </a>

                    </div>

                @endforelse


                {{-- PAGINATION --}}

                <div class="emr-pagination">

                    {{ $annonces->links('pagination::bootstrap-5') }}

                </div>

            </div>


            {{-- ========================================
                 VUE CARTE
            ======================================== --}}

            <div id="emr-carte-panel"
                 class="emr-map-panel"
                 @if($vueInitiale === 'liste') hidden @endif>

                <p class="emr-map-note">

                    📍 Les marqueurs indiquent le centre approximatif
                    des villes, et non l'adresse exacte des véhicules.

                    Cliquez sur un marqueur pour consulter les annonces.

                </p>

                <div
                    id="emr-map"
                    role="region"
                    aria-label="Carte des annonces">

                </div>

                <div
                    id="emr-map-message"
                    class="alert alert-info mt-3"
                    hidden>

                </div>

            </div>
            </div> {{-- /emr-split-layout --}}

        </div>

    </div>

</section>

@endsection


@push('scripts')

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const boutonListe = document.getElementById('emr-btn-liste');

    const boutonCarte = document.getElementById('emr-btn-carte');
    const boutonMixte = document.getElementById('emr-btn-mixte');
    const splitLayout = document.getElementById('emr-split-layout');

    const panneauListe = document.getElementById('emr-liste-panel');

    const panneauCarte = document.getElementById('emr-carte-panel');

    const champVue = document.getElementById('emr-vue-input');

    const messageCarte = document.getElementById('emr-map-message');

    const dateDebut = document.getElementById('date_debut');

    const dateFin = document.getElementById('date_fin');

    const annoncesCarte =
        {{ \Illuminate\Support\Js::from($annoncesCarte) }};

    const modeleDetailUrl =
        {{ \Illuminate\Support\Js::from(
            route('annonces.show', array_merge(
                ['id' => 0],
                request()->only(['date_debut', 'date_fin'])
            ))
        ) }};

    let carte = null;


    /* ========================================
       VALIDATION DES DATES
    ======================================== */

    const dateMinimum = dateDebut.min;

    function actualiserDates() {

        dateFin.min = dateDebut.value || dateMinimum;

        if (
            dateDebut.value &&
            dateFin.value &&
            dateFin.value < dateDebut.value
        ) {

            dateFin.value = dateDebut.value;
        }

        dateFin.required = Boolean(dateDebut.value);

        dateDebut.required = Boolean(dateFin.value);
    }

    dateDebut.addEventListener('change', actualiserDates);

    dateFin.addEventListener('change', actualiserDates);

    actualiserDates();


    /* ========================================
       GENERER LE LIEN VERS LA FICHE
    ======================================== */

    function obtenirLienAnnonce(annonce) {

        if (annonce.detail_url) {

            return annonce.detail_url;
        }

        const url = new URL(
            modeleDetailUrl,
            window.location.origin
        );

        url.pathname = url.pathname.replace(
            /\/0$/,
            '/' + encodeURIComponent(annonce.id)
        );

        return url.toString();
    }


    /* ========================================
       CREATION DU POPUP LEAFLET
    ======================================== */

    function creerPopup(annoncesVille) {

        const contenu = document.createElement('div');

        const titreVille = document.createElement('strong');

        titreVille.textContent =
            annoncesVille[0].ville +
            ' (' + annoncesVille.length + ' annonce(s))';

        contenu.appendChild(titreVille);


        annoncesVille.forEach(function (annonce) {

            const ligne = document.createElement('div');

            ligne.className = 'emr-map-popup-item';


            if (annonce.photo_url) {

                const image = document.createElement('img');

                image.src = annonce.photo_url;

                image.alt = annonce.titre;

                image.addEventListener('error', function () {

                    image.remove();

                });

                ligne.appendChild(image);
            }


            const infos = document.createElement('div');

            const lien = document.createElement('a');

            lien.href = obtenirLienAnnonce(annonce);

            lien.textContent = annonce.titre;

            infos.appendChild(lien);


            const prix = document.createElement('small');

            prix.textContent =
                Number(annonce.prix_jour).toFixed(2) +
                ' MAD / jour · Voir les détails';

            infos.appendChild(prix);

            ligne.appendChild(infos);

            contenu.appendChild(ligne);

        });

        return contenu;
    }


    /* ========================================
       INITIALISATION DE LA CARTE
    ======================================== */

    function initialiserCarte() {

        if (typeof L === 'undefined') {

            messageCarte.textContent =
                "La carte n'a pas pu se charger. " +
                "Vérifiez votre connexion Internet.";

            messageCarte.hidden = false;

            return;
        }

        messageCarte.hidden = true;

        carte = L.map('emr-map').setView(
            [33.9, -6.0],
            6
        );

        L.tileLayer(

            'https://tile.openstreetmap.org/{z}/{x}/{y}.png',

            {
                maxZoom: 19,

                attribution:
                    '&copy; <a href="https://www.openstreetmap.org/copyright">' +
                    'OpenStreetMap</a> contributors'
            }

        ).addTo(carte);


        /* REGROUPEMENT DES ANNONCES PAR POSITION */

        const groupes = new Map();

        annoncesCarte.forEach(function (annonce) {

            if (
                annonce.latitude == null ||
                annonce.longitude == null
            ) {

                return;
            }

            const latitude = Number(annonce.latitude);

            const longitude = Number(annonce.longitude);

            if (
                !Number.isFinite(latitude) ||
                !Number.isFinite(longitude)
            ) {

                return;
            }

            const cle = latitude + ',' + longitude;

            if (!groupes.has(cle)) {

                groupes.set(cle, []);
            }

            groupes.get(cle).push(annonce);

        });


        const positions = [];


        /* CREATION DES MARQUEURS */

        groupes.forEach(function (annoncesVille) {

            const annonce = annoncesVille[0];

            const position = [

                Number(annonce.latitude),

                Number(annonce.longitude)

            ];

            L.marker(position, {
                icon: L.divIcon({
                    className: 'emr-map-pin',
                    html: '<span><b>' + annoncesVille.length + '</b></span>',
                    iconSize: [30, 34],
                    iconAnchor: [15, 30],
                    popupAnchor: [0, -30]
                })
            })

                .addTo(carte)

                .bindPopup(

                    creerPopup(annoncesVille),

                    {
                        maxWidth: 320
                    }

                );

            positions.push(position);

        });


        /* AJUSTER LE ZOOM */

        if (positions.length > 0) {

            carte.fitBounds(positions, {

                padding: [40, 40],

                maxZoom: 12

            });

        } else {

            messageCarte.textContent =
                'Aucune annonce à placer sur la carte. ' +
                'Certaines villes ne disposent pas encore de coordonnées.';

            messageCarte.hidden = false;
        }


        requestAnimationFrame(function () {

            carte.invalidateSize();

        });

    }


    /* ========================================
       CHANGEMENT LISTE / CARTE
    ======================================== */

    function changerVue(vue) {
        if (!['liste', 'carte', 'mixte'].includes(vue)) vue = 'mixte';
        const afficherCarte = vue !== 'liste';
        panneauListe.hidden = vue === 'carte';
        panneauCarte.hidden = !afficherCarte;
        splitLayout.classList.toggle('is-mixte', vue === 'mixte');
        [[boutonListe, 'liste'], [boutonCarte, 'carte'], [boutonMixte, 'mixte']]
            .forEach(([bouton, mode]) => {
                bouton.classList.toggle('selected', vue === mode);
                bouton.setAttribute('aria-pressed', String(vue === mode));
            });
        champVue.value = vue;
        const url = new URL(window.location.href);
        url.searchParams.set('vue', vue);
        window.history.replaceState(window.history.state, '', url);
        // Conserver le mode lors de la pagination.
        document.querySelectorAll('.emr-pagination a[href]').forEach(lien => {
            const destination = new URL(lien.href, window.location.href);
            destination.searchParams.set('vue', vue);
            lien.href = destination.toString();
        });
        if (afficherCarte) {
            if (!carte) initialiserCarte();
            if (carte) requestAnimationFrame(() => carte.invalidateSize());
        }
    }


    /* ========================================
       EVENEMENTS
    ======================================== */

    boutonListe.addEventListener('click', function () {

        changerVue('liste');

    });


    boutonCarte.addEventListener('click', function () {

        changerVue('carte');

    });

    boutonMixte.addEventListener('click', () => changerVue('mixte'));


    /* PHOTO INTROUVABLE */

    document.querySelectorAll('.emr-result-image img')

        .forEach(function (image) {

            function remplacerImage() {

                const placeholder = document.createElement('span');

                placeholder.className = 'emr-result-placeholder';

                placeholder.textContent = 'Photo indisponible';

                image.replaceWith(placeholder);

            }

            image.addEventListener('error', remplacerImage);

            if (image.complete && image.naturalWidth === 0) {

                remplacerImage();
            }

        });


    /* VUE INITIALE */

    changerVue(

        @json($vueInitiale)

    );

});

</script>

@endpush