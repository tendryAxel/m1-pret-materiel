<?php
  require "../src/helpers.php";
  require "../src/router.php";
  require "../src/actions.php";

  $method = $_SERVER['REQUEST_METHOD'];
  $url = chemin_courant();
  $routes = require '../src/routes.php';
  repartir($method, $url, $routes);