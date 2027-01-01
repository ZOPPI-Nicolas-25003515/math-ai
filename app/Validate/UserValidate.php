<?php

namespace App\Validate;
/**
 * Valide la syntaxe des entrées de l'utilisateur dans les formulaires, ne regarde pas s'ils correspondent dans la base de données (notammant dans la base de données)
 */
class UserValidate
{

    /**
     * @param string $username le nom d'utilisateur entré dans le formulaire
     * @param string $email l'e-mail entré dans le formulaire
     * @param string $password le mot de passe dans le formulaire
     * @param string $confirmation le mot de passe dans le champ "confirmation du mot de passe" du formulaire
     */
    public function __construct(public string $name, public string $surname, public string $username, public string $email, public string $password, public string $confirmation)
    {}

    /**
     * Regarde la validité de l'adresse e-mail entrée : si elle contient bien un @, si le domaine est bon...
     *
     * @return string
     */

    public function checkUsernameValidity(): string
    {
        $errors = '';
        if (!filter_var($this->username)) {
            $errors = 'Le nom d\'utilisateur est invalide.';
        }
        return $errors;
    }

    public function checkNameValidity(): string
    {
        $errors = '';
        if (!filter_var($this->name) || !filter_var($this->surname)) {
            $errors = 'Nom ou prénom invalide.';
        }
        return $errors;
    }

    public function checkEmailValidity(): string
    {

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
    public function checkPasswordLength(): string
    {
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
    public function checkPasswordMatching(): string
    {
        $errors = '';
        if ($this->password !== $this->confirmation) {

            $errors = 'Les deux mots de passe ne correspondent pas.';

        }
        return $errors;
    }

    /**
     * Créée un tableau d'erreur pour indiquer ce qui ne va pas.
     *
     * @return array<string> la liste des erreurs
     */
    public function checkAllEntries(): array {

        $errors = [];

        $error = $this->checkUsernameValidity();
        if ($error) $errors[] = $error;

        $error = $this->checkNameValidity();
        if ($error) $errors[] = $error;

        $error = $this->checkEmailValidity();
        if ($error) $errors[] = $error;

        $error = $this->checkPasswordLength();
        if ($error) $errors[] = $error;

        $error = $this->checkPasswordMatching();
        if ($error) $errors[] = $error;

        return $errors;
    }

    /**
     * Une version allégée de checkAllEntries() pour la réinitialisation du mot de passe
     *
     * @return array<string> la liste des erreurs
     */
    public function checkPasswordEntries(): array {
        $errors = [];

        $error = $this->checkPasswordLength();
        if ($error) $errors[] = $error;

        $error = $this->checkPasswordMatching();
        if ($error) $errors[] = $error;

        return $errors;
    }


}