# Journal de la séance 4 : MVC fait maison

|                               |                                                 |
| ----------------------------- | ----------------------------------------------- |
| **Numéro ETU**                | ETU003132                                       |
| **Nom et prénom**             | RAHAJARIJAONA Mir                               |
| **Date**                      | 30/12/2026                                      |
| **Durée réelle**              |                                                 |
| **Dépôt public**              | <https://github.com/MirT3050D/remise_a_niveau/> |
| **Chemin de ce journal**      | `journal/seance-04/journal-seance-04.md`        |
| **Dernier commit**            |                                                 |
| **Système et version de PHP** | Windows 10 PHP 8.2.12                           |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                                                | 1 | 2 | 3 | 4 |
| --------------------------------------------------------- | --- | --- | --- | --- |
| Écrire une classe PHP (méthodes, propriétés, `static`)    | ☐ | ☐ | ☒ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☒ | ☐ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur                         | ☐ | ☐ | ☒ | ☐ |
| Écrire un test automatisé simple                          | ☐ | ☒ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches           | ☐ | ☒ | ☐ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées                                         | Difficulté rencontrée                                                                                                                                          | Solution trouvée                                                                                                                                                                                                    |
| ----- | ------ | --------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| 21:30 | 1      | Créer les fonctions avec leurs requette SQL corespondante | Connaitre la strucutre de la table equipement La différence entre fetchAll() et fetch() Trouver la bonne requette SQL pour al dernière fonction                | Ouvrir le Shell SQLITE et executer schema.equipements Faire une recherche google sur la différence Contruire d'abord une première requette et demandé à l'IA si elle est juste                                      |
| 22:01 | 2      | Créer l'autoloader et modifié index.php                   | Compréhension des fonctions du fichier autloader.php Compréhension du fonctionnnements d'autoloader pour compléter les trous Complétion du trou dans index.php | Effectuer une recherche sur internet concerant ces fonctions Demandé à l'IA si mon essaie était correcte , puis la corriger en cas d'erreur et expliquer le fonctionnement Demandé à l'IA après avoir testé en vain |
|       | 3      |                                                           |                                                                                                                                                                |                                                                                                                                                                                                                     |
|       | 4      |                                                           |                                                                                                                                                                |                                                                                                                                                                                                                     |
|       | 5      |                                                           |                                                                                                                                                                |                                                                                                                                                                                                                     |
|       | 6      |                                                           |                                                                                                                                                                |                                                                                                                                                                                                                     |

### Questions posées par le TP

**Partie 1 : que signifie&#x20;**`static`**&#x20;devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre&#x20;**`self::`**&#x20;et&#x20;**`$this->`**&#x20;?**

> Réponse : static signifie que la fonciton n'est pas rattaché  la classe , et qu'elle n'a pas beosin d'une instance de la classe pour l'appeller. <br />$this-> ramène à attrbitu de la classe, alors que self ramène à la classe elle même

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : Il l'appelle au moment où on appelle la classe, c'est à dire avec un lazy loading. Il ne pourra alors pas retrouver la classe

**Partie 3 : pourquoi la méthode&#x20;**`erreur()`**&#x20;du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse :

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse :

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse :

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test                                                        | Résultat observé                | Conforme à l'attendu ? |   |   |
| ----------------------------------------------------------- | ------------------------------- | ---------------------- | --- | --- |
| Nombre de vérifications écrites et nombre réussies          |                                 |                        |   |   |
| `grep -rn "Database" app/Controllers app/Views`             |                                 |                        |   |   |
| \`grep -rnE "echo                                           | \<html                          | \<div" app/Models\`    |   |   |
| \`grep -rnE "$\_GET                                         | $\_POST" app/Models app/Views\` |                        |   |   |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) |                                 |                        |   |   |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** :
- **Même modification dans la séance 2 : fichiers concernés** :
- **Conclusion sur la séparation des responsabilités** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 1 / 1 
- **Essai seul avant le prompt (durée, résultat)** : 0mn 
- **Prompt envoyé** : SELECT etat, count(id GROUP BY etat ) FROM équipements&#x20;

  I don't know if you understand what am I trying to do here
- **Réponse retenue (résumé)** : GROUP BY se met à la fin mais non dans count(), même si on peux mettre des conditions dans count()
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : relecture de la requette SQL
- **Apprentissage (une phrase, avec vos mots)** : GROUP BY se met à la fin , et regroupe toutes les lignes qui ont le même BY \*\*\* très utile dans count()

### Échange n° 2

- **Partie / niveau** : 2/1
- **Essai seul avant le prompt (durée, résultat)** : 10 mn, algorithme pas conforme à la demande
- **Prompt envoyé** : Alors là, pour être honnête je n'ai pas vraiment compris, j'ai juste fait comme ça parceque App avec la recherche collait bien,mais je ne sais pas trop pourquoi, est ce que tu peux m'expliquer pourqoi app, et pourquoi / et expliquer le fonction du autoloader
- **Réponse retenue (résumé)** : Explication des fonctions et du fonctionnement global du fichier
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : Code sans erreur
- **Apprentissage (une phrase, avec vos mots)** : J'iai appris le fonctionnement de start_with(), de str_replace , de l'utilité d'un autoloader et de la signification de \\\\

### Échange n° 1

- **Partie / niveau** : 2 / 1 
- **Essai seul avant le prompt (durée, résultat)** : 5mn, rien
- **Prompt envoyé** : Bon, pareil pour celui de 2.2, alors ici, non seulement je ne connais pas la réponse, mais je ne comprends pas certaines choses

  1\. Déjà, j'ai juste copié le contenu de router.php dans Router.php en la transformant en classe (je ne sais pas si c'est ce que je devrais faire, ou bien, j'ai pas suivi des instructions)

  2\. Dans index.php, on fait appelle à un contructeur de Router

  &#x20;  a. Je ne me souviens plus comment on crée un constructeur en php

  &#x20;  b. pourquoi l'argument de ce dernier est comme cela

  3\. Et que fait exactement router et index ici?
- **Réponse retenue (résumé)** : Il fallait regarder plus artentivement le fichier pour remarquer que certain éléments déjà présente était la réponse même, et que le router a besoins de toutes les routes pour effectué sa tâche
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : Code sans erreur et fonctonnel
- **Apprentissage (une phrase, avec vos mots)** : prendre le temps de bien analyser un fichier, l'utilisation d'un routeur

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
- **Résultat** (captures dans `journal/seance-04/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

>

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

>

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

>

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

>

**5. Différence entre une méthode&#x20;**`static`**&#x20;et une méthode d'instance, avec un exemple de chaque dans l'application**

>

**6. Deux limites de ce MVC fait maison**

>

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1\.
  2\.
  3\.
- **Question à poser en début de séance 5** :

### Niveau perçu après la séance

| Compétence                                                | 1 | 2 | 3 | 4 |
| --------------------------------------------------------- | --- | --- | --- | --- |
| Écrire une classe PHP (méthodes, propriétés, `static`)    | ☐ | ☐ | ☐ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur                         | ☐ | ☐ | ☐ | ☐ |
| Écrire un test automatisé simple                          | ☐ | ☐ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches           | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [ ] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-04/` du dépôt public
- [ ] Captures dans `journal/seance-04/captures/`
- [ ] Sources placées dans `seance-04/`, commits poussés
- [ ] Tag `seance-04` créé et poussé
