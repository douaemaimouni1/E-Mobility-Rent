
<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UtilisateurController;
use App\Http\Controllers\Admin\CategorieController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AnnonceController;
use App\Http\Controllers\SearchController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/inscription', [AuthController::class, 'showRegister'])->name('register');
Route::post('/inscription', [AuthController::class, 'register']);

Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
Route::post('/connexion', [AuthController::class, 'login']);

Route::post('/deconnexion', [AuthController::class, 'logout'])->name('logout');

// Espace partenaire : gestion des annonces
Route::middleware(['auth', 'role:PARTENAIRE'])
    ->prefix('partenaire')
    ->name('partenaire.')
    ->group(function () {

        // Afficher le formulaire
        Route::get('/annonces/ajouter', [AnnonceController::class, 'create'])
            ->name('annonces.create');

        // Enregistrer une nouvelle annonce
        Route::post('/annonces', [AnnonceController::class, 'store'])
            ->name('annonces.store');
                    // Modifier une annonce
        Route::get('/annonces/{id}/modifier', [AnnonceController::class, 'edit'])
            ->whereNumber('id')
            ->name('annonces.edit');

        Route::put('/annonces/{id}', [AnnonceController::class, 'update'])
            ->whereNumber('id')
            ->name('annonces.update');

    });

Route::get('/annonces/{id}', [AnnonceController::class, 'show'])
    ->whereNumber('id')
    ->name('annonces.show');

Route::get('/recherche', [SearchController::class, 'index'])
    ->name('recherche.index');

Route::get('/annonces/{idAnnonce}/reserver', [ReservationController::class, 'create'])
    ->whereNumber('idAnnonce')
    ->name('reservations.create');

Route::get('/annonces/{idAnnonce}/disponibilite', [ReservationController::class, 'verifierDisponibilite'])
    ->whereNumber('idAnnonce')
    ->name('reservations.disponibilite');

Route::post('/annonces/{idAnnonce}/reserver', [ReservationController::class, 'store'])
    ->whereNumber('idAnnonce')
    ->name('reservations.store');

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfilController::class, 'show'])->name('profil.show');
    Route::get('/profil/modifier', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/mot-de-passe', [ProfilController::class, 'updatePassword'])->name('profil.password');
});

Route::middleware('role:PARTENAIRE,ADMIN')->group(function () {
    Route::get('/clients/{id}', [ClientController::class, 'show'])
        ->whereNumber('id')
        ->name('clients.show');
});

Route::get('/verification', [TwoFactorController::class, 'show'])->name('2fa.show');
Route::post('/verification', [TwoFactorController::class, 'verify'])->name('2fa.verify');
Route::post('/verification/renvoyer', [TwoFactorController::class, 'renvoyer'])->name('2fa.resend');

Route::middleware('role:ADMIN')->prefix('admin')->group(function () {
    Route::get('/categories', [CategorieController::class, 'index'])->name('admin.categories.index');
    Route::post('/categories', [CategorieController::class, 'store'])->name('admin.categories.store');
    Route::put('/categories/{id}', [CategorieController::class, 'update'])->whereNumber('id')->name('admin.categories.update');
    Route::delete('/categories/{id}', [CategorieController::class, 'destroy'])->whereNumber('id')->name('admin.categories.destroy');
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
});

Route::get('/utilisateurs', [UtilisateurController::class, 'index'])->name('admin.utilisateurs.index');
Route::patch('/utilisateurs/{id}/statut', [UtilisateurController::class, 'toggleStatut'])->whereNumber('id')->name('admin.utilisateurs.statut');
Route::delete('/utilisateurs/{id}', [UtilisateurController::class, 'destroy'])->whereNumber('id')->name('admin.utilisateurs.destroy');

