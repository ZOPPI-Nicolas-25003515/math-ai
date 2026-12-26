<?php

namespace App\Controller;

use App\Model\UserRepository;
use App\Core\{View,Response};
/**
 * Contrôleur pour gérer les interactions avec l'analyse IA.
 */
final class AianalysisController
{
    private View $view;

    /**
     * @param View $view la vue de la page
     */
    public function __construct(View $view) {
        $this->view = $view;
    }

    /**
     * @return Response
     */
    public function aianalysisForm(): Response
    {
        return $this->view->render('AianalysisController');
    }
}
