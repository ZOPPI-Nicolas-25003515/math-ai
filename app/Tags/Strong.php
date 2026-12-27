<?php
namespace App\Tags;

/**
 * Met le contenu en gras
 */
final class Strong extends Component
{
    /**
     * @param array $content
     * @param string $optional
     */
    public function __construct(
        private readonly array $content,
        private readonly string $optional = ''
    ) {
    }

    /**
     * @return string Affiche le contenu en gras
     */
    public function render(): string
    {

        $par = $this->renderAll($this->content);
        $optional = $this->optional;

        return
            <<<HTML
                <strong {$optional}>{$par}</strong>
            HTML
            ;
    }
}