<?php

declare(strict_types=1);

namespace Juaniquillo\BackendDesignSystem\Designs;

use Illuminate\Contracts\Config\Repository;
use InvalidArgumentException;
use Juaniquillo\BaseBackendComponent\Contracts\ThemeManager;
use Juaniquillo\BaseBackendComponent\Themes\GenericThemeManager;

/**
 * Turns the design configuration into Design objects.
 *
 * The provider binds the default design through this resolver and the theme
 * linter walks every configured design with it, so both read the same rules
 * and fail with the same messages.
 */
final readonly class DesignResolver
{
    public function __construct(
        private Repository $config,
        private string $resourcesPath,
    ) {}

    public function default(): Design
    {
        $key = $this->config->get('backend-design-system.default', 'base');

        if (! is_string($key) || $key === '') {
            throw new InvalidArgumentException('The default design must be a non-empty string.');
        }

        return $this->resolve($key);
    }

    public function resolve(string $key): Design
    {
        if ($key === '') {
            throw new InvalidArgumentException('The design key must be a non-empty string.');
        }

        $definition = $this->config->get("backend-design-system.designs.{$key}");

        if (! is_array($definition)) {
            throw new InvalidArgumentException("Unknown design '{$key}'.");
        }

        $label = $definition['label'] ?? $key;

        return new Design(
            key: $key,
            label: is_string($label) ? $label : $key,
            themeManager: $this->themeManager($key, $definition),
            darkMode: $this->darkMode($key, $definition['dark'] ?? 'none'),
        );
    }

    /**
     * @return array<int, string>
     */
    public function keys(): array
    {
        $designs = $this->designs();

        $keys = [];

        foreach (array_keys($designs) as $key) {
            if (is_string($key)) {
                $keys[] = $key;
            }
        }

        return $keys;
    }

    /**
     * @return array<string, Design>
     */
    public function all(): array
    {
        $designs = [];

        foreach ($this->keys() as $key) {
            $designs[$key] = $this->resolve($key);
        }

        return $designs;
    }

    /**
     * @return array<mixed>
     */
    private function designs(): array
    {
        $designs = $this->config->get('backend-design-system.designs');

        if (! is_array($designs)) {
            throw new InvalidArgumentException('The designs config must be an array.');
        }

        return $designs;
    }

    /**
     * @param  array<mixed>  $definition
     */
    private function themeManager(string $key, array $definition): ThemeManager
    {
        $manager = $definition['manager'] ?? null;

        if (is_string($manager) && $manager !== '') {
            if (! is_a($manager, ThemeManager::class, true)) {
                throw new InvalidArgumentException("Design '{$key}' names '{$manager}', which is not a ThemeManager.");
            }

            /** @var class-string<ThemeManager> $manager */
            return new $manager;
        }

        $path = $definition['path'] ?? null;

        if (! is_string($path) || trim($path) === '') {
            throw new InvalidArgumentException("Design '{$key}' needs a manager class or a theme path.");
        }

        return (new GenericThemeManager($this->resourcesPath.'/'.trim($path)))
            ->setThemeExtension('.blade.php');
    }

    private function darkMode(string $key, mixed $mode): DarkMode
    {
        $darkMode = is_string($mode) ? DarkMode::tryFrom($mode) : null;

        if ($darkMode === null) {
            throw new InvalidArgumentException("Design '{$key}' has an unknown dark mode.");
        }

        return $darkMode;
    }
}
