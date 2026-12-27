<?php
namespace App\Tags;

/**
 *Contient des liens hypertextes vers des pages externes ou pages du site
*/
final class Hypertext extends Component
{
    /**
     * @param string $href le lien de l'hypertexte
     * @param array $content le contenu affiché de l'hypertexte
     * @param string $optional le contenu optionnel dans la balise (par exemple pour mettre une classe)
     */
    public function __construct(
        private readonly string $href,
        private readonly array $content,
        private readonly string $optional = ''
    ) {
    }

    /**
     * @return string Affiche le lien hypertexte
     */
    public function render(): string
    {
        $href = $this->e($this->href);
        $par = $this->renderAll($this->content);
        $optional = $this->optional;

        return
            <<<HTML
                <a href="{$href}" {$optional}>{$par}</a>
            HTML
            ;
    }
}