<?php
use App\Controllers\AccueilController;
use App\Controllers\EquipementController;
use App\Controllers\PretController;

Flight::route('GET /', [AccueilController::class, 'index']);
Flight::route('GET /equipements', [EquipementController::class, 'liste']);
Flight::route('GET /api/equipements', [EquipementController::class, 'jsonList']);
Flight::route('GET /api/equipements/@id:\\d+', [EquipementController::class, 'jsonDetail']);
Flight::route('GET /equipements/@id:\\d+', [EquipementController::class, 'detail']);
Flight::route('GET /prets/nouveau', [PretController::class, 'formulaire']);
Flight::route('POST /prets/nouveau', [PretController::class, 'enregistrer']);
Flight::route('POST /prets/@id:\d+/retour', [PretController::class, 'retour']);
