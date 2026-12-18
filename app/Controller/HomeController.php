<?php
namespace App\Controller;
use App\Core\{Request, View, Response};

final class HomeController{
    private View $view;

    public function __construct(View $view){
        $this->view = $view;
    }
    public function homeForm(Request $request): Response
    {
        return $this->view->render('Home',['users' => [$request->session('user')]]);
    }
}
