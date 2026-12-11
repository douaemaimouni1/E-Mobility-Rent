@php
    $photo = $annonce->objet?->photos
        ?->firstWhere('est_principale', true)
        ?? $annonce->objet?->photos?->first();

    $photoUrl = null;

    if ($photo && $photo->chemin_photo) {
        $chemin = ltrim($photo->chemin_photo, '/');

        if (\Illuminate\Support\Str::startsWith(
            $chemin,
            ['images/', 'storage/']
        )) {
            $photoUrl = asset($chemin);
        } else {
            $photoUrl = asset('storage/' . $chemin);
        }
    }
@endphp

<div class="em-vehicle-card">

    <a href="{{ route('annonces.show', $annonce->id_annonce) }}"
       class="em-vehicle-link">

        {{-- Photo du véhicule --}}
        <div class="em-vehicle-photo">

            @if($photoUrl)

                <img
                    src="{{ $photoUrl }}"
                    alt="{{ $annonce->titre }}"
                    loading="lazy"
                    onerror="this.hidden=true; this.nextElementSibling.hidden=false;"
                >

                <span hidden>Photo indisponible</span>

            @else

                <span>Photo indisponible</span>

            @endif

        </div>

        {{-- Informations --}}
        <div class="em-vehicle-info">

            @if($premium ?? false)
                <span class="em-vehicle-premium">
                    PREMIUM
                </span>
            @endif

            <h3 class="em-vehicle-title">
                {{ $annonce->titre }}
            </h3>

            <div class="em-vehicle-city">
                {{ $annonce->ville }}
            </div>

            <div class="em-vehicle-bottom">

                <strong>
                    {{ number_format(
                        $annonce->prix_jour, 0, ',', ' '
                    ) }} MAD/jour
                </strong>

                <span class="em-vehicle-rating">
                    ★ {{ $annonce->note_moyenne !== null
                        ? number_format($annonce->note_moyenne, 1)
                        : '-' }}
                </span>

            </div>

        </div>

    </a>

    {{-- Modification réservée au propriétaire --}}
    @if(auth()->check()
        && auth()->user()->role === 'PARTENAIRE'
        && auth()->user()->id_utilisateur
            == $annonce->objet?->id_proprietaire)

        <a href="{{ route(
            'partenaire.annonces.edit',
            $annonce->id_annonce
        ) }}" class="em-btn em-btn-yellow em-vehicle-edit">

            Modifier

        </a>

    @endif

</div>