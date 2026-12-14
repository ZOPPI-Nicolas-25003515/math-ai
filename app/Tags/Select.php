<?php
namespace App\Tags;

final class Select extends Component
{
    /**
     * @param array<string,string> $options valeur => libellé
     */
    public function __construct(
        private readonly string $name,
        private readonly array $options,
        private readonly string $selected = '',
        private readonly string $optional = '',
    ) {
    }

    public function render(): string
    {
        $name = $this->e($this->name);
        $optional = $this->optional;

        $items = '';
        foreach ($this->options as $value => $label) {
            $v = $this->e((string) $value);
            $l = $this->e((string) $label);
            $sel = ((string) $value === $this->selected) ? ' selected' : '';
            $items .= "<option value=\"{$v}\"{$sel}>{$l}</option>";
        }

        return
            <<<HTML
                <select name="{$name}" id="{$name}" {$optional}>{$items}</select>
            HTML;
    }
}