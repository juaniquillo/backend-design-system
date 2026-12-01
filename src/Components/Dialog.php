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

    private string|DesignComponent|BackendComponent|null $body = null;

    private string|DesignComponent|BackendComponent|null $footer = null;

    private HeadingLevel $titleLevel = HeadingLevel::H2;

    private bool $open = false;

    private ?string $id = null;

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

    public function footer(string|DesignComponent|BackendComponent $footer): static
    {
        $this->footer = $footer;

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
        $title = $this->title === null ? null : $this->unwrap($this->title);
        $body = $this->body === null ? null : $this->unwrap($this->body);
        $footer = $this->footer === null ? null : $this->unwrap($this->footer);

        $contents = [];

        if ($title !== null) {
            $titleSection = $title instanceof BackendComponent
                ? $this->section($title, 'title')
                : $this->heading($title)->setAttributes($this->sectionAttributes('title'));

            if ($this->id !== null) {
                $titleSection->setAttribute('id', $this->id.'-title');
            }

            $contents[] = $titleSection;
        }

        if ($body !== null) {
            $contents[] = $this->section($body, 'body');
        }

        if ($footer !== null) {
            $contents[] = $this->section($footer, 'footer');
        }

        $dialog = $this->makeComponent(ComponentEnum::DIALOG)
            ->setThemeManager($this->design->themeManager)
            ->setContents($contents)
            ->setTheme('dialog', 'container')
            ->setTheme('radius', 'md');

        if ($this->id !== null) {
            $dialog->setAttribute('id', $this->id);

            if ($title !== null) {
                $dialog->setAttribute('aria-labelledby', $this->id.'-title');
            }
        }

        if ($this->open) {
            $dialog->setAttribute('open', 'open');
        }

        return $dialog->setAttributes($this->attributes);
    }

    private function heading(string $text): BackendComponent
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

    private function section(string|BackendComponent $content, string $variant): BackendComponent
    {
        return $this->makeComponent(ComponentEnum::DIV)
            ->setThemeManager($this->design->themeManager)
            ->setContent($content)
            ->setTheme('dialog', $variant)
            ->setAttributes($this->sectionAttributes($variant));
    }
}
