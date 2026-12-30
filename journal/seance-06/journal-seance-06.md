# Journal de la séance 6 : Docker

| | |
|---|---|
| **Numéro ETU** | ETU003361 |
| **Nom et prénom** | RATOVONJANAHARY Gaylor |
| **Date** | 30/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | [github.com/GaylorRatovo/m1-pret-materiel](https://github.com/GaylorRatovo/m1-pret-materiel) |
| **Chemin de ce journal** | `journal/seance-06/journal-seance-06.md` |
| **Dernier commit** | |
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
| | 2 | | | |
| | 3 | | | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : que signifie l'option `--rm` ? Que fait l'option `-v` ? Pourquoi la version de PHP du conteneur peut-elle différer de celle de votre machine sans que cela pose problème ?**

> Réponse : --rm supprime le conteneur dès qu'il s'arrête, sinon il reste dans la liste de docker ps -a comme les anciens conteneurs arrêtés que j'y vois. -v monte un dossier de la machine dans le conteneur : avec -v "$(pwd)":/app, le dossier du projet apparaît dans /app, donc composer install écrit vendor/ sur ma machine et les tests lisent mon code. La version de PHP du conteneur (8.3.38) vient de l'image php:8.3-cli et ne dépend pas de la machine : chaque conteneur emporte son propre PHP, isolé du reste, donc on peut avoir PHP 8.3 dans le conteneur et PHP 8.2 (XAMPP) sur Windows sans conflit, et tous ceux qui utilisent la même image obtiennent exactement la même version.

**Partie 2 : pourquoi copier `composer.json` et `composer.lock` avant le reste du code ? Que se passe-t-il à la deuxième construction sans modification ? Pourquoi Apache sert-il `public/` et pas la racine du projet ?**

> Réponse :

**Partie 3 : pourquoi la configuration vient-elle de l'environnement plutôt que du code ? Quelle différence entre `docker compose down` et `docker compose down -v` ?**

> Réponse :

**Partie 4 : où Docker stocke-t-il le volume sur votre machine (`docker volume inspect`) ? Quelles données de votre application méritent-elles un volume ?**

> Réponse :

**Partie 5 : que se passerait-il à chaque modification de code si `COPY composer...` et `RUN composer install` venaient après `COPY . .` ?**

> Réponse :

---

## 3. Vérifications de l'application conteneurisée

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `docker compose up --build` : application accessible sur `http://localhost:8080` | | |
| Logs du premier démarrage : création de la base | | |
| Logs d'un second démarrage : pas de recréation | | |
| Prêt créé, puis `docker compose down` et `docker compose up` : prêt présent ? | | |
| `docker compose down -v` puis `docker compose up` : état de la base | | |
| Application lancée sans Docker (`php -S localhost:8000 -t public`) | | |
| `php tests/modeles.php` sur la machine hôte | | |

---

## 4. Expériences A et B (parties 4 et 5)

- **Expérience A : résultat avec volume, avec `down -v`, sans volume** :
- **Expérience B : durée de la 2e construction sans modification** :
- **Expérience B : couches recalculées après modification d'une vue, puis de `composer.json`** :
- **Expérience B : taille de l'image et couche la plus lourde** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-06/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre une image et un conteneur**

> 

**2. Rôle d'un volume et exemple de donnée à y placer**

> 

**3. Pourquoi l'ordre des instructions d'un `Dockerfile` influence-t-il la durée de construction ?**

> 

**4. Pourquoi lire la configuration dans les variables d'environnement ?**

> 

**5. À quoi sert un fichier `.dockerignore` ?**

> 

**6. Un avantage et une limite de Docker pour un projet d'étudiant**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois différences imaginées entre SQLite et un serveur de base de données (pour la séance 7)** :
  1.
  2.
  3.
- **Question à poser en début de séance 7** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | ☐ | ☐ |
| Lire un `Dockerfile` | ☐ | ☐ | ☐ | ☐ |
| Écrire un fichier Docker Compose | ☐ | ☐ | ☐ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☐ | ☐ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `docker compose up --build` démarre l'application sur `http://localhost:8080`
- [ ] Données conservées après `docker compose down`, supprimées par `docker compose down -v`
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-06/` du dépôt public
- [ ] Captures dans `journal/seance-06/captures/`
- [ ] Sources placées dans `seance-06/`, commits poussés
- [ ] Tag `seance-06` créé et poussé
