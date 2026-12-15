
@extends('layouts.app')

@section('title', 'Modifier une annonce')

@section('content')

<div class="container py-4">

    <div class="mb-4">
        <h2 class="fw-bold">Modifier une annonce</h2>
        <p class="text-muted">
            Modifiez les informations de votre annonce E-Mobility Rent.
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

    <form action="{{ route('partenaire.annonces.update', $annonce->id_annonce) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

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
                           value="{{ old('titre', $annonce->titre) }}"
                           maxlength="200"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Type d'objet</label>
                    <input type="text"
                           class="form-control"
                           value="{{ $annonce->objet->type_objet === 'VEHICULE' ? 'Véhicule électrique' : 'Équipement' }}"
                           disabled>
                    <input type="hidden"
                           name="type_objet"
                           id="type_objet"
                           value="{{ $annonce->objet->type_objet }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Catégorie *</label>
                    <select name="id_categorie" class="form-select" required>
                        <option value="">Choisir une catégorie</option>

                        @foreach ($categories as $categorie)
                            @if (\App\Http\Controllers\AnnonceController::typeDeCategorie($categorie->nom) === $annonce->objet->type_objet)
                                <option value="{{ $categorie->id_categorie }}"
                                    {{ old('id_categorie', $annonce->objet->id_categorie) == $categorie->id_categorie ? 'selected' : '' }}>
                                    {{ $categorie->nom }}
                                </option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nom de l'objet *</label>
                    <input type="text"
                           name="nom"
                           class="form-control"
                           value="{{ old('nom', $annonce->objet->nom) }}"
                           maxlength="150"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description"
                              class="form-control"
                              rows="4">{{ old('description', $annonce->objet->description) }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Marque</label>
                        <input type="text"
                               name="marque"
                               class="form-control"
                               value="{{ old('marque', $annonce->objet->marque) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Modèle</label>
                        <input type="text"
                               name="modele"
                               class="form-control"
                               value="{{ old('modele', $annonce->objet->modele) }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">État de l'objet</label>
                    <input type="text"
                           name="etat"
                           class="form-control"
                           value="{{ old('etat', $annonce->objet->etat) }}">
                </div>

            </div>
        </div>

        <div class="card shadow-sm mb-4"
             id="vehicule_fields"
             style="{{ $annonce->objet->type_objet === 'VEHICULE' ? '' : 'display:none;' }}">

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
                               value="{{ old('autonomie_km', $annonce->objet->vehicule->autonomie_km ?? '') }}"
                               min="0"
                               step="0.01">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Vitesse maximale (km/h)</label>
                        <input type="number"
                               name="vitesse_max_kmh"
                               class="form-control"
                               value="{{ old('vitesse_max_kmh', $annonce->objet->vehicule->vitesse_max_kmh ?? '') }}"
                               min="0"
                               step="0.01">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Poids (kg)</label>
                        <input type="number"
                               name="poids_kg"
                               class="form-control"
                               value="{{ old('poids_kg', $annonce->objet->vehicule->poids_kg ?? '') }}"
                               min="0"
                               step="0.01">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Puissance (W)</label>
                        <input type="number"
                               name="puissance_w"
                               class="form-control"
                               value="{{ old('puissance_w', $annonce->objet->vehicule->puissance_w ?? '') }}"
                               min="0">
                    </div>

                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4"
             id="equipement_fields"
             style="{{ $annonce->objet->type_objet === 'EQUIPEMENT' ? '' : 'display:none;' }}">

            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">2. Caractéristiques de l'équipement</h5>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label">Type d'équipement</label>
                    <input type="text"
                           name="type_equipement"
                           class="form-control"
                           value="{{ old('type_equipement', $equipement->type_equipement ?? '') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Taille</label>
                    <input type="text"
                           name="taille"
                           class="form-control"
                           value="{{ old('taille', $equipement->taille ?? '') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Caractéristiques</label>
                    <textarea name="caracteristiques"
                              class="form-control"
                              rows="3">{{ old('caracteristiques', $equipement->caracteristiques ?? '') }}</textarea>
                </div>

            </div>
        </div>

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
                           value="{{ old('prix_jour', $annonce->prix_jour) }}"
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
                               value="{{ old('date_debut_disponibilite', \Illuminate\Support\Carbon::parse($annonce->date_debut_disponibilite)->format('Y-m-d')) }}"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Date de fin *</label>
                        <input type="date"
                               name="date_fin_disponibilite"
                               class="form-control"
                               value="{{ old('date_fin_disponibilite', \Illuminate\Support\Carbon::parse($annonce->date_fin_disponibilite)->format('Y-m-d')) }}"
                               required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ville *</label>
                    <input type="text"
                           name="ville"
                           class="form-control"
                           value="{{ old('ville', $annonce->ville) }}"
                           maxlength="100"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Adresse de retrait</label>
                    <input type="text"
                           name="adresse_retrait"
                           class="form-control"
                           value="{{ old('adresse_retrait', $annonce->adresse_retrait) }}"
                           maxlength="255">
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox"
                           name="livraison_possible"
                           id="livraison_possible"
                           class="form-check-input"
                           value="1"
                           {{ old('livraison_possible', $annonce->livraison_possible) ? 'checked' : '' }}>

                    <label class="form-check-label" for="livraison_possible">
                        Livraison possible
                    </label>
                </div>

                <div class="mb-3"
                     id="prix_livraison_field"
                     style="{{ old('livraison_possible', $annonce->livraison_possible) ? '' : 'display:none;' }}">

                    <label class="form-label">Prix de livraison (DH)</label>
                    <input type="number"
                           name="prix_livraison"
                           class="form-control"
                           value="{{ old('prix_livraison', $annonce->prix_livraison ?? 0) }}"
                           min="0"
                           step="0.01">
                </div>

            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">4. Gestion des photos</h5>
            </div>

            <div class="card-body">

                <p class="text-muted">
                    Cochez les photos à supprimer ou choisissez une nouvelle photo principale.
                </p>

                @forelse ($annonce->objet->photos as $photo)

                    @php
                        $chemin = $photo->chemin_photo;
                        $photoUrl = null;

                        if ($chemin) {
                            if (\Illuminate\Support\Str::startsWith($chemin, ['http://', 'https://'])) {
                                $photoUrl = $chemin;
                            } else {
                                $chemin = ltrim($chemin, '/');

                                $photoUrl = \Illuminate\Support\Str::startsWith(
                                    $chemin,
                                    ['images/', 'storage/']
                                )
                                    ? asset($chemin)
                                    : asset('storage/' . $chemin);
                            }
                        }
                    @endphp

                    <div class="border rounded p-3 mb-3">
                        <div class="d-flex align-items-center gap-3 flex-wrap">

                            @if($photoUrl)
                                <img src="{{ $photoUrl }}"
                                     alt="Photo de l'annonce"
                                     style="width:150px; height:110px; object-fit:cover;"
                                     class="rounded border">
                            @else
                                <div class="border rounded d-flex align-items-center justify-content-center"
                                     style="width:150px; height:110px;">
                                    Photo indisponible
                                </div>
                            @endif

                            <div>
                                <div class="form-check mb-2">
                                    <input type="radio"
                                           name="photo_principale"
                                           class="form-check-input"
                                           value="{{ $photo->id_photo }}"
                                           id="principale_{{ $photo->id_photo }}"
                                           {{ old('photo_principale', $annonce->objet->photos->firstWhere('est_principale', 1)?->id_photo) == $photo->id_photo ? 'checked' : '' }}>

                                    <label class="form-check-label"
                                           for="principale_{{ $photo->id_photo }}">
                                        Définir comme photo principale
                                    </label>
                                </div>

                                @if ($photo->est_principale)
                                    <span class="badge bg-success">Photo principale actuelle</span>
                                @endif

                                <div class="form-check mt-2">
                                    <input type="checkbox"
                                           name="supprimer_photos[]"
                                           value="{{ $photo->id_photo }}"
                                           class="form-check-input"
                                           id="supprimer_{{ $photo->id_photo }}"
                                           {{ in_array($photo->id_photo, old('supprimer_photos', [])) ? 'checked' : '' }}>

                                    <label class="form-check-label text-danger"
                                           for="supprimer_{{ $photo->id_photo }}">
                                        Supprimer cette photo
                                    </label>
                                </div>
                            </div>

                        </div>
                    </div>

                @empty
                    <p class="text-muted">Aucune photo enregistrée.</p>
                @endforelse

                <hr>

                <label class="form-label">Ajouter de nouvelles photos</label>

                <input type="file"
                       name="photos[]"
                       class="form-control"
                       accept="image/jpeg,image/png,image/webp"
                       multiple>

                <small class="text-muted">
                    Minimum 1 photo, maximum 5 au total. Les photos non cochées seront conservées.
                    Les nouvelles photos seront ajoutées à la galerie.
                </small>

            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mb-4">

            <a href="{{ route('annonces.show', $annonce->id_annonce) }}"
               class="btn btn-outline-secondary">
                Annuler
            </a>

            <button type="submit" class="btn btn-dark">
                Enregistrer les modifications
            </button>

        </div>

    </form>

</div>

@endsection
