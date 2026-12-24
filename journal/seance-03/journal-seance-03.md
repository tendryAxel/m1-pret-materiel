# Journal de la séance 3 : point d'entrée unique et routage

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU005826 |
| **Nom et prénom** | RAKOTONIRINA Tendriniaina Axel |
| **Date** | 23/12/2026 |
| **Durée réelle** | 5h |
| **Dépôt public** | https://github.com/tendryAxel/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | 45d64609e3f9d4996ecb6c05c225aa4a28261785 |
| **Système et version de PHP** | Linux, PHP 8.5.14 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ✅ |
| Écrire une expression régulière simple | ☐ | ☐ | ✅ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ✅ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ✅ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☐ | ✅ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.
```
- La répétitions des requêtes sql
- La complexité de la navigation
- La gestion du retour des équipements
```

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 14:04 | 1 | <ul><li>Test de <pre><code><?php</br>header('Content-Type: text/plain; charset=UTF-8');</br></br>echo 'Méthode : ' . $_SERVER['REQUEST_METHOD'] . "\n";</br>echo 'URI      : ' . $_SERVER['REQUEST_URI'] . "\n";</br>echo 'Chemin   : ' . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) . "\n";</br>echo 'Requête  : ' . ($_SERVER['QUERY_STRING'] ?? '') . "\n";</br>?></code></pre> avec le lien `http://localhost:8000/equipements/3?q=cam` qui donne <pre><code>Méthode : GET</br>URI      : /equipements/3?q=cam</br>Chemin   : /equipements/3</br>Requête  : q=cam</code></pre></li><li>Créer des helpers et db connection functions</li></ul> | Utilisation de php | Lire des documentation et exemples de code php |
| 15:00 | 2 | <ul><li>Créer des routes</li></ul> | <ul><li>L'usage de regex</li></ul> | <ul><li>Test with https://regex101.com/</li></ul> |
| 18:38 | 3 | Compléter src/helpers.php, src/actions.php, templates/layout.php, templates/*.php |  |  |
| 06:00 | 4 | Test de routes http | /retour ne se comporte pas comme prévu | Modifier le code |
| 06:12 | 5 | Demonstration de l'utilisation du dossier public |  |  |
| 06:38 | 6 | Écrire un log après chaque requête | Ajouter du texte dans un fichier | Lire et utiliser https://www.php.net/manual/en/function.file-put-contents.php |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse :
> #### Avant et après rtrim
> Après le rtrim, tous les urls sont nettoyés et normalisés
> #### Pourquoi `public/`
> Ce dossier permet d'isoler le point d'entrée des autres fichiers du serveur et des données sensibles du projet. Il est activé par l'utilisation de ```php -S localhost:8000 -t public```

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse :
> - `...` permet d'utiliser les valeurs dans une liste en tant que paramètres
> - 404 indique qu'une page n'existe pas sous une url, 405 pour indiquer qu'elle existe mais sous un autre verbe http

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse :
> Un seul ficher php est accessible depuis l'url

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse :
> Toute donnée sensible ne doit être exposée publiquement

---

## 3\. Tests du routeur (partie 4\)

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| `GET /` | 200 OK | ✅ |
| `GET /equipements/` | 200 OK | ✅ |
| `GET /equipements/3?q=x` | 200 OK | ✅ |
| `GET /equipements/999` | 404 Not Found | ✅ |
| `GET /equipements/abc` | 404 Not Found | ✅ |
| `POST /equipements` | 405 Method Not Allowed | ✅ |
| `GET /prets/3/retour` | 405 Method Not Allowed | ✅ |
| `POST /prets/3/retour` (prêt déjà rendu) | 400 Bad Request <pre><code><p class="text-danger">Error Equipement non Prêté </br> code 400</p></code></pre> | ✅ |
| `GET /index.php` | 404 Not Found | ✅ |

---

## 4\. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : 
> Code 200 et téléchargement de la base
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** :
> Code 404  
- **Explication du risque** :
> Mettre des données sensibles dans /public autorise les utilisateurs à avoir accès à ces données sensibles
- **Règle d'architecture retenue** :
> Gérer le contenu exposé en public

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :  Partie 3 / Niveau 2
- **Essai seul avant le prompt (durée, résultat)** : 15 min, usage the layout ne marche pas 
- **Prompt envoyé** :  `in php, is it possible to use a function to inject a page content into a layout one ?`
- **Réponse retenue (résumé)** : il faut capturer le buffer avec `ob_start()` et `ob_get_clean()` pour l'utiliser dans le layout
- **Réponse rejetée ou modifiée, avec la raison** :  
- **Vérification effectuée (documentation, test, relecture du code)** :  test sur navigateur
- **Apprentissage (une phrase, avec vos mots)** : il faut capturer le buffer avec `ob_start()` et `ob_get_clean()` pour l'utiliser dans le layout

---

## 6\. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
|  |  |  |  |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  C
- **Démarche suivie** :  Écrire un log après chaque requête 
- **Résultat** (captures dans `journal/seance-03/captures/`) : 
![alt text](log.png) 
- **Limites constatées** : Je ne peux pas distinguer les 200 et les redirections

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**
> Un point d'entrée consiste à exposer le chemin / seulement pour mieux gérer les accès à l'application, les utilisateurs n'ont plus accès à des données sensibles tel que la base de données

**2\. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**
> Pour des questions de d'organisation et de sécurité

**3\. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**
> `$_SERVER['REQUEST_URI']` contient le chemin et les query paramètres

**4\. Quelle différence entre une erreur 404 et une erreur 405 ?**
> 404 indique une page non trouvée, 405 indique un chemin trouvée mais avec le mauvais verbe http

**5\. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**
> `ob_start()` permet de commencer l'enregistrement d'un buffer et `ob_get_clean()` ferme le buffer et return son contenu

**6\. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**
> - Le nombre de path paramètres n'est pas flexible
> - Duplication de certaines commande SQL

---

## 9\. Bilan

- **Une notion maintenant claire** :  Rendu de page venant de php
- **Une notion encore floue** :  regex
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) :  .1%
- **Trois limites de mon code actuel (pour la séance 4\)** : 
> - Le nombre de path paramètres n'est pas flexible
> - Duplication de certaines commande SQL
> - Mauvaise gestion du retour
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ✅ |
| Écrire une expression régulière simple | ☐ | ☐ | ☐ | ✅ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ✅ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☐ | ✅ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☐ | ✅ |

---

## 10\. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application  
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-03/` du dépôt public  
- [x] Captures dans `journal/seance-03/captures/`  
- [x] Sources placées dans `seance-03/`, commits poussés  
- [x] Tag `seance-03` créé et poussé