<?php

require "db.php";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmp = $db->prepare('INSERT INTO etudiants
    (matricule, nom, prenom, email, niveau)
    VALUES (?, ?, ?, ?, ?)');
    $stmp->execute([
            $_POST['matricule'],
            $_POST['nom'],
            $_POST['prenom'], $_POST['email'], $_POST['niveau']
        ]
    );
    header('Location: index.php');

}



?>

<form action="#" method="POST">
    <label for="">Matricule</label>
    <input type="text" name="matricule" ><br>
    <label for="">Nom</label>
    <input type="text" name="nom" ><br>
    <label for="">Prenom</label>
    <input type="text" name="prenom" ><br>
    <label for="">Email</label>
    <input type="text" name="email" ><br>
    <label for="">Niveau</label>
    <select name="niveau" id="">
        <option value="L1">Licence 1</option>
        <option value="L2">Licence 2</option>
        <option value="L3">Licence 3</option>
    </select>

    <button type="submit">Save</button>
</form>
