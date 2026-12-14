@extends('layouts.app')

@section('title', $annonce->titre)

@section('content')
<div class="ui-detail-page">

    @php
        $objet = $annonce->objet;
        $proprio = $objet->proprietaire;
        $photos = $objet->photos;

        $principale = $photos->firstWhere('est_principale', true)
            ?? $photos->first();

        $autres = $photos
            ->where('id_photo', '!=', optional($principale)->id_photo)
            ->take(4)
            ->values();

        $v = $objet->vehicule;

        $dispoDebut = \Carbon\Carbon::parse(
            $annonce->date_debut_disponibilite
        )->toDateString();

        $dispoFin = \Carbon\Carbon::parse(
            $annonce->date_fin_disponibilite
        )->toDateString();

        $aujourdhui = now()->toDateString();

        $dateMinimum = max($aujourdhui, $dispoDebut);

        /*
        |--------------------------------------------------------------------------
        | Gestion des chemins des photos
        |--------------------------------------------------------------------------
        */

        $urlPhoto = function ($chemin) {

            if (!$chemin) {
                return null;
            }

            $chemin = ltrim($chemin, '/');

            if (\Illuminate\Support\Str::startsWith(
                $chemin,
                ['storage/', 'images/']
            )) {
                return asset($chemin);
            }

            return asset('storage/' . $chemin);
        };

        $dateDebutSelectionnee = request('date_debut', '');
        $dateFinSelectionnee = request('date_fin', '');

        if (!is_string($dateDebutSelectionnee)) {
            $dateDebutSelectionnee = '';
        }

        if (!is_string($dateFinSelectionnee)) {
            $dateFinSelectionnee = '';
        }
    @endphp


    {{-- ==========================================
         FIL D'ARIANE
    ========================================== --}}

    <div class="em-breadcrumb">

        <a href="{{ route('home') }}">
            Accueil
        </a>

        /

        <a href="{{ route('recherche.index', request()->only([
            'date_debut',
            'date_fin'
        ])) }}">
            Recherche
        </a>

        / {{ $annonce->titre }}

    </div>


    {{-- ==========================================
         TITRE DE L'ANNONCE
    ========================================== --}}

    <div class="em-title ui-detail-heading">

        {{ $annonce->titre }} – {{ $annonce->ville }}

        <span class="em-tag">
            {{ $objet->categorie->nom ?? '' }}
        </span>

    </div>


    <div class="ui-detail-layout ui-detail-columns">

        {{-- ==========================================
             COLONNE GAUCHE
        ========================================== --}}

        <div class="ui-detail-main">


            {{-- GALERIE DES PHOTOS --}}

            <div class="em-card">

                <h2>Galerie</h2>

                <div class="em-photo ui-gallery-main">

                    @if($principale)

                        <img
                            id="photo-principale"
                            src="{{ $urlPhoto($principale->chemin_photo) }}"
                            alt="{{ $annonce->titre }}"
                            style="width:100%;height:100%;object-fit:contain;">

                    @else

                        <span>
                            Aucune photo disponible
                        </span>

                    @endif

                </div>


                {{-- PHOTOS SECONDAIRES : seulement celles qui existent --}}

                @if($autres->isNotEmpty())

                    <div class="em-thumbs">

                        @foreach($autres as $i => $photo)

                            <div class="em-photo">

                                <img
                                    src="{{ $urlPhoto($photo->chemin_photo) }}"
                                    alt="Photo {{ $i + 1 }} de {{ $annonce->titre }}"
                                    class="photo-secondaire"
                                    style="cursor:pointer;"
                                    loading="lazy">

                            </div>

                        @endforeach

                    </div>

                @endif

            </div>


            {{-- ==========================================
                 DESCRIPTION ET CARACTERISTIQUES
            ========================================== --}}

            <div class="em-card">

                <h2>Description et caractéristiques</h2>

                <p style="font-size:13px">

                    {{ $objet->description ?: 'Aucune description.' }}

                </p>

                <div class="row g-2">


                    {{-- AUTONOMIE --}}

                    <div class="col-6">

                        <div class="em-spec">

                            <small>Autonomie</small>

                            <strong>

                                {{ $v && $v->autonomie_km !== null
                                    ? (float) $v->autonomie_km . ' km'
                                    : '-' }}

                            </strong>

                        </div>

                    </div>


                    {{-- VITESSE --}}

                    <div class="col-6">

                        <div class="em-spec">

                            <small>Vitesse max</small>

                            <strong>

                                {{ $v && $v->vitesse_max_kmh !== null
                                    ? (float) $v->vitesse_max_kmh . ' km/h'
                                    : '-' }}

                            </strong>

                        </div>

                    </div>


                    {{-- POIDS --}}

                    <div class="col-6">

                        <div class="em-spec">

                            <small>Poids</small>

                            <strong>

                                {{ $v && $v->poids_kg !== null
                                    ? (float) $v->poids_kg . ' kg'
                                    : '-' }}

                            </strong>

                        </div>

                    </div>


                    @if($v && $v->puissance_w !== null)
                        <div class="col-6">
                            <div class="em-spec">
                                <small>Puissance</small>
                                <strong>{{ (int) $v->puissance_w }} W</strong>
                            </div>
                        </div>
                    @endif

                    {{-- MARQUE ET ETAT --}}

                    <div class="col-6">

                        <div class="em-spec">

                            <small>Marque / État</small>

                            <strong>

                                {{ $objet->marque ?: '-' }}

                                ·

                                {{ $objet->etat ?: '-' }}

                            </strong>

                        </div>

                    </div>

                </div>

            </div>


            {{-- ==========================================
                 CONDITIONS DE LOCATION
            ========================================== --}}

            <div class="em-card">

                <h2>Conditions de location</h2>

                <div class="em-spec">

                    Caution à la remise ·
                    Restituée après vérification ·
                    Casque obligatoire

                </div>

            </div>


            {{-- ==========================================
                 CALENDRIER DES DISPONIBILITES
            ========================================== --}}

            <div class="em-card">

                <h2>

                    Disponibilité –

                    {{ $mois->locale('fr')->translatedFormat('F Y') }}

                </h2>

                <div class="em-cal" id="calendrier">

                    @foreach(['L', 'M', 'M', 'J', 'V', 'S', 'D'] as $j)

                        <div class="h">
                            {{ $j }}
                        </div>

                    @endforeach


                    @for($i = 1; $i < $mois->dayOfWeekIso; $i++)

                        <div></div>

                    @endfor


                    @for($d = 1; $d <= $mois->daysInMonth; $d++)

                        @php

                            $date = $mois->copy()
                                ->day($d)
                                ->toDateString();

                            $indispo =
                                in_array($date, $joursReserves)
                                || $date < $aujourdhui
                                || $date < $dispoDebut
                                || $date > $dispoFin;

                        @endphp

                        <div
                            class="d {{ $indispo ? 'off' : '' }}"
                            data-date="{{ $date }}"
                            title="{{ $indispo ? 'Indisponible' : 'Disponible' }}"
                            style="{{ $indispo ? 'cursor:not-allowed;' : 'cursor:pointer;' }}">

                            {{ $d }}

                        </div>

                    @endfor

                </div>

                <div class="d-flex gap-3 mt-3"
                     style="font-size:11px;color:#777;flex-wrap:wrap;">

                    <span>□ Disponible</span>

                    <span style="color:#D99500;">
                        ■ Sélectionné
                    </span>

                    <span>× Indisponible</span>

                </div>

                <p class="text-muted mt-2"
                   style="font-size:11px;">

                    Sélectionnez les dates de début et de fin
                    directement dans le calendrier ou dans le formulaire.

                </p>

            </div>


            {{-- ==========================================
                 AVIS DES CLIENTS
            ========================================== --}}

            <div class="em-card">

                <h2>Avis des clients</h2>

                @forelse($avis as $a)

                    <div class="mb-2 pb-2 border-bottom"
                         style="font-size:13px">

                        <strong>

                            {{ $a->prenom }}

                            {{ strtoupper(substr($a->nom, 0, 1)) }}.

                        </strong>

                        <span class="em-star">

                            {{ str_repeat(
                                '★',
                                max(0, min(5, (int) (
                                    $a->note_objet ?? $a->note_sympathie
                                )))
                            ) }}

                        </span>

                        <small class="text-muted">

                            ·

                            {{ \Carbon\Carbon::parse($a->date_evaluation)
                                ->locale('fr')
                                ->translatedFormat('M Y') }}

                        </small>

                        <div>
                            {{ $a->commentaire }}
                        </div>

                    </div>

                @empty

                    <p class="em-empty">

                        Aucun avis pour le moment.

                    </p>

                @endforelse

            </div>

        </div>


        {{-- ==========================================
             COLONNE DROITE
        ========================================== --}}

        <div class="ui-detail-aside">


            {{-- ==========================================
                 FORMULAIRE DE RESERVATION
            ========================================== --}}

            <div class="em-card ui-detail-booking">

                <h2>Réserver ce véhicule</h2>

                <div class="ui-price">

                    {{ number_format($annonce->prix_jour, 2, ',', ' ') }}

                    MAD

                    <small style="font-size:12px;font-weight:400">

                        / jour

                    </small>

                </div>


                <form
                    method="GET"
                    action="{{ route('reservations.create', [
                        'idAnnonce' => $annonce->id_annonce
                    ]) }}"
                    class="em-field mt-3"
                    id="form-resa"
                    data-prix="{{ $annonce->prix_jour }}"
                    data-livraison="{{ $annonce->prix_livraison ?? 0 }}">


                    {{-- DATE DE DEBUT --}}

                    <label for="d1">

                        Début

                    </label>

                    <input
                        type="date"
                        name="date_debut"
                        id="d1"
                        min="{{ $dateMinimum }}"
                        max="{{ $dispoFin }}"
                        value="{{ $dateDebutSelectionnee }}"
                        required>


                    {{-- DATE DE FIN --}}

                    <label for="d2">

                        Fin

                    </label>

                    <input
                        type="date"
                        name="date_fin"
                        id="d2"
                        min="{{ $dateMinimum }}"
                        max="{{ $dispoFin }}"
                        value="{{ $dateFinSelectionnee }}"
                        required>


                    {{-- LIVRAISON --}}

                    @if($annonce->livraison_possible)

                        <div class="em-check">

                            <label>

                                <input
                                    type="checkbox"
                                    name="livraison"
                                    id="livraison"
                                    value="1"
                                    @checked(request()->boolean('livraison'))>

                                Livraison de l'objet

                                (+ {{ number_format(
                                    $annonce->prix_livraison ?? 0,
                                    2,
                                    ',',
                                    ' '
                                ) }} MAD)

                            </label>

                        </div>

                    @endif


                    {{-- MESSAGE D'ERREUR --}}

                    <div
                        id="reservation-erreur"
                        class="alert alert-danger mt-2"
                        role="alert"
                        style="font-size:12px;"
                        hidden>

                    </div>


                    {{-- TOTAL --}}

                    <div class="em-total">

                        <span id="nbj">

                            Total (0 jour)

                        </span>

                        <strong id="total">

                            0 MAD

                        </strong>

                    </div>


                    {{-- UTILISATEUR CONNECTE --}}

                    @auth

                        @if(Auth::user()->role === 'CLIENT')

                            <button
                                type="submit"
                                id="btn-reserver"
                                class="em-btn em-btn-yellow w-100">

                                Réserver

                            </button>

                        @else

                            <p class="text-muted"
                               style="font-size:12px;">

                                Seuls les clients peuvent effectuer
                                une réservation.

                            </p>

                        @endif


                    {{-- VISITEUR NON CONNECTE --}}

                    @else

                        <button
                            type="submit"
                            id="btn-reserver"
                            class="em-btn em-btn-yellow w-100">

                            Réserver

                        </button>

                        <small class="text-muted">

                            Connexion requise pour réserver.

                        </small>

                    @endauth

                </form>

            </div>


            {{-- ==========================================
                 INFORMATIONS DU PROPRIETAIRE
            ========================================== --}}

            <div class="em-card">

                <h2>Propriétaire</h2>

                <div class="d-flex align-items-center gap-2">

                    <span class="em-avatar"
                          style="width:40px;height:40px;font-size:13px">

                        {{ strtoupper(substr($proprio->prenom, 0, 1)) }}

                        {{ strtoupper(substr($proprio->nom, 0, 1)) }}

                    </span>

                    <div>

                        <strong>

                            {{ $proprio->prenom }}

                            {{ strtoupper(substr($proprio->nom, 0, 1)) }}.

                        </strong>

                        <div style="font-size:11px;color:#777">

                            Membre depuis

                            {{ \Carbon\Carbon::parse($proprio->date_inscription)
                                ->locale('fr')
                                ->translatedFormat('F Y') }}

                        </div>

                        <div style="font-size:12px">

                            <span class="em-star">

                                ★

                                {{ $statsProprio->nb
                                    ? number_format($statsProprio->note, 1)
                                    : '-' }}

                            </span>

                            ({{ $statsProprio->nb }} avis)

                            · {{ $objetsLoues }} objets loués

                        </div>

                    </div>

                </div>

            </div>


            {{-- ==========================================
                 OBJETS SIMILAIRES
            ========================================== --}}

            <div class="em-card">

                <h2>Objets similaires</h2>

                @forelse($similaires as $s)

                    @php
                        $ph = $s->objet->photos
                            ->firstWhere('est_principale', true)
                            ?? $s->objet->photos->first();
                    @endphp

                    <a
                        class="em-similar"
                        href="{{ route('annonces.show', array_merge(
                            ['id' => $s->id_annonce],
                            request()->only([
                                'date_debut',
                                'date_fin'
                            ])
                        )) }}">

                        <div class="em-photo">

                            @if($ph)

                                <img
                                    src="{{ $urlPhoto($ph->chemin_photo) }}"
                                    alt="{{ $s->titre }}"
                                    loading="lazy">

                            @endif

                        </div>

                        <div>

                            <strong>

                                {{ $s->titre }}

                            </strong>

                            <span>

                                {{ number_format(
                                    $s->prix_jour,
                                    2,
                                    ',',
                                    ' '
                                ) }}

                                MAD/jour

                            </span>

                        </div>

                    </a>

                @empty

                    <p class="em-empty">

                        Aucun objet similaire.

                    </p>

                @endforelse

            </div>

        </div>

    </div>

