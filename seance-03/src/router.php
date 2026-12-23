<?php
function motif_route(string $route): string
{
    $parties = preg_split(
        '/(\{[A-Za-z_][A-Za-z0-9_]*\})/',
        $route,
        -1,
        PREG_SPLIT_DELIM_CAPTURE
    );
    $motif = '';

    foreach ($parties as $partie) {
        if (preg_match('/^\{([A-Za-z_][A-Za-z0-9_]*)\}$/', $partie, $parametre) === 1) {
            $motif .= '(?P<' . $parametre[1] . '>\\d+)';
        } else {
            $motif .= preg_quote($partie, '#');
        }
    }

    return '#^' . $motif . '$#';
}

function repartir(string $methode, string $chemin, array $routes): void
{
    $chemin_connu = false;

    foreach ($routes as [$methode_route, $route, $action]) {
        $motif = motif_route($route);
        if (preg_match($motif, $chemin, $trouve) !== 1) {
            continue;
        }
        $chemin_connu = true;

        if ($methode_route !== $methode) {
            continue;
        }

        $parametres = [];
        foreach ($trouve as $nom => $valeur) {
            if (is_string($nom)) {
                $parametres[$nom] = (int) $valeur;
            }
        }
        $action(...$parametres);
        return;
    }

    if ($chemin_connu) {
        erreur(405, 'Méthode non autorisée pour cette adresse.');
        return;
    }
    erreur(404, 'Page introuvable.');
}
