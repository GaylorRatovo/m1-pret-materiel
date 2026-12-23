<?php
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

function erreur(int $code, string $message): never
{
    http_response_code($code);
    echo "Erreur $code : $message";
    exit;
}
