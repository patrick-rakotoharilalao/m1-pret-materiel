<?php

namespace App\Core;

class Router
{
    public function __construct(private array $routes)
    {
    }

    public function repartir(Request $request): void
    {
        $chemin_connu = false;

        foreach ($this->routes as [$methode_route, $motif, $action]) {
            if (preg_match($motif, $request->chemin(), $trouve) !== 1) {
                continue;
            }
            $chemin_connu = true;

            if ($methode_route !== $request->methode()) {
                continue;
            }

            array_shift($trouve);
            [$classe, $methode] = $action;
            $controleur = new $classe($request);
            $controleur->$methode(...array_map('intval', $trouve));
            return;
        }

        if ($chemin_connu) {
            erreur(405, 'Méthode non autorisée pour cette adresse.');
        }
        erreur(404, 'Page introuvable.');
    }
}
