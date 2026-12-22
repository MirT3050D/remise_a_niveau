# Journal de la séance 1 : HTML, CSS et Bootstrap

|                          |                                                |
| ------------------------ | ---------------------------------------------- |
| **Numéro ETU**           | ETU003132                                      |
| **Nom et prénom**        | RAHAJRIJAONA Mir                               |
| **Date**                 | 21/12/2026                                     |
| **Durée réelle**         | 7h                                             |
| **Dépôt public**         | <https://github.com/MirT3050D/remise_a_niveau> |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md`       |
| **Dernier commit**       |                                                |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                        | 1 | 2 | 3 | 4 |
| --------------------------------- | --- | --- | --- | --- |
| Structure d'une page HTML         | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML                   | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap                  | ☐ | ☒ | ☐ | ☐ |
| Tests responsive                  | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées                                                                                                                                                                                                                                                                                  | Difficulté rencontrée                                                                                                                                          | Solution trouvée                                                                                                                                                                                                                                                                                                                                                                                                                                                                |
| ----- | ------ | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| 21:16 | 1      | Complétions des trous<br />Ajout des nouveaux équipement<br />Ouverture de la page dans Firefox<br />                                                                                                                                                                                              | Oublie de la notion sur \<html lang="\_\_\_"> et   \<meta charset="\_\_\_">                                                                                    | Création d'un fichier test.html, et utilsiation de l'extentsion HTML5 pour préremplir cela                                                                                                                                                                                                                                                                                                                                                                                      |
| 21:35 | 2      | Compétions des trous<br />Teste de la validation native<br />Teste de clique sur le label pour observer le focus                                                                                                                                                                                   | Oublie du type email                                                                                                                                           | tester la validation native avec "mail" et "email"                                                                                                                                                                                                                                                                                                                                                                                                                              |
| 22:03 | 3      | Ajout de CSS bootstrap sur les deux pages<br />1. Création de la barre responsive avec les liens <br />2. Centralisation de la page<br />3. Qlterné la couleur des lignes sur le tableau<br />4. Ajouter une couleur de fond pour chaque état<br />5. Ajouter un contour bleu de le boutton "Voir" | Cahier des charges incompris lors de la lecture<br />Oublie de l'utilisation de bootstrap<br />La recherche des bonnes classes pour arriver à au resulat voulu | Finir d'abord les requete claire du cahier des charges , puis faire une petite recherche sur internet concernant certain terme, et enfin, demandé à l'IA de verifier mon travail par rapport au cahier des charges reçu si cela resepcte ce dernier<br />Visionnage d'une video Youtube pour voir l'utilsiation<br />Tester plusieur non de classe jusqu'à avoir le resultat voulu<br />Demandé à l'IA pourquoi est ce que une combinaison de nom de classe ne fonctionnais pas |
|       | 4      |                                                                                                                                                                                                                                                                                                    |                                                                                                                                                                |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
|       | 5      |                                                                                                                                                                                                                                                                                                    |                                                                                                                                                                |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
|       | 6      |                                                                                                                                                                                                                                                                                                    |                                                                                                                                                                |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |

### Questions posées par le TP

**Partie 1 : à quoi sert&#x20;**`meta viewport`**&#x20;? Pourquoi séparer&#x20;**`thead`**&#x20;et&#x20;**`tbody`**&#x20;?**

> Réponse :

**Partie 2 : quelle différence entre&#x20;**`id`**&#x20;et&#x20;**`name`**&#x20;? Laquelle servira à PHP ?**

> Réponse :

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse :

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 3, niveau 2
- **Essai seul avant le prompt** (durée, résultat) : 11mn, J'ai mis column-gap 9 en combinaison avec flex-column, ce qui avait pour résultat de ne pas avoir de gape du tout à cause de '9' et 'column-gape'
- **Prompt envoyé** : "\<form action="#" method="post" class="d-flex flex-column mb-3 column-gap-9">

  Pourquoi est ce qu'il ne prends pas en compte le gap entre les items avec columngap?"
- **Réponse retenue** (résumé) : "`column-gap`**&#x20;gère l'espace horizontal, pas vertical** Avec `flex-column`, tes éléments sont empilés verticalement (les uns sous les autres). En CSS Flexbox :
  - `column-gap` ajoute un espace **horizontal** (entre éléments côte à côte).
  - `row-gap` ajoute un espace **vertical** (entre éléments l'un sous l'autre).
  - `gap` applique l'espace dans les deux axes.

  Il faut donc utiliser `row-gap-*` ou `gap-*`."
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : j'ai testé avec row-gaoe de 1 à 3 et cela a fonctionné
- **Apprentissage** (une phrase, avec vos mots) : Quand on utilise flex-column, pour avoir un espacement vertical, on utilise row-gap ou bien gap , et le chiffre ne doit pas être supérieur à 5, et je présume que l'inverse est vrai aussi avec felx-row

