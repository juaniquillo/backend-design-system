<?php

declare(strict_types=1);

namespace Juaniquillo\BackendDesignSystem\Theme;

use Illuminate\Filesystem\Filesystem;
use Juaniquillo\BackendDesignSystem\Designs\DarkMode;
use Juaniquillo\BackendDesignSystem\Designs\Design;
use Throwable;

/**
 * Checks a design's theme files for the mistakes that break a page at render
 * time or hide a component in dark mode.
 *
 * Missing files, missing variants, empty variants and non-string variants are
 * deterministic and reported as errors. Colour utilities without a `dark:`
 * counterpart come from a heuristic, so they are warnings unless the caller
 * treats warnings as failures.
 */
final readonly class ThemeLinter
{
    /**
     * Longest prefixes first: `ring-offset-` before `ring-`, `border-x-`
     * before `border-`.
     */
    private const array COLOUR_PREFIXES = [
        'border-x-',
        'border-y-',
        'border-t-',
        'border-r-',
        'border-b-',
        'border-l-',
        'border-s-',
        'border-e-',
        'divide-x-',
        'divide-y-',
        'ring-offset-',
        'bg-',
        'text-',
        'border-',
        'ring-',
        'divide-',
        'from-',
        'via-',
        'to-',
        'placeholder-',
        'fill-',
        'stroke-',
        'outline-',
        'decoration-',
        'accent-',
        'caret-',
    ];

    /**
     * Words that look like a palette name followed by a number but are not a
     * colour: `text-opacity-50`, `ring-offset-2`, `border-spacing-2`.
     */
    private const array NON_COLOUR_WORDS = [
        'opacity',
        'offset',
        'spacing',
        'width',
        'size',
        'leading',
        'tracking',
        'thickness',
        'style',
        'sides',
        'radius',
        'blur',
        'brightness',
        'contrast',
        'grayscale',
        'hue',
        'invert',
        'saturate',
        'sepia',
        'drop',
    ];

    public function __construct(private Filesystem $files) {}

    /**
     * @param  array<int, string>  $ignore  Colour utilities to leave alone
     * @return array<int, LintIssue>
     */
    public function lint(Design $design, ?Design $reference = null, array $ignore = []): array
    {
        $issues = [];

        $path = $this->themePath($design, $issues);

        if ($path === null) {
            return $issues;
        }

        $themes = $this->loadThemes($design->key, $path, $issues);

        foreach ($themes as $file => $variants) {
            $this->checkVariants($design, $file, $variants, $ignore, $issues);
        }

        if ($reference instanceof Design) {
            $referencePath = $this->themePath($reference, $issues);

            if ($referencePath !== null) {
                $referenceThemes = $this->loadThemes($reference->key, $referencePath, $issues);

                $this->compare($design->key, $themes, $reference->key, $referenceThemes, $issues);
            }
        }

        return $issues;
    }

    /**
     * @param  array<int, LintIssue>  $issues
     */
    private function themePath(Design $design, array &$issues): ?string
    {
        try {
            return $design->themeManager->getThemePath();
        } catch (Throwable $exception) {
            $issues[] = new LintIssue(LintSeverity::Error, $design->key, $exception->getMessage());

            return null;
        }
    }

    /**
     * @param  array<int, LintIssue>  $issues
     * @return array<string, array<mixed>>
     */
    private function loadThemes(string $owner, string $path, array &$issues): array
    {
        $themes = [];

        foreach ($this->themeFiles($path) as $file) {
            try {
                $variants = $this->files->getRequire($path.'/'.$file);
            } catch (Throwable $exception) {
                $issues[] = new LintIssue(
                    LintSeverity::Error,
                    $owner,
                    'The theme file could not be loaded: '.$exception->getMessage(),
                    $file,
                );

                continue;
            }

            if (! is_array($variants)) {
                $issues[] = new LintIssue(
                    LintSeverity::Error,
                    $owner,
                    'The theme file must return an array.',
                    $file,
                );

                continue;
            }

            $themes[$file] = $variants;
        }

        return $themes;
    }

    /**
     * @return array<int, string>
     */
    private function themeFiles(string $path): array
    {
        $files = [];

        foreach ((array) $this->files->glob($path.'/*.blade.php') as $file) {
            $files[] = basename($file);
        }

        sort($files);

        return $files;
    }

    /**
     * @param  array<mixed>  $variants
     * @param  array<int, string>  $ignore
     * @param  array<int, LintIssue>  $issues
     */
    private function checkVariants(Design $design, string $file, array $variants, array $ignore, array &$issues): void
    {
        foreach ($variants as $key => $classes) {
            $variant = (string) $key;

            if (! is_string($classes)) {
                $issues[] = new LintIssue(
                    LintSeverity::Error,
                    $design->key,
                    'The variant value must be a string.',
                    $file,
                    $variant,
                );

                continue;
            }

            if ($design->darkMode !== DarkMode::Adaptive) {
                if ($this->hasDarkToken($classes)) {
                    $issues[] = new LintIssue(
                        LintSeverity::Error,
                        $design->key,
                        "The variant uses dark: classes but the design dark mode is '{$design->darkMode->value}'.",
                        $file,
                        $variant,
                    );
                }

                continue;
            }

            foreach ($this->unpairedColours($classes, $ignore) as $token) {
                $issues[] = new LintIssue(
                    LintSeverity::Warning,
                    $design->key,
                    "The class '{$token}' has no dark counterpart.",
                    $file,
                    $variant,
                );
            }
        }
    }

    /**
     * @param  array<string, array<mixed>>  $themes
     * @param  array<string, array<mixed>>  $referenceThemes
     * @param  array<int, LintIssue>  $issues
     */
    private function compare(
        string $designKey,
        array $themes,
        string $referenceKey,
        array $referenceThemes,
        array &$issues,
    ): void {
        foreach (array_diff(array_keys($referenceThemes), array_keys($themes)) as $file) {
            $issues[] = new LintIssue(
                LintSeverity::Error,
                $designKey,
                "The theme file is missing; the reference design [{$referenceKey}] has it.",
                $file,
            );
        }

        foreach (array_diff(array_keys($themes), array_keys($referenceThemes)) as $file) {
            $issues[] = new LintIssue(
                LintSeverity::Warning,
                $designKey,
                "The theme file is not in the reference design [{$referenceKey}].",
                $file,
            );
        }

        foreach ($themes as $file => $variants) {
            if (! array_key_exists($file, $referenceThemes)) {
                continue;
            }

            foreach (array_keys($referenceThemes[$file]) as $key) {
                if (array_key_exists($key, $variants)) {
                    continue;
                }

                $issues[] = new LintIssue(
                    LintSeverity::Error,
                    $designKey,
                    "The variant is missing; the reference design [{$referenceKey}] has it.",
                    $file,
                    (string) $key,
                );
            }
        }
    }

    private function hasDarkToken(string $classes): bool
    {
        foreach ($this->tokens($classes) as $token) {
            if (in_array('dark', explode(':', $token), true)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  array<int, string>  $ignore
     * @return array<int, string>
     */
    private function unpairedColours(string $classes, array $ignore): array
    {
        /** @var array<string, array<int, string>> $light */
        $light = [];

        /** @var array<string, true> $dark */
        $dark = [];

        foreach ($this->tokens($classes) as $token) {
            if (in_array($token, $ignore, true)) {
                continue;
            }

            $parsed = $this->colourToken($token);

            if ($parsed === null) {
                continue;
            }

            [$role, $isDark] = $parsed;

            if ($isDark) {
                $dark[$role] = true;
            } else {
                $light[$role][] = $token;
            }
        }

        $unpaired = [];

        foreach ($light as $role => $tokens) {
            if (isset($dark[$role])) {
                continue;
            }

            foreach ($tokens as $token) {
                $unpaired[$token] = $token;
            }
        }

        return array_values($unpaired);
    }

    /**
     * The role of a colour utility is its prefix plus the non-dark variants in
     * front of it, so `text-zinc-900` and `dark:text-zinc-100` share the role
     * `text`, and `hover:bg-zinc-100` pairs with `dark:hover:bg-zinc-800`.
     *
     * @return array{0: string, 1: bool}|null
     */
    private function colourToken(string $token): ?array
    {
        $segments = explode(':', $token);
        $utility = array_pop($segments);

        if ($utility === '') {
            return null;
        }

        $prefix = $this->colourPrefix($utility);

        if ($prefix === null) {
            return null;
        }

        $isDark = in_array('dark', $segments, true);
        $variants = array_values(array_filter($segments, fn (string $segment): bool => $segment !== 'dark'));

        return [implode(':', [...$variants, rtrim($prefix, '-')]), $isDark];
    }

    private function colourPrefix(string $utility): ?string
    {
        foreach (self::COLOUR_PREFIXES as $prefix) {
            if (! str_starts_with($utility, $prefix)) {
                continue;
            }

            if ($this->isColourValue(substr($utility, strlen($prefix)))) {
                return $prefix;
            }
        }

        return null;
    }

    private function isColourValue(string $value): bool
    {
        $parts = explode('/', $value);
        $value = $parts[0];

        if ($value === 'white' || $value === 'black') {
            return true;
        }

        if (preg_match('/^([a-z][a-z0-9]*)-(\d{2,3})$/', $value, $matches) !== 1) {
            return false;
        }

        return ! in_array($matches[1], self::NON_COLOUR_WORDS, true);
    }

    /**
     * @return array<int, string>
     */
    private function tokens(string $classes): array
    {
        $tokens = preg_split('/\s+/', trim($classes));

        if ($tokens === false) {
            return [];
        }

        return array_values(array_filter($tokens, fn (string $token): bool => $token !== ''));
    }
}
