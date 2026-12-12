<?php

declare(strict_types=1);

use Juaniquillo\BackendDesignSystem\Components\Card;
use Juaniquillo\BackendDesignSystem\Components\Heading;
use Juaniquillo\BackendDesignSystem\Components\Input;
use Juaniquillo\BackendDesignSystem\Components\Table;
use Juaniquillo\BackendDesignSystem\Designs\Design;

dataset('surface designs', [
    'base' => ['base', [
        'card' => ['bg-white', 'border-zinc-300'],
        'table' => ['bg-zinc-100', 'bg-zinc-50', 'divide-zinc-200', 'border-zinc-300'],
        'input' => ['bg-white', 'border-zinc-400'],
        'heading' => ['text-zinc-900'],
    ]],
    'base-dark' => ['base-dark', [
        'card' => ['bg-zinc-900', 'border-zinc-700'],
        'table' => ['bg-zinc-800', 'divide-zinc-800', 'border-zinc-700'],
        'input' => ['bg-zinc-900', 'border-zinc-600'],
        'heading' => ['text-zinc-100'],
    ]],
    'base-dual' => ['base-dual', [
        'card' => ['bg-white', 'dark:bg-zinc-900', 'border-zinc-300', 'dark:border-zinc-700'],
        'table' => ['bg-zinc-100', 'dark:bg-zinc-800', 'divide-zinc-200', 'dark:divide-zinc-800'],
        'input' => ['bg-white', 'dark:bg-zinc-900', 'border-zinc-400', 'dark:border-zinc-600'],
        'heading' => ['text-zinc-900', 'dark:text-zinc-100'],
    ]],
]);

it('takes passive chrome from the surface tokens', function (string $designKey, array $expected) {
    config(['backend-design-system.default' => $designKey]);

    $this->app->forgetInstance(Design::class);

    $design = $this->app->make(Design::class);

    $card = Card::make($design)->title('Billing')->body('Body')->toHtml();
    $table = Table::make($design)->headers(['Name'])->rows([['Alice']])->footer(['Total'])->toHtml();
    $input = Input::make($design)->name('email')->toHtml();
    $heading = Heading::make($design)->text('Title')->toHtml();

    expect($card)->toContain(...$expected['card'])
        ->and($table)->toContain(...$expected['table'])
        ->and($input)->toContain(...$expected['input'])
        ->and($heading)->toContain(...$expected['heading']);
})->with('surface designs');

it('reads the surface scales from the design', function () {
    $design = $this->app->make(Design::class);

    expect($design->themeManager->processTheme('surface', 'raised'))->toBe('bg-white')
        ->and($design->themeManager->processTheme('ink', 'strong'))->toBe('text-zinc-900')
        ->and($design->themeManager->processTheme('line', 'default'))->toBe('border-zinc-300');
});
