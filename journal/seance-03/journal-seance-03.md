# Journal de la séance 3 : point d'entrée unique et routage

|                                      |                                            |
| ------------------------------------ | ------------------------------------------ |
| **Numéro ETU**                | ETU003361                                  |
| **Nom et prénom**             | RATOVONJANAHARY Gaylor                     |
| **Date**                       | 23/12/2026                                 |
| **Durée réelle**             |                                            |
| **Dépôt public**             | [github.com/GaylorRatovo/m1-pret-materiel](https://github.com/GaylorRatovo/m1-pret-materiel) |
| **Chemin de ce journal**       | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit**             |                                            |
| **Système et version de PHP** | Windows 11 Pro, PHP 8.4.29                 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                                             | 1  | 2  | 3  | 4  |
| ------------------------------------------------------- | -- | -- | -- | -- |
| Lire une requête HTTP (méthode, chemin)               | ☐ | ☐ | x  | ☐ |
| Écrire une expression régulière simple               | ☐ | x  | ☐ | ☐ |
| Organiser du code en plusieurs fichiers                 | ☐ | ☐ | x  | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | x  | ☐ | ☐ |
| Notions de sécurité d'un serveur web                  | ☐ | x  | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

1. Le SQL est au milieu des pages, mélangé avec la validation et le HTML. Au début de la séance 3 c'est toujours le cas ; il partira dans src/actions.php et les pages deviendront des gabarits sans accès à la base.
2. Le tableau des couleurs des états est copié dans index.php, liste.php et detail.php. Toujours là ; il sera écrit une seule fois dans la fonction classe_etat() de src/helpers.php.
3. Les variables $titre et $page sont partagées avec header.php et les liens comme detail.php?id= sont écrits en dur. Toujours là ; la mise en page commune deviendra templates/layout.php, les liens passeront par url() et le lien actif sera calculé à partir du chemin courant.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| ----- | ------ | ------------------- | ----------------------- | ----------------- |
| 22h18 | 1      | public/index.php d'observation, visite de /, /equipements, /equipements/3?q=cam et /n-importe-quoi ; chemin_courant() dans src/helpers.php ; src/config.php (RACINE, DB_FILE, NOM_APPLICATION) ; src/db.php avec une connexion unique | Trouver les fonctions des trous (j'avais pensé à substr et trim) et le mot qui garde la connexion (j'avais pensé à global) | parse_url avec PHP_URL_PATH, rtrim qui n'enlève qu'à droite, static qui garde la valeur entre deux appels ; vérifié avec connecter() === connecter() qui donne true |
| 22h41 | 2      | src/routes.php avec les motifs (\d+), src/router.php avec preg_match, intval, 404 et 405 ; public/index.php qui inclut src/ et appelle repartir() ; actions provisoires qui affichent leur nom ; tests avec curl | Le routeur appelle erreur() qui n'existe qu'en partie 3 | Une version provisoire de erreur() dans helpers.php (code HTTP, message, exit), remplacée en partie 3 |
| 23h09 | 3      | helpers.php complet (e, classe_etat, url, vue, rediriger, erreur) ; une action par route dans actions.php ; layout.php et un gabarit par page ; route POST /prets/{id}/retour avec un bouton dans la fiche ; init.php passe par src/config.php et src/db.php ; suppression de liste.php, detail.php, formulaire.php, index.php et inc/ | Le CSS ne s'appliquait plus sur /equipements/3 : le lien relatif css/style.css devenait /equipements/css/style.css. Je ne comprenais pas ob_start et extract | Liens du layout écrits avec url('/css/style.css'), donc depuis la racine. Pour vue() : extract crée une variable par case du tableau, ob_start garde l'affichage du gabarit au lieu de l'envoyer, ob_get_clean le rend dans $contenu |
| 23h51 | 4      | Tableau des tests avec curl -i et le navigateur, base recréée avec php init.php avant les tests | Quel code renvoyer pour un prêt déjà rendu | 409 Conflict avec la page d'erreur, sans rien modifier dans la base |
| 00h07 | 5      | Base déplacée dans public/, DB_FILE adapté, téléchargement de /pret.sqlite, essais sur /src/db.php, /templates/layout.php et /data/pret.sqlite, puis base remise dans data/ | Aucune | |
|       | 6      |                     |                         |                   |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse :

Observation : toutes les adresses arrivent dans index.php, même /n-importe-quoi. La méthode reste GET, mais l'URI, le chemin et la requête changent. Pour /equipements/3?q=cam, le chemin est /equipements/3 et la requête q=cam.

Avant rtrim, /equipements et /equipements/ sont deux chemins différents : le motif #^/equipements$# ne reconnaît que le premier et le second tomberait en 404. Après rtrim, les deux donnent /equipements et affichent la même page. Le cas / est gardé à part, sinon rtrim le viderait.

Le serveur ne peut envoyer que les fichiers du dossier racine. Avec public/ en racine, src/, templates/ et data/ (la base) ne sont plus téléchargeables ; en séance 2, avec le dossier du projet en racine, data/pret.sqlite se téléchargeait.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse :

Les trois points décompressent le tableau : chaque case devient un argument séparé. Avec [3], action_detail(...[3]) revient à action_detail(3) ; avec un tableau vide, l'action est appelée sans argument.

404 veut dire que l'adresse n'existe pas du tout. 405 veut dire que l'adresse existe mais pas avec cette méthode (POST /equipements, GET /prets/3/retour). Le code dit au client ce qui ne va pas : changer d'adresse ou changer de méthode.

preg_match rend des chaînes ; intval les convertit une seule fois, dans le routeur, pour toutes les routes. Les actions reçoivent un vrai int (leur paramètre est typé int) et n'ont plus à vérifier ou convertir elles-mêmes. Le motif \d+ garantit déjà qu'il n'y a que des chiffres.

Tests : / donne action_accueil (200), /equipements donne action_liste (200), /equipements/3 donne action_detail 3 (200), /equipements/abc donne 404, /prets/nouveau donne action_formulaire (200), POST /equipements donne 405.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse :

Un seul : public/index.php. Les autres fichiers PHP sont dans src/ et templates/, hors de la racine du serveur. Même /index.php tapé dans la barre d'adresse passe par le routeur et répond 404, car aucune route ne s'appelle /index.php.

Chaque ancienne page répétait : le require de inc/db.php, l'appel à connecter(), le tableau des couleurs des états, les variables $titre et $page, le require de header.php et de footer.php, et les liens en dur vers les fichiers .php. Maintenant la connexion est dans src/db.php, les couleurs dans classe_etat(), la mise en page dans templates/layout.php (appelée par vue()), les liens passent par url() et le lien actif se calcule avec chemin_courant().

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse :

Ils ne doivent jamais être dans le dossier exposé par le serveur. Tout ce qui est dans public/ peut être téléchargé tel quel, sans passer par le PHP ; tout ce qui est en dehors n'est lisible que par le code, à travers index.php. Ici : public/ pour index.php, css/ et js/ ; src/, templates/ et data/ à côté.

---

## 3. Tests du routeur (partie 4)

| Test                                          | Résultat observé | Conforme à l'attendu ? |
| --------------------------------------------- | ------------------ | ----------------------- |
| `GET /` | 200, page d'accueil avec les trois cartes | Oui |
| `GET /equipements/` | 200, la liste : rtrim enlève la barre finale | Oui |
| `GET /equipements/3?q=x` | 200, fiche RP-003 : ?q=x est ignoré, le routeur ne regarde que le chemin | Oui |
| `GET /equipements/999` | 404, page d'erreur « Équipement introuvable. » dans le layout (envoyée par action_detail) | Oui |
| `GET /equipements/abc` | 404, « Page introuvable. » : le motif \d+ refuse abc, aucune route ne correspond | Oui |
| `POST /equipements` | 405, « Méthode non autorisée pour cette adresse. » | Oui |
| `GET /prets/3/retour` | 405 : l'adresse existe seulement en POST | Oui |
| `POST /prets/3/retour` (prêt déjà rendu) | Premier envoi : 302 vers /equipements/2 (le prêt de Hery est rendu). Deuxième envoi : 409, « Ce prêt a déjà été rendu. » | Oui : 409 Conflict car la demande contredit l'état du prêt, rien n'est modifié |
| `GET /index.php` | 404 : le fichier existe mais le routeur ne connaît pas le chemin /index.php | Oui : seules les routes de la table sont des pages |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : http://localhost:8000/pret.sqlite répond 200 et le navigateur télécharge le fichier entier (20 480 octets, il commence par « SQLite format 3 »). L'application continue de marcher normalement.
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : 404 pour les trois, avec la page d'erreur de l'application. Ces fichiers ne sont pas dans public/, donc le serveur ne les trouve pas et passe la main au routeur, qui ne connaît pas ces chemins. /pret.sqlite répond aussi 404 une fois la base remise dans data/.
- **Explication du risque** : n'importe qui qui devine le nom du fichier récupère toute la base : noms et e-mails des emprunteurs, historique des prêts. Il pourrait l'ouvrir avec n'importe quel outil SQLite. Le serveur envoie tout fichier présent dans la racine, sans passer par le PHP ni par aucun contrôle.
- **Règle d'architecture retenue** : dans le dossier public, seulement ce qui doit être téléchargé par le navigateur (index.php, CSS, JS, images). La configuration, les mots de passe, le code source et les bases de données restent en dehors de la racine du serveur.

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
| ---------------------- | -------------- | ---------- | ----------------- |
| Pas de message : la fiche /equipements/3 s'affiche sans style (le navigateur demande /equipements/css/style.css, qui répond 404) | Le lien css/style.css du layout est relatif : il se calcule à partir du dossier de l'adresse, qui n'est plus la racine | href="\<?= url('/css/style.css') ?>" et pareil pour js/theme.js | Écrire tous les liens depuis la racine (avec une barre au début) dès qu'on a des adresses à plusieurs niveaux |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-03/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois limites de mon code actuel (pour la séance 4)** :
  1.
  2.
  3.
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence                                             | 1  | 2  | 3  | 4  |
| ------------------------------------------------------- | -- | -- | -- | -- |
| Lire une requête HTTP (méthode, chemin)               | ☐ | ☐ | ☐ | ☐ |
| Écrire une expression régulière simple               | ☐ | ☐ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers                 | ☐ | ☐ | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web                  | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [ ] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-03/` du dépôt public
- [ ] Captures dans `journal/seance-03/captures/`
- [ ] Sources placées dans `seance-03/`, commits poussés
- [ ] Tag `seance-03` créé et poussé
