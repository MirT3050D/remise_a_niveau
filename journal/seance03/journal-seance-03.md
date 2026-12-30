# Journal de la séance 3 : point d'entrée unique et routage

|                               |                                                |
| ----------------------------- | ---------------------------------------------- |
| **Numéro ETU**                | ETU003132                                      |
| **Nom et prénom**             | RAHAJARIJAONA Mir                              |
| **Date**                      | 27/12/2026                                     |
| **Durée réelle**              |                                                |
| **Dépôt public**              | <https://github.com/MirT3050D/remise_a_niveau> |
| **Chemin de ce journal**      | `journal/seance-03/journal-seance-03.md`       |
| **Dernier commit**            |                                                |
| **Système et version de PHP** | Windows 11 , PHP 8.2.12                        |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                                            | 1 | 2 | 3 | 4 |
| ----------------------------------------------------- | --- | --- | --- | --- |
| Lire une requête HTTP (méthode, chemin)               | ☐ | ☒ | ☐ | ☐ |
| Écrire une expression régulière simple                | ☐ | ☐ | ☒ | ☐ |
| Organiser du code en plusieurs fichiers               | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☒ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web                  | ☐ | ☒ | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| ----- | ------ | ----------------- | --------------------- | ---------------- |
|       | 1      |                   |                       |                  |
|       | 2      |                   |                       |                  |
|       | 3      |                   |                       |                  |
|       | 4      |                   |                       |                  |
|       | 5      |                   |                       |                  |
|       | 6      |                   |                       |                  |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre&#x20;**`/equipements`**&#x20;et&#x20;**`/equipements/`**&#x20;avant et après&#x20;**`rtrim`**&#x20;? Pourquoi&#x20;**`public/`**&#x20;est-il passé en racine du serveur plutôt que&#x20;**`seance-03/`**&#x20;?**

> Réponse :

**Partie 2 : que signifie l'opérateur&#x20;**`...`**&#x20;dans&#x20;**`$action(...)`**&#x20;? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse :

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse :

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse :

---

## 3. Tests du routeur (partie 4)

| Test                                     | Résultat observé | Conforme à l'attendu ? |
| ---------------------------------------- | ---------------- | ---------------------- |
| `GET /`                                  |                  |                        |
| `GET /equipements/`                      |                  |                        |
| `GET /equipements/3?q=x`                 |                  |                        |
| `GET /equipements/999`                   |                  |                        |
| `GET /equipements/abc`                   |                  |                        |
| `POST /equipements`                      |                  |                        |
| `GET /prets/3/retour`                    |                  |                        |
| `POST /prets/3/retour` (prêt déjà rendu) |                  |                        |
| `GET /index.php`                         |                  |                        |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour&#x20;**`/pret.sqlite`**&#x20;avec la base dans&#x20;**`public/` :
- **Codes obtenus pour&#x20;**`/src/db.php`**,&#x20;**`/templates/layout.php`**,&#x20;**`/data/pret.sqlite`**&#x20;avec la base remise dans&#x20;**`data/` :
- **Explication du risque** :
- **Règle d'architecture retenue** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 (1.2 `helpers.php`), niveau 1 (guidé)
- **Essai seul avant le prompt (durée, résultat)** : Blocage sur les deux fonctions PHP à placer dans les trous de `chemin_courant()`.
- **Prompt envoyé** : « J'aurais déjà besoin de ton aide ici, car je ne me souviens pas du tout de la fonction php qui doit être sur le `seance03/scr/helpers.php` »
- **Réponse retenue (résumé)** : Les deux fonctions sont `parse_url` (extrait le chemin sans la query string `?q=...`) et `rtrim` (supprime le `/` final tout en conservant celui du début). Signalement de la faute de frappe sur le dossier `scr/` à renommer en `src/`.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : À tester avec `/equipements/`, `/equipements/3?q=cam` et `/`.
- **Apprentissage (une phrase, avec vos mots)** : *(à compléter)*

### Échange n° 2

