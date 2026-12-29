# Journal de la séance 4 : MVC fait maison

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU005826 |
| **Nom et prénom** | RAKOTONIRINA Tendriniaina Axel |
| **Date** | 28/12/2026 |
| **Durée réelle** |  |
| **Dépôt public** | https://github.com/tendryAxel/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** |  |
| **Système et version de PHP** | Linux, PHP 8.5.14 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire une classe PHP (méthodes, propriétés, `static`) | ✅ | ☐ | ☐ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ✅ | ☐ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | ✅ |
| Écrire un test automatisé simple | ☐ | ☐ | ✅ | ☐ |
| Expliquer une règle de dépendance entre couches | ✅ | ☐ | ☐ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.
> - Duplication de certaines commande SQL

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 15:35 | 1 | <ul><li>Changer la méthode de connexion à la base de données</li><li>Créer des modèles</li></ul> |  |  |
| 17:51 | 2 | Autoload fichier a partir de l'importation |  |  |
| 10:49 | 3 | Créer Request, Router et Controller |  |  |
| 13:06 | 4 | Créer des tests | La persistance n'est pas retirée si le code s'arrête en plein milieu de l'exécution | Remplacer l'utilisation de fichier par `:memory:` |
| 13:45 | 5 | Ajouter une verification pour éviter les 14 jours d'un prêt |  |  |
|  | 6 |  |  |  |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**
> - static signifie qu'une méthode n'as pas besoin d'une instance the la class pour être utilisée
> - la connexion est conservée dans une propriété statique pour la rendre accessible et utilisable par les méthodes static
> - `self` indique la class (en static), `this` indique une instance de la class

> Réponse :

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse :
> - php appelle la fonction du chargeur pour la classe quand une de ces méthodes est utilisée
> - Si le nom du fichier ne correspond pas au nom de la classe, le require ne marchera pas

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse :
> - `erreur()` est publique car le routeur doit en avoir accès
> - La validation dans le modèle permet de simplifier la structure et la lisibilité

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse :
> Les views ne sont pas impossibles à tester, car je ne peut pas verifier le contenue des pages

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse :
> J'ai modifier 2 fichiers pour cette règle, `app/Models/Pret.php` et `tests/modeles.php`. Il est maintenant plus facile d'implémenter des changement dans les vérifications

---

## 3\. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5\)

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| Nombre de vérifications écrites et nombre réussies |  |  |
| `grep -rn "Database" app/Controllers app/Views` |  |  |
| \`grep \-rnE "echo | \<html | \<div" app/Models\` |
| \`grep \-rnE "\$\_GET | \$\_POST" app/Models app/Views\` |  |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302\) |  |  |

---

## 4\. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** :  
- **Même modification dans la séance 2 : fichiers concernés** :  
- **Conclusion sur la séparation des responsabilités** :

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :  
- **Essai seul avant le prompt (durée, résultat)** :  
- **Prompt envoyé** :  
- **Réponse retenue (résumé)** :  
- **Réponse rejetée ou modifiée, avec la raison** :  
- **Vérification effectuée (documentation, test, relecture du code)** :  
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 2

- **Partie / niveau** :  
- **Essai seul avant le prompt (durée, résultat)** :  
- **Prompt envoyé** :  
- **Réponse retenue (résumé)** :  
- **Réponse rejetée ou modifiée, avec la raison** :  
- **Vérification effectuée (documentation, test, relecture du code)** :  
- **Apprentissage (une phrase, avec vos mots)** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6\. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
|  |  |  |  |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  
- **Démarche suivie** :  
- **Résultat** (captures dans `journal/seance-04/captures/`) :  
- **Limites constatées** :

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

**2\. Deux règles de dépendance entre modèle, vue et contrôleur**

**3\. Rôle du chargeur automatique et association d'une classe à un fichier**

**4\. Pourquoi tester un modèle sans passer par le navigateur ?**

**5\. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

**6\. Deux limites de ce MVC fait maison**

---

## 9\. Bilan

- **Une notion maintenant claire** :  
- **Une notion encore floue** :  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) :  
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5\)** : 1\. 2\. 3\.  
- **Question à poser en début de séance 5** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☐ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | ☐ |
| Écrire un test automatisé simple | ☐ | ☐ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | ☐ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [ ] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent  
- [ ] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles  
- [ ] Numéro ETU renseigné en tête de journal  
- [ ] Journal placé dans `journal/seance-04/` du dépôt public  
- [ ] Captures dans `journal/seance-04/captures/`  
- [ ] Sources placées dans `seance-04/`, commits poussés  
- [ ] Tag `seance-04` créé et poussé