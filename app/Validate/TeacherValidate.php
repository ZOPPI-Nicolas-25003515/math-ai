<?php

namespace App\Validate;


/**
 * Etends l'inscription utilisateur, regarde la syntaxe des entrées n'apparaissant que dans l'isncription d'un enseignant
 */
final class TeacherValidate extends UserValidate
{

    /**
     * @param string $schoolList L'école choisie déjà dans la liste
     * @param string $newSchool l'école entrée par l'utilisateur, non présente dans la liste
     * @param string $username le nom d'utilisateur entré dans le formulaire
     * @param string $email l'e-mail entré dans le formulaire
     * @param string $password le mot de passe dans le formulaire
     * @param string $confirmation le mot de passe dans le champ "confirmation du mot de passe" du formulaire
     */
    public function __construct(public string $schoolList, public string $newSchool, public string $name, public string $surname,
                                public string $username, public string $email, public string $password, public string $confirmation)
    {
        parent::__construct($name, $surname, $username, $email, $password, $confirmation);
    }

    /**
     * Regarde si au moins un des deux champs pour le choix de l'école est vide : nous ne pouvons pas entrer une nouvelle école et en choisir une déjà existante en même temps.
     *
     * @return string
     */
    public function checkSchoolChoice(): string
    {
        if ($this->newSchool !== '' && ($this->schoolList !== '0')) {
            return 'Vous ne pouvez pas créer une école et en choisir une autre en même temps.';
        } else if ($this->newSchool === '' && $this->schoolList === '0') {
            return 'Veuillez entrer une école.';
        }
        else if ($this->newSchool !== '' && !$this->checkNewSchoolEntry($this->newSchool)) {
            return 'Veuillez écrire votre école sous le format demandé.';
        } else return '';
    }

    /**
     * Regarde si l'entrée de la nouvelle école correspond à la syntaxe demandée
     *
     * @param string $newSchool l'entrée de la nouvelle école
     * @return bool si elle la respecte ou nom
     */
    public function checkNewSchoolEntry(string $newSchool): bool {
        return (preg_match('/^Lycée [A-Z][a-z -]*, [A-Z][a-z -]*$/',$newSchool));
    }

    /**
     * Créée un tableau d'erreur pour indiquer ce qui ne va pas.
     *
     * @return array<string> la liste des erreurs
     */
    public function checkAllEntries(): array {
        $errors = parent::checkAllEntries();

        $error = $this->checkSchoolChoice();
        if ($error) $errors[] = $error;

        return $errors;
    }
}

