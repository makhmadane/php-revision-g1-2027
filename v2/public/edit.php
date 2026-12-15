<?php
use App\Model\Niveau;

require __DIR__ . '/../bootstrap.php';

$e = $repo->find((int) ($_GET['id'] ?? 0));
if ($e === null) {
    http_response_code(404);
    exit('Étudiant introuvable');
}

$erreur = $_GET['erreur'] ?? null;   // renvoyée par update.php
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Modifier un étudiant · Smart University</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Modifier <?= htmlspecialchars($e->nomComplet()) ?></h1>

<?php if ($erreur): ?>
    <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<form method="post" action="update.php">
    <input type="hidden" name="id" value="<?= $e->id ?>">
    <label>Matricule <input name="matricule" value="<?= htmlspecialchars($e->matricule) ?>"></label>
    <label>Nom <input name="nom" value="<?= htmlspecialchars($e->nom) ?>"></label>
    <label>Prénom <input name="prenom" value="<?= htmlspecialchars($e->prenom) ?>"></label>
    <label>Email <input name="email" value="<?= htmlspecialchars($e->email) ?>"></label>
    <label>Niveau
        <select name="niveau">
            <?php foreach (Niveau::cases() as $n): ?>
                <option value="<?= $n->value ?>" <?= $n === $e->niveau ? 'selected' : '' ?>>
                    <?= $n->libelle() ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <p><button>Mettre à jour</button> <a href="index.php">Annuler</a></p>
</form>
</body>
</html>
