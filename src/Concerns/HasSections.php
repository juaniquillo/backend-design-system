<?php

declare(strict_types=1);

namespace Juaniquillo\BackendDesignSystem\Concerns;

use InvalidArgumentException;

/**
 * Per-section attribute hooks for components built from a title, a body and a
 * footer.
 *
 * `attributes()` stays the hook for the container. These arrays only reach
 * the section they name, which keeps one card's body from changing every
 * card through the shared card theme. Each array merges with itself across
 * calls, the same way `attributes()` does.
 */
trait HasSections
{
    /** @var array<string, int|string> */
    private array $titleAttributes = [];

    /** @var array<string, int|string> */
    private array $bodyAttributes = [];

    /** @var array<string, int|string> */
    private array $footerAttributes = [];

    /**
     * Attributes for the title. A string title puts them on the heading
     * element; a component title puts them on the title section.
     *
     * @param  array<string, int|string>  $attributes
     */
    public function titleAttributes(array $attributes): static
    {
        $this->titleAttributes = [...$this->titleAttributes, ...$attributes];

        return $this;
    }

    /**
     * @param  array<string, int|string>  $attributes
     */
    public function bodyAttributes(array $attributes): static
    {
        $this->bodyAttributes = [...$this->bodyAttributes, ...$attributes];

        return $this;
    }

    /**
     * @param  array<string, int|string>  $attributes
     */
    public function footerAttributes(array $attributes): static
    {
        $this->footerAttributes = [...$this->footerAttributes, ...$attributes];

        return $this;
    }

    /**
     * @return array<string, int|string>
     */
    protected function sectionAttributes(string $section): array
    {
        return match ($section) {
            'title' => $this->titleAttributes,
            'body' => $this->bodyAttributes,
            'footer' => $this->footerAttributes,
            default => throw new InvalidArgumentException("Unknown section '{$section}'."),
        };
    }
}
