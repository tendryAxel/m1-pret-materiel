# Journal de la séance 2 : PHP à l'ancienne et SQLite

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU005826 |
| **Nom et prénom** | RAKOTONIRINA Tendriniaina Axel |
| **Date** | 22/12/2026 |
| **Durée réelle** | 7h |
| **Dépôt public** | https://github.com/tendryAxel/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | 62cf8d36334da30ec5ab33eaaa9e9dffac350521 |
| **Système et version de PHP** | Linux, PHP 8.5.14 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ✅ | ☐ |
| Connexion et requêtes avec PDO | ✅ | ☐ | ☐ | ☐ |
| Requêtes préparées | ✅ | ☐ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ✅ | ☐ | ☐ |
| Échappement et failles XSS | ✅ | ☐ | ☐ | ☐ |

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 16:02 | 1 | <ul><li>Créer le système de connection a sqlite</li><li>Lancer les migrations dans `init.php`</li></ul> | <ul><li>Configuration de base pour un projet php (ATTR_ERRMODE, PDO::ATTR_DEFAULT_FETCH_MODE)</li></ul> | <ul><li>Lire la documentation</li></ul> |
| 16:40 | 2 | <ul><li>Recuperer le contenu de la liste par une requête SQL</li><li>Afficher les pastille</li><li>Gérer si la liste est vide</li></ul> | <ul><li>Comment écrire du php</li></ul> | <ul><li>Voir des exemples en lignes</li></ul> |
| 19:35 | 3 | <ul><li>Gerer un formulaire</li><li>La liste déroulante des équipements lue dans la base et ne propose les équipements disponibles seulement</li><li>Utiliser query params `equipement` comme valeur par defaut</li><li>Gerer les erreurs du forms dans le serveur</li><li>Garder les valeurs dans le form en cas d'erreurs</li></ul> | <ul><li>Comprendre l'exécution de code après une requête POST par PHP</li><li>La création d'un `prepared statement` en pdo</li></ul> | <ul><li>Lire des exemples en lignes, notament [form](https://www.php.net/manual/en/tutorial.forms.php) et [prepared statement](https://www.php.net/manual/en/pdo.prepare.php)</li></ul> |
| 21:37 | 4 | <ul><li>Charger detail.php a partir d'un query parameter</li><li>Desactiver le bouton `Emprunter` si non disponible</li></ul> |  |  |
| 06:10 | 5 | Grouper les codes dupliquer dans des fichiers | Le passage des variables dans les includes | Lire [stackoverflow](https://stackoverflow.com/questions/4675932/passing-a-variable-from-one-php-include-file-to-another-global-vs-not) |
| 07:33 | 6 | <ul><li>Créer une bar de rechecher vulnerable dans liste.html</li><li>Créer une faille XSS lors de la sauvegarde du nom d'une personne</li></ul> |  |  |
| 07:43 | 7 | Nombre d'equipement par etat |  |  |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse :
> ##### Quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ?
> A la première exécution, `php init.php` crée la base de données à partir d'un fichier vide. La deuxième fois, elle efface toutes les données stockées et recrée de nouveaux
> ##### Quel rôle joue `PDO::ERRMODE_EXCEPTION` ?
> Il s'agit d'un attribut qui décide de la gestion des erreurs lors de l'exécution du serveur
> ##### Pourquoi le fichier `.sqlite` n'est-il pas versionné ?
> Car il est mentionné dans .gitignore en tant que `data.*sqlite`

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse :
> - `<?= ... ?>` permet d'excecuter du code sur une ligne, `<?php echo ... ?>` permet de faire du code sur plusieurs lignes
> - `(int)` est ce qu'on appelle un "cast", pour convertir le string en int

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse :
> Il indique que l'equipement n'est plus disponible

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse :
> - 45 lignes par fichiers 
> - `include` lance un code et remplace les erreurs par des warning, `require` les remplace par des fatal error
> - il est fragile de passer les variables entre chaque code parents et leurs include

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse :
> Une requête préparée protège contre les injections SQL par l'utilisateur
> L'échappement HTML protège contre l'interprétation les données utilisateur comme du code HTML ou JavaScript
> Elles ne sont dont pas interchangeables

---

## 3\. Tests du formulaire (partie 3\)

| Test | Résultat observé | Conforme au cahier des charges ? |
| :---- | :---- | :---- |
| Formulaire vide |  |  |
| E-mail invalide |  |  |
| Retour antérieur à la sortie |  |  |
| Prêt valide : prêt enregistré, état de l'équipement modifié |  |  |
| Actualisation (F5) après enregistrement |  |  |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement |  |  |

---

## 4\. Expériences de sécurité (partie 6\)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :
```php
      $like_condition = '%'.urldecode($_GET['q']).'%';
      $equipements = $pdo->query("SELECT * FROM equipements WHERE designation LIKE '".$like_condition."' ORDER BY reference")->fetchAll();
```
- **Recherche normale** (valeur saisie et résultat) : 
`http://localhost:8000/liste.php?q=cam`
![alt text](captures/simple_request_filter.png)
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :
> On obtient toutes les valeurs dans la table en question. Cela est dû au fait que la condition OR ajouter rend un true pour la condition total
> Cependant, ma requête actuelle est basée sur LIKE, de ce fait ma recherche doit être `' OR '1%'='1` pour fonctionner
- **Correction appliquée** (copiez la ligne de code) :  
```php
      $like_condition = '%'.urldecode($_GET['q']).'%';
      $statement = $pdo->prepare("SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference");
      $statement->execute([$like_condition]);
      $equipements = $statement->fetchAll();
```
- **Résultat après correction** :
> Le filtre transforme toute requête en string totalement

### Expérience B : faille XSS

- **Ligne de code sans échappement** :  
```php
      $name = $_POST['name'];
```
- **Valeur enregistrée** : 
`<script>alert('XSS')</script>`
- **Comportement observé dans la page** :  
> Execution du code `alert`
- **Explication** :  
> Lors du sauvegarde, le code sera enregistré, et executé lors de son affichage dans detail.php
- **Correction appliquée et résultat** :
```php
      $name = htmlspecialchars($_POST['name']);
```
> la valeur sauvegarde sera `&lt;script&gt;alert(&#039;XSS&#039;)&lt;/script&gt;` et ne sera pas executé dans detail.php

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :  Partie 3 / Niveau 2
- **Essai seul avant le prompt** (durée, résultat) : 
5 min
```php
      $statement = $pdo->prepare('SELECT * FROM equipements WHERE etat = \'Disponible\' AND id = ?;');
      $equipements = $statement->execute([$query_params['equipement']]);
```
le resultat obtenue est un bool après un prepared `statement.execute()`
- **Prompt envoyé** :  `is it possible in php pdo to fetch the result of a prepared statement`
- **Réponse retenue** (résumé) :  Il est possible de le recuperer si on fait un `statement.fetch()` après le `statement.execute()`
```php
      $statement = $pdo->prepare('SELECT * FROM equipements WHERE etat = \'Disponible\' AND id = ?;');
      $statement->execute([$query_params['equipement']]);
      $equipements = $statement->fetchAll();
```
- **Réponse rejetée ou modifiée**, avec la raison :  ❌
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) :  test dans le navigateur
- **Apprentissage** (une phrase, avec vos mots) :

