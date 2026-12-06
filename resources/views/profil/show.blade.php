@extends('layouts.app')

@section('title', 'Mon profil')

@section('content')
@php
    $u = $utilisateur;
    $ini = strtoupper(substr($u->prenom, 0, 1)) . strtoupper(substr($u->nom, 0, 1));
    $statuts = [
        'TERMINEE' => ['Terminée', ''], 'CONFIRMEE' => ['Confirmée', 'conf'],
        'EN_COURS' => ['En cours', 'conf'], 'EN_ATTENTE' => ['En attente', 'att'],
        'REFUSEE' => ['Refusée', 'ko'], 'ANNULEE' => ['Annulée', 'ko'],
    ];
@endphp

<div class="em-breadcrumb">MON COMPTE / MON PROFIL</div>
<div class="em-title mb-1">Mon profil</div>
<p style="font-size:12px;color:#777">Vos informations personnelles, votre activité et votre sécurité.</p>

@if(session('succes'))
    <div class="alert alert-success">{{ session('succes') }}</div>
@endif

<div class="em-card em-hero">
    <div class="em-hero-left">
        <div class="em-avatar-lg">{{ $ini }}</div>
        <div>
            <div style="font-size:20px;font-weight:700">{{ $u->prenom }} {{ strtoupper(substr($u->nom, 0, 1)) }}.</div>
            <div style="font-size:12px;color:#777">{{ $u->ville ?: 'Ville non renseignée' }}</div>
            <span class="em-pill mt-1">{{ ucfirst(strtolower($u->role)) }}</span>
        </div>
    </div>
    <a href="{{ route('profil.edit') }}" class="em-btn em-btn-yellow">Modifier mon profil</a>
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
    <h2>Informations personnelles</h2>
    <div class="row em-info">
        <div class="col-md-6"><small>Nom complet</small><strong>{{ $u->prenom }} {{ $u->nom }}</strong></div>
        <div class="col-md-6"><small>Adresse e-mail</small><strong>{{ $u->email }}</strong></div>
        <div class="col-md-6"><small>Téléphone</small><strong>{{ $u->telephone ?: '-' }}</strong></div>
        <div class="col-md-6"><small>Adresse</small><strong>{{ $u->adresse ?: ($u->ville ?: '-') }}</strong></div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="em-card">
            <h2>Historique</h2>
            @forelse($historique as $h)
                @php [$txt, $cls] = $statuts[$h->statut] ?? [$h->statut, '']; @endphp
                <div class="em-hist">
                    <div>
                        <strong>{{ $h->titre }}</strong>
                        <small>{{ \Carbon\Carbon::parse($h->date_debut)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($h->date_fin)->format('d/m/Y') }}</small>
                    </div>
                    <span class="em-status {{ $cls }}">{{ $txt }}</span>
                </div>
            @empty
                <p class="em-empty">Aucune réservation pour le moment.</p>
            @endforelse
        </div>
    </div>

    <div class="col-lg-6">
        <div class="em-secu">
            <div class="lbl">Sécurité</div>
            <h3>Double authentification</h3>
            <p>Un code vous est demandé à chaque connexion.</p>
            <div class="row-s">
                <span>Statut</span>
                <span class="em-btn em-btn-yellow" style="padding:4px 14px">{{ $u->double_auth_active ? 'Activée' : 'Désactivée' }}</span>
            </div>
            <div class="row-s">
                <span>Mot de passe</span>
                <a href="{{ route('profil.edit') }}#mdp">Changer</a>
            </div>
        </div>
    </div>
</div>
@endsection