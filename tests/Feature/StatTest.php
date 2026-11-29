<?php

declare(strict_types=1);

use Juaniquillo\BackendDesignSystem\Components\Stat;
use Juaniquillo\BackendDesignSystem\Designs\Design;
use Juaniquillo\BackendDesignSystem\Theme\Size;
use Juaniquillo\BackendDesignSystem\Theme\Trend;

it('renders a definition list with the label before the value', function () {
    $design = $this->app->make(Design::class);

    $html = Stat::make($design)
        ->label('Revenue')
        ->value('$12,340')
        ->toHtml();

    expect(str_starts_with($html, '<dl'))->toBeTrue()
        ->and($html)->toContain('<dt')
        ->and($html)->toContain('<dd')
        ->and($html)->toContain('Revenue')
        ->and($html)->toContain('$12,340')
        ->and(strpos($html, 'Revenue'))->toBeLessThan(strpos($html, '$12,340'));
});

it('carries the trend as a class and a screen-reader word', function (Trend $trend, string $class, string $word) {
    $design = $this->app->make(Design::class);

    $html = Stat::make($design)
        ->label('Revenue')
        ->value('$12,340')
        ->delta('12.5%', $trend)
        ->toHtml();

    expect($html)->toContain($class)
        ->and($html)->toContain($word)
        ->and($html)->toContain('aria-hidden="true"')
        ->and($html)->toContain('12.5%');
})->with([
    'up' => [Trend::Up, 'text-emerald-700', 'increase'],
    'down' => [Trend::Down, 'text-red-700', 'decrease'],
    'flat' => [Trend::Flat, 'text-zinc-600', 'no change'],
]);

it('defaults a delta to flat', function () {
    $design = $this->app->make(Design::class);

    $html = Stat::make($design)
        ->label('Revenue')
        ->value('$12,340')
        ->delta('0%')
        ->toHtml();

    expect($html)->toContain('text-zinc-600')
        ->and($html)->toContain('no change');
});

it('supports value sizes', function (Size $size, string $class) {
    $design = $this->app->make(Design::class);

    $html = Stat::make($design)
        ->label('Revenue')
        ->value('$12,340')
        ->size($size)
        ->toHtml();

    expect($html)->toContain($class);
})->with([
    'small' => [Size::Sm, 'text-xl'],
    'medium' => [Size::Md, 'text-2xl'],
    'large' => [Size::Lg, 'text-3xl'],
]);

it('keeps stat attributes on the list', function () {
    $design = $this->app->make(Design::class);

    $html = Stat::make($design)
        ->label('Revenue')
        ->value('$12,340')
        ->attributes(['data-stat' => 'revenue'])
        ->toHtml();

    expect(substr_count($html, 'data-stat="revenue"'))->toBe(1)
        ->and($html)->toContain('<dl data-stat="revenue"');
});

it('escapes stat text', function () {
    $design = $this->app->make(Design::class);
    $payload = '<script>alert("x")</script>';

    $html = Stat::make($design)
        ->label($payload)
        ->value($payload)
        ->delta($payload, Trend::Down)
        ->toHtml();

    expect($html)->not->toContain('<script>')
        ->and($html)->toContain('&lt;script&gt;');
});

it('renders a stat with every bundled design', function (string $key) {
    config(['backend-design-system.default' => $key]);

    $this->app->forgetInstance(Design::class);

    $html = Stat::make()
        ->label('Revenue')
        ->value('$12,340')
        ->delta('12.5%', Trend::Up)
        ->toHtml();

    expect($html)->toContain('<dl');
})->with(['base', 'base-dark', 'base-dual']);
