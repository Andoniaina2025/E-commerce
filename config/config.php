<?php

define('BASE_PATH', dirname(__DIR__));

Flight::path(__DIR__ . '/../app/models');
Flight::path(__DIR__ . '/../app/controllers');
require __DIR__ . '/../app/models/produit.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

Flight::map('notFound', function () {
    (new ErreurController())->introuvable();
});