@extends('layouts.app')
@section('title', 'Mes réservations')

@section('content')
    <h1 class="h4 mb-3">Mes réservations</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    @forelse($reservations as $r)
        <div class="card p-3 mb-2">
            <div class="d-flex justify-content-between flex-wrap gap-2">
                <div>
                    <strong>{{ $r->annonce->titre }}</strong>
                    <div class="small text-muted">
                        du {{ $r->date_debut }} au {{ $r->date_fin }} ·
                        {{ $r->montant_total }} MAD · {{ $r->mode_recuperation }}
                    </div>
                    <span class="badge bg-secondary">{{ $r->statut }}</span>
                </div>
                <div class="d-flex gap-2 align-items-start">
                    @if($r->annonce->statut === 'ACTIVE')
                        <a href="{{ route('annonces.show', $r->id_annonce) }}" class="btn btn-outline-dark btn-sm">
                            Voir l'annonce
                        </a>
                    @endif
                    @if($r->peutEtreAnnulee())
                        <form method="POST" action="{{ route('reservations.annuler', $r->id_reservation) }}"
                            onsubmit="return confirm('Annuler cette réservation ?')">
                            @csrf <button class="btn btn-outline-danger btn-sm">Annuler</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">Aucune réservation pour le moment.</p>
    @endforelse
@endsection
