<?php

class HomeController extends Controller {
    public function index() {
        $this->page('home', [
            'titre' => 'Accueil',
            'categories' => (new Categorie())->all(),
            'produits' => derniers_produits(6)
        ]);
    }
}