- **Partie / niveau** : Partie 1 (1.3 `config.php` et `db.php`), niveau 1 (guidé)
- **Essai seul avant le prompt (durée, résultat)** : Lecture de la consigne 1.3 sans comprendre le rôle de `src/config.php` ni pourquoi et comment n'ouvrir la connexion PDO qu'une seule fois.
- **Prompt envoyé** : « Peux-tu m'expliquer plus en détails ce qu'on attend vraiment sur cette partie je ne comprends pas vraiment le pourquoi et même le quoi : 1.3 Configuration et connexion... »
- **Réponse retenue (résumé)** : Explication des 3 constantes de `src/config.php` (`RACINE`, `DB_FILE`, `NOM_APPLICATION`) pour centraliser les réglages du projet au même endroit. Explication du déplacement de `inc/db.php` vers `src/db.php` et de l'utilisation d'une variable `static ?PDO $pdo = null;` dans `connecter()` pour ne créer l'objet PDO qu'au premier appel et réutiliser la même connexion ensuite (performance, mémoire, et nécessité pour les transactions). Rappel de placer `e()` dans `src/helpers.php` si souhaité.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : *(à compléter)*

### Échange n° 3

- **Partie / niveau** : Partie 2 (2.1 `routes.php` et 2.2 `router.php`), niveau 1 (guidé)
- **Essai seul avant le prompt (durée, résultat)** : Trous de `router.php` et `routes.php` partiellement remplis ; questionnement sur `$trouve` non définie et `erreur()` inconnue.
- **Prompt envoyé** : « Sur la partie 2.2, j'ai essayé de compléter les trous, et j'aimerais que tu vérifies ce que j'ai déjà fait, mais j'ai une question/remarque : la variable `$trouve` n'est pas définie au préalable, et on fait appel à une fonction `erreur` inconnue, est-ce que j'ai raté une consigne ou bien que dois-je faire ? »
- **Réponse retenue (résumé)** : Corrections `router.php` : `preg_match` (à la place de `isset`), `intval` dans `array_map`, `405` pour « Méthode non autorisée » (`404` conservé pour « Page introuvable »). Explication : `$trouve` est passée par référence à `preg_match()` qui la crée/remplit automatiquement ; `erreur()` est à définir dans `src/helpers.php` (version simple provisoire pour la Partie 2, version complète avec gabarit en Partie 3). Remarque bonus sur `routes.php` : remplacer `(q=)` et `(id=)` par `([0-9]+)` (ou `(\d+)`).
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : *(à compléter)*

### Échange n° 4

- **Partie / niveau** : Partie 2 (`routes.php` et `router.php`), niveau 1 (guidé)
- **Essai seul avant le prompt (durée, résultat)** : Difficulté à comprendre le fonctionnement de `preg_match` et des expressions régulières (regex).
- **Prompt envoyé** : « 1. je ne comprends pas du tout le `preg_match`, explique-moi avec des exemples concrets. 2. Même chose pour le regex »
- **Réponse retenue (résumé)** : Explication d'une regex en découpant `#^/equipements/([0-9]+)$#` symbole par symbole (`#`, `^`, `$`, `[0-9]+`, parenthèses capturantes `(...)`), avec tableau de tests. Explication de `preg_match($motif, $chemin, $trouve)` (valeur de retour `1`/`0`/`false`, remplissage de `$trouve[0]` et `$trouve[1]`, rôle de `array_shift($trouve)`).
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : *(à compléter)*

### Échange n° 5

- **Partie / niveau** : Partie 2 (`router.php`), niveau 1 (guidé)
- **Essai seul avant le prompt (durée, résultat)** : Reformulation personnelle du rôle de `preg_match`.
- **Prompt envoyé** : « Donc ceci renvoie un 1 car `$motif` et `$chemin` ont la même structure ? »
- **Réponse retenue (résumé)** : Confirmation : `preg_match` renvoie `1` dès que la chaîne `$chemin` respecte le modèle (la structure) décrit par `$motif`, et remplit en même temps `$trouve` avec les morceaux capturés entre parenthèses. Sinon elle renvoie `0`.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : *(à compléter)*

### Échange n° 6

