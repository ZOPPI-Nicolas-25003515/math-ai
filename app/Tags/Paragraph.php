<?php
namespace App\Tags;

/**
 * Créé un paragraphe contenant du texte
 */
final class Paragraph extends Component
{
    /**
     * @param array $children le contenu du paragraphe
     * @param string $optional le contenu optionnel dans la balise (par exemple pour mettre une classe)
     */
    public function __construct(
        private readonly array  $children,
        private readonly string $optional = '') {
    }

    /**
     * @return string Affiche le paragraphe
     */
    public function render(): string
    {
        $optional = $this->optional;
        $par = $this->renderAll($this->children);

        return
            <<<HTML
            <p {$optional}>
                {$par}
            </p>
            HTML;
    }
}