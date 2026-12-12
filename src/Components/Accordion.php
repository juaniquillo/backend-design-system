<?php

declare(strict_types=1);

namespace Juaniquillo\BackendDesignSystem\Components;

use Juaniquillo\BackendComponents\Enums\ComponentEnum;
use Juaniquillo\BackendComponents\MainBackendComponent;
use Juaniquillo\BackendDesignSystem\Concerns\IsDesignComponent;
use Juaniquillo\BackendDesignSystem\Contracts\DesignComponent;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;

final class Accordion implements DesignComponent
{
    use IsDesignComponent;

    private string|DesignComponent|BackendComponent $summary = '';

    private string|DesignComponent|BackendComponent|null $content = null;

    private bool $open = false;

    public function summary(string|DesignComponent|BackendComponent $summary): static
    {
        $this->summary = $summary;

        return $this;
    }

    public function content(string|DesignComponent|BackendComponent $content): static
    {
        $this->content = $content;

        return $this;
    }

    public function open(bool $open = true): static
    {
        $this->open = $open;

        return $this;
    }

    protected function build(): MainBackendComponent
    {
        $summary = $this->unwrap($this->summary);
        $content = $this->content === null ? null : $this->unwrap($this->content);

        $contents = [
            $this->makeComponent(ComponentEnum::SUMMARY)
                ->setThemeManager($this->design->themeManager)
                ->setContent($summary)
                ->setTheme('accordion', 'summary')
                ->setTheme('ink', 'strong')
                ->setTheme('weight', 'medium')
                ->setTheme('focus', 'default'),
        ];

        if ($content !== null) {
            $contents[] = $this->makeComponent(ComponentEnum::DIV)
                ->setThemeManager($this->design->themeManager)
                ->setContent($content)
                ->setTheme('accordion', 'content')
                ->setTheme('ink', 'body');
        }

        $details = $this->makeComponent(ComponentEnum::DETAILS)
            ->setThemeManager($this->design->themeManager)
            ->setContents($contents)
            ->setTheme('accordion', 'container')
            ->setTheme('surface', 'raised')
            ->setTheme('line', 'default');

        if ($this->open) {
            $details->setAttribute('open', 'open');
        }

        return $details->setAttributes($this->attributes);
    }
}
