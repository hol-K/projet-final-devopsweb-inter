# Bibliothèque en Ligne

Site web permettant de rechercher, consulter, ajouter, modifier et supprimer des livres d'une bibliothèque, et de gérer une liste de lecture personnelle.

Projet réalisé dans le cadre du cours _Développement Web — Niveau Intermédiaire_.

## Stack technique

- HTML5 / CSS3 (Grid, Flexbox, responsive)
- JavaScript
- PHP 8 (PDO)
- MySQL
- Environnement local : Laragon (Apache + MySQL + PHP) + phpMyAdmin

## Installation

1. Copier le dossier `bibliotheque/` dans `C:\laragon\www\`
2. Démarrer Laragon (Apache et MySQL actifs)
3. Ouvrir phpMyAdmin (`http://localhost/phpmyadmin` ou `http://localhost/phpmyadmin6/public/` selon l'installation)
4. Créer une base nommée `bibliotheque_db`
5. Sélectionner cette base, aller dans l'onglet **SQL**, coller et exécuter le contenu de `sql/bibliotheque_db.sql`
6. Vérifier les identifiants dans `config/connexion.php` si besoin (par défaut : `root` sans mot de passe)
7. Ouvrir `http://localhost/bibliotheque/index.html`

## Pages du site

| Page               | Fichier              | Description                                                |
| ------------------ | -------------------- | ---------------------------------------------------------- |
| Accueil            | `index.html`         | Présentation + recherche par titre ou auteur               |
| Résultats          | `results.php`        | Résultats de recherche                                     |
| Détails            | `details.php`        | Fiche complète d'un livre + ajout à la liste de lecture    |
| Gestion des livres | `gestion.php`        | Liste de tous les livres, accès ajouter/modifier/supprimer |
| Ajouter un livre   | `ajouter_livre.php`  | Formulaire de création                                     |
| Modifier un livre  | `modifier_livre.php` | Formulaire de modification                                 |
| Liste de lecture   | `wishlist.php`       | Livres ajoutés par l'utilisateur, retrait possible         |

## Structure du projet

```
bibliotheque/
├── index.html
├── results.php
├── details.php
├── gestion.php
├── ajouter_livre.php
├── modifier_livre.php
├── wishlist.php
├── config/
│   └── connexion.php
├── assets/
│   ├── css/style.css
│   └── img/
└── sql/
    └── bibliotheque_db.sql
```

## Fonctionnalités CRUD sur les livres

- **Créer** : `ajouter_livre.php`
- **Lire** : `index.html` → `results.php` → `details.php`, ainsi que `gestion.php`
- **Mettre à jour** : `modifier_livre.php`
- **Supprimer** : bouton "Supprimer" dans `gestion.php` (confirmation JS avant suppression)

## Sécurité

- Requêtes préparées PDO (protection contre les injections SQL)
- Échappement systématique des sorties via `htmlspecialchars()` (protection XSS)
- Validation des champs obligatoires côté serveur

## Remarque

Le site ne comporte pas de système de compte utilisateur (non demandé dans le sujet). La liste de lecture est associée à un lecteur "démo" unique créé automatiquement en base au premier ajout.

## Auteur

Cédric Honorat OLOUKOU, projet final de developpement Web niveau intermédiare D-CLIC
