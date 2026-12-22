# Journal de la séance 1 : HTML, CSS et Bootstrap

|                                |                                                                                             |
| ------------------------------ | ------------------------------------------------------------------------------------------- |
| **Numéro ETU**          | ETU003361                                                                                   |
| **Nom et prénom**       | RATOVONJANAHARY Gaylor                                                                      |
| **Date**                 | 22/12/2026                                                                                  |
| **Durée réelle**       | environ 6 h 30 (de 15h27 à 22h, avec les pauses)                                           |
| **Dépôt public**       | [github.com/GaylorRatovo/m1-pret-materiel](https://github.com/GaylorRatovo/m1-pret-materiel) |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md`                                                  |
| **Dernier commit**       | 701c19e (merge du correctif du tableau), puis le commit de ce journal                       |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                          | 1  | 2  | 3  | 4  |
| ------------------------------------ | -- | -- | -- | -- |
| Structure d'une page HTML            | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML                      | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒ | ☐ |
| Grille Bootstrap                     | ☐ | ☒ | ☐ | ☐ |
| Tests responsive                     | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées                                                                                                                                 | Difficulté rencontrée                                                                                             | Solution trouvée                                                                                                                  |
| ----- | ------ | --------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------- |
| 15:27 | 0      | création du dépôt, des dossiers seance-01 et journal/seance-01, premier commit et mise en ligne sur GitHub                                       | erreur Repository not found au push, puis remote origin already exists                                              | j'ai créé le dépôt sur github.com, corrigé l'url avec git remote set-url et changé de compte GitHub                          |
| 16:43 | 1      | Squelette liste.html complété (8 trous), 4 équipements saisis, validateur W3C passé                                                             | oublie du charset                                                                                                   | ecriture du charset                                                                                                                |
| 16:59 | 2      | Ajout de squelette, completion et test de formulaire.html                                                                                           | ---                                                                                                                 | ---                                                                                                                                |
| 17:13 | 3      | habillage avec Bootstrap : barre de navigation, conteneur, tableau rayé avec les pastilles, boutons, formulaire et pied de page                    | la navbar avait les liens collés, le bouton de repli ne s'affichait pas et le rendu n'était pas comme dans la doc | j'utilisais nav au lieu de navbar, il manquait navbar-nav, la zone collapse avec l'id menu et data-bs-theme dark (journal IA n°1) |
| 20:27 | 4      | test des pages à 360, 768 et 1280 px avec F12 et captures                                                                                          | à 360 px le tableau dépassait et la colonne Action était coupée                                                 | j'ai mis le tableau dans une div table-responsive et refait les captures des 3 pages                                               |
| 20:30 | 5      | page detail.html : carte de l'équipement avec la pastille, bouton Emprunter vers le formulaire, historique des prêts, liens Voir vers detail.html | mettre la pastille à droite du titre                                                                               | d-flex avec justify-content-between                                                                                                |
| 20:48 | 6      | défi A : bouton pour passer en thème sombre en JavaScript (js/theme.js)                                                                           | le thème revenait en clair à chaque changement de page                                                            | sauvegarde du choix dans le localStorage (journal IA n°2)                                                                                        |
| 21:39 | -      | correction : le tableau était dans index.html et liste.html était vide                                                                            | le lien Équipements menait à une page blanche                                                                     | j'ai déplacé le tableau dans liste.html et index.html est devenu la page d'accueil                                               |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse :
> -meta viewport indique au navigateur d'utiliser la largeur réelle de l'écran , Sans la balise, les téléphones et teblettes afficheront les pages comme sur ordinateur , puis la réduit , ce qui rendra tout les textes tout petits
> -on separe thead et tbody pour activer des fonctionnalité avancé d'affichage (les styles par defauts) , faciliter la mise en css et la manipulation javascript et aussi d'activé les fonctionnalité d'accéssibilté (ex : lecture auto pour les aveugles)

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : l'id sert a l'utilsation dans la page (correspondance label -> input , indiquation css et selection javascript) et le name est utilisé pour l'envoie a l'envoie du formulaire pour mapper le nom de valeur et la valeur, c'est le name qui servira a PHP

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : la navigation se replie en dessous de 992 px, c'est la classe navbar-expand-lg qui donne ce seuil. Au dessus de 992 px le menu est déplié et en dessous il est caché derrière le bouton.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

L'IA ne m'a servi que pour la syntaxe et la documentation (noms de classes, attributs, méthodes JavaScript). La structure des pages et le code, je les ai écrits moi-même.

### Échange n° 1

- **Partie / niveau** : partie 3, niveau 2 (la navigation)
- **Essai seul avant le prompt** (durée, résultat) : j'ai d'abord essayé seul en copiant l'exemple de la page Navs & tabs de la doc et en ajoutant navbar-toggler. Le bouton de repli ne s'affichait pas, les liens étaient collés et le lien actif ne se voyait presque pas.
- **Prompt envoyé** : « pourquoi ça ne donne pas le rendu comme dans la page de docs de bootstrap et pourquoi le bouton de repli ne s'affiche pas ? » avec des captures de mon rendu.
- **Réponse retenue** (résumé) : nav et navbar sont deux composants différents, seul navbar a le bouton de repli. Il faut data-bs-target="#menu" sur le bouton, une div collapse navbar-collapse avec id="menu" autour des liens, et navbar-nav pour les espacer. bg-dark change seulement le fond, il faut data-bs-theme="dark" pour avoir les liens en clair.
- **Réponse rejetée ou modifiée**, avec la raison : l'IA a proposé du code complet pour toute la page (tableau, pastilles, boutons). Je ne l'ai pas utilisé : je n'ai gardé que la syntaxe (les noms de classes et d'attributs) et les liens vers la doc, parce que je voulais écrire le code moi-même partie par partie pour comprendre. J'ai fait les corrections de la navigation et du conteneur à la main, en vérifiant le rendu après chaque essai.
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : page Navbar de la doc Bootstrap 5.3 et test en mode mobile avec F12 en dessous de 992 px.
- **Apprentissage** (une phrase, avec vos mots) : toutes les classes navbar-quelque-chose dépendent de la classe navbar, et le bouton de repli est caché sur grand écran exprès.

