# Systeme de gestion de bibliotheque
## Architecture MVC en PHP

---

## Structure du projet

```
bibliotheque/
├── index.php                  <- Point d'entree de l'application
├── bibliotheque.sql           <- Script SQL pour creer la base de donnees
│
├── config/
│   └── database.php           <- Connexion PDO a la base de donnees
│
├── models/
│   ├── Livre.php              <- Classe Livre (ISBN, titre, auteur, annee, categorie)
│   ├── Etudiant.php           <- Classe Etudiant (code_apogee, nom, prenom, email)
│   └── Emprunt.php            <- Classe Emprunt (lie un etudiant a un livre)
│
├── controllers/
│   ├── LivreController.php    <- Gestion des actions sur les livres
│   ├── EtudiantController.php <- Gestion des actions sur les etudiants
│   └── EmpruntController.php  <- Gestion des actions sur les emprunts
│
└── views/
    ├── livres/
    │   ├── liste.php          <- Affiche tous les livres
    │   └── ajouter.php        <- Formulaire d'ajout d'un livre
    ├── etudiants/
    │   ├── liste.php          <- Affiche tous les etudiants
    │   └── ajouter.php        <- Formulaire d'ajout d'un etudiant
    └── emprunts/
        ├── liste.php          <- Affiche tous les emprunts
        └── ajouter.php        <- Formulaire de nouvel emprunt
```

---

## Installation

### 1. Prerequis
- XAMPP ou WAMP installe
- PHP 7.4 ou superieur
- MySQL

### 2. Base de donnees
1. Ouvrir **phpMyAdmin** (http://localhost/phpmyadmin)
2. Cliquer sur "Importer"
3. Choisir le fichier `bibliotheque.sql`
4. Cliquer sur "Executer"

### 3. Lancer l'application
1. Copier le dossier `bibliotheque/` dans `htdocs/` (XAMPP) ou `www/` (WAMP)
2. Ouvrir le navigateur et aller sur :
   ```
   http://localhost/bibliotheque/index.php
   ```

---

## Fonctionnalites

| Fonctionnalite              | URL                                          |
|-----------------------------|----------------------------------------------|
| Liste des livres            | index.php?page=livres                        |
| Ajouter un livre            | index.php?page=livres&action=ajouter         |
| Supprimer un livre          | index.php?page=livres&action=supprimer&isbn= |
| Liste des etudiants         | index.php?page=etudiants                     |
| Ajouter un etudiant         | index.php?page=etudiants&action=ajouter      |
| Liste des emprunts          | index.php?page=emprunts                      |
| Enregistrer un emprunt      | index.php?page=emprunts&action=ajouter       |

---

## Regles metier implementees

- Un livre ne peut pas etre emprunte s'il est deja emprunte
- La disponibilite du livre est mise a jour automatiquement lors d'un emprunt
- Chaque livre est identifie par son ISBN (unique)
- Chaque etudiant est identifie par son code apogee (unique)
