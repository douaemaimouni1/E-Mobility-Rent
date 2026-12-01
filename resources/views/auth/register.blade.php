@extends('layouts.app')

@section('title', 'Inscription')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h2 class="mb-4">Inscription</h2>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nom</label>
                            <input type="text" name="nom" value="{{ old('nom') }}"
                                   class="form-control @error('nom') is-invalid @enderror">
                            @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Prénom</label>
                            <input type="text" name="prenom" value="{{ old('prenom') }}"
                                   class="form-control @error('prenom') is-invalid @enderror">
                            @error('prenom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Téléphone</label>
                            <input type="text" name="telephone" value="{{ old('telephone') }}" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Ville</label>
                            <input type="text" name="ville" value="{{ old('ville') }}" class="form-control">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Je suis</label>
                        <select name="role" class="form-select">
                            <option value="CLIENT" @selected(old('role') == 'CLIENT')>Client (je loue)</option>
                            <option value="PARTENAIRE" @selected(old('role') == 'PARTENAIRE')>Partenaire (je propose mes objets)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mot de passe</label>
                        <input type="password" name="mot_de_passe"
                               class="form-control @error('mot_de_passe') is-invalid @enderror">
                        @error('mot_de_passe') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Confirmer le mot de passe</label>
                        <input type="password" name="mot_de_passe_confirmation" class="form-control">
                    </div>

                    <button class="btn btn-warning w-100">Créer mon compte</button>
                </form>

                <p class="text-center mt-3 mb-0">
                    Déjà inscrit ? <a href="{{ route('login') }}">Se connecter</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection