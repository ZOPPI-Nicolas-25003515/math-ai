<?php

namespace App\Controller;
use App\Core\{View,Request,Response};
use App\Model\UserRepository;

class LoginstudentController
{
    private View $view;
    public function __construct(private readonly UserRepository $repository, View $view) {
        $this->view = $view;
    }
    public function loginstudentAction(Request $request): Response
    {
        $name = $request->post('name');
        $password = $request->post('password');
        $user = $this->repository->findStudent($name);
        if ($user !== null && $user->verifyPassword($password)) {
            $this->repository->updateLoginStudent($name);
            $request->setSession('user', ['id' => $user->id, 'email' => $user->mail, 'role' => 'student']);
            return Response::redirect('/');
        }
        return $this->view->render('Loginstudent', ['errors' => ['Nom d\'utilisateur ou mot de passe incorrect.'], 'name' => $name]);
    }
    public function loginstudentForm(): Response {
        return $this->view->render('Loginstudent', array('errors' => [], 'formData' => []));
    }

}