<?php

declare(strict_types=1);

namespace Juaniquillo\BackendDesignSystem\Theme;

/**
 * One finding from the theme linter.
 *
 * `file` is the theme file name (for example `button.blade.php`) and `key` the
 * variant inside it; both are null when the finding is about a whole design.
 */
final readonly class LintIssue
{
    public function __construct(
        public LintSeverity $severity,
        public string $design,
        public string $message,
        public ?string $file = null,
        public ?string $key = null,
    ) {}

    public function location(): string
    {
        if ($this->file === null) {
            return $this->design;
        }

        $location = $this->design.':'.$this->file;

        return $this->key === null ? $location : $location.':'.$this->key;
    }
}
