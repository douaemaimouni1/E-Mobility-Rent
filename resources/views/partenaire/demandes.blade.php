@extends('layouts.app')
@section('title', 'Demandes de réservation')

@section('content')
    <h1 class="h4 mb-3">Demandes de réservation reçues</h1>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div> @endif

    @forelse($demandes as $d)
        <div class="card p-3 mb-2">
            <div class="d-flex justify-content-between flex-wrap gap-2">
                <div>
                    <strong>{{ $d->annonce->titre }}</strong>
                    <div class="small text-muted">
                        Client : {{ $d->client->prenom }} {{ $d->client->nom }} ·
                        du {{ $d->date_debut }} au {{ $d->date_fin }} ·
                        {{ $d->montant_total }} MAD · {{ $d->mode_recuperation }}
                    </div>
                    <span class="badge bg-secondary">{{ $d->statut }}</span>
                    <div class="mt-2">
                        @if($d->annonce->statut === 'ACTIVE')
                            <a href="{{ route('annonces.show', $d->id_annonce) }}" class="btn btn-outline-dark btn-sm">
                                Voir l'annonce
                            </a>
                        @else
                            <span class="small text-muted">Annonce non disponible</span>
                        @endif
                    </div>
                </div>
                @if($d->statut === 'EN_ATTENTE')
                    <div class="d-flex gap-2">
                        <form method="POST" action="{{ route('partenaire.demandes.accepter', $d->id_reservation) }}">
                            @csrf <button class="btn btn-success btn-sm">Accepter</button>
                        </form>
                        <form method="POST" action="{{ route('partenaire.demandes.refuser', $d->id_reservation) }}">
                            @csrf <button class="btn btn-outline-danger btn-sm">Refuser</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    @empty
        <p class="text-muted">Aucune demande pour le moment.</p>
    @endforelse
@endsection