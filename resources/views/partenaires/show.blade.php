@extends('layouts.app')

@section('title', 'Profil du partenaire')

@section('content')
@php
    $ini = strtoupper(substr($partenaire->prenom, 0, 1)) . strtoupper(substr($partenaire->nom, 0, 1));
@endphp

<div class="em-breadcrumb">Profil / Partenaire</div>
<div class="em-title">Profil du partenaire</div>

<div class="em-card em-hero">
    <div class="em-hero-left">
        <div class="em-avatar-lg">{{ $ini }}</div>
        <div>
            <div style="font-size:20px;font-weight:700">{{ $partenaire->prenom }} {{ strtoupper(substr($partenaire->nom, 0, 1)) }}.</div>
            <div style="font-size:12px;color:#777">
                {{ $partenaire->ville ?: 'Ville non renseignée' }} ·
                Membre depuis {{ \Carbon\Carbon::parse($partenaire->date_inscription)->locale('fr')->translatedFormat('F Y') }}
            </div>
            <span class="em-pill mt-1">Partenaire</span>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-4"><div class="em-card em-stat">
        <small>Note moyenne</small>
        <strong>★ {{ $stats->nb ? number_format($stats->note, 1) : '-' }}</strong><span>sur 5</span>
    </div></div>
    <div class="col-md-4"><div class="em-card em-stat">
        <small>Nombre d'avis</small>
        <strong>{{ $stats->nb }}</strong><span>avis reçus</span>
    </div></div>
    <div class="col-md-4"><div class="em-card em-stat">
        <small>Objets loués</small>
        <strong>{{ $objetsLoues }}</strong><span>locations</span>
    </div></div>
</div>

<div class="em-card">
    <h2>Annonces en ligne</h2>
    @forelse($annonces as $a)
        <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom" style="font-size:13px">
            <div>
                <strong>{{ $a->titre }}</strong>
                <div class="text-muted">{{ $a->ville }} · {{ number_format($a->prix_jour, 2) }} DH / jour</div>
            </div>
            <a href="{{ route('annonces.show', $a->id_annonce) }}" class="btn btn-outline-dark btn-sm">Voir l'annonce</a>
        </div>
    @empty
        <p class="em-empty">Aucune annonce en ligne.</p>
    @endforelse
</div>

<div class="em-card">
    <h2>Avis des clients</h2>
    @forelse($avis as $a)
        <div class="mb-2 pb-2 border-bottom" style="font-size:13px">
            <strong>{{ $a->prenom }} {{ strtoupper(substr($a->nom, 0, 1)) }}.</strong>
            <span class="em-star">{{ str_repeat('★', max(0, min(5, (int) ($a->note_objet ?? $a->note_sympathie)))) }}</span>
            <small class="text-muted">· {{ \Carbon\Carbon::parse($a->date_evaluation)->locale('fr')->translatedFormat('M Y') }}</small>
            <div>{{ $a->commentaire }}</div>
        </div>
    @empty
        <p class="em-empty">Aucun avis pour le moment.</p>
    @endforelse
</div>
@endsection
