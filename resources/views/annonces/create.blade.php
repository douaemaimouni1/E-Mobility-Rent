
@extends('layouts.app')

@section('title', 'Ajouter une annonce')

@section('content')

<div class="container py-4">

    <div class="mb-4">
        <h2 class="fw-bold">Ajouter une annonce</h2>
        <p class="text-muted">
            Publiez votre véhicule ou équipement électrique sur E-Mobility Rent.
        </p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Veuillez corriger les erreurs suivantes :</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('/partenaire/annonces') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        {{-- INFORMATIONS GENERALES --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">1. Informations générales</h5>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label">Titre de l'annonce *</label>
                    <input type="text"
                           name="titre"
                           class="form-control"
                           value="{{ old('titre') }}"
                           placeholder="Ex : Trottinette électrique Xiaomi"
                           maxlength="200"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Type d'objet *</label>
                    <select name="type_objet"
                            id="type_objet"
                            class="form-select"
                            required>
                        <option value="">Choisir un type</option>
                        <option value="VEHICULE"
                            {{ old('type_objet') == 'VEHICULE' ? 'selected' : '' }}>
                            Véhicule électrique
                        </option>
                        <option value="EQUIPEMENT"
                            {{ old('type_objet') == 'EQUIPEMENT' ? 'selected' : '' }}>
                            Équipement
                        </option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Catégorie *</label>
                    <select name="id_categorie" id="id_categorie" class="form-select" required>
                        <option value="">Choisir d'abord un type d'objet</option>
                        @foreach ($categories as $categorie)
                            <option value="{{ $categorie->id_categorie }}"
                                data-type="{{ \App\Http\Controllers\AnnonceController::typeDeCategorie($categorie->nom) }}"
                                {{ old('id_categorie') == $categorie->id_categorie ? 'selected' : '' }}>
                                {{ $categorie->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nom de l'objet *</label>
                    <input type="text"
                           name="nom"
                           class="form-control"
                           value="{{ old('nom') }}"
                           maxlength="150"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description"
                              class="form-control"
                              rows="4">{{ old('description') }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Marque</label>
                        <input type="text"
                               name="marque"
                               class="form-control"
                               value="{{ old('marque') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Modèle</label>
                        <input type="text"
                               name="modele"
                               class="form-control"
                               value="{{ old('modele') }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">État de l'objet</label>
                    <input type="text"
                           name="etat"
                           class="form-control"
                           value="{{ old('etat') }}"
                           placeholder="Ex : Neuf, Très bon état, Bon état">
                </div>

            </div>
        </div>

        {{-- INFORMATIONS VEHICULE --}}
        <div class="card shadow-sm mb-4" id="vehicule_fields" style="display:none;">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">2. Caractéristiques du véhicule</h5>
            </div>

            <div class="card-body">
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Autonomie (km)</label>
                        <input type="number"
                               name="autonomie_km"
                               class="form-control"
                               value="{{ old('autonomie_km') }}"
                               min="0"
                               step="0.01">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Vitesse maximale (km/h)</label>
                        <input type="number"
                               name="vitesse_max_kmh"
                               class="form-control"
                               value="{{ old('vitesse_max_kmh') }}"
                               min="0"
                               step="0.01">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Poids (kg)</label>
                        <input type="number"
                               name="poids_kg"
                               class="form-control"
                               value="{{ old('poids_kg') }}"
                               min="0"
                               step="0.01">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Puissance (W)</label>
                        <input type="number"
                               name="puissance_w"
                               class="form-control"
                               value="{{ old('puissance_w') }}"
                               min="0">
                    </div>

                </div>
            </div>
        </div>

        {{-- INFORMATIONS EQUIPEMENT --}}
        <div class="card shadow-sm mb-4" id="equipement_fields" style="display:none;">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">2. Caractéristiques de l'équipement</h5>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label">Type d'équipement</label>
                    <input type="text"
                           name="type_equipement"
                           class="form-control"
                           value="{{ old('type_equipement') }}"
                           placeholder="Ex : Casque, Gants...">
                </div>

                <div class="mb-3">
                    <label class="form-label">Taille</label>
                    <input type="text"
                           name="taille"
                           class="form-control"
                           value="{{ old('taille') }}"
                           placeholder="Ex : S, M, L, XL">
                </div>

                <div class="mb-3">
                    <label class="form-label">Caractéristiques</label>
                    <textarea name="caracteristiques"
                              class="form-control"
                              rows="3">{{ old('caracteristiques') }}</textarea>
                </div>

            </div>
        </div>

        {{-- DISPONIBILITE ET TARIFICATION --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">3. Disponibilité et tarification</h5>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label">Prix par jour (DH) *</label>
                    <input type="number"
                           name="prix_jour"
                           class="form-control"
                           value="{{ old('prix_jour') }}"
                           min="0"
                           step="0.01"
                           required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Date de début *</label>
                        <input type="date"
                               name="date_debut_disponibilite"
                               class="form-control"
                               value="{{ old('date_debut_disponibilite') }}"
                               min="{{ date('Y-m-d') }}"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Date de fin *</label>
                        <input type="date"
                               name="date_fin_disponibilite"
                               class="form-control"
                               value="{{ old('date_fin_disponibilite') }}"
                               min="{{ date('Y-m-d') }}"
                               required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ville *</label>
                    <input type="text"
                           name="ville"
                           class="form-control"
                           value="{{ old('ville') }}"
                           maxlength="100"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Adresse de retrait</label>
                    <input type="text"
                           name="adresse_retrait"
                           class="form-control"
                           value="{{ old('adresse_retrait') }}"
                           maxlength="255">
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox"
                           name="livraison_possible"
                           id="livraison_possible"
                           class="form-check-input"
                           value="1"
                           {{ old('livraison_possible') ? 'checked' : '' }}>

                    <label class="form-check-label" for="livraison_possible">
                        Livraison possible
                    </label>
                </div>

                <div class="mb-3" id="prix_livraison_field" style="display:none;">
                    <label class="form-label">Prix de livraison (DH)</label>
                    <input type="number"
                           name="prix_livraison"
                           class="form-control"
                           value="{{ old('prix_livraison', 0) }}"
                           min="0"
                           step="0.01">
                </div>

            </div>
        </div>

        {{-- PHOTOS --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">4. Photos</h5>
            </div>

            <div class="card-body">
                <label class="form-label">Ajouter des photos</label>
                <input type="file"
                       name="photos[]"
                       class="form-control"
                       accept="image/*"
                       multiple>

                <small class="text-muted">
                    Vous pouvez sélectionner plusieurs photos de votre objet.
                </small>
            </div>
        </div>

        {{-- OPTION PREMIUM (facultative) --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">5. Option Premium (facultatif)</h5>
            </div>

            <div class="card-body">
                <label class="form-label" for="duree_premium">Mettre l'annonce en avant sur la page d'accueil</label>
                <select name="duree_premium" id="duree_premium" class="form-select">
                    <option value="">Pas de premium</option>
                    @foreach(\App\Http\Controllers\AnnonceController::TARIFS_PREMIUM as $jours => $prix)
                        <option value="{{ $jours }}" {{ (string) old('duree_premium') === (string) $jours ? 'selected' : '' }}>
                            {{ $jours === 30 ? '1 mois' : $jours . ' jours' }} — {{ $prix }} MAD
                        </option>
                    @endforeach
                </select>

                <small class="text-muted">
                    Le premium commence dès la publication. Vous pourrez aussi l'activer plus tard depuis « Mes annonces ».
                </small>
            </div>
        </div>

        {{-- BOUTONS --}}
        <div class="d-flex justify-content-end gap-2 mb-4">
            <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                Annuler
            </a>

            <button type="submit" class="btn btn-dark">
                Publier l'annonce
            </button>
        </div>

    </form>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const typeObjet = document.getElementById('type_objet');
    const selectCategorie = document.getElementById('id_categorie');
    const vehiculeFields = document.getElementById('vehicule_fields');
    const equipementFields = document.getElementById('equipement_fields');

    // On garde une copie de toutes les catégories (sauf la 1re option vide)
    const toutesCategories = Array.from(selectCategorie.options).slice(1);

    // Affiche seulement les catégories du type choisi
    function filtrerCategories() {
        const type = typeObjet.value;
        const ancienChoix = selectCategorie.value;

        selectCategorie.options[0].textContent = type
            ? 'Choisir une catégorie'
            : "Choisir d'abord un type d'objet";

        // On enlève toutes les catégories puis on remet les bonnes
        toutesCategories.forEach(function (option) { option.remove(); });

        toutesCategories.forEach(function (option) {
            if (option.dataset.type === type) {
                selectCategorie.appendChild(option);
            }
        });

        // Si l'ancienne catégorie n'existe plus dans la liste, on vide le choix
        selectCategorie.value = ancienChoix;
        if (selectCategorie.value !== ancienChoix) {
            selectCategorie.value = '';
        }

        selectCategorie.disabled = !type;
    }

    // Affiche une section et active ses champs, ou la cache et désactive ses champs
    // (un champ désactivé n'est pas envoyé au serveur)
    function afficherSection(section, visible) {
        section.style.display = visible ? 'block' : 'none';
        section.querySelectorAll('input, textarea, select').forEach(function (champ) {
            champ.disabled = !visible;
        });
    }

    function afficherCaracteristiques() {
        afficherSection(vehiculeFields, typeObjet.value === 'VEHICULE');
        afficherSection(equipementFields, typeObjet.value === 'EQUIPEMENT');
    }

    typeObjet.addEventListener('change', function () {
        filtrerCategories();
        afficherCaracteristiques();
    });

    filtrerCategories();
    afficherCaracteristiques();

    const livraison = document.getElementById('livraison_possible');
    const prixLivraison = document.getElementById('prix_livraison_field');

    function afficherPrixLivraison() {
        prixLivraison.style.display = livraison.checked ? 'block' : 'none';
    }

    livraison.addEventListener('change', afficherPrixLivraison);
    afficherPrixLivraison();

});
</script>
@endpush
