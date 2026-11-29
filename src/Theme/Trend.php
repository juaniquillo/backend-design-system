<?php

declare(strict_types=1);

namespace Juaniquillo\BackendDesignSystem\Theme;

/**
 * The direction of a Stat delta.
 *
 * The case drives the colour variant and the screen-reader word, so a caller
 * never passes a colour or an arrow.
 */
enum Trend: string
{
    case Up = 'up';
    case Down = 'down';
    case Flat = 'flat';
}
