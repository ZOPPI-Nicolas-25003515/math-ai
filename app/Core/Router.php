<?php
namespace App\Core;

/**
 * Demande le contrôleur correspondant à la requête
 */
final class Router {

    /**
     * @var array contient toutes les pages du site : la méthode (get/post), son chemin et son contrôleur correspondant
     */
    public array $routes;

    /**
     * @var array tableau contenant la totalité des contrôleurs du projet qui servira à les appeler
     */
    public array $craft;

    /**
     * @var View permet l'affichage du html de la page correspondante
     */
    public View $view;

    /**
     * @param array $routes
     * @param View $view
     * @param array $craft
     */
    public function __construct(array $routes, View $view,array $craft = []) {
        $this->routes = $routes;
        $this->view = $view;
        $this->craft = $craft;
    }

    /**
     * Identifie la requête et cherche le contrôleur correspondant à cette dernière, si aucune ne correspond, une réponse de type 404 sera envoyée.
     *
     * @param Request $request la requête demandée
     * @return Response la réponse du contrôleur correspondante à la requête
     */
    public function dispatch(Request $request): Response
    {
        foreach ($this->routes as [$routeMethod, $routePath, [$class, $action]]) {
            if ($routeMethod === $request->method && $request->path === $routePath) {
                $controller = ($this->craft[$class])();
                return $controller->$action($request);
            }
        }
        return $this->view->render('404', ['path' => $request->path], 404);
    }
}