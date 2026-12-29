# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | ETU003361 |
| **Nom et prénom** | RATOVONJANAHARY Gaylor |
| **Date** | 29/12/2026 |
| **Durée réelle** | environ 2 h 30 (de 14h21 à 16h53) |
| **Dépôt public** | [github.com/GaylorRatovo/m1-pret-materiel](https://github.com/GaylorRatovo/m1-pret-materiel) |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** | 463d7a8 (Merge branch 'feature/defi-groupe-filtre') |
| **Système et version de Composer et PHP** | Windows 11 Pro, PHP 8.4.29 et Composer 2.11.4 lancés dans Docker (images php:8.4-cli et composer:2), Flight 3.19.6 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | x | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | x | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | x | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | x | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | x | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4.

1. Le chargeur automatique (app/autoload.php) : Composer le fournit avec la norme PSR-4, traité en partie 1.
2. La validation des formulaires (Pret::valider) : Flight ne fournit pas de validation, elle reste à notre charge.
3. Le routeur (App\Core\Router, avec Request et la classe Controller) : remplacé par Flight en parties 2 et 3.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 14h47 | 1 | Mise en place : copie de seance-04 en seance-05, composer init, composer require flightphp/core (v3.19.6), vendor/ ajouté au .gitignore. Partie 1 : section autoload psr-4 "App\\": "app/" dans composer.json, composer dump-autoload, suppression de app/autoload.php, require de vendor/autoload.php dans public/index.php, init.php et tests/modeles.php. Les 15 tests passent | Composer n'est pas installé sur le PC et php.exe reste bloqué par Smart App Control (séance 4) | Composer lancé dans Docker avec l'image composer:2, PHP dans l'image php:8.4-cli comme à la séance 4 |
| 15h08 | 2 | public/index.php avec Flight::start(), trois premières routes dont GET /equipements/@id:[0-9]+, lecture de q avec Flight::request()->query, fonctions afficher() et erreur() dans app/helpers.php, AccueilController et EquipementController sans héritage. Tests de /, /equipements, /equipements/2, /equipements/abc | Avec detail(int $id), /equipements/2 renvoie une erreur 500 | Paramètre déclaré string $id, puis converti avec (int) dans la méthode |
| 15h52 | 3 | Six routes déclarées avec Flight, PretController migré (champs lus dans query et data par la fonction champ()), Flight::redirect() après l'enregistrement et le retour, Flight::map('notFound') et Flight::map('methodNotFound') qui appellent erreur(), chemin_courant() lit Flight::request()->url. Suppression de Router.php, Request.php et Controller.php | La 405 par défaut de Flight affiche un texte brut (Method Not Allowed. Allowed Methods are: POST) sans la mise en page | methodNotFound redéfini avec Flight::map pour afficher la page d'erreur habituelle, comme pour notFound |
| 16h08 | 4 | Tableau de comparaison séance 4 / Flight et conclusion | Estimer les lignes supprimées | Comptage avec wc -l des fichiers supprimés : Router.php 40, Request.php 30, Controller.php 31, autoload.php 12 |
| 16h27 | 5 | Lecture de Route.php, Router.php, Engine.php et Dispatcher.php, tests curl -i de GET /prets/3/retour et d'une redirection | Après une modification, le serveur dans Docker servait parfois encore l'ancienne version du fichier | Attendre une ou deux secondes avant de relancer curl (synchronisation du dossier monté dans le conteneur) |
| 16h53 | 6 | Défi B : routes /prets/... regroupées avec Flight::group('/prets'), filtre Flight::before('start') qui écrit chaque requête dans data/acces.log, data/*.log ajouté au .gitignore | Savoir si les requêtes qui finissent en 404 ou 405 sont aussi journalisées | Le filtre s'exécute avant start, donc avant le routage : test avec /rien et GET /prets/3/retour, les deux lignes apparaissent dans le fichier |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : composer.lock contient la liste exacte des paquets installés avec leur version précise (flightphp/core v3.19.6), l'adresse et le commit d'où ils viennent, et une empreinte du contenu. On le versionne pour que tout le monde (enseignant, autre développeur, serveur) installe exactement les mêmes versions que moi avec composer install, même si une version plus récente est sortie entre-temps. composer install lit composer.lock et installe ces versions exactes dans vendor/ sans rien changer au fichier. composer update ignore le lock, cherche la version la plus récente permise par composer.json (^3.19 veut dire 3.19 ou plus, mais moins que 4.0) et réécrit composer.lock.

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : C'est Flight qui crée l'objet : dans vendor/flightphp/core/flight/core/Dispatcher.php, ligne 342, $class = new $class($this->engine); puis ligne 344, return $class->$method(...$params);. Mon code donne seulement le nom de la classe et de la méthode dans config/routes.php. Avec public function detail(int $id), la page /equipements/2 répond 500. Message exact (affiché après Flight::set('flight.debug', true)) : App\Controllers\EquipementController::detail(): Argument #1 ($id) must be of type int, string given, called in /app/vendor/flightphp/core/flight/core/Dispatcher.php on line 344. Explication : Flight passe les paramètres d'URL sous forme de chaînes (la valeur capturée par l'expression régulière, Route.php ligne 171), et Dispatcher.php commence par declare(strict_types=1). En mode strict, PHP ne convertit pas la chaîne "2" en entier 2 et lève une TypeError. À la séance 4, mon routeur faisait lui-même array_map('intval', ...). Correction : déclarer string $id et convertir avec (int) dans la méthode, comme le demande l'exigence 3 de la partie 3.

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

> Réponse : Flight prend en charge tout ce qui touche à HTTP : lire la méthode, le chemin et les paramètres, choisir la route, extraire les paramètres d'URL, répondre 404 ou 405, rediriger, rendre un gabarit. Composer charge les classes. Restent à ma charge : les modèles et le SQL (Equipement, Pret, Database), la validation des formulaires, les règles de gestion (14 jours, équipement disponible, prêt déjà rendu en 409), les gabarits HTML et la conversion des paramètres en entiers. Le code qui reste est celui qui est propre à l'application ; le code générique a disparu.

| Fonction | Séance 4 (code écrit par vous) | Séance 5 (Flight) | Lignes de code supprimées (estimation) |
|---|---|---|---|
| Lecture de la méthode et du chemin | Request::methode() et Request::chemin() lisent $_SERVER | Flight::request()->method et Flight::request()->url | environ 10 |
| Correspondance des routes | Router::repartir() parcourt la table et teste chaque motif avec preg_match | Flight::route('GET /equipements', ...) ; Flight parcourt les routes lui-même | environ 20 |
| Paramètres d'URL | Router::motif() transforme {id} en (?P\<id>\d+), puis array_filter et intval | @id:[0-9]+ ; Flight capture la valeur et la passe en chaîne à la méthode | environ 6 |
| Lecture de GET et POST | Request::get() et Request::post() lisent $_GET et $_POST et nettoient | Flight::request()->query et ->data, plus une petite fonction champ() qui garde trim et le contrôle is_string | environ 12 |
| Rendu des vues | Controller::vue() avec extract, ob_start et ob_get_clean | Flight::render($gabarit, $donnees, 'contenu') puis Flight::render('layout'), dans afficher() | environ 7 (remplacées par 4) |
| Réponses 404 et 405 | Le routeur retient si le chemin existe, puis appelle erreur(405) ou erreur(404) | Flight décide seul entre notFound et methodNotFound ; Flight::map les redirige vers ma page d'erreur | environ 6 |
| Redirection | Controller::rediriger() avec header('Location') et exit (code 302) | Flight::redirect() (code 303) | environ 5 |
| Chargement des classes | app/autoload.php avec spl_autoload_register | vendor/autoload.php généré par Composer (PSR-4, section autoload de composer.json) | 12 |

En tout, environ 113 lignes supprimées (Router.php 40, Request.php 30, Controller.php 31, autoload.php 12) et une vingtaine de lignes ajoutées (afficher, erreur, champ, deux Flight::map).


**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse : Les codes 404 et 405 sont les mêmes, mais plusieurs détails changent : Flight compare les adresses sans tenir compte des majuscules (/EQUIPEMENTS/2 répond 200, mon routeur répondait 404), accepte une barre finale et une chaîne de requête dans la comparaison elle-même, donne les paramètres en chaînes au lieu d'entiers, redirige en 303 au lieu de 302, et sa réponse 405 par défaut ajoute l'en-tête Allow: POST avec un simple texte. La documentation dit ce qu'on peut faire ; le code source montre ce qui se passe vraiment, avec les valeurs par défaut que la documentation ne détaille pas (le 303, le drapeau i de l'expression, le strict_types qui provoque la TypeError). Quand un comportement surprend, lire le code donne la réponse exacte en quelques minutes.

---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200, page d'accueil avec le décompte par état | Oui |
| `GET /equipements/2` | 200, fiche PC-014 avec l'historique des prêts | Oui |
| `GET /equipements/abc` | 404, page « Page introuvable. » : la contrainte [0-9]+ refuse abc, aucune route ne correspond | Oui |
| `GET /equipements/999` | 404, page « Équipement introuvable. » renvoyée par le contrôleur | Oui |
| `POST /prets/nouveau` avec des données invalides | 200, formulaire réaffiché avec la liste des erreurs et la saisie conservée | Oui |
| `POST /prets/nouveau` avec des données valides (code de redirection) | 303 See Other, Location: /equipements/3 (302 à la séance 4) | Oui, code différent de la séance 4 |
| `GET /prets/3/retour` (route déclarée en POST seulement) | 405, page « Méthode non autorisée pour cette adresse. » | Oui |
| `php tests/modeles.php` | 15 vérifications OK, code de sortie 0 | Oui |

Autres vérifications : POST /prets/4/retour répond 303 puis 409 au deuxième envoi, POST /prets/99/retour répond 404, POST /equipements répond 405, /index.php, /data/pret.sqlite et /vendor/autoload.php répondent 404, la recherche ?q=ra garde Caméra et Raspberry Pi, le lien Retards est actif sur /prets/retards. Captures dans journal/seance-05/captures/ : accueil.png, liste.png, detail.png, retards.png, erreur-404.png, erreur-405.png.

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** : vendor/flightphp/core/flight/net/Route.php, lignes 151 à 161, dans matchUrl(). preg_replace_callback cherche chaque @nom suivi ou non de :motif et remplace @id:[0-9]+ par le groupe nommé (?P\<id>[0-9]+) ; sans contrainte, @id accepte tout caractère sauf / et ?. Ligne 164, une barre finale facultative est ajoutée. Ligne 167, l'expression est entourée de #^ et $#, accepte une chaîne de requête à la fin et porte le drapeau i, donc les majuscules ne comptent pas.
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** : 405. Dans net/Router.php, lignes 283 à 289, quand aucune route ne correspond à la méthode, Flight garde dans executedRoute une route dont l'adresse correspond mais pas la méthode. Puis Engine.php, ligne 702 : si matchUrl est vrai et matchMethod faux, il appelle methodNotFound ; _methodNotFound (lignes 912 à 920) ajoute l'en-tête Allow: POST et fait halt(405, 'Method Not Allowed. Allowed Methods are: POST'). Dans mon application, methodNotFound est redéfini par Flight::map pour afficher la page d'erreur avec la mise en page, le code reste 405.
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** : 303 See Other, observé avec curl -i après un POST valide. Engine.php, ligne 928 : public function _redirect(string $url, int $code = 303). À la séance 4, header('Location: ...') sans code faisait envoyer 302 Found par PHP. 303 est plus précis après un formulaire : il demande explicitement au navigateur de suivre la redirection en GET.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : mise en place et partie 1, niveau 1 (message d'erreur)
- **Essai seul avant le prompt (durée, résultat)** : 10 minutes, composer --version renvoie command not found, et l'installeur de Composer pour Windows a besoin de php.exe, toujours bloqué par Smart App Control
- **Prompt envoyé** : comment utiliser Composer sans l'installer sur Windows, puisque PHP tourne déjà dans Docker ?
- **Réponse retenue (résumé)** : lancer l'image officielle composer:2 en montant le dossier du projet : docker run --rm -v dossier:/app -w /app composer:2 composer require flightphp/core
- **Réponse rejetée ou modifiée, avec la raison** : installer PHP et Composer dans WSL, rejeté pour garder le même outil (Docker) qu'à la séance 4
- **Vérification effectuée (documentation, test, relecture du code)** : composer --version affiche 2.11.4, composer.json, composer.lock et vendor/ sont créés, les tests passent avec vendor/autoload.php
- **Apprentissage (une phrase, avec vos mots)** : un outil en ligne de commande peut tourner dans un conteneur et travailler sur mes fichiers sans rien installer sur Windows.

### Échange n° 2

- **Partie / niveau** : partie 2, niveau 1 (message d'erreur)
- **Essai seul avant le prompt (durée, résultat)** : 10 minutes, la page /equipements/2 renvoie 500 sans détail ; j'ai activé flight.debug pour lire le message, sans comprendre pourquoi "2" n'est pas accepté alors que PHP convertit d'habitude
- **Prompt envoyé** : pourquoi detail(int $id) provoque must be of type int, string given avec Flight, alors que PHP convertit normalement "2" en 2 ?
- **Réponse retenue (résumé)** : Dispatcher.php déclare strict_types=1 ; le mode strict dépend du fichier qui fait l'appel, ici celui de Flight, donc aucune conversion automatique
- **Réponse rejetée ou modifiée, avec la raison** : modifier Dispatcher.php ou ajouter un filtre qui convertit les paramètres, rejeté : on ne touche jamais à vendor/ (écrasé à chaque composer install), et le sujet demande que la méthode convertisse elle-même
- **Vérification effectuée (documentation, test, relecture du code)** : lecture de la ligne 3 (declare(strict_types=1)) et de la ligne 344 de Dispatcher.php, puis test avec string $id et (int) : 200
- **Apprentissage (une phrase, avec vos mots)** : declare(strict_types=1) s'applique au fichier qui appelle la fonction, pas à celui qui la déclare.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| bash: composer: command not found | Composer n'est pas installé, et php.exe est bloqué par Smart App Control | Composer lancé dans Docker (image composer:2) | Vérifier composer --version dès la mise en place |
| App\Controllers\EquipementController::detail(): Argument #1 ($id) must be of type int, string given, called in /app/vendor/flightphp/core/flight/core/Dispatcher.php on line 344 (erreur 500 sur /equipements/2) | Flight passe les paramètres d'URL en chaînes, et Dispatcher.php est en strict_types=1 | detail(string $id) puis (int) $id dans la méthode | Déclarer les paramètres d'URL en string et convertir soi-même |
| Method Not Allowed. Allowed Methods are: POST (texte brut, sans mise en page, sur GET /prets/3/retour) | Page 405 par défaut de Flight (Engine::_methodNotFound) | Flight::map('methodNotFound', ...) qui appelle erreur(405, ...) | Redéfinir notFound et methodNotFound dès la déclaration des routes |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B, groupe de routes et filtre
- **Démarche suivie** : dans config/routes.php, les quatre routes /prets/... sont déclarées dans Flight::group('/prets', function () { ... }) avec des chemins courts (GET /nouveau, POST /@id:[0-9]+/retour) : Flight ajoute le préfixe. Le filtre est Flight::before('start', ...) : il s'exécute avant le routage, pour chaque requête, et ajoute une ligne date, adresse IP, méthode, adresse dans data/acces.log avec file_put_contents(..., FILE_APPEND | LOCK_EX). data/*.log est ignoré par git.
- **Résultat** (captures dans `journal/seance-05/captures/`) : les six routes répondent comme avant (200, 303, 404, 405, 409), et data/acces.log contient par exemple les lignes 2026-12-29 11:22:07 172.17.0.1 GET /, puis 2026-12-29 11:22:08 172.17.0.1 GET /rien, 2026-12-29 11:22:08 172.17.0.1 GET /prets/3/retour et 2026-12-29 11:22:08 172.17.0.1 POST /prets/nouveau
- **Limites constatées** : l'heure est en UTC (fuseau par défaut de PHP dans le conteneur, 11h22 au lieu de 14h22) ; le filtre écrit avant le routage, donc il ne note pas le code de réponse ; le fichier grossit sans fin, sans rotation ; il journalise toutes les requêtes, pas seulement celles du groupe /prets (pour cela, il faudrait passer un middleware en troisième argument de Flight::group).

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> Composer télécharge les bibliothèques demandées (composer require) dans vendor/, avec des versions compatibles avec composer.json, note les versions exactes dans composer.lock, et génère vendor/autoload.php, qui charge les bibliothèques et aussi mes propres classes grâce à la section autoload (PSR-4, App\ vers app/).

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> composer.lock est un petit fichier texte qui suffit pour réinstaller exactement les mêmes versions avec composer install ; vendor/ est gros, généré automatiquement et se reconstruit à partir du lock, il n'a donc rien à faire dans git.

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> Avec Flight::route('GET /equipements/@id:[0-9]+', [EquipementController::class, 'detail']) : quand la méthode HTTP et l'adresse correspondent, Flight crée lui-même l'objet avec new et appelle detail() en lui passant le paramètre id sous forme de chaîne.

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> Flight redirige avec le code 303 au lieu de 302, donne les paramètres d'URL en chaînes (d'où l'erreur avec int $id, car Dispatcher.php est en strict_types) et ne tient pas compte des majuscules : /EQUIPEMENTS/2 répond 200 alors que mon routeur répondait 404.

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> L'accès aux données avec le SQL (Equipement, Pret, Database) et la validation des formulaires avec les règles de gestion (Pret::valider, règle des 14 jours).

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> Pour : moins de code générique à écrire et à maintenir (environ 113 lignes supprimées), et ce code est déjà testé par d'autres. Contre : on dépend d'un code qu'on n'a pas écrit, avec ses choix par défaut (303, strict_types, majuscules ignorées) et ses mises à jour à suivre.

---

## 9. Bilan

- **Une notion maintenant claire** : déclarer des routes avec Flight::route et des contraintes comme @id:[0-9]+.
- **Une notion encore floue** : Flight::render avec la clé 'contenu', puis le rendu du layout qui insère ce contenu.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : app/helpers.php, dans champ() : $valeur = Flight::request()->{$source}[$cle] ?? '';
- **Part du travail assistée par l'IA** (estimation en %) : 30 %
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1. Docker Desktop déjà installé sous Windows 11 Pro (utilisé depuis la séance 4 pour PHP)
  2. docker --version : Docker version 29.6.2, build dfc4efb
  3. docker run hello-world : Hello from Docker!
- **Question à poser en début de séance 6** : quelle différence entre un conteneur Docker et une machine virtuelle ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | x | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | x | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | x | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | x | ☐ |
| Comparer code maison et framework | ☐ | ☐ | x | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-05/` du dépôt public
- [x] Captures dans `journal/seance-05/captures/`
- [x] Sources placées dans `seance-05/`, commits poussés
- [x] Tag `seance-05` créé et poussé
