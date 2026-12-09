<?php

declare(strict_types=1);

use Juaniquillo\BackendDesignSystem\Components\Badge;
use Juaniquillo\BackendDesignSystem\Components\Card;
use Juaniquillo\BackendDesignSystem\Components\Dialog;
use Juaniquillo\BackendDesignSystem\Components\Label;
use Juaniquillo\BackendDesignSystem\Components\Stat;
use Juaniquillo\BackendDesignSystem\Designs\Design;

dataset('design shadows', [
    'base' => ['base', 'shadow-none', 'shadow-none'],
    'base-dark' => ['base-dark', 'shadow-sm', 'shadow-lg'],
    'base-dual' => ['base-dual', 'shadow-sm', 'shadow-lg'],
]);

it('applies the weight token to labels, badges and stats', function () {
    expect(Label::make()->text('Email')->toHtml())->toContain('font-medium')
        ->and(Badge::make()->label('New')->toHtml())->toContain('font-medium')
        ->and(Stat::make()->label('Revenue')->value('$12,340')->delta('12.5%')->toHtml())
        ->toContain('font-medium', 'font-bold', 'font-semibold');
});

it('applies the shadow token to cards and dialogs', function (string $designKey, string $cardShadow, string $dialogShadow) {
    config(['backend-design-system.default' => $designKey]);

    $this->app->forgetInstance(Design::class);

    $design = $this->app->make(Design::class);

    $card = Card::make($design)->title('Billing')->body('Body')->toHtml();
    $dialog = Dialog::make($design)->title('Confirm')->body('Body')->toHtml();

    expect($card)->toContain($cardShadow)
        ->and($dialog)->toContain($dialogShadow);
})->with('design shadows');

it('reads the weight and shadow scales from the design', function () {
    $design = $this->app->make(Design::class);

    expect($design->themeManager->processTheme('weight', 'bold'))->toBe('font-bold')
        ->and($design->themeManager->processTheme('shadow', 'lg'))->toBe('shadow-none');
});
