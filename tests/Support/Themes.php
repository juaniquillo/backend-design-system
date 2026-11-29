<?php

declare(strict_types=1);

namespace Juaniquillo\BackendDesignSystem\Tests\Support;

use Illuminate\Filesystem\Filesystem;
use Juaniquillo\BackendDesignSystem\Designs\DarkMode;
use Juaniquillo\BackendDesignSystem\Designs\Design;
use Juaniquillo\BaseBackendComponent\Themes\GenericThemeManager;

/**
 * Builds throwaway designs whose theme files live in a temp directory.
 */
final class Themes
{
    public static function design(string $key, string $path, DarkMode $mode = DarkMode::None): Design
    {
        return new Design(
            key: $key,
            label: $key,
            themeManager: (new GenericThemeManager($path))->setThemeExtension('.blade.php'),
            darkMode: $mode,
        );
    }

    /**
     * @param  string  $returned  PHP expression the theme file returns
     */
    public static function write(string $path, string $name, string $returned): void
    {
        $files = new Filesystem;
        $files->ensureDirectoryExists($path);
        $files->put($path.'/'.$name.'.blade.php', "<?php\n\nreturn ".$returned.";\n");
    }

    public static function delete(string $path): void
    {
        (new Filesystem)->deleteDirectory($path);
    }
}
