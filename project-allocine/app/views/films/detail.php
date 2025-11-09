<h1>Détail du film</h1>

<?php if ($film): ?>
    <h2><?php echo $film->getNom(); ?></h2>
    <p>Genre: <?php echo $film->getGenre(); ?></p>
    <p>Date sortie: <?php echo $film->getDateSortie()->format('Y-m-d'); ?></p>
    <p>Auteur: <?php echo $film->getAuteur(); ?></p>

    <h3>Diffusions</h3>
    <?php if (empty($diffusions)): ?>
        <p>Aucune diffusion</p>
    <?php else: ?>
        <table border="1">
            <tr>
                <th>Date diffusion</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($diffusions as $diffusion): ?>
                <tr>
                    <td><?php echo $diffusion->getDateDiffusion()->format('Y-m-d'); ?></td>
                    <td><a href="/diffusion/delete/<?php echo $diffusion->getId(); ?>" onclick="return confirm('Confirmer?')">Supprimer</a></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    <br>
    <a href="/diffusion/create/<?php echo $film->getId(); ?>">Ajouter une diffusion</a>
    <br><br>
    <a href="/film/edit/<?php echo $film->getId(); ?>">Éditer</a>
    <a href="/film/delete/<?php echo $film->getId(); ?>" onclick="return confirm('Confirmer?')">Supprimer</a>
    <a href="/">Retour</a>
<?php else: ?>
    <p>Film non trouvé</p>
<?php endif; ?>
