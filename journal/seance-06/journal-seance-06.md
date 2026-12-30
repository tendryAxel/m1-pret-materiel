# Journal de la séance 6 : Docker

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU005826 |
| **Nom et prénom** | RAKOTONIRINA Tendriniaina Axel |
| **Date** | 30/12/2026 |
| **Durée réelle** | 2h |
| **Dépôt public** | https://github.com/tendryAxel/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-06/journal-seance-06.md` |
| **Dernier commit** | b9a6be1106368551e13aad1e1e6e9a395c795ceb |
| **Système et version de Docker** | Linux, Docker 29.9.3 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Lancer et arrêter un conteneur | ☐ | ☐ | ☐ | ✅ |
| Lire un `Dockerfile` | ☐ | ☐ | ☐ | ✅ |
| Écrire un fichier Docker Compose | ☐ | ☐ | ☐ | ✅ |
| Utiliser un volume pour conserver des données | ☐ | ☐ | ☐ | ✅ |
| Configurer une application par variables d'environnement | ☐ | ☐ | ☐ | ✅ |

Notez le résultat de `docker --version` et de `docker run hello-world`, ou le message d'erreur exact en cas d'échec.
```bash
Docker version 29.9.3, build 5457199aa5
```
```bash
Hello from Docker!
This message shows that your installation appears to be working correctly.

To generate this message, Docker took the following steps:
 1. The Docker client contacted the Docker daemon.
 2. The Docker daemon pulled the "hello-world" image from the Docker Hub.
    (amd64)
 3. The Docker daemon created a new container from that image which runs the
    executable that produces the output you are currently reading.
 4. The Docker daemon streamed that output to the Docker client, which sent it
    to your terminal.

To try something more ambitious, you can run an Ubuntu container with:
 $ docker run -it ubuntu bash

Share images, automate workflows, and more with a free Docker ID:
 https://hub.docker.com/

For more examples and ideas, visit:
 https://docs.docker.com/get-started/
```

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 14:33 | 1 | Lancer la commande |  |  |
| 15:14 | 2 | Completer Dockerfile | Comprendre le fonctionnement de apache | Lire les documentations et exemples |
| 16:04 | 3 | Ecrire docker-compose.yaml |  |  |
| 16:06 | 4 | Lancer des commandes |  |  |
| 16:09 | 5 | Déduction par les anciennes utilisations de Docker |  |  |
| 16:23 | 6 | Ajouter un healthcheck |  |  |

### Questions posées par le TP

**Partie 1 : que signifie l'option `--rm` ? Que fait l'option `-v` ? Pourquoi la version de PHP du conteneur peut-elle différer de celle de votre machine sans que cela pose problème ?**

> Réponse :
> - Retire automatiquement le containeur et les volumes qui lui sont reliés quand on l'arrête'
> - `-v` permet de relier un volume de ma machine à un dossier dans docker
> - La version dans Docker peut être différente de celle de ma machine car il s'agit ici de la version de PHP dans un conteneur qui n'a rien à voir avec celui de ma machine

**Partie 2 : pourquoi copier `composer.json` et `composer.lock` avant le reste du code ? Que se passe-t-il à la deuxième construction sans modification ? Pourquoi Apache sert-il `public/` et pas la racine du projet ?**

> Réponse :
> - pour eviter de reconstruire cette couche si l'application change son contenu
> - les couches seront déjà en cache
> - pour éviter les failles de sécurité

**Partie 3 : pourquoi la configuration vient-elle de l'environnement plutôt que du code ? Quelle différence entre `docker compose down` et `docker compose down -v` ?**

> Réponse :
> - Pour permettre de spécifier le fichier à partir du volume
> - `-v` signifie qu'il supprimera les volumes associés

**Partie 4 : où Docker stocke-t-il le volume sur votre machine (`docker volume inspect`) ? Quelles données de votre application méritent-elles un volume ?**

> Réponse :
> - il se trouve `/var/lib/docker/volumes/seance-06_donnees/_data`
> - les données persistées méritent un volume

**Partie 5 : que se passerait-il à chaque modification de code si `COPY composer...` et `RUN composer install` venaient après `COPY . .` ?**

> Réponse :
> L'installation des dépendances serait refaite à chaque modification du code source

---

## 3\. Vérifications de l'application conteneurisée

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| `docker compose up --build` : application accessible sur `http://localhost:8080` | ✅ | ✅ |
| Logs du premier démarrage : création de la base | ✅ | ✅ |
| Logs d'un second démarrage : pas de recréation | ✅ | ✅ |
| Prêt créé, puis `docker compose down` et `docker compose up` : prêt présent ? | ✅ | ✅ |
| `docker compose down -v` puis `docker compose up` : état de la base | ✅ | ✅ |
| Application lancée sans Docker (`php -S localhost:8000 -t public`) | ✅ | ✅ |
| `php tests/modeles.php` sur la machine hôte | ✅ | ✅ |

