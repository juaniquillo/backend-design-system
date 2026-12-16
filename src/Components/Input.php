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

final class Input implements DesignComponent
{
    use IsDesignComponent;

    private string $type = 'text';

    private string $name = '';

    private ?string $value = null;

    private ?string $placeholder = null;

    private bool $disabled = false;

    private bool $required = false;

    public function type(string $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function name(string $name): static
    {
        $this->name = $name;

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
        // One input element, and the type as an attribute. The package has
        // dedicated enums for a few types, but they all render the same
        // <input> template, so naming them here would only mean a mapping
        // that silently degrades for every type left out of it. Handing the
        // type to the element keeps date, time, color, range and the rest
        // working without a code change.
        // Same rule as the button: the look is one variant, the state is
        // another, and both are complete on their own.
        $variants = ThemeVariants::make()
            ->look(Look::Default)
            ->state($this->disabled ? State::Disabled : null);

        $input = $this->makeComponent(ComponentEnum::TEXT_INPUT)
            ->setThemeManager($this->design->themeManager)
            ->setTheme('input', $variants->all())
            ->setTheme('surface', 'raised')
            ->setTheme('line', 'strong')
            ->setTheme('ink', 'on-surface')
            ->setTheme('radius', 'sm')
            ->setTheme('control', Size::Md->value)
            ->setTheme('focus', 'default')
            ->setAttribute('type', $this->type);

        if ($this->name !== '') {
            $input->setAttribute('name', $this->name);
        }

        if ($this->value !== null) {
            $input->setAttribute('value', $this->value);
        }

        if ($this->placeholder !== null) {
            $input->setAttribute('placeholder', $this->placeholder);
        }

        if ($this->disabled) {
            $input->setAttribute('disabled', 'disabled');
        }

        if ($this->required) {
            $input->setAttribute('required', 'required');
        }

        return $input->setAttributes($this->attributes);
    }
}
