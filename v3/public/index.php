<?php

global $repo;

use App\controller\EtudiantController;

require __DIR__ . '/../bootstrap.php';
$controller = new EtudiantController($repo);

$controller->index();

?>
