# Préparation de la séance 2 : installation de PHP

| | |
|---|---|
| **Numéro ETU** | ETU003361 |
| **Système** (Windows, macOS, Linux et version) | Windows 11 Pro (10.0.26300) |
| **Méthode d'installation** | archive officielle PHP 8.4.29 NTS x64 (php-8.4.29-nts-Win32-vs17-x64.zip) installée avec winget (paquet PHP.PHP.NTS.8.4), php.ini créé à partir de php.ini-development avec extension_dir, mbstring, pdo_sqlite et sqlite3 activés |
| **Durée de l'installation** | environ 10 min |

## Résultats des tests

**Test 1, `php -v` :**

```
PHP 8.4.29 (cli) (built: Dec 15 2026 21:31:14) (NTS Visual C++ 2022 x64)
Copyright (c) The PHP Group
Built by The PHP Group
Zend Engine v4.4.29, Copyright (c) Zend Technologies
```

**Test 2, extensions :**

```
mbstring
pdo_sqlite
sqlite3
```

**Test 3, `php test.php` :**

```
PHP 8.4.29 fonctionne
SQLite OK : Aina
```

**Test 4, serveur intégré** (fonctionne : oui ou non) : oui, `php -S localhost:8000` affiche « Bonjour depuis PHP 8.4.29 ».

## Difficultés rencontrées

| Message d'erreur exact | Cause trouvée | Solution appliquée |
|---|---|---|
| Loaded Configuration File: (none) | pas de php.ini après l'installation | copie de php.ini-development en php.ini et activation des extensions |
| php n'est pas reconnu dans le terminal déjà ouvert | le PATH est modifié par l'installation mais le terminal ouvert ne le voit pas | rouvrir le terminal |

## Usage de l'IA (si utilisée)

Prompt envoyé, réponse retenue, vérification effectuée :

installation faite avec un assistant IA : choix de winget et de la version NTS x64, création du php.ini avec les extensions, lancement des 4 tests. Vérification : les sorties des tests ci-dessus.
