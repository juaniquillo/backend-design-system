<?php

declare(strict_types=1);

namespace Juaniquillo\BackendDesignSystem\Components;

use Juaniquillo\BackendDesignSystem\Components\Individual\Element;
use Juaniquillo\BackendDesignSystem\Concerns\IsElementComponent;
use Juaniquillo\BackendDesignSystem\Contracts\DesignComponent;
use Juaniquillo\BackendDesignSystem\Theme\Size;
use Juaniquillo\BackendDesignSystem\Theme\Trend;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;

/**
 * A single headline number with a label and an optional change.
 *
 * The DOM order is label first, value second, so assistive technology reads
 * "Revenue: 12,340". A reversed flex column puts the value on top visually.
 * The delta carries an arrow plus a visually hidden word, so direction never
 * depends on colour alone.
 */
final class Stat implements DesignComponent
{
    use IsElementComponent;

    private string|DesignComponent|BackendComponent $label = '';

    private string|DesignComponent|BackendComponent $value = '';

    private ?string $delta = null;

    private Trend $trend = Trend::Flat;

    private Size $size = Size::Md;

    public function label(string|DesignComponent|BackendComponent $label): static
    {
        $this->label = $label;

        return $this;
    }

    public function value(string|DesignComponent|BackendComponent $value): static
    {
        $this->value = $value;

        return $this;
    }

    public function delta(string $delta, Trend $trend = Trend::Flat): static
    {
        $this->delta = $delta;
        $this->trend = $trend;

        return $this;
    }

    public function size(Size $size): static
    {
        $this->size = $size;

        return $this;
    }

    protected function build(): BackendComponent
    {
        $contents = [
            Element::make('dt', $this->design->themeManager)
                ->setTheme('stat', 'label')
                ->setTheme('weight', 'medium')
                ->setTheme('ink', 'muted')
                ->setContent($this->unwrap($this->label)),
        ];

        $head = Element::make('dd', $this->design->themeManager)
            ->setTheme('stat', 'head')
            ->setContent(
                Element::make('span', $this->design->themeManager)
                    ->setTheme('stat', $this->valueKey())
                    ->setTheme('weight', 'bold')
                    ->setTheme('ink', 'strong')
                    ->setContent($this->unwrap($this->value)),
            );

        if ($this->delta !== null) {
            $head->setContent($this->deltaElement($this->delta));
        }

        $contents[] = $head;

        return Element::make('dl', $this->design->themeManager)
            ->setTheme('stat', 'container')
            ->setContents($contents)
            ->setAttributes($this->attributes);
    }

    private function deltaElement(string $delta): BackendComponent
    {
        $arrow = match ($this->trend) {
            Trend::Up => '↑',
            Trend::Down => '↓',
            Trend::Flat => '→',
        };

        $word = match ($this->trend) {
            Trend::Up => 'increase',
            Trend::Down => 'decrease',
            Trend::Flat => 'no change',
        };

        $element = Element::make('span', $this->design->themeManager)
            ->setTheme('stat', 'delta')
            ->setTheme('stat', 'delta-'.$this->trend->value)
            ->setTheme('weight', 'semibold');

        if ($this->trend === Trend::Flat) {
            $element->setTheme('ink', 'muted');
        }

        return $element->setContents([
            Element::make('span', $this->design->themeManager)
                ->setAttribute('aria-hidden', 'true')
                ->setContent($arrow),
            Element::make('span', $this->design->themeManager)
                ->setTheme('stat', 'screen-reader')
                ->setContent($word),
            $delta,
        ]);
    }

    private function valueKey(): string
    {
        return match ($this->size) {
            Size::Sm => 'value-sm',
            Size::Md => 'value',
            Size::Lg => 'value-lg',
        };
    }
}
