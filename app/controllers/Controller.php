<?php

class Controller {
    protected function page($vue, $donnees = []) {
        $categories = (new Categorie())->all();

        Flight::render('partials/header', ['categories' => $categories], 'header');
        Flight::render('partials/footer', ['categories' => $categories], 'footer');
        Flight::render($vue, $donnees, 'contenu');
        Flight::render('layout', ['titre' => $donnees['titre'] ?? 'MY SHOP']);
    }
}
