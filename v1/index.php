<?php
    require 'db.php';

    $etudiants = $db->query('SELECT * FROM `etudiants`')
    ->fetchAll(PDO::FETCH_ASSOC);
    ?>
<a href="create.php">Add</a>
<table>
    <?php foreach ($etudiants as $e) { ?>
        <tr>
            <td><?= $e['id'] ?></td>
            <td><?= $e['nom'] ?></td>
            <td><?= $e['prenom'] ?></td>
            <td><?= $e['email'] ?></td>
            <td><?= $e['niveau'] ?></td>
            <td>
                <a href="edit.php?id=<?= $e['id'] ?>">Update</a>

                <form action="delete.php" method="POST">
                    <input type="text" name="id" value="<?= $e['id'] ?>" hidden="">
                    <button>Delete</button>
                </form>

            </td>
        </tr>
    <?php } ?>
</table>

