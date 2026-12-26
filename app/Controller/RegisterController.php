<?php
namespace App\Controller;
use App\Core\{View,Request,Response};
use App\Model\UserRepository;
use App\Model\UserInscriptionValidate;

/**
 * Contrôleur gérant l'inscription utilisateur
 */
final class RegisterController {
    private View $view;

    /**
     * @param UserRepository $repository L'objet permettant des requêtes dans la base de données
     * @param View $view La vue de la page
     */
    public function __construct(private readonly UserRepository $repository,View $view) {
        $this->view = $view;
    }

    /**
     * La page en cas d'action à l'intérieur, vérifie la conformité (taille du mot de passe, validié de l'adresse mail...) des valeurs entrée et si l'adresse mail n'est pas déjà prise, créé et connecte l'utilisateur.
     *
     * @param Request $request Permet d'utiliser les superglobales stockées à l'intérieur
     * @return Response la réponse de la page affichant le corps html et d'éventuelles variables nécessaires pour faire fonctionner la page
     */
    public function registerAction(Request $request): Response
    {
        $errors = [];

        if (!empty($request->post)) {
            $email =filter_var(trim($request->post('email') ?? ''),FILTER_VALIDATE_EMAIL);
            $password = $request->post('password') ?? '';
            $confirmation = $request->post('confirmation') ?? '';

            $userValidate = new UserInscriptionValidate($email,$password,$confirmation);

            $emailError = $userValidate->checkEmailValidity();
            $passwordError = $userValidate->checkPasswordLength();
            $confirmationError = $userValidate->passwordConfirmation();

            if (!empty($emailError)) $errors[] = $emailError;
            if (!empty($passwordError)) $errors[] = $passwordError;
            if (!empty($confirmationError)) $errors[] = $confirmationError;


            if (empty($errors)) {
                if ($this->repository->emailExists($email)) {
                    $errors[] = 'Un compte existe déjà avec cet email.';
                }else{
                    $user = $this->repository->createUser($email, $password);
                    $request->setSession('id', $user->id);
                    $request->setSession('email', $user->email);
                    $request->setSession('user', ['id' => $user->id, 'email' => $user->email]);
                    return Response::redirect('/');
                }
            }
        }
        return $this->view->render('Register', array( 'errors' => $errors, 'formData' => $request->post));
    }

    /**
     * La page sans aucune action, demande seulement l'affichage de la page.
     *
     * @return Response La réponse envoyée par la page pour afficher le corps html correspondant
     */
    public function registerForm(): Response {
        return $this->view->render('Register', array( 'errors' => [], 'formData' => []));
    }
}
