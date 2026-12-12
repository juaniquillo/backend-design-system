<?php

declare(strict_types=1);

namespace Juaniquillo\BackendDesignSystem\Components;

use Juaniquillo\BackendComponents\Enums\ComponentEnum;
use Juaniquillo\BackendComponents\MainBackendComponent;
use Juaniquillo\BackendDesignSystem\Concerns\HasSections;
use Juaniquillo\BackendDesignSystem\Concerns\HasTitle;
use Juaniquillo\BackendDesignSystem\Concerns\IsDesignComponent;
use Juaniquillo\BackendDesignSystem\Contracts\DesignComponent;
use Juaniquillo\BackendDesignSystem\Theme\HeadingLevel;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;

final class Card implements DesignComponent
{
    use HasSections;
    use HasTitle;
    use IsDesignComponent;

    public function body(string|DesignComponent|BackendComponent $body): static
    {
        $this->getBody()
            ->unsetContent()
            ->setContent($this->unwrap($body));

        return $this;
    }

    public function footer(string|DesignComponent|BackendComponent $footer): static
    {
        $this->getFooter()
            ->unsetContent()
            ->setContent($this->unwrap($footer));

        return $this;
    }

    protected function build(): MainBackendComponent
    {
        $contents = [];

        $title = $this->getTitle();

        if ($title instanceof MainBackendComponent) {
            $contents[] = $title;
        }

        $body = $this->getBody();

        if ($body->getContents() !== []) {
            $contents[] = $body;
        }

        $footer = $this->getFooter();

        if ($footer->getContents() !== []) {
            $contents[] = $footer;
        }

        return $this->makeComponent(ComponentEnum::DIV)
            ->setThemeManager($this->design->themeManager)
            ->setContents($contents)
            ->setTheme('card', 'container')
            ->setTheme('surface', 'raised')
            ->setTheme('line', 'default')
            ->setTheme('radius', 'md')
            ->setTheme('shadow', 'sm')
            ->setAttributes($this->attributes);
    }

    protected function sectionElement(string $name): MainBackendComponent
    {
        $section = $this->makeComponent(ComponentEnum::DIV)
            ->setThemeManager($this->design->themeManager)
            ->setTheme('card', $name);

        if ($name !== 'body') {
            $section->setTheme('line', 'default');
        }

        return $section;
    }

    protected function defaultTitleLevel(): HeadingLevel
    {
        return HeadingLevel::H3;
    }

    protected function titleSection(): MainBackendComponent
    {
        return $this->sectionElement('title');
    }

    protected function createTitleHeading(ComponentEnum $enum, string $text): MainBackendComponent
    {
        return $this->makeComponent($enum)
            ->setThemeManager($this->design->themeManager)
            ->setContent($text)
            ->setTheme('card', 'title')
            ->setTheme('line', 'default')
            ->setTheme('weight', 'bold');
    }
}