### Échange n° 2

- **Partie / niveau** : partie 6, niveau 3 (défi A, thème sombre)
- **Essai seul avant le prompt** (durée, résultat) : environ 10 min. J'avais trouvé dans la doc Bootstrap 5.3 (page Color modes) qu'il suffit de mettre data-bs-theme="dark" sur la balise html, mais je ne me souvenais plus de la syntaxe JavaScript pour changer un attribut et garder une valeur entre deux pages.
- **Prompt envoyé** : « en JavaScript, quelle est la syntaxe pour lire et modifier un attribut sur la balise html, et comment enregistrer une valeur dans le localStorage ? »
- **Réponse retenue** (résumé) : document.documentElement donne la balise html, getAttribute et setAttribute lisent et changent l'attribut, localStorage.setItem("cle", valeur) enregistre et localStorage.getItem("cle") relit la valeur (null si elle n'existe pas).
- **Réponse rejetée ou modifiée**, avec la raison : l'IA proposait aussi de gérer prefers-color-scheme avec matchMedia. Je ne l'ai pas fait, ce n'était pas demandé et je voulais garder un script court que je comprends (c'est noté dans les limites du défi).
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : pages setAttribute et localStorage sur MDN, puis test dans le navigateur : clic sur le bouton, changement de page, et vérification de la valeur dans F12 > Application > Local Storage.
- **Apprentissage** (une phrase, avec vos mots) : le localStorage garde les valeurs du site même après avoir changé de page ou fermé l'onglet, et il ne stocke que du texte.

4. Erreurs et corrections

