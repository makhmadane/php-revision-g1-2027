<?php


namespace App\Repository;

use App\Model\Etudiant;
use App\Model\Niveau;
use App\Repository\EtudiantRepository;
use PDO;
final class PdoEtudiantRepository implements EtudiantRepository
{
    public function __construct(private readonly PDO $pdo) {}

    public function findAll(): array
    {
        $rows = $this->pdo
            ->query('SELECT * FROM etudiants ORDER BY nom, prenom')
            ->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn (array $r) => $this->hydrate($r), $rows);
    }

    public function find(int $id): ?Etudiant
    {
        $stmt = $this->pdo->prepare('SELECT * FROM etudiants WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? $this->hydrate($row) : null;
    }

    public function save(Etudiant $e): Etudiant
    {
        $v = [$e->matricule, $e->nom, $e->prenom, $e->email, $e->niveau->value];

        if ($e->id === null) {
            $stmt = $this->pdo->prepare(
                'INSERT INTO etudiants (matricule, nom, prenom, email, niveau)
                 VALUES (?, ?, ?, ?, ?) RETURNING id');
            $stmt->execute($v);
            $id = (int) $stmt->fetchColumn();
        } else {
            $this->pdo->prepare(
                'UPDATE etudiants
                 SET matricule = ?, nom = ?, prenom = ?, email = ?, niveau = ?
                 WHERE id = ?')
                ->execute([...$v, $e->id]);
            $id = $e->id;
        }

        return $this->find($id);
    }

    public function delete(int $id): void
    {
        $this->pdo
            ->prepare('DELETE FROM etudiants WHERE id = ?')
            ->execute([$id]);
    }

    /** Transforme une ligne de la base en objet Etudiant. */
    private function hydrate(array $r): Etudiant
    {
        return new Etudiant(
            (int) $r['id'],
            $r['matricule'],
            $r['nom'],
            $r['prenom'],
            $r['email'],
            Niveau::from($r['niveau']),
        );
    }
}

