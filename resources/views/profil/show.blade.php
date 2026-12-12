@extends('layouts.app')

@section('title', 'Mon profil')

@section('content')
@php
    $u = $utilisateur;
    $estAdmin = $u->role === 'ADMIN';
    $ini = strtoupper(substr($u->prenom, 0, 1)) . strtoupper(substr($u->nom, 0, 1));
    $statuts = [
        'TERMINEE' => ['Terminée', ''], 'CONFIRMEE' => ['Confirmée', 'conf'],
        'EN_COURS' => ['En cours', 'conf'], 'EN_ATTENTE' => ['En attente', 'att'],
        'REFUSEE' => ['Refusée', 'ko'], 'ANNULEE' => ['Annulée', 'ko'],
    ];
@endphp

<div class="em-breadcrumb">MON COMPTE / MON PROFIL</div>
<div class="em-title mb-1">Mon profil</div>
<p style="font-size:12px;color:#777">
    {{ $estAdmin ? 'Vos informations personnelles et l\'état de la plateforme.' : 'Vos informations personnelles et votre activité.' }}
</p>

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

@if($estAdmin)
    <div class="row g-3">
        <div class="col-md-4"><div class="em-card em-stat">
            <small>Utilisateurs</small>
            <strong>{{ $nbUtilisateurs }}</strong><span>comptes</span>
        </div></div>
        <div class="col-md-4"><div class="em-card em-stat">
            <small>Catégories</small>
            <strong>{{ $nbCategories }}</strong><span>catégories</span>
        </div></div>
        <div class="col-md-4"><div class="em-card em-stat">
            <small>Annonces actives</small>
            <strong>{{ $nbAnnonces }}</strong><span>annonces</span>
        </div></div>
    </div>
@else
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
@endif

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
    @unless($estAdmin)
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
    @endunless

    <div class="{{ $estAdmin ? 'col-12' : 'col-lg-6' }}">
        <div class="em-card">
            <h2>Sécurité</h2>
            <p style="font-size:13px;color:#777">Un code de vérification est envoyé par email à chaque connexion.</p>
            <a href="{{ route('profil.edit') }}#mdp" class="em-btn em-btn-dark">Changer le mot de passe</a>
        </div>
    </div>
</div>
@endsection