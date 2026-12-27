<?php
namespace App\Controller;
use App\Core\{View,Request,Response};

/**
 * Contrôleur gérant la page des mentions légales du site
 */
final class MentionsController
{
    private View $view;

    /**
     * @param View $view la vue de la page
     */
    public function __construct(View $view) {
        $this->view = $view;
    }

    /**
     * La page sans aucune action, demande seulement l'affichage de la page.
     *
     * @return Response La réponse envoyée par la page pour afficher le corps html correspondant
     */
    public function mentionsForm(): Response
    {
        return $this->view->render('Mentions');
    }
}
