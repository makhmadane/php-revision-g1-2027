<?php
require __DIR__ . '/../bootstrap.php';

$etudiants = $repo->findAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Étudiants · Smart University</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Étudiants</h1>
<p><a class="bouton" href="create.php">Ajouter un étudiant</a></p>

<table>
    <tr><th>Matricule</th><th>Nom complet</th><th>Email</th><th>Niveau</th><th>Actions</th></tr>
    <?php foreach ($etudiants as $et): ?>
        <tr>
            <td><?= htmlspecialchars($et->matricule) ?></td>
            <td><?= htmlspecialchars($et->nomComplet()) ?></td>
            <td><?= htmlspecialchars($et->email) ?></td>
            <td><?= htmlspecialchars($et->niveau->libelle()) ?></td>
            <td class="actions">
                <a href="edit.php?id=<?= $et->id ?>">Modifier</a>
                <form method="post" action="delete.php" class="inline"
                      onsubmit="return confirm('Supprimer cet étudiant ?')">
                    <input type="hidden" name="id" value="<?= $et->id ?>">
                    <button class="danger">Supprimer</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
</body>
</html>
