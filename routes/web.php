<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ReservationController;

Route::get('/recherche', [SearchController::class, 'index'])
    ->name('recherche.index');

Route::get(
    '/annonces/{idAnnonce}/reserver',
    [ReservationController::class, 'create']
)
->whereNumber('idAnnonce')
->name('reservations.create');

Route::get(
    '/annonces/{idAnnonce}/disponibilite',
    [ReservationController::class, 'verifierDisponibilite']
)
->whereNumber('idAnnonce')
->name('reservations.disponibilite');
Route::post(
    '/annonces/{idAnnonce}/reserver',
    [ReservationController::class, 'store']
)
->whereNumber('idAnnonce')
->name('reservations.store');