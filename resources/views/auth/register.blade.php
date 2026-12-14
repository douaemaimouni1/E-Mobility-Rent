@extends('layouts.app')
@section('title', 'Inscription')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/auth-redesign.css') }}">
@endpush
@section('content')
<section class="ui-auth em-auth-v2">
    <div class="ui-auth-visual">
        <span class="ui-eyebrow">E-Mobility Rent</span>
        <h2>Votre prochaine aventure commence ici.</h2>
        <p>Trouvez votre véhicule électrique ou proposez le vôtre à la location.</p>
    </div>
    <div class="ui-auth-content ui-form">
        <nav class="ui-auth-tabs" aria-label="Authentification">
            <a href="{{ route('login') }}">Connexion</a>
            <a href="{{ route('register') }}" class="active" aria-current="page">Inscription</a>
        </nav>
        <h1>Créer un compte</h1>
        <p class="ui-muted">Rejoignez notre communauté.</p>
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="ui-grid-2 em-auth-fields">
                <div class="ui-field">
                    <label for="nom">Nom</label>
                    <input id="nom" name="nom" value="{{ old('nom') }}" autocomplete="family-name" maxlength="100" class="form-control @error('nom') is-invalid @enderror" required>
                    @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="ui-field">
                    <label for="prenom">Prénom</label>
                    <input id="prenom" name="prenom" value="{{ old('prenom') }}" autocomplete="given-name" maxlength="100" class="form-control @error('prenom') is-invalid @enderror" required>
                    @error('prenom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="ui-field">
                <label for="register-email">Adresse email</label>
                <input id="register-email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" maxlength="150" class="form-control @error('email') is-invalid @enderror" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="ui-grid-2 em-auth-fields">
                <div class="ui-field">
                    <label for="telephone">Téléphone (facultatif)</label>
                    <input id="telephone" type="tel" name="telephone" value="{{ old('telephone') }}" autocomplete="tel" maxlength="20" class="form-control @error('telephone') is-invalid @enderror">
                    @error('telephone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="ui-field">
                    <label for="ville">Ville (facultatif)</label>
                    <input id="ville" name="ville" value="{{ old('ville') }}" autocomplete="address-level2" maxlength="100" class="form-control @error('ville') is-invalid @enderror">
                    @error('ville') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="ui-field">
                <label for="role">Je suis</label>
                <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" required>
                    <option value="CLIENT" @selected(old('role', 'CLIENT') === 'CLIENT')>Client (je loue)</option>
                    <option value="PARTENAIRE" @selected(old('role') === 'PARTENAIRE')>Partenaire (je propose mes objets)</option>
                </select>
                @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="ui-field">
                <label for="register-password">Mot de passe</label>
                <div class="ui-password-wrapper">
                    <input id="register-password" type="password" name="mot_de_passe" autocomplete="new-password" minlength="8" class="form-control @error('mot_de_passe') is-invalid @enderror" required>
                    <button type="button" class="ui-password-toggle" data-password-toggle="register-password" aria-pressed="false">Afficher</button>
                </div>
                <small class="ui-muted">Au moins 8 caractères.</small>
                @error('mot_de_passe') <div class="ui-error">{{ $message }}</div> @enderror
            </div>
            <div class="ui-field">
                <label for="register-confirmation">Confirmer le mot de passe</label>
                <div class="ui-password-wrapper">
                    <input id="register-confirmation" type="password" name="mot_de_passe_confirmation" autocomplete="new-password" minlength="8" class="form-control" required>
                    <button type="button" class="ui-password-toggle" data-password-toggle="register-confirmation" aria-pressed="false">Afficher</button>
                </div>
                @error('mot_de_passe_confirmation') <div class="ui-error">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="ui-btn ui-btn-primary ui-btn-block">Créer mon compte</button>
        </form>
        <p class="text-center mt-3 mb-0">Déjà inscrit ? <a href="{{ route('login') }}">Se connecter</a></p>
    </div>
</section>
@endsection
