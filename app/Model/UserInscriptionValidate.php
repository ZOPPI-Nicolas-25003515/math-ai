<?php
namespace App\Model;

/**
 * Vérifie les entrées dans les formulaires d'inscription
 */
final class UserInscriptionValidate {

    public function __construct(public readonly string $email, public readonly string $password, public readonly string $confirmation) {}

    /**
     * Regarde la validité de l'adresse e-mail entrée : si elle contient bien un @, si le domaine est bon...
     *
     * @return string
     */
    public function checkEmailValidity(): string{

        $errors = '';
        if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $errors = 'L\'adresse email est invalide.';
        }

        return $errors;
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