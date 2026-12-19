@extends('layouts.app')
@section('title', 'Connexion')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/auth-redesign.css') }}">
@endpush
@section('content')
<section class="ui-auth em-auth-v2">
    <div class="ui-auth-visual">
        <span class="ui-eyebrow">E-Mobility Rent</span>
        <h2>Rejoignez une nouvelle mobilité.</h2>
        <p>Louez, partagez et roulez plus vert.</p>
        <p>✓ Réservation simplifiée<br>✓ Location entre particuliers<br>✓ Mobilité électrique</p>
    </div>
    <div class="ui-auth-content ui-form">
        <nav class="ui-auth-tabs" aria-label="Authentification">
            <a href="{{ route('login') }}" class="active" aria-current="page">Connexion</a>
            <a href="{{ route('register') }}">Inscription</a>
        </nav>
        <h1>Se connecter</h1>
        <p class="ui-muted">Accédez à votre compte.</p>

        @if(session('succes'))
            <div class="alert alert-success">{{ session('succes') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="ui-field">
                <label for="login-email">Adresse email</label>
                <input id="login-email" type="email" name="email" value="{{ old('email') }}"
                       autocomplete="email" class="form-control @error('email') is-invalid @enderror" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="ui-field">
                <label for="login-password">Mot de passe</label>
                <div class="ui-password-wrapper">
                    <input id="login-password" type="password" name="mot_de_passe" autocomplete="current-password"
                           class="form-control @error('mot_de_passe') is-invalid @enderror" required>
                    <button type="button" class="ui-password-toggle" data-password-toggle="login-password" aria-pressed="false">Afficher</button>
                </div>
                @error('mot_de_passe') <div class="ui-error">{{ $message }}</div> @enderror
                <a href="{{ route('password.request') }}" style="font-size:13px">Mot de passe oublié ?</a>
            </div>
            <button type="submit" class="ui-btn ui-btn-primary ui-btn-block">Se connecter</button>
        </form>
        <p class="text-center mt-3 mb-0">Pas encore de compte ? <a href="{{ route('register') }}">S'inscrire</a></p>
    </div>
</section>
@endsection