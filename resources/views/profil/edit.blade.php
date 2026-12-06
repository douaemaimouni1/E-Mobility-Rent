@extends('layouts.app')

@section('title', 'Modifier mon profil')

@section('content')
<div class="em-breadcrumb">MON COMPTE / <a href="{{ route('profil.show') }}">MON PROFIL</a> / MODIFIER</div>
<div class="em-title">Modifier mon profil</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="em-card">
            <h2>Informations personnelles</h2>
            <form method="POST" action="{{ route('profil.update') }}">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nom</label>
                        <input type="text" name="nom" value="{{ old('nom', $utilisateur->nom) }}" class="form-control @error('nom') is-invalid @enderror">
                        @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Prénom</label>
                        <input type="text" name="prenom" value="{{ old('prenom', $utilisateur->prenom) }}" class="form-control @error('prenom') is-invalid @enderror">
                        @error('prenom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email', $utilisateur->email) }}" class="form-control @error('email') is-invalid @enderror">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Téléphone</label>
                        <input type="text" name="telephone" value="{{ old('telephone', $utilisateur->telephone) }}" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Ville</label>
                        <input type="text" name="ville" value="{{ old('ville', $utilisateur->ville) }}" class="form-control">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Adresse</label>
                    <input type="text" name="adresse" value="{{ old('adresse', $utilisateur->adresse) }}" class="form-control">
                </div>
                <button class="em-btn em-btn-yellow">Enregistrer</button>
                <a href="{{ route('profil.show') }}" class="em-btn em-btn-dark">Annuler</a>
            </form>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="em-card" id="mdp">
            <h2>Changer le mot de passe</h2>
            <form method="POST" action="{{ route('profil.password') }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Ancien mot de passe</label>
                    <input type="password" name="ancien_mot_de_passe" class="form-control @error('ancien_mot_de_passe') is-invalid @enderror">
                    @error('ancien_mot_de_passe') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Nouveau mot de passe</label>
                    <input type="password" name="mot_de_passe" class="form-control @error('mot_de_passe') is-invalid @enderror">
                    @error('mot_de_passe') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirmer</label>
                    <input type="password" name="mot_de_passe_confirmation" class="form-control">
                </div>
                <button class="em-btn em-btn-dark">Modifier</button>
            </form>
        </div>
    </div>
</div>
@endsection