<?php

class ErreurController extends Controller {
    public function introuvable() {
        Flight::response()->status(404);
        $this->page('erreur404', ['titre' => 'Page introuvable']);
    }
}
