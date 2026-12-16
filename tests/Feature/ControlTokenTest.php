<?php

declare(strict_types=1);

use Juaniquillo\BackendDesignSystem\Components\Accordion;
use Juaniquillo\BackendDesignSystem\Components\Alert;
use Juaniquillo\BackendDesignSystem\Components\Badge;
use Juaniquillo\BackendDesignSystem\Components\Breadcrumb;
use Juaniquillo\BackendDesignSystem\Components\Button;
use Juaniquillo\BackendDesignSystem\Components\Checkbox;
use Juaniquillo\BackendDesignSystem\Components\ChoiceGroup;
use Juaniquillo\BackendDesignSystem\Components\Input;
use Juaniquillo\BackendDesignSystem\Components\Link;
use Juaniquillo\BackendDesignSystem\Components\Radio;
use Juaniquillo\BackendDesignSystem\Components\Select;
use Juaniquillo\BackendDesignSystem\Components\Table;
use Juaniquillo\BackendDesignSystem\Components\Tabs;
use Juaniquillo\BackendDesignSystem\Components\Textarea;
use Juaniquillo\BackendDesignSystem\Designs\Design;
use Juaniquillo\BackendDesignSystem\Theme\Size;

dataset('control designs', [
    'base' => ['base', [
        'default' => ['bg-white', 'text-black', 'border-zinc-400', 'hover:bg-zinc-100'],
        'primary' => ['bg-zinc-900', 'text-white', 'hover:bg-zinc-700'],
        'secondary' => ['bg-zinc-200', 'text-black', 'hover:bg-zinc-300'],
        'ghost' => ['text-black', 'hover:bg-zinc-100'],
        'badge' => ['bg-zinc-200', 'text-black'],
        'field' => ['text-black'],
        'accent' => ['accent-zinc-900'],
    ]],
    'base-dark' => ['base-dark', [
        'default' => ['bg-zinc-900', 'text-zinc-100', 'border-zinc-700', 'hover:bg-zinc-800'],
        'primary' => ['bg-zinc-100', 'text-black', 'hover:bg-white'],
        'secondary' => ['bg-zinc-800', 'text-zinc-100', 'hover:bg-zinc-700'],
        'ghost' => ['text-zinc-100', 'hover:bg-zinc-800'],
        'badge' => ['bg-zinc-800', 'text-zinc-100'],
        'field' => ['text-zinc-100'],
        'accent' => ['accent-zinc-100'],
    ]],
    'base-dual' => ['base-dual', [
        'default' => ['bg-white', 'dark:bg-zinc-900', 'text-black', 'dark:text-zinc-100', 'border-zinc-300', 'dark:border-zinc-700', 'hover:bg-zinc-100', 'dark:hover:bg-zinc-800'],
        'primary' => ['bg-zinc-900', 'dark:bg-zinc-100', 'text-white', 'dark:text-black', 'hover:bg-zinc-700', 'dark:hover:bg-white'],
        'secondary' => ['bg-zinc-200', 'dark:bg-zinc-800', 'text-black', 'dark:text-zinc-100', 'hover:bg-zinc-300', 'dark:hover:bg-zinc-700'],
        'ghost' => ['text-black', 'dark:text-zinc-100', 'hover:bg-zinc-100', 'dark:hover:bg-zinc-800'],
        'badge' => ['bg-zinc-200', 'dark:bg-zinc-800', 'text-black', 'dark:text-zinc-100'],
        'field' => ['text-black', 'dark:text-zinc-100'],
        'accent' => ['accent-zinc-900', 'dark:accent-zinc-100'],
    ]],
]);

it('takes button and badge neutrals from the palette tokens', function (string $designKey, array $expected) {
    config(['backend-design-system.default' => $designKey]);

    $this->app->forgetInstance(Design::class);

    $design = $this->app->make(Design::class);

    $buttons = [
        'default' => Button::make($design)->label('Default'),
        'primary' => Button::make($design)->label('Primary')->variant(Button::PRIMARY),
        'secondary' => Button::make($design)->label('Secondary')->variant(Button::SECONDARY),
        'ghost' => Button::make($design)->label('Ghost')->variant(Button::GHOST),
    ];

    foreach ($buttons as $key => $button) {
        expect($button->toHtml())->toContain(...$expected[$key]);
    }

    expect(Badge::make($design)->label('New')->toHtml())->toContain(...$expected['badge'])
        ->and(Input::make($design)->name('email')->toHtml())->toContain(...$expected['field'])
        ->and(Checkbox::make($design)->name('terms')->label('Accept')->toHtml())->toContain(...$expected['accent'])
        ->and(Radio::make($design)->name('plan')->value('free')->label('Free')->toHtml())->toContain(...$expected['accent']);
})->with('control designs');

it('keeps semantic badge variants out of the neutral roles', function () {
    $html = Badge::make()->label('Fail')->variant(Badge::DANGER)->toHtml();

    expect($html)->toContain('bg-red-100')
        ->not->toContain('bg-zinc-200');
});

it('uses the control scale for fields and buttons', function () {
    $html = Input::make()->name('email')->toHtml()
        .Select::make()->name('country')->options(['es' => 'Spain'])->toHtml()
        .Textarea::make()->name('notes')->toHtml()
        .Button::make()->label('Small')->size(Size::Sm)->toHtml()
        .Button::make()->label('Large')->size(Size::Lg)->toHtml();

    expect($html)->toContain('px-3 py-2', 'px-2 py-1', 'px-4 py-2');
});

it('completes the weight token wiring', function () {
    $accordion = Accordion::make()->summary('Details')->content('Hidden')->toHtml();
    $alert = Alert::make()->title('Careful')->body('Body')->toHtml();
    $breadcrumb = Breadcrumb::make()->items([
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'Current'],
    ])->toHtml();
    $choice = ChoiceGroup::make()
        ->legend('Plan')
        ->choices([Radio::make()->name('plan')->value('free')->label('Free')])
        ->toHtml();
    $link = Link::make()->label('Docs')->href('/docs')->current()->toHtml();
    $table = Table::make()->headers(['Name'])->rows([['Alice']])->footer(['Total'])->toHtml();
    $tabs = Tabs::make()
        ->items([['label' => 'General', 'href' => '/settings', 'current' => true]])
        ->toHtml();

    expect($accordion)->toContain('font-medium')
        ->and($alert)->toContain('font-bold')
        ->and($breadcrumb)->toContain('font-medium')
        ->and($choice)->toContain('font-medium')
        ->and($link)->toContain('font-semibold')
        ->and($table)->toContain('font-semibold', 'font-medium')
        ->and($tabs)->toContain('font-medium');
});
