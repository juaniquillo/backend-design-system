<?php

declare(strict_types=1);

use Juaniquillo\BackendDesignSystem\Components\Heading;
use Juaniquillo\BackendDesignSystem\Designs\DesignResolver;
use Juaniquillo\BackendDesignSystem\Theme\HeadingLevel;

dataset('heading ladder', [
    'h1' => [HeadingLevel::H1->value, ['text-4xl', 'tracking-tight', 'lg:text-5xl']],
    'h2' => [HeadingLevel::H2->value, ['text-2xl', 'tracking-tight', 'lg:text-3xl']],
    'h3' => [HeadingLevel::H3->value, ['text-lg']],
    'h4' => [HeadingLevel::H4->value, ['text-base']],
    'h5' => [HeadingLevel::H5->value, ['text-sm', 'uppercase', 'tracking-wider']],
    'h6' => [HeadingLevel::H6->value, ['text-xs', 'uppercase', 'tracking-wider']],
]);

dataset('heading weights', [
    'h1' => [1, 'font-bold'],
    'h2' => [2, 'font-bold'],
    'h3' => [3, 'font-bold'],
    'h4' => [4, 'font-bold'],
    'h5' => [5, 'font-semibold'],
    'h6' => [6, 'font-semibold'],
]);

it('uses the heading ladder in every design', function (string $level, array $classes) {
    $resolver = $this->app->make(DesignResolver::class);

    foreach ($resolver->keys() as $key) {
        $themes = require $resolver->resolve($key)->themeManager->getThemePath().'/heading.blade.php';

        expect($themes)->toHaveKey($level);

        foreach ($classes as $class) {
            expect($themes[$level])->toContain($class);
        }
    }
})->with('heading ladder');

it('takes the heading weight from the weight token', function (int $level, string $weight) {
    $resolver = $this->app->make(DesignResolver::class);

    foreach ($resolver->keys() as $key) {
        $html = Heading::make($resolver->resolve($key))
            ->text('Title')
            ->level($level)
            ->toHtml();

        expect($html)->toContain($weight);
    }
})->with('heading weights');

it('keeps card titles out of the page ladder', function () {
    // Card titles carry the card theme plus text.lg; the page ladder changes
    // Headings only. This test pins that separation.
    $resolver = $this->app->make(DesignResolver::class);

    foreach ($resolver->keys() as $key) {
        $card = require $resolver->resolve($key)->themeManager->getThemePath().'/card.blade.php';

        expect($card['title'])->not->toContain('text-4xl')
            ->and($card['title'])->not->toContain('text-2xl');
    }
});
