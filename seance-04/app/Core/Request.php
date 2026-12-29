<?php
namespace App\Core;

class Request
{
    public string $methode;
    public string $chemin;

    public function __construct() {
        $this->methode = $_SERVER['REQUEST_METHOD'];
        $this->chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
        $this->chemin = $this->chemin === '/' ? '/' : rtrim($this->chemin, '/');
    }

    public static function get(string $cle): string|false
    {
        if (!array_key_exists($cle, $_GET)) {
            return false;
        }
        $value = $_GET[$cle];
        $value = trim($value);
        $value = urldecode($value);

        return $value;
    }

    public static function post(string $cle): string|false
    {
        if (!array_key_exists($cle, $_POST)) {
            return false;
        }
        $value = $_POST[$cle];
        $value = trim($value);
        $value = htmlspecialchars($value);

        return $value;
    }
}