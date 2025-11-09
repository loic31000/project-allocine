<?php

class DiffusionController {
    private $filmModel;

    public function __construct() {
        $this->filmModel = new FilmModel();
    }

    public function create(int $film_id): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->filmModel->addDiffusion(
                $film_id,
                $_POST['date_diffusion']
            );
            header('Location: /film/' . $film_id);
            exit;
        }

        $film = $this->filmModel->get($film_id);
        require __DIR__ . '/../views/diffusions/create.php';
    }

    public function delete(int $id): void {
        $diffusion = $this->filmModel->getDiffusion($id);
        $film_id = $diffusion->getFilmId();

        $this->filmModel->delDiffusion($id);
        header('Location: /film/' . $film_id);
        exit;
    }
}
