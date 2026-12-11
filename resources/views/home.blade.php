
@extends('layouts.app')

@section('title', 'Accueil - E-Mobility Rent')

@section('content')
<div class="em-head">
    <div>
        <div class="em-breadcrumb">Accueil</div>
        <div class="em-title">Accueil</div>
    </div>
    @guest
        <div class="em-notice">Vous pouvez consulter les annonces sans compte, la connexion est obligatoire pour réserver.</div>
    @endguest
</div>

{{-- Recherche --}}
<div class="em-card">
    <h2 style="font-size:16px;text-transform:none">Louez une trottinette ou un vélo électrique près de chez vous</h2>

    <form action="{{ route('recherche.index') }}" method="GET">
        <div class="em-search">
            <div>
                <label>Ville</label>
                <input type="text" name="ville" placeholder="Casablanca">
            </div>
            <div>
                <label>Catégorie</label>
                <select name="categorie">
                    <option value="">Toutes</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id_categorie }}">{{ $cat->nom }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Date de début</label>
                <input type="date" name="date_debut">
            </div>
            <div>
                <label>Date de fin</label>
                <input type="date" name="date_fin">
            </div>
            <button class="em-btn em-btn-yellow">Rechercher</button>
        </div>
    </form>

    <div class="mt-3 d-flex gap-2">

    @if(auth()->check() && auth()->user()->role === 'PARTENAIRE')

        <a href="{{ route('partenaire.annonces.create') }}" class="em-btn em-btn-dark">
            Déposer une annonce
        </a>

    @elseif(auth()->guest())

        <a href="{{ route('login') }}" class="em-btn em-btn-yellow">
            Connexion / Inscription
        </a>

    @endif

</div>
</div>

{{-- Annonces premium --}}
<div class="em-card">

    <h2>Annonces premium</h2>

    @if($premium->isEmpty())

        <p class="em-empty">
            Aucune annonce premium pour le moment.
        </p>

    @else

        <div class="em-grid-3">

            @foreach($premium as $annonce)

                @include('partials.annonce-card', [
                    'annonce' => $annonce,
                    'premium' => true
                ])

            @endforeach

        </div>

    @endif

</div>

{{-- Catégories --}}
<div class="em-card">
    <h2>Catégories</h2>
    <div class="em-grid-4">
        @foreach($categories->take(4) as $cat)
            <a href="{{ route('recherche.index', ['categorie' => $cat->id_categorie]) }}" class="em-cat">{{ $cat->nom }}</a>
        @endforeach
    </div>
</div>

{{-- Dernières annonces --}}
<div class="em-card">

    <h2>Dernières annonces</h2>

    @if($dernieres->isEmpty())

        <p class="em-empty">
            Aucune annonce publiée pour le moment.
        </p>

    @else

        <div class="em-grid-4">

            @foreach($dernieres as $annonce)

                @include('partials.annonce-card', [
                    'annonce' => $annonce,
                    'premium' => $premium->contains(
                        'id_annonce',
                        $annonce->id_annonce
                    )
                ])

            @endforeach

        </div>

    @endif

</div>

{{-- Comment ça marche --}}
<div class="em-card">
    <h2>Comment ça marche</h2>
    <div class="em-grid-3">
        <div class="em-step"><strong>1. Rechercher</strong>Trouvez un objet près de chez vous</div>
        <div class="em-step"><strong>2. Réserver</strong>Connectez-vous et confirmez les dates</div>
        <div class="em-step"><strong>3. Évaluer</strong>Notez l'objet et le propriétaire</div>
    </div>
</div>
@endsection
