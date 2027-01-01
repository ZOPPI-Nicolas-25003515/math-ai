<?php
namespace App\Controller;
use PDO;
use App\Core\{View,Request,Response};
use App\Model\UserRepository;

/**
 * Contrôleur gérant les paramètres du compte sur le site
 */
final class SettingsController {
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
     * Supprime le compte de l'utilisateur, le déconnecte donc et le renvoie vers a page d'accueil.
     * @param Request $request Permet d'utiliser les superglobales stockées à l'intérieur
     * @return Response la réponse de la page affichant le corps html et d'éventuelles variables nécessaires pour faire fonctionner la page
 */
    public function deleteAction(Request $request): Response
    {
        $email = $request->session('user')['email'];
        $password = $request->post('password');
        $user = $this->repository->findByEmail($email);
        if ($user !== null && $user->verifyPassword($password)) {
            session_unset();
            session_destroy();
            $this->repository->deleteUser($email, $password);
            return Response::redirect('/');
        }

        return $this->view->render('Settings', [
            'email' => $email,
            'errors' => ['Mot de passe incorrect.'],
        ]);
    }

    /**
     * La page sans aucune action, demande seulement l'affichage de la page.
     *
     * @return Response La réponse envoyée par la page pour afficher le corps html correspondant
     */
    public function settingsForm(Request $request): Response
    {
        return $this->view->render('Settings',['errors' => [],'status' => $request->session('user')['status']]);
    }
}