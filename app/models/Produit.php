<?php

class Produit {
    private $db;

    public function __construct() {
        $this->db = Flight::db();
    }

    public function parCategorie($idCategorie) {
        $requete = $this->db->prepare('SELECT * FROM produit WHERE categorie_id = ? ORDER BY id');
        $requete->execute([$idCategorie]);
        return $requete->fetchAll();
    }

    public function derniers($limite) {
        $requete = $this->db->prepare('SELECT * FROM produit ORDER BY id DESC LIMIT ?');
        $requete->bindValue(1, $limite, PDO::PARAM_INT);
        $requete->execute();
        return $requete->fetchAll();
    }

    public function find($id) {
        $sql = 'SELECT produit.*, categorie.nom AS categorie_nom
                FROM produit
                JOIN categorie ON categorie.id = produit.categorie_id
                WHERE produit.id = ?';
        $requete = $this->db->prepare($sql);
        $requete->execute([$id]);
        return $requete->fetch() ?: null;
    }
}
