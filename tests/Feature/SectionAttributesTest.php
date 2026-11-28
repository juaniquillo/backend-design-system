<?php

declare(strict_types=1);

use Juaniquillo\BackendDesignSystem\Components\Card;
use Juaniquillo\BackendDesignSystem\Components\Dialog;
use Juaniquillo\BackendDesignSystem\Components\Text;
use Juaniquillo\BackendDesignSystem\Tests\Support\Markup;

it('puts body and footer attributes on their own section', function () {
    $html = Card::make()
        ->title('Billing')
        ->body('Your plan renews monthly.')
        ->footer('Actions')
        ->bodyAttributes(['data-body' => 'chart', 'class' => 'text-center'])
        ->footerAttributes(['data-footer' => 'actions'])
        ->toHtml();

    $body = Markup::tagWith($html, 'data-body="chart"');
    $foot = Markup::tagWith($html, 'data-footer="actions"');

    expect(substr_count($html, 'data-body="chart"'))->toBe(1)
        ->and(substr_count($html, 'data-footer="actions"'))->toBe(1)
        ->and($body)->toContain('text-center')
        ->and($body)->toContain('px-4 py-3')
        ->and($foot)->toContain('px-4 py-2');
});

it('puts title attributes on the heading of a string title', function () {
    $html = Card::make()
        ->title('Billing')
        ->titleAttributes(['data-title' => 'billing'])
        ->toHtml();

    $title = Markup::tagWith($html, 'data-title="billing"');

    expect(substr_count($html, 'data-title="billing"'))->toBe(1)
        ->and(str_starts_with($title, '<h3'))->toBeTrue()
        ->and($title)->toContain('font-bold')
        ->and($title)->toContain('text-lg');
});

it('puts title attributes on the title section of a component title', function () {
    $html = Card::make()
        ->title(Text::make()->text('Billing'))
        ->titleAttributes(['data-title' => 'billing'])
        ->toHtml();

    $title = Markup::tagWith($html, 'data-title="billing"');

    expect(substr_count($html, 'data-title="billing"'))->toBe(1)
        ->and(str_starts_with($title, '<div'))->toBeTrue()
        ->and($title)->toContain('px-4 py-2')
        ->and($title)->toContain('border-b')
        ->and($title)->not->toContain('border border-zinc-300');
});

it('merges repeated section attribute calls', function () {
    $html = Card::make()
        ->body('Body')
        ->bodyAttributes(['data-a' => '1', 'class' => 'text-center'])
        ->bodyAttributes(['data-b' => '2', 'data-a' => 'replaced'])
        ->toHtml();

    $body = Markup::tagWith($html, 'data-a="replaced"');

    expect(substr_count($html, 'data-a="replaced"'))->toBe(1)
        ->and($body)->toContain('data-b="2"')
        ->and($body)->toContain('text-center');
});

it('keeps section attributes away from the container', function () {
    $html = Card::make()
        ->body('Body')
        ->bodyAttributes(['data-body' => 'chart'])
        ->attributes(['data-container' => 'card'])
        ->toHtml();

    $body = Markup::tagWith($html, 'data-body="chart"');
    $container = Markup::tagWith($html, 'data-container="card"');

    expect($container)->not->toBe('')
        ->and($container)->not->toContain('data-body')
        ->and($body)->not->toContain('data-container');
});

it('renders an empty section attribute array byte-identically', function () {
    $plain = Card::make()->title('Billing')->body('Body')->footer('Footer')->toHtml();

    $empty = Card::make()
        ->title('Billing')
        ->body('Body')
        ->footer('Footer')
        ->titleAttributes([])
        ->bodyAttributes([])
        ->footerAttributes([])
        ->toHtml();

    expect($empty)->toBe($plain);
});

it('adds section attribute hooks to dialogs', function () {
    $html = Dialog::make()
        ->id('delete-account')
        ->title('Delete account')
        ->body('This cannot be undone.')
        ->footer('Actions')
        ->titleAttributes(['data-title' => 'delete'])
        ->bodyAttributes(['data-body' => 'warning'])
        ->footerAttributes(['data-footer' => 'delete'])
        ->toHtml();

    $title = Markup::tagWith($html, 'data-title="delete"');

    expect(substr_count($html, 'data-title="delete"'))->toBe(1)
        ->and(substr_count($html, 'data-body="warning"'))->toBe(1)
        ->and(substr_count($html, 'data-footer="delete"'))->toBe(1)
        ->and(str_starts_with($title, '<h2'))->toBeTrue()
        ->and($title)->toContain('id="delete-account-title"');
});
