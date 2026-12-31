<?php
namespace App\Model;

use App\Model\Classroom;
use App\Model\Teacher;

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
     * @param \PDO|null $pdo
     */
    public function __construct(?\PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::getPdo();
    }

    /**
     * Créée une classe.
     *
     * @param string $name le nom de la classe (exemple : Seconde C), modifiable plus tard par le professeur bien évidemment
     * @param Teacher $teacher le professeur gérant la classe
     * @return Classroom
     */
    public function createClassroom(string $name,Teacher $teacher): Classroom{
        $stmt = $this->pdo->prepare('INSERT INTO School (name,teacher_id) VALUES (:name,:teacher_id)');
        $stmt->execute(['name' => $name,'teacher_id' => $teacher->id]);
        $id = $this->pdo->lastInsertId();
        $id = (int)$id;
        return new Classroom ($id,$name);
    }

}