
@extends('layouts.app')
@section('title', 'Mes annonces')

@section('content')
<div class="em-head">
    <div>
        <div class="em-breadcrumb">Espace partenaire</div>
        <div class="em-title">Mes annonces</div>
    </div>
    <a href="{{ route('partenaire.annonces.create') }}" class="em-btn em-btn-yellow">+ Nouvelle annonce</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@php
    $nbPremium = $annonces->filter(function ($a) {
        return $a->statut === 'ACTIVE' && $a->premiums
            ->where('statut', 'ACTIVE')
            ->contains(fn ($p) => \Carbon\Carbon::parse($p->date_fin)->isFuture());
    })->count();
@endphp

<div class="em-grid-3 mb-3">
    <div class="em-card em-stat">
        <small>Total des annonces</small>
        <strong>{{ $annonces->count() }}</strong>
    </div>
    <div class="em-card em-stat">
        <small>Annonces actives</small>
        <strong>{{ $annonces->where('statut', 'ACTIVE')->count() }}</strong>
    </div>
    <div class="em-card em-stat">
        <small>Premium en cours</small>
        <strong>{{ $nbPremium }}</strong>
    </div>
</div>

<div class="em-card">
    @forelse($annonces as $annonce)
        @php
            $photo = $annonce->objet->photos->firstWhere('est_principale', true)
                ?? $annonce->objet->photos->first();

            $photoUrl = null;

            if ($photo && $photo->chemin_photo) {
                $chemin = $photo->chemin_photo;

                if (\Illuminate\Support\Str::startsWith($chemin, ['http://', 'https://'])) {
                    $photoUrl = $chemin;
                } else {
                    $chemin = ltrim($chemin, '/');

                    $photoUrl = \Illuminate\Support\Str::startsWith($chemin, ['images/', 'storage/'])
                        ? asset($chemin)
                        : asset('storage/' . $chemin);
                }
            }

            $premiumActif = $annonce->statut !== 'ACTIVE' ? null : $annonce->premiums
                ->where('statut', 'ACTIVE')
                ->first(fn ($p) => \Carbon\Carbon::parse($p->date_fin)->isFuture());
        @endphp

        <div class="em-hist">
            <div class="d-flex align-items-center gap-3">
                <div class="em-photo" style="width:70px;height:52px;aspect-ratio:auto;margin:0;flex-shrink:0">
                    @if($photoUrl)
                        <img src="{{ $photoUrl }}" alt="{{ $annonce->titre }}" loading="lazy">
                    @else
                        [ Photo ]
                    @endif
                </div>
                <div>
                    <strong>{{ $annonce->titre }}</strong>
                    <small>
                        {{ $annonce->objet->categorie->nom ?? 'Sans catégorie' }}
                        · {{ $annonce->ville }}
                        · {{ number_format($annonce->prix_jour, 0, ',', ' ') }} MAD/jour
                    </small>
                    <small>
                        Publiée le {{ $annonce->date_publication ? \Carbon\Carbon::parse($annonce->date_publication)->format('d/m/Y') : '-' }}
                    </small>
                    @if($premiumActif)
                        <br><span class="em-vehicle-premium">PREMIUM</span>
                        <small>jusqu'au {{ \Carbon\Carbon::parse($premiumActif->date_fin)->format('d/m/Y') }}</small>
                    @endif
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                @if($annonce->statut === 'ACTIVE')
                    <span class="em-status">Active</span>
                @elseif($annonce->statut === 'ARCHIVEE')
                    <span class="em-status att">Archivée</span>
                @else
                    <span class="em-status ko">{{ ucfirst(strtolower($annonce->statut)) }}</span>
                @endif

                @if($annonce->statut === 'ACTIVE')
                    <a href="{{ route('annonces.show', $annonce->id_annonce) }}" class="em-btn em-btn-dark">Voir</a>
                @endif

                <a href="{{ route('partenaire.annonces.edit', $annonce->id_annonce) }}" class="em-btn em-btn-yellow">Modifier</a>

                @if($annonce->statut === 'ACTIVE' && !$premiumActif)
                    <a href="{{ route('partenaire.annonces.premium.choisir', $annonce->id_annonce) }}" class="em-btn em-btn-dark">Mettre en premium</a>
                @endif

                @if($annonce->statut === 'ACTIVE')
                    <form action="{{ route('partenaire.annonces.archiver', $annonce->id_annonce) }}" method="POST" class="m-0"
                          onsubmit="return confirm('Voulez-vous vraiment archiver cette annonce ?');">
                        @csrf
                        <button type="submit" class="em-btn em-btn-yellow">Archiver</button>
                    </form>
                @elseif($annonce->statut === 'ARCHIVEE')
                    <form action="{{ route('partenaire.annonces.desarchiver', $annonce->id_annonce) }}" method="POST" class="m-0"
                          onsubmit="return confirm('Remettre cette annonce en ligne ?');">
                        @csrf
                        <button type="submit" class="em-btn em-btn-dark">Désarchiver</button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <p class="em-empty">Vous n'avez encore publié aucune annonce.</p>
    @endforelse
</div>

@if($annonces->isNotEmpty())
    <div class="em-card mt-3">
        <h6 class="fw-bold mb-3">Historique de mes annonces</h6>
        <table class="table table-sm align-middle mb-0" style="font-size:13px">
            <thead>
                <tr>
                    <th>Titre de l'annonce</th>
                    <th>Date de publication</th>
                    <th>Statut</th>
                    <th>Dernière modification</th>
                </tr>
            </thead>
            <tbody>
                @foreach($annonces->sortByDesc('date_publication') as $h)
                    <tr>
                        <td>{{ $h->titre }}</td>
                        <td>{{ $h->date_publication ? \Carbon\Carbon::parse($h->date_publication)->format('d/m/Y') : '-' }}</td>
                        <td>
                            @if($h->statut === 'ACTIVE')
                                <span class="em-status">Active</span>
                            @elseif($h->statut === 'ARCHIVEE')
                                <span class="em-status att">Archivée</span>
                            @else
                                <span class="em-status ko">{{ ucfirst(strtolower($h->statut)) }}</span>
                            @endif
                        </td>
                        <td>{{ $h->date_modification ? \Carbon\Carbon::parse($h->date_modification)->format('d/m/Y') : '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
