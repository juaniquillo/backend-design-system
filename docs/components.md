# Components

[← Back to README](../README.md) · [Theming and Configuration →](theming.md)

Every component starts with `make(?Design $design = null)` and accepts extra HTML or
Livewire attributes through `attributes(array $attributes)`.

## Contents

- [Component reference](#component-reference)
- [Variants and sizes](#variants-and-sizes)
- [Cards and composition](#cards-and-composition)
- [Sections are backend components](#sections-are-backend-components)
- [Stats](#stats)
- [Forms and fields](#forms-and-fields)
- [Alerts](#alerts)
- [Text and headings](#text-and-headings)
- [Links and dividers](#links-and-dividers)
- [Layout](#layout)
- [Disclosure and breadcrumbs](#disclosure-and-breadcrumbs)
- [Tables, dialogs and tabs](#tables-dialogs-and-tabs)
- [Item attributes](#item-attributes)
- [Choice groups](#choice-groups)
- [Extra attributes](#extra-attributes)
- [Accessibility](#accessibility)

## Component reference

| Component | Fluent API |
|---|---|
| `Accordion` | `summary()`, `content()`, `open(bool)` |
| `Alert` | `variant(AlertVariant)`, `title()`, `body()`, `live(bool)` |
| `Badge` | `label()`, `variant(BadgeVariant)` |
| `Breadcrumb` | `items(array)`, `separator(string)` |
| `Button` | `label()`, `variant(ButtonVariant)`, `size(Size)`, `type(string)`, `disabled(bool)`, `loading(bool)` |
| `Card` | `title()`, `body()`, `footer()`, `getTitle()`, `getBody()`, `getFooter()`, `titleLevel(int\|HeadingLevel)` |
| `Checkbox` | `name()`, `value()`, `label()`, `checked(bool)`, `disabled(bool)`, `required(bool)` |
| `ChoiceGroup` | `legend(string)`, `choices(array)`, `error()`, `id(?string)` |
| `Dialog` | `title()`, `body()`, `footer()`, `getTitle()`, `getBody()`, `getFooter()`, `titleLevel(int\|HeadingLevel)`, `open(bool)`, `id(?string)` |
| `Divider` | attributes only |
| `Field` | `label()`, `input()`, `error()`, `id()`, `required(bool)` |
| `Form` | `action()`, `method()`, `fields(array)`, `actions()`, `csrf(bool)`, `methodInput(bool)` |
| `Heading` | `text(string)`, `level(int\|HeadingLevel)` |
| `Inline` | `children(array)`, `space(Size)` |
| `Input` | `type()`, `name()`, `value()`, `placeholder()`, `disabled(bool)`, `required(bool)` |
| `Label` | `text()`, `for()` |
| `Link` | `label()`, `href(string)`, `current(bool)`, `external(bool)` |
| `Radio` | `name()`, `value()`, `label()`, `checked(bool)`, `disabled(bool)`, `required(bool)` |
| `Select` | `name()`, `options(array)`, `value()`, `disabled(bool)`, `required(bool)` |
| `Stack` | `children(array)`, `space(Size)` |
| `Stat` | `label(string)`, `value(string)`, `delta(string, Trend)`, `size(Size)` |
| `Table` | `headers(array)`, `rows(array)`, `footer(array)`, `caption()`, `empty()` |
| `Tabs` | `items(array)`, `ariaLabel(string)` |
| `Text` | `text(string)`, `size(Size)`, `inline(bool)` |
| `Textarea` | `name()`, `rows(int)`, `value()`, `placeholder()`, `disabled(bool)`, `required(bool)` |

## Variants and sizes

```php
use Juaniquillo\BackendDesignSystem\Components\Badge;
use Juaniquillo\BackendDesignSystem\Components\Button;
use Juaniquillo\BackendDesignSystem\Theme\BadgeVariant;
use Juaniquillo\BackendDesignSystem\Theme\ButtonVariant;
use Juaniquillo\BackendDesignSystem\Theme\Size;

Button::make()->label('Delete')->variant(ButtonVariant::Danger);
Button::make()->label('Small')->size(Size::Sm);
Button::make()->label('Disabled')->disabled();
Button::make()->label('Saving')->loading();

Badge::make()->label('Active')->variant(BadgeVariant::Success);
```

`Button::loading()` also disables the button and adds `aria-busy="true"`.
`Button::type()` defaults to `button`; set `type('submit')` when it submits a form.

| Enum | Cases |
|---|---|
| `ButtonVariant` | `Default`, `Primary`, `Secondary`, `Danger`, `Ghost` |
| `BadgeVariant` | `Default`, `Success`, `Info`, `Warning`, `Danger` |
| `AlertVariant` | `Info`, `Success`, `Warning`, `Danger` |
| `HeadingLevel` | `H1`, `H2`, `H3`, `H4`, `H5`, `H6` |
| `Size` | `Sm`, `Md`, `Lg` |
| `State` | `Disabled`, `Loading`, `Current` |

## Cards and composition

Slots take strings, design components or backend components, so a component nests
inside another without `component()`:

`Card::titleLevel()` defaults to 3 and accepts a `HeadingLevel` case or an integer clamped
to the six HTML levels.

```php
use Juaniquillo\BackendDesignSystem\Components\Card;
use Juaniquillo\BackendDesignSystem\Components\Button;

echo Card::make()
    ->title('Billing')
    ->body('Your plan renews on the first of every month.')
    ->footer(Button::make()->label('Manage'));
```

`component()` remains available when you need the underlying backend component's
full API (attributes, themes, Livewire) before a slot takes it.

The bundled designs lay the card out as a full-height column: the container is
`flex h-full flex-col`, the body centres its content with `my-auto`, and the footer stays
at the bottom with `mt-auto`. Cards sharing a grid row stretch to equal height and share
a footer baseline. A card without free space renders as before.

## Sections are backend components

`Card` and `Dialog` expose their sections as real backend components, so the full
backend API is available on each part:

```php
use Juaniquillo\BackendDesignSystem\Components\Card;

$card = Card::make()
    ->title('Revenue')
    ->body($chart)
    ->footer('Updated hourly');

$card->getBody()
    ->setAttribute('class', 'text-center')
    ->setAttribute('x-show', 'expanded');

$card->getFooter()
    ->setTheme('card', 'body', overwrite: true);
```

- `getTitle()` returns the element that carries the title: the generated heading for a
  string title, the title section for a component title. It returns `null` before a
  title is set.
- `getBody()` and `getFooter()` return their sections, and always return the same
  instance before and after rendering.
- `title()`, `body()` and `footer()` are content sugar: they replace the section
  content. The getters return the live component, where `setContent()` appends.
- A section renders only when it has content. Fetching `getFooter()` to style it does
  not add an empty footer.
- Call `title()` before styling `getTitle()`. `titleLevel()` rebuilds a string title
  and keeps its attributes and themes.
- Overrides use the backend API: `setTheme('card', 'body', overwrite: true)` replaces
  the section's variant instead of merging.

Dialog uses the same getters. Its generated title id wins over a manual id so
`aria-labelledby` stays valid.

## Stats

`Stat` renders a single headline number with a label and an optional change. It is
composed from `<dl>`, `<dt>` and `<dd>`, so assistive technology reads "Revenue: 12,340".
The label comes first in the DOM and the reverse flex column puts the value on top
visually. `label()` and `value()` accept a string, a design component or a backend
component.

```php
use Juaniquillo\BackendDesignSystem\Components\Stat;
use Juaniquillo\BackendDesignSystem\Theme\Size;
use Juaniquillo\BackendDesignSystem\Theme\Trend;

Stat::make()
    ->label('Revenue')
    ->value('$12,340')
    ->delta('12.5%', Trend::Up)
    ->size(Size::Lg);
```

`Trend::Up`, `Trend::Down` and `Trend::Flat` select the delta colour and the visually
hidden word (`increase`, `decrease`, `no change`). The arrow is `aria-hidden`, so the
direction never depends on colour alone. `size()` changes the value only; the label and
delta keep their scale.

A grid of stats reads well inside cards:

```php
Inline::make()->children([
    Card::make()->body(Stat::make()->label('Revenue')->value('$12,340')),
    Card::make()->body(Stat::make()->label('Churn')->value('1.8%')),
]);
```

## Forms and fields

`Field::input()` accepts a control name, a design component or a built backend
component. `Field` owns the label/control association, so it writes `id`, `for`,
`required` and the error `aria` attributes onto the control you give it.

```php
use Juaniquillo\BackendDesignSystem\Components\Checkbox;
use Juaniquillo\BackendDesignSystem\Components\Field;
use Juaniquillo\BackendDesignSystem\Components\Form;
use Juaniquillo\BackendDesignSystem\Components\Button;

echo Form::make()
    ->action('/subscribe')
    ->method('post')
    ->fields([
        Field::make()->label('Email')->input('email')->required(),
        Checkbox::make()->name('terms')->label('I accept the terms')->required(),
    ])
    ->actions(Button::make()->label('Subscribe')->type('submit'));
```

`Form` does not emit Laravel's CSRF field or `_method` input by default. Opt in when you
want them:

```php
Form::make()->csrf()->methodInput();
```

For POST forms in a Laravel app, call `csrf()`; without the token Laravel rejects the
request with 419. `methodInput()` emits the hidden `_method` field needed for PUT, PATCH
and DELETE.

## Alerts

```php
use Juaniquillo\BackendDesignSystem\Components\Alert;
use Juaniquillo\BackendDesignSystem\Theme\AlertVariant;

echo Alert::make()
    ->variant(AlertVariant::Danger)
    ->title('Export failed')
    ->body('The file could not be generated.')
    ->live();
```

`live()` adds `role="alert"` for warning and danger alerts, and `role="status"` for the
others. Leave it off for alerts that are already on the page at load. A string title and
body use the `alert.title` and `alert.body` theme keys; a component brings its own theme.

## Text and headings

```php
use Juaniquillo\BackendDesignSystem\Components\Heading;
use Juaniquillo\BackendDesignSystem\Components\Text;
use Juaniquillo\BackendDesignSystem\Theme\HeadingLevel;
use Juaniquillo\BackendDesignSystem\Theme\Size;

Heading::make()->text('Billing')->level(HeadingLevel::H2);
Text::make()->text('Your plan renews monthly.')->size(Size::Sm);
Text::make()->text('Inline note')->inline();
```

`Text` renders a paragraph by default and a span when `inline()` is set. `Heading`
renders `h1` through `h6`; `level()` accepts a `HeadingLevel` case or an integer clamped
to that range.

## Links and dividers

```php
use Juaniquillo\BackendComponents\Enums\ComponentEnum;
use Juaniquillo\BackendComponents\Factories\ComponentFactory;
use Juaniquillo\BackendDesignSystem\Components\Divider;
use Juaniquillo\BackendDesignSystem\Components\Link;

Link::make()->label('Documentation')->href('/docs');
Link::make()->label('Documentation')->href('/docs')->current();
Link::make()->label('External')->href('https://example.com')->external();

// Icon + text without hand-written HTML: the label takes a component.
Link::make()
    ->label(
        ComponentFactory::make(ComponentEnum::SPAN)->setContents([
            ComponentFactory::make(ComponentEnum::SPAN)->setAttribute('class', 'icon-mask'),
            ' Documentation',
        ]),
    )
    ->href('/docs');

Divider::make();
```

`Link::label()`, `Button::label()`, `Badge::label()`, `Checkbox::label()` and
`Radio::label()` accept a string, a design component or a backend component. A string is
rendered exactly as before (and still escaped); a component renders its markup inside the
element, so an icon span and text need no hand-written HTML.

Current links receive `aria-current="page"`. External links receive
`target="_blank"` and `rel="noopener noreferrer"`.

## Layout

```php
use Juaniquillo\BackendDesignSystem\Components\Button;
use Juaniquillo\BackendDesignSystem\Components\Inline;
use Juaniquillo\BackendDesignSystem\Components\Stack;
use Juaniquillo\BackendDesignSystem\Components\Text;
use Juaniquillo\BackendDesignSystem\Theme\Size;

Stack::make()
    ->space(Size::Sm)
    ->children([
        Text::make()->text('First'),
        Text::make()->text('Second'),
    ]);

Inline::make()
    ->space(Size::Sm)
    ->children([
        Button::make()->label('Cancel'),
        Button::make()->label('Save'),
    ]);
```

## Disclosure and breadcrumbs

```php
use Juaniquillo\BackendDesignSystem\Components\Accordion;
use Juaniquillo\BackendDesignSystem\Components\Breadcrumb;

Accordion::make()
    ->summary('Shipping details')
    ->content('Ships in two business days.')
    ->open();

Breadcrumb::make()
    ->separator('›')
    ->items([
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'Billing', 'href' => '/billing'],
        ['label' => 'Invoices'],
    ]);
```

`Accordion` uses native `<details>`/`<summary>`, so no JavaScript is required. The last
breadcrumb item is the current page. `separator()` changes the glyph; its styling comes
from the `separator` theme key.

## Tables, dialogs and tabs

```php
use Juaniquillo\BackendDesignSystem\Components\Badge;
use Juaniquillo\BackendDesignSystem\Components\Button;
use Juaniquillo\BackendDesignSystem\Components\Dialog;
use Juaniquillo\BackendDesignSystem\Components\Table;
use Juaniquillo\BackendDesignSystem\Components\Tabs;
use Juaniquillo\BackendDesignSystem\Theme\BadgeVariant;

Table::make()
    ->caption('Team members')
    ->headers(['Name', 'Status'])
    ->rows([
        ['Alice', Badge::make()->label('Active')->variant(BadgeVariant::Success)],
    ])
    ->empty('No members found.');

Dialog::make()
    ->id('delete-account')
    ->title('Delete account')
    ->body('This action cannot be undone.')
    ->footer(Button::make()->label('Confirm'))
    ->open();

Tabs::make()->items([
    ['label' => 'General', 'href' => '/settings', 'current' => true],
    ['label' => 'Billing', 'href' => '/settings/billing'],
]);
```

`Table` renders `<th scope="col">` headers and spans its `empty()` row across all header
columns when `rows` is empty. `Dialog` renders a native `<dialog>` element and wires
`aria-labelledby` when both `id` and `title` are given. `Tabs` renders a navigation list
with `aria-current="page"` on the active tab.

## Item attributes

`Tabs` and `Breadcrumb` accept an optional `attributes` array on each item. The attributes
land on the generated `<a>` or `<span>` after `href`, `aria-current` and the theme, so
consumer attributes win on collision. `Breadcrumb` never puts them on the separator.
Both accept a component as the item label, so an icon can sit inside a tab or crumb.

```php
use Juaniquillo\BackendDesignSystem\Components\Breadcrumb;
use Juaniquillo\BackendDesignSystem\Components\Tabs;

Tabs::make()->items([
    ['label' => 'All', 'href' => '#all', 'current' => true,
        'attributes' => ['x-on:click.prevent' => "tab = 'all'", 'data-tab' => 'all']],
]);

Breadcrumb::make()->items([
    ['label' => 'Home', 'href' => '/', 'attributes' => ['data-crumb' => 'home']],
    ['label' => 'Current'],
]);
```

`Table` accepts `Juaniquillo\BackendComponents\Utils\CellBag` in `headers`, `rows` and
`footer`. The bag `content` renders like any other cell, `attributes` land on the `<th>`
or `<td>` last, and `theme` is resolved with `setThemes()` through the design theme
manager. Rows also accept `['cells' => [...], 'attributes' => [...]]`, with the attributes
on the `<tr>`; plain numeric rows keep working as before.

```php
use Juaniquillo\BackendComponents\Utils\CellBag;
use Juaniquillo\BackendDesignSystem\Components\Table;

Table::make()
    ->headers(['Name', new CellBag(content: 'Role', attributes: ['data-head' => 'role'])])
    ->rows([
        ['Alice', new CellBag(content: 'Admin', attributes: ['data-cell' => 'role'])],
        ['cells' => ['Bob', 'Editor'], 'attributes' => ['data-row' => 'bob']],
    ]);
```

`CellBag` content is `int|string|BackendComponent`, so a design component such as `Badge`
must be passed through `->component()` before going in a bag.

## Choice groups

```php
use Juaniquillo\BackendDesignSystem\Components\ChoiceGroup;
use Juaniquillo\BackendDesignSystem\Components\Radio;

ChoiceGroup::make()
    ->legend('Plan')
    ->choices([
        Radio::make()->name('plan')->value('free')->label('Free'),
        Radio::make()->name('plan')->value('pro')->label('Pro'),
    ])
    ->id('plan')
    ->error('Choose a plan.');
```

`ChoiceGroup` wraps its choices in a `<fieldset>` with a `<legend>`, and wires the error
to the fieldset when an `id` is provided.

## Extra attributes

`attributes()` merges HTML and Livewire attributes onto the primary element:

```php
Button::make()
    ->label('Save')
    ->attributes(['wire:click' => 'save', 'data-test' => 'save-button']);
```

The contract is stable and applies to every component:

- Theme classes and the classes you pass always combine; yours come first, then the
  theme's.
- Calling `attributes()` twice merges the arrays; the later value wins for the same key.
- Two `class` values do not concatenate across calls. Pass one `class` string per
  element when you need several utilities, or put the second set on a section getter
  or item hook.

`attributes()` styles the primary element. For styling inside a component, use
`getBody()` / `getFooter()` / `getTitle()` on `Card`/`Dialog` and the item `attributes`
on `Tabs`/`Breadcrumb`/`Table` rather than reaching for the container.

## Accessibility

- `Field` associates its label and control through `for`/`id`, and wires `required`,
  `aria-invalid` and `aria-describedby` when you pass an error.
- `Checkbox` and `Radio` wrap their input in a label, so the text is part of the click
  target.
- `ChoiceGroup` wraps grouped choices in a `<fieldset>` with a `<legend>` and wires its
  error to the fieldset.
- `Link::current()` and active `Tabs` items add `aria-current="page"`, and external links
  add a safe `rel`.
- `Accordion` uses native `<details>`/`<summary>`, so disclosure works without JavaScript.
- `Dialog` uses native `<dialog>` and wires `aria-labelledby` when given both an `id` and
  a `title`.
- `Table` adds `scope="col"` to every header cell and spans its `empty()` row across the
  header columns.
- `Alert::live()` produces the correct live region role.
- `Stat` renders `<dl>`/`<dt>`/`<dd>`, keeps the label first in the DOM, and gives the
  delta a hidden direction word, so the trend is never colour-only.
- `required` and `disabled` are rendered as real HTML attributes, not just visual
  state.
- `Button::loading()` disables the button and adds `aria-busy="true"`.

The package does not read Laravel's validation error bag automatically. Pass the error
text to `Field::error()`.
