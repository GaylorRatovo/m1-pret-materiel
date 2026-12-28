# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** | ETU003361 |
| **Nom et prénom** | RATOVONJANAHARY Gaylor |
| **Date** | 28/12/2026 |
| **Durée réelle** | environ 2 h 35 (de 20h41 à 23h16) |
| **Dépôt public** | [github.com/GaylorRatovo/m1-pret-materiel](https://github.com/GaylorRatovo/m1-pret-materiel) |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | 496c05e (Merge branch 'feature/defi-prets-en-retard') |
| **Système et version de PHP** | Windows 11 Pro, PHP 8.4.29 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | x | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | x | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | x | ☐ |
| Écrire un test automatisé simple | ☐ | x | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | x | ☐ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.

1. Toutes les fonctions sont globales, sans regroupement. Traitée : les fonctions deviennent des classes rangées par espace de noms (App\Core, App\Models, App\Controllers) et chargées par app/autoload.php.
2. Le routeur n'accepte que des paramètres numériques (\d+). Non traitée : la liste garde la même table de routes, seule la forme de l'action change ([Classe::class, 'méthode']).
3. Les formulaires POST n'ont aucune protection CSRF. Non traitée : rien dans la liste ne concerne la sécurité des formulaires.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 20h51 | 1 | app/Core/Database.php avec la méthode statique connexion() ; modèle app/Models/Equipement.php avec trouver, tous, disponibles, estDisponible et decompte ; essai de chaque méthode en ligne de commande | php ne démarrait plus du tout : Windows bloquait php8.dll (Smart App Control), aucune trace dans l'historique de protection | Cause trouvée dans le journal Code Integrity ; PHP 8.4.29 lancé dans un conteneur Docker (image php:8.4-cli) avec le dossier du projet monté |
| 21h16 | 2 | app/autoload.php avec spl_autoload_register (préfixe App\, barres inverses remplacées par /) ; config.php et routes.php déplacés dans config/ ; app/helpers.php sans les fonctions d'affichage ; nouveau public/index.php ; init.php passe par Database ; essai.php lancé puis supprimé | Le site ne répond plus après le nouveau index.php : les classes Request et Router n'existent pas encore | Normal à ce stade, elles sont écrites en partie 3 ; l'essai se fait en ligne de commande avec php essai.php qui affiche les 4 équipements triés par référence |
| 21h36 | 3 | Request (methode, chemin, get, post nettoyés par trim), Controller de base (vue, rediriger, erreur), Router en classe qui crée le contrôleur avec la requête ; AccueilController, EquipementController, PretController ; modèle Pret (trouver, deEquipement, valider, enregistrer, rendre) ; routes au format [méthode, motif, [Classe::class, 'méthode']] ; gabarits déplacés dans app/Views sans changement ; src/ et templates/ supprimés | Le Router doit afficher une 404 ou une 405 alors qu'aucun contrôleur n'a été trouvé ; un champ envoyé sous forme de tableau (equipement[]=1) ferait planter trim | Le Router crée un Controller de base et appelle sa méthode erreur(), d'où erreur() publique ; Request::nettoyer renvoie une chaîne vide si la valeur n'est pas une chaîne |
| 22h16 | 4 | tests/modeles.php : base temporaire dans le dossier temporaire du système, schéma chargé, fonction verifier(), 12 vérifications sur Equipement et Pret, suppression de la base et code de sortie ; config.php ne définit DB_FILE que s'il n'est pas déjà défini ; Database::fermer() | La base temporaire ne peut pas être supprimée tant que la connexion PDO reste ouverte (Windows refuse de supprimer un fichier ouvert) ; DB_FILE était une constante fixe dans config.php | Database::fermer() remet la connexion à null avant unlink ; config.php utilise if (!defined('DB_FILE')) define(...) pour que le test choisisse sa base |
| 22h36 | 5 | Règle des 14 jours ajoutée dans Pret::valider() avec la constante Pret::DUREE_MAX ; deux vérifications ajoutées au script de test (15 jours refusé, 14 jours accepté) ; audit des dépendances avec les trois grep | Savoir si les commandes grep vides prouvent vraiment quelque chose | Contre-essai : le même grep sur app/Core trouve bien $_GET et $_POST dans Request.php, et Database apparaît bien dans app/Models ; les motifs fonctionnent, donc les résultats vides sont fiables |
| 22h51 | 6 | Défi B : Pret::enRetard() (jointure avec equipements, prêts non rendus dont la date prévue est passée), méthode PretController::retards(), route GET /prets/retards, vue app/Views/retards.php, lien Retards dans le menu, une vérification de plus dans le test | Où comparer avec la date du jour : en PHP après avoir tout lu, ou dans la requête SQL | Dans la requête, avec date('Y-m-d') passée en paramètre : la base ne renvoie que les prêts utiles et le format AAAA-MM-JJ se compare correctement comme du texte |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : une méthode static appartient à la classe et non à un objet : on l'appelle avec Equipement::trouver(3) sans faire new. La connexion est dans une propriété statique parce qu'elle doit être partagée par tout le programme pendant la requête : le premier appel à Database::connexion() ouvre la base, les suivants rendent le même objet PDO (vérifié : connexion() === connexion() donne true). self:: désigne la classe elle-même et sert pour ce qui est statique ; $this-> désigne l'objet en cours et n'existe que dans une méthode d'instance.

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : PHP appelle la fonction au moment où une classe est utilisée (new, appel statique, Classe::class dans un instanceof...) alors qu'elle n'est pas encore chargée ; il lui passe le nom complet, par exemple App\Models\Equipement, qui devient app/Models/Equipement.php. Si le fichier ne porte pas le même nom que la classe, is_file renvoie false, rien n'est chargé et PHP s'arrête avec Fatal error: Uncaught Error: Class "App\Models\Inconnu" not found (essayé avec une classe inexistante).

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : erreur() est appelée depuis l'extérieur de la classe, par le Router, quand aucune route ne correspond (404) ou que la méthode ne va pas (405) : une méthode protected ne pourrait être appelée que depuis un contrôleur. Avec la validation dans Pret::valider(), la règle est écrite une seule fois, au même endroit que l'enregistrement ; elle peut être testée sans navigateur, et toute autre entrée (un autre formulaire, une API) appliquera les mêmes règles sans copier de code.

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : les contrôleurs, le Router, la classe Request et les vues. Ils lisent $_SERVER, $_GET et $_POST, envoient des en-têtes (header, http_response_code) et terminent le script avec exit dans rediriger() et erreur() : le script de test s'arrêterait au premier appel. Il faudrait les tester avec de vraies requêtes HTTP (curl ou navigateur), comme je l'ai fait pour les codes 200, 302, 404, 405 et 409.

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : un seul fichier pour la règle, app/Models/Pret.php (une constante et une condition dans valider()), plus tests/modeles.php pour la vérifier. Aucun contrôleur ni aucune vue n'a changé : le message s'affiche dans la liste d'erreurs déjà prévue. En séance 2, la validation était au milieu de formulaire.php, avec le SQL et le HTML : il aurait fallu modifier cette page, la relire en entier et tester seulement à la main dans le navigateur.

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies | 12 écrites, 12 OK, code de sortie 0 ; en cassant volontairement une vérification : 1 ÉCHEC et code de sortie 1 ; la vraie base data/pret.sqlite a la même empreinte md5 avant et après | Oui |
| `grep -rn "Database" app/Controllers app/Views` | Aucune ligne | Oui |
| `grep -rnE "echo|<html|<div" app/Models` | Aucune ligne | Oui |
| `grep -rnE "\$_GET|\$_POST" app/Models app/Views` | Aucune ligne (contre-essai sur app/Core : 2 lignes dans Request.php) | Oui |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | GET / 200, /equipements/ 200, /equipements/3?q=x 200, /equipements/999 404, /equipements/abc 404, POST /equipements 405, GET /prets/3/retour 405, POST /prets/3/retour 302 puis 409, POST /prets/99/retour 404, /index.php 404, formulaire invalide 200 avec erreurs, formulaire valide 302, /data/pret.sqlite et /app/Core/Database.php 404 | Oui |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : constante DUREE_MAX = 14 et une condition elseif dans Pret::valider() (date_create(sortie)->diff(date_create(retour))->days > 14) ; un fichier de l'application modifié, app/Models/Pret.php, plus deux vérifications dans tests/modeles.php. Essai : un prêt du 28/12/2026 au 01/02/2027 renvoie le formulaire avec « Un prêt ne peut pas dépasser 14 jours. »
- **Même modification dans la séance 2 : fichiers concernés** : formulaire.php, qui mélangeait lecture de $_POST, validation, SQL et HTML ; il aurait fallu trouver la bonne place au milieu de la page et ne pouvoir vérifier qu'en remplissant le formulaire à la main.
- **Conclusion sur la séparation des responsabilités** : une règle de gestion ne touche que le modèle ; le contrôleur et la vue n'ont pas bougé et la règle se vérifie en une seconde avec php tests/modeles.php.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 1, niveau 1 (message d'erreur)
- **Essai seul avant le prompt (durée, résultat)** : 10 minutes, j'ai cherché php.exe dans l'historique de protection de Sécurité Windows, il n'y apparaissait pas
- **Prompt envoyé** : php ne démarre plus et ne montre aucun message, pourquoi et comment le relancer ?
- **Réponse retenue (résumé)** : le code de sortie 0xC0E90002 vient de l'intégrité du code ; le journal Microsoft-Windows-CodeIntegrity/Operational montre que Smart App Control bloque php8.dll car il n'est pas signé. Trois solutions : PHP dans WSL, désactiver Smart App Control, ou PHP dans Docker
- **Réponse rejetée ou modifiée, avec la raison** : désactiver Smart App Control rejeté, car on ne peut plus le réactiver sans réinstaller Windows ; j'ai choisi Docker
- **Vérification effectuée (documentation, test, relecture du code)** : lecture de l'événement 3033 dans le journal Code Integrity, puis php -v dans le conteneur qui affiche PHP 8.4.29 avec pdo_sqlite
- **Apprentissage (une phrase, avec vos mots)** : quand un programme s'arrête sans message, le code de sortie et les journaux de Windows disent souvent qui l'a bloqué.

