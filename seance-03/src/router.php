<?php
function motif(string $route): string
{
    return '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>\d+)', $route) . '$#';
}

function repartir(string $methode, string $chemin, array $routes): void
{
    $chemin_connu = false;

    foreach ($routes as [$methode_route, $route, $action]) {
        if (preg_match(motif($route), $chemin, $trouve) !== 1) {
            continue;
        }
        $chemin_connu = true;

        if ($methode_route !== $methode) {
            continue;
        }

        $parametres = array_filter($trouve, 'is_string', ARRAY_FILTER_USE_KEY);
        $action(...array_map('intval', $parametres));
        return;
    }

    if ($chemin_connu) {
        erreur(405, 'Méthode non autorisée pour cette adresse.');
    }
    erreur(404, 'Page introuvable.');
}