- **Partie / niveau** : Partie 2 (2.3 `public/index.php` et `src/actions.php`), niveau 1 (guidé)
- **Essai seul avant le prompt (durée, résultat)** : `public/index.php` contient encore le code d'observation de la Partie 1.1 ; incompréhension sur la consigne « compléter les trous », le rôle de `actions.php` et la syntaxe d'inclusion.
- **Prompt envoyé** : « J'ai des questions concernant le 2.3 : 1. Il y a compléter les trous, mais je ne trouve rien à compléter dans `index.php`. 2. Que fait vraiment `actions.php` ? 3. Et par 'inclus', si j'ai raison, c'est `required_DIR` ? »
- **Réponse retenue (résumé)** : (1) « Compléter les trous » désigne ceux de 2.1 (`routes.php`) et 2.2 (`router.php`) ; dans `public/index.php` il faut remplacer le code de 1.1 par le chargement des fichiers et l'appel à `repartir()`. (2) `src/actions.php` regroupe les fonctions déclenchées par les routes (provisoires en P2 avec un simple `echo`, puis vraie logique métier + SQL + appel à `vue()` en P3). (3) La syntaxe exacte est `require __DIR__ . '/../src/...'` (et `$routes = require ...` pour récupérer le tableau retourné par `routes.php`).
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : *(à compléter)*

### Échange n° 7

- **Partie / niveau** : Partie 2 (2.3 `routes.php`, `actions.php`, `public/index.php`), niveau 1 (guidé)
- **Essai seul avant le prompt (durée, résultat)** : Vérification de la séparation des rôles entre `routes.php`, `actions.php` et `public/index.php`.
- **Prompt envoyé** : « 1. Je dois ajouter toutes les fonctions correspondant à toutes les actions dans `routes.php` ? 2. Mis à part l'inclusion, est-ce qu'il y a d'autres choses que je dois mettre dans `index.php` ? »
- **Réponse retenue (résumé)** : (1) Non : `routes.php` retourne uniquement le tableau des routes ; les 6 fonctions vont dans `src/actions.php`. (2) Non : en plus des `require` et de `$routes = require ...`, `public/index.php` ne contient que l'appel `repartir($_SERVER['REQUEST_METHOD'], chemin_courant(), $routes);` (aucune logique métier, ni SQL, ni HTML).
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : *(à compléter)*

### Échange n° 8

- **Partie / niveau** : Partie 3 (`src/helpers.php` et migration `actions.php` / `templates/`), niveau 2 (semi-guidé)
- **Essai seul avant le prompt (durée, résultat)** : Lecture du cahier des charges de la Partie 3 ; besoin de clarifier le rôle exact des 7 fonctions de `helpers.php` et la manière de migrer les anciennes pages.
- **Prompt envoyé** : « Dans le cahier des charges de la partie 03, peux-tu m'expliquer plus en détails ce qu'on attend, plus précisément sur chaque fonction de `helpers.php`. Et une autre question, donc je dois modifier tout le contenu de chaque page `.php` déjà réalisée car je ne peux plus y mettre la logique ? »
- **Réponse retenue (résumé)** : Détail des 7 fonctions de `src/helpers.php` : `e()`, `classe_etat()`, `url()`, `vue()` (avec `extract`, `ob_start`, `ob_get_clean` puis `layout.php`), `rediriger()`, `erreur()`, `chemin_courant()`. Explication de la migration : on ne réécrit pas tout, on découpe chaque ancienne page en deux — la logique/SQL va dans `src/actions.php` et le HTML pur (avec `url()` et `e()`) va dans `templates/*.php`.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : *(à compléter)*

### Échange n° 9

- **Partie / niveau** : Partie 3 (`src/helpers.php`), niveau 2 (semi-guidé)
- **Essai seul avant le prompt (durée, résultat)** : Fonction `e()` déjà présente dans `inc/db.php` (séance 2), à déplacer dans `helpers.php`.
- **Prompt envoyé** : « Est-ce que tu peux m'écrire la fonction `e()` dans `helper.php` ? »
- **Réponse retenue (résumé)** : Ajout de la fonction `e(?string $texte): string` (utilisant `htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8')`) dans `seance03/scr/helpers.php`. Rappel de supprimer le doublon dans `src/db.php` s'il y est encore.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : *(à compléter)*

