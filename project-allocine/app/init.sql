CREATE TABLE IF NOT EXISTS FILM (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL UNIQUE,
    date_sortie DATE NOT NULL,
    genre ENUM('Action', 'Comédie', 'Drame', 'Horreur', 'Science-Fiction', 'Romance', 'Thriller', 'Aventure') NOT NULL,
    auteur VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS DIFFUSION (
    id INT AUTO_INCREMENT PRIMARY KEY,
    film_id INT NOT NULL,
    date_diffusion DATE NOT NULL,
    FOREIGN KEY (film_id) REFERENCES FILM(id) ON DELETE CASCADE
);
