<?php
namespace App\Controller;
use App\Core\{Request, Response, View};
use App\Model\UserRepository;
use app\Validate\UserValidate;
use PDO;

/**
 * Contrôleur gérant la réinitialisation du mot de passe utilisateur
 */
final class ResetpasswordController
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
     * La page en cas d'action à l'intérieur, récupère le mot de passe et sa validation et si ils sont identiques et sont conformes (ici, ce sera si la taille est suffisante et qu'il est différent du précédent), met à jour le mot de passe et connecte l'utilisateur.
     *
     * @param Request $request Permet d'utiliser les superglobales stockées à l'intérieur
     * @return Response la réponse de la page affichant le corps html et d'éventuelles variables nécessaires pour faire fonctionner la page
     */
    public function resetpasswordAction(Request $request): Response
    {
        $errors = [];
        $password = $request->post('password') ?? '';
        $confirmation = $request->post('confirmation') ?? '';
        $reset_token = $request->post('token') ?? '';
        $userReset = new UserValidate($password, $confirmation);

        $errLength = $userReset->checkPasswordLength();
        $errConf = $userReset->checkPasswordMatching();
        $errorPassUse = $this->repository -> verifyPasswordUsability($reset_token,$password);
        $errorToken = $this->repository->verifyToken($reset_token);

        if (!empty($errLength)) $errors[] = $errLength;
        if (!empty($errConf)) $errors[] = $errConf;
        if (!empty($errorPassUse)) $errors[] = $errorPassUse;
        if (!empty($errorToken)) $errors[] = $errorToken;

        if (empty($errors)) {
            $user = $this->repository->updatePasswordUser($reset_token, $password);
            $request->session['id'] = $user->id;
            $request->session['email'] = $user->email;
            $request->setSession('user', ['id' => $user->id, 'email' => $user->email]);
            return Response::redirect('/');
        }
        return $this->view->render('Resetpassword', array('errors' => $errors,'token' => $reset_token, 'formData' => $request->post));
    }

    /**
     * La page sans aucune action, demande seulement l'affichage de la page.
     *
     * @return Response La réponse envoyée par la page pour afficher le corps html correspondant
     */
    public function resetpasswordForm(Request $request): Response
    {
        $reset_token = rtrim($request->get('token') ?? '', '"');
        return $this->view->render('Resetpassword', array('errors' => [],'token' => $reset_token, 'formData' => []));
    }
}
