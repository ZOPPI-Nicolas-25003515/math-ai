<?php

namespace App\Controller;

use App\Model\UserRepository;
use App\Core\{View,Response};
/**
 * Contrôleur pour gérer les interactions avec l'analyse IA.
 * Il fournit des méthodes pour afficher le formulaire d'analyse.
 */
final class AianalysisController
{
    private View $view;
    public function __construct(View $view) {
        $this->view = $view;
    }
    public function aianalysisForm(): Response
    {
        return $this->view->render('AianalysisController');
    }
}
