<?php
namespace App\Core;
class Router
{
    function __construct(array $route)
    {
        throw new \Exception('Not implemented');
    }
    function repartir(string $methode, string $chemin, array $routes): void
    {
        $chemin_connu = false;

        foreach ($routes as [$methode_route, $motif, $action]) {
            if (preg_match($motif, $chemin, $trouve) !== 1) {
                continue;
            }
            $chemin_connu = true;

            if ($methode_route !== $methode) {
                continue;
            }

            array_shift($trouve);
            $action(...array_map('intval', $trouve));
            return;
        }

        if ($chemin_connu) {
            erreur(405, 'Méthode non autorisée pour cette adresse.');
        }
        erreur(404, 'Page introuvable.');
    }

    function ecrireLog(string $method, string $chemin, string $code, string $fichier)
    {
        $date = date('Y-m-d H:i:s');
        $line = sprintf("[%s], %s, '%s', %s\n", $date, $method, $chemin, $code);

        file_put_contents($fichier, $line, FILE_APPEND | LOCK_EX);
    }
}
