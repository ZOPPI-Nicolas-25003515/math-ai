<?php
namespace App\Controller;
use App\Core\{View,Request,Response};
use App\Model\UserRepository;
use App\Model\UserInscriptionValidate;

/**
 * Contrôleur gérant l'inscription utilisateur : propose de créer un compte utilisateur ou professeur
 */
final class RegisterController {
    private View $view;

    /**
     * @param View $view La vue de la page
     */
    public function __construct(View $view) {
        $this->view = $view;
    }

    /**
     * La page sans aucune action, demande seulement l'affichage de la page.
     *
     * @return Response La réponse envoyée par la page pour afficher le corps html correspondant
     */
    public function registerForm(): Response {
        return $this->view->render('Register');
    }
}
