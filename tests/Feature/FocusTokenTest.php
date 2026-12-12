<?php

declare(strict_types=1);

use Juaniquillo\BackendDesignSystem\Components\Accordion;
use Juaniquillo\BackendDesignSystem\Components\Breadcrumb;
use Juaniquillo\BackendDesignSystem\Components\Button;
use Juaniquillo\BackendDesignSystem\Components\Checkbox;
use Juaniquillo\BackendDesignSystem\Components\Input;
use Juaniquillo\BackendDesignSystem\Components\Link;
use Juaniquillo\BackendDesignSystem\Components\Radio;
use Juaniquillo\BackendDesignSystem\Components\Select;
use Juaniquillo\BackendDesignSystem\Components\Tabs;
use Juaniquillo\BackendDesignSystem\Components\Textarea;
use Juaniquillo\BackendDesignSystem\Designs\Design;

dataset('focus designs', [
    'base' => ['base', [
        'focus-visible:ring-2',
        'focus-visible:ring-zinc-900',
        'focus-visible:ring-offset-white',
    ]],
    'base-dark' => ['base-dark', [
        'focus-visible:ring-2',
        'focus-visible:ring-zinc-100',
        'focus-visible:ring-offset-zinc-900',
    ]],
    'base-dual' => ['base-dual', [
        'focus-visible:ring-2',
        'focus-visible:ring-zinc-900',
        'focus-visible:ring-offset-white',
        'dark:focus-visible:ring-zinc-100',
        'dark:focus-visible:ring-offset-zinc-900',
    ]],
]);

it('applies a keyboard focus ring to interactive components', function (string $designKey, array $classes) {
    config(['backend-design-system.default' => $designKey]);

    $this->app->forgetInstance(Design::class);

    $design = $this->app->make(Design::class);

    $components = [
        Button::make($design)->label('Save'),
        Input::make($design)->name('email'),
        Select::make($design)->name('country')->options(['es' => 'Spain']),
        Textarea::make($design)->name('notes'),
        Link::make($design)->label('Docs')->href('/docs'),
        Checkbox::make($design)->name('terms')->label('Accept'),
        Radio::make($design)->name('plan')->value('free')->label('Free'),
        Accordion::make($design)->summary('Details')->content('Hidden'),
    ];

    foreach ($components as $component) {
        expect($component->toHtml())->toContain(...$classes);
    }
})->with('focus designs');

it('only focuses focusable tab and breadcrumb links', function () {
    $design = $this->app->make(Design::class);

    $tabs = Tabs::make($design)->items([
        ['label' => 'General', 'href' => '/settings', 'current' => true],
        ['label' => 'Billing'],
    ])->toHtml();

    $breadcrumb = Breadcrumb::make($design)->items([
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'Current'],
    ])->toHtml();

    expect(substr_count($tabs, 'focus-visible:ring-2'))->toBe(1)
        ->and(substr_count($breadcrumb, 'focus-visible:ring-2'))->toBe(1);
});
