# Journal de la séance 5 : Flight PHP

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU005826 |
| **Nom et prénom** | RAKOTONIRINA Tendriniaina Axel |
| **Date** | 29/13/2026 |
| **Durée réelle** | 4h |
| **Dépôt public** | https://github.com/tendryAxel/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** | 1111b677ee329641a3f6be84cdabadd4c0407c62 |
| **Système et version de Composer et PHP** | Linux, PHP 8.5.14, Composer 2.11.4 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ✅ | ☐ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ✅ | ☐ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ✅ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ✅ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ✅ | ☐ | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4\.
> - SQL
> - Chemin des Controllers
> - validation du form

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 16:48 | 1 | Remplacer autoload.php en vendor psr-4 |  |  |
| 18:41 | 2 | Utiliser Flight::route | Les controlleurs ne fonctionnent pas |  |
| 08:03 | 3 | Utiliser Flight pour le rendu, les erreurs et les redirection |  |  |
| 08:29 | 4 | Remplir le tableau |  |  |
| 09:07 | 5 | Lire le code |  |  |
| 09:30 | 6 | Ajouter /api |  |  |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse :
> - `composer.lock` contient les liens pour reproduire l'installation actuel, il faut le versionner pour pouvoir reproduire le setup actuel
> - `composer install` permet d'installer le contenu de `composer.lock` et `composer update` le met à jour avant d'installer

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse :
>  Si un paramètre déclare `int $id`, la fonction donne une erreur `[500]: GET /equipements/1`. Je n'ai pas trouver de message clair de la part du serveur

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

| Fonction | Séance 4 (code écrit par vous) | Séance 5 (Flight) | Lignes de code supprimées (estimation) |
| :---- | :---- | :---- | :---- |
| Lecture de la méthode et du chemin | `$_SERVER['REQUEST_URI']` et `parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)` | `Flight::request()` | 10 |
| Correspondance des routes | [method, regexp, [Controller::class, 'function']] | Flight::route(method + url, [Controller::class, 'function']) | 50 |
| Paramètres d'URL | Request::query_params(key) | trim((string) (Flight::request()->query->key ?? '')) | 10 |
| Lecture de GET et POST | `Request::get(key)` et `Request::post(key)` | Flight::request()->data | 20 |
| Rendu des vues | Controller::vue | 2 Flight::render | 5 |
| Réponses 404 et 405 | `Controller::erreur(404)` and `Controller::erreur(405)` | Flight::map | 10 |
| Redirection | Controller::rediriger | Flight::redirect | 2 |
| Chargement des classes | autoload.php | vendor PSR-4 | 10 |

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse :
> Il n'y a pas beaucoup de différence avec le code de séance 4, mais lire le code me permet de comprendre le comportement du code, tel que la convertion de `Method /url` dans les Routes en methode et url séparé

---

## 3\. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| `GET /` | 200 | Oui |
| `GET /equipements/2` | 200 | Oui |
| `GET /equipements/abc` | 404 Page notFount | Oui |
| `GET /equipements/999` | 404 Id notFount | Oui |
| `POST /prets/nouveau` avec des données invalides | 200 | Non |
| `POST /prets/nouveau` avec des données valides (code de redirection) | 303 |  |
| `GET /prets/3/retour` (route déclarée en POST seulement) | 405 | Oui |
| `php tests/modeles.php` | OK | Oui |

---

## 4\. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** :
> Route.php - ligne 167
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** :  
> Code: 405, de Engine.php - ligne 702
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** :
> 303

---

## 5\. Journal IA

aucun usage

---

## 6\. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| `[500]: GET /equipements/1` | Le type des `Named Parameters` | https://docs.flightphp.com/en/v3/learn/routing#named-parameters |  |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : Ajouter le route et le controlleur
- **Résultat** (captures dans `journal/seance-05/captures/`) :
![alt text](captures/image.png)  
- **Limites constatées** :

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Apport de Composer à un projet PHP**
> librairies et reproductibilité

**2\. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**
> `composer.lock` permet de reproduire `vendor/` sur les autres machines

**3\. Comment Flight associe-t-il une route à une méthode de contrôleur ?**
> `Flight::route`

**4\. Un comportement de Flight qui a différé de votre routeur de la séance 4**
> `Flight::render` permet de gerer plus facilement les views

**5\. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**
> - les templates html
> - SQL

**6\. Une raison d'utiliser un micro-framework et une raison de s'en passer**
> - il faut l'utiliser pour simplifier la création d'une nouvelle application
> - mais il faut s'en passer si on a besoin de comportement spécifique, comme du Web socket dans ce cas

---

## 9\. Bilan

- **Une notion maintenant claire** : composer
- **Une notion encore floue** : regexp
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : une grande partie de Flight
- **Part du travail assistée par l'IA** (estimation en %) : 0%
- **Résultat de l'installation de Docker (pour la séance 6\)** : déjà installé
- **Question à poser en début de séance 6** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ✅ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☐ | ✅ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☐ | ✅ |
| Lire le code source d'une bibliothèque | ☐ | ✅ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ✅ | ☐ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [x] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent  
- [x] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-05/` du dépôt public  
- [x] Captures dans `journal/seance-05/captures/`  
- [x] Sources placées dans `seance-05/`, commits poussés  
- [x] Tag `seance-05` créé et poussé