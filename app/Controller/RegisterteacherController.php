<?php

namespace App\Controller;
use App\Core\{View,Request,Response};
use App\Model\UserRepository;
use App\Model\UserValidate;

final class RegisterteacherController
{
    private View $view;
    public function __construct(private readonly UserRepository $repository,View $view) {
        $this->view = $view;
    }

    public function registerteacherAction(Request $request): Response
    {
        $errors = [];
        $success = false;

        if (!empty($request->post)) {
            $email =filter_var(trim($request->post('email') ?? ''),FILTER_VALIDATE_EMAIL);
            $password = $request->post('password') ?? '';
            $confirmation = $request->post('confirmation') ?? '';
            $teachername = $request->post('name') ?? '';
            $surname = $request->post('surname') ?? '';
            $highschoolid =$request->post('high_school') ?? '';
            //$s_name = trim($_POST['name'] ?? ''); Nous ajouterons en effet un nom et prénom plus tard.

            $userValidate = new UserValidate($email,$password,$confirmation);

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
                    $user = $this->repository->createUser($teachername, $surname, $email, $password, );
                    $teacher = $this->repository->createTeacher($user->id, $highschoolid);
                    $request->setSession('id', $user->id);
                    $request->setSession('email', $user->mail);
                    $request->setSession('role', 'teacher');
                    $request->setSession('user', ['id' => $user->id, 'email' => $user->mail, 'role' => 'teacher']);
                    return Response::redirect('/');
                }
            }
        }
        return $this->view->render('Registerteacher', array( 'errors' => $errors, 'formData' => $request->post));
    }
    public function registerteacherForm(): Response {
        return $this->view->render('Registerteacher', array( 'errors' => [], 'formData' => []));
    }
}
