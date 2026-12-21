<?php

namespace App\Controller;

use App\Model\UserRepository;
use App\Core\{View,Response};
/**
 * Contrôleur pour gérer les interactions avec l'analyse IA.
 * Il fournit des méthodes pour afficher le formulaire d'analyse.
 */
final class Aianalysis
{
    private View $view;
    public function __construct(View $view) {
        $this->view = $view;
    }
    public function aianalysisForm(): Response
    {
        $_SESSION['subject']=1;
        return $this->view->render('Analyseia', array('errors' => [], 'formData' => []));
    }
}
