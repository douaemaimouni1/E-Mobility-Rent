
@extends('layouts.app')
@section('title', 'Mettre mon annonce en Premium')

@push('styles')
<style>
    .em-premium-annonce { display: flex; align-items: center; gap: 16px; }
    .em-premium-annonce .em-photo { width: 90px; height: 68px; margin: 0; flex-shrink: 0; }
    .em-premium-annonce .em-photo img { width: 100%; height: 100%; object-fit: cover; }

    .em-premium-avantages { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; }
    .em-premium-avantages div {
        background: var(--em-soft);
        border: 1px solid var(--em-border);
        border-radius: 8px;
        padding: 10px 12px;
        font-size: 13px;
        font-weight: 600;
    }

    .em-premium-durees { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
    .em-premium-duree {
        position: relative;
        display: block;
        border: 1px solid var(--em-border);
        border-radius: 10px;
        padding: 16px;
        cursor: pointer;
        background: #fff;
    }
    .em-premium-duree input { position: absolute; top: 16px; right: 16px; }
    .em-premium-duree.choisie { border: 2px solid var(--em-yellow); background: #FFF8E6; }
    .em-premium-duree .titre { font-weight: 700; }
    .em-premium-duree .texte { font-size: 12px; color: #666; margin: 6px 0 12px; }
    .em-premium-duree .prix { font-size: 18px; font-weight: 700; }
    .em-premium-populaire {
        position: absolute; top: -10px; right: 40px;
        background: var(--em-yellow); border-radius: 4px;
        font-size: 10px; font-weight: 700; padding: 2px 6px;
    }

    .em-premium-recap { display: grid; grid-template-columns: repeat(5, 1fr); gap: 10px; font-size: 13px; }
    .em-premium-recap small { display: block; color: #777; }

    @media (max-width: 768px) {
        .em-premium-avantages, .em-premium-durees, .em-premium-recap { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')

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

    $libelles = [7 => '7 jours', 15 => '15 jours', 30 => '1 mois'];
    $textes = [
        7  => 'Mise en avant pendant une semaine.',
        15 => 'Mise en avant pendant quinze jours.',
        30 => 'Mise en avant pendant un mois.',
    ];
    $dureeParDefaut = (int) old('duree_jours', 15);
@endphp

<div class="em-head">
    <div>
        <div class="em-breadcrumb">Espace partenaire · Mes annonces</div>
        <div class="em-title">Mettre mon annonce en Premium</div>
        <small>Augmentez la visibilité de votre annonce et attirez davantage de clients.</small>
    </div>
</div>

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif
@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<form action="{{ route('partenaire.annonces.premium', $annonce->id_annonce) }}" method="POST">
    @csrf

    <div class="em-card mb-3">
        <h6 class="fw-bold mb-3">Annonce sélectionnée</h6>
        <div class="em-premium-annonce">
            <div class="em-photo">
                @if($photoUrl)
                    <img src="{{ $photoUrl }}" alt="{{ $annonce->titre }}">
                @else
                    [ Photo ]
                @endif
            </div>
            <div>
                <strong>{{ $annonce->titre }}</strong><br>
                <small>
                    {{ $annonce->objet->categorie->nom ?? '' }} · {{ $annonce->ville }}
                    · {{ number_format($annonce->prix_jour, 0, ',', ' ') }} MAD / jour
                </small><br>
                <span class="em-status">Active</span>
            </div>
        </div>
    </div>

    <div class="em-card mb-3">
        <h6 class="fw-bold mb-3">Avantages Premium</h6>
        <div class="em-premium-avantages">
            <div>Mise en avant sur la page d'accueil</div>
            <div>Meilleure visibilité dans les résultats de recherche</div>
            <div>Badge Premium sur l'annonce</div>
            <div>Priorité d'affichage par rapport aux annonces classiques</div>
        </div>
    </div>

    <div class="em-card mb-3">
        <h6 class="fw-bold mb-3">Choisissez votre durée Premium</h6>
        <div class="em-premium-durees">
            @foreach($tarifs as $duree => $prix)
                <label class="em-premium-duree {{ $duree === $dureeParDefaut ? 'choisie' : '' }}">
                    @if($duree === 15)
                        <span class="em-premium-populaire">Populaire</span>
                    @endif
                    <input type="radio" name="duree_jours" value="{{ $duree }}"
                           data-prix="{{ $prix }}"
                           {{ $duree === $dureeParDefaut ? 'checked' : '' }}>
                    <div class="titre">{{ $libelles[$duree] }}</div>
                    <div class="texte">{{ $textes[$duree] }}</div>
                    <div class="prix">{{ $prix }} MAD</div>
                </label>
            @endforeach
        </div>
    </div>

    <div class="em-card mb-3">
        <h6 class="fw-bold mb-3">Récapitulatif de l'option Premium</h6>
        <div class="em-premium-recap">
            <div><small>Annonce sélectionnée</small><strong>{{ $annonce->titre }}</strong></div>
            <div><small>Durée choisie</small><strong id="recap-duree">{{ $libelles[$dureeParDefaut] ?? '' }}</strong></div>
            <div><small>Date de début</small><strong>{{ now()->format('d/m/Y') }}</strong></div>
            <div><small>Date de fin</small><strong id="recap-fin">{{ now()->addDays($dureeParDefaut)->format('d/m/Y') }}</strong></div>
            <div><small>Montant total</small><strong id="recap-montant">{{ $tarifs[$dureeParDefaut] ?? '' }} MAD</strong></div>
        </div>
    </div>

    <div class="d-flex justify-content-between">
        <a href="{{ route('partenaire.annonces.index') }}" class="em-btn em-btn-dark">Retour</a>
        <button type="submit" class="em-btn em-btn-yellow">Confirmer mon choix Premium</button>
    </div>
</form>

@endsection

@push('scripts')
<script>
    const libelles = { 7: '7 jours', 15: '15 jours', 30: '1 mois' };

    document.querySelectorAll('input[name="duree_jours"]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            document.querySelectorAll('.em-premium-duree').forEach(function (carte) {
                carte.classList.remove('choisie');
            });

            radio.closest('.em-premium-duree').classList.add('choisie');

            const jours = parseInt(radio.value, 10);
            const fin = new Date();
            fin.setDate(fin.getDate() + jours);

            document.getElementById('recap-duree').textContent = libelles[jours];
            document.getElementById('recap-fin').textContent = fin.toLocaleDateString('fr-FR');
            document.getElementById('recap-montant').textContent = radio.dataset.prix + ' MAD';
        });
    });
</script>
@endpush
