<x-mail::message>
    # Réservation confirmée

    Bonne nouvelle ! Votre demande n°{{ $reservation->id_reservation }} pour **{{ $reservation->annonce->titre }}** a
    été acceptée.

    **Période :** du {{ $reservation->date_debut }} au {{ $reservation->date_fin }}

    **Montant total :** {{ $reservation->montant_total }} MAD

    **Mode de récupération :** {{ $reservation->mode_recuperation }}
    @if($reservation->mode_recuperation === 'LIVRAISON')

        **Adresse de livraison :** {{ $reservation->adresse_livraison }}
    @else

        **Adresse de retrait :** {{ $reservation->annonce->adresse_retrait ?? $reservation->annonce->ville }}
    @endif

    ## Votre partenaire

    - **Nom :** {{ $reservation->annonce->objet->proprietaire->prenom }}
    {{ $reservation->annonce->objet->proprietaire->nom }}
    - **Téléphone :** {{ $reservation->annonce->objet->proprietaire->telephone ?? 'Non renseigné' }}

    Merci d'utiliser E-Mobility Rent.
</x-mail::message>