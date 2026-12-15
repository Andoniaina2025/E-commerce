<?php

Flight::route('/', [HomeController::class, 'index']);
Flight::route('/categorie/@id:[0-9]+', [CategorieController::class, 'voir']);
Flight::route('/produit/@id:[0-9]+', [ProduitController::class, 'fiche']);

Flight::route('*', function () {
    Flight::notFound();
});
