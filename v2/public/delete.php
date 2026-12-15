<?php
global $repo;
require __DIR__ . '/../bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Méthode non autorisée');
}

$repo->delete((int) ($_POST['id'] ?? 0));

header('Location: index.php');
exit;