---

## 4\. Expériences A et B (parties 4 et 5\)

- **Expérience A : résultat avec volume, avec `down -v`, sans volume** :  
```bash
▶️ docker volume inspect seance-06_donnees
[
    {
        "CreatedAt": "2026-12-30T15:52:21+03:00",
        "Driver": "local",
        "Labels": {
            "com.docker.compose.config-hash": "aeec088c9ae899ace265c4bea5ab064bd630a7a276d96922be97c0b30d83edd2",
            "com.docker.compose.project": "seance-06",
            "com.docker.compose.version": "5.7.1",
            "com.docker.compose.volume": "donnees"
        },
        "Mountpoint": "/var/lib/docker/volumes/seance-06_donnees/_data",
        "Name": "seance-06_donnees",
        "Options": null,
        "Scope": "local"
    }
]

▶️docker compose down -v
[+] down 3/3
 ✔ Container seance-06-web-1 Removed                                                                                                                                                     1.3s
 ✔ Volume seance-06_donnees  Removed                                                                                                                                                     0.0s
 ✔ Network seance-06_default Removed                                                                                                                                                     0.1s

▶️docker volume inspect seance-06_donnees
[]
Error response from daemon: get seance-06_donnees: no such volume
```
- **Expérience B : durée de la 2e construction sans modification** :  
566.04 ms
- **Expérience B : couches recalculées après modification d'une vue, puis de `composer.json`** :  
13.35 s
- **Expérience B : taille de l'image et couche la plus lourde** :
```
php:8.3-cli
```
et
```
RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip \
    && rm -rf /var/lib/apt/lists/*
```
---

## 5\. Journal IA

aucun usage

---

## 6\. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
|  |  |  |  |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B 
- **Démarche suivie** : Ajouter un healthcheck
- **Résultat** (captures dans `journal/seance-06/captures/`) :  
![alt text](captures/image.png)
- **Limites constatées** :

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Différence entre une image et un conteneur**
> Image est la représentation d'un système, le conteneur est son exécution

**2\. Rôle d'un volume et exemple de donnée à y placer**
> Le volume permet de persister les données, il est recommandé d'y placer les bases de données

**3\. Pourquoi l'ordre des instructions d'un `Dockerfile` influence-t-il la durée de construction ?**
> Parce que le système de cache des couches suit l'ordre d'exécution des commandes

**4\. Pourquoi lire la configuration dans les variables d'environnement ?**
> Pour definir le chemin de la base de données a partir du docker-compose et non dans l'application

**5\. À quoi sert un fichier `.dockerignore` ?**
> Pour éviter certains fichiers dans le conteneur final

**6\. Un avantage et une limite de Docker pour un projet d'étudiant**
> - Il permet de reproduire plus facilement le comportement d'une application
> - Difficile a mettre en place pour certains étudiants

---

## 9\. Bilan

- **Une notion maintenant claire** : les couches docker
- **Une notion encore floue** : apache
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : les configurations d'apache2
- **Part du travail assistée par l'IA** (estimation en %) : 0%
- **Trois différences imaginées entre SQLite et un serveur de base de données (pour la séance 7\)** :
> - SQLite est juste un fichier
> - SQLite n'a pas de processus, donc les utilisateurs doivent utiliser une librairie pour y accéder
> - SQLite est conçue pour opérer en local 
- **Question à poser en début de séance 7** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Lancer et arrêter un conteneur | ☐ | ☐ | ☐ | ✅ |
| Lire un `Dockerfile` | ☐ | ☐ | ☐ | ✅ |
| Écrire un fichier Docker Compose | ☐ | ☐ | ☐ | ✅ |
| Utiliser un volume pour conserver des données | ☐ | ☐ | ☐ | ✅ |
| Configurer une application par variables d'environnement | ☐ | ☐ | ☐ | ✅ |

---

## 10\. Liste de contrôle avant rendu

- [x] `docker compose up --build` démarre l'application sur `http://localhost:8080`  
- [x] Données conservées après `docker compose down`, supprimées par `docker compose down -v`  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-06/` du dépôt public  
- [x] Captures dans `journal/seance-06/captures/`  
- [x] Sources placées dans `seance-06/`, commits poussés  
- [x] Tag `seance-06` créé et poussé