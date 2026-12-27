<?php
namespace App\Tags;

/**
 * Affiche en forme de balise PHP des messages d'alerte sur le site (ex : Quand un mot de passe est incorrect)
 */
final class Alert extends Component
{
    /**
     * @param array $alerts chaque alerte de la page est contenue dans cette liste
     * @param string $optional le contenu optionnel dans la balise (par exemple pour mettre une classe)
     */
    public function __construct(
        private readonly array $alerts,
        private readonly string $optional = ''
    ) {
    }

    /**
     * @return string Affiche l'alerte
     */
    public function render(): string
    {
        $optional = $this->optional;
        $par = '';
        foreach ($this->alerts as $alert) {
            $par .= '<p '. $optional . '>' . $alert . '</p>';
        }

        return <<<HTML
                {$par}
            HTML;
    }
}