---

## 6\. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| Après `php init.php` <pre><code>PHP Warning:  PDO::exec(): SQLSTATE[HY000]: General error: 1 near "REFENRENCES": syntax error in /home/axel/IdeaProjects/m1-pret-materiel/seance-02/init.php on line 9</br>PHP Warning:  Array to string conversion in /home/axel/IdeaProjects/m1-pret-materiel/seance-02/init.php on line 12</br>Base créée : Array équipements</code></pre> | <ul><li>Mauvaise syntaxe sql sur `REFENRENCES`</li><li>Conversion de array a string ne marche pas sur php</li></ul> | <ul><li>Renommer `REFENRENCES` en `REFERENCES`</li><li>Seulement fetch le premier resultat de COUNT en remplaçant `fetch()` en `fetchColumn(0)`</li></ul> | <ul><li>Bien relire les requêtes SQL</li><li>❌</li></ul> |
| <pre><code>[Tue Dec 22 17:59:06 2026] PHP Warning:  PDOStatement::execute(): SQLSTATE[23000]: Integrity constraint violation: 19 FOREIGN KEY constraint failed in /home/axel/IdeaProjects/m1-pret-materiel/seance-02/formulaire.php on line 51</code></pre> | Le post du formulaire utilise directement `$equipement = htmlspecialchars($_POST['equipement']);` mais il doit être un primary key de l'equipement | Utiliser l'id de l'equipement dans options ||
|||||

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  D
- **Démarche suivie** : 
    - Ajouter un tableau dans index.php
    - Faire une requête avec `GROUP BY`
- **Résultat** (captures dans `journal/seance-02/captures/`) : `dashboard.png` 
- **Limites constatées** :

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Différence entre GET et POST, avec un usage de chacun dans l'application**
> - GET permet de récuperer une valeur, comme un filtre
> - POST permet de sauvegarder une valeur, comme un formulaire

**2\. Pourquoi une requête préparée plutôt qu'une concaténation ?**
> Un requête préparée permet de gérer les vulnerabilités commun, mais aussi de gérer automatiquement les types comme les nombres et date

**3\. Rôle de `htmlspecialchars`, et faille évitée**
> Il permet de nettoyer l'entrée de l'utilisateur pour éviter les caractères ou textes suspects ou dangereux

**4\. Pourquoi rediriger après un POST réussi ?**
> Pour éviter de renvoyé le POST si l'utilisateur actualise la page

**5\. Différence entre `include` et `require`**
> `include` lance un code et remplace les erreurs par des warning, `require` les remplace par des fatal error

**6\. Deux défauts de l'organisation actuelle du code (une page, un fichier)**
> - Duplication de code
> - Navigation difficile

---

## 9\. Bilan

- **Une notion maintenant claire** :  php pdo
- **Une notion encore floue** :  dates en php
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  ❌
- **Part du travail assistée par l'IA** (estimation en %) :  .1%
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3\) :
> 1\. Les requêtes sql
>
> 2\. La navigation
> 
> 3\. La gestion du retour des equipements
- **Question à poser en début de séance 3** : ❌

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ✅ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ✅ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ✅ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ✅ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ✅ |

---

## 10\. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-02/` du dépôt public  
- [x] Captures dans `journal/seance-02/captures/`  
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés  
- [x] Tag `seance-02` créé et poussé