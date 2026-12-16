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

final class Alert implements DesignComponent
{
    use IsDesignComponent;

    public const string INFO = 'info';

    public const string SUCCESS = 'success';

    public const string WARNING = 'warning';

    public const string DANGER = 'danger';

    /** @var list<string> */
    private const array VARIANTS = [
        self::INFO,
        self::SUCCESS,
        self::WARNING,
        self::DANGER,
    ];

    private string $variant = self::INFO;

    private string|DesignComponent|BackendComponent|null $title = null;

    private string|DesignComponent|BackendComponent|null $body = null;

    private bool $live = false;

    public function variant(string $variant): static
    {
        if (! in_array($variant, self::VARIANTS, true)) {
            throw new InvalidArgumentException("Unknown alert variant [{$variant}].");
        }

        $this->variant = $variant;

        return $this;
    }

    public function title(string|DesignComponent|BackendComponent $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function body(string|DesignComponent|BackendComponent $body): static
    {
        $this->body = $body;

        return $this;
    }

    /**
     * Announce the alert when it appears.
     *
     * Off by default: a static alert on a page should not be read out on
     * load. When on, failures interrupt (role=alert) and the rest wait for
     * a pause (role=status).
     */
    public function live(bool $live = true): static
    {
        $this->live = $live;

        return $this;
    }

    protected function build(): MainBackendComponent
    {
        $title = $this->title === null ? null : $this->unwrap($this->title);
        $body = $this->body === null ? null : $this->unwrap($this->body);

        $contents = [];

        if ($title !== null) {
            $contents[] = $title instanceof BackendComponent
                ? $title
                : $this->makeComponent(ComponentEnum::BOLD)
                    ->setThemeManager($this->design->themeManager)
                    ->setContent($title)
                    ->setTheme('alert', 'title')
                    ->setTheme('weight', 'bold');
        }

        if ($body !== null) {
            $contents[] = $body instanceof BackendComponent
                ? $body
                : $this->makeComponent(ComponentEnum::PARAGRAPH)
                    ->setThemeManager($this->design->themeManager)
                    ->setContent($body)
                    ->setTheme('alert', 'body');
        }

        $attributes = [];

        if ($this->live) {
            $attributes['role'] = in_array($this->variant, [self::WARNING, self::DANGER], true) ? 'alert' : 'status';
        }

        return $this->makeComponent(ComponentEnum::DIV)
            ->setThemeManager($this->design->themeManager)
            ->setContents($contents)
            ->setTheme('alert', ThemeVariants::make()->look($this->variant)->all())
            ->setTheme('radius', 'sm')
            ->setAttributes([...$attributes, ...$this->attributes]);
    }
}
