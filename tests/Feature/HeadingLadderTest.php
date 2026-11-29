<?php

declare(strict_types=1);

use Juaniquillo\BackendDesignSystem\Designs\DesignResolver;
use Juaniquillo\BackendDesignSystem\Theme\HeadingLevel;

dataset('heading ladder', [
    'h1' => [HeadingLevel::H1->value, ['text-4xl', 'font-bold', 'tracking-tight', 'lg:text-5xl']],
    'h2' => [HeadingLevel::H2->value, ['text-2xl', 'font-bold', 'tracking-tight', 'lg:text-3xl']],
    'h3' => [HeadingLevel::H3->value, ['text-lg', 'font-semibold']],
    'h4' => [HeadingLevel::H4->value, ['text-base', 'font-semibold']],
    'h5' => [HeadingLevel::H5->value, ['text-sm', 'font-semibold', 'uppercase', 'tracking-wider']],
    'h6' => [HeadingLevel::H6->value, ['text-xs', 'font-semibold', 'uppercase', 'tracking-wider']],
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
