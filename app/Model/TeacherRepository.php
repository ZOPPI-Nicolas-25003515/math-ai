<?php
namespace App\Model;

/**
 * Classe permettant le lien entre une base de données pour faire des requêtes utilisateur dans cette dernière, contient des méthodes dédiées aux professeurs.
 */
final class TeacherRepository extends UserRepository {

    public function createTeacher(string $name, string $surname, string $username, string $email, string $password): Teacher {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare('INSERT INTO User (name,surname,username,email, password) VALUES (:name, :surname, :username, :email, :password)');
        $stmt->execute(['name' => $name, 'surname' => $surname, 'username' => $username, 'email' => $email, 'password' => $hashed_password]);
        $userId = (int) $this->pdo->lastInsertId();
        $stmt = $this->pdo->prepare('INSERT INTO Teacher (user_id) VALUES (:id)');
        $stmt->execute(['id' => $userId]);
        $id = (int) $this->pdo->lastInsertId();

        return new Teacher ($userId,$id,$name,$surname,$username, $email, $hashed_password);
    }
}