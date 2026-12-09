<?php

declare(strict_types=1);

namespace Juaniquillo\BackendDesignSystem\Concerns;

use Juaniquillo\BackendComponents\MainBackendComponent;

/**
 * Cached body and footer sections for components built from named parts.
 *
 * A getter creates its element once and returns the same instance every
 * time, so attributes and themes set before rendering survive the build.
 * build() only renders a section that has content.
 */
trait HasSections
{
    /** @var array<string, MainBackendComponent> */
    private array $sections = [];

    public function getBody(): MainBackendComponent
    {
        return $this->section('body');
    }

    public function getFooter(): MainBackendComponent
    {
        return $this->section('footer');
    }

    protected function section(string $name): MainBackendComponent
    {
        return $this->sections[$name] ??= $this->sectionElement($name);
    }

    abstract protected function sectionElement(string $name): MainBackendComponent;
}
