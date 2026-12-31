<?php

namespace App\Model;

final class TeacherInscriptionValidate extends UserInscriptionValidate {

    /**
     * @param string $schoolList L'école choisie déjà dans la liste
     * @param string $newSchool l'école entrée par l'utilisateur, non présente dans la liste
     * @param string $username le nom d'utilisateur entré dans le formulaire
     * @param string $email l'e-mail entré dans le formulaire
     * @param string $password le mot de passe dans le formulaire
     * @param string $confirmation le mot de passe dans le champ "confirmation du mot de passe" du formulaire
     */
    public function __construct(public string $schoolList, public string $newSchool, public string $name, public string $surname,
                                public string $username, public string $email, public string $password, public string $confirmation) {
        parent::__construct($name,$surname,$username,$email, $password, $confirmation);
    }

    public function checkSchoolChoice() : string {
        if ($this->newSchool !== '' && ($this->schoolList !== '0' )) {
            return 'Vous ne pouvez pas créer une école et en choisir une autre en même temps.';
        }
        else if ($this->newSchool === '' && $this->schoolList === '') {
            return 'Veuillez entrer une école.';
        }
        else return '';
    }
}

