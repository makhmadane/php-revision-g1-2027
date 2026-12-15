<?php

require "db.php";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $db->prepare(
        'UPDATE etudiants SET nom = ?, prenom = ?,
            email = ?, niveau = ? WHERE id = ?');
    $stmt->execute([
        $_POST['nom'], $_POST['prenom'],
        $_POST['email'], $_POST['niveau'],$_POST['id']]);

    header('Location: index.php');

}else{
    if(isset($_GET['id']) && !empty($_GET['id'])){
        $stmp = $db->prepare('SELECT * FROM etudiants WHERE id= ?');
        $stmp->execute([$_GET['id']]);
        $e = $stmp->fetch();
    }else{
        echo "Not found";
    }

}


?>

<form action="#" method="POST">
    <input type="text" value="<?= $e['id'] ?>" name="id" hidden="" >
    <label for="">Matricule</label>
    <input type="text" name="matricule" value="<?= $e['matricule'] ?>" ><br>
    <label for="">Nom</label>
    <input type="text" name="nom" value="<?= $e['nom'] ?>" ><br>
    <label for="">Prenom</label>
    <input type="text" name="prenom" value="<?= $e['prenom'] ?>"><br>
    <label for="">Email</label>
    <input type="text" name="email" value="<?= $e['email'] ?>" ><br>
    <label for="">Niveau</label>
    <select name="niveau" id="">
        <option value="L1" <?= $e['niveau'] == 'L1' ? 'selected' : '' ?> >Licence 1</option>
        <option value="L2" <?= $e['niveau'] == 'L2' ? 'selected' : '' ?> >Licence 2</option>
        <option value="L3" <?= $e['niveau'] == 'L3' ? 'selected' : '' ?> >Licence 3</option>
    </select>

    <button type="submit">Update</button>
</form>

