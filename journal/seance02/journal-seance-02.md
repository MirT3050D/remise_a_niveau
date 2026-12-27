# Journal de la séance 2 : PHP à l'ancienne et SQLite

|                               |                                                |
| ----------------------------- | ---------------------------------------------- |
| **Numéro ETU**                | ETU003132                                      |
| **Nom et prénom**             | RAHAJARIJAONA Mir                              |
| **Date**                      | 22/12/2026                                     |
| **Durée réelle**              |                                                |
| **Dépôt public**              | <https://github.com/MirT3050D/remise_a_niveau> |
| **Chemin de ce journal**      | `journal/seance-02/journal-seance-02.md`       |
| **Dernier commit**            |                                                |
| **Système et version de PHP** | Windows , PHP 8.2.12                           |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                             | 1 | 2 | 3 | 4 |
| -------------------------------------- | --- | --- | --- | --- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO         | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées                     | ☐ | ☒ | ☐ | ☐ |
| Traitement d'un formulaire POST        | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS             | ☒ | ☐ | ☐ | ☐ |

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
|       | 7      |                   |                       |                  |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre&#x20;**`php init.php`**&#x20;lancé une première fois et une seconde fois ? Quel rôle joue&#x20;**`PDO::ERRMODE_EXCEPTION`**&#x20;? Pourquoi le fichier&#x20;**`.sqlite`**&#x20;n'est-il pas versionné ?**

> Réponse :

**Partie 2 : quelle différence entre&#x20;**`<?= ... ?>`**&#x20;et&#x20;**`<?php echo ... ?>`**&#x20;? Pourquoi&#x20;**`(int)`**&#x20;devant&#x20;**`$eq['id']`**&#x20;?**

> Réponse :

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse :

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre&#x20;**`include`**&#x20;et&#x20;**`require`**&#x20;? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse :

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse :

---

## 3. Tests du formulaire (partie 3)

| Test                                                                             | Résultat observé | Conforme au cahier des charges ? |
| -------------------------------------------------------------------------------- | ---------------- | -------------------------------- |
| Formulaire vide                                                                  |                  |                                  |
| E-mail invalide                                                                  |                  |                                  |
| Retour antérieur à la sortie                                                     |                  |                                  |
| Prêt valide : prêt enregistré, état de l'équipement modifié                      |                  |                                  |
| Actualisation (F5) après enregistrement                                          |                  |                                  |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement |                  |                                  |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :
- **Recherche normale** (valeur saisie et résultat) :
- **Recherche&#x20;**`' OR '1'='1` : requête obtenue, résultat affiché, explication :
- **Correction appliquée** (copiez la ligne de code) :
- **Résultat après correction** :

### Expérience B : faille XSS

- **Ligne de code sans échappement** :
- **Valeur enregistrée** :
- **Comportement observé dans la page** :
- **Explication** :
- **Correction appliquée et résultat** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 (1.1, 1.2, 1.3) et Partie 2, niveau 1 (guidé)
- **Essai seul avant le prompt** (durée, résultat) : Partie 1.1 (`schema.sql`) complétée (4 trous corrects, 1 erreur sur `FOREIGN KEY` au lieu de `REFERENCES`). Parties 1.2 (`inc/db.php`), 1.3 (`init.php`) et 2 (`list.php`) non résolues.
- **Prompt envoyé** : « Je suis actuellement à la partie 1 où je dois compléter les trous, et pour la partie 1, j'ai fini, mais corrige moi si j'ai eu faux, et pour la partie 2, je ne connais vraiment pas les réponses (TP-seance-02-php-sqlite.md), peux-tu m'aider pour cela ? »
- **Réponse retenue** (résumé) : Correction de `schema.sql` (`REFERENCES equipements(id)` au lieu de `FOREIGN KEY equipements (id)`). Explication des trous pour `inc/db.php` (`sqlite`, `ERRMODE_EXCEPTION`, `FETCH_ASSOC`), `init.php` (`exec`, `fetchColumn`) et `list.php` (`query`, `fetchAll`, `e`, `e`, `etat`). Remarque sur les liens `.list` à remplacer par `.php` dans `list.php`.
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : À faire après mise à jour des fichiers et exécution de `php init.php`
- **Apprentissage** (une phrase, avec vos mots) : *(à compléter)*

