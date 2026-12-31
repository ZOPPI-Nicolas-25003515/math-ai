<?php

use App\Core\{View,
    Env,
    Database,
    Router,
    Request};
use App\Controller\{HomeController,
    LoginController,
    LogoutController,
    RegisterController,
    ForgottenpasswordController,
    ResetpasswordController,
    SettingsController,
    ContactController,
    MentionsController,
    SitemapController,
    AiassistantController,
    ProfileresetpasswordController,
    TeacherregisterController,
    StudentregisterController,
};


$root = __DIR__ . '/..';
require_once $root . '/vendor/autoload.php'; //AutoLoader de composer
require_once $root . '/app/Core/AutoLoader.php';

$env_path = $root. '/.env';
Env::load($env_path);
session_start();

$pdo = Database::connect();

$view = new View($root . '/views', ['loggedUser' => $_SESSION['user'] ?? null]);

$craft = [
    HomeController::class     => fn() => new HomeController($view),
    LoginController::class      => fn() => new LoginController($pdo, $view),
    LogoutController::class      => fn() => new LogoutController(),
    RegisterController::class => fn() => new RegisterController($view),
    StudentregisterController::class => fn() => new StudentregisterController($pdo,$view),
    TeacherregisterController::class => fn() => new TeacherregisterController($pdo,$view),
    ForgottenpasswordController::class => fn() => new ForgottenpasswordController($pdo,$view),
    ResetPasswordController::class => fn() => new ResetpasswordController($pdo,$view),
    SettingsController::class => fn() => new SettingsController($pdo, $view),
    ContactController::class => fn() => new ContactController($view),
    MentionsController::class => fn() => new MentionsController($view),
    SitemapController::class => fn() => new SitemapController($view),
    AiassistantController::class => fn() => new AiassistantController($view),
    ProfileresetpasswordController::class => fn() => new ProfileresetpasswordController($pdo)
];

$router = new Router(require $root . '/app/Core/config/routes.php', $view, $craft);

$router->dispatch(Request::fromGlobals())->send();

