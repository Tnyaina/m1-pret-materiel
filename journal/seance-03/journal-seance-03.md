# Journal de la séance 3 : point d'entrée unique et routage

|                                      |                                                                                           |
| ------------------------------------ | ----------------------------------------------------------------------------------------- |
| **Numéro ETU**                | ETU003080                                                                                 |
| **Nom et prénom**             | ANDRIAMALALA Rivo Ny Aina Tojonirina                                                      |
| **Date**                       | 23/12/2026                                                                                |
| **Durée réelle**             | 2h23                                                                                      |
| **Dépôt public**             | [https://github.com/Tnyaina/m1-pret-materiel](https://github.com/Tnyaina/m1-pret-materiel) |
| **Chemin de ce journal**       | `journal/seance-03/journal-seance-03.md`                                                |
| **Dernier commit**             |                                                                                           |
| **Système et version de PHP** | macOS 27.2.1 et PHP 8.5.1                                                                 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                                             | 1  | 2  | 3  | 4  |
| ------------------------------------------------------- | -- | -- | -- | -- |
| Lire une requête HTTP (méthode, chemin)               | ☐ | ☐ | ☒ | ☐ |
| Écrire une expression régulière simple               | ☐ | ☒ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers                 | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☒ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web                  | ☐ | ☒ | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

1. Les requêtes SQL sont encore dans les pages PHP.
2. Le traitement du formulaire et son affichage sont dans le même fichier.
3. Chaque page doit définir `titrePage` et `pageActive` avant d’inclure l’en-tête.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées                                                                                                             | Difficulté rencontrée | Solution trouvée |
| ----- | ------ | ------------------------------------------------------------------------------------------------------------------------------- | ----------------------- | ----------------- |
| 13:27 | 1      | observé la méthode, le chemin et les paramètres,<br />ajouté chemin_courant() et déplacé la connexion PDO dans src/db.php |                         |                   |
| 13:43 | 2      | completion des routes, le routeur et les actions provisoires branchement  dans public/index.php                                |                         |                   |
| 14:01 | 3      | migration des pages de la seance 02                                                                                             |                         |                   |
| 14:47 | 4      | test route                                                                                                                      |                         |                   |
| 14:58 | 5      | déplacé la base dans public puis remettre dans data et testé les adresses demandées                                         |                         |                   |
| 15:10 | 6      | J’ai remplacé les motifs regex par des routes avec {id} et testé le routeur.                                                 |                         |                   |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : Avant rtrim, /equipements et /equipements/ sont deux chemins différents. Après rtrim, ils donnent /equipements. Le serveur utilise public/ comme racine pour que les requêtes passent par public/index.php.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : ... transmet les valeurs d’un tableau comme arguments séparés. 404 signifie que le chemin n’existe pas. 405 signifie que le chemin existe, mais que la méthode n’est pas acceptée. intval convertit le paramètre en nombre entier.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : un seul fichier PHP est exposé au navigateur : public/index.php. Les anciennes pages répétaient surtout la mise en page commune et les liens de navigation.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : il faut garder les fichiers de configuration etc hors de public pour qu'ils ne soient pas accessible directement dans le navigateur

---

## 3. Tests du routeur (partie 4)

| Test                                          | Résultat observé | Conforme à l'attendu ? |
| --------------------------------------------- | ------------------ | ----------------------- |
| `GET /`                                     | 200                | Oui                     |
| `GET /equipements/`                         | 200                | Oui                     |
| `GET /equipements/3?q=x`                    | 200                | Oui                     |
| `GET /equipements/999`                      | 404                | Oui                     |
| `GET /equipements/abc`                      | 404                | Oui                     |
| `POST /equipements`                         | 405                | Oui                     |
| `GET /prets/3/retour`                       | 405                | Oui                     |
| `POST /prets/3/retour` (prêt déjà rendu) | 404                | Oui                     |
| `GET /index.php`                            | 404                | Oui                     |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : 200.
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : 404 pour les trois adresses.
- **Explication du risque** : Une base placée dans `public/` peut être téléchargée et ses données consultées.
- **Règle d'architecture retenue** : Garder la base et les fichiers de configuration hors de `public/`.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 3, niveau 2.
- **Essai seul avant le prompt (durée, résultat)** : 13mn, essayé de faire directement ce qui a ete demander
- **Prompt envoyé** :  Fais moi le todo etape par etape pour la partie 3.
- **Réponse retenue (résumé)** : Séparation des actions et des gabarits, liens par routes, validations du prêt, retour d’un prêt et adaptation de init.php.
- **Réponse rejetée ou modifiée, avec la raison** : Le routeur a été corrigé pour s’arrêter après une erreur 405, afin de ne pas envoyer ensuite une 404.
- **Vérification effectuée (documentation, test, relecture du code)** : Vérification de la syntaxe PHP, des pages, des erreurs 404 et 405, du formulaire invalide, de l’enregistrement d’un prêt et du retour sur une copie temporaire.
- **Apprentissage (une phrase, avec vos mots)** :Bien organiser et lire

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée               | Correction | Comment l'éviter        |
| ---------------------- | ---------------------------- | ---------- | ------------------------ |
| 404                    | erreur dans chemin_courant() |            | bien vérifier le code  |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : transformer {id} en expression regulière
- **Résultat** (captures dans `journal/seance-03/captures/`) : `captures/A.png`
- **Limites constatées** : accepte seulement des nombre pour {id}, les autres ne sont pas gere

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

public/index.php est le point d'entrée unique / il évite de répeter le code commun dans chaque page

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

il est utiliser comme point d'entrée unique afin de proteger les autres fichiers comme les mot de passe

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

il contient le chemin demandé et les paramètres / utiliser parse_url

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

404 le chemin n'existe pas et 405 le chemin existe mais n'accepte pas la methode utilisé

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

ob_start() contient l'HTML en mémoire et clean récupère l'HTML pour l'insertion dans la mise en page

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

mélange des vérifications et des opérations de base sont mélangées dans les actions

les templates dépendent des noms de variables transmis par les actions

---

## 9. Bilan

- **Une notion maintenant claire** : expréssion régulière
- **Une notion encore floue** : mise en tampon
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : fonction vue de helpers.php
- **Part du travail assistée par l'IA** (estimation en %) : 50%
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. seul les param numérique sont accéptés
  2. mélange des requetes sql et des validations
  3. chemins en dur
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence                                             | 1  | 2  | 3  | 4  |
| ------------------------------------------------------- | -- | -- | -- | -- |
| Lire une requête HTTP (méthode, chemin)               | ☐ | ☐ | ☒ | ☐ |
| Écrire une expression régulière simple               | ☐ | ☐ | ☒ | ☐ |
| Organiser du code en plusieurs fichiers                 | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☒ | ☐ | ☐ |
| Notions de sécurité d'un serveur web                  | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [X] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [X] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [X] Numéro ETU renseigné en tête de journal
- [X] Journal placé dans `journal/seance-03/` du dépôt public
- [X] Captures dans `journal/seance-03/captures/`
- [X] Sources placées dans `seance-03/`, commits poussés
- [X] Tag `seance-03` créé et poussé
