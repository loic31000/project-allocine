<?php

class FilmController {
    private $filmModel;

    public function __construct() {
        $this->filmModel = new FilmModel();
    }

    public function list(): void {
        $films = $this->filmModel->getAll();
        require __DIR__ . '/../views/films/list.php';
    }

    public function create(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->filmModel->add(
                $_POST['nom'],
                $_POST['date_sortie'],
                $_POST['genre'],
                $_POST['auteur']
            );
            header('Location: /');
            exit;
        }
        require __DIR__ . '/../views/films/create.php';
    }

    public function detail(int $id): void {
        $film = $this->filmModel->get($id);
        $diffusions = $this->filmModel->getDiffusions($id);
        require __DIR__ . '/../views/films/detail.php';
    }

    public function edit(int $id): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->filmModel->edit(
                $id,
                $_POST['nom'],
                $_POST['date_sortie'],
                $_POST['genre'],
                $_POST['auteur']
            );
            header('Location: /film/' . $id);
            exit;
        }
        $film = $this->filmModel->get($id);
        require __DIR__ . '/../views/films/edit.php';
    }

    public function delete(int $id): void {
        $this->filmModel->del($id);
        header('Location: /');
        exit;
    }

    public function search(): void {
        $nom = $_GET['nom'] ?? '';
        $genre = $_GET['genre'] ?? '';
        $auteur = $_GET['auteur'] ?? '';
        $date_sortie = $_GET['date_sortie'] ?? '';

        $films = $this->filmModel->search($nom, $genre, $auteur, $date_sortie);
        require __DIR__ . '/../views/films/list.php';
    }
}
