# Journal de la séance 1 : HTML, CSS et Bootstrap

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU005826 |
| **Nom et prénom** | RAKOTONIRINA Tendriniaina Axel |
| **Date** | 21/12/2026 |
| **Durée réelle** | 4h30min |
| **Dépôt public** | https://github.com/tendryAxel/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | 6f57a67a237c8f4ad6be7dbe5d6ba2dc49ecd594 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | ☐ | ✅ |
| Formulaire HTML | ☐ | ☐ | ☐ | ✅ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ✅ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ✅ | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ✅ |

---

## 2\. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 15:43 | 1 | Remplire les ___, ajouter 3 autres Équipements, valider liste.html sur validator.w3.org, valider liste.html sur https://codeshack.io/html-validator | validator.w3.org est hors service | utiliser codeshack.io pour checker liste.html |
| 16:08 | 2 | Remplire les types d'inputs dans formulaire.html, ajouter les autre equipement dans options | ❌ | ❌ |
| 17:50 | 3 | <ul><li>Améliorer le navbar, table</li><li>Changer "voir" link en bouton</li><li>Changer le style du formulaire</li><li>Aligner et reduire le pied de page</li></ul> | <ul><li>bootstrap ne prend pas en charge les tailles en pixels pour les pastille</li></ul> | <ul><li>écrire un style personalisé pour pastille</li></ul>  |
| 18:12 | 4 | Captures d'écran | ❌ | ❌ |
| 18:30 | 5 | Créé une page exemple de detail | ❌ | ❌ |
|  | 6 |  |  |  |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse :
Je suppose que `meta viewport` sert a definir la taille du viewport pour ouvrire le fichier
>
> thead permet de definir les colonnes d'un table, tant dis que tbody sert a definir les lignes

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse :
>- `id` représente un element unique dans une page html
>- `name` peux servire de nom a plusieur input dans un formulaire
>
>Je ne sais pas lequel sera utilisé par PHP a cause de mon manque de competance en front-end developement, mais je pense que l'id sera utilisé pour l'identification des inputs pour PHP

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse :
La navigation se replie a 360px de largeur, pour cela, j'ai créé une copie de la liste de lien et ajouter `d-none d-md-inline-flex` sur la copie déplier pour remplacer celui qui se replie pour les petits écrans

---

## 3\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### aucun usage

---

## 4\. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
|  |  |  |  |

---

## 5\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  A
- **Démarche suivie** :
    - se documenter sur l'activation et la configuration du mode dark sur bootstrap
    - créer un bouton pout changer le theme
    - ajouter un eventLister pour changer entre dark et light dans tout l'html actuellement afficher
- **Résultat** (captures dans `journal/seance-01/captures/`) :  
- **Limites constatées** :
    - le thème n'est pas persisté en changeant de page

---

## 6\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Quatre balises sémantiques de structure et leur rôle**
>- main: pour indiquer le contenu principal de la page
>- table: princiapl structure pour les table
>- header: pour indiquer le haut de la page
>- footer: pour indiquer le pied de page

**2\. Pourquoi associer `label` et champ avec `for` et `id` ?**
> pour indiquer quel label appartient à quel input

**3\. Effet de `col-md-6` à 500 px, puis à 900 px**
> cette class n'a pas d'effet à 500 px, mais à 900 px il applique le col-md

**4\. Différence entre `container` et `container-fluid`**
> je ne sais pas, car je n'ai pas utilisé container-fluid dans mon code

**5\. Priorité entre `style.css` et Bootstrap pour une même propriété**
> c'est `style.css` qui a la priorité car elle est charger après bootstrap

**6\. Intérêt et coût d'un framework CSS**
> l'utilisation de Bootstrap a permis de réduire le temps de production d'un style donné. Notamment l'implémentation du thème dark, des dropdowns et des tables sont prises en charge par défaut

---

## 7\. Bilan

- **Une notion maintenant claire** : l'utilisation de bootstrap 
- **Une notion encore floue** :  l'ordre d'exécution de JavaScript
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : 
> const setTheme = theme => document.documentElement.setAttribute('data-bs-theme', theme)
- **Part du travail assistée par l'IA** (estimation en %) :  0%
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | ☐ | ✅ |
| Formulaire HTML | ☐ | ☐ | ☐ | ✅ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | ✅ |
| Grille Bootstrap | ☐ | ☐ | ✅ | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ✅ |

---

## 8\. Liste de contrôle avant rendu

- [x] Pages validées sans erreur  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-01/` du dépôt public  
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`  
- [x] Sources placées dans `seance-01/`, commits poussés  
- [x] Tag `seance-01` créé et poussé
