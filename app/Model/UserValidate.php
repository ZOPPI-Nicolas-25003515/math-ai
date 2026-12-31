<?php
namespace App\Model;
class UserValidate {

    /**
     * @param string $password le mot de passe dans le formulaire
     * @param string $confirmation le mot de passe dans le champ "confirmation du mot de passe" du formulaire
     */
    public function __construct(public string $password,public string $confirmation)
    {
    }


    /**
     * Vérifie si la taille du mot de passe est suffisante
     *
     * @return string
     */
    public function checkPasswordLength(): string {
        $errors = '';

        if (strlen($this->password) < 12) {

            $errors = 'Le mot de passe doit contenir au moins 12 caractères.';

        }
        return $errors;
    }

    /**
     * Vérifie si le mot de passe et la confirmation sont bien les mêmes
     *
     * @return string
     */
    public function passwordConfirmation(): string{
        $errors = '';
        if ($this->password !== $this->confirmation) {

            $errors = 'Les deux mots de passe ne correspondent pas.';

        }
        return $errors;
    }
}