<?php
namespace App\Model;

/**
 * Réprésente un professeur, qui a une ou plusieurs classes.
 */
final class Teacher extends User {

    /**
     * @var array<Classroom> $classrooms
     */
    public array $classrooms = [];

    /**
     * @param int $id l'identifiant associé à l'utilisateur
     * @param string $name le prénom de l'utilisateur
     * @param string $surname le nom de l'utilisateur
     * @param string $username le nom d'utilisateur
     * @param string $email l'e-mail assccié à l'utilisateur
     * @param string $passwordHash le mot de passe haché associé à l'utilisateur
     */
    public function __construct(
        public int    $id,
        public string $name,
        public string $surname,
        public string $username,
        public string $email,
        public string $passwordHash
    ) {
        parent::__construct($id, $name,$surname,$username,$email,$passwordHash);
    }

    public function addClassroom(Classroom $classroom): void {
        $this->classrooms[] = $classroom;
    }
}