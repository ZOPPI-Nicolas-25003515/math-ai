<?php

/*
 * Contient toutes les variables de tableaux spéciales du sites (get,post,server,session...), les contrôleurs les récupèrent ici
 */

namespace App\Core;

/**
 * Classe permettant d'utiliser les variables globales ou leur(s) clés sans y passer directement dans les contrôleurs ou dans l'index
 */
final class Request {
    /**
     * @var string contient la variable 'REQUEST_METHOD' de $_SERVER
     */
    public string $method;

    /**
     * @var string contient la variable'REQUEST_URI' de $_SERVER
     */
    public string $path;

    /**
     * @var array contient la variable superglobale $_GET
     */
    public array $get;

    /**
     * @var array contient la variable superglobale $_POST
     */
    public array $post;

    /**
     * @var array contient la variable superglobale $SESSION
     */
    public array $session;

    public function __construct(string $method, string $path,array $get, array $post, array $session) {
        $this->method = $method;
        $this->path = $path;
        $this->get = $get;
        $this->post = $post;
        $this->session = $session;
    }

    /**
     * Fabrique une Requête à partir directement des variables superglobales, leur seul appel direct (hors sécurité) dans tout le code
     *
     * @return self C'est dans cette méthode que les requêtes sont fabriquées
     */
    public static function fromGlobals(): self {
        return new Request($_SERVER['REQUEST_METHOD'],rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/') ?: '/',$_GET,$_POST,$_SESSION);
    }

    /**
     * @param string $key le nom de la clé dans la variable $post
     * @param mixed|null $default valeur par défaut si rien n'a été trouvé
     * @return mixed valeur contenue dans l'identifiant de $post
     */
    public function post(string $key, $default = null): mixed {
        return $this->post[$key] ?? $default;
    }

    /**
     * @param string $key le nom de la clé dans la variable $get
     * @param mixed|null $default valeur par défaut si rien n'a été trouvé
     * @return mixed valeur contenue dans l'identifiant de $get
     */
    public function get(string $key, $default = null): mixed {
        return $this->get[$key] ?? $default;
    }

    /**
     * @param string $key le nom de la clé dans la variable $session
     * @param mixed|null $default valeur par défaut si rien n'a été trouvé
     * @return mixed valeur contenue dans l'identifiant de $session
     */
    public function session(string $key, $default = null): mixed {
        return $this->session[$key] ?? $default;
    }

    /**
     * Ajoute l'identifiant et sa valeur dans la variable $session et dans la variable superglobale $_SESSION (par sécurité)
     *
     * @param string $key le nom de l'identifiant
     * @param mixed|null $values la valeur qui sera mise dans l'identifiant
     * @return void
     */
    public function setSession(string $key, $values = null): void {
        $this->session[$key] = $values;
        $_SESSION[$key] = $values;
    }

}