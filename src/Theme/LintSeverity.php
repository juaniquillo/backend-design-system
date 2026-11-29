<?php

declare(strict_types=1);

namespace Juaniquillo\BackendDesignSystem\Theme;

/**
 * How bad a theme lint finding is.
 *
 * Errors are deterministic (a missing file, key or value); warnings come from
 * the dark-pair heuristic and only fail the command under --strict.
 */
enum LintSeverity: string
{
    case Error = 'error';
    case Warning = 'warning';
}
