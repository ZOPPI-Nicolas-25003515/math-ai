<?php
namespace App\Model;

use PDO;
use App\Core\Database;

/**
 * Classe permettant le lien entre une base de données pour faire des requêtes pour obtenir des informations sur des écoles dans cette dernière
 */
final class SchoolRepository {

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
     * Récupère toutes les écoles et les mets dans une liste
     *
     * @return array<string>|null la liste de toutes les écoles
     */
    public function getAllSchools(): ?array {
        $stmt = $this->pdo->prepare('SELECT id,name FROM School');
        $stmt->execute();
        $schools = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        if (!$schools) return null;
        else return $schools;
    }

    /**
     * Récupère tous les noms des écoles et les mets dans une liste
     *
     * @return array<string>|null la liste de toutes les écoles
     */
    public function getAllSchoolsNames(): ?array {
        $stmt = $this->pdo->prepare('SELECT name FROM School');
        $stmt->execute();
        $schools = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        if (!$schools) return null;
        else return $schools;
    }

    /**
     * Récupère tous les noms des écoles et les mets dans une liste
     *
     * @return array<string>|null la liste de toutes les écoles
     */
    public function getAllSchoolsIds(): ?array {
        $stmt = $this->pdo->prepare('SELECT id FROM School');
        $stmt->execute();
        $schools = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        if (!$schools) return null;
        else return $schools;
    }

    /**
     * Créé une école.
     *
     * @param string $name le nom de l'école
     * @return School l'école fraîchement créée
     */
    public function createSchool(string $name): School{
        $stmt = $this->pdo->prepare('INSERT INTO School (name) VALUES (:name)');
        $stmt->execute(['name' => $name]);
        $id = $this->pdo->lastInsertId();
        $id = (int)$id;
        return new School ($id,$name);
    }

    public function findById(int $id): ?School{
        $stmt = $this->pdo->prepare('SELECT id,name FROM School WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $school = $stmt->fetch(\PDO::FETCH_ASSOC);
        if (!$school){return null;}
        else {
            return new School($id,$school['name']);
        }
    }
}