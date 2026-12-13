@extends('layouts.app')
@section('title', 'Notifications')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 m-0">Mes notifications ({{ $nonLues }} non lues)</h1>
        <form method="POST" action="{{ route('notifications.toutlire') }}">
            @csrf
            <button class="btn btn-outline-dark btn-sm">Tout marquer comme lu</button>
        </form>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('notifications.preference') }}" class="card p-3 mb-3">
        @csrf
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="notifications_actives" name="notifications_actives"
                value="1" @checked(auth()->user()->notifications_actives)>
            <label class="form-check-label" for="notifications_actives">
                Recevoir les notifications sur les nouvelles annonces et leurs modifications
            </label>
        </div>
        <div><button class="btn btn-sm btn-warning mt-2">Enregistrer</button></div>
    </form>

    <div class="mb-3 d-flex gap-2 flex-wrap">
        <a href="{{ route('notifications.index') }}" class="btn btn-sm btn-outline-secondary">Toutes</a>
        <a href="{{ route('notifications.index', ['filtre' => 'non-lues']) }}" class="btn btn-sm btn-outline-secondary">Non
            lues</a>
        <a href="{{ route('notifications.index', ['filtre' => 'RESERVATION']) }}"
            class="btn btn-sm btn-outline-secondary">Réservations</a>
        <a href="{{ route('notifications.index', ['filtre' => 'ANNONCE']) }}"
            class="btn btn-sm btn-outline-secondary">Annonces</a>
        <a href="{{ route('notifications.index', ['filtre' => 'EVALUATION']) }}"
            class="btn btn-sm btn-outline-secondary">Avis</a>
        <a href="{{ route('notifications.index', ['filtre' => 'SYSTEME']) }}"
            class="btn btn-sm btn-outline-secondary">Système</a>
    </div>

    @forelse($notifications as $n)
        <div class="card p-3 mb-2 {{ $n->est_lue ? '' : 'border-warning' }}">
            <div class="d-flex justify-content-between gap-2">
                <div>
                    <strong>{{ $n->titre }}</strong>
                    @unless($n->est_lue) <span class="badge bg-warning text-dark">Nouveau</span> @endunless
                    <div>{{ $n->contenu }}</div>
                    <div class="text-muted small">{{ $n->date_creation }}</div>
                </div>
                <div class="text-end">
                    @if($n->type_notification === 'EVALUATION' && $n->id_reservation)
                        <a class="btn btn-sm btn-outline-dark mb-1" href="{{ route('avis.index') }}">Voir</a>
                    @elseif($n->type_notification === 'RESERVATION' && auth()->user()->role === 'PARTENAIRE')
                        <a class="btn btn-sm btn-outline-dark mb-1" href="{{ route('partenaire.demandes.index') }}">Voir les
                            demandes</a>
                    @elseif($n->id_annonce)
                        <a class="btn btn-sm btn-outline-dark mb-1" href="{{ route('annonces.show', $n->id_annonce) }}">Voir
                            l'annonce</a>
                    @endif
                    @unless($n->est_lue)
                        <form method="POST" action="{{ route('notifications.lire', $n->id_notification) }}">
                            @csrf
                            <button class="btn btn-sm btn-link">Marquer comme lu</button>
                        </form>
                    @endunless
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">Aucune notification.</p>
    @endforelse

    {{ $notifications->links('pagination::bootstrap-5') }}
@endsection