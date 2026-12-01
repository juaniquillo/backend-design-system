<?php

declare(strict_types=1);

namespace Juaniquillo\BackendDesignSystem\Theme;

/**
 * The size vocabulary every sizeable component shares.
 *
 * The value is the bare token, so shared scales such as `text` and `space`
 * use it directly. Component theme files spell component variants with the
 * `size.` prefix, which ThemeVariants adds.
 */
enum Size: string
{
    case Sm = 'sm';
    case Md = 'md';
    case Lg = 'lg';
}
