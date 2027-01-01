<?php
namespace App\Model;

/**
 * Réprésente un professeur, qui a une ou plusieurs classes et écoles.
 */
final class Teacher extends User {

    /**
     * @var array<Classroom> L'ensemble des classes du professeur
     */
    public array $classrooms = [];

    /**
     * @var array<School> L'ensemble des écoles du professeur
     */
    public array $schools = [];

    /**
     * @param int $userId l'identifiant associé à l'utilisateur
     * @param int $teacherId l'identifiant associé au professeur
     * @param string $name le prénom de l'utilisateur
     * @param string $surname le nom de l'utilisateur
     * @param string $username le nom d'utilisateur
     * @param string $email l'e-mail assccié à l'utilisateur
     * @param string $passwordHash le mot de passe haché associé à l'utilisateur
     */
    public function __construct(
        public int    $userId,
        public int $teacherId,
        public string $name,
        public string $surname,
        public string $username,
        public string $email,
        public string $passwordHash
    ) {
        parent::__construct($userId, $name,$surname,$username,$email,$passwordHash);
    }

    public function addClassroom(Classroom $classroom): void {
        $this->classrooms[] = $classroom;
    }

    public function addSchool(School $school): void {
        $this->schools[] = $school;
    }
}