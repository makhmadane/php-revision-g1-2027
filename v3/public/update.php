<?php
use App\Model\{Etudiant, Niveau};

require __DIR__ . '/../bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Méthode non autorisée');
}

$id = (int) ($_POST['id'] ?? 0);

try {
    $repo->save(new Etudiant(
        $id,
        trim($_POST['matricule'] ?? ''),
        trim($_POST['nom'] ?? ''),
        trim($_POST['prenom'] ?? ''),
        trim($_POST['email'] ?? ''),
        Niveau::from($_POST['niveau'] ?? ''),
    ));
} catch (InvalidArgumentException $ex) {
    header('Location: edit.php?id=' . $id . '&erreur=' . urlencode($ex->getMessage()));
    exit;
} catch (ValueError | PDOException) {
    header('Location: edit.php?id=' . $id . '&erreur=' . urlencode('Niveau invalide, ou matricule / email déjà utilisé.'));
    exit;
}

header('Location: index.php');
exit;
