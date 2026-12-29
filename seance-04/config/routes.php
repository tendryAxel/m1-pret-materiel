<?php

use App\Controllers\AccueilController;
use App\Controllers\EquipementController;
use App\Controllers\PretController;

require RACINE_APP . '/autoload.php';

return [
    ['GET',  '#^/$#',                       [AccueilController::class, 'index']],
    ['GET',  '#^/equipements$#',            [EquipementController::class, 'liste']],
    ['GET',  '#^/api/equipements$#',            [EquipementController::class, 'jsonList']],
    ['GET',  '#^/equipements/\d+$#',        [EquipementController::class, 'detail']],
    ['GET',  '#^/prets/nouveau$#',          [PretController::class, 'formulaire']],
    ['POST', '#^/prets/nouveau$#',          [PretController::class, 'enregistrer']],
    ['POST', '#^/prets/\d+/retour$#',       [PretController::class, 'retour']],
];
