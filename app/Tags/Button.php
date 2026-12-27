<?php
namespace App\Tags;

/**
 * Affiche en forme de balise PHP des boutons
 */
final class Button extends Component
{
    /**
     * @param string $type le type du bouton (get/post...)
     * @param string $optional le contenu optionnel dans la balise (par exemple pour mettre une classe)
     * @param array $par ce qui est affiché sur le bouton
     */
    public function __construct(
        private readonly string $type,
        private readonly string $optional = '',
        private readonly array $par = [],
    ) {
    }

    /**
     * @return string Affiche le bouton
     */
    public function render(): string
    {
        $optional = $this->optional;
        $type = $this->e($this->type);
        $par = $this->renderAll($this->par);

        return
            <<<HTML
                <button type="{$type}" {$optional}>{$par}</button>
            HTML;
    }
}