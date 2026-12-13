<?php

return [

    'trottinette' => [
        'client' => [
            'Batterie bien chargée', 'Freins efficaces', 'Trottinette stable et facile à conduire',
            'Autonomie insuffisante', 'Pneus ou freins à vérifier',
        ],
        'partenaire' => [
            'Trottinette rendue en bon état', 'Chargeur bien restitué',
            'Trottinette rendue avec des rayures', 'Batterie rendue presque vide',
        ],
    ],

    'velo' => [
        'client' => [
            'Assistance électrique fluide', 'Selle confortable', 'Vélo propre et bien réglé',
            'Batterie faible', 'Freins ou vitesses à régler',
        ],
        'partenaire' => [
            'Vélo rendu propre', 'Batterie et antivol bien restitués',
            'Vélo rendu sale', 'Pneu ou chaîne endommagé',
        ],
    ],

    'scooter' => [
        'client' => [
            'Scooter puissant et confortable', 'Bonne autonomie', 'Documents et casque fournis',
            'Autonomie insuffisante', 'Entretien à prévoir',
        ],
        'partenaire' => [
            'Scooter rendu sans dommage', 'Conduite soigneuse',
            'Scooter rendu avec des rayures', 'Batterie rendue presque vide',
        ],
    ],

    'skateboard' => [
        'client' => [
            'Télécommande réactive', 'Planche stable', 'Batterie bien chargée',
            'Télécommande capricieuse', 'Roues usées',
        ],
        'partenaire' => [
            'Planche et télécommande rendues en bon état', 'Chargeur bien restitué',
            'Planche abîmée', 'Accessoire manquant',
        ],
    ],

    'casque' => [
        'client' => [
            'Casque propre', 'Bonne taille et confortable', 'Attaches solides',
            'Casque sale', 'Taille non conforme',
        ],
        'partenaire' => [
            'Casque rendu propre', 'Casque intact',
            'Casque rayé ou fissuré', 'Casque rendu sale',
        ],
    ],

    'gants' => [
        'client' => [
            'Gants propres', 'Bonne protection', 'Taille adaptée',
            'Gants usés', 'Taille non conforme',
        ],
        'partenaire' => [
            'Gants rendus propres', 'Gants intacts',
            'Gants déchirés', 'Un gant manquant',
        ],
    ],

    'defaut' => [
        'client' => [
            'Conforme à l\'annonce', 'En très bon état', 'Facile à utiliser',
            'Différent de la description', 'En mauvais état',
        ],
        'partenaire' => [
            'Matériel rendu en bon état', 'Matériel complet',
            'Matériel abîmé', 'Accessoire manquant',
        ],
    ],

    'commun' => [
        'client' => ['Propriétaire ponctuel', 'Bonne communication', 'Retard à la remise'],
        'partenaire' => ['Client ponctuel', 'Client agréable et respectueux', 'Retard au retour'],
    ],
];
