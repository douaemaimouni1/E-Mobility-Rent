@php
    $photo = $annonce->objet->photos->firstWhere('est_principale', true) ?? $annonce->objet->photos->first();
@endphp

{{-- TODO : le lien mènera à la fiche objet --}}
<a href="{{ route('annonces.show', $annonce->id_annonce) }}" class="em-ad">
    <div class="em-photo">
        @if($photo)
            <img src="{{ asset('storage/' . $photo->chemin_photo) }}" alt="{{ $annonce->titre }}">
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
            @if($annonce->note_moyenne) ★ {{ number_format($annonce->note_moyenne, 1) }} @else ★ - @endif
        </span>
    </div>
</a>