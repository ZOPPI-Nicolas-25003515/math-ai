<?php
namespace App\Model;

/**
 * Représente un utilisateur dans le site
 */
class User {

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
) {}

    /**
     * Vérifie la validité du mot de passe
     *
     * @param string $password le mot de passe que la méthode doit vérifier
     * @return bool
     */
    public function verifyPassword(string $password): bool {
    return password_verify($password, $this->passwordHash);
    }

    /**
     * @return int récupère l'ID de l'utilisateur
     */
    public function getId(): int {
    return $this->id;
    }

    /**
     * @return string récupère l'e-mail de l'utilisateur
     */
    public function getEmail(): string {
    return $this->email;
    }
}
