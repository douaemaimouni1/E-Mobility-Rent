<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TestFonctionnelSeeder extends Seeder
{
    // Chemin des photos : à adapter si DemoAnnoncesSeeder utilise un autre format
    const SOURCE = 'images/demo/vehicules/'; // dossier public d'origine
    public function run(): void
    {
        $client     = DB::table('utilisateur')->where('email', 'testtp0web2@gmail.com')->value('id_utilisateur');
        $partenaire = DB::table('utilisateur')->where('email', 'ahlamemailclaude@gmail.com')->value('id_utilisateur');

        if (!$client || !$partenaire) {
            $this->command->error('Client ou partenaire introuvable (vérifiez les emails).');
            return;
        }

        // Le client doit pouvoir se connecter
        DB::table('utilisateur')->where('id_utilisateur', $client)
            ->update(['compte_actif' => 1, 'ville' => 'Casablanca']);

        // Repartir de zéro (les comptes et catégories sont conservés)
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        foreach (['code_2fa', 'notification', 'avis', 'reservation', 'premium',
                  'photo', 'vehicule', 'equipement', 'annonce', 'objet'] as $t) {
            DB::table($t)->truncate();
        }
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $now = now();

        // ---------- Annonces ----------
        $creer = function (array $a) use ($partenaire, $now): int {
            $idObjet = DB::table('objet')->insertGetId([
                'id_proprietaire' => $partenaire,
                'id_categorie'    => $a['cat'],
                'nom'             => $a['nom'],
                'description'     => $a['nom'] . ' en très bon état, idéal pour vos déplacements.',
                'marque'          => $a['marque'],
                'etat'            => 'Très bon état',
                'type_objet'      => $a['type'],
            ]);

            if ($a['type'] === 'VEHICULE') {
                DB::table('vehicule')->insert([
                    'id_objet' => $idObjet, 'autonomie_km' => 45, 'vitesse_max_kmh' => 25,
                    'poids_kg' => 14.2, 'puissance_w' => 350,
                ]);
            } else {
                DB::table('equipement')->insert([
                    'id_objet' => $idObjet, 'type_equipement' => $a['nom'], 'taille' => 'M',
                    'caracteristiques' => 'Certifié, bon état',
                ]);
            }

           if (!empty($a['photo'])) {
    $source = public_path(self::SOURCE . $a['photo']);
    if (file_exists($source)) {
        $destination = 'annonces/demo/' . $idObjet . '/' . basename($source);
        Storage::disk('public')->put($destination, file_get_contents($source));
        DB::table('photo')->insert([
            'id_objet' => $idObjet, 'chemin_photo' => $destination, 'est_principale' => 1,
        ]);
    }
}

            return DB::table('annonce')->insertGetId([
                'id_objet'                 => $idObjet,
                'titre'                    => $a['nom'],
                'prix_jour'                => $a['prix'],
                'ville'                    => $a['ville'],
                'adresse_retrait'          => 'Centre-ville, ' . $a['ville'],
                'date_debut_disponibilite' => $now->copy()->subMonth()->toDateString(),
                'date_fin_disponibilite'   => $now->copy()->addMonths(3)->toDateString(),
                'livraison_possible'       => $a['livraison'] ?? 1,
                'prix_livraison'           => 30,
                'statut'                   => $a['statut'] ?? 'ACTIVE',
                'date_publication'         => $now->copy()->subDays($a['age'] ?? 20),
            ]);
        };

        $xiaomi   = $creer(['nom' => 'Xiaomi Pro 2',       'cat' => 1, 'type' => 'VEHICULE',   'marque' => 'Xiaomi',   'ville' => 'Casablanca', 'prix' => 150, 'photo' => 'trottinette-xiaomi.jpg',   'age' => 15]);
        $dualtron = $creer(['nom' => 'Dualtron Mini',      'cat' => 1, 'type' => 'VEHICULE',   'marque' => 'Dualtron', 'ville' => 'Rabat',      'prix' => 200, 'photo' => 'trottinette-dualtron.jpg', 'age' => 14]);
        $vae      = $creer(['nom' => 'Vélo VAE Decathlon', 'cat' => 2, 'type' => 'VEHICULE',   'marque' => 'Decathlon','ville' => 'Marrakech',  'prix' => 120, 'photo' => 'velo-decathlon.jpg',       'age' => 13]);
        $niu      = $creer(['nom' => 'NIU N-Series',       'cat' => 3, 'type' => 'VEHICULE',   'marque' => 'NIU',      'ville' => 'Rabat',      'prix' => 250, 'photo' => 'scooter-niu.jpg',          'age' => 10]);
        $ninebot  = $creer(['nom' => 'Ninebot Max G30',    'cat' => 1, 'type' => 'VEHICULE',   'marque' => 'Ninebot',  'ville' => 'Casablanca', 'prix' => 130, 'photo' => 'ninebot-g30.jpg',          'age' => 8]);
        $pliant   = $creer(['nom' => 'Vélo pliant e-Bike', 'cat' => 2, 'type' => 'VEHICULE',   'marque' => 'Btwin',    'ville' => 'Tanger',     'prix' => 100, 'photo' => 'velo-pliant.jpg',          'age' => 5]);
        $casque   = $creer(['nom' => 'Casque intégral',    'cat' => 4, 'type' => 'EQUIPEMENT', 'marque' => 'Scorpion', 'ville' => 'Casablanca', 'prix' => 30,  'photo' => '', 'livraison' => 0, 'age' => 3]);
        $gants    = $creer(['nom' => 'Gants de protection','cat' => 5, 'type' => 'EQUIPEMENT', 'marque' => 'Dainese',  'ville' => 'Rabat',      'prix' => 15,  'photo' => '', 'livraison' => 0, 'age' => 2]);
        $segway   = $creer(['nom' => 'Segway ES2 (archivée)', 'cat' => 1, 'type' => 'VEHICULE','marque' => 'Segway',  'ville' => 'Marrakech',  'prix' => 110, 'photo' => 'segway-es2.jpg', 'statut' => 'ARCHIVEE', 'age' => 30]);

        // ---------- Premium ----------
        $premium = function (int $annonce, int $duree, string $statut, $debut, $fin) {
            DB::table('premium')->insert([
                'id_annonce' => $annonce, 'duree_jours' => $duree, 'montant' => $duree * 5,
                'date_debut' => $debut, 'date_fin' => $fin, 'statut' => $statut,
            ]);
        };
        $premium($xiaomi,   30, 'ACTIVE', $now->copy()->subDays(2),  $now->copy()->addDays(28)); // premium 1 mois
        $premium($dualtron, 15, 'ACTIVE', $now->copy()->subDays(1),  $now->copy()->addDays(14)); // premium 15 jours
        $premium($vae,       7, 'ACTIVE', $now->copy()->subDays(1),  $now->copy()->addDays(6));  // premium 7 jours
        $premium($ninebot,   7, 'ACTIVE', $now->copy()->subDays(8),  $now->copy()->subDay());    // EXPIRÉ : doit être désactivé par la commande

        // ---------- Réservations ----------
        $resa = function (int $annonce, int $debutJ, int $finJ, string $statut, string $mode = 'RETRAIT', int $creeIlYaJours = 1)
            use ($client, $now): int {
            $prix  = (float) DB::table('annonce')->where('id_annonce', $annonce)->value('prix_jour');
            $jours = max(1, $finJ - $debutJ);
            $liv   = $mode === 'LIVRAISON' ? 30 : 0;
            return DB::table('reservation')->insertGetId([
                'id_client'         => $client,
                'id_annonce'        => $annonce,
                'date_debut'        => $now->copy()->addDays($debutJ)->toDateString(),
                'date_fin'          => $now->copy()->addDays($finJ)->toDateString(),
                'montant_location'  => $prix * $jours,
                'frais_livraison'   => $liv,
                'montant_total'     => $prix * $jours + $liv,
                'mode_recuperation' => $mode,
                'adresse_livraison' => $mode === 'LIVRAISON' ? '12 rue des Fleurs, Casablanca' : null,
                'statut'            => $statut,
                'date_reservation'  => $now->copy()->subDays($creeIlYaJours),
            ]);
        };

        $r1 = $resa($xiaomi,   -25, -22, 'TERMINEE',   'RETRAIT',   28);  // avis des 2 côtés, visibles
        $r2 = $resa($xiaomi,   -12, -10, 'TERMINEE',   'RETRAIT',   15);  // avis client seul, fin > 7 jours : à publier
        $r3 = $resa($dualtron,  -4,  -2, 'TERMINEE',   'LIVRAISON',  7);  // aucun avis : formulaires + relances
        $r4 = $resa($dualtron,   5,   7, 'EN_ATTENTE', 'RETRAIT',    1);  // à accepter ou refuser
        $r5 = $resa($vae,        3,   5, 'CONFIRMEE',  'LIVRAISON',  2);  // confirmée, annulation possible
        $r6 = $resa($vae,       10,  12, 'EN_ATTENTE', 'RETRAIT',    5);  // ancienne demande : expiration auto
        $r7 = $resa($niu,       -1,   2, 'EN_COURS',   'RETRAIT',    4);  // location en cours
        $r8 = $resa($niu,       15,  17, 'REFUSEE',    'RETRAIT',    6);
        $r9 = $resa($ninebot,    8,  10, 'ANNULEE',    'RETRAIT',    3);

        // ---------- Avis ----------
        $avis = function (int $resa, int $auteur, string $type, ?int $noteObjet, int $noteSymp, string $com, bool $visible, int $jours) use ($now) {
            DB::table('avis')->insert([
                'id_reservation'  => $resa, 'id_auteur' => $auteur, 'type_evaluation' => $type,
                'note_objet'      => $noteObjet, 'note_sympathie' => $noteSymp, 'commentaire' => $com,
                'date_evaluation' => $now->copy()->subDays($jours), 'est_visible' => $visible ? 1 : 0,
            ]);
        };
        $avis($r1, $client,     'CLIENT_VERS_PARTENAIRE', 5, 5, 'Trottinette impeccable, propriétaire très sympathique.', true, 21);
        $avis($r1, $partenaire, 'PARTENAIRE_VERS_CLIENT', null, 4, 'Client sérieux, matériel rendu propre.',               true, 21);
        $avis($r2, $client,     'CLIENT_VERS_PARTENAIRE', 4, 5, 'Bon état, remise ponctuelle.',                            false, 9);

        // ---------- Notifications ----------
        $notif = function (int $user, ?int $annonce, ?int $resa, string $titre, string $contenu, string $type, bool $lue) use ($now) {
            DB::table('notification')->insert([
                'id_utilisateur' => $user, 'id_annonce' => $annonce, 'id_reservation' => $resa,
                'titre' => $titre, 'contenu' => $contenu, 'type_notification' => $type,
                'est_lue' => $lue ? 1 : 0, 'date_creation' => $now->copy()->subHours(rand(1, 48)),
            ]);
        };
        $notif($partenaire, $dualtron, $r4, 'Nouvelle demande de réservation', 'Un client souhaite réserver Dualtron Mini.', 'RESERVATION', false);
        $notif($partenaire, $vae,      $r6, 'Demande en attente',               'Une demande attend votre réponse.',            'RESERVATION', false);
        $notif($partenaire, $dualtron, $r3, 'Évaluation à compléter',           'Notez votre client pour la location terminée.', 'EVALUATION', false);
        $notif($client,     $vae,      $r5, 'Réservation confirmée',            'Votre réservation du Vélo VAE est confirmée.', 'RESERVATION', false);
        $notif($client,     $dualtron, $r3, 'Évaluation à compléter',           'Notez l\'objet et le propriétaire.',           'EVALUATION', false);
        $notif($client,     $niu,      $r8, 'Réservation refusée',              'Votre demande pour NIU N-Series a été refusée.', 'RESERVATION', true);
        $notif($client,     $pliant,   null, 'Nouvelle annonce',                'Le Vélo pliant e-Bike vient d\'être publié.',   'ANNONCE', true);

        $this->command->info('Données de test créées.');
    }
}