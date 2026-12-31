<?php
namespace App\Model;

final class Classroom {

    /**
     * @var array<Student>
     */
    public array $students = [];
    public function __construct(public int $id, public string $name) {}


    public function addStudent(Student $student): void {
        $this->students[] = $student;
    }
}