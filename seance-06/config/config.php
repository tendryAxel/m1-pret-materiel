<?php

const RACINE = __DIR__ . "/..";
const RACINE_APP = RACINE . "/app";
define("DB_FILE", getenv("DB_FILE") ?: __DIR__ . "/../data/pret.sqlite");
const LOG_FILE = __DIR__ . "/../data/acces.log";
const NOM_APPLICATION = "equipement";
