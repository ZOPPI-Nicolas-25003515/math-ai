<?php

namespace App\Controller;
use App\Core\{View,Request,Response};
use App\Model\UserRepository;

class LoginadministratorController
{
    private View $view;
    public function __construct(private readonly UserRepository $repository, View $view) {
        $this->view = $view;
    }
    public function loginadministratorAction(Request $request): Response
    {
        $email = $request->post('email');
        $password = $request->post('password');
        $user = $this->repository->findAdministrator($email);
        if ($user !== null && $user->verifyPassword($password)) {
            $this->repository->updateLogin($email);
            $request->setSession('user', ['id' => $user->id, 'email' => $user->mail, 'role' => 'teacher']);
            return Response::redirect('/');
        }
        return $this->view->render('Loginadministrator', ['errors' => ['Nom d\'utilisateur ou mot de passe incorrect.'], 'email' => $email]);
    }
    public function loginadministratorForm(): Response {
        return $this->view->render('Loginadministrator', array('errors' => [], 'formData' => []));
    }

}