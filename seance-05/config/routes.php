<?php
use App\Controllers\AccueilController;
use App\Controllers\EquipementController;
use App\Controllers\PretController;

Flight::map('notFound', fn() => erreur(404, 'Page introuvable.'));
Flight::map('methodNotFound', fn() => erreur(405, 'Méthode non autorisée pour cette adresse.'));

Flight::before('start', function () {
    $requete = Flight::request();
    $ligne = date('Y-m-d H:i:s') . ' ' . $requete->ip . ' ' . $requete->method . ' ' . $requete->url . PHP_EOL;
    file_put_contents(RACINE . '/data/acces.log', $ligne, FILE_APPEND | LOCK_EX);
});

Flight::route('GET /', [AccueilController::class, 'index']);
Flight::route('GET /equipements', [EquipementController::class, 'liste']);
Flight::route('GET /equipements/@id:[0-9]+', [EquipementController::class, 'detail']);

Flight::group('/prets', function () {
    Flight::route('GET /nouveau', [PretController::class, 'formulaire']);
    Flight::route('POST /nouveau', [PretController::class, 'enregistrer']);
    Flight::route('GET /retards', [PretController::class, 'retards']);
    Flight::route('POST /@id:[0-9]+/retour', [PretController::class, 'retour']);
});
