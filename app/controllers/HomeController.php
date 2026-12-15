<?php

class HomeController extends Controller {
    public function index() {
        $this->page('home', [
            'titre' => 'Accueil',
            'categories' => (new Categorie())->all(),
            'produits' => (new Produit())->derniers(6)
        ]);
    }
}
