@extends('layouts.app')

@section('title', 'Mot de passe oublié')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="em-card">
            <h2 style="font-size:20px;text-transform:none">Mot de passe oublié</h2>
            <p style="font-size:13px;color:#777">Saisissez votre adresse email : nous vous enverrons un lien pour choisir un nouveau mot de passe.</p>

            @if(session('succes'))
                <div class="alert alert-success">{{ session('succes') }}</div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Votre email"
                       class="form-control mb-2 @error('email') is-invalid @enderror">
                @error('email') <div class="invalid-feedback d-block mb-2">{{ $message }}</div> @enderror
                <button class="em-btn em-btn-yellow w-100">Envoyer le lien</button>
            </form>

            <p class="text-center mt-3 mb-0" style="font-size:13px">
                <a href="{{ route('login') }}">Retour à la connexion</a>
            </p>
        </div>
    </div>
</div>
@endsection