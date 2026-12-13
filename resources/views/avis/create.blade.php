@extends('layouts.app')
@section('title', 'Évaluer la location')

@section('content')
    <h1 class="h4 mb-3">Évaluation de fin de location</h1>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card p-3">
                <strong>{{ $reservation->annonce->titre }}</strong>
                @if($categorie)
                    <div><span class="badge text-bg-warning">{{ $categorie }}</span></div>
                @endif
                <div class="text-muted small">Du {{ $reservation->date_debut }} au {{ $reservation->date_fin }}</div>
                <div>Montant : {{ $reservation->montant_total }} MAD</div>
                <hr>
                <div class="small text-muted">
                    {{ $type === 'CLIENT_VERS_PARTENAIRE' ? 'Propriétaire' : 'Client' }}
                </div>
                <strong>{{ $autre->prenom }} {{ $autre->nom }}</strong>
                <div class="alert alert-warning small mt-3 mb-0">
                    Votre avis sera visible une fois que l'autre personne aura aussi évalué, ou après 7 jours.
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <form method="POST" action="{{ route('avis.store', $reservation->id_reservation) }}" class="card p-3">
                @csrf

                @if($errors->any())
                    <div class="alert alert-danger">
                        @foreach($errors->all() as $e)
                        <div>{{ $e }}</div> @endforeach
                    </div>
                @endif

                @if($type === 'CLIENT_VERS_PARTENAIRE')
                    <label class="form-label">État de l'objet / matériel</label>
                    <select name="note_objet" class="form-select mb-3" required>
                        <option value="">Choisir une note</option>
                        @for($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}" @selected(old('note_objet') == $i)>{{ $i }} / 5</option>
                        @endfor
                    </select>
                @endif

                <label class="form-label">
                    Sympathie {{ $type === 'CLIENT_VERS_PARTENAIRE' ? 'du propriétaire' : 'du client' }}
                </label>
                <select name="note_sympathie" class="form-select mb-3" required>
                    <option value="">Choisir une note</option>
                    @for($i = 5; $i >= 1; $i--)
                        <option value="{{ $i }}" @selected(old('note_sympathie') == $i)>{{ $i }} / 5</option>
                    @endfor
                </select>

                <label class="form-label" for="commentaire">Commentaire</label>
                <div class="small text-muted mb-2">
                    Cliquez sur une proposition pour l'ajouter, puis complétez si vous voulez.
                </div>
                <div class="d-flex flex-wrap gap-2 mb-2">
                    @foreach($suggestions as $s)
                        <button type="button" class="btn btn-outline-secondary btn-sm suggestion"
                            data-texte="{{ $s }}" aria-pressed="false">{{ $s }}</button>
                    @endforeach
                </div>
                <textarea id="commentaire" name="commentaire" rows="4" maxlength="1000"
                    class="form-control mb-3">{{ old('commentaire') }}</textarea>

                <button class="btn btn-warning">Publier mon avis</button>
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
