@php

    $objet = $annonce->objet;

    $photo = $objet?->photos
            ?->firstWhere('est_principale', true)
        ?? $objet?->photos?->first();

    $url = null;

    if ($photo && $photo->chemin_photo) {

        $chemin = $photo->chemin_photo;

        // Images Cloudinary
        if (
            \Illuminate\Support\Str::startsWith(
                $chemin,
                ['http://', 'https://']
            )
        ) {

            $url = $chemin;

        } else {

            // Images locales
            $chemin = ltrim($chemin, '/');

            if (
                \Illuminate\Support\Str::startsWith(
                    $chemin,
                    ['images/', 'storage/']
                )
            ) {

                $url = asset($chemin);

            } else {

                $url = asset('storage/' . $chemin);

            }
        }
    }

@endphp

<div class="mr-photo">

    @if($url)

        <img src="{{ $url }}" alt="{{ $annonce->titre }}" loading="lazy"
            onerror="this.hidden=true;this.nextElementSibling.hidden=false;">

        <span hidden>Pas de photo</span>

    @else

        Pas de photo

    @endif

</div>