# Journal de la séance 2 : PHP à l'ancienne et SQLite

|                                      |                                                                                           |
| ------------------------------------ | ----------------------------------------------------------------------------------------- |
| **Numéro ETU**                | ETU003080                                                                                 |
| **Nom et prénom**             | ANDRIAMALALA Rivo Ny Aina Tojonirina                                                      |
| **Date**                       | 22/12/2026                                                                                |
| **Durée réelle**             | Début à 22:46                                                                           |
| **Dépôt public**             | [https://github.com/Tnyaina/m1-pret-materiel](https://github.com/Tnyaina/m1-pret-materiel) |
| **Chemin de ce journal**       | `journal/seance-02/journal-seance-02.md`                                                |
| **Dernier commit**             |                                                                                           |
| **Système et version de PHP** | macOS 27.2.1 et PHP 8.5.1                                                                 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                             | 1  | 2  | 3  | 4  |
| --------------------------------------- | -- | -- | -- | -- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☒ | ☐ | ☐ |
| Connexion et requêtes avec PDO         | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées                   | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST         | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS             | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées                                                                               | Difficulté rencontrée | Solution trouvée |
| ----- | ------ | ------------------------------------------------------------------------------------------------- | ----------------------- | ----------------- |
| 22:59 | 1      | création et initialisation de la base; 2 lancement de init.php                                   |                         |                   |
| 23:18 | 2      | rendu dynamique de liste.php                                                                      |                         |                   |
| 23:53 | 3      | Testé le formulaire                                                                             |                         |                   |
| 00:22 | 4      | rendu dynamique de detail.php <br />tests : ID valide, ID invalide et équipement non disponible |                         |                   |
|       | 5      |                                                                                                   |                         |                   |
|       | 6      |                                                                                                   |                         |                   |
|       | 7      |                                                                                                   |                         |                   |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : j'ai obtenu 2 fois Base créée : 4 équipements / `PDO::ERRMODE_EXCEPTION` utilise PDO pour lever des exceptions / `.sqlite` n'est pas versionné car il est generé par init.php.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : `<?= ... ?>` est une écriture courte de `<?php echo ... ?>`. `(int)` sert a convertir en entier avant de l’ajouter au lien.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Après une soumission réussie, `formulaire.php` redirige vers `liste.php`. F5 recharge la liste sans renvoyer le formulaire. Sans redirection, le navigateur peut renvoyer le POST et enregistrer le même prêt deux fois.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse :

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse :

---

## 3. Tests du formulaire (partie 3)

| Test                                                                           | Résultat observé                                                         | Conforme au cahier des charges ? |
| ------------------------------------------------------------------------------ | -------------------------------------------------------------------------- | -------------------------------- |
| Formulaire vide                                                                | Les erreurs obligatoires s’affichent                                      | Oui                              |
| E-mail invalide                                                                | Message affiché et saisie conservée                                      | Oui                              |
| Retour antérieur à la sortie                                                 | Message affiché et dates conservées                                      | Oui                              |
| Prêt valide : prêt enregistré, état de l’équipement modifié             | Prêt enregistré et équipement passé à Prêté                         | Oui                              |
| Actualisation (F5) après enregistrement                                       | Redirection vers la liste ; l’actualisation ne renvoie pas le formulaire. | Oui                              |
| Équipement déjà prêté, valeur modifiée dans les outils de développement | Prêt refusé avec un message d’erreur                                    | Oui                              |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :
- **Recherche normale** (valeur saisie et résultat) :
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :
- **Correction appliquée** (copiez la ligne de code) :
- **Résultat après correction** :

### Expérience B : faille XSS

- **Ligne de code sans échappement** :
- **Valeur enregistrée** :
- **Comportement observé dans la page** :
- **Explication** :
- **Correction appliquée et résultat** :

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

### Échange n° 4

- **Partie / niveau** : Partie 3, niveau 2
- **Essai seul avant le prompt** : J’ai relu le cahier des charges et testé le formulaire.
- **Prompt envoyé** : Faire en sorte que le formulaire respecte le cahier des charges.
- **Réponse retenue** : Validation côté serveur, requêtes préparées et transaction pour enregistrer le prêt et changer l’état.
- **Réponse rejetée ou modifiée** : Aucune.
- **Vérification effectuée** : Tests des champs vides, de l’e-mail, des dates, du prêt valide, de F5 et d’un équipement déjà prêté.
- **Apprentissage** : Une transaction applique ensemble l’ajout du prêt et le changement d’état.

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| ---------------------- | -------------- | ---------- | ----------------- |
|                        |                |            |                   |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

**3. Rôle de `htmlspecialchars`, et faille évitée**

**4. Pourquoi rediriger après un POST réussi ?**

**5. Différence entre `include` et `require`**

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1.
  2.
  3.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence                             | 1  | 2  | 3  | 4  |
| --------------------------------------- | -- | -- | -- | -- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☐ |
| Connexion et requêtes avec PDO         | ☐ | ☐ | ☐ | ☐ |
| Requêtes préparées                   | ☐ | ☐ | ☐ | ☐ |
| Traitement d'un formulaire POST         | ☐ | ☐ | ☐ | ☐ |
| Échappement et failles XSS             | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
