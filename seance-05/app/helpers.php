<?php
function chemin_courant(): string
{
    $chemin = parse_url(Flight::request()->url, PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

function champ(string $source, string $cle): string
{
    $valeur = Flight::request()->{$source}[$cle] ?? '';
    return is_string($valeur) ? trim($valeur) : '';
}

function afficher(string $gabarit, array $donnees = [], string $titre = NOM_APPLICATION): void
{
    Flight::render($gabarit, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre]);
}

function erreur(int $code, string $message): never
{
    Flight::render('erreur', ['code' => $code, 'message' => $message], 'contenu');
    Flight::halt($code, Flight::view()->fetch('layout', ['titre' => 'Erreur ' . $code]));
    exit;
}

function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'success',
        'Prêté'      => 'warning',
        default      => 'danger',
    };
}

function url(string $chemin, array $parametres = []): string
{
    return $parametres ? $chemin . '?' . http_build_query($parametres) : $chemin;
}
