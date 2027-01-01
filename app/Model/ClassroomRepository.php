<?php
namespace App\Model;

use PDO;
use App\Model\Classroom;
use App\Model\Teacher;
use App\Model\School;

/**
 * Classe permettant le lien entre une base de données pour faire des requêtes pour obtenir des informations sur des Classes (ou en créer)
 */
final class ClassroomRepository
{

    /**
     * Ce qui permet la connexion avec la base de données
     */
    public \PDO $pdo;

    /**
     * @param PDO|null $pdo
     */
    public function __construct(?\PDO $pdo = null) {
        $this->pdo = $pdo;
    }

    /**
     * Créée une classe.
     *
     * @param string $name le nom de la classe (exemple : Seconde C), modifiable plus tard par le professeur
     * @param Teacher $teacher le professeur gérant la classe
     * @param School $school l'école associée à la classe
     * @return Classroom
     */
    public function createClassroom(string $name,Teacher $teacher,School $school): Classroom{
        $stmt = $this->pdo->prepare('INSERT INTO Classroom (name,teacher_id,school_id) VALUES (:name,:teacher_id,:school_id)');
        $stmt->execute(['name' => $name,'teacher_id' => $teacher->teacherId,'school_id' => $school->id]);
        $id = $this->pdo->lastInsertId();
        $id = (int)$id;
        return new Classroom ($id,$name);
    }

}