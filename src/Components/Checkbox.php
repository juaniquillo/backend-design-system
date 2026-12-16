<?php

declare(strict_types=1);

namespace Juaniquillo\BackendDesignSystem\Components;

use Juaniquillo\BackendComponents\Enums\ComponentEnum;
use Juaniquillo\BackendComponents\MainBackendComponent;
use Juaniquillo\BackendDesignSystem\Concerns\IsDesignComponent;
use Juaniquillo\BackendDesignSystem\Contracts\DesignComponent;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;

final class Checkbox implements DesignComponent
{
    use IsDesignComponent;

    private string $name = '';

    private ?string $value = null;

    private string|DesignComponent|BackendComponent|null $label = null;

    private bool $checked = false;

    private bool $disabled = false;

    private bool $required = false;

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

    public function label(string|DesignComponent|BackendComponent|null $label): static
    {
        $this->label = $label;

        return $this;
    }

    public function checked(bool $checked = true): static
    {
        $this->checked = $checked;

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
        // The label wraps the control, so the association needs no id and
        // the click target includes the text.
        $box = $this->makeComponent(ComponentEnum::CHECKBOX_INPUT)
            ->setThemeManager($this->design->themeManager)
            ->setTheme('checkbox', 'box')
            ->setTheme('accent', 'default')
            ->setTheme('focus', 'default');

        if ($this->name !== '') {
            $box->setAttribute('name', $this->name);
        }

        if ($this->value !== null) {
            $box->setAttribute('value', $this->value);
        }

        if ($this->checked) {
            $box->setAttribute('checked', 'checked');
        }

        if ($this->disabled) {
            $box->setAttribute('disabled', 'disabled');
        }

        if ($this->required) {
            $box->setAttribute('required', 'required');
        }

        $label = $this->makeComponent(ComponentEnum::LABEL)
            ->setThemeManager($this->design->themeManager)
            ->setTheme('checkbox', 'container')
            ->setContents([
                $box,
                $this->makeComponent(ComponentEnum::SPAN)
                    ->setThemeManager($this->design->themeManager)
                    ->setTheme('checkbox', 'label')
                    ->setContent($this->label !== null ? $this->unwrap($this->label) : ''),
            ]);

        return $label->setAttributes($this->attributes);
    }
}
