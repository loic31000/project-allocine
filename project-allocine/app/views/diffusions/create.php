<h1>Ajouter une diffusion</h1>

<?php if ($film): ?>
    <p>Film: <?php echo $film->getNom(); ?></p>

    <form method="POST">
        <label>Date diffusion: <input type="date" name="date_diffusion" required></label><br>
        <button type="submit">Ajouter</button>
    </form>

    <a href="/film/<?php echo $film->getId(); ?>">Retour</a>
<?php else: ?>
    <p>Film non trouvé</p>
<?php endif; ?>
