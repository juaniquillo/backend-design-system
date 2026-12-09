<?php

declare(strict_types=1);

namespace Juaniquillo\BackendDesignSystem\Concerns;

use Juaniquillo\BackendComponents\MainBackendComponent;

/**
 * The boilerplate for a component whose root is a MainBackendComponent.
 *
 * component() narrows the interface return type so callers can use the full
 * backend API (themes, attributes, Livewire) without an instanceof check.
 * Stat is the exception and uses IsElementComponent.
 */
trait IsDesignComponent
{
    use HasDesign;

    public function component(): MainBackendComponent
    {
        return $this->build();
    }

    abstract protected function build(): MainBackendComponent;

    public function toHtml(): string
    {
        return $this->component()->toHtml();
    }
}