### Échange n° 10

- **Partie / niveau** : Partie 3 (`src/helpers.php`), niveau 2 (semi-guidé)
- **Essai seul avant le prompt (durée, résultat)** : Définition du besoin : `classe_etat()` doit retourner la classe Bootstrap de couleur selon l'état.
- **Prompt envoyé** : « Maintenant, la fonction `classe_etat()`, elle doit retourner badge-couleur selon l'état »
- **Réponse retenue (résumé)** : Ajout de `classe_etat(string $etat): string` avec `match` dans `seance03/scr/helpers.php`, retournant `text-bg-info`, `text-bg-warning`, `text-bg-danger` (ou `text-bg-secondary` par défaut) pour être utilisée dans `<span class="badge <?= classe_etat($eq['etat']) ?>">`.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : *(à compléter)*

### Échange n° 11

- **Partie / niveau** : Partie 3 (`src/helpers.php` — fonction `url()`), niveau 2 (semi-guidé)
- **Essai seul avant le prompt (durée, résultat)** : Difficulté à comprendre l'intérêt et le fonctionnement de `url()`.
- **Prompt envoyé** : « Maintenant, peux-tu juste écrire dans la fenêtre de prompt la fonction `url()` et me l'expliquer, car je ne comprends pas vraiment »
- **Réponse retenue (résumé)** : Présentation de `url(string $chemin): string` (`return '/' . ltrim($chemin, '/');` ou avec une base si le projet est dans un sous-dossier) et explication de son intérêt : garantir un chemin propre qui commence par un seul `/`, centraliser la construction des liens (`href`, `action` de formulaire, redirections) et ne jamais écrire d'adresse `.php` en dur dans les gabarits.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : *(à compléter)*

### Échange n° 12

- **Partie / niveau** : Partie 3 (`src/helpers.php` — fonction `rediriger()`), niveau 2 (semi-guidé)
- **Essai seul avant le prompt (durée, résultat)** : Blocage sur la syntaxe d'envoi de l'en-tête HTTP de redirection.
- **Prompt envoyé** : « Et pour la fonction `rediriger`, je bloque sur l'envoi de l'en-tête HTTP »
- **Réponse retenue (résumé)** : Utilisation de `header('Location: ' . url($chemin));` suivi de `exit;` (type de retour `never`). Rappel que `header()` doit toujours être appelée avant tout affichage (`echo`, HTML).
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : *(à compléter)*

### Échange n° 13

- **Partie / niveau** : Partie 3 (`src/helpers.php` — fonction `vue()`), niveau 2 (semi-guidé)
- **Essai seul avant le prompt (durée, résultat)** : Difficulté à visualiser le fonctionnement de `extract`, `ob_start` et `ob_get_clean` dans `vue()`.
- **Prompt envoyé** : « Pour `vue`, j'aimerais que tu me donnes la fonction, mais que tu m'expliques avec un exemple, car je ne comprends pas encore vraiment »
- **Réponse retenue (résumé)** : Fonction `vue(string $gabarit, array $donnees = [], string $titre = ''): void` expliquée avec un exemple concret pas à pas (`action_liste()` → `extract` crée `$equipements` → `ob_start` capture `templates/liste.php` → `ob_get_clean` met le HTML dans `$contenu` → `templates/layout.php` affiche le squelette commun avec `<?= $contenu ?>`).
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : *(à compléter)*

### Échange n° 14

- **Partie / niveau** : Partie 3 (`src/helpers.php` — fonction `vue()`), niveau 2 (semi-guidé)
- **Essai seul avant le prompt (durée, résultat)** : Vérification de la compréhension du paramètre `$gabarit`.
- **Prompt envoyé** : « `$gabarit` c'est donc la page cible ? »
- **Réponse retenue (résumé)** : Confirmation : `$gabarit` est le nom (sans `.php`) du fichier template dans `templates/` à injecter dans `layout.php` (ex. `'liste'` → `templates/liste.php`, `'detail'` → `templates/detail.php`, `'erreur'` → `templates/erreur.php`).
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : *(à compléter)*

