@extends('layouts.app')

@section('title', 'Nouveau mot de passe')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="em-card">
            <h2 style="font-size:20px;text-transform:none">Nouveau mot de passe</h2>

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="email" value="{{ $email }}">

                @error('email') <div class="alert alert-danger">{{ $message }}</div> @enderror

                <div class="mb-3">
                    <label class="form-label">Nouveau mot de passe</label>
                    <input type="password" name="mot_de_passe"
                           class="form-control @error('mot_de_passe') is-invalid @enderror">
                    @error('mot_de_passe') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirmer</label>
                    <input type="password" name="mot_de_passe_confirmation" class="form-control">
                </div>
                <button class="em-btn em-btn-yellow w-100">Enregistrer</button>
            </form>
        </div>
    </div>
</div>
@endsection