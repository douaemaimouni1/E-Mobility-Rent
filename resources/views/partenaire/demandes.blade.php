@extends('layouts.app')
@section('title', 'Demandes de réservation')

@push('styles')
    <link href="{{ asset('css/client-pages.css') }}" rel="stylesheet">
@endpush

@section('content')
    @php
        $demandes->loadMissing('annonce.objet.photos');
        $stats = [
            ['calendrier', '', $demandes->count(), 'Demandes au total'],
            ['horloge', '', $demandes->where('statut', 'EN_ATTENTE')->count(), 'En attente'],
            ['valide', 'is-success', $demandes->whereIn('statut', ['CONFIRMEE', 'EN_COURS'])->count(), 'Confirmées'],
            ['valide', 'is-muted', $demandes->where('statut', 'TERMINEE')->count(), 'Terminées'],
        ];
        $couleurs = [
            'EN_ATTENTE' => 'is-wait',
            'CONFIRMEE' => 'is-success',
            'EN_COURS' => 'is-success',
            'ANNULEE' => 'is-danger',
            'REFUSEE' => 'is-danger',
        ];
    @endphp

    <div class="mr-page">
        <div class="mr-hero">
            <div>
                <h1>Demandes de réservation reçues</h1>
                <p>Acceptez ou refusez les demandes de vos clients.</p>
            </div>
            <div class="mr-hero-icon">@include('partials.mr-icone', ['nom' => 'calendrier'])</div>
        </div>

        @if(session('success'))
            <div class="mr-alert">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="mr-alert is-danger">{{ $errors->first() }}</div>
        @endif

        <div class="mr-stats">
            @foreach($stats as [$icone, $teinte, $nombre, $libelle])
                <div class="mr-card mr-stat">
                    <span class="mr-round {{ $teinte }}">@include('partials.mr-icone', ['nom' => $icone])</span>
                    <div>
                        <strong>{{ $nombre }}</strong>
                        <small>{{ $libelle }}</small>
                    </div>
                </div>
            @endforeach
        </div>

        @forelse($demandes as $d)
            <div class="mr-card mr-row">
                @include('partials.mr-photo', ['annonce' => $d->annonce])

                <div class="mr-body">
                    <h2 class="mr-title">{{ $d->annonce->titre }}</h2>
                    <div class="mr-meta">
                        <span>Client : {{ $d->client->prenom }} {{ $d->client->nom }}</span>
                        <span>@include('partials.mr-icone', ['nom' => 'calendrier']) du {{ $d->date_debut }} au {{ $d->date_fin }}</span>
                        <span>@include('partials.mr-icone', ['nom' => 'lieu']) {{ $d->mode_recuperation }}</span>
                    </div>
                    <div class="mr-price">{{ $d->montant_total }} MAD</div>
                    <div class="mr-meta">
                        @if($note = $notesClients->get($d->id_client))
                            <span><span class="mr-stars">★</span> Note du client : {{ number_format($note->note, 1) }}/5 ({{ $note->nb }} avis)</span>
                        @else
                            <span>Ce client n'a pas encore d'avis</span>
                        @endif
                        <a href="{{ route('clients.show', $d->id_client) }}" class="mr-btn mr-btn-link">Voir les avis du client</a>
                    </div>
                </div>

                <div class="mr-side">
                    <span class="mr-badge {{ $couleurs[$d->statut] ?? '' }}">{{ $d->statut }}</span>
                    <div class="mr-actions">
                        @if($d->annonce->statut === 'ACTIVE')
                            <a href="{{ route('annonces.show', $d->id_annonce) }}" class="mr-btn">Voir l'annonce</a>
                        @else
                            <span class="mr-meta">Annonce non disponible</span>
                        @endif
                        @if($d->statut === 'EN_ATTENTE')
                            <form method="POST" action="{{ route('partenaire.demandes.accepter', $d->id_reservation) }}">
                                @csrf
                                <button class="mr-btn mr-btn-primary">Accepter</button>
                            </form>
                            <form method="POST" action="{{ route('partenaire.demandes.refuser', $d->id_reservation) }}">
                                @csrf
                                <button class="mr-btn">Refuser</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="mr-card mr-empty">Aucune demande pour le moment.</div>
        @endforelse
    </div>
@endsection
