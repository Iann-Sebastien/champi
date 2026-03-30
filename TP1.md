# TP1 — Application CRUD complète

- **Travail individuel**
- **Durée : 3 semaines**
- **Valeur: 15% de la note finale**

# Objectif général

Développer une mini-application web complète permettant de gérer une collection d’individus selon un sujet donné.

L’éleve devra démontrer sa capacité à :

* Structurer un site web
* Concevoir une base de données cohérente
* Implémenter un système CRUD (5 pages de base)
* Utiliser GET et POST correctement
* Créer des formulaires complets et sécurisés
* Implémenter une recherche 

## Étape 0 — Maquette

Faire la demande suivante à ChatGPT en changeant le sujet et en adaptant les consignes à ce sujet:

>Sujet : Dinosaure
>
>Donne-moi une maquette de page web complète.
>
>Inclure :
> - entête avec logo 
> - pied de page 
> - menu fictif
>
>Dans le contenu:
> - Fiche signalétique portant sur un individu du sujet. 
> - Formulaire permettant de modifier les infos de la fiche. 
> - Une liste cliquable d'autres individus.
>
>Le formulaire devrait avoir la plus grande variété possible de types de champs de formulaire. Incluant notamment: boutons radio, cases à cocher, menu déroulant, fichier (image), textarea et plusieurs autres. Le formulaire devrait avoir les mêmes valeurs que la fiche.
>
>Dans un deuxième temps : Créer la page d'accueil d'un site qui présenterait une collection d'individus.
>
>Créer le HTML et le CSS séparément Pour le CSS : 
> - Faire l'imbrication des règles de style 
> - Utiliser des variables CSS 
> - Utiliser des couleurs hsl() autant que possible
>


## Étape 1 — Base de données

L’élève doit :
1. Concevoir la base de données à partir de la fiche signalétique
2. Créer la table SQLite
3. Insérer les individus initiaux

Livrable :
* Script SQL

Critères :
* Cohérence des champs
* Types adaptés
* Clé primaire
* Gestion des images (chemin)

## Étape 2 — Les pages d'affichage
1. Page liste (index)
2. Page détail

### Contraintes techniques :
* Utilisation de GET pour les identifiants
* Validation avec `isset()`
* Vérification de l’existence d’un ID

## Étape 3 — Les pages de modification de la BD
1. Page ajout
2. Page modification
3. Page suppression

### Contraintes techniques :
* Utilisation de GET pour les identifiants
* Utilisation de POST pour les traitements
* Validation avec `isset()`
* Redirection après traitement
* Protection contre suppression accidentelle
* Vérification de l’existence d’un ID

## Étape 5 — Recherche

Ajouter :
* Champ de recherche en GET
* Filtrage dynamique
* Message si aucun résultat

Bonus :
* Recherche partielle avec LIKE
* Mise en évidence du terme recherché

## Compétences évaluées

| Compétence                      | Pondération |
| ------------------------------- | ----------- |
| Conception BD                   | 15%         |
| Page liste                      | 15%         |
| Page détail                     | 15%         |
| Ajout                           | 15%         |
| Modification                    | 20%         |
| Suppression                     | 5%          |
| Recherche                       | 5%          |
| Validation et sécurité          | 5%          |
| Qualité du code et organisation | 5%          |

Total : **100%**


## Exigences de qualité

* Aucune erreur PHP visible
* Aucun warning
* Pas de code dupliqué inutile
* Organisation claire des fichiers
* Code indenté proprement
* Noms de variables significatifs
* Validation serveur obligatoire

## Remise
Échéancier à confirmer...


# Extra : Liste de sujets


# 📚 Sciences

1. Dinosaures
2. Mammifères
3. Insectes
4. Oiseaux
5. Reptiles
6. Poissons
7. Volcans
8. Séismes
9. Minéraux
10. Éléments
11. Planètes
12. Constellations
13. Exoplanètes
14. Maladies
15. Découvertes


# 🎬 Culture

16. Films
17. Séries
18. Albums
19. Artistes
20. Jeux vidéo
21. BD
22. Romans
23. Super-héros
24. Anime
25. Podcasts
26. Théâtre
27. Compositeurs
28. Personnages
29. Mangas
30. Réalisateurs


# 🏛 Histoire

31. Personnages historiques
32. Monarchies
33. Guerres
34. Civilisations
35. Monuments
36. Pays
37. Capitales
38. Explorateurs
39. Inventions
40. Batailles


# 🌿 Nature

41. Arbres
42. Plantes
43. Écosystèmes
44. Parcs
45. Champignons
46. Espèces menacées
47. Rivières
48. Montagnes
49. Météo
50. Catastrophes


# 🎓 Éducation

51. Exercices math
52. Figures
53. Théorèmes
54. Philosophie
55. Mouvements artistiques
56. Courants littéraires
57. Exercices théâtre
58. Auteurs
59. Techniques peinture
60. Architecture


# 💻 Technologie

61. Langages
62. Frameworks
63. GPU
64. CPU
65. Systèmes
66. Protocoles
67. Vulnérabilités
68. Standards web
69. Robots
70. Innovations


# ⚽ Sport

71. Équipes
72. Stades
73. Athlètes
74. Compétitions
75. Sports olympiques
76. Arts martiaux
77. Records
78. Clubs
79. Tournois
80. Jeux société


# 🍽 Gastronomie

81. Recettes
82. Ingrédients
83. Cocktails
84. Restaurants
85. Fromages
86. Cafés
87. Pains
88. Techniques culinaires
89. Épices
90. Cuisines


# 🎲 Fantaisie

91. Pokémon
92. Bestiaire
93. Dragons
94. RPG
95. Zombies
96. Monstres
97. Vaisseaux
98. Pouvoirs
99. Armes médiévales
100. Mythologie


# 🎯 Choisir un bon sujet

## 1. Sois précis

❌ Animaux
✅ Tigre du Bengale


## 2. Choisis un sujet concret

Il doit avoir :

* Des caractéristiques mesurables
* Plusieurs individus comparables


## 3. Permets plusieurs champs de formulaire

Ton sujet doit permettre d’utiliser :

* texte
* nombre
* date
* radio
* checkbox
* select
* fichier (image)
* textarea

Si tu ne peux pas imaginer au moins 10 champs différents → change de sujet.


## 4. Évite les sujets trop abstraits

❌ Bonheur
❌ Liberté
❌ Philosophie

✅ Planètes
✅ Voitures
✅ Dinosaures
✅ Artistes


## 5. Test final

Ton sujet est bon si :

* Il est précis
* Il a plusieurs individus
* Il est concret
* Tu le comprends
