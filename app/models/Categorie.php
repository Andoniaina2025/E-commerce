<?php

class Categorie {
    private $db;

    public function __construct() {
        $this->db = Flight::db();
    }

    public function all() {
        $requete = $this->db->query('SELECT * FROM categorie ORDER BY id');
        return $requete->fetchAll();
    }

    public function find($id) {
        $requete = $this->db->prepare('SELECT * FROM categorie WHERE id = ?');
        $requete->execute([$id]);
        return $requete->fetch() ?: null;
    }
}
