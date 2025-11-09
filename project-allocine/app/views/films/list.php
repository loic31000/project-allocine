<h1>Liste des films</h1>

<?php if (empty($films)): ?>
    <p>Aucun film</p>
<?php else: ?>
    <table border="1">
        <tr>
            <th>Nom</th>
            <th>Genre</th>
            <th>Date sortie</th>
            <th>Auteur</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($films as $film): ?>
            <tr>
                <td><?php echo $film->getNom(); ?></td>
                <td><?php echo $film->getGenre(); ?></td>
                <td><?php echo $film->getDateSortie()->format('Y-m-d'); ?></td>
                <td><?php echo $film->getAuteur(); ?></td>
                <td>
                    <a href="/film/<?php echo $film->getId(); ?>">Voir</a>
                    <a href="/film/edit/<?php echo $film->getId(); ?>">Éditer</a>
                    <a href="/film/delete/<?php echo $film->getId(); ?>" onclick="return confirm('Confirmer?')">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<br>
<a href="/film/create">Ajouter un film</a>
<br><br>

<h2>Rechercher un film</h2>
<form method="GET" action="/film/search">
    <input type="text" name="nom" placeholder="Nom">
    <select name="genre">
        <option value="">Genre</option>
        <option>Action</option>
        <option>Comédie</option>
        <option>Drame</option>
        <option>Horreur</option>
        <option>Science-Fiction</option>
        <option>Romance</option>
        <option>Thriller</option>
        <option>Aventure</option>
    </select>
    <input type="text" name="auteur" placeholder="Auteur">
    <input type="date" name="date_sortie">
    <button type="submit">Rechercher</button>
</form>