### Échange n° 2

- **Partie / niveau** : partie 6, niveau 3 (comparer des approches)
- **Essai seul avant le prompt (durée, résultat)** : 10 minutes, j'avais une version qui lisait tous les prêts avec deEquipement puis filtrait en PHP, mais il fallait boucler sur chaque équipement
- **Prompt envoyé** : pour lister les prêts en retard, vaut-il mieux filtrer en PHP ou en SQL, et comment comparer les dates en SQLite ?
- **Réponse retenue (résumé)** : filtrer en SQL avec WHERE date_retour_effective IS NULL AND date_retour_prevue < :jour, une jointure pour avoir la référence de l'équipement, et la date du jour fournie par PHP
- **Réponse rejetée ou modifiée, avec la raison** : la proposition d'utiliser date('now') de SQLite a été remplacée par date('Y-m-d') de PHP, pour que l'application et la base utilisent le même fuseau horaire
- **Vérification effectuée (documentation, test, relecture du code)** : vérification dans tests/modeles.php (le prêt de Hery prévu le 2026-12-20 sort), page /prets/retards affichée, puis vide après POST /prets/3/retour
- **Apprentissage (une phrase, avec vos mots)** : il vaut mieux demander à la base seulement les lignes utiles que tout lire et trier en PHP.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Code Integrity determined that a process (...\php.exe) attempted to load ...\php8.dll that did not meet the Enterprise signing level requirements (php -v ne renvoie rien, code de sortie 0xC0E90002) | Smart App Control est activé sur Windows et refuse php8.dll, qui n'est pas signé | PHP lancé dans Docker : docker run --rm -v dossier:/app -w /app php:8.4-cli php ... | Vérifier php -v en début de séance ; garder une solution de secours (Docker ou WSL) |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B, prêts en retard
- **Démarche suivie** : j'ai suivi le chemin MVC complet : d'abord la méthode du modèle Pret::enRetard() vérifiée dans le script de test, puis la méthode retards() du contrôleur (une seule ligne : appeler le modèle et choisir la vue), la route GET /prets/retards dans config/routes.php, la vue retards.php et le lien dans le menu.
- **Résultat** (captures dans `journal/seance-04/captures/`) : GET /prets/retards renvoie 200 avec le prêt de Hery (ordinateur PC-014, retour prévu le 2026-12-20) ; POST /prets/retards renvoie 405 ; après le retour du prêt, la page affiche « Aucun prêt en retard. » ; le lien Retards est actif sur cette page. Captures : accueil.png, liste.png, detail.png, prets-en-retard.png, erreur-404.png.
- **Limites constatées** : la vérification du test dépend de la date du jour (elle ne passerait plus si l'on revenait avant le 21/12/2026) ; il faudrait pouvoir passer la date à enRetard() pour un test stable. La page n'envoie aucun rappel à l'emprunteur.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> Le modèle lit et écrit les données et applique les règles de gestion. La vue affiche des données déjà prêtes sans toucher à la base. Le contrôleur reçoit la requête, appelle le modèle et choisit la vue ou la redirection.

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> La vue et le contrôleur n'appellent jamais Database et ne contiennent pas de SQL. Le modèle ne produit pas de HTML, ne lit pas $_GET ou $_POST et ne redirige pas.

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> Il charge une classe seulement quand elle est utilisée pour la première fois, sans require à écrire : PHP appelle la fonction donnée à spl_autoload_register. App\Models\Pret devient app/Models/Pret.php : on retire le préfixe App\, on remplace les \ par / et on ajoute .php.

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> Une seule commande vérifie toutes les règles en une seconde, à chaque modification, sur une base temporaire qui ne touche pas la vraie, et on voit tout de suite quelle règle est cassée.

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> Une méthode static s'appelle sur la classe sans new, par exemple Equipement::trouver(3) ou Database::connexion(). Une méthode d'instance s'appelle sur un objet créé avec new et peut utiliser $this, par exemple $routeur->repartir() ou $this->vue() dans un contrôleur, qui lit $this->requete.

**6. Deux limites de ce MVC fait maison**

> 1. Le routeur, Request, Controller et le chargeur sont à maintenir nous-mêmes. 2. Il manque des fonctions courantes : protection CSRF, sessions et messages après redirection, gestion propre des exceptions.

---

## 9. Bilan

- **Une notion maintenant claire** : qui fait quoi entre le modèle, la vue et le contrôleur.
- **Une notion encore floue** : le chargeur automatique et les espaces de noms.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : app/Core/Router.php, (new $classe($requete))->$action(...array_map('intval', $parametres));
- **Part du travail assistée par l'IA** (estimation en %) : 40 %
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. Le chargeur automatique (Composer en fournit un).
  2. La validation des formulaires.
  3. Le routeur.
- **Question à poser en début de séance 5** : quand vaut-il mieux prendre un framework plutôt que ce MVC fait maison ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | x | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | x | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | x | ☐ |
| Écrire un test automatisé simple | ☐ | ☐ | x | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | x | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-04/` du dépôt public
- [x] Captures dans `journal/seance-04/captures/`
- [x] Sources placées dans `seance-04/`, commits poussés
- [x] Tag `seance-04` créé et poussé
