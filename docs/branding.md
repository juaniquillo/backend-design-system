# Branding on Top of the Design System

[← Back to README](../README.md) · [← Components and Accessibility](components.md) · [Theming and Configuration →](theming.md)

Components are design-driven: every class they wear comes from the active design. Brand
belongs to the page around them. This recipe keeps those two layers apart so a theme
switch changes the components and a rebrand changes the page, without either fighting the
other.

## 1. Brand tokens

Define the palette once as Tailwind theme variables. Tailwind v4 reads `@theme` in the
stylesheet:

```css
/* resources/css/app.css */
@theme {
    --color-brand-50: #eef6ff;
    --color-brand-100: #d9ebff;
    --color-brand-500: #2563eb;
    --color-brand-600: #1d4ed8;
    --color-brand-700: #1e40af;
}
```

That generates the usual utilities: `bg-brand-600`, `text-brand-400`,
`border-brand-200`, `focus-visible:outline-brand-600`.

Tailwind v3: put the same values under `theme.extend.colors.brand` in
`tailwind.config.js`.

## 2. An application theme group

Brand classes that several app components share belong in an app-local theme group,
not in a design folder. Create `resources/views/_themes/tailwind/brand.blade.php`:

```php
<?php

return [
    'mark' => 'text-brand-600 dark:text-brand-400',
    'wordmark' => 'font-semibold tracking-tight text-zinc-900 dark:text-zinc-100',
    'chip' => 'inline-flex items-center rounded-full bg-brand-100 px-2 py-0.5 text-xs font-medium text-brand-700 dark:bg-brand-700 dark:text-brand-50',
];
```

Resolve it with `LocalThemeComponentFactory`, which reads themes from the application's
views while components still come from the package:

```php
use Juaniquillo\BackendComponents\Enums\ComponentEnum;
use Juaniquillo\BackendComponents\Factories\LocalThemeComponentFactory;

echo LocalThemeComponentFactory::make(ComponentEnum::SPAN)
    ->setTheme('brand', 'chip')
    ->setContent('Beta');
```

This is a different mechanism from a design:

| Layer | Resolved by | Changes with the design |
|---|---|---|
| Design system components | The active `Design` and its `ThemeManager` | Yes |
| App-local theme groups | `LocalThemeComponentFactory` (`resources/views/_themes/tailwind`) | No |

Keep the brand group for elements that belong to the page: marks, wordmarks, marketing
chips, chart accents. Do not use it to restyle a `Button` or a `Card`; change the design
theme for that, or the design switch will no longer mean anything.

## 3. The mark, painted with `currentColor`

Ship one monochrome SVG and let CSS paint it. The asset never needs a light and a dark
copy:

```css
/* resources/css/app.css */
.brand-mark {
    display: inline-block;
    inline-size: 1.5rem;
    block-size: 1.5rem;
    background-color: currentColor;
    -webkit-mask: url('/images/mark.svg') center / contain no-repeat;
    mask: url('/images/mark.svg') center / contain no-repeat;
}
```

```blade
<a href="/" class="inline-flex items-center gap-2">
    <span class="brand-mark text-brand-600 dark:text-brand-400" aria-hidden="true"></span>
    <span class="font-semibold tracking-tight">Acme</span>
</a>
```

`background-color: currentColor` follows the text colour, so dark mode, hover and focus
all work through utilities. The span is decorative, so it carries `aria-hidden="true"`;
the wordmark supplies the accessible name.

If the mark has meaning without the wordmark, inline the SVG with
`fill="currentColor"` and give it a `<title>` or an accessible name instead of a mask.

## 4. Who owns what

| Concern | Owner |
|---|---|
| Component structure, spacing, states, dark mode | The design's theme files |
| Neutral surfaces, text and borders inside components | The design's `surface`, `ink` and `line` scales |
| Typography scale and card layout | The design's theme files |
| Brand palette, mark, wordmark, marketing surfaces | The application |
| A brand-shaped component variant used everywhere | A new application design, not an override at the call site |

A design's neutral palette is a design token, not a brand token. Swapping `surface`,
`ink` and `line` restyles the components; the brand palette in `@theme` stays on the
page around them.

A page can wear the brand while the components stay design-driven:

```blade
<section class="bg-brand-50 dark:bg-zinc-950">
    <div class="mx-auto max-w-5xl px-4 py-16">
        <h1 class="text-4xl font-bold tracking-tight text-brand-700 dark:text-brand-100">
            Ship the admin in an afternoon
        </h1>

        {{ Card::make()->title('Billing')->body('Everything you need to start.') }}
    </div>
</section>
```

The heading is a page element with brand classes. The `Card` keeps the active design, so
switching `base` to `base-dual` changes the card and leaves the brand intact.

## Linting

The brand group is not a design, so `design-system:lint` does not inspect it. Keep its
theme values small and self-contained; when a brand colour needs a dark counterpart, add
it in the same string, as `mark` and `chip` do above.
