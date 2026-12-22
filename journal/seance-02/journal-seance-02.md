# Journal de la séance 2 : PHP à l'ancienne et SQLite

|                                      |                                                                                           |
| ------------------------------------ | ----------------------------------------------------------------------------------------- |
| **Numéro ETU**                | ETU003080                                                                                 |
| **Nom et prénom**             | ANDRIAMALALA Rivo Ny Aina Tojonirina                                                      |
| **Date**                       | 22/12/2026                                                                                |
| **Durée réelle**             | 2h07                                                                                      |
| **Dépôt public**             | [https://github.com/Tnyaina/m1-pret-materiel](https://github.com/Tnyaina/m1-pret-materiel) |
| **Chemin de ce journal**       | `journal/seance-02/journal-seance-02.md`                                                |
| **Dernier commit**             | Finalisation séance 2                                                                    |
| **Système et version de PHP** | macOS 27.2.1 et PHP 8.5.1                                                                 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                             | 1  | 2  | 3  | 4  |
| --------------------------------------- | -- | -- | -- | -- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☒ | ☐ | ☐ |
| Connexion et requêtes avec PDO         | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées                   | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST         | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS             | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées                                                                               | Difficulté rencontrée | Solution trouvée |
| ----- | ------ | ------------------------------------------------------------------------------------------------- | ----------------------- | ----------------- |
| 22:59 | 1      | création et initialisation de la base; 2 lancement de init.php                                   |                         |                   |
| 23:18 | 2      | rendu dynamique de liste.php                                                                      |                         |                   |
| 23:53 | 3      | Testé le formulaire                                                                              |                         |                   |
| 00:22 | 4      | rendu dynamique de detail.php <br />tests : ID valide, ID invalide et équipement non disponible |                         |                   |
| 00:33 | 5      | Factorisation et vérification des pages                                                          |                         |                   |
| 00:41 | 6      | Testé l’injection SQL et le XSS en local, puis remis les protections en place.                  |                         |                   |
|       | 7      |                                                                                                   |                         |                   |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : j'ai obtenu 2 fois Base créée : 4 équipements / `PDO::ERRMODE_EXCEPTION` utilise PDO pour lever des exceptions / `.sqlite` n'est pas versionné car il est generé par init.php.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : `<?= ... ?>` est une écriture courte de `<?php echo ... ?>`. `(int)` sert a convertir en entier avant de l’ajouter au lien.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Après un prêt réussi, la page ouvre `detail.php` pour cet équipement. F5 recharge la fiche sans renvoyer le formulaire. Sans redirection, le navigateur peut renvoyer le POST et enregistrer le prêt une deuxième fois.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : envrion 50 lignes communes dans l’en-tête, la navigation et le pied de page. `include` affiche un avertissement si le fichier manque et continue. `require` arrête le script. Le partage de variables est fragile, car le fichier inclus dépend des variables définies ailleurs.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Une requête préparée protège les requêtes SQL. `e()` protège le texte affiché dans la page HTML. Elles protègent contre deux failles différentes et ne se remplacent pas.

---

## 3. Tests du formulaire (partie 3)

| Test                                                                           | Résultat observé                                                              | Conforme au cahier des charges ? |
| ------------------------------------------------------------------------------ | ------------------------------------------------------------------------------- | -------------------------------- |
| Formulaire vide                                                                | Les erreurs obligatoires s’affichent                                           | Oui                              |
| E-mail invalide                                                                | Message affiché et saisie conservée                                           | Oui                              |
| Retour antérieur à la sortie                                                 | Message affiché et dates conservées                                           | Oui                              |
| Prêt valide : prêt enregistré, état de l’équipement modifié             | Prêt enregistré et équipement passé à Prêté                              | Oui                              |
| Actualisation (F5) après enregistrement                                       | Redirection vers detail.php ; F5 recharge la fiche sans renvoyer le formulaire. | Oui                              |
| Équipement déjà prêté, valeur modifiée dans les outils de développement | Prêt refusé avec un message d’erreur                                         | Oui                              |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : `$equipements = $pdo->query("SELECT * FROM equipements WHERE designation LIKE '%$q%' ORDER BY reference")->fetchAll();`
- **Recherche normale** (valeur saisie et résultat) : `Ordinateur` renvoie `PC-014`.
- **Recherche `' OR '1'='1`** : la requête devient `SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference`. Elle renvoie les quatre équipements, car `LIKE '%'` correspond à toutes les désignations.
- **Correction appliquée** (copiez la ligne de code) : `$requete = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');` puis `$requete->execute(['%' . $q . '%']);`
- **Résultat après correction** : la recherche normale renvoie `PC-014`. La valeur d’injection est traitée comme du texte et ne renvoie aucun équipement.

### Expérience B : faille XSS

- **Ligne de code sans échappement** : `<?= $pret['emprunteur'] ?>`
- **Valeur enregistrée** : `<script>alert('XSS')</script>`
- **Comportement observé dans la page** : la réponse HTML contient la balise `<script>` brute. Un navigateur l’interpréterait et afficherait une alerte.
- **Explication** : sans échappement, le navigateur interprète la valeur comme du code HTML et JavaScript.
- **Correction appliquée et résultat** : `<?= e($pret['emprunteur']) ?>`. La balise apparaît comme du texte échappé et ne s’exécute pas.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1, niveau 1
- **Essai seul avant le prompt** (durée, résultat) : 15mn, essayé de comprendre les lignes PDO.
- **Prompt envoyé** : les syntaxes PDO a connaitre pour une connexion ?
- **Réponse retenue** (résumé) : `new PDO('sqlite:' . DB_FILE)` ouvre la base SQLite. `PDO::ERRMODE_EXCEPTION` signale les erreurs. `PDO::FETCH_ASSOC` récupère les résultats avec les noms des colonnes.
- **Réponse rejetée ou modifiée**, avec la raison : Aucune.
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : J’ai lancé `php init.php` deux fois. Les deux fois, le script a affiché Base créée : 4 équipements.
- **Apprentissage** (une phrase, avec vos mots) : PDO permet à PHP de se connecter à des bdd et d’exécuter des requêtes.

---

### Échange n° 2

- **Partie / niveau** : Partie 3, niveau 2
- **Essai seul avant le prompt** : Lecture du cahier des charges.
- **Prompt envoyé** : Aide-moi à comprendre la partie 3 petit à petit et corriger le code à chaque étape.
- **Réponse retenue** : Charger les équipements disponibles et présélectionner celui indiqué dans l’URL.
- **Réponse rejetée ou modifiée** : Aucune.
- **Vérification effectuée** : Les deux pages GET ont répondu `200`. L’équipement 3 était sélectionné avec `?equipement=3`.
- **Apprentissage** : `$_GET` permet de lire l’identifiant passé dans l’URL.

### Échange n° 3

- **Partie / niveau** : Partie 6, niveau 2
- **Essai seul avant le prompt** : 20mn, j’ai suivi les étapes du TP sur mon application locale.
- **Prompt envoyé** : Guide moi sur la partie 6.
- **Réponse retenue** : Comparer la concaténation SQL à une requête préparée, puis retirer et remettre l’échappement HTML.
- **Réponse rejetée ou modifiée** : Aucune.
- **Vérification effectuée** : Tests locaux de recherche et inspection de la réponse HTML avec et sans échappement.
- **Apprentissage** : La requête préparée protège SQL ; `e()` protège l’affichage HTML.

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact                                                  | Cause trouvée                                     | Correction                                     | Comment l'éviter                      |
| ----------------------------------------------------------------------- | -------------------------------------------------- | ---------------------------------------------- | -------------------------------------- |
| Undefined variable $equipements - liste.php, ligne 38                   | Variable non définie.                             | Définir la variable avant le tableau.         | Vérifier son nom et l’ordre du code. |
| Failed to open stream: No such file or directory - liste.php, ligne 15  | Le chemin vers header.php était faux.             | Corriger le chemin du require.                 | Vérifier le chemin du fichier.        |
| SQLSTATE[HY000] [14] unable to open database file - inc/db.php, ligne 6 | Le dossier data manquait ou le chemin était faux. | Créer data et vérifier le chemin de la base. | Vérifier le dossier et le chemin.     |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

GET sert à lire ou rechercher des données. Dans l’application, il sert à chercher un équipement avec ?q=ordinateur

POST sert à envoyer les données d’un formulaire pour créer un prêt. Les valeurs saisies ne sont pas placées dans l’URL

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

Pour empecher les injections sql

**3. Rôle de `htmlspecialchars`, et faille évitée**

Transforme les caractères spéciaux et empeche le navigateur de les interpreter comme du code HTML ou JS,eviter les failles XSS

**4. Pourquoi rediriger après un POST réussi ?**

Pour eviter qu'a l'actualisation il soit enregistrer une deuxième fois

**5. Différence entre `include` et `require`**

`include` affiche un avertissement si le fichier manque et continue. `require` arrête le programme.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

Melanges des requêtes sql et html.

Traitement et affichage dans le meme fichier

---

## 9. Bilan

- **Une notion maintenant claire** : XSS et injection SQL
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 40%
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. requete sql dans les pages
  2. traitement et affichage dans le meme fichier
  3. titrePage et pageActive dois etre defini avant d'inclure l'en-tête
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence                             | 1  | 2  | 3  | 4  |
| --------------------------------------- | -- | -- | -- | -- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO         | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées                   | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST         | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS             | ☐ | ☒ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [X] `php init.php` recrée la base sans erreur
- [X] Numéro ETU renseigné en tête de journal
- [X] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [X] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [X] Tag `seance-02` créé et poussé
