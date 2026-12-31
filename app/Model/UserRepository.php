<?php
namespace App\Model;
use Nette\Utils\DateTime;
use Core\Database;

/**
 * Classe permettant le lien entre une base de données pour faire des requêtes utilisateur dans cette dernière
 */
class UserRepository {

    /**
     * Ce qui permet la connexion avec la base de données
     */
    public \PDO $pdo;

    /**
     * @param \PDO|null $pdo
     */
    public function __construct(?\PDO $pdo = null) {
        $this->pdo =$pdo ?? Database::getPdo();
    }

    /**
     * Cherche l'utilisateur dans la base de données avec l'adresse mail
     *
     * @param string $email l'adresse-mail nous permettant de trouver le bon utilisateur
     * @return User|null
     */
    public function findByEmail(string $email): ?User{
        $stmt = $this->pdo->prepare('SELECT id,name,surname,username,email,password FROM User WHERE email = :email');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);
        if (!$user){return null;}
        else {
            return new User($user['id'],$user['name'],$user['surname'],$user['username'], $user['email'], $user['password']);
        }
    }

    /**
     * Cherche l'utilisateur dans la base de données avec le nom d'utilisateur
     *
     * @param string $username le nom d'utilisateur nous permettant de trouver le bon utilisateur
     * @return User|null
     */
    public function findByUsername(string $username): ?User{
        $stmt = $this->pdo->prepare('SELECT id,name,surname,username,email,password FROM User WHERE username = :username');
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);
        if (!$user){return null;}
        else{
            return new User($user['id'],$user['name'],$user['surname'],$user['username'], $user['email'], $user['password']);
        }
    }

    /**
     * Vérifie si l'adresse mail existe déjà dans la base de données
     *
     * @param string $email
     * @return bool
     */
    public function emailExists(string $email): bool {
        $stmt = $this->pdo->prepare('SELECT id FROM User WHERE email = :email');
        $stmt->execute(['email' => $email]);
        return $stmt->fetch() ? true : false;
    }

    /**
     * Vérifie si le nom d'utilisateur existe déjà dans la base de données
     *
     * @param string $username
     * @return bool
     */
    public function usernameExists(string $username): bool {
        $stmt = $this->pdo->prepare('SELECT id FROM User WHERE username = :username');
        $stmt->execute(['username' => $username]);
        return (bool)$stmt->fetch();
    }

    /**
     * Créé un utilisateur
     *
     * @param string $name le prénom de l'utilisateur
     * @param string $surname le nom de l'utilisateur
     * @param string $username le nom d'utilisateur associé
     * @param string $email l'adresse mail de l'utilisateur
     * @param string $password le mot de passe de l'utilisateur
     * @return User l'utilisateur fraîchement créé
     */

    public function createUser(string $name, string $surname, string $username, string $email, string $password): User {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare('INSERT INTO User (name,surname,username,email, password) VALUES (:name, :surname, :username, :email, :password)');
        $stmt->execute(['name' => $name, 'surname' => $surname, 'username' => $username, 'email' => $email, 'password' => $hashed_password]);
        $id = $this->pdo->lastInsertId();
        $id = (int)$id;
        return new User ($id,$name,$surname,$username, $email, $hashed_password);
    }

    /**
     * Supprime l'utilisateur correspondant à l'adresse mail et au mot de passe
     *
     * @param string $email l'adresse mail de l'utilisateur cible
     * @param string $password le mot de passe rentré
     * @return User
     */
    public function deleteUser(string $email, string $password): User {
        $user = $this->findByEmail($email);
        if ($user === null) {
            throw new \InvalidArgumentException('Aucun utilisateur trouvé pour cet email.');
        }

        if (!$user->verifyPassword($password)) {
            throw new \InvalidArgumentException('Le mot de passe est incorrect.');
        }

        $stmt = $this->pdo->prepare('DELETE FROM User WHERE email = :email');
        $stmt->execute(['email' => $email]);

        return $user;
    }

    /**
     * Met à jour le mot de passe de l'utilisateur
     *
     * @param string $reset_token le jeton de réinitialisation permettant d'identifier l'utilisateur
     * @param string $password le nouveau de mot de passe
     * @return User l'utilisateur modifié
     */
    public function updatePasswordUser(string $reset_token, string $password): User {
        $user = $this->findByToken($reset_token);
        if ($user === null) {
            throw new \InvalidArgumentException('Aucun utilisateur trouvé pour ce token.');
        }
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare('UPDATE User SET password = :password, reset_token = NULL, reset_token_expiry = NULL WHERE reset_token = :reset_token');
        $stmt->execute(['password' => $hashed_password,'reset_token' => $reset_token]);
        $id = $user->getId();
        $email = $user->getEmail();
        return new User ($id, $email, $hashed_password);
    }

    /**
     * Ajoute le jeton de réinitialisation de mot de passe
     *
     * @param string $email l'adresse mail de l'utilisateur pour trouver l'utilisateur cible
     * @param string $reset_token le jeton de réinitialisation
     * @param string $expiry la date d'expiration du jeton
     * @return bool
     */
    public function setResetToken(string $email,string $reset_token,string $expiry): bool {
        $stmt = $this->pdo->prepare('UPDATE User SET reset_token = :token, reset_token_expiry = :expiry WHERE email = :email');
        return $stmt->execute(['token' => $reset_token, 'expiry' => $expiry,'email' => $email]);
    }

    /**
     * Cherche l'utilisateur dans la base de données avec le jeton de réinitialisation
     *
     * @param string $reset_token le jeton de réinitialisation du mot de passe
     * @return User|null l'utilisateur trouvé, ou rien
     */
    public function findByToken(string $reset_token): ?User {
        $stmt = $this->pdo->prepare('SELECT * FROM User WHERE reset_token = :token');
        $stmt->execute(['token' => $reset_token]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);
        if (!$user) return null;
        else return new User($user['id'], $user['email'], $user['password']);
    }

    /**
     *  Regarde si le mot de passe entré n'est pas le même que le précédent
     *
     * @param string $reset_token le jeton de réinitialisation permettant de sélectionner le bon utilisateur
     * @param string $password le mot de passe à vérifier
     * @return string|null
     */
    public function verifyPasswordUsability(string $reset_token,string $password): ?string {
        $stmt = $this->pdo->prepare('SELECT password FROM User WHERE reset_token = :reset_token');
        $stmt->execute(['reset_token' => $reset_token]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);
        if (password_verify($password, $user['password']))
            return 'Veuillez entrer un mot de passe différent du précédent.';
        else return null;
    }

    /**
     * Vérifie la validité du jeton
     *
     * @param string $reset_token le jeton de réinitialisation du mot de passe
     * @return string|null
     */
    public function verifyToken(string $reset_token): ?string {
        if ($reset_token == null) return 'Il n\'existe aucun token.';
        $timezoneParis = new \DateTimeZone('Europe/Paris');
        $time_now = new \DateTimeImmutable('now',$timezoneParis );
        $stmt = $this->pdo->prepare('SELECT reset_token_expiry FROM User WHERE reset_token = :reset_token');
        $stmt->execute(['reset_token' => $reset_token]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        $expiry_date = new \DateTimeImmutable($result['reset_token_expiry'], $timezoneParis);
        if ($time_now > $expiry_date) {
            return 'Cette demande n\'est plus valide.';
        }
        else return null;
    }
}
