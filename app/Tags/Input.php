<?php
namespace App\Tags;

/**
 * Représente un champ d'écriture pour entrer des informations
 */
final class Input extends Component
{
    /**
     * @param string $type le type de l'entrée (email,password...)
     * @param string $id l'identiant de l'entrée
     * @param string $name le nom de l'entrée
     * @param string $optional le contenu optionnel dans la balise (par exemple pour mettre une classe)
     */
    public function __construct(
        private readonly string $type,
        private readonly string $id,
        private readonly string $name,
        private readonly string $optional = ''
    ) {
    }

    /**
     * @return string Affiche la zone d'entrée
     */
    public function render(): string
    {
        $name = $this->e($this->name);
        $id = $this->id;
        $type = $this->e($this->type);
        $optional = $this->optional;

        return
            <<<HTML
                <input type="{$type}" id="{$id}" name="{$name}" {$optional} required>
            HTML;
    }
}