<?php

declare(strict_types=1);

namespace Juaniquillo\BackendDesignSystem\Components;

use Juaniquillo\BackendComponents\Enums\ComponentEnum;
use Juaniquillo\BackendComponents\MainBackendComponent;
use Juaniquillo\BackendDesignSystem\Concerns\IsDesignComponent;
use Juaniquillo\BackendDesignSystem\Contracts\DesignComponent;
use Juaniquillo\BackendDesignSystem\Theme\State;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;

final class Breadcrumb implements DesignComponent
{
    use IsDesignComponent;

    /** @var array<int, array{label: string|DesignComponent|BackendComponent, href?: string|null, attributes?: array<string, int|string|null>}> */
    private array $items = [];

    private string $separator = '/';

    /**
     * @param  array<int, array{label: string|DesignComponent|BackendComponent, href?: string|null, attributes?: array<string, int|string|null>}>  $items
     */
    public function items(array $items): static
    {
        $this->items = $items;

        return $this;
    }

    public function separator(string $separator): static
    {
        $this->separator = $separator;

        return $this;
    }

    protected function build(): MainBackendComponent
    {
        $list = $this->makeComponent(ComponentEnum::OL)
            ->setThemeManager($this->design->themeManager)
            ->setTheme('breadcrumb', 'list');

        $count = count($this->items);

        foreach ($this->items as $index => $item) {
            $label = $this->unwrap($item['label']);
            $href = $item['href'] ?? null;
            $current = $index === $count - 1;
            $hasHref = is_string($href) && $href !== '';

            $link = $this->makeComponent($hasHref && ! $current ? ComponentEnum::LINK : ComponentEnum::SPAN)
                ->setThemeManager($this->design->themeManager)
                ->setContent($label)
                ->setTheme('breadcrumb', $current ? State::Current->value : 'link');

            if ($current) {
                $link->setTheme('ink', 'strong')->setTheme('weight', 'medium');
            }

            if ($hasHref && ! $current) {
                $link->setTheme('focus', 'default');
                $link->setAttribute('href', $href);
            }

            if ($current) {
                $link->setAttribute('aria-current', 'page');
            }

            $link->setAttributes($item['attributes'] ?? []);

            $contents = [$link];

            if (! $current) {
                $contents[] = $this->makeComponent(ComponentEnum::SPAN)
                    ->setThemeManager($this->design->themeManager)
                    ->setContent($this->separator)
                    ->setTheme('breadcrumb', 'separator')
                    ->setTheme('ink', 'faint')
                    ->setAttribute('aria-hidden', 'true');
            }

            $list->setContent(
                $this->makeComponent(ComponentEnum::LI)
                    ->setThemeManager($this->design->themeManager)
                    ->setContents($contents)
                    ->setTheme('breadcrumb', 'item'),
            );
        }

        return $this->makeComponent(ComponentEnum::DIV)
            ->setThemeManager($this->design->themeManager)
            ->setContents([$list])
            ->setTheme('breadcrumb', 'container')
            ->setAttribute('role', 'navigation')
            ->setAttribute('aria-label', 'Breadcrumb')
            ->setAttributes($this->attributes);
    }
}
