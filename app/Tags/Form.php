<?php
namespace App\Tags;
use App\View\Input;

/**
 * Affiche en forme de balise PHP des formulaires contenant eux-même d'autres composants
 */
final class Form extends Component
{
    /**
     * @param string $action Vers ou renvoie le formulaire après l'avoir renvoyé
     * @param string $method la méthode d'envoi (get,post...)
     * @param array $content le contenu dans le formulaire
     * @param string $optional le contenu optionnel dans la balise (par exemple pour mettre une classe)
     */
    public function __construct(
        private readonly string $action,
        private readonly string $method = 'post',
        private readonly array $content = [],
        private readonly string $optional = ''
    ) {
    }

    /**
     * @return string Affiche le formulaire
     */
    public function render(): string
    {
        $action = $this->e($this->action);
        $method = $this->e($this->method);
        $optional = $this->optional;

        $par = $this->renderAll($this->content);
        return
            <<<HTML
                <form action="{$action}" method="{$method}" {$optional}>
                    {$par}
                </form>
            HTML
            ;
    }
}