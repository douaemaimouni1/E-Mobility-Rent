@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
@php
    $statuts = [
        'TERMINEE' => ['Terminée', ''], 'CONFIRMEE' => ['Confirmée', 'conf'],
        'EN_COURS' => ['En cours', 'att'], 'EN_ATTENTE' => ['En attente', 'att'],
        'REFUSEE' => ['Refusée', 'ko'], 'ANNULEE' => ['Annulée', 'ko'],
    ];
@endphp

<div class="em-title mb-1">Tableau de bord administrateur</div>
<p style="font-size:12px;color:#777">Gestion des utilisateurs, des annonces et des réservations.</p>

<div class="row g-3">
    <div class="col-md-3"><div class="em-card em-stat">
        <small>UTILISATEURS</small><strong>{{ $stats['utilisateurs'] }}</strong>
        <span>{{ $stats['clients'] }} clients · {{ $stats['partenaires'] }} partenaires</span>
    </div></div>
    <div class="col-md-3"><div class="em-card em-stat">
        <small>ANNONCES ACTIVES</small><strong>{{ $stats['annonces'] }}</strong><span>en ligne</span>
    </div></div>
    <div class="col-md-3"><div class="em-card em-stat">
        <small>RÉSERVATIONS EN COURS</small><strong>{{ $stats['en_cours'] }}</strong><span>confirmées ou en cours</span>
    </div></div>
    <div class="col-md-3"><div class="em-card em-stat">
        <small>COMPTES BLOQUÉS</small>
        <strong style="color:{{ $stats['bloques'] ? '#C0392B' : 'inherit' }}">{{ $stats['bloques'] }}</strong>
        <span>comptes</span>
    </div></div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="em-card">
            <h2>Dernières réservations</h2>
            @forelse($reservations as $r)
                @php [$txt, $cls] = $statuts[$r->statut] ?? [$r->statut, '']; @endphp
                <div class="em-hist">
                    <div>
                        <strong>{{ $r->prenom }} {{ strtoupper(substr($r->nom, 0, 1)) }}.</strong>
                        <small>{{ $r->titre }} · {{ \Carbon\Carbon::parse($r->date_debut)->format('d/m') }} - {{ \Carbon\Carbon::parse($r->date_fin)->format('d/m') }}</small>
                    </div>
                    <span class="em-status {{ $cls }}">{{ $txt }}</span>
                </div>
            @empty
                <p class="em-empty">Aucune réservation pour le moment.</p>
            @endforelse
        </div>
    </div>

    <div class="col-lg-4">
        <div class="em-secu">
            <div class="lbl">Raccourcis</div>
            <h3>Administration</h3>
            <a href="{{ route('admin.utilisateurs.index') }}" class="em-btn em-btn-yellow w-100 text-center mt-2">Gérer les utilisateurs</a>
            <a href="{{ route('admin.categories.index') }}" class="em-btn em-btn-yellow w-100 text-center mt-2">Gérer les catégories</a>
        </div>
    </div>
</div>
@endsection