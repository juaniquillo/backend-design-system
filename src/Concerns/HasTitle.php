<?php

declare(strict_types=1);

namespace Juaniquillo\BackendDesignSystem\Concerns;

use Juaniquillo\BackendComponents\Enums\ComponentEnum;
use Juaniquillo\BackendComponents\MainBackendComponent;
use Juaniquillo\BackendDesignSystem\Contracts\DesignComponent;
use Juaniquillo\BackendDesignSystem\Theme\HeadingLevel;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;

/**
 * The title slot shared by Card and Dialog.
 *
 * A string title becomes a heading; a component title becomes a section.
 * The using class supplies the only parts that differ: the theme group, the
 * default heading level and the heading element itself.
 */
trait HasTitle
{
    private string|DesignComponent|BackendComponent|null $title = null;

    private ?MainBackendComponent $titleElement = null;

    private ?HeadingLevel $titleLevel = null;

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

    /**
     * The heading level of a string title, clamped to the six levels HTML
     * has. The default is component-specific.
     */
    public function titleLevel(HeadingLevel|int $level): static
    {
        $this->titleLevel = $level instanceof HeadingLevel
            ? $level
            : $this->levelFromInt($level);

        if (is_string($this->title) && $this->titleElement !== null) {
            $this->titleElement = $this->rebuildHeading($this->title, $this->titleElement);
        }

        return $this;
    }

    abstract protected function defaultTitleLevel(): HeadingLevel;

    abstract protected function titleSection(): MainBackendComponent;

    abstract protected function createTitleHeading(ComponentEnum $enum, string $text): MainBackendComponent;

    private function buildTitle(string|DesignComponent|BackendComponent $title): MainBackendComponent
    {
        $content = $this->titleContent($title);

        return $content instanceof BackendComponent
            ? $this->titleSection()->setContent($content)
            : $this->buildHeading($content);
    }

    private function buildHeading(string $text): MainBackendComponent
    {
        return $this->createTitleHeading($this->headingEnum($this->resolvedTitleLevel()), $text);
    }

    private function rebuildHeading(string $text, MainBackendComponent $old): MainBackendComponent
    {
        $heading = $this->buildHeading($text);

        $heading->setAttributes($old->getAttributes());
        $heading->setThemes($old->getThemes());
        $heading->unsetContent()->setContents($old->getContents());

        return $heading;
    }

    private function resolvedTitleLevel(): HeadingLevel
    {
        return $this->titleLevel ??= $this->defaultTitleLevel();
    }

    private function headingEnum(HeadingLevel $level): ComponentEnum
    {
        return match ($level) {
            HeadingLevel::H1 => ComponentEnum::H1,
            HeadingLevel::H2 => ComponentEnum::H2,
            HeadingLevel::H3 => ComponentEnum::H3,
            HeadingLevel::H4 => ComponentEnum::H4,
            HeadingLevel::H5 => ComponentEnum::H5,
            HeadingLevel::H6 => ComponentEnum::H6,
        };
    }

    private function levelFromInt(int $level): HeadingLevel
    {
        return match (max(1, min(6, $level))) {
            1 => HeadingLevel::H1,
            2 => HeadingLevel::H2,
            3 => HeadingLevel::H3,
            4 => HeadingLevel::H4,
            5 => HeadingLevel::H5,
            default => HeadingLevel::H6,
        };
    }

    private function titleContent(string|DesignComponent|BackendComponent $title): string|BackendComponent
    {
        return $title instanceof DesignComponent ? $title->component() : $title;
    }
}
