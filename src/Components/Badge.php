<?php

declare(strict_types=1);

namespace Juaniquillo\BackendDesignSystem\Components;

use InvalidArgumentException;
use Juaniquillo\BackendComponents\Enums\ComponentEnum;
use Juaniquillo\BackendComponents\MainBackendComponent;
use Juaniquillo\BackendDesignSystem\Concerns\IsDesignComponent;
use Juaniquillo\BackendDesignSystem\Contracts\DesignComponent;
use Juaniquillo\BackendDesignSystem\Theme\ThemeVariants;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;

final class Badge implements DesignComponent
{
    use IsDesignComponent;

    public const string DEFAULT = 'default';

    public const string SUCCESS = 'success';

    public const string INFO = 'info';

    public const string WARNING = 'warning';

    public const string DANGER = 'danger';

    /** @var list<string> */
    private const array VARIANTS = [
        self::DEFAULT,
        self::SUCCESS,
        self::INFO,
        self::WARNING,
        self::DANGER,
    ];

    private string|DesignComponent|BackendComponent $label = '';

    private string $variant = self::DEFAULT;

    public function label(string|DesignComponent|BackendComponent $label): static
    {
        $this->label = $label;

        return $this;
    }

    public function variant(string $variant): static
    {
        if (! in_array($variant, self::VARIANTS, true)) {
            throw new InvalidArgumentException("Unknown badge variant [{$variant}].");
        }

        $this->variant = $variant;

        return $this;
    }

    protected function build(): MainBackendComponent
    {
        $badge = $this->makeComponent(ComponentEnum::SPAN)
            ->setThemeManager($this->design->themeManager)
            ->setContent($this->unwrap($this->label))
            ->setTheme('badge', ThemeVariants::make()->look($this->variant)->all())
            ->setTheme('radius', 'sm')
            ->setTheme('weight', 'medium');

        if ($this->variant === self::DEFAULT) {
            $badge->setTheme('surface', 'muted')->setTheme('ink', 'on-surface');
        }

        return $badge->setAttributes($this->attributes);
    }
}
