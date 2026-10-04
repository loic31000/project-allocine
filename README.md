# Project Allociné

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.2">
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/Apache-D22128?style=for-the-badge&logo=apache&logoColor=white" alt="Apache">
  <img src="https://img.shields.io/badge/Docker-2496ED?style=for-the-badge&logo=docker&logoColor=white" alt="Docker">
  <img src="https://img.shields.io/badge/MVC-architecture-555555?style=for-the-badge" alt="MVC">
</p>

Application PHP de gestion de films et de leurs dates de diffusion, organisée avec une architecture MVC légère et un routeur maison.

## Fonctionnalités vérifiées

Le code permet de :

- lister les films ;
- créer un film ;
- afficher le détail d'un film ;
- modifier et supprimer un film ;
- rechercher par nom, genre, auteur ou date de sortie ;
- ajouter et supprimer des dates de diffusion associées à un film.

Les genres définis dans la base sont : Action, Comédie, Drame, Horreur, Science-Fiction, Romance, Thriller et Aventure.

## Architecture

```text
project-allocine/
├── compose.yaml
└── project-allocine/
    ├── app/
    │   ├── controllers/
    │   ├── core/
    │   ├── entities/
    │   ├── models/
    │   ├── views/
    │   ├── init.sql
    │   └── index.php
    └── web/
        └── Dockerfile
```

Le routeur gère notamment les routes `/`, `/films`, `/film/create`, `/film/{id}`, `/film/edit/{id}`, `/film/search` et les routes de diffusion.

## Base de données

Le fichier `project-allocine/app/init.sql` définit deux tables :

- `FILM` : nom, date de sortie, genre et auteur ;
- `DIFFUSION` : date de diffusion liée à un film.

Le modèle utilise PDO avec MySQL.

## Lancement avec Docker

Prérequis : Docker et Docker Compose.

```bash
git clone https://github.com/loic31000/project-allocine.git
cd project-allocine
docker compose up --build
```

Services déclarés dans `compose.yaml` :

- application Apache/PHP : `http://localhost:8080` ;
- phpMyAdmin : `http://localhost:8081` ;
- MySQL : service Docker `bdd`.

Le fichier `init.sql` est présent dans le dépôt, mais il n'est pas monté automatiquement par le `compose.yaml` actuel. Les tables doivent donc être créées dans la base avant d'utiliser les fonctionnalités.

## Notes

Ce dépôt ne contient actuellement ni suite de tests ni fichier de licence.
