<?php
namespace App\Model;

/**
 * Regarde la correspondance des valeurs entrées dans le formualire de connexion
 */
final class UserLoginValidate {

    /**
     * @param string $id l'identifiant que tape l'utilisateur : est soit une adresse e-mail, soit un mot de passe.
     */
    public function __construct(public string $id) {}
    public function isEmail(): bool {
        return (filter_var($this->id, FILTER_VALIDATE_EMAIL));
    }
}