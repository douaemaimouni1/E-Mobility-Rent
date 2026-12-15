@php

    $objet = $annonce->objet;

    $photo = $objet?->photos
            ?->firstWhere('est_principale', true)
        ?? $objet?->photos?->first();

    $photoUrl = null;

    if ($photo && $photo->chemin_photo) {

        $chemin = $photo->chemin_photo;

        // Images Cloudinary
        if (
            \Illuminate\Support\Str::startsWith(
                $chemin,
                ['http://', 'https://']
            )
        ) {

            $photoUrl = $chemin;

        } else {

            // Images locales
            $chemin = ltrim($chemin, '/');

            if (
                \Illuminate\Support\Str::startsWith(
                    $chemin,
                    ['images/', 'storage/']
                )
            ) {

                $photoUrl = asset($chemin);

            } else {

                $photoUrl = asset('storage/' . $chemin);

            }
        }
    }

@endphp

<article class="em-vehicle-card">

    <a href="{{ route('annonces.show', $annonce->id_annonce) }}" class="em-vehicle-link">

        <div class="em-vehicle-photo">

            @if($photoUrl)

                <img src="{{ $photoUrl }}" alt="{{ $annonce->titre }}" loading="lazy"
                    onerror="this.hidden=true;this.nextElementSibling.hidden=false;">

                <span hidden>Photo indisponible</span>

            @else

                <span>Photo indisponible</span>

            @endif

        </div>

        <div class="em-vehicle-info">

            @if($premium ?? false)

                <span class="em-vehicle-premium">
                    ★ PREMIUM
                </span>

            @endif

            <h3 class="em-vehicle-title">
                {{ $annonce->titre }}
            </h3>

            <div class="em-vehicle-city">
                📍 {{ $annonce->ville }}
            </div>

            <div class="ui-muted">
                {{ $objet?->categorie?->nom ?? '' }}
            </div>

            @if($annonce->livraison_possible)

                <small class="ui-status ui-status-success">
                    Livraison possible
                </small>

            @endif

            <div class="em-vehicle-bottom">

                <strong>
                    {{ number_format(
    $annonce->prix_jour,
    2,
    ',',
    ' '
) }}
                    MAD/jour
                </strong>

                <span class="em-vehicle-rating">
                    ★ {{ isset($annonce->note_moyenne)
    ? number_format($annonce->note_moyenne, 1)
    : '—' }}
                </span>

            </div>

            <span class="ui-btn ui-btn-primary ui-btn-block">
                Voir les détails
            </span>

        </div>

    </a>

    @auth

        @if(
                auth()->user()->role === 'PARTENAIRE'
                && $objet
                && auth()->user()->id_utilisateur
                == $objet->id_proprietaire
            )

            <div class="em-ad-actions">

                <a href="{{ route(
                    'partenaire.annonces.edit',
                    $annonce->id_annonce
                ) }}" class="ui-btn ui-btn-primary">
                    Modifier
                </a>

                @if($annonce->statut === 'ACTIVE')

                    <form action="{{ route(
                            'partenaire.annonces.archiver',
                            $annonce->id_annonce
                        ) }}" method="POST" onsubmit="return confirm('Archiver cette annonce ?');">

                        @csrf

                        <button type="submit" class="em-btn ui-btn-danger">
                            Archiver
                        </button>

                    </form>

                @endif

            </div>

        @endif

    @endauth

</article>