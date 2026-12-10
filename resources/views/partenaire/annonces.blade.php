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

<div class="em-card">
    @forelse($annonces as $annonce)
        @php
            $photo = $annonce->objet->photos->firstWhere('est_principale', true)
                ?? $annonce->objet->photos->first();
        @endphp

        <div class="em-hist">
            <div class="d-flex align-items-center gap-3">
                <div class="em-photo" style="width:70px;height:52px;aspect-ratio:auto;margin:0;flex-shrink:0">
                    @if($photo)
                        <img src="{{ asset('storage/' . $photo->chemin_photo) }}" alt="{{ $annonce->titre }}">
                    @else
                        [ Photo ]
                    @endif
                </div>
                <div>
                    <strong>{{ $annonce->titre }}</strong>
                    <small>{{ $annonce->ville }} · {{ number_format($annonce->prix_jour, 0, ',', ' ') }} MAD/jour</small>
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
@endsection
