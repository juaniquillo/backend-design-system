# Changelog

All notable changes to `backend-design-system` will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [v0.12.1] - 2026-12-25

### Changed

- Requires `juaniquillo/base-backend-component: ^0.2.0` (constraint-only; no API changes).

## [v0.12.0] - 2026-12-24

### Changed (breaking)

- Requires PHP `^8.4` (PHP 8.3 is no longer supported).
- Requires `juaniquillo/laravel-backend-component: ^0.13.0`.
- Source modernized with Rector's PHP 8.4 rule set.

## [v0.11.0] - 2026-12-15

### Changed (breaking)

- `ButtonVariant`, `BadgeVariant` and `AlertVariant` are removed. Component-specific variants are now constants on the component: `Button::DEFAULT`, `PRIMARY`, `SECONDARY`, `DANGER`, `GHOST`; `Badge::DEFAULT`, `SUCCESS`, `INFO`, `WARNING`, `DANGER`; `Alert::INFO`, `SUCCESS`, `WARNING`, `DANGER`. `variant()` accepts a string and throws `InvalidArgumentException` on an unknown value. Migration: `ButtonVariant::Primary` becomes `Button::PRIMARY`, and the same for the other two components.
- Theme files that key on the removed enums must switch to the component constants.

### Added

- `accent` design scale with a single `default` variant for checkbox and radio accents.
- Checkboxes and radios take their accent from the `accent` scale.
- `Input`, `Select` and `Textarea` take their text colour from `ink.on-surface`; `base` fields now carry an explicit `text-black`.

### Migration

- Application designs need `accent.blade.php` and must update button, badge and alert theme keys from the removed enums to the component constants.

## [v0.10.0] - 2026-12-12

### Added

- `control` design scale, keyed by `Size`, with `sm`, `md` and `lg` padding shared by buttons and fields.
- `surface` gains `inverse`, `muted`, `hover-raised`, `hover-inverse` and `hover-muted`; `ink` gains `inverse` and `on-surface`; `line` gains `control`. Default, primary, secondary and ghost buttons plus the default badge now take their neutral colours from these scales.
- The remaining inline weights in `Accordion`, `Alert`, `Breadcrumb`, `ChoiceGroup`, `Link`, `Table` and `Tabs` now use the `weight` token.

### Migration

- Application designs need `control.blade.php` and the new `surface`, `ink` and `line` keys. `design-system:lint` reports the missing file and keys.
- `button.size.*` no longer carries padding, and the neutral button and badge variants no longer carry their own `zinc-*` classes. The components compose them from the scales; visual output is unchanged for the bundled designs.

## [v0.9.0] - 2026-12-12

### Added

- `focus` design token with a single `default` variant. It adds a keyboard-only `focus-visible` ring with a surface-contrasting offset to `Button`, `Input`, `Select`, `Textarea`, `Link`, `Checkbox`, `Radio`, `Accordion`, and the focusable links in `Tabs` and `Breadcrumb`.
- The ring adapts to each design: dark rings on light surfaces, light rings on dark surfaces, and both in `base-dual`. `Tabs` and `Breadcrumb` only focus their links, not the current `<span>`.

### Migration

- Application designs need `focus.blade.php`; copy it from a bundled design and adjust the ring and offset colours. `design-system:lint` reports the missing file.

## [v0.8.0] - 2026-12-11

### Added

- `surface`, `ink` and `line` design tokens. They split the neutral palette by role: `surface` owns backgrounds (`raised`, `sunken`, `sunken-soft`, `hover`), `ink` owns text (`strong`, `body`, `muted`, `faint`, `hover-strong`) and `line` owns borders (`default`, `strong`, `hover`, `divider`, `accent`).
- `Card`, `Dialog`, `Table`, `Accordion`, `Input`, `Select`, `Textarea`, `Divider`, `Heading`, `Stat`, `Tabs`, `Breadcrumb`, `ChoiceGroup` and `Link` now take their passive chrome from those scales. Semantic colours stay in the component themes, and buttons and badge defaults keep their own neutral variants.

### Migration

- Application designs need `surface.blade.php`, `ink.blade.php` and `line.blade.php`. Copy them from a bundled design and adjust the palette. `design-system:lint` reports the missing files and keys.
- No visual change is intended for the bundled designs: the token values reproduce the classes that used to sit inline in the component theme files. Input text colours remain in the `input`, `select` and `textarea` themes.

