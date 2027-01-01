<?php

namespace App\Validate;
/**
 * Regarde la syntaxe des valeurs entrées dans le formulaire de connexion
 */
final class UserLoginValidate
{

    /**
     * @param string $id l'identifiant que tape l'utilisateur : est soit une adresse e-mail, soit un mot de passe.
     */
    public function __construct(public string $id)
    {
    }

    /**
     * Regarde si l'entrée est un nom d'utilisateur ou une adresse mail
     *
     * @return bool
     */
    public function isEmail(): bool
    {
        return (filter_var($this->id, FILTER_VALIDATE_EMAIL));
    }
}