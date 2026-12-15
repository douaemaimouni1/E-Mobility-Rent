<?php

namespace App\Http\Controllers;

use App\Models\Annonce;
use App\Models\Categorie;
use App\Models\Premium;
use App\Models\Reservation;
use App\Models\Utilisateur;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class AnnonceController extends Controller
{
    public const TARIFS_PREMIUM = [
        7  => 50,
        15 => 90,
        30 => 150,
    ];

    public const CATEGORIES_EQUIPEMENT = [
        'Casque',
        'Gants',
        'Autres équipements',
    ];

    public static function typeDeCategorie(string $nom): string
    {
        $nom = mb_strtolower(trim($nom));

        foreach (self::CATEGORIES_EQUIPEMENT as $equipement) {
            if ($nom === mb_strtolower($equipement)) {
                return 'EQUIPEMENT';
            }
        }

        return str_contains($nom, 'équipement') ? 'EQUIPEMENT' : 'VEHICULE';
    }

    private function verifierCategorie($validator, Request $request): void
    {
        $categorie = Categorie::find($request->id_categorie);

        if (
            $categorie &&
            in_array($request->type_objet, ['VEHICULE', 'EQUIPEMENT'], true) &&
            self::typeDeCategorie($categorie->nom) !== $request->type_objet
        ) {
            $validator->errors()->add(
                'id_categorie',
                $request->type_objet === 'VEHICULE'
                    ? 'Cette catégorie est un équipement : choisissez une catégorie de véhicule électrique.'
                    : 'Cette catégorie est un véhicule : choisissez une catégorie d’équipement.'
            );
        }
    }

    public function create()
    {
        $categories = Categorie::orderBy('nom')->get();

        return view('annonces.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'titre' => ['required', 'string', 'max:200'],
            'type_objet' => ['required', Rule::in(['VEHICULE', 'EQUIPEMENT'])],
            'id_categorie' => ['required', 'integer', 'exists:categorie,id_categorie'],
            'nom' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'marque' => ['nullable', 'string', 'max:100'],
            'modele' => ['nullable', 'string', 'max:100'],
            'etat' => ['nullable', 'string', 'max:100'],

            'prix_jour' => ['required', 'numeric', 'min:0'],
            'date_debut_disponibilite' => ['required', 'date', 'after_or_equal:today'],
            'date_fin_disponibilite' => [
                'required',
                'date',
                'after_or_equal:date_debut_disponibilite'
            ],
            'ville' => ['required', 'string', 'max:100'],
            'adresse_retrait' => ['nullable', 'string', 'max:255'],
            'livraison_possible' => ['nullable', 'boolean'],
            'prix_livraison' => ['nullable', 'numeric', 'min:0'],

            'autonomie_km' => ['nullable', 'numeric', 'min:0'],
            'vitesse_max_kmh' => ['nullable', 'numeric', 'min:0'],
            'poids_kg' => ['nullable', 'numeric', 'min:0'],
            'puissance_w' => ['nullable', 'integer', 'min:0'],

            'type_equipement' => ['nullable', 'string', 'max:100'],
            'taille' => ['nullable', 'string', 'max:50'],
            'caracteristiques' => ['nullable', 'string'],

            'photos' => ['required', 'array', 'min:1', 'max:5'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],

            'duree_premium' => ['nullable', Rule::in(array_keys(self::TARIFS_PREMIUM))],
        ], [
            'photos.required' => 'Ajoutez au moins 1 photo.',
            'photos.min' => 'Ajoutez au moins 1 photo.',
            'photos.max' => 'Une annonce ne peut pas contenir plus de 5 photos.',
        ]);

        $validator->after(function ($validator) use ($request) {
            $this->verifierCategorie($validator, $request);

            if ($request->type_objet === 'VEHICULE') {
                if (
                    $request->filled('type_equipement') ||
                    $request->filled('taille') ||
                    $request->filled('caracteristiques')
                ) {
                    $validator->errors()->add(
                        'type_objet',
                        'Les caractéristiques d’équipement ne sont pas valides pour un véhicule.'
                    );
                }
            }

            if ($request->type_objet === 'EQUIPEMENT') {
                if (
                    $request->filled('autonomie_km') ||
                    $request->filled('vitesse_max_kmh') ||
                    $request->filled('poids_kg') ||
                    $request->filled('puissance_w')
                ) {
                    $validator->errors()->add(
                        'type_objet',
                        'Les caractéristiques de véhicule ne sont pas valides pour un équipement.'
                    );
                }
            }
        });

        $validated = $validator->validate();
        $partenaire = $request->user();
        $livraisonPossible = $request->boolean('livraison_possible');

        // Contient les public_id Cloudinary des images envoyées.
        $photosEnregistrees = [];

        try {
            $idAnnonce = DB::transaction(function () use (
                $validated,
                $request,
                $partenaire,
                $livraisonPossible,
                &$photosEnregistrees
            ) {
                $idObjet = DB::table('objet')->insertGetId([
                    'id_proprietaire' => $partenaire->id_utilisateur,
                    'id_categorie' => $validated['id_categorie'],
                    'nom' => $validated['nom'],
                    'description' => $validated['description'] ?? null,
                    'marque' => $validated['marque'] ?? null,
                    'modele' => $validated['modele'] ?? null,
                    'etat' => $validated['etat'] ?? null,
                    'type_objet' => $validated['type_objet'],
                ], 'id_objet');

                if ($validated['type_objet'] === 'VEHICULE') {
                    DB::table('vehicule')->insert([
                        'id_objet' => $idObjet,
                        'autonomie_km' => $validated['autonomie_km'] ?? null,
                        'vitesse_max_kmh' => $validated['vitesse_max_kmh'] ?? null,
                        'poids_kg' => $validated['poids_kg'] ?? null,
                        'puissance_w' => $validated['puissance_w'] ?? null,
                    ]);
                } else {
                    DB::table('equipement')->insert([
                        'id_objet' => $idObjet,
                        'type_equipement' => $validated['type_equipement'] ?? null,
                        'taille' => $validated['taille'] ?? null,
                        'caracteristiques' => $validated['caracteristiques'] ?? null,
                    ]);
                }

                $idAnnonce = DB::table('annonce')->insertGetId([
                    'id_objet' => $idObjet,
                    'titre' => $validated['titre'],
                    'prix_jour' => $validated['prix_jour'],
                    'ville' => $validated['ville'],
                    'adresse_retrait' => $validated['adresse_retrait'] ?? null,
                    'date_debut_disponibilite' => $validated['date_debut_disponibilite'],
                    'date_fin_disponibilite' => $validated['date_fin_disponibilite'],
                    'livraison_possible' => $livraisonPossible,
                    'prix_livraison' => $livraisonPossible
                        ? ($validated['prix_livraison'] ?? 0)
                        : 0,
                    'statut' => 'ACTIVE',
                ], 'id_annonce');

                if (!empty($validated['duree_premium'])) {
                    $duree = (int) $validated['duree_premium'];

                    Premium::create([
                        'id_annonce'  => $idAnnonce,
                        'duree_jours' => $duree,
                        'montant'     => self::TARIFS_PREMIUM[$duree],
                        'date_debut'  => now(),
                        'date_fin'    => now()->addDays($duree),
                        'statut'      => 'ACTIVE',
                    ]);
                }

                // Upload des photos vers Cloudinary.
                if ($request->hasFile('photos')) {
                    foreach ($request->file('photos') as $index => $photo) {
                        $image = $this->uploadPhotoCloudinary($photo);

                        $photosEnregistrees[] = $image['public_id'];

                        DB::table('photo')->insert([
                            'id_objet' => $idObjet,
                            'chemin_photo' => $image['url'],
                            'cloudinary_public_id' => $image['public_id'],
                            'est_principale' => ($index === 0),
                        ]);
                    }
                }

                return $idAnnonce;
            });
        } catch (\Throwable $e) {
            $this->nettoyerPhotosCloudinary($photosEnregistrees);

            throw $e;
        }

        $this->notifierClients(
            (int) $idAnnonce,
            'Nouvelle annonce',
            'Une nouvelle annonce est disponible : « ' . $validated['titre'] . ' » à ' . $validated['ville'] . '.',
            (int) $partenaire->id_utilisateur
        );

        return redirect()
            ->route('annonces.show', ['id' => $idAnnonce])
            ->with(
                'success',
                !empty($validated['duree_premium'])
                    ? 'Votre annonce a été publiée avec succès. Elle est premium pour ' . $validated['duree_premium'] . ' jours.'
                    : 'Votre annonce a été publiée avec succès.'
            );
    }

    public function edit($id)
    {
        $annonce = Annonce::with([
            'objet.photos',
            'objet.categorie',
            'objet.vehicule'
        ])->findOrFail($id);

        if ($annonce->objet->id_proprietaire != auth()->user()->id_utilisateur) {
            abort(403, 'Vous ne pouvez pas modifier cette annonce.');
        }

        $equipement = DB::table('equipement')
            ->where('id_objet', $annonce->objet->id_objet)
            ->first();

        $categories = Categorie::orderBy('nom')->get();

        return view('annonces.edit', compact(
            'annonce',
            'categories',
            'equipement'
        ));
    }

    public function update(Request $request, $id)
    {
        $annonce = Annonce::with('objet.photos')->findOrFail($id);

        if ($annonce->objet->id_proprietaire != auth()->user()->id_utilisateur) {
            abort(403, 'Vous ne pouvez pas modifier cette annonce.');
        }

        $idObjet = $annonce->objet->id_objet;

        if ($request->input('type_objet') !== $annonce->objet->type_objet) {
            abort(422, 'Le type de l’objet ne peut pas être modifié.');
        }

        $validator = Validator::make($request->all(), [
            'titre' => ['required', 'string', 'max:200'],
            'type_objet' => ['required', Rule::in(['VEHICULE', 'EQUIPEMENT'])],
            'id_categorie' => ['required', 'integer', 'exists:categorie,id_categorie'],
            'nom' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'marque' => ['nullable', 'string', 'max:100'],
            'modele' => ['nullable', 'string', 'max:100'],
            'etat' => ['nullable', 'string', 'max:100'],

            'prix_jour' => ['required', 'numeric', 'min:0'],
            'date_debut_disponibilite' => ['required', 'date'],
            'date_fin_disponibilite' => [
                'required',
                'date',
                'after_or_equal:date_debut_disponibilite'
            ],
            'ville' => ['required', 'string', 'max:100'],
            'adresse_retrait' => ['nullable', 'string', 'max:255'],
            'livraison_possible' => ['nullable', 'boolean'],
            'prix_livraison' => ['nullable', 'numeric', 'min:0'],

            'autonomie_km' => ['nullable', 'numeric', 'min:0'],
            'vitesse_max_kmh' => ['nullable', 'numeric', 'min:0'],
            'poids_kg' => ['nullable', 'numeric', 'min:0'],
            'puissance_w' => ['nullable', 'integer', 'min:0'],

            'type_equipement' => ['nullable', 'string', 'max:100'],
            'taille' => ['nullable', 'string', 'max:50'],
            'caracteristiques' => ['nullable', 'string'],

            'photos' => ['nullable', 'array'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],

            'supprimer_photos' => ['nullable', 'array'],
            'supprimer_photos.*' => ['integer', 'exists:photo,id_photo'],
            'photo_principale' => ['nullable', 'integer', 'exists:photo,id_photo'],
        ]);

        $validator->after(function ($validator) use ($request) {
            $this->verifierCategorie($validator, $request);

            if ($request->type_objet === 'VEHICULE') {
                if (
                    $request->filled('type_equipement') ||
                    $request->filled('taille') ||
                    $request->filled('caracteristiques')
                ) {
                    $validator->errors()->add(
                        'type_objet',
                        'Les caractéristiques d’équipement ne sont pas valides pour un véhicule.'
                    );
                }
            }

            if ($request->type_objet === 'EQUIPEMENT') {
                if (
                    $request->filled('autonomie_km') ||
                    $request->filled('vitesse_max_kmh') ||
                    $request->filled('poids_kg') ||
                    $request->filled('puissance_w')
                ) {
                    $validator->errors()->add(
                        'type_objet',
                        'Les caractéristiques de véhicule ne sont pas valides pour un équipement.'
                    );
                }
            }
        });

        $validated = $validator->validate();

        $idsPhotosASupprimer = array_unique(
            $validated['supprimer_photos'] ?? []
        );

        // Récupérer toutes les informations des photos à supprimer.
        $photosASupprimer = DB::table('photo')
            ->where('id_objet', $idObjet)
            ->whereIn('id_photo', $idsPhotosASupprimer)
            ->get()
            ->keyBy('id_photo');

        if ($photosASupprimer->count() !== count($idsPhotosASupprimer)) {
            abort(422, 'Une photo sélectionnée ne correspond pas à cette annonce.');
        }

        $photoPrincipaleId = $validated['photo_principale'] ?? null;

        if ($photoPrincipaleId !== null) {
            $photoPrincipaleValide = DB::table('photo')
                ->where('id_objet', $idObjet)
                ->where('id_photo', $photoPrincipaleId)
                ->exists();

            if (
                !$photoPrincipaleValide ||
                in_array($photoPrincipaleId, $idsPhotosASupprimer)
            ) {
                abort(422, 'La photo principale sélectionnée est invalide.');
            }
        }

        $nombrePhotosRestantes = $annonce->objet->photos->count()
            - count($idsPhotosASupprimer);

        $nombreNouvellesPhotos = count($request->file('photos', []));

        $totalPhotos = $nombrePhotosRestantes + $nombreNouvellesPhotos;

        if ($totalPhotos < 1 || $totalPhotos > 5) {
            return back()
                ->withErrors([
                    'photos' => 'Une annonce doit contenir entre 1 et 5 photos.'
                ])
                ->withInput();
        }

        $livraisonPossible = $request->boolean('livraison_possible');
        $photosEnregistrees = [];

        try {
            DB::transaction(function () use (
                $annonce,
                $idObjet,
                $validated,
                $request,
                $livraisonPossible,
                $idsPhotosASupprimer,
                $photoPrincipaleId,
                &$photosEnregistrees
            ) {
                DB::table('objet')->where('id_objet', $idObjet)->update([
                    'id_categorie' => $validated['id_categorie'],
                    'nom' => $validated['nom'],
                    'description' => $validated['description'] ?? null,
                    'marque' => $validated['marque'] ?? null,
                    'modele' => $validated['modele'] ?? null,
                    'etat' => $validated['etat'] ?? null,
                ]);

                if ($validated['type_objet'] === 'VEHICULE') {
                    DB::table('vehicule')->updateOrInsert(
                        ['id_objet' => $idObjet],
                        [
                            'autonomie_km' => $validated['autonomie_km'] ?? null,
                            'vitesse_max_kmh' => $validated['vitesse_max_kmh'] ?? null,
                            'poids_kg' => $validated['poids_kg'] ?? null,
                            'puissance_w' => $validated['puissance_w'] ?? null,
                        ]
                    );
                } else {
                    DB::table('equipement')->updateOrInsert(
                        ['id_objet' => $idObjet],
                        [
                            'type_equipement' => $validated['type_equipement'] ?? null,
                            'taille' => $validated['taille'] ?? null,
                            'caracteristiques' => $validated['caracteristiques'] ?? null,
                        ]
                    );
                }

                DB::table('annonce')
                    ->where('id_annonce', $annonce->id_annonce)
                    ->update([
                        'titre' => $validated['titre'],
                        'prix_jour' => $validated['prix_jour'],
                        'ville' => $validated['ville'],
                        'adresse_retrait' => $validated['adresse_retrait'] ?? null,
                        'date_debut_disponibilite' => $validated['date_debut_disponibilite'],
                        'date_fin_disponibilite' => $validated['date_fin_disponibilite'],
                        'livraison_possible' => $livraisonPossible,
                        'prix_livraison' => $livraisonPossible
                            ? ($validated['prix_livraison'] ?? 0)
                            : 0,
                        'date_modification' => now(),
                    ]);

                if (!empty($idsPhotosASupprimer)) {
                    DB::table('photo')
                        ->where('id_objet', $idObjet)
                        ->whereIn('id_photo', $idsPhotosASupprimer)
                        ->delete();
                }

                if ($photoPrincipaleId !== null) {
                    DB::table('photo')
                        ->where('id_objet', $idObjet)
                        ->update(['est_principale' => false]);

                    DB::table('photo')
                        ->where('id_objet', $idObjet)
                        ->where('id_photo', $photoPrincipaleId)
                        ->update(['est_principale' => true]);
                } else {
                    $principaleExiste = DB::table('photo')
                        ->where('id_objet', $idObjet)
                        ->where('est_principale', true)
                        ->exists();

                    if (!$principaleExiste) {
                        $premierePhoto = DB::table('photo')
                            ->where('id_objet', $idObjet)
                            ->orderBy('id_photo')
                            ->first();

                        if ($premierePhoto) {
                            DB::table('photo')
                                ->where('id_photo', $premierePhoto->id_photo)
                                ->update(['est_principale' => true]);
                        }
                    }
                }

                // Ajouter les nouvelles photos sur Cloudinary.
                if ($request->hasFile('photos')) {
                    foreach ($request->file('photos') as $photo) {
                        $image = $this->uploadPhotoCloudinary($photo);

                        $photosEnregistrees[] = $image['public_id'];

                        $principaleExiste = DB::table('photo')
                            ->where('id_objet', $idObjet)
                            ->where('est_principale', true)
                            ->exists();

                        DB::table('photo')->insert([
                            'id_objet' => $idObjet,
                            'chemin_photo' => $image['url'],
                            'cloudinary_public_id' => $image['public_id'],
                            'est_principale' => !$principaleExiste,
                        ]);
                    }
                }
            });
        } catch (\Throwable $e) {
            $this->nettoyerPhotosCloudinary($photosEnregistrees);

            throw $e;
        }

        // Supprimer les anciennes photos après la réussite de la transaction.
        foreach ($photosASupprimer as $photoSupprimee) {
            try {
                if (!empty($photoSupprimee->cloudinary_public_id)) {
                    $this->deletePhotoCloudinary(
                        $photoSupprimee->cloudinary_public_id
                    );
                } elseif (!empty($photoSupprimee->chemin_photo)) {
                    Storage::disk('public')->delete(
                        $photoSupprimee->chemin_photo
                    );
                }
            } catch (\Throwable $e) {
                Log::error(
                    'Erreur suppression ancienne photo : ' . $e->getMessage()
                );
            }
        }

        $this->notifierClients(
            (int) $annonce->id_annonce,
            'Annonce modifiée',
            'L’annonce « ' . $validated['titre'] . ' » a été modifiée.',
            (int) auth()->user()->id_utilisateur
        );

        return redirect()
            ->route('annonces.show', ['id' => $annonce->id_annonce])
            ->with('success', 'Votre annonce a été modifiée avec succès.');
    }

    public function archiver($id)
    {
        $annonce = Annonce::with('objet')->findOrFail($id);

        if ($annonce->objet->id_proprietaire != auth()->user()->id_utilisateur) {
            abort(403, 'Vous ne pouvez pas archiver cette annonce.');
        }

        if ($annonce->statut !== 'ACTIVE') {
            return back()->with('error', 'Cette annonce n’est pas active.');
        }

        $annonce->statut = 'ARCHIVEE';
        $annonce->save();

        return redirect()
            ->route('partenaire.annonces.index')
            ->with('success', 'Votre annonce a été archivée avec succès.');
    }

    public function mesAnnonces()
    {
        $annonces = Annonce::with(['objet.photos', 'objet.categorie', 'premiums'])
            ->whereHas('objet', function ($q) {
                $q->where('id_proprietaire', auth()->user()->id_utilisateur);
            })
            ->orderByRaw("FIELD(statut, 'ACTIVE', 'ARCHIVEE', 'SUSPENDUE')")
            ->orderByDesc('id_annonce')
            ->get();

        return view('partenaire.annonces', compact('annonces'));
    }

    public function desarchiver($id)
    {
        $annonce = Annonce::with('objet')->findOrFail($id);

        if ($annonce->objet->id_proprietaire != auth()->user()->id_utilisateur) {
            abort(403, 'Vous ne pouvez pas désarchiver cette annonce.');
        }

        if ($annonce->statut !== 'ARCHIVEE') {
            return back()->with('error', 'Seule une annonce archivée peut être réactivée.');
        }

        $annonce->statut = 'ACTIVE';
        $annonce->save();

        return redirect()
            ->route('partenaire.annonces.index')
            ->with('success', 'Votre annonce est de nouveau en ligne.');
    }

    public function choisirPremium($id)
    {
        $annonce = Annonce::with(['objet.photos', 'objet.categorie'])->findOrFail($id);

        if ($annonce->objet->id_proprietaire != auth()->user()->id_utilisateur) {
            abort(403, 'Vous ne pouvez pas mettre cette annonce en premium.');
        }

        if ($annonce->statut !== 'ACTIVE') {
            return redirect()
                ->route('partenaire.annonces.index')
                ->with('error', 'Seule une annonce active peut devenir premium.');
        }

        $tarifs = self::TARIFS_PREMIUM;

        return view('partenaire.premium', compact('annonce', 'tarifs'));
    }

    public function activerPremium(Request $request, $id)
    {
        $annonce = Annonce::with('objet')->findOrFail($id);

        if ($annonce->objet->id_proprietaire != auth()->user()->id_utilisateur) {
            abort(403, 'Vous ne pouvez pas mettre cette annonce en premium.');
        }

        if ($annonce->statut !== 'ACTIVE') {
            return back()->with('error', 'Seule une annonce active peut devenir premium.');
        }

        $validated = $request->validate([
            'duree_jours' => ['required', Rule::in(array_keys(self::TARIFS_PREMIUM))],
        ]);

        $duree = (int) $validated['duree_jours'];

        $dejaPremium = Premium::where('id_annonce', $annonce->id_annonce)
            ->where('statut', 'ACTIVE')
            ->where('date_fin', '>=', now())
            ->exists();

        if ($dejaPremium) {
            return back()->with('error', 'Cette annonce est déjà premium.');
        }

        $debut = now();
        $fin = now()->addDays($duree);

        Premium::create([
            'id_annonce'  => $annonce->id_annonce,
            'duree_jours' => $duree,
            'montant'     => self::TARIFS_PREMIUM[$duree],
            'date_debut'  => $debut,
            'date_fin'    => $fin,
            'statut'      => 'ACTIVE',
        ]);

        return redirect()
            ->route('partenaire.annonces.index')
            ->with('success', 'Votre annonce est premium jusqu’au ' . $fin->format('d/m/Y') . '.');
    }

    public function show($id)
    {
        $annonce = Annonce::with([
            'objet.photos',
            'objet.categorie',
            'objet.proprietaire',
            'objet.vehicule'
        ])
            ->where('statut', 'ACTIVE')
            ->findOrFail($id);

        if ($annonce->estReservee()) {
            $u = Auth::user();

            $autorise = $u && (
                $u->role === 'ADMIN'
                || (int) $u->id_utilisateur === (int) $annonce->objet->id_proprietaire
                || $annonce->reservations()
                    ->bloquante()
                    ->where('id_client', $u->id_utilisateur)
                    ->exists()
            );

            abort_unless($autorise, 404);
        }

        $proprio = $annonce->objet->proprietaire;

        $avis = DB::table('avis')
            ->join('reservation', 'avis.id_reservation', '=', 'reservation.id_reservation')
            ->join('utilisateur', 'avis.id_auteur', '=', 'utilisateur.id_utilisateur')
            ->where('reservation.id_annonce', $annonce->id_annonce)
            ->where('avis.est_visible', true)
            ->where('avis.type_evaluation', 'CLIENT_VERS_PARTENAIRE')
            ->select('avis.*', 'utilisateur.prenom', 'utilisateur.nom')
            ->orderByDesc('avis.date_evaluation')
            ->get();

        $statsProprio = DB::table('avis')
            ->join('reservation', 'avis.id_reservation', '=', 'reservation.id_reservation')
            ->join('annonce', 'reservation.id_annonce', '=', 'annonce.id_annonce')
            ->join('objet', 'annonce.id_objet', '=', 'objet.id_objet')
            ->where('objet.id_proprietaire', $proprio->id_utilisateur)
            ->where('avis.est_visible', true)
            ->where('avis.type_evaluation', 'CLIENT_VERS_PARTENAIRE')
            ->selectRaw('AVG(avis.note_sympathie) as note, COUNT(*) as nb')
            ->first();

        $objetsLoues = DB::table('reservation')
            ->join('annonce', 'reservation.id_annonce', '=', 'annonce.id_annonce')
            ->join('objet', 'annonce.id_objet', '=', 'objet.id_objet')
            ->where('objet.id_proprietaire', $proprio->id_utilisateur)
            ->where('reservation.statut', 'TERMINEE')
            ->count();

        $similaires = Annonce::with('objet.photos')
            ->disponible()
            ->where('id_annonce', '!=', $annonce->id_annonce)
            ->whereHas('objet', function ($query) use ($annonce) {
                $query->where('id_categorie', $annonce->objet->id_categorie);
            })
            ->limit(3)
            ->get();

        $joursReserves = [];

        $reservations = $annonce->reservations()
            ->whereIn('statut', ['CONFIRMEE', 'EN_COURS'])
            ->get();

        foreach ($reservations as $reservation) {
            $date = Carbon::parse($reservation->date_debut);
            $fin = Carbon::parse($reservation->date_fin);

            while ($date->lte($fin)) {
                $joursReserves[] = $date->toDateString();
                $date->addDay();
            }
        }

        $dispoDebut = Carbon::parse($annonce->date_debut_disponibilite);

        $mois = Carbon::now()
            ->startOfMonth()
            ->max($dispoDebut->copy()->startOfMonth());

        $reservationEnCours = null;

        if (Auth::check()) {
            $reservationEnCours = Reservation::where('id_annonce', $annonce->id_annonce)
                ->where('id_client', Auth::user()->id_utilisateur)
                ->whereIn('statut', ['EN_ATTENTE', 'CONFIRMEE', 'EN_COURS'])
                ->latest('id_reservation')
                ->first();
        }

        return view('annonces.show', compact(
            'reservationEnCours',
            'annonce',
            'avis',
            'statsProprio',
            'objetsLoues',
            'similaires',
            'joursReserves',
            'mois'
        ));
    }

    private function notifierClients(
        int $idAnnonce,
        string $titre,
        string $contenu,
        int $exclureId
    ): void {
        try {
            $ids = Utilisateur::where('role', 'CLIENT')
                ->where('compte_actif', true)
                ->where('notifications_actives', true)
                ->where('id_utilisateur', '!=', $exclureId)
                ->pluck('id_utilisateur');

            $service = app(NotificationService::class);

            foreach ($ids as $id) {
                $service->creer($id, $titre, $contenu, 'ANNONCE', $idAnnonce);
            }
        } catch (\Throwable $e) {
            Log::error('Notifications annonce non créées : ' . $e->getMessage());
        }
    }

    /**
     * Envoyer une photo vers Cloudinary.
     */
    private function uploadPhotoCloudinary($photo): array
    {
        $result = (new \Cloudinary\Cloudinary())
            ->uploadApi()
            ->upload($photo->getRealPath(), [
                'folder' => 'e-mobility/annonces',
                'resource_type' => 'image',
            ]);

        return [
            'url' => $result['secure_url'],
            'public_id' => $result['public_id'],
        ];
    }

    /**
     * Supprimer une photo de Cloudinary.
     */
    private function deletePhotoCloudinary(?string $publicId): void
    {
        if (!$publicId) {
            return;
        }

        (new \Cloudinary\Cloudinary())
            ->uploadApi()
            ->destroy($publicId, [
                'resource_type' => 'image',
                'type' => 'upload',
                'invalidate' => true,
            ]);
    }

    /**
     * Nettoyer les photos Cloudinary si une transaction échoue.
     */
    private function nettoyerPhotosCloudinary(array $publicIds): void
    {
        foreach ($publicIds as $publicId) {
            try {
                $this->deletePhotoCloudinary($publicId);
            } catch (\Throwable $e) {
                Log::error(
                    'Erreur nettoyage Cloudinary : ' . $e->getMessage()
                );
            }
        }
    }
}
