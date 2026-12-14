@php
    $objet = $annonce->objet;
    $photo = $objet?->photos?->firstWhere('est_principale', true) ?? $objet?->photos?->first();
    $chemin = $photo?->chemin_photo ? ltrim($photo->chemin_photo, '/') : null;
    $url = $chemin
        ? asset(\Illuminate\Support\Str::startsWith($chemin, ['images/', 'storage/']) ? $chemin : 'storage/' . $chemin)
        : null;
@endphp
<div class="mr-photo">
    @if($url)
        <img src="{{ $url }}" alt="{{ $annonce->titre }}" loading="lazy">
    @else
        Pas de photo
    @endif
</div>
