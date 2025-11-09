<h1>Créer un film</h1>

<form method="POST">
    <label>Nom: <input type="text" name="nom" required></label><br>
    <label>Genre: 
        <select name="genre" required>
            <option>Action</option>
            <option>Comédie</option>
            <option>Drame</option>
            <option>Horreur</option>
            <option>Science-Fiction</option>
            <option>Romance</option>
            <option>Thriller</option>
            <option>Aventure</option>
        </select>
    </label><br>
    <label>Date sortie: <input type="date" name="date_sortie" required></label><br>
    <label>Auteur: <input type="text" name="auteur" required></label><br>
    <button type="submit">Créer</button>
</form>

<a href="/">Retour</a>
