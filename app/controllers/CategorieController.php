<?php

class CategorieController extends Controller {
    public function voir($id) {
        $categorie = (new Categorie())->find($id);

        if (!$categorie) {
            Flight::notFound();
            return;
        }

        $this->page('produits', [
            'titre' => $categorie['nom'],
            'categorie' => $categorie,
            'produits' => (new Produit())->parCategorie($id)
        ]);
    }
}