</div> {{-- /ui-detail-page --}}
@endsection


{{-- ==========================================
     JAVASCRIPT
========================================== --}}

@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {


    const form = document.getElementById('form-resa');

    const d1 = document.getElementById('d1');

    const d2 = document.getElementById('d2');

    const liv = document.getElementById('livraison');

    const nbj = document.getElementById('nbj');

    const totalElement = document.getElementById('total');

    const erreur = document.getElementById('reservation-erreur');

    const boutonReserver = document.getElementById('btn-reserver');

    const joursCalendrier =
        document.querySelectorAll('#calendrier .d');

    const joursReserves =
        {{ \Illuminate\Support\Js::from($joursReserves) }};


    if (!form || !d1 || !d2) {

        return;
    }


    const dateMinimum = d1.min;

    const dateMaximum = d1.max;

    const prix = Number(form.dataset.prix) || 0;

    const fraisLivraison = Number(form.dataset.livraison) || 0;


    /* ==========================================
       AFFICHAGE DES ERREURS
    ========================================== */

    function afficherErreur(message) {

        erreur.textContent = message;

        erreur.hidden = !message;

    }


    /* ==========================================
       VERIFICATION DES DATES
    ========================================== */

    function verifierDates() {

        if (!d1.value || !d2.value) {

            return false;
        }

        if (d1.value < dateMinimum) {

            afficherErreur(
                "La date de début est invalide."
            );

            return false;
        }

        if (d2.value < d1.value) {

            afficherErreur(
                "La date de fin doit être supérieure ou égale à la date de début."
            );

            return false;
        }

        if (d1.value > dateMaximum ||
            d2.value > dateMaximum) {

            afficherErreur(
                "Les dates dépassent la période de disponibilité."
            );

            return false;
        }


        const periodeReservee = joursReserves.some(function (date) {

            return date >= d1.value && date <= d2.value;

        });


        if (periodeReservee) {

            afficherErreur(
                "Cette période contient des jours déjà réservés."
            );

            return false;
        }


        afficherErreur('');

        return true;

    }


    /* ==========================================
       CALCUL DU PRIX TOTAL
    ========================================== */

    function maj() {

        afficherErreur('');

        d2.min = d1.value
            ? (d1.value > dateMinimum ? d1.value : dateMinimum)
            : dateMinimum;


        const datesValides = verifierDates();

        let jours = 0;


        if (datesValides) {

            const debut = new Date(
                d1.value + 'T00:00:00Z'
            );

            const fin = new Date(
                d2.value + 'T00:00:00Z'
            );

            jours = Math.round(
                (fin - debut) / 86400000
            ) + 1;

        }


        const livraison =
            liv && liv.checked && jours > 0
                ? fraisLivraison
                : 0;


        const montantTotal =
            jours * prix + livraison;


        nbj.textContent =
            'Total (' +
            jours +
            ' jour' +
            (jours > 1 ? 's' : '') +
            ')';


        totalElement.textContent =
            montantTotal.toLocaleString('fr-FR', {

                minimumFractionDigits: 2,

                maximumFractionDigits: 2

            }) + ' MAD';


        /* METTRE A JOUR LE CALENDRIER */

        joursCalendrier.forEach(function (caseJour) {

            const date = caseJour.dataset.date;

            caseJour.classList.toggle(

                'sel',

                datesValides &&
                date >= d1.value &&
                date <= d2.value &&
                !caseJour.classList.contains('off')

            );

        });


        /* ACTIVER OU DESACTIVER LE BOUTON */

        if (boutonReserver) {

            boutonReserver.disabled = !datesValides;

            boutonReserver.style.opacity =
                datesValides ? '1' : '0.6';

            boutonReserver.style.cursor =
                datesValides ? 'pointer' : 'not-allowed';

        }

    }


    /* ==========================================
       SELECTION DIRECTE DANS LE CALENDRIER
    ========================================== */

    joursCalendrier.forEach(function (caseJour) {

        caseJour.addEventListener('click', function () {


            if (caseJour.classList.contains('off')) {

                return;
            }


            const date = caseJour.dataset.date;


            /*
             * Premier clic :
             * définir la date de début.
             */

            if (!d1.value || d2.value) {

                d1.value = date;

                d2.value = '';

            }


            /*
             * Deuxième clic :
             * définir la date de fin.
             */

            else {

                if (date < d1.value) {

                    d2.value = d1.value;

                    d1.value = date;

                } else {

                    d2.value = date;

                }

            }


            maj();

        });

    });


    /* ==========================================
       EVENEMENTS DES CHAMPS
    ========================================== */

    d1.addEventListener('change', function () {

        if (d2.value && d2.value < d1.value) {

            d2.value = '';

        }

        maj();

    });


    d2.addEventListener('change', maj);


    if (liv) {

        liv.addEventListener('change', maj);

    }


    /* ==========================================
       VERIFICATION AVANT TRANSMISSION
    ========================================== */

    form.addEventListener('submit', function (event) {

        if (!verifierDates()) {

            event.preventDefault();

            if (!d1.value || !d2.value) {

                afficherErreur(
                    "Veuillez sélectionner les deux dates."
                );

            }

        }

    });


    /* ==========================================
       GALERIE INTERACTIVE
    ========================================== */

    const photoPrincipale =
        document.getElementById('photo-principale');


    document.querySelectorAll('.photo-secondaire')

        .forEach(function (photo) {

            photo.addEventListener('click', function () {

                if (photoPrincipale) {

                    const anciennePhoto = photoPrincipale.src;

                    photoPrincipale.src = photo.src;

                    photo.src = anciennePhoto;

                }

            });

        });


    /* ==========================================
       CALCUL INITIAL
    ========================================== */

    maj();

});

