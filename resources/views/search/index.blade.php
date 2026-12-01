<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Résultats de recherche - E-Mobility Rent</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    >

    <style>
        :root {
            --emr-yellow: #ffb92e;
            --emr-dark: #242424;
            --emr-bg: #f3eee9;
            --emr-border: #e7e1db;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--emr-bg);
            color: #242424;
            font-family: Arial, sans-serif;
        }

    
        .emr-layout {
            display: grid;
            grid-template-columns: 220px minmax(0, 1fr);
            min-height: 100vh;
        }

        .emr-main {
            min-width: 0;
        }

        .emr-sidebar {
            background: var(--emr-dark);
            color: white;
            padding: 25px 15px;
            display: flex;
            flex-direction: column;
            gap: 35px;
        }

        .emr-logo {
            width: 100%;
            background: white;
            border-radius: 12px;
            padding: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .emr-logo-image {
            width: 100%;
            height: auto;
            max-height: 80px;
            object-fit: contain;
            display: block;
        }

        .emr-menu {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .emr-menu a,
        .emr-menu span {
            display: block;
            padding: 13px;
            border-radius: 7px;
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .emr-menu .active {
            background: var(--emr-yellow);
            color: #242424;
            font-weight: bold;
        }

        .emr-menu .inactive {
            color: #d5d5d5;
        }

        .emr-sidebar-bottom {
            margin-top: auto;
            padding: 12px;
            font-size: 13px;
            color: #dedede;
        }

        .emr-topbar {
            background: white;
            padding: 18px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            border-bottom: 1px solid var(--emr-border);
        }

        .emr-topbar-search {
            background: #f4f1ed;
            padding: 12px 18px;
            border-radius: 6px;
            color: #777;
            width: min(420px, 100%);
            font-size: 13px;
        }

        .emr-topbar-user {
            display: flex;
            align-items: center;
            gap: 15px;
            white-space: nowrap;
            font-size: 13px;
        }

        .emr-avatar {
            background: #242424;
            color: var(--emr-yellow);
            border-radius: 50%;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }


        .emr-content {
            max-width: 1400px;
            margin: auto;
            padding: 35px 28px;
        }

        .emr-breadcrumb {
            color: #777;
            font-size: 13px;
            margin-bottom: 10px;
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
            font-size: 27px;
            font-weight: bold;
        }

     
        .emr-view-switch {
            display: flex;
            border: 1px solid #242424;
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
            background: #242424;
            color: white;
        }

        .emr-view-switch button:not(.selected):hover {
            background: #f5f2ee;
        }

        .emr-view-switch button:focus-visible {
            outline: 3px solid var(--emr-yellow);
            outline-offset: -3px;
        }
        .emr-search-layout {
            display: grid;
            grid-template-columns: 235px minmax(0, 1fr);
            align-items: start;
            gap: 18px;
        }

        .emr-filters {
            background: white;
            padding: 20px;
            border-radius: 12px;
            border: 1px solid var(--emr-border);
        }

        .emr-filters h2 {
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 22px;
        }

        .emr-filter-group {
            margin-bottom: 19px;
        }

        .emr-filter-group label {
            display: block;
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        .emr-filter-control {
            width: 100%;
            background: #f5f2ee;
            border: 1px solid #e1ddd8;
            border-radius: 7px;
            padding: 11px;
            font-size: 13px;
        }

        .emr-filter-control:focus {
            outline: 2px solid var(--emr-yellow);
        }

        .emr-apply-button {
            background: var(--emr-yellow);
            color: #242424;
            border: none;
            border-radius: 7px;
            padding: 12px;
            width: 100%;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
        }

        .emr-apply-button:hover {
            background: #f2ab17;
        }

        .emr-future-filters {
            margin-top: 20px;
            color: #888;
            font-size: 12px;
            line-height: 1.6;
        }

        .emr-results {
            display: flex;
            flex-direction: column;
            gap: 14px;
            min-width: 0;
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
            border-radius: 12px;
            min-height: 170px;
        }

        .emr-result-image {
            width: 155px;
            height: 140px;
            background: #fff1c9;
            border-radius: 9px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .emr-result-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .emr-result-placeholder {
            font-size: 55px;
        }

        .emr-result-info h3 {
            font-size: 18px;
            font-weight: bold;
            margin: 0 0 12px;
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

        .emr-result-price {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            justify-content: space-between;
            gap: 30px;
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
    background: #242424;
    color: white;
    padding: 11px 15px;
    border-radius: 7px;
    font-size: 12px;
    white-space: nowrap;
    text-decoration: none;
    text-align: center;
    cursor: pointer;
}

.emr-details-button:hover {
    background: #ffb92e;
    color: #242424;
}
        .emr-details-button:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }

        .emr-rating {
            font-size: 13px;
            color: #555;
            margin: 6px 0;
        }

        .emr-rating strong {
            color: #d99500;
            font-weight: bold;
        }

        .emr-rating-empty {
            font-size: 13px;
            color: #999;
            margin: 6px 0;
        }

        .emr-pagination {
            margin-top: 20px;
        }

        [hidden] {
            display: none !important;
        }

        .emr-map-panel {
            min-width: 0;
            background: white;
            border: 1px solid var(--emr-border);
            padding: 14px;
            border-radius: 12px;
        }

        .emr-map-note {
            color: #666;
            font-size: 13px;
            margin: 0 0 12px;
        }

        #emr-map {
            width: 100%;
            height: 530px;
            border-radius: 9px;
            background: #f3eee9;
        }

        .emr-map-popup-item {
            display: flex;
            gap: 10px;
            align-items: center;
            padding: 9px 0;
            border-bottom: 1px solid #eee;
        }

        .emr-map-popup-item:last-child {
            border-bottom: 0;
        }

        .emr-map-popup-item img {
            width: 70px;
            height: 55px;
            object-fit: contain;
            border-radius: 6px;
            background: #fff1c9;
        }

        .emr-map-popup-item a {
            display: block;
            color: #242424;
            font-weight: bold;
            text-decoration: underline;
        }

        .emr-map-popup-item small {
            color: #666;
        }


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
            .emr-layout {
                grid-template-columns: 1fr;
            }

            .emr-sidebar {
                display: none;
            }

            .emr-search-layout {
                grid-template-columns: 1fr;
            }

            .emr-page-heading h1 {
                font-size: 22px;
            }
        }

        @media (max-width: 520px) {
            .emr-content {
                padding: 20px 12px;
            }

            .emr-topbar {
                padding: 12px;
            }

            .emr-topbar-user {
                display: none;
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
    </style>
</head>

<body>

<div class="emr-layout">

    <aside class="emr-sidebar">

        <div class="emr-logo">
            <img
                src="{{ asset('images/logo-emobility.png') }}"
                alt="Logo E-Mobility Rent"
                class="emr-logo-image"
            >
        </div>

        <nav class="emr-menu">

            <a
                href="{{ route('recherche.index') }}"
                class="active"
            >
                Recherche
            </a>

            <span class="inactive">Mes locations</span>
            <span class="inactive">Réservations</span>
            <span class="inactive">Évaluations</span>
            <span class="inactive">Notifications</span>
            <span class="inactive">Espace agent</span>
            <span class="inactive">Paramètres</span>

        </nav>

        <div class="emr-sidebar-bottom">
            E-Mobility Rent
            <div>Application de location électrique</div>
        </div>

    </aside>
    <main class="emr-main">

        <header class="emr-topbar">

            <div class="emr-topbar-search">
                Rechercher un véhicule électrique...
            </div>

            <div class="emr-topbar-user">
                <span>Dirhams (MAD)</span>
                <span>Compte client</span>
                <span class="emr-avatar">EM</span>
            </div>

        </header>

        <section class="emr-content">

            <div class="emr-breadcrumb">
                Accueil / Résultats
            </div>

            <!-- ==============================
                 TITRE + LISTE / CARTE
            ============================== -->

            <div class="emr-page-heading">

                <h1>
                    {{ $annonces->total() }} résultats

                    @if(request('ville'))
                        à {{ request('ville') }}
                    @endif
                </h1>

                <div class="emr-view-switch">

                    <button
                        type="button"
                        id="emr-btn-liste"
                        class="selected"
                        aria-pressed="true"
                    >
                        Liste
                    </button>

                    <button
                        type="button"
                        id="emr-btn-carte"
                        aria-pressed="false"
                    >
                        Carte
                    </button>

                </div>

            </div>

            <div class="emr-search-layout">

                <aside class="emr-filters">

                    <h2>FILTRES</h2>

                    <form
                        action="{{ route('recherche.index') }}"
                        method="GET"
                    >
                        <input
                            type="hidden"
                            id="emr-vue-input"
                            name="vue"
                            value="{{ request('vue') === 'carte' ? 'carte' : 'liste' }}"
                        >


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
                                placeholder="Toutes les villes"
                            >

                            <datalist id="villes-disponibles">

                                @foreach($villes as $ville)
                                    <option value="{{ $ville }}"></option>
                                @endforeach

                            </datalist>

                        </div>
                             <div class="emr-filter-group">

                            <label for="categorie">
                                Catégorie
                            </label>

                            <select
                                id="categorie"
                                name="categorie"
                                class="emr-filter-control"
                            >

                                <option value="">
                                    Toutes
                                </option>

                                @foreach($categories as $categorie)

                                    <option
                                        value="{{ $categorie->id_categorie }}"
                                        @selected(request('categorie') == $categorie->id_categorie)
                                    >
                                        {{ $categorie->nom }}
                                    </option>

                                @endforeach

                            </select>

                        </div>

                      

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
                                placeholder="Ex : 200 MAD"
                            >

                        </div>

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
                                value="{{ request('date_debut') }}"
                            >

                        </div>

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
                                value="{{ request('date_fin') }}"
                            >

                        </div>

                      <div class="emr-filter-group">

                            <label for="note_objet_min">
                                Note minimale de l'objet
                            </label>

                            <select
                                id="note_objet_min"
                                name="note_objet_min"
                                class="emr-filter-control"
                            >

                                <option value="">
                                    Toutes les notes
                                </option>

                                @for($note = 5; $note >= 1; $note--)

                                    <option
                                        value="{{ $note }}"
                                        @selected(request('note_objet_min') == $note)
                                    >
                                        ⭐ {{ $note }} étoiles et plus
                                    </option>

                                @endfor

                            </select>

                        </div>

                        <div class="emr-filter-group">

                            <label for="note_partenaire_min">
                                Note minimale du partenaire
                            </label>

                            <select
                                id="note_partenaire_min"
                                name="note_partenaire_min"
                                class="emr-filter-control"
                            >

                                <option value="">
                                    Toutes les notes
                                </option>

                                @for($note = 5; $note >= 1; $note--)

                                    <option
                                        value="{{ $note }}"
                                        @selected(request('note_partenaire_min') == $note)
                                    >
                                        ⭐ {{ $note }} étoiles et plus
                                    </option>

                                @endfor

                            </select>

                        </div>

                        <div class="emr-filter-group">

                            <label for="tri">
                                Trier par
                            </label>

                            <select
                                id="tri"
                                name="tri"
                                class="emr-filter-control"
                            >

                                <option
                                    value="recent"
                                    @selected(request('tri', 'recent') == 'recent')
                                >
                                    Plus récentes
                                </option>

                                <option
                                    value="prix_asc"
                                    @selected(request('tri') == 'prix_asc')
                                >
                                    Prix croissant
                                </option>

                                <option
                                    value="prix_desc"
                                    @selected(request('tri') == 'prix_desc')
                                >
                                    Prix décroissant
                                </option>

                            </select>

                        </div>

               

                        <button
                            type="submit"
                            class="emr-apply-button"
                        >
                            Appliquer les filtres
                        </button>

                    </form>

                    <div class="emr-future-filters">
                        Les filtres par note et par dates de disponibilité
                        s'appliquent aussi à la carte.
                    </div>

                </aside>

                <div class="emr-results">

                    
                    @if($errors->any())

                        <div class="alert alert-danger">
                            Vérifie les critères saisis.
                        </div>

                    @endif

                    @if($annonces->total() === 0 && ($villeSuggeree ?? null))

                        <div class="alert alert-warning">

                            Voulez-vous dire

                            <a href="{{ route('recherche.index', array_merge(
                                request()->except('ville'),
                                ['ville' => $villeSuggeree]
                            )) }}">

                                <strong>
                                    {{ $villeSuggeree }}
                                </strong>

                            </a>
                            ?

                        </div>

                    @endif
                    <div
                        id="emr-liste-panel"
                        class="emr-list-panel"
                    >

                        @forelse($annonces as $annonce)

                            <article class="emr-result-card">

                               
                                <div class="emr-result-image">

                                    @if($annonce->objet?->photoPrincipale)

                                        <img
                                            src="{{ asset($annonce->objet->photoPrincipale->chemin_photo) }}"
                                            alt="{{ $annonce->titre }}"
                                        >

                                    @else

                                        <span class="emr-result-placeholder">
                                            🛴
                                        </span>

                                    @endif

                                </div>

                                <div class="emr-result-info">

                                    <h3>
                                        {{ $annonce->titre }}
                                    </h3>

                                    <p class="emr-category">
                                        {{ $annonce->objet?->categorie?->nom ?? 'Catégorie non définie' }}
                                    </p>

                                    <p>
                                        📍 {{ $annonce->ville }}
                                    </p>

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

                            
                                <div class="emr-result-price">

                                    <strong>

                                        {{ number_format(
                                            (float) $annonce->prix_jour,
                                            0,
                                            ',',
                                            ' '
                                        ) }}

                                        MAD<small>/jour</small>

                                    </strong>

                                    <a
    href="{{ route('reservations.create', ['idAnnonce' => $annonce->id_annonce]) }}"
    class="emr-details-button"
>
    Réserver
</a>

                                </div>

                            </article>

                        @empty

                            <div class="alert alert-info">
                                Aucune annonce trouvée pour ces critères.
                            </div>

                        @endforelse

                        <div class="emr-pagination">
                            {{ $annonces->links('pagination::bootstrap-5') }}
                        </div>

                    </div>

                    <div
                        id="emr-carte-panel"
                        class="emr-map-panel"
                        hidden
                    >

                        <p class="emr-map-note">
                            📍 Les marqueurs indiquent le centre approximatif
                            des villes, pas l'adresse exacte des véhicules.
                            Cliquez sur un marqueur pour voir les annonces.
                        </p>

                        <div
                            id="emr-map"
                            role="region"
                            aria-label="Carte des annonces"
                        ></div>

                        <div
                            id="emr-map-message"
                            class="alert alert-info mt-3"
                            hidden
                        ></div>

                    </div>

                </div>

            </div>

        </section>

    </main>

</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const boutonListe = document.getElementById('emr-btn-liste');
    const boutonCarte = document.getElementById('emr-btn-carte');

    const panneauListe = document.getElementById('emr-liste-panel');
    const panneauCarte = document.getElementById('emr-carte-panel');

    const champVue = document.getElementById('emr-vue-input');

    const messageCarte = document.getElementById('emr-map-message');

    const annoncesCarte = {{ \Illuminate\Support\Js::from($annoncesCarte) }};

    let carte = null;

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

                ligne.appendChild(image);
            }

            const infos = document.createElement('div');

            const lien = document.createElement('a');

            lien.href = annonce.reservation_url;
            lien.textContent = annonce.titre;

            infos.appendChild(lien);

            const prix = document.createElement('small');

            prix.textContent =
                Number(annonce.prix_jour).toFixed(2) +
                ' MAD / jour · Réserver';

            infos.appendChild(prix);

            ligne.appendChild(infos);

            contenu.appendChild(ligne);
        });

        return contenu;
    }

    function initialiserCarte() {

        if (typeof L === 'undefined') {

            messageCarte.textContent =
                "La carte n'a pas pu se charger. " +
                "Vérifiez votre connexion Internet.";

            messageCarte.hidden = false;

            return;
        }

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
        const groupes = new Map();

        annoncesCarte.forEach(function (annonce) {

            const cle =
                annonce.latitude + ',' +
                annonce.longitude;

            if (!groupes.has(cle)) {
                groupes.set(cle, []);
            }

            groupes.get(cle).push(annonce);
        });

        const positions = [];

        groupes.forEach(function (annoncesVille) {

            const annonce = annoncesVille[0];

            const position = [
                annonce.latitude,
                annonce.longitude
            ];

            L.marker(position)
                .addTo(carte)
                .bindPopup(
                    creerPopup(annoncesVille),
                    {
                        maxWidth: 320
                    }
                );

            positions.push(position);
        });

        if (positions.length > 0) {

            carte.fitBounds(positions, {
                padding: [40, 40],
                maxZoom: 12
            });

        } else {

            messageCarte.textContent =
                'Aucune annonce à placer sur la carte ' +
                'pour cette recherche. Certaines villes ' +
                'ne disposent pas encore de coordonnées.';

            messageCarte.hidden = false;
        }

        requestAnimationFrame(function () {
            carte.invalidateSize();
        });
    }
    function changerVue(vue) {

        const afficherCarte = vue === 'carte';

        panneauListe.hidden = afficherCarte;
        panneauCarte.hidden = !afficherCarte;

        boutonCarte.classList.toggle(
            'selected',
            afficherCarte
        );

        boutonListe.classList.toggle(
            'selected',
            !afficherCarte
        );
        boutonCarte.setAttribute(
            'aria-pressed',
            String(afficherCarte)
        );

        boutonListe.setAttribute(
            'aria-pressed',
            String(!afficherCarte)
        );

        champVue.value = afficherCarte
            ? 'carte'
            : 'liste';

        if (afficherCarte) {

            if (!carte) {

                initialiserCarte();

            } else {

                requestAnimationFrame(function () {
                    carte.invalidateSize();
                });
            }
        }
    }


    boutonListe.addEventListener('click', function () {

        changerVue('liste');

    });

    boutonCarte.addEventListener('click', function () {

        changerVue('carte');

    });

    changerVue(
        @json(request('vue') === 'carte' ? 'carte' : 'liste')
    );

});
</script>

</body>
</html>