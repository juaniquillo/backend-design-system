<?php

declare(strict_types=1);

namespace Juaniquillo\BackendDesignSystem\Components;

use Juaniquillo\BackendComponents\Enums\ComponentEnum;
use Juaniquillo\BackendComponents\MainBackendComponent;
use Juaniquillo\BackendDesignSystem\Concerns\IsDesignComponent;
use Juaniquillo\BackendDesignSystem\Contracts\DesignComponent;
use Juaniquillo\BackendDesignSystem\Theme\Look;
use Juaniquillo\BackendDesignSystem\Theme\Size;
use Juaniquillo\BackendDesignSystem\Theme\State;
use Juaniquillo\BackendDesignSystem\Theme\ThemeVariants;

final class Textarea implements DesignComponent
{
    use IsDesignComponent;

    private string $name = '';

    private ?int $rows = null;

    private ?string $value = null;

    private ?string $placeholder = null;

    private bool $disabled = false;

    private bool $required = false;

    public function name(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function rows(int $rows): static
    {
        $this->rows = $rows;

        return $this;
    }

    public function value(?string $value): static
    {
        $this->value = $value;

        return $this;
    }

    public function placeholder(?string $placeholder): static
    {
        $this->placeholder = $placeholder;

        return $this;
    }

    public function disabled(bool $disabled = true): static
    {
        $this->disabled = $disabled;

        return $this;
    }

    public function required(bool $required = true): static
    {
        $this->required = $required;

        return $this;
    }

    protected function build(): MainBackendComponent
    {
        $variants = ThemeVariants::make()
            ->look(Look::Default)
            ->state($this->disabled ? State::Disabled : null);

        $textarea = $this->makeComponent(ComponentEnum::TEXTAREA)
            ->setThemeManager($this->design->themeManager)
            ->setTheme('textarea', $variants->all())
            ->setTheme('surface', 'raised')
            ->setTheme('line', 'strong')
            ->setTheme('ink', 'on-surface')
            ->setTheme('radius', 'sm')
            ->setTheme('control', Size::Md->value)
            ->setTheme('focus', 'default');

        if ($this->name !== '') {
            $textarea->setAttribute('name', $this->name);
        }

        if ($this->rows !== null) {
            $textarea->setAttribute('rows', (string) $this->rows);
        }

        if ($this->placeholder !== null) {
            $textarea->setAttribute('placeholder', $this->placeholder);
        }

        if ($this->value !== null) {
            $textarea->setContent($this->value);
        }

        if ($this->disabled) {
            $textarea->setAttribute('disabled', 'disabled');
        }

        if ($this->required) {
            $textarea->setAttribute('required', 'required');
        }

        return $textarea->setAttributes($this->attributes);
    }
}
