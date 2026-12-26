<?php
namespace App\Controller;
use App\Core\{View,Request,Response};
use App\Model\UserRepository;

/**
 * Contrôleur gérant la connexion utilisateur sur le site
 */
final class LoginController
{
    private View $view;

    /**
     * @param UserRepository $repository L'objet permettant des requêtes dans la base de données
     * @param View $view La vue de la page
     */
    public function __construct(private readonly UserRepository $repository, View $view) {
        $this->view = $view;
    }

    /**
     * La page en cas d'action à l'intérieur, le contrôleur vérifie si les valeurs entrées sont correctes et si oui, connecte l'utilisateur.
     *
     * @param Request $request Permet d'utiliser les superglobales stockées à l'intérieur
     * @return Response la réponse de la page affichant le corps html et d'éventuelles variables nécessaires pour faire fonctionner la page
     */
    public function loginAction(Request $request): Response
    {
        $email = $request->post('email');
        $password = $request->post('password');
        $user = $this->repository->findByEmail($email);
        if ($user !== null && $user->verifyPassword($password)) {
            $request->setSession('user', ['id' => $user->id, 'email' => $user->email]);
            return Response::redirect('/');
        }
        return $this->view->render('Login', ['errors' => ['Email ou mot de passe incorrect.'], 'email' => $email]);
    }

    /**
     * La page sans aucune action, demande seulement l'affichage de la page.
     *
     * @return Response La réponse envoyée par la page pour afficher le corps html correspondant
     */
    public function loginForm(): Response {
        return $this->view->render('Login', array('errors' => [], 'formData' => []));
    }
}
