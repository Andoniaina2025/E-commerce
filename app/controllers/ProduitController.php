<?php

class ProduitController extends Controller {
    public function fiche($id) {
        $produit = (new Produit())->find($id);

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
