<?php
use App\Model\{Etudiant, Niveau};

require __DIR__ . '/../bootstrap.php';

$erreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $repo->save(new Etudiant(
            null,
            trim($_POST['matricule'] ?? ''),
            trim($_POST['nom'] ?? ''),
            trim($_POST['prenom'] ?? ''),
            trim($_POST['email'] ?? ''),
            Niveau::from($_POST['niveau'] ?? ''),
        ));
        header('Location: index.php');
        exit;
    } catch (InvalidArgumentException $ex) {
        $erreur = $ex->getMessage();            // levée par le constructeur d'Etudiant
    } catch (ValueError) {
        $erreur = 'Niveau invalide.';           // levée par Niveau::from
    } catch (PDOException) {
        $erreur = 'Ce matricule ou cet email existe déjà.';
    }
}

$v = fn (string $champ) => htmlspecialchars($_POST[$champ] ?? '');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Nouvel étudiant · Smart University</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Nouvel étudiant</h1>

<?php if ($erreur): ?>
    <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<form method="post">
    <label>Matricule <input name="matricule" maxlength="20" value="<?= $v('matricule') ?>"></label>
    <label>Nom <input name="nom" value="<?= $v('nom') ?>"></label>
    <label>Prénom <input name="prenom" value="<?= $v('prenom') ?>"></label>
    <label>Email <input name="email" value="<?= $v('email') ?>"></label>
    <label>Niveau
        <select name="niveau">
            <?php foreach (Niveau::cases() as $n): ?>
                <option value="<?= $n->value ?>" <?= ($_POST['niveau'] ?? '') === $n->value ? 'selected' : '' ?>>
                    <?= $n->libelle() ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <p><button>Enregistrer</button> <a href="index.php">Retour à la liste</a></p>
</form>
</body>
</html>
