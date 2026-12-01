<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DemoRechercheSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            // 1. UTILISATEURS DE DEMONSTRATION

            $utilisateurs = [
                [
                    'nom' => 'Partenaire',
                    'prenom' => 'Demo',
                    'email' => 'partenaire.demo@emobility.invalid',
                    'role' => 'PARTENAIRE',
                ],
                [
                    'nom' => 'Client',
                    'prenom' => 'Demo',
                    'email' => 'client.demo@emobility.invalid',
                    'role' => 'CLIENT',
                ],
            ];

            foreach ($utilisateurs as $utilisateur) {
                DB::table('utilisateur')->updateOrInsert(
                    ['email' => $utilisateur['email']],
                    [
                        'nom' => $utilisateur['nom'],
                        'prenom' => $utilisateur['prenom'],
                        'mot_de_passe' => Hash::make('Demo12345!'),
                        'ville' => 'Tétouan',
                        'role' => $utilisateur['role'],
                        'compte_actif' => false,
                    ]
                );
            }

            $partenaireId = DB::table('utilisateur')
                ->where('email', 'partenaire.demo@emobility.invalid')
                ->value('id_utilisateur');

            $clientId = DB::table('utilisateur')
                ->where('email', 'client.demo@emobility.invalid')
                ->value('id_utilisateur');


            // 2. VEHICULES ET EQUIPEMENTS

            $offres = [
                [
                    'nom' => 'Scooter NIU NQi DEMO',
                    'categorie' => 'Scooter électrique',
                    'ville' => 'Tétouan',
                    'prix' => 80,
                    'type' => 'VEHICULE',
                    'autonomie' => 65,
                ],
                [
                    'nom' => 'Trottinette Xiaomi Pro 2 DEMO',
                    'categorie' => 'Trottinette électrique',
                    'ville' => 'Tétouan',
                    'prix' => 55,
                    'type' => 'VEHICULE',
                    'autonomie' => 45,
                ],
                [
                    'nom' => 'Vélo Riverside électrique DEMO',
                    'categorie' => 'Vélo électrique',
                    'ville' => 'Tanger',
                    'prix' => 95,
                    'type' => 'VEHICULE',
                    'autonomie' => 80,
                ],
                [
                    'nom' => 'Scooter Super Soco DEMO',
                    'categorie' => 'Scooter électrique',
                    'ville' => 'Casablanca',
                    'prix' => 150,
                    'type' => 'VEHICULE',
                    'autonomie' => 75,
                ],
                [
                    'nom' => 'Casque de protection DEMO',
                    'categorie' => 'Casque',
                    'ville' => 'Tétouan',
                    'prix' => 15,
                    'type' => 'EQUIPEMENT',
                    'autonomie' => null,
                ],
            ];

            $annonceScooterId = null;

            foreach ($offres as $offre) {

                // Retrouver la catégorie

                $categorieId = DB::table('categorie')
                    ->where('nom', $offre['categorie'])
                    ->value('id_categorie');

                if (!$categorieId) {
                    throw new \RuntimeException(
                        'Catégorie manquante : ' . $offre['categorie']
                    );
                }

                // Ne pas recréer un objet de démonstration existant

                $objetId = DB::table('objet')
                    ->where('id_proprietaire', $partenaireId)
                    ->where('nom', $offre['nom'])
                    ->value('id_objet');

                if (!$objetId) {

                    $objetId = DB::table('objet')->insertGetId([
                        'id_proprietaire' => $partenaireId,
                        'id_categorie' => $categorieId,
                        'nom' => $offre['nom'],
                        'description' => 'Objet de démonstration pour E-Mobility Rent.',
                        'etat' => 'Très bon état',
                        'type_objet' => $offre['type'],
                    ]);
                }

                // Renseigner le véhicule ou l'équipement

                if ($offre['type'] === 'VEHICULE') {

                    DB::table('vehicule')->updateOrInsert(
                        ['id_objet' => $objetId],
                        [
                            'autonomie_km' => $offre['autonomie'],
                            'vitesse_max_kmh' => 25,
                        ]
                    );

                } else {

                    DB::table('equipement')->updateOrInsert(
                        ['id_objet' => $objetId],
                        [
                            'type_equipement' => 'Casque',
                            'caracteristiques' => 'Équipement de protection.',
                        ]
                    );
                }

                // Créer ou actualiser l'annonce

                DB::table('annonce')->updateOrInsert(
                    ['id_objet' => $objetId],
                    [
                        'titre' => $offre['nom'],
                        'prix_jour' => $offre['prix'],
                        'ville' => $offre['ville'],
                        'adresse_retrait' => 'Centre-ville',
                        'date_debut_disponibilite' => now()->toDateString(),
                        'date_fin_disponibilite' => now()->addMonths(3)->toDateString(),
                        'livraison_possible' => true,
                        'prix_livraison' => 20,
                        'statut' => 'ACTIVE',
                    ]
                );

                if ($offre['nom'] === 'Scooter NIU NQi DEMO') {
                    $annonceScooterId = DB::table('annonce')
                        ->where('id_objet', $objetId)
                        ->value('id_annonce');
                }
            }


            // 3. RESERVATION DE DEMONSTRATION

            $reservationId = DB::table('reservation')
                ->where('id_client', $clientId)
                ->where('id_annonce', $annonceScooterId)
                ->where('date_debut', '2026-10-15')
                ->value('id_reservation');

            if (!$reservationId) {

                $reservationId = DB::table('reservation')->insertGetId([
                    'id_client' => $clientId,
                    'id_annonce' => $annonceScooterId,
                    'date_debut' => '2026-10-15',
                    'date_fin' => '2026-10-16',
                    'montant_location' => 80,
                    'frais_livraison' => 0,
                    'montant_total' => 80,
                    'mode_recuperation' => 'RETRAIT',
                    'statut' => 'TERMINEE',
                ]);
            }


            // 4. AVIS DE DEMONSTRATION

            DB::table('avis')->updateOrInsert(
                [
                    'id_reservation' => $reservationId,
                    'type_evaluation' => 'CLIENT_VERS_PARTENAIRE',
                ],
                [
                    'id_auteur' => $clientId,
                    'note_objet' => 5,
                    'note_sympathie' => 5,
                    'commentaire' => 'Très bonne expérience de location.',
                    'est_visible' => true,
                ]
            );

        });

        $this->command?->info(
            'Données de démonstration E-Mobility Rent préparées.'
        );
    }
}