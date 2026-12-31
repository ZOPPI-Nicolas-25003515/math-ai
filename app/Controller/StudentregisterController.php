<?php
namespace App\Controller;
use PDO;
use App\Core\{View,Request,Response};
use App\Model\UserRepository;
use App\Model\UserInscriptionValidate;

/**
 * Contrôleur gérant l'inscription d'élèves
 */
final class StudentregisterController {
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
     * La page en cas d'action à l'intérieur, vérifie la conformité (taille du mot de passe, validié de l'adresse mail...) des valeurs entrée et si l'adresse mail n'est pas déjà prise, créé et connecte l'utilisateur.
     *
     * @param Request $request Permet d'utiliser les superglobales stockées à l'intérieur
     * @return Response la réponse de la page affichant le corps html et d'éventuelles variables nécessaires pour faire fonctionner la page
     */
    public function studentregisterAction(Request $request): Response
    {
        $errors = [];

        if (!empty($request->post)) {
            $name = $request->post('name') ?? '';
            $surname = $request->post('surname') ?? '';
            $username = $request->post('username') ?? '';
            $email =filter_var(trim($request->post('email') ?? ''),FILTER_VALIDATE_EMAIL);
            $password = $request->post('password') ?? '';
            $confirmation = $request->post('confirmation') ?? '';

            $userValidate = new UserInscriptionValidate($name, $surname,$username,$email,$password,$confirmation);

            $emailError = $userValidate->checkEmailValidity();
            $passwordError = $userValidate->checkPasswordLength();
            $confirmationError = $userValidate->passwordConfirmation();
            $usernameError = $userValidate->checkUsernameValidity();
            $nameError = $userValidate->checkNameValidity();

            if (!empty($emailError)) $errors[] = $emailError;
            if (!empty($passwordError)) $errors[] = $passwordError;
            if (!empty($confirmationError)) $errors[] = $confirmationError;
            if (!empty($nameError)) $errors[] = $nameError;
            if (!empty($usernameError)) $errors[] = $usernameError;


            if (empty($errors)) {
                if ($this->repository->emailExists($email)) {
                    $errors[] = 'Un compte existe déjà avec cet email.';
                }
                else if ($this->repository->usernameExists($username)) {
                    $errors[] = 'Un compte existe déjà avec ce nom d\'utilisateur.';
                }
                else{
                    $user = $this->repository->createUser($name,$surname,$username,$email, $password);
                    $request->setSession('id', $user->id);
                    $request->setSession('email', $user->email);
                    $request->setSession('name', $user->name);
                    $request->setSession('user', ['id' => $user->id, 'email' => $user->email, 'username' => $user->username]);
                    return Response::redirect('/');
                }
            }
        }
        return $this->view->render('Studentregister', array( 'errors' => $errors, 'formData' => $request->post));
    }

    /**
     * La page sans aucune action, demande seulement l'affichage de la page.
     *
     * @return Response La réponse envoyée par la page pour afficher le corps html correspondant
     */
    public function studentregisterForm(): Response {
        return $this->view->render('Studentregister', array( 'errors' => [], 'formData' => []));
    }
}
