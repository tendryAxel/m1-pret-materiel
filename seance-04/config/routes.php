<?php

use App\Controllers\AccueilController;

require RACINE_APP . '/autoload.php';

return [
    ['GET',  '#^/$#',                       [AccueilController::class, 'index']],
    ['GET',  '#^/equipements$#',            'action_liste'],
    ['GET',  '#^/equipements/\d+$#',        'action_detail'],
    ['GET',  '#^/prets/nouveau$#',          'action_formulaire'],
    ['POST', '#^/prets/nouveau$#',          'action_enregistrer'],
    ['POST', '#^/prets/\d+/retour$#',       'action_retour'],
];