### Échange n° 15

- **Partie / niveau** : Partie 3 (`src/helpers.php` — fonction `erreur()`), niveau 2 (semi-guidé)
- **Essai seul avant le prompt (durée, résultat)** : Principe compris, demande du snippet pour gagner du temps.
- **Prompt envoyé** : « Maintenant, `erreur()`, celle-ci, je comprends mais juste pour gagner du temps »
- **Réponse retenue (résumé)** : Snippet de `erreur(int $code, string $message): never` appelant `http_response_code($code)`, `vue('erreur', ['code' => $code, 'message' => $message], "Erreur $code")` et `exit;`.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : *(à compléter)*

### Échange n° 16

- **Partie / niveau** : Partie 3 (migration complète `actions.php` + `templates/*.php`), niveau 2 (semi-guidé)
- **Essai seul avant le prompt (durée, résultat)** : Fonctions utilitaires de `helpers.php`, `config.php`, `db.php`, `routes.php`, `router.php` et `public/index.php` déjà mises en place.
- **Prompt envoyé** : « Maintenant, est-ce que tu peux déplacer la logique présente dans les fichiers PHP dans `templates/` et les mettre dans `actions.php` ? »
- **Réponse retenue (résumé)** : Migration de toute la logique métier/SQL/validation/transactions vers `scr/actions.php` (`action_accueil`, `action_liste`, `action_detail`, `action_formulaire`, `action_enregistrer`, `action_retour`). Transformation de `templates/list.php`, `templates/detail.php` et `templates/formulaire.php` en gabarits HTML purs (sans `connecter()`, `$_GET` ni `$_POST`, avec `url()`, `e()`, `classe_etat()`). Création de `templates/layout.php`, `templates/accueil.php` et `templates/erreur.php`. Signalement du dossier `scr/` à renommer en `src/` car `public/index.php` inclut `../src/...`.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : Vérification syntaxique `php -l` sur tous les fichiers modifiés/créés.
- **Apprentissage (une phrase, avec vos mots)** : *(à compléter)*

### Échange n° 17

- **Partie / niveau** : Partie 3 (`templates/layout.php`), niveau 2 (semi-guidé)
- **Essai seul avant le prompt (durée, résultat)** : Question de compréhension sur le contenu et le rôle de `templates/layout.php`.
- **Prompt envoyé** : « Qu'est-ce qu'il y a exactement dans `layout.php`, et à quoi est-ce qu'elle sert ? »
- **Réponse retenue (résumé)** : `templates/layout.php` contient tout le squelette HTML commun à chaque page (`<!DOCTYPE>`, `<head>`, `<title>`, Bootstrap CSS, `<header>`/`<nav>` avec lien actif via `chemin_courant()`, `<footer>`, `<script>` Bootstrap) et un emplacement `<?= $contenu ?>` au milieu où `vue()` injecte le gabarit de la page demandée. Il remplace à la fois `inc/header.php` et `inc/footer.php` de la séance 2.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : *(à compléter)*

### Échange n° 18

- **Partie / niveau** : Partie 4 (tests du routeur et codes HTTP attendus), niveau 2
- **Essai seul avant le prompt (durée, résultat)** : Reprise de la séance après interruption ; besoin d'un récapitulatif et d'une explication de la colonne « Code attendu ».
- **Prompt envoyé** : « Hey, j'aurais besoin que tu me rappelles un peu ce qu'on a déjà fait jusqu'ici. Je suis actuellement à la partie 4, et je ne comprends pas le "code attendu". »
- **Réponse retenue (résumé)** : Récapitulatif des Parties 1 à 3 déjà terminées (`public/index.php`, `src/config.php`, `src/db.php`, `src/helpers.php`, `src/routes.php`, `src/router.php`, `src/actions.php`, `templates/*.php`). Explication que « code attendu » désigne le **code de statut HTTP** (`200`, `404`, `405`, `409`…) que le serveur doit théoriquement renvoyer pour chaque requête, avec le tableau des 9 cas de test et comment les vérifier via `curl -i`.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : *(à compléter)*