## [v0.7.0] - 2026-12-08

### Changed (breaking)

- `Card` and `Dialog` no longer expose `titleAttributes()`, `bodyAttributes()` or `footerAttributes()`. Their sections are backend components now: `getTitle()`, `getBody()` and `getFooter()` return the live element, so migration is `->bodyAttributes([...])` becomes `$card->getBody()->setAttributes([...])`. Overrides use `setTheme('card', 'body', overwrite: true)`, not a wrapper method.
- `DesignComponent::component()` narrows to `MainBackendComponent` on normal components, so `$card->component()->setTheme(...)` works without an `instanceof` check. `Stat` keeps the interface return type through `IsElementComponent`, because its `<dl>` root is not a `MainBackendComponent`.

### Added

- `Card::getTitle()`, `Card::getBody()`, `Card::getFooter()`, with the same getters on `Dialog`. Getters return the same cached instance before and after rendering.
- `title()` / `body()` / `footer()` stay as content sugar and replace the section content.
- Sections render only when they have content, so fetching a getter to style it does not add an empty element.
- `titleLevel()` rebuilds an existing string title and keeps its attributes and themes.
- `weight` and `shadow` design tokens. `weight` replaces inline font weights in headings, labels, badges, stats and card/dialog titles. `shadow` gives cards and dialogs portable elevation, with `sm` on cards and `lg` on dialogs.

### Changed (visual)

- All three designs now ship a real radius scale: `none` is `rounded-none`, `sm` is `rounded-sm`, `md` is `rounded-md`, `lg` is `rounded-lg` and `full` is `rounded-full`. Buttons, cards, badges and inputs in `base` and `base-dark` are rounded now instead of square. Application designs need the `lg` key added to their `radius` file.
- `base-dark` and `base-dual` now elevate cards with `shadow-sm` and dialogs with `shadow-lg`. `base` stays flat and maps the whole shadow scale to `shadow-none`. Application designs need `weight.blade.php` and `shadow.blade.php`; copy them from a bundled design and adjust the values.

## [v0.6.0] - 2026-11-30

### Changed (breaking)

- The `foot` theme key is now `footer` in `card`, `dialog` and `table`. It matches `footer()` and `footerAttributes()`. App-owned themes must rename the key; `design-system:lint` reports it as missing.
- `Size` values are bare tokens (`sm`, `md`, `lg`), so the shared `text` and `space` scales use them directly. Component theme files keep `size.sm`-style keys, and components add that prefix. A theme file that used `Size::Sm->value` as a key must use the literal `'size.sm'`.
- `Tabs::label()` is now `Tabs::ariaLabel()`. It names the navigation landmark; `items()` holds the visible labels.
- `Card::titleLevel()` and `Dialog::titleLevel()` accept a `HeadingLevel` case as well as an integer.
- Breadcrumb item labels accept a design or backend component, matching `Tabs`. `Breadcrumb::separator()` changes the glyph.
- `Stat::label()` and `Stat::value()` accept a component; `delta()` stays a string.
- Card and dialog title size, checkbox and radio label size and gap, form gaps, and alert title and body now come from their component theme files instead of the shared `text` and `space` scales. App-owned designs must add `text-lg` to `card.title` and `dialog.title`, the label size and gap to `checkbox` and `radio`, the gaps to `form`, and the `title` and `body` keys to `alert`. The bundled alert body now renders `text-sm`.

## [v0.5.0] - 2026-11-28

### Changed (visual)

- The bundled `base`, `base-dark` and `base-dual` cards are now full-height columns: `container` adds `flex h-full flex-col`, `body` adds `my-auto` and `foot` adds `mt-auto`. Cards sharing a grid row stretch to equal height, the body centres in the free space and the footer stays at the bottom. A card without free space looks the same as before. Published or app-owned copies keep the old layout until the three classes are added.
- The bundled designs use a page heading ladder: `h1` is `text-4xl ... lg:text-5xl`, `h2` is `text-2xl ... lg:text-3xl`, `h3`/`h4` step down to `text-lg`/`text-base`, and `h5`/`h6` become small uppercase kickers. Page titles dominate and small headings stop competing with body copy. Card titles keep their own size; the ladder applies to `Heading` only.
- `DesignComponent::component()` now advertises `BackendComponent`, the interface it always implemented, instead of the narrower `MainBackendComponent`. Built-in components still return a `MainBackendComponent` at runtime, so `attributes()`, themes and Livewire keep working; only the static return type is wider. This lets `Stat` render native list elements through the internal `Element` component.
- Application designs need a `stat` theme file after this release. `design-system:lint` reports it as missing until it is added; copy the bundled `stat.blade.php` and adjust the colours.

