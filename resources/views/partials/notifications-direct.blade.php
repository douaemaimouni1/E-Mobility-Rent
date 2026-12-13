<div id="toasts-notifs" class="toast-container position-fixed bottom-0 end-0 p-3" aria-live="polite"></div>

<script>
    (() => {
        const adresse = @json(route('notifications.nouvelles'));
        const pageNotifs = @json(route('notifications.index'));
        const connexion = @json(route('login'));
        const surPageNotifs = @json(request()->routeIs('notifications.index'));
        const badge = document.getElementById('badge-notifs');
        const zone = document.getElementById('toasts-notifs');
        let nonLues = @json(\App\Models\Notification::where('id_utilisateur', Auth::id())->where('est_lue', false)->count());
        let dernierId = @json((int) \App\Models\Notification::where('id_utilisateur', Auth::id())->max('id_notification'));
        let enCours = false;

        const afficher = n => {
            const toast = document.createElement('div');
            toast.className = 'toast border-warning';
            toast.innerHTML = '<div class="toast-header"><strong class="me-auto"></strong>'
                + '<button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Fermer"></button></div>'
                + '<div class="toast-body"><div></div><a>Voir mes notifications</a></div>';
            toast.querySelector('strong').textContent = n.titre;
            toast.querySelector('.toast-body div').textContent = n.contenu;
            toast.querySelector('a').href = pageNotifs;
            zone.appendChild(toast);
            toast.addEventListener('hidden.bs.toast', () => toast.remove());
            bootstrap.Toast.getOrCreateInstance(toast, { delay: 8000 }).show();
        };

        const verifier = async () => {
            if (enCours || document.hidden) return;
            enCours = true;

            try {
                const reponse = await fetch(adresse + '?depuis=' + dernierId, {
                    headers: { 'Accept': 'application/json' },
                    cache: 'no-store',
                });

                if (reponse.status === 401) {
                    const donnees = await reponse.json().catch(() => ({}));
                    window.location.href = donnees.redirection || connexion;
                    return;
                }
                if (!reponse.ok) return;

                const donnees = await reponse.json();

                if (badge) {
                    badge.textContent = donnees.nonLues;
                    badge.classList.toggle('d-none', donnees.nonLues === 0);
                }

                const change = donnees.dernierId !== dernierId || donnees.nonLues !== nonLues;
                dernierId = donnees.dernierId;
                nonLues = donnees.nonLues;

                if (change && surPageNotifs) {
                    window.location.reload();
                    return;
                }
                donnees.nouvelles.reverse().forEach(afficher);
            } catch (e) {
            } finally {
                enCours = false;
            }
        };

        setInterval(verifier, 5000);
        document.addEventListener('visibilitychange', verifier);
    })();
</script>