### Échange n° 19

- **Partie / niveau** : Partie 4 (tests du routeur sous Windows PowerShell), niveau 2
- **Essai seul avant le prompt (durée, résultat)** : Exécution de `curl -i http://localhost:8000/equipements/3` ; PowerShell a lancé `Invoke-WebRequest` et demandé les paramètres de la cmdlet.
- **Prompt envoyé** : « C'est normal qu'après avoir exécuté `curl -i http://localhost:8000/equipements/3`, il me demande ensuite l'URI ? »
- **Réponse retenue (résumé)** : Sous Windows PowerShell 5.1, `curl` est un alias de `Invoke-WebRequest`, qui ne reconnaît pas l'option `-i`. Il faut utiliser `curl.exe` explicitement : `curl.exe -i http://localhost:8000/equipements/3` (et `curl.exe -i -X POST http://localhost:8000/equipements`).
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : *(à compléter)*

### Échange n° 20

- **Partie / niveau** : Outils SQLite (PHP PDO / terminal), niveau 1
- **Essai seul avant le prompt (durée, résultat)** : Oubli des commandes pour exécuter du SQL sur SQLite.
- **Prompt envoyé** : « Comment on fait déjà pour exécuter des commandes SQL pour sqlite ? »
- **Réponse retenue (résumé)** : Rappel des 3 méthodes : (1) en PHP avec PDO (`exec`, `query`, `prepare`/`execute`), (2) réinitialiser la base via `php init.php`, (3) depuis le terminal avec `sqlite3 data/pret.sqlite` ou une commande `php -r`.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : *(à compléter)*

### Échange n° 21

- **Partie / niveau** : Partie 5 (expérience : exposer la base dans `public/`), niveau 2
- **Essai seul avant le prompt (durée, résultat)** : Incompréhension de l'objectif et du déroulement des deux tests de la Partie 5.
- **Prompt envoyé** : « Je ne comprends pas trop sur la partie 5 : Relancez le serveur, puis ouvrez `http://localhost:8000/pret.sqlite` dans le navigateur... Essayez d'obtenir `/src/db.php`, `/templates/layout.php` et `/data/pret.sqlite`. »
- **Réponse retenue (résumé)** : Explication de l'expérience : le serveur web (`-t public`) sert directement tout fichier existant dans `public/`. Si `pret.sqlite` est dans `public/`, n'importe qui peut télécharger la base entière (code `200 OK`, fuite de toutes les données : noms, e-mails, prêts…). À l'inverse, `src/db.php`, `templates/layout.php` et `data/pret.sqlite` sont **hors de `public/`** : le serveur ne les expose pas et renvoie **`404`** (via le routeur). Règle d'architecture : tout fichier sensible (code source, configuration, mots de passe, base de données) doit rester **hors du dossier public**.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : *(à compléter)*

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| ---------------------- | ------------- | ---------- | ---------------- |
|                        |               |            |                  |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-03/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

>

**2. Pourquoi&#x20;**`public/`**&#x20;est-il le seul dossier exposé par le serveur ?**

>

**3. Que contient&#x20;**`$_SERVER['REQUEST_URI']`**&#x20;et comment isole-t-on le chemin ?**

>

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

>

**5. Quel est le rôle de&#x20;**`ob_start()`**&#x20;et&#x20;**`ob_get_clean()`**&#x20;dans la fonction&#x20;**`vue()`**&#x20;?**

>

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

>

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois limites de mon code actuel (pour la séance 4)** :
  1\.
  2\.
  3\.
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence                                            | 1 | 2 | 3 | 4 |
| ----------------------------------------------------- | --- | --- | --- | --- |
| Lire une requête HTTP (méthode, chemin)               | ☐ | ☐ | ☐ | ☐ |
| Écrire une expression régulière simple                | ☐ | ☐ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers               | ☐ | ☐ | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web                  | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [ ] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-03/` du dépôt public
- [ ] Captures dans `journal/seance-03/captures/`
- [ ] Sources placées dans `seance-03/`, commits poussés
- [ ] Tag `seance-03` créé et poussé
