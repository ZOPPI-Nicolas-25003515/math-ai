<?php
namespace App\Core;

/**
 * Redirections vers les pages du projet
 */
final class Response {

    /**
     * @var int le numéro du statut (par exemple 200 pour une redirection normale ou 404 si la page n'existe pas)
     */
private int $status;

    /**
     * @var string le corps HTML de la page vers lequel nous serons redirigés
     */
private string $body;

    /**
     * @var array header() contient tous les header que nous voulons envoyer dans la réponse, en majorité seulement pour les redirections
     */
private array $header = [];

    /**
     * @param int $status
     * @param string $body
     * @param array $header
     */
public function __construct(int $status, string $body,array $header = []) {
    $this->status = $status;
    $this->body = $body;
    $this->header = $header;
}

    /**
     * Créé une redirection avec le statut 302 et sans aucun corps vers la page correspondante.
     *
     * @param string $path le chemin de la page vers laquelle nous sommes redirigés
     * @return Response la construction de la réponse correspondante
     */
public static function redirect(string $path): Response {
    return new Response(302,'',['Location' => $path]);
}

    /**
     * Envoie la redirection : la totalité des header dans le tableau, le statut et le corps html
     *
     * @return void
     */
public function send(): void
{
    http_response_code($this->status);
    foreach ($this->header as $name => $value) {
        header("$name: $value");
    }
    echo $this->body;
}
}
