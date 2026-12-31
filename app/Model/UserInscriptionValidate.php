<?php
namespace App\Model;

/**
 * Vérifie les entrées dans les formulaires d'inscription
 */
class UserInscriptionValidate extends \UserValidate {

    /**
     * @param string $username le nom d'utilisateur entré dans le formulaire
     * @param string $email l'e-mail entré dans le formulaire
     * @param string $password le mot de passe dans le formulaire
     * @param string $confirmation le mot de passe dans le champ "confirmation du mot de passe" du formulaire
     */
    public function __construct(public string $name, public string $surname, public string $username, public string $email, public string $password, public string $confirmation) {
        parent::__construct($password,$confirmation);
    }

    /**
     * Regarde la validité de l'adresse e-mail entrée : si elle contient bien un @, si le domaine est bon...
     *
     * @return string
     */

    public function checkUsernameValidity() : string{
        $errors = '';
        if (!filter_var($this->username)) {
            $errors = 'Le nom d\'utilisateur est invalide.';
        }
        return $errors;
    }

    public function checkNameValidity() : string{
        $errors = '';
        if (!filter_var($this->name) || !filter_var($this->surname)) {
            $errors = 'Nom ou prénom invalide.';
        }
        return $errors;
    }

    public function checkEmailValidity(): string{

        $errors = '';
        if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $errors = 'L\'adresse email est invalide.';
        }

        return $errors;
    }
}