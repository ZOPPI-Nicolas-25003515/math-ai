<?php
namespace App\Tags;

/**
 * Représente un texte associé à une entrée ou un formulaire
 */
final class Label extends Component
{
    /**
     * @param string $for l'élément sur lequel le label est associé
     * @param string $id l'identifiant du label
     * @param array $label le contenu du label
     * @param string $optional le contenu optionnel dans la balise (par exemple pour mettre une classe)
     */
    public function __construct(
        private readonly string $for,
        private readonly string $id,
        private readonly array $label,
        private readonly string $optional = ''
    ) {
    }

    /**
     * @return string Affiche le label
     */
    public function render(): string
    {
        $for = $this->for;
        $id = $this->id;
        $label = $this->renderAll($this->label);
        $optional = $this->optional;

        return
            <<<HTML
                <label id="{$id}" for="{$for}" {$optional}>{$label}</label>
            HTML;
    }
}