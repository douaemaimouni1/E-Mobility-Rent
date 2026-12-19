
<?php

use App\Http\Controllers\MotDePasseOublieController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UtilisateurController;
use App\Http\Controllers\Admin\CategorieController;
use App\Http\Controllers\DemandeReservationController;
use App\Http\Controllers\AvisController;
use App\Http\Controllers\PartenaireController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AnnonceController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/inscription', [AuthController::class, 'showRegister'])->name('register');
Route::post('/inscription', [AuthController::class, 'register']);

Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
Route::post('/connexion', [AuthController::class, 'login']);
Route::get('/mot-de-passe-oublie', [MotDePasseOublieController::class, 'showForm'])->name('password.request');
Route::post('/mot-de-passe-oublie', [MotDePasseOublieController::class, 'envoyerLien'])
    ->middleware('throttle:5,1')->name('password.email');
Route::get('/reinitialisation/{token}', [MotDePasseOublieController::class, 'showReset'])->name('password.reset');
Route::post('/reinitialisation', [MotDePasseOublieController::class, 'reset'])
    ->middleware('throttle:5,1')->name('password.update');

Route::post('/deconnexion', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:PARTENAIRE'])
    ->prefix('partenaire')
    ->name('partenaire.')
    ->group(function () {

        Route::get('/annonces/ajouter', [AnnonceController::class, 'create'])
            ->name('annonces.create');

        Route::post('/annonces', [AnnonceController::class, 'store'])
            ->name('annonces.store');

        Route::get('/annonces/{id}/modifier', [AnnonceController::class, 'edit'])
            ->whereNumber('id')
            ->name('annonces.edit');

        Route::put('/annonces/{id}', [AnnonceController::class, 'update'])
            ->whereNumber('id')
            ->name('annonces.update');

        Route::post('/annonces/{id}/archiver', [AnnonceController::class, 'archiver'])
            ->whereNumber('id')
            ->name('annonces.archiver');

        Route::get('/annonces', [AnnonceController::class, 'mesAnnonces'])
            ->name('annonces.index');

        Route::post('/annonces/{id}/desarchiver', [AnnonceController::class, 'desarchiver'])
            ->whereNumber('id')
            ->name('annonces.desarchiver');

        Route::get('/annonces/{id}/premium', [AnnonceController::class, 'choisirPremium'])
            ->whereNumber('id')
            ->name('annonces.premium.choisir');

        Route::post('/annonces/{id}/premium', [AnnonceController::class, 'activerPremium'])
            ->whereNumber('id')
            ->name('annonces.premium');
    });

Route::get('/annonces/{id}', [AnnonceController::class, 'show'])
    ->whereNumber('id')
    ->name('annonces.show');

Route::get('/recherche', [SearchController::class, 'index'])
    ->name('recherche.index');

Route::get('/annonces/{idAnnonce}/reserver', [ReservationController::class, 'create'])
    ->whereNumber('idAnnonce')
    ->middleware(['auth', 'role:CLIENT'])
    ->name('reservations.create');

Route::get('/annonces/{idAnnonce}/disponibilite', [ReservationController::class, 'verifierDisponibilite'])
    ->whereNumber('idAnnonce')
    ->name('reservations.disponibilite');

Route::post('/annonces/{idAnnonce}/reserver', [ReservationController::class, 'store'])
    ->whereNumber('idAnnonce')
    ->middleware(['auth', 'role:CLIENT'])
    ->name('reservations.store');

Route::get('/reservations', [ReservationController::class, 'index'])
    ->middleware(['auth', 'role:CLIENT'])
    ->name('reservations.index');

Route::post('/reservations/{id}/annuler', [ReservationController::class, 'annuler'])
    ->whereNumber('id')
    ->middleware('auth')
    ->name('reservations.annuler');

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfilController::class, 'show'])->name('profil.show');
    Route::get('/profil/modifier', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/mot-de-passe', [ProfilController::class, 'updatePassword'])->name('profil.password');
});

Route::get('/partenaires/{id}', [PartenaireController::class, 'show'])
    ->whereNumber('id')
    ->middleware('auth')
    ->name('partenaires.show');

Route::middleware('role:PARTENAIRE,ADMIN')->group(function () {
    Route::get('/clients/{id}', [ClientController::class, 'show'])
        ->whereNumber('id')
        ->name('clients.show');
});

Route::get('/verification', [TwoFactorController::class, 'show'])->name('2fa.show');
Route::post('/verification', [TwoFactorController::class, 'verify'])->name('2fa.verify');
Route::post('/verification/renvoyer', [TwoFactorController::class, 'renvoyer'])->name('2fa.resend');

Route::middleware('role:ADMIN')->prefix('admin')->group(function () {

    Route::get('/categories', [CategorieController::class, 'index'])
        ->name('admin.categories.index');

    Route::post('/categories', [CategorieController::class, 'store'])
        ->name('admin.categories.store');

    Route::put('/categories/{id}', [CategorieController::class, 'update'])
        ->whereNumber('id')
        ->name('admin.categories.update');

    Route::delete('/categories/{id}', [CategorieController::class, 'destroy'])
        ->whereNumber('id')
        ->name('admin.categories.destroy');

    Route::get('/', [DashboardController::class, 'index'])
        ->name('admin.dashboard');
});

Route::middleware('role:ADMIN')->group(function () {
    Route::get('/utilisateurs', [UtilisateurController::class, 'index'])
        ->name('admin.utilisateurs.index');

    Route::patch('/utilisateurs/{id}/statut', [UtilisateurController::class, 'toggleStatut'])
        ->whereNumber('id')
        ->name('admin.utilisateurs.statut');

    Route::delete('/utilisateurs/{id}', [UtilisateurController::class, 'destroy'])
        ->whereNumber('id')
        ->name('admin.utilisateurs.destroy');
});

Route::middleware('auth')->group(function () {

    Route::get('/evaluations', [AvisController::class, 'index'])
        ->name('avis.index');

    Route::get('/reservations/{id}/evaluer', [AvisController::class, 'create'])
        ->whereNumber('id')
        ->name('avis.create');

    Route::post('/reservations/{id}/evaluer', [AvisController::class, 'store'])
        ->whereNumber('id')
        ->name('avis.store');

    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::get('/notifications/nouvelles', [NotificationController::class, 'nouvelles'])
        ->name('notifications.nouvelles');

    Route::post('/notifications/tout-lire', [NotificationController::class, 'toutLire'])
        ->name('notifications.toutlire');

    Route::post('/notifications/preference', [NotificationController::class, 'preference'])
        ->name('notifications.preference');

    Route::post('/notifications/{id}/lire', [NotificationController::class, 'lire'])
        ->whereNumber('id')
        ->name('notifications.lire');
});

Route::middleware(['auth', 'role:PARTENAIRE'])
    ->prefix('partenaire')
    ->name('partenaire.')
    ->group(function () {

        Route::get('/demandes', [DemandeReservationController::class, 'index'])
            ->name('demandes.index');

        Route::post('/demandes/{id}/accepter', [DemandeReservationController::class, 'accepter'])
            ->whereNumber('id')
            ->name('demandes.accepter');

        Route::post('/demandes/{id}/refuser', [DemandeReservationController::class, 'refuser'])
            ->whereNumber('id')
            ->name('demandes.refuser');
    });

        Route::get('/utilisateurs/{id}', [UtilisateurController::class, 'show'])->whereNumber('id')->name('admin.utilisateurs.show');