### Added

- `Card::titleAttributes()`, `Card::bodyAttributes()` and `Card::footerAttributes()`, with the same hooks on `Dialog`, so one section can take attributes without changing the shared theme. A string title puts its attributes on the heading; a component title puts them on the title section.
- `design-system:lint`, backed by `Juaniquillo\BackendDesignSystem\Theme\ThemeLinter`, to check theme files for missing files or variants against a reference design, malformed values, `dark:` classes in light-only designs and colour utilities without a dark counterpart. Errors fail the command; warnings fail under `--strict`.
- `DesignResolver`, which resolves any configured design and lists them, instead of only the default.
- `docs/branding.md`, covering brand tokens, app-local theme groups, a `currentColor` mark and the boundary between the design and the page.
- `docs/components.md` now documents the attribute merge contract and the section hooks.
- `Stat` for headline figures, with `<dl>`/`<dt>`/`<dd>` semantics, a label, a value, an optional delta and `size()`.
- `Trend` (`Up`, `Down`, `Flat`) selects the delta colour and adds a visually hidden direction word, so the trend never depends on colour alone.
- A `stat` theme group in `base`, `base-dark` and `base-dual`.

## [v0.4.0] - 2026-11-27

### Added

- Component labels on `Link`, `Button`, `Badge`, `Checkbox` and `Radio`: `label()` accepts a string, a design component or a backend component, so an icon and text render without hand-written HTML. Strings render exactly as before.

## [v0.3.0] - 2026-11-26

### Added

- Per-item `attributes` on `Tabs` and `Breadcrumb`, applied to the generated `<a>` or `<span>` after `href`, `aria-current` and the theme.
- `CellBag` cells in `Table` headers, rows and footer, with attributes and design-system themes on the `<th>` or `<td>`, plus `['cells' => [...], 'attributes' => [...]]` rows with attributes on the `<tr>`.

## [v0.2.1] - 2026-11-24

### Changed

- Split the component, accessibility and theming documentation out of `README.md` into `docs/components.md` and `docs/theming.md`.

## [v0.2.0] - 2026-11-23

### Added

- `Table`, `Dialog` and `Tabs` components, with theme files for all three bundled designs.

## [v0.1.0] - 2026-11-22

### Added

- `juaniquillo/laravel-backend-component` and `juaniquillo/base-backend-component` as direct dependencies.
- `config/backend-design-system.php`, published under the `backend-design-system-config` tag.
- Bundled `base`, `base-dark` and `base-dual` designs, with theme managers and publishable theme files under `backend-design-system-themes`.
- A container binding for the current `Design`, resolved from `backend-design-system.default`.
- `Text`, `Heading`, `Link`, `Divider`, `Stack`, `Inline`, `Accordion`, `Breadcrumb` and `ChoiceGroup` components, with theme files for all three designs.
- `State::Loading` and `State::Current`, plus `Button::loading()`, `Link::current()` and `Link::external()`.
- `HeadingLevel` for type-safe heading theme keys.
- Content slots accept design components directly, so `component()` is no longer needed to nest a component.
- Independent publish tags for the config, all themes, and each bundled design.
- `design-system:make-theme` to scaffold an application theme and register it in config.
- `--to` on `design-system:make-theme` for a custom destination under `resources/`.

### Changed

- The bundled designs' badges are chips: padded edges and small type, so a badge no longer reads as coloured text.
- `Card` body and footer keep their section theme when the content is a component, so padding and the separating rule survive a component footer.
- `Card` titles built from components keep the card's title chrome, matching body and footer.
- Package classes now live under `Juaniquillo\BackendDesignSystem`, grouped into `Components`, `Concerns`, `Contracts`, `Designs` and `Theme`.
- `Button::make()` and the other components resolve the bound `Design` when none is passed.

### Fixed

- `Field` now wires custom error components with the error id and preserves any existing `aria-describedby` values on the input.
- `design-system:make-theme` now scopes duplicate detection to the `designs` array, respects existing config indentation, and leaves a non-literal default such as `env()` unchanged.

### Removed

- `DesignRegistry` and `DesignSystemCollection`; the package no longer ships a showcase.
