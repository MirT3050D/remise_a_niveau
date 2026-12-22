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

- **Partie / niveau** :
- **Essai seul avant le prompt** :
- **Prompt envoyé** :
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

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
