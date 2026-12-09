<?php

declare(strict_types=1);

namespace Juaniquillo\BackendDesignSystem\Tests\Support;

/**
 * Reads rendered markup without a DOM parser.
 */
final class Markup
{
    /**
     * The opening tag that carries the given attribute (name and value).
     */
    public static function tagWith(string $html, string $attribute): string
    {
        $matched = preg_match(
            '/<[a-z0-9]+[^>]*\s'.preg_quote($attribute, '/').'[^>]*>/i',
            $html,
            $matches,
        );

        return $matched === 1 ? $matches[0] : '';
    }

    /**
     * The opening tag with the given name.
     */
    public static function tag(string $html, string $name): string
    {
        $matched = preg_match(
            '/<'.preg_quote($name, '/').'[^>]*>/i',
            $html,
            $matches,
        );

        return $matched === 1 ? $matches[0] : '';
    }
}
