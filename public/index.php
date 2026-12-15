<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/models/Categorie.php';

// Connexion à la base de données
Flight::register('db', 'PDO', [
    'sqlite:' . __DIR__ . '/../data/shop.db'
]);

// Fonction d'affichage
function page($vue, $donnees = [])
{
    // Notre fonction page()
}

// Route vers l'accueil
Flight::route('/', function () {

    page('home', [
        'titre' => 'Accueil',
        'categories' => []
    ]);

});

// Démarrer Flight
Flight::start();