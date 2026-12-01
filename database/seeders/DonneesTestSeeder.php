<?php

namespace Database\Seeders;

use App\Models\Vehicule;
use App\Models\Annonce;
use App\Models\Objet;
use App\Models\Photo;
use App\Models\Premium;
use App\Models\Utilisateur;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DonneesTestSeeder extends Seeder
{
    public function run(): void
    {
        $mdp = Hash::make('password123');

        // Utilisateurs de test
        Utilisateur::firstOrCreate(['email' => 'admin@emobility.ma'], [
            'nom' => 'Admin', 'prenom' => 'Super', 'mot_de_passe' => $mdp,
            'ville' => 'Casablanca', 'role' => 'ADMIN',
        ]);

        $p1 = Utilisateur::firstOrCreate(['email' => 'partenaire1@emobility.ma'], [
            'nom' => 'Alami', 'prenom' => 'Youssef', 'mot_de_passe' => $mdp,
            'telephone' => '0600000001', 'ville' => 'Casablanca', 'role' => 'PARTENAIRE',
        ]);
        $p2 = Utilisateur::firstOrCreate(['email' => 'partenaire2@emobility.ma'], [
            'nom' => 'Benani', 'prenom' => 'Salma', 'mot_de_passe' => $mdp,
            'telephone' => '0600000002', 'ville' => 'Rabat', 'role' => 'PARTENAIRE',
        ]);

        Utilisateur::firstOrCreate(['email' => 'client1@emobility.ma'], [
            'nom' => 'Idrissi', 'prenom' => 'Omar', 'mot_de_passe' => $mdp,
            'telephone' => '0600000003', 'ville' => 'Marrakech', 'role' => 'CLIENT',
        ]);
        Utilisateur::firstOrCreate(['email' => 'client2@emobility.ma'], [
            'nom' => 'Tazi', 'prenom' => 'Lina', 'mot_de_passe' => $mdp,
            'telephone' => '0600000004', 'ville' => 'Tanger', 'role' => 'CLIENT',
        ]);

        // Objets : [propriétaire, catégorie, nom, marque, ville, prix, premium ?]
        $objets = [
            [$p1, 1, 'Xiaomi Pro 2',      'Xiaomi',   'Casablanca', 150, true],
            [$p2, 1, 'Dualtron Mini',     'Dualtron', 'Rabat',      200, true],
            [$p1, 2, 'Vélo VAE Decathlon','Decathlon','Marrakech',  120, true],
            [$p2, 3, 'NIU N-Series',      'NIU',      'Rabat',      250, false],
            [$p1, 1, 'Ninebot Max G30',   'Ninebot',  'Casablanca', 130, false],
            [$p2, 2, 'Vélo pliant e-Bike','Btwin',    'Tanger',     100, false],
            [$p1, 3, 'Segway ES2',        'Segway',   'Marrakech',  110, false],
        ];

        foreach ($objets as [$proprio, $cat, $nom, $marque, $ville, $prix, $premium]) {
            if (Annonce::where('titre', $nom)->exists()) {
                continue; // évite les doublons si on relance le seeder
            }

            $objet = Objet::create([
                'id_proprietaire' => $proprio->id_utilisateur,
                'id_categorie'    => $cat,
                'nom'             => $nom,
                'description'     => "$nom en très bon état, idéal pour vos déplacements en ville.",
                'marque'          => $marque,
                'etat'            => 'Très bon état',
                'type_objet'      => 'VEHICULE',
            ]);

            Vehicule::create([
                 'id_objet'        => $objet->id_objet,
                 'autonomie_km'    => 45,
                 'vitesse_max_kmh' => 25,
                 'poids_kg'        => 14.2,
                 'puissance_w'     => 350,
                ]);
                
            Annonce::create([
                'id_objet'                 => $objet->id_objet,
                'titre'                    => $nom,
                'prix_jour'                => $prix,
                'ville'                    => $ville,
                'adresse_retrait'          => 'Centre-ville, ' . $ville,
                'date_debut_disponibilite' => now()->toDateString(),
                'date_fin_disponibilite'   => now()->addMonths(3)->toDateString(),
                'livraison_possible'       => true,
                'prix_livraison'           => 30,
                'statut'                   => 'ACTIVE',
            ]);

            // Pas de vraie image pour l'instant : la carte affiche "[ Photo ]"

            if ($premium) {
                Premium::create([
                    'id_annonce'  => Annonce::where('titre', $nom)->value('id_annonce'),
                    'duree_jours' => 30,
                    'montant'     => 100,
                    'date_debut'  => now(),
                    'date_fin'    => now()->addDays(30),
                    'statut'      => 'ACTIVE',
                ]);
            }
        }
    }
}