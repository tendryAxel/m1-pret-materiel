<?php
  require __DIR__ . '/../vendor/autoload.php';
  require_once __DIR__ . '/../config/config.php';
  require RACINE_APP . '/helpers.php';

  use App\Core\Request;
  use App\Core\Router;

  $routeur = new Router(require __DIR__ . '/../config/routes.php');
  $routeur->repartir(new Request());
