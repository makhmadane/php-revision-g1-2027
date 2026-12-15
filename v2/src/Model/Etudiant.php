<?php

namespace App\Model;

final readonly class Etudiant
{
    public function __construct(
        public ?int $id,
        public string $matricule,
        public string $nom,
        public string $prenom,
        public string $email,
        public Niveau $niveau,
    ) {
        /*if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException("Email invalide : $email");
        }
        if (trim($matricule) === '' || trim($nom) === '' || trim($prenom) === '') {
            throw new \InvalidArgumentException('Matricule, nom et prénom sont obligatoires.');
        }*/
    }

    public function nomComplet(): string
    {
        return "{$this->prenom} {$this->nom}";
    }
}