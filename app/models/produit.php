<?php

function produits_par_categorie($idCategorie) {
    $requete = Flight::db()->prepare('SELECT * FROM produit WHERE categorie_id = ? ORDER BY id');
    $requete->execute([$idCategorie]);
    return $requete->fetchAll();
}

function derniers_produits($limite) {
    $requete = Flight::db()->prepare('SELECT * FROM produit ORDER BY id DESC LIMIT ?');
    $requete->bindValue(1, $limite, PDO::PARAM_INT);
    $requete->execute();
    return $requete->fetchAll();
}

function fiche_produit($id) {
    $sql = 'SELECT produit.*, categorie.nom AS categorie_nom
            FROM produit
            JOIN categorie ON categorie.id = produit.categorie_id
            WHERE produit.id = ?';
    $requete = Flight::db()->prepare($sql);
    $requete->execute([$id]);
    return $requete->fetch() ?: null;
}