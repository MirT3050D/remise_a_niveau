# Préparation de la séance 2 : installation de PHP

|                                                |                        |
| ---------------------------------------------- | ---------------------- |
| **Numéro ETU**                                 | ETU003132              |
| **Système** (Windows, macOS, Linux et version) | Windows 11             |
| **Méthode d'installation**                     | XAMPP (`C:\xampp\php`) |
| **Durée de l'installation**                    | 0 (Déjà présente)      |

## Résultats des tests

**Test 1,&#x20;**`php -v`**&#x20;:**

```text
PHP 8.2.12 (cli) (built: Oct 24 2023 21:15:15) (ZTS Visual C++ 2019 x64)
Copyright (c) The PHP Group
Zend Engine v4.2.12, Copyright (c) Zend Technologies
```

**Test 2, extensions :**

```text
mbstring
pdo_sqlite
sqlite3
```

**Test 3,&#x20;**`php test.php`**&#x20;:**

```text
PHP 8.2.12 fonctionne
SQLite OK : Aina
```

**Test 4, serveur intégré**  : Oui&#x20;

## Difficultés rencontrées

| Message d'erreur exact | Cause trouvée | Solution appliquée |
|---|---|---|
| Aucune difficulté rencontrée | — | — |

## Usage de l'IA (si utilisée)

- **Question 1** : Vérification de la ligne `extension_dir` dans `C:\xampp\php\php.ini` (`extension_dir="C:\xampp\php\ext"`).
  - **Réponse retenue** : La ligne est déjà active et correcte pour XAMPP ; aucune modification supplémentaire nécessaire.
  - **Vérification effectuée** : Exécution des tests `php -v`, `php -m` et `php test.php` avec succès.
- **Question 2** : Génération de ce compte rendu `preparation-php.md` à partir du modèle fourni.
  - **Vérification effectuée** : Relu et basé sur les sorties réelles du terminal.
