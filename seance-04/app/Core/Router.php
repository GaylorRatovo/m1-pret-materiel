<?php
namespace App\Core;

class Router
{
    public function __construct(private array $routes)
    {
    }

    public function repartir(Request $requete): void
    {
        $chemin_connu = false;

        foreach ($this->routes as [$methode, $route, [$classe, $action]]) {
            if (preg_match($this->motif($route), $requete->chemin(), $trouve) !== 1) {
                continue;
            }
            $chemin_connu = true;

            if ($methode !== $requete->methode()) {
                continue;
            }

            $parametres = array_filter($trouve, 'is_string', ARRAY_FILTER_USE_KEY);
            (new $classe($requete))->$action(...array_map('intval', $parametres));
            return;
        }

        $controleur = new Controller($requete);
        if ($chemin_connu) {
            $controleur->erreur(405, 'Méthode non autorisée pour cette adresse.');
        }
        $controleur->erreur(404, 'Page introuvable.');
    }

    private function motif(string $route): string
    {
        return '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>\d+)', $route) . '$#';
    }
}