### Échange n° 2

- **Partie / niveau** : Partie 5 (`inc/header.php`), niveau 2 (semi-guidé)
- **Essai seul avant le prompt** : Utilisation de `basename(__FILE__)` dans `inc/header.php`, ce qui retournait toujours `header.php` au lieu du nom de la page appelante.
- **Prompt envoyé** : « Regarde ce fichier (`inc/header.php`), j'ai mis le nom du fichier en echo, puis je le compare pour savoir le link active, maintenant, mon problème c'est que je l'utilise en include dans d'autres fichiers donc le nom du fichier sera toujours `header.php` mais non celui qui l'include, comment puis-je régler cela ? »
- **Réponse retenue** : `__FILE__` désigne toujours le fichier où la constante est écrite (`header.php`). Deux solutions : (1) utiliser `basename($_SERVER['SCRIPT_NAME'])` qui retourne le script exécuté par le serveur, ou (2) définir une variable (ex. `$pageActive`) avant le `require`/`include` de `header.php` (utile aussi pour `detail.php` et le `<title>`). Retirer le `echo $filename;` de débogage.
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : À tester dans le navigateur sur `index.php`, `list.php` et `formulaire.php`
- **Apprentissage** : *(à compléter)*

### Échange n° 3

- **Partie / niveau** : Partie 5 (question du journal), niveau 2 (semi-guidé)
- **Essai seul avant le prompt** :
- **Prompt envoyé** : « Quelle est la différence entre `include` et `require`, et quand est-ce que je dois utiliser l'un ou l'autre ? »
- **Réponse retenue** : Les deux insèrent et exécutent un fichier PHP. La différence est le comportement en cas de fichier introuvable : `include` émet un avertissement (`Warning`) et continue l'exécution ; `require` déclenche une erreur fatale (`Fatal error`) et stoppe le script. On utilise `require` (ou `require_once`) pour les fichiers indispensables (`inc/db.php`, fonctions, config) et `include` pour les fragments optionnels.
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** : *(à compléter)*

### Échange n° 4

- **Partie / niveau** : Partie 5 (factorisation avec `include`/`require`), niveau 2 (semi-guidé)
- **Essai seul avant le prompt** :
- **Prompt envoyé** : « Peux-tu m'expliquer encore plus sur cette partie là, où le titre change et l'intérêt de ce code : `$titre = 'Équipements'; $pageActive = 'list'; require __DIR__ . '/inc/header.php';` »
- **Réponse retenue** : En PHP, un fichier inclus avec `require` partage les mêmes variables que la page appelante. Définir `$titre` et `$pageActive` avant le `require` permet d'utiliser **un seul** `inc/header.php` pour tout le site tout en changeant dynamiquement la balise `<title>` (affichée dans l'onglet du navigateur) et le lien `active` de la barre de navigation. Rôle de `__DIR__` pour un chemin absolu fiable, et rappel des limites de ce partage implicite de variables (fragile si une variable est oubliée ou renommée).
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** : *(à compléter)*

### Échange n° 5

