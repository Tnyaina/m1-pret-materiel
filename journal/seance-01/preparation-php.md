# Préparation de la séance 2 : installation de PHP

|                                                       |                              |
| ----------------------------------------------------- | ---------------------------- |
| **Numéro ETU**                                 | ETU003080                    |
| **Système** (Windows, macOS, Linux et version) | macOS 27.2.1 (Apple Silicon) |
| **Méthode d'installation**                     | Homebrew                     |
| **Durée de l'installation**                    | 7mn                          |

## Résultats des tests

**Test 1, `php -v` :**

```text
PHP 8.5.1 (cli) (built: Dec 16 2025 15:59:07) (NTS)
Copyright (c) The PHP Group
Built by Homebrew
Zend Engine v4.5.1, Copyright (c) Zend Technologies
    with Zend OPcache v8.5.1, Copyright (c), by Zend Technologies
```

**Test 2, extensions :**

```text
mbstring
pdo_sqlite
sqlite3
```

**Test 3, `php test.php` :**

```text
PHP 8.5.1 fonctionne
SQLite OK : Aina
```

**Test 4, serveur intégré** (fonctionne : oui ou non) :

Oui. La page affiche :

```text
Bonjour depuis PHP 8.5.1
```

## Difficultés rencontrées

| Message d'erreur exact | Cause trouvée | Solution appliquée |
| ---------------------- | -------------- | ------------------- |

## Usage de l'IA (si utilisée)
