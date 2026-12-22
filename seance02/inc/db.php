<?php
const DB_FILE = __DIR__ . '/../data/pret.sqlite';

function connecter(): PDO
{
//     sqlite
// C'est le nom du pilote PDO (le DSN complet devient 'sqlite:' . DB_FILE).
    $pdo = new PDO('sqlite:' . DB_FILE);
//     ERRMODE_EXCEPTION
// Demande à PDO de lever une exception PHP dès qu'une erreur SQL survient, au lieu d'échouer silencieusement.
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
//     FETCH_ASSOC
// Permet de récupérer chaque ligne sous forme de tableau associatif ($eq['reference']), plus propre et sans doublons d'index numériques.
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');
    return $pdo;
}

// Échappe un texte avant affichage dans une page HTML
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}