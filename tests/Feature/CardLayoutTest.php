<?php

declare(strict_types=1);

use Juaniquillo\BackendDesignSystem\Components\Card;
use Juaniquillo\BackendDesignSystem\Designs\DesignResolver;

it('lays every card out as a stretched column', function (string $key) {
    config(['backend-design-system.default' => $key]);

    $design = $this->app->make(DesignResolver::class)->resolve($key);
    $manager = $design->themeManager;

    expect($manager->processTheme('card', 'container'))
        ->toContain('flex')
        ->toContain('h-full')
        ->toContain('flex-col')
        ->and($manager->processTheme('card', 'body'))->toContain('my-auto')
        ->and($manager->processTheme('card', 'footer'))->toContain('mt-auto');
})->with(['base', 'base-dark', 'base-dual']);

it('renders the card layout classes', function () {
    $design = $this->app->make(DesignResolver::class)->resolve('base');

    $html = Card::make($design)
        ->title('Revenue')
        ->body('$12,340')
        ->footer('Updated hourly')
        ->toHtml();

    expect($html)->toContain('flex')
        ->toContain('h-full')
        ->toContain('flex-col')
        ->toContain('my-auto')
        ->toContain('mt-auto');
});
