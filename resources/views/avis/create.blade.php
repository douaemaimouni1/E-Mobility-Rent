@extends('layouts.app')
@section('title', 'Évaluer la location')

@push('styles')
    <link href="{{ asset('css/client-pages.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="mr-page">
        <div class="mr-hero">
            <div>
                <h1>Évaluation de fin de location</h1>
                <p>Donnez votre avis sur cette location.</p>
            </div>
            <div class="mr-hero-icon">@include('partials.mr-icone', ['nom' => 'etoile'])</div>
        </div>

        <div class="mr-grid">
            <div class="mr-card">
                @include('partials.mr-photo', ['annonce' => $reservation->annonce])
                <h2 class="mr-title">{{ $reservation->annonce->titre }}</h2>
                @if($categorie)
                    <span class="mr-badge is-wait">{{ $categorie }}</span>
                @endif
                <div class="mr-meta">Du {{ $reservation->date_debut }} au {{ $reservation->date_fin }}</div>
                <div class="mr-price">{{ $reservation->montant_total }} MAD</div>
                <hr>
                <div class="mr-meta">{{ $type === 'CLIENT_VERS_PARTENAIRE' ? 'Propriétaire' : 'Client' }}</div>
                <strong>{{ $autre->prenom }} {{ $autre->nom }}</strong>
                <div class="mr-alert is-info" style="margin: 14px 0 0">
                    Votre avis sera visible une fois que l'autre personne aura aussi évalué, ou après 7 jours.
                </div>
            </div>

            <form method="POST" action="{{ route('avis.store', $reservation->id_reservation) }}" class="mr-card">
                @csrf

                @if($errors->any())
                    <div class="mr-alert is-danger">
                        @foreach($errors->all() as $e)
                            <div>{{ $e }}</div>
                        @endforeach
                    </div>
                @endif

                @if($type === 'CLIENT_VERS_PARTENAIRE')
                    <label class="mr-label" for="note_objet">État de l'objet / matériel</label>
                    <select id="note_objet" name="note_objet" class="mr-field" required>
                        <option value="">Choisir une note</option>
                        @for($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}" @selected(old('note_objet') == $i)>{{ $i }} / 5</option>
                        @endfor
                    </select>
                @endif

                <label class="mr-label" for="note_sympathie">
                    Sympathie {{ $type === 'CLIENT_VERS_PARTENAIRE' ? 'du propriétaire' : 'du client' }}
                </label>
                <select id="note_sympathie" name="note_sympathie" class="mr-field" required>
                    <option value="">Choisir une note</option>
                    @for($i = 5; $i >= 1; $i--)
                        <option value="{{ $i }}" @selected(old('note_sympathie') == $i)>{{ $i }} / 5</option>
                    @endfor
                </select>

                <label class="mr-label" for="commentaire">Commentaire</label>
                <div class="mr-meta">Cliquez sur une proposition pour l'ajouter, puis complétez si vous voulez.</div>
                <div class="mr-chips">
                    @foreach($suggestions as $s)
                        <button type="button" class="mr-btn suggestion" data-texte="{{ $s }}" aria-pressed="false">{{ $s }}</button>
                    @endforeach
                </div>
                <textarea id="commentaire" name="commentaire" rows="4" maxlength="1000"
                    class="mr-field">{{ old('commentaire') }}</textarea>

                <button class="mr-btn mr-btn-primary">Publier mon avis</button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (() => {
        const zone = document.getElementById('commentaire');
        const boutons = document.querySelectorAll('.suggestion');

        const actualiser = () => boutons.forEach(b => {
            const choisi = zone.value.includes(b.dataset.texte + '.');
            b.classList.toggle('active', choisi);
            b.setAttribute('aria-pressed', choisi);
        });

        boutons.forEach(b => b.addEventListener('click', () => {
            const phrase = b.dataset.texte + '.';

            if (zone.value.includes(phrase)) {
                zone.value = zone.value.replace(phrase, '').replace(/ {2,}/g, ' ').trim();
            } else {
                const texte = (zone.value.trim() + ' ' + phrase).trim();
                if (texte.length <= zone.maxLength) zone.value = texte;
            }
            actualiser();
        }));

        zone.addEventListener('input', actualiser);
        actualiser();
    })();
</script>
@endpush
