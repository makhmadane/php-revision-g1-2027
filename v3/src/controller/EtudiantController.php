<?php

namespace App\controller;

use App\Repository\EtudiantRepository;
final  class EtudiantController
{

    public function __construct(
        private EtudiantRepository $repo) {}

    public function index(): void
    {
        $etudiants = $this->repo->findAll();
        require __DIR__ . '/../../views/liste.php';
    }

}
