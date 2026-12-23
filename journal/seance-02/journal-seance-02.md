# Journal de la séance 2 : PHP à l'ancienne et SQLite

|                                      |                                                                                             |
| ------------------------------------ | ------------------------------------------------------------------------------------------- |
| **Numéro ETU**                | ETU003361                                                                                   |
| **Nom et prénom**             | RATOVONJANAHARY Gaylor                                                                      |
| **Date**                       | 22/12/2026                                                                                  |
| **Durée réelle**             | environ 2 h 35 (de 23h03 à 01h38)                                                          |
| **Dépôt public**             | [github.com/GaylorRatovo/m1-pret-materiel](https://github.com/GaylorRatovo/m1-pret-materiel) |
| **Chemin de ce journal**       | `journal/seance-02/journal-seance-02.md`                                                  |
| **Dernier commit**             | 33c26b3 (merge du défi D), puis le commit de ce journal                                    |
| **Système et version de PHP** | Windows 11 Pro, PHP 8.4.29                                                                  |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                             | 1  | 2  | 3  | 4  |
| --------------------------------------- | -- | -- | -- | -- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | x  | ☐ | ☐ |
| Connexion et requêtes avec PDO         | ☐ | x  | ☐ | ☐ |
| Requêtes préparées                   | ☐ | x  | ☐ | ☐ |
| Traitement d'un formulaire POST         | ☐ | ☐ | x  | ☐ |
| Échappement et failles XSS             | ☐ | x  | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées                                                                                                                                                                                                                                       | Difficulté rencontrée                                                          | Solution trouvée                                                                       |
| ----- | ------ | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------- |
| 23:11 | 1      | trous de schema.sql, inc/db.php et init.php complétés, php init.php lancé deux fois (4 équipements), data/pret.sqlite absent de git status                                                                                                            | php introuvable dans le terminal Git Bash                                        | lancer php avec son chemin complet (le PATH n'était pas rechargé dans ce terminal)    |
| 23:25 | 2      | liste.php alimentée par la base : boucle foreach, e() sur chaque texte, pastille selon l'état avec un tableau état → couleur, ligne « Aucun équipement »                                                                                           | tester le cas de la liste vide                                                   | vidé les tables, vérifié le message, puis relancé php init.php                      |
| 23:42 | 3      | formulaire.php : même page en GET et POST, liste des équipements disponibles lue en base, présélection avec ?equipement=3, validation serveur, erreurs listées, saisie conservée, transaction (INSERT + UPDATE), requêtes préparées, redirection | les champs required empêchent d'envoyer le formulaire vide depuis le navigateur | test du formulaire vide en retirant required (F12) et en envoyant la requête avec curl |
| 00:25 | 4      | detail.php?id= : requête préparée, carte de l'équipement, historique du plus récent au plus ancien avec la date de retour effective, 404 si id invalide, bouton Emprunter seulement si disponible ; redirection du formulaire vers le détail        | id=abc ou pas d'id du tout                                                       | (int) donne 0, aucune ligne trouvée donc message et code 404                           |
| 00:38 | 5      | inc/header.php et inc/footer.php, $titre et $page définis dans chaque page avant le require                                                                                                                                                              | la balise \</main> n'était pas indentée pareil dans liste.php                  | remise au même niveau que dans les autres pages                                        |
| 00:54 | 6      | recherche GET sur la désignation : d'abord par concaténation (injection reproduite), puis requête préparée ; XSS reproduite en retirant e() sur le nom de l'emprunteur, puis e() remis                                                               | ' OR '1'='1 affiche tout mais une recherche vide aussi, donc pas très parlant   | essayé aussi zzz' OR 1=1 -- et un UNION sur la table prets                             |
| 01:14 | 7      | défi D : tableau de bord sur index.php avec une seule requête GROUP BY                                                                                                                                                                                  | un état sans équipement n'apparaît pas dans le résultat                      | ?? 0 à l'affichage, boucle sur la liste des 3 états                                   |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse :

- La première fois, le dossier data/ et le fichier pret.sqlite sont créés. La seconde fois, le message est le même (4 équipements) : les DROP TABLE IF EXISTS suppriment les tables et les recréent, donc la base revient à son état de départ et les prêts ajoutés entre-temps sont perdus.
- Avec ERRMODE_EXCEPTION, une erreur SQL lance une exception : le script s'arrête avec le message, le fichier et la ligne. Sans ça, PDO renvoie juste false et l'erreur passe inaperçue.
- Le fichier .sqlite est généré par init.php : on versionne la recette (schema.sql), pas le résultat. C'est un fichier binaire que git ne sait pas comparer, et il contient des données de test (noms, e-mails) qui n'ont rien à faire dans un dépôt public.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse :

Aucune différence de résultat, \<?= ... ?> est le raccourci de \<?php echo ...; ?>. Le (int) force l'id en nombre entier : il ne peut sortir que des chiffres dans le lien, donc rien qui puisse casser l'attribut href ou injecter du code. Pour du texte on utilise e().

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse :

Après l'enregistrement, le serveur répond 302 avec Location, et le navigateur fait un GET sur la nouvelle page. F5 recharge donc ce GET : rien n'est renvoyé. Sans redirection, la dernière requête serait le POST : F5 demanderait de confirmer le renvoi du formulaire et enverrait le même prêt une deuxième fois. Ici le serveur le refuserait (l'équipement est déjà prêté, testé en renvoyant le même POST), mais sur un autre formulaire on aurait un doublon.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse :

- Environ 35 lignes par page (28 pour le head, l'en-tête et la navigation, 7 à 8 pour le pied de page et les scripts), dont seulement 2 changeaient : le titre et le lien actif. Sur les 4 pages, ça faisait plus de 100 lignes répétées.
- Si le fichier n'existe pas, include affiche un avertissement et la page continue, require arrête le script avec une erreur fatale.
- header.php utilise $titre, $page et e() sans que rien ne le dise : si une page oublie de les définir, on a un avertissement et un titre vide. Toutes les variables sont communes : une autre variable $page (pour une pagination par exemple) écraserait celle de l'en-tête.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse :

Non. La requête préparée protège la base contre l'injection SQL, mais elle enregistre la valeur telle quelle : \<script> arrive intact en base puis dans la page (c'est ce qu'a montré l'expérience B). L'échappement protège le navigateur contre le XSS au moment de l'affichage. Ils ne sont pas interchangeables, il faut les deux : requête préparée en entrée de SQL, e() en sortie HTML.

---

## 3. Tests du formulaire (partie 3)

| Test                                                                                    | Résultat observé                                                                                                                                                           | Conforme au cahier des charges ? |
| --------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------- |
| Formulaire vide                                                                         | le navigateur bloque l'envoi à cause de required ; en retirant required (curl) : alerte avec les 3 erreurs (nom obligatoire, e-mail invalide, dates obligatoires)           | Oui                              |
| E-mail invalide                                                                         | toky@ : alerte « L'adresse e-mail n'est pas valide », le nom saisi reste dans le champ                                                                                     | Oui                              |
| Retour antérieur à la sortie                                                          | sortie 2026-12-22, retour 2026-12-20 : alerte « Le retour prévu ne peut pas être avant la date de sortie »                                                               | Oui                              |
| Prêt valide : prêt enregistré, état de l'équipement modifié                       | RP-003 : réponse 302 vers la page (liste.php puis detail.php?id=3 après la partie 4), RP-003 passe à « Prêté » et le prêt apparaît « en cours » dans l'historique | Oui                              |
| Actualisation (F5) après enregistrement                                                | F5 recharge la page affichée après la redirection (GET), aucun prêt en double                                                                                             | Oui                              |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | value de l'option changée en 2 (PC-014, prêté) : alerte « Cet équipement n'est pas disponible », rien n'est enregistré                                                | Oui                              |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : $equipements = $pdo->query("SELECT * FROM equipements WHERE designation LIKE '%" . $q . "%' ORDER BY reference")->fetchAll();
- **Recherche normale** (valeur saisie et résultat) : Raspberry → une ligne, RP-003 Raspberry Pi 4
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication : la requête devient SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference et les 4 équipements s'affichent. L'apostrophe ferme la chaîne du LIKE, donc la suite n'est plus du texte mais du SQL. Comme LIKE '%' prend déjà tout, j'ai essayé aussi :
  - zzz' OR 1=1 -- → ... LIKE '%zzz' OR 1=1 --%' ORDER BY reference : les 4 équipements, OR 1=1 est toujours vrai et -- met la fin en commentaire (même le ORDER BY a sauté, l'ordre a changé) ;
  - zzz' UNION SELECT id, emprunteur, email, 'Prêté' FROM prets -- : le tableau affiche les noms et les e-mails des emprunteurs, on lit une autre table ;
  - ' seule : erreur SQL affichée dans la page avec le chemin complet du fichier.
- **Correction appliquée** (copiez la ligne de code) : $requete = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference'); puis $requete->execute(['%' . $q . '%']);
- **Résultat après correction** : toutes les valeurs ci-dessus sont cherchées comme du texte et donnent « Aucun équipement », plus d'erreur avec ', et Raspberry donne toujours RP-003 (capture captures/recherche-injection-corrigee.png).

### Expérience B : faille XSS

- **Ligne de code sans échappement** : \<?= $pret['emprunteur'] ?> · sorti le \<?= e($pret['date_sortie']) ?>, ... dans detail.php
- **Valeur enregistrée** : \<script>alert('XSS')\</script> comme nom d'emprunteur, sur RP-003
- **Comportement observé dans la page** : le code source de detail.php?id=3 contient la balise \<script>alert('XSS')\</script> telle quelle, et le navigateur l'exécute : une fenêtre « XSS » s'ouvre à l'ouverture de la page.
- **Explication** : le nom est enregistré tel quel en base (la requête préparée le traite comme du texte, c'est normal). Sans échappement, il est recopié dans le HTML et le navigateur le prend pour du code. Le script est stocké : il s'exécute pour chaque personne qui ouvre la page. Un vrai attaquant pourrait voler les cookies ou modifier la page.
- **Correction appliquée et résultat** : \<?= e($pret['emprunteur']) ?> remis. Dans le HTML, les chevrons et les apostrophes sont remplacés par leurs codes (&amp;lt; &amp;gt; &amp;#039;) : le texte s'affiche à l'écran et plus rien ne s'exécute.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 1, niveau 1
- **Essai seul avant le prompt** (durée, résultat) : environ 10 min. J'ai complété les trous de schema.sql et de init.php avec la doc SQLite et la page PDO du manuel PHP, mais je ne savais pas quelle constante mettre pour le mode d'erreur et le mode de récupération dans inc/db.php.
- **Prompt envoyé** : « à quoi servent PDO::ATTR_ERRMODE et PDO::ATTR_DEFAULT_FETCH_MODE, et quelles valeurs on met d'habitude ? »
- **Réponse retenue** (résumé) : ERRMODE_EXCEPTION fait lancer une exception à chaque erreur SQL au lieu de renvoyer false en silence, et FETCH_ASSOC donne chaque ligne sous forme de tableau avec le nom des colonnes comme clés.
- **Réponse rejetée ou modifiée**, avec la raison : l'IA proposait d'entourer la connexion d'un try/catch avec un message personnalisé. Je ne l'ai pas fait : le sujet ne le demande pas, et le message de l'exception est plus utile pour moi pendant le développement.
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : page PDO::setAttribute du manuel PHP, puis php init.php, et un print_r d'une ligne de la table prets pour voir les clés.
- **Apprentissage** (une phrase, avec vos mots) : sans ERRMODE_EXCEPTION une requête fausse ne dit rien, on croit que tout marche alors que rien n'est enregistré.

### Échange n° 2

- **Partie / niveau** : partie 3, niveau 2
- **Essai seul avant le prompt** : environ 15 min. J'avais fait la validation et l'INSERT avec une requête préparée, mais je ne savais pas comment enregistrer le prêt et changer l'état de l'équipement en même temps, ni pourquoi ma page continuait après le header Location.
- **Prompt envoyé** : « comment faire une transaction avec PDO pour un INSERT puis un UPDATE, et est-ce qu'il faut quelque chose après header('Location: ...') ? »
- **Réponse retenue** : beginTransaction() avant les deux requêtes et commit() après, comme ça les deux sont enregistrées ensemble ou pas du tout. Après header() il faut exit, parce que header n'arrête pas le script, et header doit être appelé avant tout affichage.
- **Réponse rejetée ou modifiée** : l'IA proposait un try/catch avec rollBack() et une variable de message de succès dans la session. Je n'ai pas gardé la session, ce n'était pas demandé ; pour le rollBack, si une exception arrive avant commit, la transaction n'est jamais validée, donc j'ai gardé la version courte.
- **Vérification effectuée** : manuel PHP (PDO::beginTransaction, header), puis test d'un prêt valide : réponse 302, état « Prêté » dans la liste, et F5 sans doublon.
- **Apprentissage** : une transaction c'est tout ou rien, et une redirection c'est header plus exit.

### Échange n° 3

- **Partie / niveau** : partie 7, niveau 3 (défi D)
- **Essai seul avant le prompt** : environ 10 min. J'avais écrit la requête GROUP BY etat avec COUNT(*) et je récupérais les lignes avec fetchAll(), mais j'obtenais une liste de petits tableaux et je ne savais pas comment afficher directement le nombre pour un état.
- **Prompt envoyé** : « avec PDO, comment récupérer le résultat d'un GROUP BY sous forme de tableau état => nombre ? »
- **Réponse retenue** : fetchAll(PDO::FETCH_KEY_PAIR) quand la requête a deux colonnes : la première devient la clé, la deuxième la valeur.
- **Réponse rejetée ou modifiée** : l'IA proposait aussi trois requêtes COUNT séparées avec WHERE etat = ?. Je ne l'ai pas fait, le défi demande une seule requête de regroupement. J'ai ajouté moi-même le ?? 0 quand j'ai vu qu'un état sans équipement n'apparaît pas dans le résultat.
- **Vérification effectuée** : page PDOStatement::fetchAll du manuel PHP, affichage de l'accueil (2, 1, 1), puis après un prêt (1, 2, 1).
- **Apprentissage** : GROUP BY ne renvoie que les groupes qui existent, il faut prévoir la valeur 0 à l'affichage.

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact                                                                                              | Cause trouvée                                                                                    | Correction                                         | Comment l'éviter                                     |
| ------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------- | -------------------------------------------------- | ----------------------------------------------------- |
| bash: php: command not found                                                                                        | PHP installé après l'ouverture du terminal Git Bash, PATH pas rechargé                         | chemin complet de php.exe (ou rouvrir le terminal) | rouvrir les terminaux après une installation         |
| PDOException: SQLSTATE[HY000]: General error: 1 unrecognized token: "' ORDER BY reference" dans seance-02/liste.php | recherche de ' avec la requête construite par concaténation : l'apostrophe casse la chaîne SQL | requête préparée                                | jamais de valeur utilisateur concaténée dans du SQL |
| warning: in the working copy of 'seance-02/inc/db.php', LF will be replaced by CRLF                                 | fins de ligne Unix dans le fichier, git configuré avec core.autocrlf=true sous Windows           | rien à corriger, git convertit tout seul          | simple avertissement                                  |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : D, tableau de bord
- **Démarche suivie** : une seule requête SELECT etat, COUNT(*) FROM equipements GROUP BY etat lue avec fetchAll(PDO::FETCH_KEY_PAIR), qui donne directement un tableau état → nombre. Sur index.php, une carte Bootstrap par état avec la même couleur que les pastilles. Je boucle sur la liste des 3 états (et pas sur le résultat) pour avoir toujours les 3 cartes dans le même ordre, avec ?? 0 pour un état qui n'a aucun équipement (il n'apparaît pas dans le GROUP BY). query() suffit car aucune valeur ne vient de l'utilisateur.
- **Résultat** (captures dans `journal/seance-02/captures/`) : 2 Disponible, 1 Prêté, 1 En panne avec la base de départ ; après un prêt sur RP-003 : 1, 2, 1 (captures/tableau-de-bord.png).
- **Limites constatées** : le tableau état → couleur est maintenant copié dans trois pages (index, liste, detail) ; il n'y a pas de lien d'une carte vers la liste filtrée par état ; les prêts en retard (date de retour prévue dépassée) ne sont pas comptés.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

GET est une commande pour récupérer des données et ses paramètres sont dans l'URL, mais POST les envoie dans le body de la requête.

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

Pour éviter les failles de sécurité.

**3. Rôle de `htmlspecialchars`, et faille évitée**

Elle évite de faire interpréter les caractères spéciaux HTML et donc évite que le code soit détourné.

**4. Pourquoi rediriger après un POST réussi ?**

Je pense pour cacher les données.

**5. Différence entre `include` et `require`**

La différence est que lorsqu'on utilise include, si le fichier inclus n'est pas accessible ou a un problème, le script continue quand même, mais avec require le script s'arrête tout de suite.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

Le code est répété dans plusieurs pages, et les liens sont écrits en dur.

---

## 9. Bilan

- **Une notion maintenant claire** : tout
- **Une notion encore floue** : rien
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : seance-02/formulaire.php, ligne 91 (la condition avec ? et : qui ajoute selected sur l'option)
- **Part du travail assistée par l'IA** (estimation en %) : 50 %
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. le SQL est au milieu des pages, mélangé avec la validation et le HTML (formulaire.php fait tout dans un seul fichier)
  2. le tableau des couleurs des états est copié dans index.php, liste.php et detail.php
  3. les variables $titre et $page sont partagées avec header.php sans que rien ne les vérifie, et les liens vers les fichiers (detail.php?id=) sont écrits en dur partout
- **Question à poser en début de séance 3** : comment empêcher d'ouvrir le fichier .sqlite depuis le navigateur ?

### Niveau perçu après la séance

| Compétence                             | 1  | 2  | 3  | 4  |
| --------------------------------------- | -- | -- | -- | -- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | x  | ☐ |
| Connexion et requêtes avec PDO         | ☐ | ☐ | x  | ☐ |
| Requêtes préparées                   | ☐ | ☐ | x  | ☐ |
| Traitement d'un formulaire POST         | ☐ | ☐ | x  | ☐ |
| Échappement et failles XSS             | ☐ | x  | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [X] `php init.php` recrée la base sans erreur
- [X] Numéro ETU renseigné en tête de journal
- [X] Journal placé dans `journal/seance-02/` du dépôt public
- [X] Captures dans `journal/seance-02/captures/`
- [X] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [X] Tag `seance-02` créé et poussé
