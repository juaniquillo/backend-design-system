<?php

declare(strict_types=1);

namespace Juaniquillo\BackendDesignSystem\Tests\Support;

use Juaniquillo\BackendDesignSystem\Theme\LintIssue;
use Juaniquillo\BackendDesignSystem\Theme\LintSeverity;

/**
 * Small readers for linter results in tests.
 */
final class Issues
{
    /**
     * @param  array<int, LintIssue>  $issues
     */
    public static function messages(array $issues): string
    {
        return implode("\n", array_map(fn (LintIssue $issue): string => $issue->message, $issues));
    }

    /**
     * @param  array<int, LintIssue>  $issues
     * @return array<int, LintIssue>
     */
    public static function errors(array $issues): array
    {
        return array_values(array_filter(
            $issues,
            fn (LintIssue $issue): bool => $issue->severity === LintSeverity::Error,
        ));
    }
}
