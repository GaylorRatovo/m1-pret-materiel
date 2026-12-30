# Journal de la séance 6 : Docker

| | |
|---|---|
| **Numéro ETU** | ETU003361 |
| **Nom et prénom** | RATOVONJANAHARY Gaylor |
| **Date** | 30/12/2026 |
| **Durée réelle** | environ 2 h 50 en deux temps : de 11h10 à 13h00 (mise en place et parties 1 à 3), puis de 22h00 à 23h05 (parties 4 à 6 et bilan) |
| **Dépôt public** | [github.com/GaylorRatovo/m1-pret-materiel](https://github.com/GaylorRatovo/m1-pret-materiel) |
| **Chemin de ce journal** | `journal/seance-06/journal-seance-06.md` |
| **Dernier commit** | 748bbbe (Merge branch 'feature/defi-healthcheck') |
| **Système et version de Docker** | Windows 11 Pro, Docker Desktop avec Docker 29.6.2 (build dfc4efb) et Docker Compose v5.3.1, PHP 8.2.12 de XAMPP sur la machine hôte |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | x | ☐ |
| Lire un `Dockerfile` | ☐ | ☐ | x | ☐ |
| Écrire un fichier Docker Compose | ☐ | x | ☐ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | x | ☐ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☐ | x | ☐ |

Notez le résultat de `docker --version` et de `docker run hello-world`, ou le message d'erreur exact en cas d'échec.

docker --version affiche Docker version 29.6.2, build dfc4efb. docker run hello-world affiche Hello from Docker! puis This message shows that your installation appears to be working correctly. Le démon Docker Desktop était arrêté au départ (docker info ne répondait pas), je l'ai démarré avant de lancer ces commandes.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 11h55 | 1 | Lancé hello-world, php:8.3-cli php -v (PHP 8.3.38) et php -m (PDO, pdo_sqlite et sqlite3 présents), docker images et docker ps -a, puis composer install et les 15 tests de l'application dans des conteneurs, sans PHP installé pour cela | docker ps -a montre aussi d'anciens conteneurs arrêtés d'autres projets, qui restent tant qu'on ne les supprime pas | C'est justement ce que l'option --rm évite : mes conteneurs de test disparaissent dès qu'ils s'arrêtent |
| 12h20 | 2 | Créé docker/apache.conf et docker/entrypoint.sh, complété le Dockerfile (php, public, application, install, 80, entrypoint.sh), écrit .dockerignore, construit l'image pret-materiel et lancé docker run --rm -p 8080:80 : 200 sur /, /equipements et /equipements/2, 404 sur /data/pret.sqlite et /vendor/autoload.php | Sous Git Bash, docker run pret-materiel ls -la /var/www/html répondait cannot access 'C:/Program Files/Git/var/www/html' | MSYS_NO_PATHCONV=1 devant la commande. J'ai aussi ajouté un .gitattributes (eol=lf pour les .sh) pour que Git sous Windows ne mette pas de fins de ligne CRLF dans entrypoint.sh, que sh ne saurait pas lire |
| 13h00 | 3 | Écrit docker-compose.yml (service web, port 8080:80, variable DB_FILE, volume donnees sur /var/www/html/data) ; config.php lit DB_FILE avec getenv() et garde le chemin de la séance 5 par défaut ; docker compose up --build, prêt créé, down puis up : le prêt est toujours là | Pour vérifier l'application sans Docker, PHP sous Windows était bloqué par Smart App Control (voir section 6) | Installé XAMPP 8.2.12, dont le PHP n'est pas bloqué : php -S localhost:8000 -t public et php tests/modeles.php fonctionnent sur la machine hôte |
| 22h20 | 4 | Expérience A : avec volume, avec down -v, sans volume (lignes volumes en commentaire), puis volume rétabli ; docker volume inspect | Le premier prêt de test ne se créait pas : le formulaire revenait avec Cet équipement n'est pas disponible. | L'équipement 4 est En panne ; j'ai utilisé les équipements 1 et 3, disponibles |
| 22h35 | 5 | Expérience B : deux constructions de suite, modification d'une vue puis de composer.json, docker history et docker images | Après avoir modifié la vue, toutes les couches restaient en cache | Mon ajout était identique à celui d'un essai précédent, déjà en cache : le cache se base sur le contenu des fichiers. Avec un contenu nouveau, COPY . . et les couches suivantes sont refaites |
| 23h00 | 6 | Défi B : healthcheck curl sur http://localhost/ dans docker-compose.yml, état vérifié avec docker compose ps, puis panne simulée en renommant public/index.php dans le conteneur | Il fallait une commande de test présente dans l'image | curl est déjà installé dans l'image php:8.3-apache (which curl le trouve), pas besoin de l'ajouter |

### Questions posées par le TP

**Partie 1 : que signifie l'option `--rm` ? Que fait l'option `-v` ? Pourquoi la version de PHP du conteneur peut-elle différer de celle de votre machine sans que cela pose problème ?**

> Réponse : --rm supprime le conteneur dès qu'il s'arrête, sinon il reste dans la liste de docker ps -a comme les anciens conteneurs arrêtés que j'y vois. -v monte un dossier de la machine dans le conteneur : avec -v "$(pwd)":/app, le dossier du projet apparaît dans /app, donc composer install écrit vendor/ sur ma machine et les tests lisent mon code. La version de PHP du conteneur (8.3.38) vient de l'image php:8.3-cli et ne dépend pas de la machine : chaque conteneur emporte son propre PHP, isolé du reste, donc on peut avoir PHP 8.3 dans le conteneur et PHP 8.2 (XAMPP) sur Windows sans conflit, et tous ceux qui utilisent la même image obtiennent exactement la même version.

**Partie 2 : pourquoi copier `composer.json` et `composer.lock` avant le reste du code ? Que se passe-t-il à la deuxième construction sans modification ? Pourquoi Apache sert-il `public/` et pas la racine du projet ?**

> Réponse : Docker garde chaque couche en cache tant que l'instruction et les fichiers qu'elle copie ne changent pas. En copiant d'abord composer.json et composer.lock, la couche composer install ne dépend que de ces deux fichiers : quand je modifie le code, seules COPY . . et les couches suivantes sont refaites, et les dépendances ne sont pas téléchargées de nouveau. À la deuxième construction sans modification, toutes les couches viennent du cache (CACHED) et la construction prend environ 3 secondes. Apache sert public/ parce que c'est le seul dossier qui doit être accessible par une adresse : la base dans data/ et le code de app/, config/ et vendor/ restent hors d'atteinte, comme avec php -S -t public aux séances précédentes (vérifié : /data/pret.sqlite et /vendor/autoload.php donnent 404).

Explication ligne par ligne des fichiers fournis.

Fichier docker/apache.conf :

- Directory /var/www/html/public (balise ouvrante) : les règles qui suivent s'appliquent au dossier public du conteneur, la racine du site.
- AllowOverride None : Apache ignore les fichiers .htaccess, toute la configuration est dans ce fichier.
- Require all granted : tout le monde peut lire ce dossier ; sans cette ligne Apache refuse l'accès (erreur 403).
- FallbackResource /index.php : quand l'adresse ne correspond à aucun fichier réel, par exemple /equipements/2, Apache donne la requête à index.php, le point d'entrée de Flight. C'est ce qui fait marcher les adresses de l'application.
- /Directory (balise fermante) : fin du bloc.

Fichier docker/entrypoint.sh :

- #!/bin/sh : le script est exécuté par le shell sh.
- set -e : le script s'arrête à la première commande qui échoue, au lieu de démarrer Apache avec une base mal créée.
- cd /var/www/html : on se place dans le dossier de l'application, pour que les chemins relatifs (data/pret.sqlite, init.php) soient justes.
- if [ ! -f "${DB_FILE:-data/pret.sqlite}" ]; then : si le fichier de la base n'existe pas encore. ${DB_FILE:-data/pret.sqlite} vaut la variable DB_FILE si elle est définie, sinon data/pret.sqlite.
- echo "Première exécution : création de la base" : message visible dans docker compose logs, uniquement quand la base est créée.
- runuser -u www-data -- php init.php : crée la base en tant qu'utilisateur www-data, celui d'Apache ; une base créée par root ne serait pas modifiable par Apache.
- fi : fin du si.
- exec "$@" : remplace le script par la commande reçue en arguments, ici le CMD apache2-foreground. Apache devient le processus principal du conteneur et reçoit directement le signal d'arrêt de docker stop.

**Partie 3 : pourquoi la configuration vient-elle de l'environnement plutôt que du code ? Quelle différence entre `docker compose down` et `docker compose down -v` ?**

> Réponse : Le même code doit tourner partout sans être modifié : sur ma machine avec data/pret.sqlite, dans le conteneur avec /var/www/html/data/pret.sqlite, et plus tard sur un serveur avec d'autres valeurs et des mots de passe qu'on ne doit pas versionner. C'est celui qui lance l'application qui fournit la configuration ; config.php lit DB_FILE avec getenv() et garde le chemin de la séance 5 par défaut, donc l'application marche encore sans Docker. docker compose down arrête et supprime les conteneurs et le réseau mais garde le volume donnees : au prochain up, la base et les prêts sont toujours là. docker compose down -v supprime en plus les volumes : la base est perdue et l'entrée la recrée au démarrage suivant (message Première exécution dans les logs).

**Partie 4 : où Docker stocke-t-il le volume sur votre machine (`docker volume inspect`) ? Quelles données de votre application méritent-elles un volume ?**

> Réponse : docker volume inspect seance-06_donnees donne le Mountpoint /var/lib/docker/volumes/seance-06_donnees/_data, avec le pilote local. Avec Docker Desktop sous Windows, ce chemin n'est pas directement sur mon disque C: : il est dans la machine virtuelle Linux de Docker Desktop (WSL 2), c'est pourquoi je ne le vois pas dans l'explorateur. Ce qui mérite un volume, ce sont les données créées pendant l'utilisation et qu'on ne peut pas reconstruire à partir du code : la base pret.sqlite (équipements et prêts) et le journal des accès data/acces.log ajouté à la séance 5. Le code, vendor/ et la configuration n'en ont pas besoin, ils viennent de l'image.

**Partie 5 : que se passerait-il à chaque modification de code si `COPY composer...` et `RUN composer install` venaient après `COPY . .` ?**

> Réponse : COPY . . change à chaque modification du code. Si COPY composer... et RUN composer install venaient après, leur cache serait perdu à chaque fois : Docker relancerait composer install et téléchargerait de nouveau toutes les dépendances, même sans avoir touché composer.json. Dans mon expérience, une modification de composer.json, qui refait composer install, a pris 9,8 s contre 5,4 s pour une simple vue ; avec plus de dépendances l'écart serait bien plus grand.

---

## 3. Vérifications de l'application conteneurisée

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `docker compose up --build` : application accessible sur `http://localhost:8080` | 200 sur /, /equipements et /equipements/2, 404 sur /rien et /data/pret.sqlite, 405 pour POST /equipements | Oui |
| Logs du premier démarrage : création de la base | Première exécution : création de la base, puis Base créée : 4 équipements, puis le démarrage d'Apache | Oui |
| Logs d'un second démarrage : pas de recréation | Aucun message de création, Apache démarre directement | Oui |
| Prêt créé, puis `docker compose down` et `docker compose up` : prêt présent ? | Le prêt de Rakoto Jean (équipement 1) est toujours affiché | Oui |
| `docker compose down -v` puis `docker compose up` : état de la base | Volume supprimé, base recréée avec les 4 équipements de départ, le prêt a disparu | Oui |
| Application lancée sans Docker (`php -S localhost:8000 -t public`) | Avec le PHP 8.2.12 de XAMPP : init.php crée data/pret.sqlite (chemin par défaut), 200 sur /, /equipements et /equipements/2, 404 sur /rien | Oui |
| `php tests/modeles.php` sur la machine hôte | 15 vérifications OK, Toutes les vérifications réussissent. | Oui |

---

## 4. Expériences A et B (parties 4 et 5)

- **Expérience A : résultat avec volume, avec `down -v`, sans volume** : avec le volume, le prêt de Rabe Paul (équipement 3) est toujours présent après down puis up -d, et les logs n'affichent pas de création. Avec down -v, le volume seance-06_donnees est supprimé, l'entrée affiche Première exécution : création de la base et Base créée : 4 équipements, et le prêt a disparu. Sans volume, le prêt de Rasoa Marie est visible, puis il disparaît après down et up -d et la base est recréée, car elle vivait dans le conteneur supprimé. Volume rétabli ensuite : un nouveau prêt survit de nouveau à down et up.
- **Expérience B : durée de la 2e construction sans modification** : 3,1 s, toutes les couches viennent du cache.
- **Expérience B : couches recalculées après modification d'une vue, puis de `composer.json`** : après modification de app/Views/accueil.php, 4 couches sont refaites (COPY . ., composer dump-autoload, COPY entrypoint.sh et chmod), en 5,4 s. Après ajout d'une description dans composer.json, 6 couches sont refaites (COPY composer.json composer.lock, composer install puis les 4 mêmes), en 9,8 s. Les couches du dessus (Apache, apt-get, Composer) restent en cache. Les deux fichiers ont été remis dans leur état d'origine après l'expérience.
- **Expérience B : taille de l'image et couche la plus lourde** : docker images indique 775 Mo sur le disque (196 Mo compressés). La couche la plus lourde fait 365 Mo, c'est le RUN apt-get de l'image de base php:8.3-apache ; parmi mes couches, la plus lourde est apt-get install git unzip (38 Mo), puis composer install (492 ko).

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 2, niveau 1
- **Essai seul avant le prompt (durée, résultat)** : 10 min, j'ai complété les trous mais je ne comprenais pas comment ENTRYPOINT trouve entrypoint.sh sans chemin complet, ni le rôle de exec "$@" à la fin du script
- **Prompt envoyé** : Dans un Dockerfile avec ENTRYPOINT ["entrypoint.sh"] et CMD ["apache2-foreground"], comment Docker trouve le script et que fait exec "$@" à la fin du script ?
- **Réponse retenue (résumé)** : le script est copié dans /usr/local/bin, qui fait partie du PATH du conteneur. Docker lance l'ENTRYPOINT en lui donnant le CMD en arguments, donc "$@" vaut apache2-foreground, et exec remplace le shell par Apache, qui devient le processus principal
- **Réponse rejetée ou modifiée, avec la raison** : l'IA proposait d'écrire le chemin complet /usr/local/bin/entrypoint.sh ; je garde la forme du sujet, qui fonctionne grâce au PATH
- **Vérification effectuée (documentation, test, relecture du code)** : docker compose logs montre le message de l'entrée puis le démarrage d'Apache, et docker compose down arrête le conteneur tout de suite, signe qu'Apache reçoit bien le signal d'arrêt
- **Apprentissage (une phrase, avec vos mots)** : l'entrée prépare le conteneur, puis passe la main à la vraie commande avec exec.

### Échange n° 2

- **Partie / niveau** : Partie 5, niveau 2
- **Essai seul avant le prompt (durée, résultat)** : 5 min, j'avais modifié une vue mais toutes les couches restaient CACHED ; je pensais que le cache regardait la date des fichiers
- **Prompt envoyé** : Pourquoi docker build met toutes les couches en CACHED alors que j'ai modifié un fichier de app/Views/ ?
- **Réponse retenue (résumé)** : le cache de COPY se base sur le contenu des fichiers (une empreinte), pas sur leur date ; mon ajout était exactement le même qu'à un essai précédent, dont les couches étaient déjà en cache
- **Réponse rejetée ou modifiée, avec la raison** : l'IA proposait docker build --no-cache ; rejeté, car cela refait toutes les couches et fausse la mesure demandée
- **Vérification effectuée (documentation, test, relecture du code)** : nouvelle modification avec un contenu différent : COPY . . et les 3 couches suivantes sont refaites
- **Apprentissage (une phrase, avec vos mots)** : Docker compare le contenu des fichiers copiés, pas leur date.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| ls: cannot access 'C:/Program Files/Git/var/www/html': No such file or directory (docker run pret-materiel ls -la /var/www/html lancé sous Git Bash) | Git Bash convertit les chemins qui commencent par / en chemins Windows avant de les passer à docker | MSYS_NO_PATHCONV=1 devant la commande | Utiliser PowerShell, ou cette variable sous Git Bash |
| Une stratégie de contrôle d'application a bloqué ce fichier (ext\php_pdo_sqlite.dll, au démarrage du PHP 8.3 installé avec winget) | Smart App Control de Windows 11 bloque les fichiers non signés que Microsoft ne connaît pas encore, ce qui est le cas des versions récentes de PHP | Installé XAMPP 8.2.12, dont les fichiers ne sont pas bloqués, et ajouté C:\xampp\php au PATH | Vérifier php -m après une installation ; à défaut, lancer PHP dans un conteneur comme en partie 1 |
| Cet équipement n'est pas disponible. (formulaire /prets/nouveau, réponse 200 au lieu de la redirection 303) | L'équipement 4 est En panne, la règle du modèle refuse le prêt | Prêts de test créés sur les équipements 1 et 3, disponibles | Regarder l'état de l'équipement avant de créer un prêt de test |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B, contrôle de santé.
- **Démarche suivie** : ajouté au service web un bloc healthcheck qui lance curl -fsS -o /dev/null http://localhost/ toutes les 10 s, avec 3 s maximum par essai, 3 échecs avant l'état unhealthy et 5 s de délai au démarrage. L'option -f fait échouer curl quand la réponse est une erreur HTTP (4xx ou 5xx) : le contrôle vérifie que la page répond vraiment, pas seulement que le port est ouvert. Pour vérifier qu'une panne est détectée, j'ai renommé public/index.php dans le conteneur, puis je l'ai remis.
- **Résultat** (captures dans `journal/seance-06/captures/`) : docker compose ps affiche Up 1 second (health: starting), puis Up 14 seconds (healthy). Pendant la panne, curl répond trois fois curl: (22) The requested URL returned error: 403 et l'état passe à unhealthy ; une fois index.php remis, il revient à healthy. Captures de l'application conteneurisée : accueil.png, liste.png, detail-pret-conserve.png (prêt conservé grâce au volume) et retards.png.
- **Limites constatées** : avec docker compose, un conteneur unhealthy est seulement signalé, il n'est pas redémarré tout seul. Le test ne regarde que la page d'accueil : si l'écriture dans la base échouait, l'état resterait healthy. Et curl doit être présent dans l'image.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre une image et un conteneur**

> L'image est un modèle figé en lecture seule, fait de couches : le système, PHP, Apache et le code de l'application. Le conteneur est une instance de cette image en train de tourner, isolée de la machine ; à partir d'une même image on peut lancer plusieurs conteneurs, et supprimer un conteneur ne touche pas l'image.

**2. Rôle d'un volume et exemple de donnée à y placer**

> Un volume est un espace de stockage géré par Docker qui survit à la suppression du conteneur. On y met les données créées pendant l'utilisation : ici la base pret.sqlite avec les équipements et les prêts, montée sur /var/www/html/data par le volume donnees.

**3. Pourquoi l'ordre des instructions d'un `Dockerfile` influence-t-il la durée de construction ?**

> Chaque instruction crée une couche gardée en cache. Dès qu'une couche change, toutes les couches suivantes sont refaites. On place donc en haut ce qui change rarement (Apache, outils, dépendances Composer) et en bas ce qui change souvent (le code) : une modification de vue ne refait que 4 couches, alors qu'une modification de composer.json refait aussi composer install.

**4. Pourquoi lire la configuration dans les variables d'environnement ?**

> Pour que le même code tourne partout sans modification : seule la valeur fournie au démarrage change (DB_FILE sur ma machine, dans le conteneur ou sur un serveur). Les mots de passe et chemins propres à une machine ne sont pas écrits dans les fichiers versionnés, et une valeur par défaut garde l'application utilisable sans Docker.

**5. À quoi sert un fichier `.dockerignore` ?**

> Il liste les fichiers que Docker ne doit pas envoyer à la construction de l'image : .git, vendor (refait dans l'image par composer install), les bases data/*.sqlite, le Dockerfile et les fichiers Compose. L'image est plus légère, ne contient pas mes données locales, et le cache n'est pas cassé par des fichiers inutiles.

**6. Un avantage et une limite de Docker pour un projet d'étudiant**

> Avantage : l'application tourne de la même façon chez tout le monde avec une seule commande, sans installer PHP ni Composer ; c'est ce qui m'a permis de travailler quand PHP était bloqué sur mon Windows. Limite : c'est lourd, l'image fait 775 Mo, Docker Desktop consomme beaucoup de mémoire, et il faut apprendre beaucoup de notions nouvelles (couches, volumes, chemins sous Windows).

---

## 9. Bilan

- **Une notion maintenant claire** : le volume, les données survivent à docker compose down mais pas à docker compose down -v, et sans volume elles disparaissent avec le conteneur.
- **Une notion encore floue** : le cache de construction, savoir exactement quand une couche est refaite (le contenu des fichiers compte, pas leur date, et tout ce qui suit est refait).
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : docker/entrypoint.sh, dernière ligne, exec "$@".
- **Part du travail assistée par l'IA** (estimation en %) : 30 %
- **Trois différences imaginées entre SQLite et un serveur de base de données (pour la séance 7)** :
  1. SQLite est un fichier que PHP ouvre directement ; un serveur est un programme qu'on joint par le réseau avec un hôte, un port et un nom de base.
  2. Un serveur gère des utilisateurs avec mots de passe et peut servir plusieurs applications en même temps.
  3. Avec Docker, le serveur tourne dans son propre conteneur avec son propre volume, au lieu d'un simple fichier dans data/.
- **Question à poser en début de séance 7** : dans Compose, comment le conteneur web trouve-t-il le conteneur PostgreSQL (nom du service, réseau) ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | ☐ | x |
| Lire un `Dockerfile` | ☐ | ☐ | x | ☐ |
| Écrire un fichier Docker Compose | ☐ | ☐ | x | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☐ | x | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☐ | x | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `docker compose up --build` démarre l'application sur `http://localhost:8080`
- [x] Données conservées après `docker compose down`, supprimées par `docker compose down -v`
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-06/` du dépôt public
- [x] Captures dans `journal/seance-06/captures/`
- [x] Sources placées dans `seance-06/`, commits poussés
- [x] Tag `seance-06` créé et poussé
