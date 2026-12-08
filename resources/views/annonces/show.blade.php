@extends('layouts.app')

@section('title', $annonce->titre)

@section('content')
    @php
        $objet = $annonce->objet;
        $proprio = $objet->proprietaire;
        $photos = $objet->photos;
        $principale = $photos->firstWhere('est_principale', true) ?? $photos->first();
        $autres = $photos->where('id_photo', '!=', optional($principale)->id_photo)->take(4);
        $v = $objet->vehicule;
        $dispoDebut = $annonce->date_debut_disponibilite;
        $dispoFin = $annonce->date_fin_disponibilite;
    @endphp

    <div class="em-breadcrumb">
        <a href="{{ route('home') }}">Accueil</a> / Annonces / {{ $annonce->titre }}
    </div>
    <div class="em-title">
        {{ $annonce->titre }} – {{ $annonce->ville }}
        <span class="em-tag">{{ $objet->categorie->nom ?? '' }}</span>
    </div>

    <div class="row g-3">
        {{-- Colonne gauche --}}
        <div class="col-lg-8">

            <div class="em-card">
                <h2>Galerie</h2>
                <div class="em-photo" style="aspect-ratio:16/8">
                    @if($principale)
                        <img src="{{ asset('storage/' . $principale->chemin_photo) }}" alt="{{ $annonce->titre }}">
                    @else
                        [ Grande photo ]
                    @endif
                </div>
                <div class="em-thumbs">
                    @for($i = 0; $i < 4; $i++)
                        <div class="em-photo">
                            @if(isset($autres->values()[$i]))
                                <img src="{{ asset('storage/' . $autres->values()[$i]->chemin_photo) }}" alt="">
                            @else
                                [ ]
                            @endif
                        </div>
                    @endfor
                </div>
            </div>

            <div class="em-card">
                <h2>Description et caractéristiques</h2>
                <p style="font-size:13px">{{ $objet->description ?: 'Aucune description.' }}</p>
                <div class="row g-2">
                    <div class="col-6">
                        <div class="em-spec">
                            <small>Autonomie</small><strong>{{ $v && $v->autonomie_km ? rtrim(rtrim($v->autonomie_km, '0'), '.') . ' km' : '-' }}</strong>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="em-spec"><small>Vitesse
                                max</small><strong>{{ $v && $v->vitesse_max_kmh ? rtrim(rtrim($v->vitesse_max_kmh, '0'), '.') . ' km/h' : '-' }}</strong>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="em-spec">
                            <small>Poids</small><strong>{{ $v && $v->poids_kg ? rtrim(rtrim($v->poids_kg, '0'), '.') . ' kg' : '-' }}</strong>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="em-spec"><small>Marque / État</small><strong>{{ $objet->marque ?: '-' }} ·
                                {{ $objet->etat ?: '-' }}</strong></div>
                    </div>
                </div>
            </div>

            <div class="em-card">
                <h2>Conditions de location</h2>
                {{-- Texte fixe : la base n'a pas de colonne "caution" --}}
                <div class="em-spec">Caution à la remise · Restituée après vérification · Casque obligatoire</div>
            </div>

            <div class="em-card">
                <h2>Disponibilité – {{ $mois->locale('fr')->translatedFormat('F') }}</h2>
                <div class="em-cal" id="calendrier">
                    @foreach(['L', 'M', 'M', 'J', 'V', 'S', 'D'] as $j)
                        <div class="h">{{ $j }}</div>
                    @endforeach

                    @for($i = 1; $i < $mois->dayOfWeekIso; $i++)
                        <div></div>
                    @endfor

                    @for($d = 1; $d <= $mois->daysInMonth; $d++)
                        @php
                            $date = $mois->copy()->day($d)->toDateString();
                            $indispo = in_array($date, $joursReserves) || $date < $dispoDebut || $date > $dispoFin;
                        @endphp
                        <div class="d {{ $indispo ? 'off' : '' }}" data-date="{{ $date }}">{{ $d }}</div>
                    @endfor
                </div>
            </div>

            <div class="em-card">
                <h2>Avis des clients</h2>
                @forelse($avis as $a)
                    <div class="mb-2 pb-2 border-bottom" style="font-size:13px">
                        <strong>{{ $a->prenom }} {{ strtoupper(substr($a->nom, 0, 1)) }}.</strong>
                        <span class="em-star">{{ str_repeat('★', (int) ($a->note_objet ?? $a->note_sympathie)) }}</span>
                        <small class="text-muted">·
                            {{ \Carbon\Carbon::parse($a->date_evaluation)->locale('fr')->translatedFormat('M Y') }}</small>
                        <div>{{ $a->commentaire }}</div>
                    </div>
                @empty
                    <p class="em-empty">Aucun avis pour le moment.</p>
                @endforelse
            </div>
        </div>

        {{-- Colonne droite --}}
        <div class="col-lg-4">

            <div class="em-card">
                <h2>Réserver</h2>
                <div style="font-size:24px;font-weight:700">
                    {{ number_format($annonce->prix_jour, 0, ',', ' ') }} MAD
                    <small style="font-size:12px;font-weight:400">/ jour</small>
                </div>

                {{-- Simple estimation du prix : la vraie réservation se fait sur reservations.create --}}
                <div class="em-field mt-3" id="form-resa" data-prix="{{ $annonce->prix_jour }}"
                    data-livraison="{{ $annonce->prix_livraison ?? 0 }}">
                    <label>Début</label>
                    <input type="date" name="date_debut" id="d1" min="{{ $dispoDebut }}" max="{{ $dispoFin }}">
                    <label>Fin</label>
                    <input type="date" name="date_fin" id="d2" min="{{ $dispoDebut }}" max="{{ $dispoFin }}">

                    @if($annonce->livraison_possible)
                        <div class="em-check">
                            <label style="text-transform:none;font-size:13px;font-weight:400;margin:0">
                                <input type="checkbox" name="livraison" id="livraison" value="1">
                                Livraison de l'objet (+ {{ number_format($annonce->prix_livraison, 0) }} MAD)
                            </label>
                        </div>
                    @endif

                    <div class="em-total"><span id="nbj">Total (0 jour)</span><strong id="total">0 MAD</strong></div>

                    @auth
                        @if(Auth::user()->role === 'CLIENT')
                            <a href="{{ route('reservations.create', $annonce->id_annonce) }}"
                                class="em-btn em-btn-yellow w-100 text-center">Réserver</a>
                        @else
                            <div class="text-center mt-2" style="font-size:12px;color:#777">
                                Seuls les clients peuvent réserver.
                            </div>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="em-btn em-btn-yellow w-100 text-center">Réserver</a>
                        <div class="text-center mt-2" style="font-size:11px;color:#777">Connexion requise pour réserver</div>
                    @endauth
                </div>
            </div>

            <div class="em-card">
                <h2>Propriétaire</h2>
                <div class="d-flex align-items-center gap-2">
                    <span class="em-avatar"
                        style="width:40px;height:40px;font-size:13px">{{ strtoupper(substr($proprio->prenom, 0, 1)) }}{{ strtoupper(substr($proprio->nom, 0, 1)) }}</span>
                    <div>
                        <strong>{{ $proprio->prenom }} {{ strtoupper(substr($proprio->nom, 0, 1)) }}.</strong>
                        <div style="font-size:11px;color:#777">Membre depuis
                            {{ \Carbon\Carbon::parse($proprio->date_inscription)->locale('fr')->translatedFormat('F Y') }}
                        </div>
                        <div style="font-size:12px">
                            <span class="em-star">★
                                {{ $statsProprio->nb ? number_format($statsProprio->note, 1) : '-' }}</span>
                            ({{ $statsProprio->nb }} avis) · {{ $objetsLoues }} objets loués
                        </div>
                    </div>
                </div>
            </div>

            <div class="em-card">
                <h2>Objets similaires</h2>
                @forelse($similaires as $s)
                    @php $ph = $s->objet->photos->first(); @endphp
                    <a class="em-similar" href="{{ route('annonces.show', $s->id_annonce) }}">
                        <div class="em-photo">
                            @if($ph)<img src="{{ asset('storage/' . $ph->chemin_photo) }}" alt="">@endif
                        </div>
                        <div><strong>{{ $s->titre }}</strong><span>{{ number_format($s->prix_jour, 0, ',', ' ') }}
                                MAD/jour</span></div>
                    </a>
                @empty
                    <p class="em-empty">Aucun objet similaire.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const form = document.getElementById('form-resa');
        const d1 = document.getElementById('d1');
        const d2 = document.getElementById('d2');
        const liv = document.getElementById('livraison');

        function maj() {
            const prix = parseFloat(form.dataset.prix);
            const fraisLiv = parseFloat(form.dataset.livraison);
            let jours = 0;

            // Surbrillance dans le calendrier
            document.querySelectorAll('#calendrier .d').forEach(c => {
                const dt = c.dataset.date;
                c.classList.toggle('sel', d1.value && d2.value && dt >= d1.value && dt <= d2.value && !c.classList.contains('off'));
            });

            if (d1.value && d2.value && d2.value >= d1.value) {
                jours = Math.round((new Date(d2.value) - new Date(d1.value)) / 86400000);
                if (jours === 0) jours = 1; // minimum 1 jour
            }
            const total = jours * prix + (liv && liv.checked && jours > 0 ? fraisLiv : 0);
            document.getElementById('nbj').textContent = 'Total (' + jours + ' jour' + (jours > 1 ? 's' : '') + ')';
            document.getElementById('total').textContent = total.toLocaleString('fr-FR') + ' MAD';
        }
        [d1, d2, liv].forEach(el => el && el.addEventListener('change', maj));
    </script>
@endpush