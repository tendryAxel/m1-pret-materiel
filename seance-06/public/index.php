<?php
require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/config.php';
require RACINE_APP . '/helpers.php';

Flight::set('flight.views.path', RACINE_APP . '/Views');

require __DIR__ . '/../config/routes.php';

Flight::map('notFound', function () {
  erreur(404, 'Je ne trouve pas cette page');
});

Flight::map('error', function (Throwable $error) {
  erreur(500, $error->getMessage());
});

Flight::start();
