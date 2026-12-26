<?php
namespace App\Tags;

/**
 * Permet de créer des liens externes vers des documents de grand nombre de format (par exemple une fiche de style css)
 */
final class Link extends Component
{

    /**
     * @param string $rel le nom du lien
     * @param string $href le chemin/lien du document
     * @param string $optional le contenu optionnel dans la balise (par exemple pour mettre une classe)
     */
    public function __construct(
        private readonly string $rel,
        private readonly string $href,
        private readonly string $optional = ''
    )
    {}

    /**
     * @return string Affiche le lien
     */
    public function render(): string
    {
        $href = $this->e($this->href);
        $rel = $this->e($this->rel);
        $optional = $this->optional;
        return
            <<<HTML
                <link rel="{$rel}" href= "{$href}" {$optional}>
            HTML;



    }
}