- **Partie / niveau** : Partie 2 / Partie 6 (sécurité XSS), niveau 1–2
- **Essai seul avant le prompt** :
- **Prompt envoyé** : « C'est quoi l'échappement de l'affichage ? »
- **Réponse retenue** : L'échappement HTML consiste à transformer les caractères spéciaux du HTML (`<`, `>`, `"`, `'`, `&`) en entités inoffensives (`&lt;`, `&gt;`, `&quot;`, etc.) avant d'afficher une donnée dans la page, grâce à `htmlspecialchars()` (encapsulé dans la fonction `e()` de `inc/db.php`). Cela force le navigateur à afficher le texte tel quel au lieu de l'interpréter comme du code HTML/JavaScript, ce qui protège contre les failles XSS.
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** : *(à compléter)*

### Échange n° 6

- **Partie / niveau** : Partie 5 (factorisation avec `include`/`require`), niveau 2 (semi-guidé)
- **Essai seul avant le prompt** : Déjà extrait `<header>` dans `inc/header.php` et `<footer>` dans `inc/footer.php`, avec `$titre` et `$pageActive` définis dans `list.php`, `detail.php` et `formulaire.php`.
- **Prompt envoyé** : « Bon, peux-tu m'expliquer la partie 5 avec des exemples, car je ne comprends pas vraiment, par rapport à ce que j'ai fait ? »
- **Réponse retenue** : Ce qui est déjà bon (extraction de `<header>` et `<footer>`, passage de `$titre` et `$pageActive`). Ce qui reste à corriger pour terminer la Partie 5 : (1) `<title>` est actuellement dans `<header>` (donc dans `<body>`) au lieu d'être dans `<head>` ; (2) `<!DOCTYPE html>`, `<head>`, les `<link>` CSS et la fin (`<script>` Bootstrap, `</body>`, `</html>`) sont encore dupliqués dans `list.php`, `detail.php` et `formulaire.php` — ils doivent passer dans `inc/header.php` et `inc/footer.php`. (3) `$filename = basename($_SERVER['SCRIPT_NAME']);` est devenu inutile dans `inc/header.php`, et `index.php` est encore vide.
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** : *(à compléter)*

### Échange n° 7

- **Partie / niveau** : Partie 6 (Expérience A : injection SQL, Expérience B : XSS), niveau 2 (semi-guidé)
- **Essai seul avant le prompt** : Formulaire de recherche en GET et concaténation SQL déjà en place dans `list.php` (`rechercheDesignation`), `detail.php` affiche déjà `emprunteur` sans échappement.
- **Prompt envoyé** : « et concernant la partie 6 »
- **Réponse retenue** : Analyse de la Partie 6 sur le code existant : (A) dans `list.php`, la requête utilise des guillemets doubles (`"%$designation%"`), donc `' OR '1'='1` ne déclenche pas l'injection tel quel — il faut soit utiliser des apostrophes simples `'...'`, soit tester `" OR "1"="1`, puis corriger avec `prepare()`/`execute()`. (B) dans `detail.php`, `emprunteur` n'est pas échappé (faille XSS prête à être testée), mais dans `formulaire.php`, `savePret()` utilise encore une concaténation SQL : les apostrophes de `<script>alert('XSS')</script>` vont casser l'`INSERT` tant que `savePret()` n'est pas passé en requête préparée. Illustration concrète de la complémentarité entre requête préparée (protège la BDD) et échappement HTML `e()` (protège le navigateur).
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** : *(à compléter)*

### Échange n° 8

- **Partie / niveau** : Partie 4 / Partie 7 (défi A retour de prêt), débogage `formulaire.php` et `detail.php`
- **Essai seul avant le prompt** : Soupçon d'un bug d'auto-incrément dans `savePret()` car `$prets[$i]['id']` restait toujours à `4` dans `detail.php`.
- **Prompt envoyé** : « Est-ce que tu peux vérifier la fonction `savePret` dans `formulaire.php`, je pense qu'il y a une erreur d'insertion d'ID, car à chaque fois l'id du prêt reste 4. »
- **Réponse retenue** : Le problème ne vient pas de `savePret()` mais de la requête SQL dans `detail.php` : `SELECT * FROM prets JOIN equipements ...` retourne deux colonnes nommées `id`. En mode `FETCH_ASSOC`, la deuxième (`equipements.id`, ex. `4`) écrase la première (`prets.id`). Correction : lister les colonnes ou utiliser un alias (`prets.id AS pret_id`) et utiliser `$prets[$i]['pret_id']`. Remarques complémentaires sur `formulaire.php` (requête préparée, transaction avec le même `$pdo`, `$check_email === false`, `exit;` après `header()`).
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** : *(à compléter)*

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| ---------------------- | ------------- | ---------- | ---------------- |
|                        |               |            |                  |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

>

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

>

**3. Rôle de&#x20;**`htmlspecialchars`**, et faille évitée**

>

**4. Pourquoi rediriger après un POST réussi ?**

>

**5. Différence entre&#x20;**`include`**&#x20;et&#x20;**`require`

>

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

>

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1\.
  2\.
  3\.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
