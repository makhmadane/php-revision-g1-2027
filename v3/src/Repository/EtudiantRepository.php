<?php

namespace App\Repository;

use App\Model\Etudiant;

interface EtudiantRepository
{
    /** @return list<Etudiant> */
    public function findAll(): array;

    public function find(int $id): ?Etudiant;

    /** Crée (id null) ou met à jour (id connu), puis renvoie l'étudiant enregistré. */
    public function save(Etudiant $e): Etudiant;

    public function delete(int $id): void;

}
