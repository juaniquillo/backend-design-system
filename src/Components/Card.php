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

final class Card implements DesignComponent
{
    use HasSections;
    use IsDesignComponent;

    private string|DesignComponent|BackendComponent|null $title = null;

    private ?MainBackendComponent $titleElement = null;

    private HeadingLevel $titleLevel = HeadingLevel::H3;

    public function title(string|DesignComponent|BackendComponent $title): static
    {
        $this->title = $title;
        $this->titleElement = $this->buildTitle($title);

        return $this;
    }

    /**
     * The element that carries the title: the generated heading for a string
     * title, the title section for a component title. Call title() first,
     * then style the returned component.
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
     * has. A card usually sits under a section heading, so it starts at 3.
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
            ->setTheme('radius', 'md')
            ->setAttributes($this->attributes);
    }

    protected function sectionElement(string $name): MainBackendComponent
    {
        return $this->makeComponent(ComponentEnum::DIV)
            ->setThemeManager($this->design->themeManager)
            ->setTheme('card', $name);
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
            HeadingLevel::H2 => ComponentEnum::H2,
            HeadingLevel::H4 => ComponentEnum::H4,
            HeadingLevel::H5 => ComponentEnum::H5,
            HeadingLevel::H6 => ComponentEnum::H6,
            default => ComponentEnum::H3,
        };

        return $this->makeComponent($enum)
            ->setThemeManager($this->design->themeManager)
            ->setContent($text)
            ->setTheme('card', 'title');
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
            2 => HeadingLevel::H2,
            4 => HeadingLevel::H4,
            5 => HeadingLevel::H5,
            6 => HeadingLevel::H6,
            default => HeadingLevel::H3,
        };
    }
}
