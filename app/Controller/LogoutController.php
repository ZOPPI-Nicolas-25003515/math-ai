<?php
namespace App\Controller;
use App\Core\{Response};

/**
 * Contrôleur gérant la déconnexion utilisateur sur le site
 */
final class LogoutController
{

    /**
     * @return Response Supprime les cookies , "détruit" la session utilisateur et renvoie vers la page d'accueil
     */
    public static function logoutAction(): Response
    {
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        return Response::redirect('/');
    }
}
