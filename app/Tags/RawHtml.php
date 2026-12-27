<?php
namespace App\Tags;

/**
 * Affiche du html non envoyé vers htmlspecialchars()
 */
final class RawHtml extends Component
{
    public function __construct(private readonly string $html)
    {
    }

    /**
     * @return string Affiche le html
     */
    public function render(): string
    {
        return $this->html;
    }
}