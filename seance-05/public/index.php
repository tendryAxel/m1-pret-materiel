<?php
require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/config.php';
require RACINE_APP . '/helpers.php';

Flight::set('flight.views.path', RACINE_APP . '/Views');

require __DIR__ . '/../config/routes.php';

Flight::map('error', function (Throwable $error) {
  Flight::response()->clear();
  Flight::response()->status(500);

  Flight::render('layout', ['titre' => 'Error', 'contenu' => $error->getMessage()]);

  Flight::render("erreur", [
    'code' => '500',
    'message' => 'Something went wrong. Please try again later.',
  ], 'content');
});

Flight::start();
