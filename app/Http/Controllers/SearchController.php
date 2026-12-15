<?php

namespace App\Http\Controllers;

use App\Models\Annonce;
use App\Models\Categorie;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'ville' => 'nullable|string|max:100',
            'categorie' => 'nullable|integer|exists:categorie,id_categorie',
            'prix_max' => 'nullable|numeric|min:0',

            'tri' => 'nullable|in:recent,prix_asc,prix_desc',

            'date_debut' => 'nullable|required_with:date_fin|date|after_or_equal:today',
            'date_fin' => 'nullable|required_with:date_debut|date|after_or_equal:date_debut',

            'note_objet_min' => 'nullable|integer|between:1,5',
            'note_partenaire_min' => 'nullable|integer|between:1,5',
        ]);
        $query = Annonce::with([
            'objet.categorie',
            'objet.photoPrincipale'
        ])
            ->disponible();

        if ($request->filled('ville')) {

            $query->where(
                'ville',
                'LIKE',
                '%' . trim($request->input('ville')) . '%'
            );
        }

        if ($request->filled('categorie')) {

            $query->whereHas('objet', function ($q) use ($request) {

                $q->where(
                    'id_categorie',
                    $request->input('categorie')
                );
            });
        }

        if ($request->filled('prix_max')) {

            $query->where(
                'prix_jour',
                '<=',
                $request->input('prix_max')
            );
        }

        if ($request->filled('note_objet_min')) {

            $query->whereRaw(
                "(
                    SELECT AVG(av.note_objet)

                    FROM avis av

                    INNER JOIN reservation r
                        ON r.id_reservation = av.id_reservation

                    WHERE r.id_annonce = annonce.id_annonce

                    AND av.type_evaluation = 'CLIENT_VERS_PARTENAIRE'

                    AND av.est_visible = 1

                ) >= ?",
                [$request->input('note_objet_min')]
            );
        }

        if ($request->filled('note_partenaire_min')) {

            $query->whereRaw(
                "(
                    SELECT AVG(av.note_sympathie)

                    FROM avis av

                    INNER JOIN reservation r
                        ON r.id_reservation = av.id_reservation

                    INNER JOIN annonce a2
                        ON a2.id_annonce = r.id_annonce

                    INNER JOIN objet o2
                        ON o2.id_objet = a2.id_objet

                    WHERE o2.id_proprietaire = (
                        SELECT o1.id_proprietaire
                        FROM objet o1
                        WHERE o1.id_objet = annonce.id_objet
                    )

                    AND av.type_evaluation = 'CLIENT_VERS_PARTENAIRE'

                    AND av.est_visible = 1

                ) >= ?",
                [$request->input('note_partenaire_min')]
            );
        }
        if (
            $request->filled('date_debut') &&
            $request->filled('date_fin')
        ) {

            $dateDebut = $request->input('date_debut');
            $dateFin = $request->input('date_fin');

            $query->whereDate(
                'date_debut_disponibilite',
                '<=',
                $dateDebut
            );

            $query->whereDate(
                'date_fin_disponibilite',
                '>=',
                $dateFin
            );


            $query->whereDoesntHave(
                'reservations',
                function ($q) use ($dateDebut, $dateFin) {

                    $q->whereIn('statut', [
                        'CONFIRMEE',
                        'EN_COURS'
                    ]);

                    $q->whereDate(
                        'date_debut',
                        '<=',
                        $dateFin
                    );

                    $q->whereDate(
                        'date_fin',
                        '>=',
                        $dateDebut
                    );
                }
            );
        }


        $tri = $request->input('tri', 'recent');

        switch ($tri) {

            case 'prix_asc':

                $query->orderBy('prix_jour', 'asc');
                break;

            case 'prix_desc':

                $query->orderBy('prix_jour', 'desc');
                break;

            default:

                $query->orderByDesc('date_publication');
                break;
        }

        $annoncesCarte = (clone $query)
            ->get()
            ->map(function ($annonce) use ($request) {



                $coordonnees = $this->coordonneesVille(
                    $annonce->ville
                );


                if ($coordonnees === null) {
                    return null;
                }



                $cheminPhoto = $annonce->objet
                    ?->photoPrincipale
                        ?->chemin_photo;

                $photoUrl = null;

                if ($cheminPhoto) {
                    if (Str::startsWith($cheminPhoto, ['http://', 'https://'])) {
                        $photoUrl = $cheminPhoto;
                    } else {
                        $cheminPhoto = ltrim($cheminPhoto, '/');

                        $photoUrl = Str::startsWith($cheminPhoto, ['images/', 'storage/'])
                            ? asset($cheminPhoto)
                            : asset('storage/' . $cheminPhoto);
                    }
                }

                return [

                    'id' => $annonce->id_annonce,

                    'titre' => $annonce->titre,

                    'ville' => $annonce->ville,

                    'prix_jour' => (float) $annonce->prix_jour,

                    'latitude' => $coordonnees[0],

                    'longitude' => $coordonnees[1],

                    'photo_url' => $photoUrl,


                    'detail_url' => route('annonces.show', array_merge(
                        ['id' => $annonce->id_annonce],
                        $request->only(['date_debut', 'date_fin'])
                    )),
                ];
            })
            ->filter()
            ->values();

        $annonces = $query
            ->paginate(9)
            ->withQueryString();

        $categories = Categorie::orderBy('nom')->get();


        $villes = Annonce::where('statut', 'ACTIVE')
            ->distinct()
            ->orderBy('ville')
            ->pluck('ville');

        $villeSuggeree = null;

        if (
            $request->filled('ville') &&
            $annonces->total() === 0
        ) {

            $saisie = Str::lower(
                Str::ascii(
                    trim($request->input('ville'))
                )
            );

            $villeExiste = $villes->contains(
                function ($ville) use ($saisie) {

                    $villeNormalisee = Str::lower(
                        Str::ascii(trim($ville))
                    );

                    return $villeNormalisee === $saisie;
                }
            );

            if (!$villeExiste) {

                $distanceMin = 3;

                foreach ($villes as $ville) {

                    $villeNormalisee = Str::lower(
                        Str::ascii(trim($ville))
                    );

                    $distance = levenshtein(
                        $saisie,
                        $villeNormalisee
                    );

                    if ($distance < $distanceMin) {

                        $distanceMin = $distance;

                        $villeSuggeree = $ville;
                    }
                }
            }
        }
        $idsAnnonces = $annonces->getCollection()
            ->pluck('id_annonce')
            ->all();

        $idsPartenaires = $annonces->getCollection()
            ->pluck('objet.id_proprietaire')
            ->filter()
            ->unique()
            ->values()
            ->all();

        $notesObjets = DB::table('avis as av')

            ->join(
                'reservation as r',
                'r.id_reservation',
                '=',
                'av.id_reservation'
            )

            ->whereIn('r.id_annonce', $idsAnnonces)

            ->where(
                'av.type_evaluation',
                'CLIENT_VERS_PARTENAIRE'
            )

            ->where('av.est_visible', true)

            ->whereNotNull('av.note_objet')

            ->select('r.id_annonce')

            ->selectRaw(
                'ROUND(AVG(av.note_objet), 1) AS moyenne'
            )

            ->groupBy('r.id_annonce')

            ->get()

            ->keyBy('id_annonce');


        $notesPartenaires = DB::table('avis as av')

            ->join(
                'reservation as r',
                'r.id_reservation',
                '=',
                'av.id_reservation'
            )

            ->join(
                'annonce as a',
                'a.id_annonce',
                '=',
                'r.id_annonce'
            )

            ->join(
                'objet as o',
                'o.id_objet',
                '=',
                'a.id_objet'
            )

            ->whereIn(
                'o.id_proprietaire',
                $idsPartenaires
            )

            ->where(
                'av.type_evaluation',
                'CLIENT_VERS_PARTENAIRE'
            )

            ->where('av.est_visible', true)

            ->select('o.id_proprietaire')

            ->selectRaw(
                'ROUND(AVG(av.note_sympathie), 1) AS moyenne'
            )

            ->groupBy('o.id_proprietaire')

            ->get()

            ->keyBy('id_proprietaire');

        $annonces->getCollection()->each(
            function ($annonce) use ($notesObjets, $notesPartenaires) {

                $annonce->note_objet_moyenne = $notesObjets
                    ->get($annonce->id_annonce)
                        ?->moyenne;

                $proprietaireId = $annonce->objet
                        ?->id_proprietaire;

                $annonce->note_partenaire_moyenne =
                    $notesPartenaires
                        ->get($proprietaireId)
                            ?->moyenne;
            }
        );

        return view('search.index', compact(
            'annonces',
            'annoncesCarte',
            'categories',
            'villes',
            'villeSuggeree'
        ));
    }


    private function coordonneesVille(string $ville): ?array
    {

        $nom = Str::lower(
            Str::ascii(trim($ville))
        );

        $nom = str_replace(
            ["'", '’', '-'],
            ' ',
            $nom
        );

        $nom = preg_replace(
            '/\s+/',
            ' ',
            $nom
        );


        $villes = [

            'tetouan' => [35.5889, -5.3626],

            'tetuan' => [35.5889, -5.3626],

            'tanger' => [35.7673, -5.7998],

            'casablanca' => [33.5731, -7.5898],

            'rabat' => [34.0209, -6.8416],

            'sale' => [34.0531, -6.7985],

            'kenitra' => [34.2610, -6.5802],

            'fes' => [34.0640, -4.9770],

            'meknes' => [33.8935, -5.5473],

            'marrakech' => [31.6295, -7.9811],

            'agadir' => [30.4278, -9.5981],

            'oujda' => [34.6814, -1.9086],

            'nador' => [35.1681, -2.9335],

            'martil' => [35.6166, -5.2752],

            'm diq' => [35.6852, -5.3194],

            'mdiq' => [35.6852, -5.3194],

            'chefchaouen' => [35.1688, -5.2636],

            'larache' => [35.1932, -6.1557],

            'mohammedia' => [33.6875, -7.3849],

            'el jadida' => [33.2549, -8.5078],

            'safi' => [32.2994, -9.2372],

            'essaouira' => [31.5085, -9.7595],

            'beni mellal' => [32.3373, -6.3498],

            'ifrane' => [33.5333, -5.1100],

            'al hoceima' => [35.2517, -3.9372],

            'dakhla' => [23.6848, -15.9580],

            'laayoune' => [27.1536, -13.2033],
        ];

        return $villes[$nom] ?? null;
    }
}