### Échange n° 2

- **Partie / niveau** : Partie 3 niveau 2
- **Essai seul avant le prompt** : 45mn. J'ai essayé de vérifier tant bien que mal mes resultats sans vraiment savoir ce qui n'allait pas.
- **Prompt envoyé** : [TP-seance-01-html-css-bootstrap.md](http://TP-seance-01-html-css-bootstrap.md) Vérifie le travail que j'ai rélaisé jusqu'à la partie 3 et dis moi si j'ai encore oublié ou pas encore fait des instruction. Quand tu précise les instructions non faites, ajoute aussi une explication plus clair de ce qu'on attends de nous, sans donner la "réponse"
- **Réponse retenue** : Plusieurs points à corriger avec plusieurs explications sur certain termes du cahier des charges
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : Tester la page ur le navigateur
- **Apprentissage** : La notion de plie et de deplie sur le navbar

### Échange n° 3

- **Partie / niveau** : Partie 3 niveau 2
- **Essai seul avant le prompt** : 0 mn. JIl y avait encore d'autre terme qui ne m'ont pas été clair.
- **Prompt envoyé** : Je ne compreds toujours pas ces termes:

  1\. De quelle marque parle t on?

  2\. La notion de plie et deplie

  3\. Comment ça pleine largeur?
- **Réponse retenue** :L'explication de ces trois notions
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : Tester la page ur le navigateur
- **Apprentissage** : La notion de plie et de deplie sur le navbar

*(Dupliquez le bloc autant de fois que nécessaire.)*

### Échange n° 4

- **Partie / niveau** : Partie 3 niveau 2
- **Essai seul avant le prompt** : 35mn. J'ai essayé beaucoup de combinaison de CSS bootstrap sans jamais arrivé au reusltat que je voulais et bizzarement, le resultat sur la documentation de bootstrap était autre que celui que j'avais dans ma page
- **Prompt envoyé** : Peux tu m'explqiuer ces choses là

  1\. Pourquoi le nav-overflow ne fonctionne pas sur \[formulaire.html]\(file;file:///c%3A/Users/rahaj/Desktop/ITU/Master/M1/remise_a_niveau/remise_a_niveau/seance01/formulaire.html)&#x20;

  2\. Pourqouoi le navbrand ne peut pas être centré
- **Réponse retenue** :Enfaite, ce n'était pas un problème de CSS bootstrap, mais une mauvaise version de la documentaiton que j'ai utilisé, donc les noms de classe que j'utilsiais n'éxistaienet même pas encore
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : Tester la page ur le navigateur avec la bonne version de la documentaiton de bootstrap
- **Apprentissage** :I faut bien vérifier si la version de la documentation utilisé est la même que la version de bootstrap. Toutes les versions de bootstrap n'ont pas les même noms de classes

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
| ------------------- | ------------- | ---------- | ---------------- |
|                     |               |            |                  |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : D
- **Démarche suivie** : Lancer le test d'accessibilité dans lighthouse. Réperer et analyses les failles écrites, dans mon cas c'était un manque de contraste et de taille. Résoudre ces problème : changer la couleur pour avoir un meilleur contraste, agrandir le bouttons pou avoir résoudre le problème de taille
- **Résultat** (captures dans `journal/seance-01/captures/`) : lighthouse.png
- **Limites constatées** : Parfois les suggestions de coorection semble pas vraiment corespondre au besoin réel

Pour le défi C (Tailwind), complétez la comparaison :

| Critère                                   | Bootstrap | Tailwind |
| ----------------------------------------- | --------- | -------- |
| Nombre de classes sur la page liste       |           |          |
| Lisibilité du HTML                        |           |          |
| Rapidité pour obtenir un premier résultat |           |          |
| Liberté de personnalisation               |           |          |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

>

**2. Pourquoi associer&#x20;**`label`**&#x20;et champ avec&#x20;**`for`**&#x20;et&#x20;**`id`**&#x20;?**

>

**3. Effet de&#x20;**`col-md-6`**&#x20;à 500 px, puis à 900 px**

>

**4. Différence entre&#x20;**`container`**&#x20;et&#x20;**`container-fluid`

>

**5. Priorité entre&#x20;**`style.css`**&#x20;et Bootstrap pour une même propriété**

>

**6. Intérêt et coût d'un framework CSS**

>

---

## 7. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [x] Pages validées sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-01/` du dépôt public
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [x] Sources placées dans `seance-01/`, commits poussés
- [x] Tag `seance-01` créé et poussé
