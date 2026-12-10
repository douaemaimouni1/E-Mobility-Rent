
@php
    $photo = $annonce->objet->photos->firstWhere('est_principale', true)
        ?? $annonce->objet->photos->first();
@endphp

<div class="em-ad-wrapper">

    <a href="{{ route('annonces.show', $annonce->id_annonce) }}" class="em-ad">

        <div class="em-photo">
            @if($photo)
                <img src="{{ asset('storage/' . $photo->chemin_photo) }}"
                     alt="{{ $annonce->titre }}">
            @else
                [ Photo ]
            @endif
        </div>

        @if($premium)
            <span class="em-badge">PREMIUM</span>
        @endif

        <div class="em-ad-name">{{ $annonce->titre }}</div>
        <div class="em-ad-city">{{ $annonce->ville }}</div>

        <div class="em-ad-bottom">
            <span>{{ number_format($annonce->prix_jour, 0, ',', ' ') }} MAD/jour</span>

            <span class="em-star">
                @if($annonce->note_moyenne)
                    ★ {{ number_format($annonce->note_moyenne, 1) }}
                @else
                    ★ -
                @endif
            </span>
        </div>

    </a>
@if(auth()->check()
    && auth()->user()->role === 'PARTENAIRE'
    && auth()->user()->id_utilisateur == $annonce->objet->id_proprietaire)

    <div class="em-ad-actions">

        <a href="{{ route('partenaire.annonces.edit', $annonce->id_annonce) }}"
           class="em-btn em-btn-yellow em-edit-btn">
            Modifier
        </a>

        <form action="{{ route('partenaire.annonces.archiver', $annonce->id_annonce) }}"
              method="POST"
              onsubmit="return confirm('Voulez-vous vraiment archiver cette annonce ?');">
            @csrf

            <button type="submit" class="em-btn em-btn-yellow">
                Archiver
            </button>
        </form>

    </div>

@endif

</div>
