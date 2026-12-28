<?php
  require __DIR__ . '/../config/config.php';
  require __DIR__ . '/../app/autoload.php';
  require __DIR__ . '/../app/helpers.php';

  use App\Core\Request;
  use App\Core\Router;

  $routeur = new Router(require __DIR__ . '/../config/routes.php');
  $routeur->repartir(new Request());