</script>

@endpush
@push('styles')

<style>

    /* Galerie principale */

    .em-photo {
        background: #ffffff !important;
        border: 1px solid #eeeeee;
        border-radius: 10px;
    }

    #photo-principale {
        width: 100%;
        height: 100%;
        object-fit: contain !important;
        background: #ffffff !important;
    }

    /* Photos secondaires */

    .em-thumbs .em-photo {
        height: 100px;
        background: #ffffff !important;
        border: 1px solid #eeeeee;
        padding: 6px;
    }

    .em-thumbs img {
        width: 100%;
        height: 100%;
        object-fit: contain !important;
        cursor: pointer;
    }

    /* Objets similaires */

    .em-similar .em-photo {
        background: #ffffff !important;
    }

    .em-similar .em-photo img {
        object-fit: contain !important;
    }

    .ui-detail-page { max-width: 1400px; margin: auto; }
    .ui-detail-heading { font-size: clamp(23px, 3vw, 34px); font-weight: 800; margin: 14px 0 22px; }
    .ui-detail-columns { display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr); gap: 24px; align-items: start; }
    .ui-detail-main, .ui-detail-aside { min-width: 0; }
    .ui-detail-page .em-card { border-radius: 16px; border: 1px solid #E7E3DE; box-shadow: 0 4px 14px #00000008; }
    .ui-detail-page .ui-gallery-main { height: clamp(250px, 36vw, 420px); aspect-ratio: auto; padding: 15px; }
    .ui-detail-page .em-spec { padding: 14px; border-radius: 12px; background: #FAF9F7; }
    .ui-detail-page .em-photo { background: white !important; }
    .ui-detail-page .ui-price { font-size: 30px; font-weight: 800; }
    .ui-detail-page .em-total { border-top: 1px solid #E7E3DE; padding-top: 14px; margin-top: 18px; }
    .ui-detail-page #reservation-erreur[hidden] { display: none !important; }
    .ui-detail-page .em-similar .em-photo { flex-shrink: 0; }
    @media (max-width: 992px) { .ui-detail-columns { grid-template-columns: minmax(0, 1fr); } }
</style>

@endpush