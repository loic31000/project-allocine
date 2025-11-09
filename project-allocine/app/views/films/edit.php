<h1>Éditer le film</h1>

<?php if ($film): ?>
    <form method="POST">
        <label>Nom: <input type="text" name="nom" value="<?php echo $film->getNom(); ?>" required></label><br>
        <label>Genre: 
            <select name="genre" required>
                <option value="Action" <?php echo $film->getGenre() === 'Action' ? 'selected' : ''; ?>>Action</option>
                <option value="Comédie" <?php echo $film->getGenre() === 'Comédie' ? 'selected' : ''; ?>>Comédie</option>
                <option value="Drame" <?php echo $film->getGenre() === 'Drame' ? 'selected' : ''; ?>>Drame</option>
                <option value="Horreur" <?php echo $film->getGenre() === 'Horreur' ? 'selected' : ''; ?>>Horreur</option>
                <option value="Science-Fiction" <?php echo $film->getGenre() === 'Science-Fiction' ? 'selected' : ''; ?>>Science-Fiction</option>
                <option value="Romance" <?php echo $film->getGenre() === 'Romance' ? 'selected' : ''; ?>>Romance</option>
                <option value="Thriller" <?php echo $film->getGenre() === 'Thriller' ? 'selected' : ''; ?>>Thriller</option>
                <option value="Aventure" <?php echo $film->getGenre() === 'Aventure' ? 'selected' : ''; ?>>Aventure</option>
            </select>
        </label><br>
        <label>Date sortie: <input type="date" name="date_sortie" value="<?php echo $film->getDateSortie()->format('Y-m-d'); ?>" required></label><br>
        <label>Auteur: <input type="text" name="auteur" value="<?php echo $film->getAuteur(); ?>" required></label><br>
        <button type="submit">Mettre à jour</button>
    </form>

    <a href="/film/<?php echo $film->getId(); ?>">Retour</a>
<?php else: ?>
    <p>Film non trouvé</p>
<?php endif; ?>
