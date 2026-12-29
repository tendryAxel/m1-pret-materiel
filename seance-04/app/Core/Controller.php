<?php
namespace App\Core;

class Controller
{
    protected static function vue(string $gabarit, array $donnees, string $titre)
    {
        extract($donnees);

        ob_start();
        require $gabarit;
        $contenu = ob_get_clean();
        include RACINE_APP . "/Views/layout.php";
    }

    public static function erreur(int $code, string $message)
    {
        http_response_code($code);
        self::vue(
            RACINE_APP . "/Views/erreur.php",
            [
                "message" => $message,
                "code" => $code,
            ],
            "Erreur"
        );
        exit();
    }

    protected static function rediriger(string $chemin)
    {
        header("Location: " . $chemin);
        exit();
    }

    protected static function json(array $data) {
        header('Content-Type: application/json;');
        echo json_encode($data, JSON_PRETTY_PRINT);
        exit();
    }
}
