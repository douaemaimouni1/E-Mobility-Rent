@extends('layouts.app')
@section('title', 'Mes réservations')

@push('styles')
    <link href="{{ asset('css/client-pages.css') }}" rel="stylesheet">
@endpush

@section('content')
    @php
        $reservations->loadMissing('annonce.objet.photos');
        $stats = [
            ['calendrier', '', $reservations->count(), 'Réservations au total'],
            ['horloge', '', $reservations->where('statut', 'EN_ATTENTE')->count(), 'En attente'],
            ['valide', 'is-success', $reservations->whereIn('statut', ['CONFIRMEE', 'EN_COURS'])->count(), 'Confirmées'],
            ['valide', 'is-muted', $reservations->where('statut', 'TERMINEE')->count(), 'Terminées'],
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
                <h1>Mes réservations</h1>
                <p>Consultez et gérez toutes vos réservations.</p>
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

        @forelse($reservations as $r)
            <div class="mr-card mr-row">
                @include('partials.mr-photo', ['annonce' => $r->annonce])

                <div class="mr-body">
                    <h2 class="mr-title">{{ $r->annonce->titre }}</h2>
                    <div class="mr-meta">
                        <span>@include('partials.mr-icone', ['nom' => 'calendrier']) du {{ $r->date_debut }} au {{ $r->date_fin }}</span>
                        <span>@include('partials.mr-icone', ['nom' => 'lieu']) {{ $r->mode_recuperation }}</span>
                    </div>
                    <div class="mr-price">{{ $r->montant_total }} MAD</div>
                </div>

                <div class="mr-side">
                    <span class="mr-badge {{ $couleurs[$r->statut] ?? '' }}">{{ $r->statut }}</span>
                    <div class="mr-actions">
                        @if($r->annonce->statut === 'ACTIVE')
                            <a href="{{ route('annonces.show', $r->id_annonce) }}" class="mr-btn">Voir l'annonce</a>
                        @endif
                        @if($r->peutEtreAnnulee())
                            <form method="POST" action="{{ route('reservations.annuler', $r->id_reservation) }}"
                                onsubmit="return confirm('Annuler cette réservation ?')">
                                @csrf
                                <button class="mr-btn mr-btn-primary">Annuler</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="mr-card mr-empty">Aucune réservation pour le moment.</div>
        @endforelse
    </div>
@endsection
