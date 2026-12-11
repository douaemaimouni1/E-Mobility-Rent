<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DemoAnnoncesSeeder extends Seeder
{
    public function run(): void
    {
        // ==========================================
        // 1. RECHERCHER LE PARTENAIRE DE DEMONSTRATION
        // ==========================================

        $partenaire = DB::table('utilisateur')
            ->where('email', 'partenaire1@emobility.ma')
            ->where('role', 'PARTENAIRE')
            ->first();

        if (!$partenaire) {
            $this->command->error(
                'Partenaire de demonstration introuvable.'
            );

            return;
        }

        // ==========================================
        // 2. PHOTOS DES ANNONCES EXISTANTES
        // ==========================================

        $photosExistantes = [
            'Xiaomi Pro 2' =>
                'vehicules/trottinette-xiaomi.jpg',

            'Dualtron Mini' =>
                'vehicules/trottinette-dualtron.jpg',

            'Vélo VAE Decathlon' =>
                'vehicules/velo-decathlon.jpg',

            'NIU N-Series' =>
                'vehicules/scooter-niu.jpg',

            'Ninebot Max G30' =>
                'vehicules/ninebot-g30.jpg',

            'Vélo pliant e-Bike' =>
                'vehicules/velo-pliant.jpg',

            'Segway ES2' =>
                'vehicules/segway-es2.jpg',
        ];

        foreach ($photosExistantes as $titre => $image) {

            $annonce = DB::table('annonce')
                ->where('titre', $titre)
                ->first();

            if ($annonce) {
                $this->ajouterPhoto(
                    $annonce->id_objet,
                    $image
                );
            } else {
                $this->command->warn(
                    "Annonce introuvable : $titre"
                );
            }
        }

        // ==========================================
        // 3. NOUVEAUX OBJETS DE DEMONSTRATION
        // ==========================================

        $objets = [

            [
                'nom' => 'Trottinette électrique urbaine',
                'categorie' => 'Trottinette électrique',
                'type' => 'VEHICULE',
                'marque' => 'Xiaomi',
                'description' =>
                    'Trottinette électrique idéale pour les trajets urbains.',
                'ville' => 'Tétouan',
                'prix' => 150,
                'livraison' => 30,
                'autonomie' => 45,
                'vitesse' => 25,
                'poids' => 14.2,
                'puissance' => 350,
                'image' =>
                    'vehicules/trottinette-xiaomi.jpg',
            ],

            [
                'nom' => 'Scooter électrique NIU',
                'categorie' => 'Scooter électrique',
                'type' => 'VEHICULE',
                'marque' => 'NIU',
                'description' =>
                    'Scooter électrique confortable pour les déplacements.',
                'ville' => 'Tanger',
                'prix' => 250,
                'livraison' => 50,
                'autonomie' => 70,
                'vitesse' => 45,
                'poids' => 95,
                'puissance' => 1500,
                'image' =>
                    'vehicules/scooter-niu.jpg',
            ],

            [
                'nom' => 'Vélo électrique urbain',
                'categorie' => 'Vélo électrique',
                'type' => 'VEHICULE',
                'marque' => 'Decathlon',
                'description' =>
                    'Vélo électrique adapté aux déplacements quotidiens.',
                'ville' => 'Martil',
                'prix' => 120,
                'livraison' => 25,
                'autonomie' => 60,
                'vitesse' => 25,
                'poids' => 22,
                'puissance' => 250,
                'image' =>
                    'vehicules/velo-urbain.jpg',
            ],

            [
                'nom' => 'Skateboard électrique',
                'categorie' => 'Skateboard électrique',
                'type' => 'VEHICULE',
                'marque' => 'Demo',
                'description' =>
                    'Skateboard électrique compact avec télécommande.',
                'ville' => "M'diq",
                'prix' => 100,
                'livraison' => 20,
                'autonomie' => 25,
                'vitesse' => 30,
                'poids' => 8.5,
                'puissance' => 500,
                'image' =>
                    'vehicules/skate-electrique.jpg',
            ],

            [
                'nom' => 'Casque de protection',
                'categorie' => 'Casque',
                'type' => 'EQUIPEMENT',
                'marque' => 'Demo',
                'description' =>
                    'Casque de protection réglable pour vélo et trottinette.',
                'ville' => 'Tétouan',
                'prix' => 20,
                'livraison' => 10,
                'image' =>
                    'equipements/casque.jpg',
            ],

        ];

        // ==========================================
        // 4. INSERTION DANS LA BASE DE DONNEES
        // ==========================================

        foreach ($objets as $data) {

            $source = public_path(
                'images/demo/' . $data['image']
            );

            if (!is_file($source)) {

                $this->command->warn(
                    "Image introuvable : " . $data['image']
                );

                continue;
            }

            DB::transaction(function () use (
                $data,
                $partenaire
            ) {

                // Rechercher ou créer la catégorie

                $categorie = DB::table('categorie')
                    ->where('nom', $data['categorie'])
                    ->first();

                $idCategorie = $categorie
                    ? $categorie->id_categorie
                    : DB::table('categorie')->insertGetId([
                        'nom' => $data['categorie'],
                        'description' =>
                            'Location de ' . $data['categorie'],
                    ]);

                // Identifier les annonces de démonstration

                $titre = '[Démo] ' . $data['nom']
                    . ' - ' . $data['ville'];

                $existante = DB::table('annonce')
                    ->join(
                        'objet',
                        'annonce.id_objet',
                        '=',
                        'objet.id_objet'
                    )
                    ->where('annonce.titre', $titre)
                    ->where(
                        'objet.id_proprietaire',
                        $partenaire->id_utilisateur
                    )
                    ->select('annonce.*')
                    ->first();

                if ($existante) {

                    $this->ajouterPhoto(
                        $existante->id_objet,
                        $data['image']
                    );

                    $this->command->info(
                        "Annonce déjà présente : $titre"
                    );

                    return;
                }

                // Créer l'objet

                $idObjet = DB::table('objet')
                    ->insertGetId([

                        'id_proprietaire' =>
                            $partenaire->id_utilisateur,

                        'id_categorie' => $idCategorie,

                        'nom' => $data['nom'],

                        'description' => $data['description'],

                        'marque' => $data['marque'],

                        'etat' => 'Très bon état',

                        'type_objet' => $data['type'],

                        'date_creation' => now(),
                    ]);

                // Créer le véhicule ou l'équipement

                if ($data['type'] === 'VEHICULE') {

                    DB::table('vehicule')->insert([

                        'id_objet' => $idObjet,

                        'autonomie_km' =>
                            $data['autonomie'],

                        'vitesse_max_kmh' =>
                            $data['vitesse'],

                        'poids_kg' => $data['poids'],

                        'puissance_w' =>
                            $data['puissance'],
                    ]);

                } else {

                    DB::table('equipement')->insert([

                        'id_objet' => $idObjet,

                        'type_equipement' => 'Casque',

                        'taille' => 'Universelle',

                        'caracteristiques' =>
                            'Casque réglable de démonstration',
                    ]);
                }

                // Créer l'annonce

                DB::table('annonce')->insert([

                    'id_objet' => $idObjet,

                    'titre' => $titre,

                    'prix_jour' => $data['prix'],

                    'ville' => $data['ville'],

                    'adresse_retrait' =>
                        'Centre-ville, ' . $data['ville'],

                    'date_debut_disponibilite' =>
                        now()->toDateString(),

                    'date_fin_disponibilite' =>
                        now()->addMonths(6)->toDateString(),

                    'livraison_possible' => true,

                    'prix_livraison' =>
                        $data['livraison'],

                    'statut' => 'ACTIVE',

                    'date_publication' => now(),
                ]);

                // Associer l'image à l'objet

                if (!$this->ajouterPhoto(
                    $idObjet,
                    $data['image']
                )) {

                    throw new \RuntimeException(
                        "Impossible d'ajouter la photo : $titre"
                    );
                }

                $this->command->info(
                    "Annonce créée : $titre"
                );

            });
        }

        $this->command->info(
            'Enrichissement des annonces terminé.'
        );
    }

    // ==========================================
    // 5. GESTION DES PHOTOS
    // ==========================================

    private function ajouterPhoto(
        int $idObjet,
        string $image
    ): bool {

        // Conserver les photos existantes

        if (DB::table('photo')
            ->where('id_objet', $idObjet)
            ->exists()) {

            return true;
        }

        // Emplacement du fichier original

        $source = public_path(
            'images/demo/' . $image
        );

        if (!is_file($source)) {

            $this->command->warn(
                "Image introuvable : $image"
            );

            return false;
        }

        // Destination dans le stockage Laravel

        $destination = 'annonces/demo/'
            . $idObjet
            . '/'
            . basename($image);

        $contenu = file_get_contents($source);

        if ($contenu === false) {

            return false;
        }

        $copie = Storage::disk('public')
            ->put($destination, $contenu);

        if (!$copie) {

            return false;
        }

        // Enregistrer uniquement le chemin dans MySQL

        DB::table('photo')->insert([

            'id_objet' => $idObjet,

            'chemin_photo' => $destination,

            'est_principale' => true,
        ]);

        $this->command->info(
            "Photo ajoutée : $destination"
        );

        return true;
    }
}