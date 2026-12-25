@extends('layouts.app')
@section('title', 'Évaluations')

@push('styles')
    <link href="{{ asset('css/client-pages.css') }}" rel="stylesheet">
@endpush

@section('content')
    @php
        \Illuminate\Database\Eloquent\Collection::make($lignes->pluck('reservation')->all())
            ->loadMissing('annonce.objet.photos', 'annonce.objet.proprietaire', 'client');
        $recus = $lignes->pluck('avis_autre')->filter();
        $total = $recus->count();
        $moyenne = $total ? number_format($recus->avg('note_sympathie'), 1) : null;
    @endphp

    <style>details[open] .apercu-avis { display: none; }</style>

    <div class="mr-page">
        <div class="mr-hero">
            <div>
                <h1>Mes évaluations</h1>
                <p>Retrouvez les avis échangés après vos locations.</p>
            </div>
            <div class="mr-hero-icon">@include('partials.mr-icone', ['nom' => 'etoile'])</div>
        </div>

        @if(session('success'))
            <div class="mr-alert">{{ session('success') }}</div>
        @endif

        <div class="mr-card mr-summary">
            <div class="mr-score">
                <span class="mr-stars">★</span>
                <strong>{{ $moyenne ?? '–' }}</strong> / 5
                <small>Note moyenne ({{ $total }} avis)</small>
            </div>
            <div>
                @for($i = 5; $i >= 1; $i--)
                    @php $nombre = $recus->where('note_sympathie', $i)->count(); @endphp
                    <div class="mr-bar-line">
                        <span>{{ $i }} <span class="mr-stars">★</span></span>
                        <span class="mr-bar"><i style="width: {{ $total ? round($nombre * 100 / $total) : 0 }}%"></i></span>
                        <span>{{ $nombre }} avis</span>
                    </div>
                @endfor
            </div>
        </div>

        @forelse($lignes as $l)
            @php
                $jeSuisClient = $l->type === 'CLIENT_VERS_PARTENAIRE';
                $autre = $jeSuisClient ? $l->reservation->annonce->objet->proprietaire : $l->reservation->client;
                $evaluations = [
                    ['Mon avis', $l->mon_avis, 'Vous n\'avez pas encore donné votre avis.'],
                    [$jeSuisClient ? 'Avis du partenaire' : 'Avis du client', $l->avis_autre, 'Aucun avis reçu visible pour le moment.'],
                ];
            @endphp

            <details class="mr-card">
                <summary class="mr-row" style="list-style: none; cursor: pointer; padding: 0; margin: 0; border: 0; box-shadow: none; background: transparent;">
                    @include('partials.mr-photo', ['annonce' => $l->reservation->annonce])

                    <div class="mr-body">
                        <h2 class="mr-title">{{ $l->reservation->annonce->titre }}</h2>
                        <div class="mr-meta">
                            <span>Du {{ $l->reservation->date_debut }} au {{ $l->reservation->date_fin }}</span>
                            <span>{{ $jeSuisClient ? 'Vous êtes le client' : 'Vous êtes le partenaire' }}</span>
                        </div>
                        @if($autre)
                            <div>
                                {{ $jeSuisClient ? 'Partenaire' : 'Client' }} :
                                <a class="fw-bold text-decoration-underline" style="color: #F58220;" href="{{ route($jeSuisClient ? 'partenaires.show' : 'clients.show', $autre->id_utilisateur) }}">{{ $autre->prenom }} {{ $autre->nom }}</a>
                            </div>
                        @endif
                        <div class="apercu-avis">
                            @if($l->avis_autre)
                                <div>
                                    <span class="mr-stars">@for($i = 1; $i <= 5; $i++)<span class="{{ $i <= $l->avis_autre->note_sympathie ? '' : 'off' }}">★</span>@endfor</span>
                                    <small>
                                        sympathie {{ $l->avis_autre->note_sympathie }}/5
                                        @if($l->avis_autre->note_objet) · objet {{ $l->avis_autre->note_objet }}/5 @endif
                                    </small>
                                </div>
                                <div>{{ $l->avis_autre->commentaire }}</div>
                            @else
                                <div class="mr-meta">Aucun avis reçu visible pour le moment.</div>
                            @endif
                        </div>
                    </div>

                    <div class="mr-side">
                        @if($l->mon_avis)
                            <span class="mr-badge is-success">Avis envoyé</span>
                            <span class="mr-badge">{{ $l->mon_avis->est_visible ? 'Publié' : "En attente de l'autre avis (max 7 jours)" }}</span>
                        @else
                            <a class="mr-btn mr-btn-primary" href="{{ route('avis.create', $l->reservation->id_reservation) }}">Donner mon avis</a>
                        @endif
                    </div>
                </summary>

                @foreach($evaluations as [$libelle, $avis, $vide])
                    <div class="border-top mt-3 pt-3">
                        <strong>{{ $libelle }}</strong>
                        @if($avis)
                            <div>
                                <span class="mr-stars">@for($i = 1; $i <= 5; $i++)<span class="{{ $i <= $avis->note_sympathie ? '' : 'off' }}">★</span>@endfor</span>
                                <small>
                                    sympathie {{ $avis->note_sympathie }}/5
                                    @if($avis->note_objet) · objet {{ $avis->note_objet }}/5 @endif
                                </small>
                            </div>
                            <div>{{ $avis->commentaire ?: 'Aucun commentaire.' }}</div>
                        @else
                            <div class="mr-meta">{{ $vide }}</div>
                        @endif
                    </div>
                @endforeach
            </details>
        @empty
            <div class="mr-card mr-empty">Aucune location terminée pour le moment.</div>
        @endforelse
    </div>
@endsection
