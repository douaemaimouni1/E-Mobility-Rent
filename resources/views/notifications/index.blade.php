@extends('layouts.app')
@section('title', 'Notifications')

@push('styles')
    <link href="{{ asset('css/client-pages.css') }}" rel="stylesheet">
@endpush

@section('content')
    @php
        $filtres = [
            '' => 'Toutes',
            'non-lues' => 'Non lues',
            'RESERVATION' => 'Réservations',
            'ANNONCE' => 'Annonces',
            'EVALUATION' => 'Avis',
            'SYSTEME' => 'Système',
        ];
    @endphp

    <div class="mr-page">
        <div class="mr-hero">
            <div>
                <h1>Mes notifications</h1>
                <p>({{ $nonLues }} non lues)</p>
            </div>
            <form method="POST" action="{{ route('notifications.toutlire') }}">
                @csrf
                <button class="mr-btn">Tout marquer comme lu</button>
            </form>
        </div>

        @if(session('success'))
            <div class="mr-alert">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('notifications.preference') }}" class="mr-card mr-pref">
            @csrf
            <span class="mr-round">@include('partials.mr-icone', ['nom' => 'cloche'])</span>
            <label for="notifications_actives">
                <input type="checkbox" id="notifications_actives" name="notifications_actives" value="1"
                    @checked(auth()->user()->notifications_actives)>
                Recevoir les notifications sur les nouvelles annonces et leurs modifications
            </label>
            <button class="mr-btn mr-btn-primary">Enregistrer</button>
        </form>

        <div class="mr-pills">
            @foreach($filtres as $cle => $libelle)
                <a href="{{ route('notifications.index', $cle ? ['filtre' => $cle] : []) }}"
                    class="mr-btn {{ (string) $filtre === $cle ? 'active' : '' }}">{{ $libelle }}</a>
            @endforeach
        </div>

        @forelse($notifications as $n)
            @php
                [$icone, $teinte] = match (true) {
                    str_contains($n->titre, 'annulée'), str_contains($n->titre, 'refusée'),
                    str_contains($n->titre, 'désactivé'), str_contains($n->titre, 'indisponible') => ['annule', 'is-danger'],
                    str_contains($n->titre, 'confirmée'), str_contains($n->titre, 'réactivé') => ['valide', 'is-success'],
                    $n->type_notification === 'EVALUATION' => ['etoile', ''],
                    $n->type_notification === 'RESERVATION' => ['calendrier', ''],
                    default => ['cloche', ''],
                };
            @endphp

            <div class="mr-card mr-notif {{ $n->est_lue ? '' : 'is-unread' }}">
                <span class="mr-round {{ $teinte }}">@include('partials.mr-icone', ['nom' => $icone])</span>

                <div class="mr-body">
                    <h2 class="mr-title">
                        @unless($n->est_lue)<span class="mr-dot" title="Nouveau"></span>@endunless{{ $n->titre }}
                    </h2>
                    <div>{{ $n->contenu }}</div>
                    <div class="mr-meta">{{ $n->date_creation }}</div>
                </div>

                <div class="mr-actions">
                    @if($n->type_notification === 'EVALUATION' && $n->id_reservation)
                        <a class="mr-btn" href="{{ route('avis.index') }}">Voir</a>
                    @elseif($n->type_notification === 'RESERVATION' && auth()->user()->role === 'PARTENAIRE')
                        <a class="mr-btn" href="{{ route('partenaire.demandes.index') }}">Voir les demandes</a>
                    @elseif($n->id_annonce)
                        <a class="mr-btn" href="{{ route('annonces.show', $n->id_annonce) }}">Voir l'annonce</a>
                    @endif
                    @unless($n->est_lue)
                        <form method="POST" action="{{ route('notifications.lire', $n->id_notification) }}">
                            @csrf
                            <button class="mr-btn mr-btn-link">Marquer comme lu</button>
                        </form>
                    @endunless
                </div>
            </div>
        @empty
            <div class="mr-card mr-empty">Aucune notification.</div>
        @endforelse

        {{ $notifications->links('pagination::bootstrap-5') }}

        @if($nonLues === 0)
            <div class="mr-card mr-notif">
                <span class="mr-round">@include('partials.mr-icone', ['nom' => 'cloche'])</span>
                <div class="mr-body">
                    <h2 class="mr-title">Vous êtes à jour !</h2>
                    <div class="mr-meta">Vous n'avez aucune notification non lue pour le moment.</div>
                </div>
            </div>
        @endif
    </div>
@endsection
