<?php

declare(strict_types=1);

use Juaniquillo\BackendDesignSystem\Components\Badge;
use Juaniquillo\BackendDesignSystem\Components\Card;
use Juaniquillo\BackendDesignSystem\Components\Dialog;
use Juaniquillo\BackendDesignSystem\Components\Text;
use Juaniquillo\BackendDesignSystem\Tests\Support\Markup;
use Juaniquillo\BackendDesignSystem\Theme\HeadingLevel;

it('returns the same footer every time', function () {
    $card = Card::make()->footer('Actions');
    $footer = $card->getFooter();

    expect($card->getFooter())->toBe($footer)
        ->and($footer->getContents())->toBe(['Actions']);

    $card->component();

    expect($card->getFooter())->toBe($footer);
});

it('styles the footer through the backend API', function () {
    $card = Card::make()->footer('Actions');

    $card->getFooter()
        ->setAttribute('data-test', 'footer')
        ->setTheme('card', 'body', overwrite: true);

    $tag = Markup::tagWith($card->toHtml(), 'data-test="footer"');

    expect($tag)->toContain('my-auto')
        ->and($tag)->not->toContain('mt-auto')
        ->and($tag)->not->toContain('border-t');
});

it('renders footer content from the sugar and the getter exactly once', function () {
    $sugar = Card::make()->footer('Actions')->toHtml();
    $getter = Card::make()->getFooter()->setContent('Actions')->toHtml();

    expect(substr_count($sugar, 'Actions'))->toBe(1)
        ->and(substr_count($getter, 'Actions'))->toBe(1)
        ->and(substr_count($getter, 'mt-auto'))->toBe(1);
});

it('does not render a footer with no content', function () {
    $card = Card::make();
    $card->getFooter()->setAttribute('data-empty', '1');

    $html = $card->toHtml();

    expect($html)->not->toContain('data-empty')
        ->and($html)->not->toContain('mt-auto');
});

it('returns the element that carries the title', function () {
    expect(Card::make()->getTitle())->toBeNull();

    $heading = Card::make()->title('Billing')->getTitle();

    expect($heading)->not->toBeNull()
        ->and($heading->toHtml())->toContain('<h3');

    $section = Card::make()
        ->title(Text::make()->text('Billing'))
        ->getTitle();

    expect($section)->not->toBeNull()
        ->and($section->toHtml())->toContain('<div');
});

it('rebuilds a string title without losing its styling', function () {
    $card = Card::make()->title('Billing');

    $card->getTitle()
        ->setAttribute('data-title', 'billing')
        ->setTheme('text', 'sm', overwrite: true);

    $card->titleLevel(HeadingLevel::H1);

    $tag = Markup::tagWith($card->toHtml(), 'data-title="billing"');

    expect(str_starts_with($tag, '<h1'))->toBeTrue()
        ->and($tag)->toContain('text-sm');
});

it('overrides the card radius without touching a footer badge', function () {
    $badge = Badge::make()->label('New')->component();
    $card = Card::make()->footer($badge)->component();

    $card->setTheme('radius', 'lg', overwrite: true);

    $html = $card->toHtml();
    $badgeHtml = $badge->toHtml();

    expect($html)->toContain('rounded-lg')
        ->and($badgeHtml)->toContain('rounded-sm')
        ->and($badgeHtml)->not->toContain('rounded-lg');
});

it('exposes dialog sections and wires the title id', function () {
    $dialog = Dialog::make()
        ->id('delete-account')
        ->title('Delete account')
        ->body('This cannot be undone.')
        ->footer('Actions');

    $dialog->getBody()->setAttribute('data-body', 'warning');
    $dialog->getFooter()->setAttribute('data-footer', 'actions');

    $html = $dialog->toHtml();
    $title = Markup::tagWith($html, 'id="delete-account-title"');

    expect(str_starts_with($title, '<h2'))->toBeTrue()
        ->and($html)->toContain('aria-labelledby="delete-account-title"')
        ->and($html)->toContain('data-body="warning"')
        ->and($html)->toContain('data-footer="actions"');
});

it('replaces footer content on every call', function () {
    $html = Card::make()->footer('first')->footer('second')->toHtml();

    expect(substr_count($html, 'second'))->toBe(1)
        ->and($html)->not->toContain('first');
});