| Symptôme ou message                                        | Cause trouvée                                                                       | Correction                                                                      | Comment l'éviter                                                |
| ----------------------------------------------------------- | ------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------- | ---------------------------------------------------------------- |
| les accents s'affichaient mal                               | j'avais oublié le meta charset                                                      | ajout de meta charset UTF-8                                                     | toujours partir du squelette complet                             |
| remote: Repository not found                                | le dépôt n'existait pas encore sur GitHub et le mauvais compte GitHub était actif | création du dépôt sur github.com et changement de compte avec gh auth switch | créer le dépôt avant de push et vérifier le compte connecté |
| error: remote origin already exists                         | j'ai relancé git remote add avec une autre url                                      | git remote set-url origin avec la bonne url                                     | vérifier avec git remote -v                                     |
| 'feature:creation-index' is not a valid branch name         | les deux points sont interdits dans un nom de branche                                | j'ai utilisé feature/creation-index                                            | mettre un slash dans les noms de branche                         |
| merge: feature/creation-index - not something we can merge  | j'avais déjà supprimé la branche (elle était déjà fusionnée)                  | fusion depuis la branche distante origin/feature/creation-formulaire            | fusionner avant de supprimer et vérifier avec git branch        |
| Your local changes would be overwritten by merge            | j'avais des modifications pas commitées sur index.html                              | git stash, puis le merge, puis git stash pop                                    | commiter ou faire un stash avant de changer de branche           |
| vim s'ouvre pendant le merge avec « recording @a »        | git ouvre vim pour le message de merge et j'ai tapé q par erreur                    | q, puis Echap, puis :wq                                                         | mettre le message directement avec -m                            |
| bouton de repli invisible et liens collés                  | j'avais mis class nav au lieu de navbar, sans navbar-nav ni zone collapse            | structure complète de la navbar                                                | partir de la page Navbar de la doc                               |
| texte sombre sur fond sombre dans la barre                  | bg-dark sans data-bs-theme dark                                                      | ajout de data-bs-theme="dark"                                                   | bg-dark change seulement le fond                                 |
| « PrêtéEn panneEn panne » affiché au dessus du tableau | le texte était en dehors des td                                                     | texte remis dans les td                                                         | tout le contenu d'un tableau doit être dans un td ou un th      |
| le script de Bootstrap était mal lu                        | il manquait le > dans </head                                                         | balise corrigée et script mis juste avant                                      | relire les balises fermantes et passer le validateur             |
| le lien Équipements menait à une page blanche             | j'avais mis le tableau dans index.html et liste.html était vide                     | tableau déplacé dans liste.html                                               | relire la liste des fichiers à rendre dans le sujet             |
| tableau coupé à 360 px                                    | le tableau est plus large que l'écran                                               | div table-responsive autour du tableau                                          | tester à 360 px dès la mise en forme                           |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A, thème sombre
- **Démarche suivie** : Bootstrap 5.3 gère déjà le mode sombre avec l'attribut data-bs-theme="dark" sur la balise html. J'ai ajouté un bouton dans la barre de navigation des 3 pages et un fichier js/theme.js chargé après Bootstrap. Au clic il inverse l'attribut, change le texte du bouton et garde le choix dans le localStorage pour qu'il reste quand on change de page.
- **Résultat** (captures dans `journal/seance-01/captures/`) : le bouton Thème sombre / Thème clair change toute la page, et le choix reste quand on passe d'une page à l'autre.
- **Limites constatées** : la page s'affiche un petit moment en clair avant que le script se lance (il est à la fin du body), la préférence du système (prefers-color-scheme) n'est pas prise en compte, et la barre reste sombre dans les deux thèmes.

Pour le défi C (Tailwind), complétez la comparaison :

| Critère                                    | Bootstrap                         | Tailwind |
| ------------------------------------------- | --------------------------------- | -------- |
| Nombre de classes sur la page liste         | pas fait (j'ai choisi le défi A) | -        |
| Lisibilité du HTML                         | -                                 | -        |
| Rapidité pour obtenir un premier résultat | -                                 | -        |
| Liberté de personnalisation                | -                                 | -        |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> navbar, main, section, thead, tbody

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> on associe le champ et le label pour activer les fonctionnalité du formulaire et on le fait avec for et id car l'id d'un element est unique a cette page

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> je ne sais pas

**4. Différence entre `container` et `container-fluid`**

> container ajoute un petit margin mais container-fluid prend tout l'espace horizontal

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> dans notre cas ce sera style.css qui l'emporte car on la declare apres bootstrap et ce sera la sienne qui sera retenu

**6. Intérêt et coût d'un framework CSS**

> un framework css permet de gagner du temps en utilisant les classes deja presente sans perdre la possibilité de personnalisation et le cout sera la taille et le loading de l'app

---

## 7. Bilan

- **Une notion maintenant claire** : comment est construite une navbar Bootstrap (navbar, le bouton relié à la zone collapse par data-bs-target, les liens dans navbar-nav) et la différence entre id et name.
- **Une notion encore floue** : la grille et les breakpoints avec col-md-6, et la différence entre les balises sémantiques et les classes Bootstrap.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : seance-01/liste.html, ligne 15 (aria-controls="menu" aria-expanded="false" sur le bouton de repli)
- **Part du travail assistée par l'IA** (estimation en %) : 35 %, uniquement pour la syntaxe et la documentation
- **Question à poser en début de séance 2** : comment PHP récupère les données du formulaire avec $_POST, et comment revérifier côté serveur ce que required vérifie déjà dans le navigateur ?

### Niveau perçu après la séance

| Compétence                          | 1  | 2  | 3  | 4  |
| ------------------------------------ | -- | -- | -- | -- |
| Structure d'une page HTML            | ☐ | ☐ | ☐ | ☒ |
| Formulaire HTML                      | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒ | ☐ |
| Grille Bootstrap                     | ☐ | ☒ | ☐ | ☐ |
| Tests responsive                     | ☐ | ☐ | ☒ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [X] Numéro ETU renseigné en tête de journal
- [X] Journal placé dans `journal/seance-01/` du dépôt public
- [X] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [X] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
