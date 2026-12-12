<x-mail::message>
# Réservation confirmée

Vous avez accepté la réservation n°{{ $reservation->id_reservation }} pour **{{ $reservation->annonce->titre }}**.

**Période :** du {{ $reservation->date_debut }} au {{ $reservation->date_fin }}

**Mode de récupération :** {{ $reservation->mode_recuperation }}
@if($reservation->mode_recuperation === 'LIVRAISON')

**Adresse de livraison :** {{ $reservation->adresse_livraison }}
@endif

## Informations du client

- **Nom :** {{ $reservation->client->prenom }} {{ $reservation->client->nom }}
- **Téléphone :** {{ $reservation->client->telephone ?? 'Non renseigné' }}
- **Adresse :** {{ $reservation->client->adresse ?? 'Non renseignée' }}

Merci d'utiliser E-Mobility Rent.
</x-mail::message>