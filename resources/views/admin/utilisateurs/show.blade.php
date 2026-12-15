@extends('layouts.app')

@section('title', 'Fiche utilisateur')

@section('content')
@php
    $statuts = [
        'TERMINEE' => ['Terminée', ''], 'CONFIRMEE' => ['Confirmée', 'conf'],
        'EN_COURS' => ['En cours', 'att'], 'EN_ATTENTE' => ['En attente', 'att'],
        'REFUSEE' => ['Refusée', 'ko'], 'ANNULEE' => ['Annulée', 'ko'],
    ];
    $moi = $u->id_utilisateur === auth()->id();
    $fmt = fn($d) => \Carbon\Carbon::parse($d)->format('d/m/Y');
@endphp

<div class="em-breadcrumb">ADMINISTRATION / <a href="{{ route('admin.utilisateurs.index') }}">UTILISATEURS</a> / FICHE</div>
<div class="em-title">Fiche utilisateur</div>

@if(session('succes'))<div class="alert alert-success">{{ session('succes') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif

<div class="em-card">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="em-avatar-lg">{{ strtoupper(substr($u->prenom,0,1)) }}{{ strtoupper(substr($u->nom,0,1)) }}</div>
            <div>
                <div style="font-size:20px;font-weight:700">{{ $u->prenom }} {{ $u->nom }}</div>
                <div style="font-size:13px;color:#777">{{ $u->email }} · {{ $u->telephone ?: 'Pas de téléphone' }} · {{ $u->ville ?: '-' }}</div>
                <div class="mt-1">
                    <span class="em-pill">{{ ucfirst(strtolower($u->role)) }}</span>
                    <span class="em-status {{ $u->compte_actif ? '' : 'ko' }}">{{ $u->compte_actif ? 'Actif' : 'Bloqué' }}</span>
                    <small class="text-muted">Inscrit le {{ $fmt($u->date_inscription) }}</small>
                </div>
            </div>
        </div>
        @unless($moi)
        <div class="d-flex gap-2">
            <form method="POST" action="{{ route('admin.utilisateurs.statut', $u->id_utilisateur) }}">
                @csrf @method('PATCH')
                <button class="em-btn em-btn-yellow">{{ $u->compte_actif ? 'Bloquer' : 'Débloquer' }}</button>
            </form>
            <form method="POST" action="{{ route('admin.utilisateurs.destroy', $u->id_utilisateur) }}" onsubmit="return confirm('Supprimer ce compte ?')">
                @csrf @method('DELETE')
                <button class="em-btn em-btn-dark">Supprimer</button>
            </form>
        </div>
        @else
            <small class="text-muted">Vous</small>
        @endunless
    </div>
</div>

@if($u->role === 'PARTENAIRE')
<div class="em-card">
    <h2>Annonces ({{ $annonces->count() }})</h2>
    <div class="table-responsive"><table class="table align-middle" style="font-size:14px">
        <thead><tr><th>Titre</th><th>Ville</th><th>Prix / jour</th><th>Statut</th></tr></thead>
        <tbody>
        @forelse($annonces as $a)
            <tr>
                <td>{{ $a->titre }}</td><td>{{ $a->ville }}</td><td>{{ number_format($a->prix_jour,0) }} MAD</td>
                <td><span class="em-status {{ $a->statut === 'ACTIVE' ? '' : 'ko' }}">{{ $a->statut === 'ACTIVE' ? 'Active' : ucfirst(strtolower($a->statut)) }}</span></td>
            </tr>
        @empty
            <tr><td colspan="4" class="em-empty">Aucune annonce.</td></tr>
        @endforelse
        </tbody>
    </table></div>
</div>

<div class="em-card">
    <h2>Réservations reçues ({{ $reservationsRecues->count() }})</h2>
    <div class="table-responsive"><table class="table align-middle" style="font-size:14px">
        <thead><tr><th>Objet</th><th>Du</th><th>Au</th><th>Statut</th></tr></thead>
        <tbody>
        @forelse($reservationsRecues as $r)
            @php [$t,$c] = $statuts[$r->statut] ?? [$r->statut,'']; @endphp
            <tr><td>{{ $r->titre }}</td><td>{{ $fmt($r->date_debut) }}</td><td>{{ $fmt($r->date_fin) }}</td><td><span class="em-status {{ $c }}">{{ $t }}</span></td></tr>
        @empty
            <tr><td colspan="4" class="em-empty">Aucune réservation reçue.</td></tr>
        @endforelse
        </tbody>
    </table></div>
</div>
@endif

@if($u->role === 'CLIENT')
<div class="em-card">
    <h2>Réservations effectuées ({{ $reservationsClient->count() }})</h2>
    <div class="table-responsive"><table class="table align-middle" style="font-size:14px">
        <thead><tr><th>Objet</th><th>Du</th><th>Au</th><th>Montant</th><th>Statut</th></tr></thead>
        <tbody>
        @forelse($reservationsClient as $r)
            @php [$t,$c] = $statuts[$r->statut] ?? [$r->statut,'']; @endphp
            <tr><td>{{ $r->titre }}</td><td>{{ $fmt($r->date_debut) }}</td><td>{{ $fmt($r->date_fin) }}</td><td>{{ number_format($r->montant_total,0) }} MAD</td><td><span class="em-status {{ $c }}">{{ $t }}</span></td></tr>
        @empty
            <tr><td colspan="5" class="em-empty">Aucune réservation.</td></tr>
        @endforelse
        </tbody>
    </table></div>
</div>
@endif

<div class="row g-3">
    <div class="col-lg-6"><div class="em-card">
        <h2>Avis reçus ({{ $avisRecus->count() }})</h2>
        @forelse($avisRecus as $a)
            <div class="mb-2 pb-2 border-bottom" style="font-size:14px">
                <span class="em-star">{{ str_repeat('★', (int)$a->note_sympathie) }}</span>
                <span class="em-status {{ $a->est_visible ? '' : 'att' }}">{{ $a->est_visible ? 'Visible' : 'Masqué' }}</span>
                <div>{{ $a->commentaire ?: '-' }}</div>
            </div>
        @empty <p class="em-empty">Aucun avis reçu.</p> @endforelse
    </div></div>
    <div class="col-lg-6"><div class="em-card">
        <h2>Avis donnés ({{ $avisDonnes->count() }})</h2>
        @forelse($avisDonnes as $a)
            <div class="mb-2 pb-2 border-bottom" style="font-size:14px">
                <span class="em-star">{{ str_repeat('★', (int)$a->note_sympathie) }}</span>
                <div>{{ $a->commentaire ?: '-' }}</div>
            </div>
        @empty <p class="em-empty">Aucun avis donné.</p> @endforelse
    </div></div>
</div>
@endsection