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
