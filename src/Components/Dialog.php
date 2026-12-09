<?php

declare(strict_types=1);

namespace Juaniquillo\BackendDesignSystem\Components;

use Juaniquillo\BackendComponents\Enums\ComponentEnum;
use Juaniquillo\BackendComponents\MainBackendComponent;
use Juaniquillo\BackendDesignSystem\Concerns\HasSections;
use Juaniquillo\BackendDesignSystem\Concerns\IsDesignComponent;
use Juaniquillo\BackendDesignSystem\Contracts\DesignComponent;
use Juaniquillo\BackendDesignSystem\Theme\HeadingLevel;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;

final class Dialog implements DesignComponent
{
    use HasSections;
    use IsDesignComponent;

    private string|DesignComponent|BackendComponent|null $title = null;

    private ?MainBackendComponent $titleElement = null;

    private HeadingLevel $titleLevel = HeadingLevel::H2;

    private bool $open = false;

    private ?string $id = null;

    public function title(string|DesignComponent|BackendComponent $title): static
    {
        $this->title = $title;
        $this->titleElement = $this->buildTitle($title);

        return $this;
    }

    /**
     * The element that carries the title: the generated heading for a string
     * title, the title section for a component title. Call title() first,
     * then style the returned component. A dialog id always sets the title
     * id at build time so aria-labelledby stays valid.
     */
    public function getTitle(): ?MainBackendComponent
    {
        if ($this->title === null) {
            return null;
        }

        return $this->titleElement ??= $this->buildTitle($this->title);
    }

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

    /**
     * The heading level of a string title, clamped to the six levels HTML
     * has. A dialog is an independent layer, so it starts at 2.
     */
    public function titleLevel(HeadingLevel|int $level): static
    {
        $this->titleLevel = $level instanceof HeadingLevel
            ? $level
            : $this->levelFromInt($level);

        if (is_string($this->title) && $this->titleElement instanceof MainBackendComponent) {
            $this->titleElement = $this->rebuildHeading($this->title, $this->titleElement);
        }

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
            ->setTheme('radius', 'md');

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
        return $this->makeComponent(ComponentEnum::DIV)
            ->setThemeManager($this->design->themeManager)
            ->setTheme('dialog', $name);
    }

    private function buildTitle(string|DesignComponent|BackendComponent $title): MainBackendComponent
    {
        $content = $this->unwrap($title);

        return $content instanceof BackendComponent
            ? $this->sectionElement('title')->setContent($content)
            : $this->heading($content);
    }

    private function heading(string $text): MainBackendComponent
    {
        $enum = match ($this->titleLevel) {
            HeadingLevel::H1 => ComponentEnum::H1,
            HeadingLevel::H3 => ComponentEnum::H3,
            HeadingLevel::H4 => ComponentEnum::H4,
            HeadingLevel::H5 => ComponentEnum::H5,
            HeadingLevel::H6 => ComponentEnum::H6,
            default => ComponentEnum::H2,
        };

        return $this->makeComponent($enum)
            ->setThemeManager($this->design->themeManager)
            ->setContent($text)
            ->setTheme('dialog', 'title');
    }

    private function rebuildHeading(string $text, MainBackendComponent $old): MainBackendComponent
    {
        $heading = $this->heading($text);

        $heading->setAttributes($old->getAttributes());
        $heading->setThemes($old->getThemes());
        $heading->unsetContent()->setContents($old->getContents());

        return $heading;
    }

    private function levelFromInt(int $level): HeadingLevel
    {
        return match (max(1, min(6, $level))) {
            1 => HeadingLevel::H1,
            3 => HeadingLevel::H3,
            4 => HeadingLevel::H4,
            5 => HeadingLevel::H5,
            6 => HeadingLevel::H6,
            default => HeadingLevel::H2,
        };
    }
}
