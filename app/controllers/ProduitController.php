<?php

class ProduitController extends Controller {
    public function fiche($id) {
        $produit = fiche_produit($id);

        if (!$produit) {
            Flight::notFound();
            return;
        }

        $this->page('fiche', [
            'titre' => $produit['nom'],
            'produit' => $produit
        ]);
    }
}