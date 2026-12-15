<?php

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/helpers.php';
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../config/route.php';
Flight::set('flight.handle_errors', false);
Flight::start();
