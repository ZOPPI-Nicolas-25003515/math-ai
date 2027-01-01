<?php
namespace App\Model;

/**
 * Représente une école dans le site
 */
final class School {

    /**
     * @var array<Classroom> Contient toutes les classes de l'école
     */
    public array $classrooms = [];

    /**
     * @param int $id l'identifiant associé à l'école
     * @param string $name le nom de l'école
     */
public function __construct(
    public int    $id,
    public string $name,
) {}

    public function addClassroom(Classroom $classroom): void {
        $this->classrooms[] = $classroom;
    }

    public function getId(): int
    {
        return $this->id;
    }
}
