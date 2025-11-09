<?php

class FilmEntity {
    private $nom;
    private $date_sortie;
    private $genre;
    private $auteur;
    private $id;

    function __construct(string $nom, DateTime $date_sortie, string $genre, string $auteur, int $id = NULL) {
        $this->setNom($nom);
        $this->setDateSortie($date_sortie);
        $this->setGenre($genre);
        $this->setAuteur($auteur);
        $this->id = $id;
    }

    public function setNom(string $nom) {
        $this->nom = $nom;
    }

    public function setDateSortie(DateTime $date_sortie) {
        $this->date_sortie = $date_sortie;
    }

    public function setGenre(string $genre) {
        $this->genre = $genre;
    }

    public function setAuteur(string $auteur) {
        $this->auteur = $auteur;
    }

    public function getNom(): string {
        return $this->nom;
    }

    public function getDateSortie(): DateTime {
        return $this->date_sortie;
    }

    public function getGenre(): string {
        return $this->genre;
    }

    public function getAuteur(): string {
        return $this->auteur;
    }

    public function getId(): int {
        return $this->id;
    }
}

class DiffusionEntity {
    private $film_id;
    private $date_diffusion;
    private $id;

    function __construct(int $film_id, DateTime $date_diffusion, int $id = NULL) {
        $this->setFilmId($film_id);
        $this->setDateDiffusion($date_diffusion);
        $this->id = $id;
    }

    public function setFilmId(int $film_id) {
        $this->film_id = $film_id;
    }

    public function setDateDiffusion(DateTime $date_diffusion) {
        $this->date_diffusion = $date_diffusion;
    }

    public function getFilmId(): int {
        return $this->film_id;
    }

    public function getDateDiffusion(): DateTime {
        return $this->date_diffusion;
    }

    public function getId(): int {
        return $this->id;
    }
}
