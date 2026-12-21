# Journal de la séance 1 : HTML, CSS et Bootstrap

|                                |                                                                                           |
| ------------------------------ | ----------------------------------------------------------------------------------------- |
| **Numéro ETU**          | ETU003080                                                                                 |
| **Nom et prénom**       | ANDRIAMALALA Rivo Ny Aina Tojonirina                                                      |
| **Date**                 | 21/12/2026                                                                                |
| **Durée réelle**       | 1h57mn                                                                                    |
| **Dépôt public**       | [https://github.com/Tnyaina/m1-pret-materiel](https://github.com/Tnyaina/m1-pret-materiel) |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md`                                                |
| **Dernier commit**       |                                                                                           |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                          | 1  | 2  | 3   | 4   |
| ------------------------------------ | -- | -- | --- | --- |
| Structure d'une page HTML            | ☐ | ☐ | ☒  | ☐  |
| Formulaire HTML                      | ☐ | ☐ | ☒  | ☐  |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐  | ☐  |
| Grille Bootstrap                     | ☐ | ☒ | ☐  | ☐  |
| Tests responsive                     | ☐ | ☒ | ☐  | ☐  |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure  | Partie | Actions réalisées                                         | Difficulté rencontrée                         | Solution trouvée                             |
| ------ | ------ | ----------------------------------------------------------- | ----------------------------------------------- | --------------------------------------------- |
| 19:04  | 1      | Squelette liste.html et complétion des champs à completer |                                                 |                                               |
| 19: 16 | 2      | Compléter les attributs manquant de formulaire.html        |                                                 |                                               |
| 19:37  | 3      | Finir le cdc et utiliser bootstrap                          | les differentes utilisation des class bootstrap | recherche sur dans le doc officiel et chatgpt |
| 20:01  | 4      | Capture d'ecran, test responsive                            |                                                 |                                               |
| 20:13  | 5      | Construction du maquette de detail.html                     | bordures autour des informations du produit     | utilisation de la class border                |
| 21:23  | 6      | Creation du style perso pour les boutons primaires          |                                                 |                                               |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : sert à adapter l'affichage selon la taille de l'appareil utiliser / pour pouvoir distinguer plus facilement l’en-tête d’un tableau de son contenu

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : id identifie un élément HTML de manière unique dans la page et name donne un nom pour la donnée soumis du formulaire / name pour recuperer les valeurs soumis au formulaire

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : il se repli apartir de 768px pour navbar expand-md / navbar-expand-taille commande ce seuil

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 3, niveau 2
- **Essai seul avant le prompt** (durée, résultat) : 10mn, recherche des notions sur bootstrap
- **Prompt envoyé** : quels sont les pré requis à connaitre sur bootstrap
- **Réponse retenue** (résumé) : Pour utiliser Bootstrap, il faut connaître les bases du HTML, notamment les balises et l'attribut** **`<span>class</span>`, ainsi que quelques notions de CSS comme les marges, les espacements et le responsive design. Il faut également comprendre le système de grille, les classes utilitaires et les composants Bootstrap
- **Réponse rejetée ou modifiée**, avec la raison : Aucune
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : Consultation de la documentation officielle Bootstrap 5.3
- **Apprentissage** (une phrase, avec vos mots) : bootstrap ne remplace pas le css, il permet de gagner du temps

## 4. Erreurs et corrections

| Symptôme ou message                           | Cause trouvée                                   | Correction                             | Comment l'éviter                                         |
| ---------------------------------------------- | ------------------------------------------------ | -------------------------------------- | --------------------------------------------------------- |
| le bouton n'utilisais pas la couleure bleu ITU | mauvaise personalisation de la couleur bootstrap | rajout des règles du bouton dans .css | vérifier et uniformiser les variables bootstrap utiliser |



---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : personnalisation des couleurs de Bootstrap dans le fichier css/style.css en utilisant des variables CSS `#222E76` comme couleur primaire et `#76B729` comme couleur de succès, adapté les boutons`btn-primary` pour utiliser `#222E76 bleu` et la couleur de fond des badges`text-bg-success` pour utiliser `#76B729 vert`
- **Résultat** (captures dans `journal/seance-01/captures/`) : B.png
- **Limites constatées** : la personnalisation des couleurs Bootstrap nécessite parfois de modifier les variables spécifiques des composants, et pas uniquement les variables principales

Pour le défi C (Tailwind), complétez la comparaison :

| Critère                                    | Bootstrap | Tailwind |
| ------------------------------------------- | --------- | -------- |
| Nombre de classes sur la page liste         |           |          |
| Lisibilité du HTML                         |           |          |
| Rapidité pour obtenir un premier résultat |           |          |
| Liberté de personnalisation                |           |          |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle :** header represente l'en-tête de page, nav contient les liens de navigation, main le contenu principal, footer le pied de page

**2. Pourquoi associer `label` et champ avec `for` et `id` ?** label pour indiquer l'utiliter d'un champ et for doit avoir la même valeure que id

**3. Effet de `col-md-6` à 500 px, puis à 900 px :** a 500px il occupe toute la largeur, et a 900px il occupe la moitié 

**4. Différence entre `container` et `container-fluid` :** container cree une zone centré avec une largeur maximale par rapport a l'écran et container-fluid occupe toute la largeur disponible de l'ecran

**5. Priorité entre `style.css` et Bootstrap pour une même propriété :** c'est style.css car il est chargé après bootstrap

**6. Intérêt et coût d'un framework CSS :** Il permet de créer plus facilement et plus rapidement un site web grâce à des styles déjà prêts. Mais il peut rendre le site un peu plus lourd et limiter certaines personnalisations

---

## 7. Bilan

- **Une notion maintenant claire** : sémantique
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :

```html
<button class="navbar-toggler" type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#menu">
                        <span class="navbar-toggler-icon"></span>
                    </button>
```

- **Part du travail assistée par l'IA** (estimation en %) : 15%
- **Question à poser en début de séance 2** : il y a t-il une solution plus simple pour comprendre les class Bootstrap ?

### Niveau perçu après la séance

| Compétence                          | 1  | 2   | 3  | 4  |
| ------------------------------------ | -- | --- | -- | -- |
| Structure d'une page HTML            | ☐ | ☐  | ☒ | ☐ |
| Formulaire HTML                      | ☐ | ☐  | ☐ | ☒ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐  | ☒ | ☐ |
| Grille Bootstrap                     | ☐ | ☐  | ☒ | ☐ |
| Tests responsive                     | ☐ | ☒  | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [X] Pages validées sans erreur
- [X] Numéro ETU renseigné en tête de journal
- [X] Journal placé dans `journal/seance-01/` du dépôt public
- [X] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [X] Sources placées dans `seance-01/`, commits poussés
- [X] Tag `seance-01` créé et poussé
