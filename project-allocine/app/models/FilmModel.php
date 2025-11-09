<?php

class FilmModel {
    private $bdd;
    private $addFilm;
    private $delFilm;
    private $getFilm;
    private $editFilm;
    private $getFilms;
    private $searchFilm;
    private $getDiffusions;
    private $addDiffusion;
    private $delDiffusion;
    private $getDiffusion;

    public function __construct() {
        $this->bdd = new PDO("mysql:host=bdd;dbname=app-database", "user", "user");

        $this->addFilm = $this->bdd->prepare("INSERT INTO `FILM` 
            (nom, date_sortie, genre, auteur) VALUES(:nom, :date_sortie, :genre, :auteur);");

        $this->delFilm = $this->bdd->prepare("DELETE FROM `FILM` 
            WHERE `FILM`.`id` = :id;");

        $this->getFilm = $this->bdd->prepare("SELECT * FROM `FILM` 
            WHERE `FILM`.`id` = :id;");

        $this->editFilm = $this->bdd->prepare("UPDATE `FILM` 
            SET `nom` = :nom, `date_sortie` = :date_sortie, `genre` = :genre, `auteur` = :auteur 
            WHERE `FILM`.`id` = :id");

        $this->getFilms = $this->bdd->prepare("SELECT * FROM `FILM` LIMIT :limit");

        $this->searchFilm = $this->bdd->prepare("SELECT * FROM `FILM` 
            WHERE nom LIKE :nom OR genre = :genre OR auteur LIKE :auteur OR date_sortie = :date_sortie");

        $this->getDiffusions = $this->bdd->prepare("SELECT * FROM `DIFFUSION` 
            WHERE `DIFFUSION`.`film_id` = :film_id;");

        $this->addDiffusion = $this->bdd->prepare("INSERT INTO `DIFFUSION` 
            (film_id, date_diffusion) VALUES(:film_id, :date_diffusion);");

        $this->delDiffusion = $this->bdd->prepare("DELETE FROM `DIFFUSION` 
            WHERE `DIFFUSION`.`id` = :id;");

        $this->getDiffusion = $this->bdd->prepare("SELECT * FROM `DIFFUSION` 
            WHERE `DIFFUSION`.`id` = :id;");
    }

    public function add(string $nom, string $date_sortie, string $genre, string $auteur): void {
        $this->addFilm->bindValue("nom", $nom);
        $this->addFilm->bindValue("date_sortie", $date_sortie);
        $this->addFilm->bindValue("genre", $genre);
        $this->addFilm->bindValue("auteur", $auteur);
        $this->addFilm->execute();
    }

    public function del(int $id): void {
        $this->delFilm->bindValue("id", $id, PDO::PARAM_INT);
        $this->delFilm->execute();
    }

    public function get($id): FilmEntity | NULL {
        $this->getFilm->bindValue("id", $id, PDO::PARAM_INT);
        $this->getFilm->execute();
        $rawFilm = $this->getFilm->fetch();

        if (!$rawFilm) {
            return NULL;
        }

        return new FilmEntity(
            $rawFilm["nom"],
            new DateTime($rawFilm["date_sortie"]),
            $rawFilm["genre"],
            $rawFilm["auteur"],
            $rawFilm["id"]
        );
    }

    public function getAll(int $limit = 50): array {
        $this->getFilms->bindValue("limit", $limit, PDO::PARAM_INT);
        $this->getFilms->execute();
        $rawFilms = $this->getFilms->fetchAll();

        $filmsEntity = [];
        foreach ($rawFilms as $rawFilm) {
            $filmsEntity[] = new FilmEntity(
                $rawFilm["nom"],
                new DateTime($rawFilm["date_sortie"]),
                $rawFilm["genre"],
                $rawFilm["auteur"],
                $rawFilm["id"]
            );
        }

        return $filmsEntity;
    }

    public function edit(int $id, string $nom = NULL, string $date_sortie = NULL, string $genre = NULL, string $auteur = NULL): FilmEntity | NULL {
        $originalFilmEntity = $this->get($id);

        if (!$originalFilmEntity) {
            return NULL;
        }

        $this->editFilm->bindValue("nom", 
            $nom ? $nom : $originalFilmEntity->getNom());
        $this->editFilm->bindValue("date_sortie", 
            $date_sortie ? $date_sortie : $originalFilmEntity->getDateSortie()->format('Y-m-d'));
        $this->editFilm->bindValue("genre", 
            $genre ? $genre : $originalFilmEntity->getGenre());
        $this->editFilm->bindValue("auteur", 
            $auteur ? $auteur : $originalFilmEntity->getAuteur());
        $this->editFilm->bindValue("id", $id, PDO::PARAM_INT);
        $this->editFilm->execute();

        return $this->get($id);
    }

    public function search(string $nom = '', string $genre = '', string $auteur = '', string $date_sortie = ''): array {
        $this->searchFilm->bindValue("nom", "%$nom%");
        $this->searchFilm->bindValue("genre", $genre);
        $this->searchFilm->bindValue("auteur", "%$auteur%");
        $this->searchFilm->bindValue("date_sortie", $date_sortie);
        $this->searchFilm->execute();
        $rawFilms = $this->searchFilm->fetchAll();

        $filmsEntity = [];
        foreach ($rawFilms as $rawFilm) {
            $filmsEntity[] = new FilmEntity(
                $rawFilm["nom"],
                new DateTime($rawFilm["date_sortie"]),
                $rawFilm["genre"],
                $rawFilm["auteur"],
                $rawFilm["id"]
            );
        }

        return $filmsEntity;
    }

    public function getDiffusions(int $film_id): array {
        $this->getDiffusions->bindValue("film_id", $film_id, PDO::PARAM_INT);
        $this->getDiffusions->execute();
        $rawDiffusions = $this->getDiffusions->fetchAll();

        $diffusionsEntity = [];
        foreach ($rawDiffusions as $rawDiffusion) {
            $diffusionsEntity[] = new DiffusionEntity(
                $rawDiffusion["film_id"],
                new DateTime($rawDiffusion["date_diffusion"]),
                $rawDiffusion["id"]
            );
        }

        return $diffusionsEntity;
    }

    public function addDiffusion(int $film_id, string $date_diffusion): void {
        $this->addDiffusion->bindValue("film_id", $film_id, PDO::PARAM_INT);
        $this->addDiffusion->bindValue("date_diffusion", $date_diffusion);
        $this->addDiffusion->execute();
    }

    public function delDiffusion(int $id): void {
        $this->delDiffusion->bindValue("id", $id, PDO::PARAM_INT);
        $this->delDiffusion->execute();
    }

    public function getDiffusion($id): DiffusionEntity | NULL {
        $this->getDiffusion->bindValue("id", $id, PDO::PARAM_INT);
        $this->getDiffusion->execute();
        $rawDiffusion = $this->getDiffusion->fetch();

        if (!$rawDiffusion) {
            return NULL;
        }

        return new DiffusionEntity(
            $rawDiffusion["film_id"],
            new DateTime($rawDiffusion["date_diffusion"]),
            $rawDiffusion["id"]
        );
    }
}
