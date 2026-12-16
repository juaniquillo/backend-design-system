<?php

declare(strict_types=1);

use Juaniquillo\BackendDesignSystem\Components\Alert;
use Juaniquillo\BackendDesignSystem\Components\Badge;
use Juaniquillo\BackendDesignSystem\Components\Breadcrumb;
use Juaniquillo\BackendDesignSystem\Components\Button;
use Juaniquillo\BackendDesignSystem\Components\Card;
use Juaniquillo\BackendDesignSystem\Components\Checkbox;
use Juaniquillo\BackendDesignSystem\Components\Dialog;
use Juaniquillo\BackendDesignSystem\Components\Field;
use Juaniquillo\BackendDesignSystem\Components\Form;
use Juaniquillo\BackendDesignSystem\Components\Radio;
use Juaniquillo\BackendDesignSystem\Components\Stat;
use Juaniquillo\BackendDesignSystem\Components\Tabs;
use Juaniquillo\BackendDesignSystem\Components\Text;
use Juaniquillo\BackendDesignSystem\Tests\Support\Markup;
use Juaniquillo\BackendDesignSystem\Theme\HeadingLevel;

it('rejects unknown component variants', function () {
    expect(fn () => Button::make()->variant('unknown'))->toThrow(InvalidArgumentException::class)
        ->and(fn () => Badge::make()->variant('unknown'))->toThrow(InvalidArgumentException::class)
        ->and(fn () => Alert::make()->variant('unknown'))->toThrow(InvalidArgumentException::class);
});

it('accepts a heading enum for card and dialog titles', function () {
    $card = Card::make()->title('Billing')->titleLevel(HeadingLevel::H1)->toHtml();
    $dialog = Dialog::make()->title('Delete account')->titleLevel(HeadingLevel::H4)->toHtml();

    expect($card)->toContain('<h1')
        ->and($dialog)->toContain('<h4');
});

it('clamps card and dialog title levels', function () {
    expect(Card::make()->title('Billing')->titleLevel(9)->toHtml())->toContain('<h6')
        ->and(Dialog::make()->title('Delete account')->titleLevel(0)->toHtml())->toContain('<h1');
});

it('names the tabs navigation with ariaLabel', function () {
    $html = Tabs::make()
        ->ariaLabel('Account sections')
        ->items([['label' => 'Profile', 'href' => '/profile']])
        ->toHtml();

    expect($html)->toContain('aria-label="Account sections"');
});

it('renders breadcrumb component labels and a custom separator', function () {
    $html = Breadcrumb::make()
        ->separator('›')
        ->items([
            ['label' => Text::make()->text('Home'), 'href' => '/'],
            ['label' => 'Current'],
        ])
        ->toHtml();

    expect($html)->toContain('<p')
        ->toContain('Home')
        ->toContain('›')
        ->and(substr_count($html, '›'))->toBe(1);
});

it('renders stat component slots', function () {
    $html = Stat::make()
        ->label(Text::make()->text('Revenue'))
        ->value(Badge::make()->label('$12,340'))
        ->toHtml();

    expect($html)->toContain('<dt')
        ->toContain('<dd')
        ->toContain('<p')
        ->toContain('Revenue')
        ->toContain('$12,340');
});

it('styles a string alert title and body from the theme', function () {
    $html = Alert::make()->title('Careful')->body('This cannot be undone.')->toHtml();

    $title = Markup::tagWith($html, 'class="font-bold"');
    $body = Markup::tagWith($html, 'class="text-sm"');

    expect(str_starts_with($title, '<b'))->toBeTrue()
        ->and(str_starts_with($body, '<p'))->toBeTrue();
});

it('styles checkbox and radio labels from the component theme', function () {
    $checkbox = Checkbox::make()->name('terms')->label('Accept')->toHtml();
    $radio = Radio::make()->name('plan')->value('free')->label('Free')->toHtml();

    expect(Markup::tagWith($checkbox, 'class="inline-flex items-center gap-2"'))->toStartWith('<label')
        ->and(Markup::tagWith($checkbox, 'class="cursor-pointer text-sm"'))->toStartWith('<span')
        ->and(Markup::tagWith($radio, 'class="inline-flex items-center gap-2"'))->toStartWith('<label')
        ->and(Markup::tagWith($radio, 'class="cursor-pointer text-sm"'))->toStartWith('<span');
});

it('styles form gaps from the form theme', function () {
    $html = Form::make()
        ->fields([Field::make()->label('Email')->input('email')])
        ->actions(Button::make()->label('Save'))
        ->toHtml();

    expect($html)->toContain('grid gap-4')
        ->toContain('flex justify-end gap-2');
});

it('takes the card title size from the card theme', function () {
    $html = Card::make()->title('Billing')->toHtml();

    $title = Markup::tag($html, 'h3');

    expect($title)->toContain('px-4', 'py-2', 'text-lg', 'font-bold');
});
