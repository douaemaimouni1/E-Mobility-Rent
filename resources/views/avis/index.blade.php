@extends('layouts.app')
@section('title', 'Évaluations')

@section('content')
<h1 class="h4 mb-3">Mes évaluations</h1>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@forelse($lignes as $l)
    <div class="card p-3 mb-3">
        <div class="d-flex justify-content-between flex-wrap gap-2">
            <div>
                <strong>{{ $l->reservation->annonce->titre }}</strong>
                <div class="text-muted small">
                    Du {{ $l->reservation->date_debut }} au {{ $l->reservation->date_fin }}
                </div>
                <div class="small">
                    {{ $l->type === 'CLIENT_VERS_PARTENAIRE' ? 'Vous êtes le client' : 'Vous êtes le partenaire' }}
                </div>
            </div>

            <div class="text-end">
                @if($l->mon_avis)
                    <span class="badge bg-success">Avis envoyé</span>
                    <div class="small text-muted mt-1">
                        {{ $l->mon_avis->est_visible ? 'Publié' : "En attente de l'autre avis (max 7 jours)" }}
                    </div>
                @else
                    <a class="em-btn em-btn-yellow btn btn-warning btn-sm"
                       href="{{ route('avis.create', $l->reservation->id_reservation) }}">Donner mon avis</a>
                @endif
            </div>
        </div>

        @if($l->avis_autre)
            <hr>
            <div class="small">
                <strong>Avis reçu :</strong>
                sympathie {{ $l->avis_autre->note_sympathie }}/5
                @if($l->avis_autre->note_objet) · objet {{ $l->avis_autre->note_objet }}/5 @endif
                <div>{{ $l->avis_autre->commentaire }}</div>
            </div>
        @endif
    </div>
@empty
    <p class="text-muted">Aucune location terminée pour le moment.</p>
@endforelse
@endsection