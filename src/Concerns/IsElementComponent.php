<?php

declare(strict_types=1);

namespace Juaniquillo\BackendDesignSystem\Concerns;

use Illuminate\Contracts\Support\Htmlable;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;

/**
 * The boilerplate for a component whose root is a backend element that is
 * not a MainBackendComponent.
 *
 * Stat renders native list elements, which the upstream enum does not ship,
 * so its component() keeps the interface return type and toHtml() checks
 * that the root can render itself.
 */
trait IsElementComponent
{
    use HasDesign;

    public function component(): BackendComponent
    {
        return $this->build();
    }

    abstract protected function build(): BackendComponent;

    public function toHtml(): string
    {
        $component = $this->component();

        return $component instanceof Htmlable ? $component->toHtml() : '';
    }
}
