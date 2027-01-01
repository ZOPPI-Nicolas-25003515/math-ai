<?php
namespace App\Controller;
use App\Model\Teacher;
use App\Core\{Request, Response, View};
use App\Model\UserRepository;
use App\Validate\UserLoginValidate;
use PDO;

/**
 * Contrôleur gérant la connexion utilisateur sur le site
 */
final class LoginController
{
    private View $view;

    private UserRepository $repository;
    /**
     * @param PDO $pdo Représente la connection entre la base de données et le site, pour faire fonctionner les requêtes dans la base
     * @param View $view La vue de la page
     */
    public function __construct(private PDO $pdo,View $view) {
        $this->view = $view;
        $this->repository = new UserRepository($pdo);
    }

    /**
     * La page en cas d'action à l'intérieur, le contrôleur vérifie si les valeurs entrées sont correctes et si oui, connecte l'utilisateur.
     *
     * @param Request $request Permet d'utiliser les superglobales stockées à l'intérieur
     * @return Response la réponse de la page affichant le corps html et d'éventuelles variables nécessaires pour faire fonctionner la page
     */
    public function loginAction(Request $request): Response
    {
        $userId = $request->post('id');
        $password = $request->post('password');


        $userValidate = new UserLoginValidate($userId);

        $user = $userValidate->isEmail() ? $this->repository->findByEmail($userId) : $this->repository->findByUsername($userId);

        if ($user !== null && $user->verifyPassword($password)) {
            $status = $user instanceof Teacher ? 'teacher' : 'student';
            $request->setSession('user', ['id' => $user->id, 'email' => $user->email, 'username' => $user->username, 'statut' => $statut]);
            return Response::redirect('/');
        }
        return $this->view->render('Login', ['errors' => ['Email ou mot de passe incorrect.']]);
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
