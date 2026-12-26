<?php
namespace App\Tags;

/**
 * Contient des conteneurs de balises (ex : li,ul div...)
 */
final class Container extends Component
{
    /**
     * @param string $type le nom du conteneur
     * @param array $content le contenu à l'intérieur du conteneur
     * @param string $optional le contenu optionnel dans la balise (par exemple pour mettre une classe)
     */
    public function __construct(
        private readonly string $type,private readonly array $content,private readonly string $optional = '') {
    }

    /**
     * @return string Affiche le conteneur
     */
    public function render(): string
    {
        $type = $this->e($this->type);
        $optional = $this->optional;
        $par = $this->renderAll($this->content);

        return
            <<<HTML
            <{$type} {$optional}>
                {$par}
            </{$type}>
            HTML;
    }
}