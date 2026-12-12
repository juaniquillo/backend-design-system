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

final class Dialog implements DesignComponent
{
    use HasSections;
    use HasTitle;
    use IsDesignComponent;

    private bool $open = false;

    private ?string $id = null;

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

    public function open(bool $open = true): static
    {
        $this->open = $open;

        return $this;
    }

    public function id(?string $id): static
    {
        $this->id = $id;

        return $this;
    }

    protected function build(): MainBackendComponent
    {
        $contents = [];

        $title = $this->getTitle();

        if ($title instanceof MainBackendComponent) {
            if ($this->id !== null) {
                $title->setAttribute('id', $this->id.'-title');
            }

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

        $dialog = $this->makeComponent(ComponentEnum::DIALOG)
            ->setThemeManager($this->design->themeManager)
            ->setContents($contents)
            ->setTheme('dialog', 'container')
            ->setTheme('surface', 'raised')
            ->setTheme('line', 'default')
            ->setTheme('ink', 'strong')
            ->setTheme('radius', 'md')
            ->setTheme('shadow', 'lg');

        if ($this->id !== null) {
            $dialog->setAttribute('id', $this->id);

            if ($title instanceof MainBackendComponent) {
                $dialog->setAttribute('aria-labelledby', $this->id.'-title');
            }
        }

        if ($this->open) {
            $dialog->setAttribute('open', 'open');
        }

        return $dialog->setAttributes($this->attributes);
    }

    protected function sectionElement(string $name): MainBackendComponent
    {
        $section = $this->makeComponent(ComponentEnum::DIV)
            ->setThemeManager($this->design->themeManager)
            ->setTheme('dialog', $name);

        if ($name !== 'body') {
            $section->setTheme('line', 'default');
        }

        return $section;
    }

    protected function defaultTitleLevel(): HeadingLevel
    {
        return HeadingLevel::H2;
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
            ->setTheme('dialog', 'title')
            ->setTheme('line', 'default')
            ->setTheme('weight', 'bold');
    }
}
