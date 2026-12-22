# Préparation de la séance 2 : installation de PHP


| | |
|---|---|
| **Numéro ETU** | ETU005826 |
| **Système** (Windows, macOS, Linux et version) | Linux 7.3.4-arch1-2 |
| **Méthode d'installation** | pacman |
| **Durée de l'installation** | 20s |


## Résultats des tests


**Test 1, `php -v` :**
```bash
  php -v
PHP 8.5.14 (cli) (built: Dec 17 2026 14:20:41) (NTS)
Copyright (c) The PHP Group
Zend Engine v4.5.14, Copyright (c) Zend Technologies
    with Zend OPcache v8.5.14, Copyright (c), by Zend Technologies
```

**Test 2, extensions :**
``` bash
  php -m | grep -i -E "pdo_sqlite|sqlite3|mbstring"
mbstring
pdo_sqlite
sqlite3
```

**Test 3, `php test.php` :**
```bash
  php test.php

PHP 8.5.14 fonctionne
SQLite OK : Aina
```


**Test 4, serveur intégré** (fonctionne : oui ou non) :
> Oui
```bash
  php -S localhost:8000
[Tue Dec 22 12:22:34 2026] PHP 8.5.14 Development Server (http://localhost:8000) started
[Tue Dec 22 12:22:38 2026] [::1]:42386 Accepted
```


## Difficultés rencontrées

Aucune

## Usage de l'IA (si utilisée)

Aucune
