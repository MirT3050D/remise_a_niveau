<?php
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'text-bg-info',
        'Prêté' => 'text-bg-warning',
        'En panne' => 'text-bg-danger',
        default => 'text-bg-secondary',
    };
}

function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}
function url(string $chemin = '/'): string
{
    return '/' . ltrim($chemin, '/');
}

function rediriger(string $chemin): never
{
    header('Location: ' . url($chemin));
    exit;
}

function vue(string $gabarit, array $donnees = [], string $titre = ''): void
{
    extract($donnees);
    ob_start();
    require RACINE . "/templates/$gabarit.php";
    $contenu = ob_get_clean();
    require RACINE . '/templates/layout.php';
}

function erreur(int $code, string $message): never
{
    http_response_code($code);
    vue('erreur', [
        'code' => $code,
        'message' => $message,
    ], "Erreur $code");
    exit;
}