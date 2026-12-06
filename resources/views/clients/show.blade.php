@extends('layouts.app')

@section('title', 'Fiche client')

@section('content')
@php
    $ini = strtoupper(substr($client->prenom, 0, 1)) . strtoupper(substr($client->nom, 0, 1));
@endphp

<div class="em-breadcrumb">Partenaire / Fiche client</div>
<div class="em-title">Fiche client</div>

<div class="em-card em-hero">
    <div class="em-hero-left">
        <div class="em-avatar-lg">{{ $ini }}</div>
        <div>
            <div style="font-size:20px;font-weight:700">{{ $client->prenom }} {{ strtoupper(substr($client->nom, 0, 1)) }}.</div>
            <div style="font-size:12px;color:#777">
                {{ $client->ville ?: 'Ville non renseignée' }} ·
                Membre depuis {{ \Carbon\Carbon::parse($client->date_inscription)->locale('fr')->translatedFormat('F Y') }}
            </div>
            <span class="em-pill mt-1">Client</span>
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
    <h2>Avis des partenaires</h2>
    @forelse($avis as $a)
        <div class="mb-2 pb-2 border-bottom" style="font-size:13px">
            <strong>{{ $a->prenom }} {{ strtoupper(substr($a->nom, 0, 1)) }}.</strong>
            <span class="em-star">{{ str_repeat('★', (int) $a->note_sympathie) }}</span>
            <small class="text-muted">· {{ \Carbon\Carbon::parse($a->date_evaluation)->locale('fr')->translatedFormat('M Y') }}</small>
            <div>{{ $a->commentaire }}</div>
        </div>
    @empty
        <p class="em-empty">Aucun avis pour le moment.</p>
    @endforelse
</div>
@endsection