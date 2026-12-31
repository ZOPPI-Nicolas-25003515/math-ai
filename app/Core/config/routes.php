<?php

/**
 * Contient l'entièreté des pages du site, la méthode d'envoi (GET/POST) et la méthode su contrôleur correspondant à cette dernière
 */

use App\Controller\{HomeController,
    LoginController,
    RegisterController,
    ForgottenpasswordController,
    ResetpasswordController,
    ContactController,
    MentionsController,
    SitemapController,
    AiassistantController,
    SettingsController,
    ProfileresetpasswordController,
    LogoutController,
    TeacherregisterController,
    StudentregisterController};

return [
    ['GET', '/', [HomeController::class, 'homeForm']],
    ['GET', '/home', [HomeController::class, 'homeForm']],
    ['GET', '/login', [LoginController::class, 'loginForm']],
    ['POST', '/login', [LoginController::class, 'loginAction']],
    ['GET', '/register', [RegisterController::class, 'registerForm']],
    ['POST', '/register', [RegisterController::class, 'registerAction']],
    ['GET', '/studentregister', [StudentregisterController::class, 'studentregisterForm']],
    ['POST', '/studentregister', [StudentregisterController::class, 'studentregisterAction']],
    ['GET', '/teacherregister', [TeacherregisterController::class, 'teacherregisterForm']],
    ['POST', '/teacherregister', [TeacherregisterController::class, 'teacherregisterAction']],
    ['GET', '/logout', [LogoutController::class, 'logoutAction']],
    ['GET', '/forgottenpassword', [ForgottenpasswordController::class, 'forgottenpasswordForm']],
    ['POST', '/forgottenpassword', [ForgottenpasswordController::class, 'forgottenpasswordAction']],
    ['GET', '/resetpassword', [ResetpasswordController::class, 'resetpasswordForm']],
    ['POST', '/resetpassword', [ResetpasswordController::class, 'resetpasswordAction']],
    ['GET', '/sitemap', [SitemapController::class, 'sitemapForm']],
    ['GET', '/contact', [ContactController::class, 'contactForm']],
    ['GET', '/mentions', [MentionsController::class, 'mentionsForm']],
    ['GET', '/aiassistant', [AiassistantController::class, 'aiassistantForm']],
    ['POST', '/aiassistant', [AiassistantController::class, 'aiassistantAction']],
    ['GET', '/settings', [SettingsController::class, 'settingsForm']],
    ['POST', '/settings', [SettingsController::class, 'deleteAction']],
    ['GET', '/profileresetpassword', [ProfileresetpasswordController::class, 'profileresetpasswordAction']],
];
