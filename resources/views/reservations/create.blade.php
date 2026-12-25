<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Réservation - E-Mobility Rent</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background: #f5f0eb;
            color: #252525;
        }

        .reservation-card {
            background: white;
            border-radius: 18px;
            padding: 30px;
        }

        .btn-yellow {
            background: #ffbd59;
            border: none;
            border-radius: 10px;
            padding: 12px 20px;
        }

        .btn-yellow:hover {
            background: #f5a623;
            color: #252525;
        }

        .vehicle-image {
            width: 100%;
            height: 250px;
            object-fit: contain;
            border-radius: 12px;
            background: #fafafa;
        }

        .form-control,
        .form-select {
            padding: 12px;
        }
    </style>
</head>

<body>

    <div class="container py-5">

        <h1 class="fw-bold mb-2">E-Mobility Rent</h1>

        <a href="{{ route('recherche.index') }}" class="text-decoration-none text-dark">
            ← Retour aux résultats
        </a>

        <h2 class="fw-bold mt-4 mb-4">
            Réserver un véhicule
        </h2>

        <div class="row g-4">

            <div class="col-md-5">

                <div class="reservation-card shadow-sm">

                    @if($annonce->objet?->photoPrincipale?->chemin_photo)
                        @php
                            $cheminPhoto = $annonce->objet->photoPrincipale->chemin_photo;

                            $photoUrl = \Illuminate\Support\Str::startsWith($cheminPhoto, ['http://', 'https://'])
                                ? $cheminPhoto
                                : (
                                    \Illuminate\Support\Str::startsWith(ltrim($cheminPhoto, '/'), ['images/', 'storage/'])
                                    ? asset(ltrim($cheminPhoto, '/'))
                                    : asset('storage/' . ltrim($cheminPhoto, '/'))
                                );
                        @endphp

                        <img src="{{ $photoUrl }}" alt="{{ $annonce->titre }}" class="vehicle-image mb-3">
                    @endif

                    <h3 class="fw-bold">
                        {{ $annonce->titre }}
                    </h3>

                    <p class="text-muted">
                        {{ $annonce->objet?->categorie?->nom }}
                    </p>

                    <p>📍 {{ $annonce->ville }}</p>

                    <h4 class="fw-bold">
                        {{ number_format($annonce->prix_jour, 2) }}
                        DH / jour
                    </h4>

                    <hr>

                    <p>
                        <strong>Disponible du :</strong>
                        {{ $annonce->date_debut_disponibilite }}
                    </p>

                    <p>
                        <strong>Jusqu'au :</strong>
                        {{ $annonce->date_fin_disponibilite }}
                    </p>

                </div>

            </div>

            <div class="col-md-7">

                <div class="reservation-card shadow-sm">

                    <h3 class="fw-bold mb-4">
                        Informations de réservation
                    </h3>

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form id="form_reservation" action="{{ route('reservations.store', ['idAnnonce' => $annonce->id_annonce]) }}"
                        method="POST">

                        @csrf

                        <div class="mb-3">

                            <label class="form-label">
                                Date de début
                            </label>

                            <input type="date" id="date_debut" name="date_debut" class="form-control"
                                min="{{ max(now()->toDateString(), $annonce->date_debut_disponibilite) }}"
                                max="{{ $annonce->date_fin_disponibilite }}"
                                value="{{ old('date_debut', request('date_debut')) }}" required>

                        </div>

                        <div class="mb-3">

                            <button type="button" id="btn_verifier" class="btn btn-outline-dark w-100">
                                Vérifier la disponibilité
                            </button>

                            <div id="disponibilite_message" class="alert d-none mt-3" role="status"></div>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Date de fin
                            </label>

                            <input type="date" id="date_fin" name="date_fin" class="form-control"
                                min="{{ max(now()->toDateString(), $annonce->date_debut_disponibilite) }}"
                                max="{{ $annonce->date_fin_disponibilite }}"
                                value="{{ old('date_fin', request('date_fin')) }}"
                                aria-describedby="duree_message" required>

                            <div id="duree_message" class="alert alert-danger d-none mt-2" role="alert"></div>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Mode de récupération
                            </label>

                            <select id="mode_recuperation" name="mode_recuperation" class="form-select">

                                <option value="RETRAIT" @selected(
                                    old(
                                        'mode_recuperation',
                                        request()->boolean('livraison')
                                        && $annonce->livraison_possible
                                        ? 'LIVRAISON'
                                        : 'RETRAIT'
                                    ) === 'RETRAIT'
                                )>
                                    Retrait sur place
                                </option>

                                @if($annonce->livraison_possible)

                                    <option value="LIVRAISON" @selected(
                                        old(
                                            'mode_recuperation',
                                            request()->boolean('livraison')
                                            ? 'LIVRAISON'
                                            : 'RETRAIT'
                                        ) === 'LIVRAISON'
                                    )>
                                        Livraison à domicile
                                    </option>

                                @endif

                            </select>

                        </div>

                        <div class="mb-3 d-none" id="bloc_livraison">

                            <label class="form-label">
                                Adresse de livraison
                            </label>

                            <input type="text" id="adresse_livraison" name="adresse_livraison" class="form-control"
                                placeholder="Votre adresse complète" value="{{ old('adresse_livraison') }}">

                        </div>

                        <hr>

                        <h5 class="fw-bold">
                            Récapitulatif
                        </h5>

                        <p>
                            Prix par jour :
                            <strong>
                                {{ number_format($annonce->prix_jour, 2) }} DH
                            </strong>
                        </p>

                        <p>
                            Nombre de jours :
                            <strong id="nombre_jours">0</strong>
                        </p>

                        <p>
                            Frais de livraison :
                            <strong id="frais_livraison">0.00 DH</strong>
                        </p>

                        <h4 class="fw-bold">
                            Total :
                            <span id="montant_total">0.00 DH</span>
                        </h4>

                        <button type="submit" class="btn btn-yellow w-100 mt-3">
                            Confirmer la réservation
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

    <script>
        const dateDebut = document.getElementById('date_debut');
        const dateFin = document.getElementById('date_fin');
        const modeRecuperation = document.getElementById('mode_recuperation');

        const prixJour = @json((float) $annonce->prix_jour);
        const prixLivraison = @json((float) $annonce->prix_livraison);
        const dureeMinimale = @json($dureeMinimale);
        const messageDureeMinimale = @json($messageDureeMinimale);
        const messageDuree = document.getElementById('duree_message');

        function calculerNombreJours() {
            const debut = dateDebut.value;
            const fin = dateFin.value;

            if (!debut || !fin || fin < debut) {
                return 0;
            }

            const d1 = new Date(debut + 'T00:00:00Z');
            const d2 = new Date(fin + 'T00:00:00Z');

            return Math.round((d2 - d1) / (1000 * 60 * 60 * 24)) + 1;
        }

        function verifierDureeMinimale() {
            const jours = calculerNombreJours();
            const dureeInvalide = jours > 0 && jours < dureeMinimale;

            messageDuree.textContent = dureeInvalide ? messageDureeMinimale : '';
            messageDuree.classList.toggle('d-none', !dureeInvalide);
            dateFin.classList.toggle('is-invalid', dureeInvalide);
            dateFin.setAttribute('aria-invalid', dureeInvalide ? 'true' : 'false');

            return !dureeInvalide;
        }

        function calculerTotal() {

            const jours = calculerNombreJours();

            let frais = 0;

            if (modeRecuperation.value === 'LIVRAISON') {
                frais = prixLivraison;
            }

            const total = jours > 0
                ? (jours * prixJour) + frais
                : 0;

            document.getElementById('nombre_jours').textContent = jours;

            document.getElementById('frais_livraison').textContent =
                frais.toFixed(2) + ' DH';

            document.getElementById('montant_total').textContent =
                total.toFixed(2) + ' DH';
        }

        function changerMode() {

            const bloc = document.getElementById('bloc_livraison');
            const adresse = document.getElementById('adresse_livraison');

            if (modeRecuperation.value === 'LIVRAISON') {
                bloc.classList.remove('d-none');
                adresse.required = true;
            } else {
                bloc.classList.add('d-none');
                adresse.required = false;
                adresse.value = '';
            }

            calculerTotal();
        }

        modeRecuperation.addEventListener('change', changerMode);

        document.getElementById('form_reservation').addEventListener('submit', function (event) {
            if (!verifierDureeMinimale()) {
                event.preventDefault();
            }
        });

        const boutonVerifier = document.getElementById('btn_verifier');
        const messageDisponibilite = document.getElementById('disponibilite_message');

        const urlDisponibilite = @json(
            route('reservations.disponibilite', [
                'idAnnonce' => $annonce->id_annonce
            ])
        );

        boutonVerifier.addEventListener('click', async function () {

            const debut = document.getElementById('date_debut').value;
            const fin = document.getElementById('date_fin').value;

            if (!debut || !fin) {
                messageDisponibilite.className = 'alert alert-warning mt-3';
                messageDisponibilite.textContent =
                    'Veuillez sélectionner les deux dates.';
                return;
            }

            if (!verifierDureeMinimale()) {
                messageDisponibilite.classList.add('d-none');
                return;
            }

            const parametres = new URLSearchParams({
                date_debut: debut,
                date_fin: fin
            });

            boutonVerifier.disabled = true;

            try {
                const reponse = await fetch(
                    urlDisponibilite + '?' + parametres.toString(),
                    {
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                const resultat = await reponse.json();

                if (dateDebut.value !== debut || dateFin.value !== fin) {
                    return;
                }

                if (!reponse.ok) {
                    messageDisponibilite.className = 'alert alert-warning mt-3';
                    messageDisponibilite.textContent =
                        resultat.message || 'Dates invalides.';
                    return;
                }

                if (resultat.disponible) {
                    messageDisponibilite.className = 'alert alert-success mt-3';
                } else {
                    messageDisponibilite.className = 'alert alert-danger mt-3';
                }

                messageDisponibilite.textContent = resultat.message;

            } catch (erreur) {
                if (dateDebut.value !== debut || dateFin.value !== fin) {
                    return;
                }

                messageDisponibilite.className = 'alert alert-danger mt-3';
                messageDisponibilite.textContent =
                    'Impossible de vérifier la disponibilité.';
            } finally {
                boutonVerifier.disabled = false;
            }
        });

        function actualiserDates() {
            messageDisponibilite.classList.add('d-none');
            calculerTotal();
            verifierDureeMinimale();
        }

        dateDebut.addEventListener('change', actualiserDates);
        dateFin.addEventListener('change', actualiserDates);

        changerMode();
        verifierDureeMinimale();
    </script>

</body>

</html>