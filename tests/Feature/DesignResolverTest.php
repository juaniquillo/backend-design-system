<?php

declare(strict_types=1);

use Juaniquillo\BackendDesignSystem\Designs\BaseDarkThemeManager;
use Juaniquillo\BackendDesignSystem\Designs\DarkMode;
use Juaniquillo\BackendDesignSystem\Designs\Design;
use Juaniquillo\BackendDesignSystem\Designs\DesignResolver;
use Juaniquillo\BaseBackendComponent\Themes\GenericThemeManager;

it('resolves a configured design', function () {
    $design = $this->app->make(DesignResolver::class)->resolve('base-dark');

    expect($design->key)->toBe('base-dark')
        ->and($design->label)->toBe('Base Dark')
        ->and($design->darkMode)->toBe(DarkMode::Always)
        ->and($design->themeManager)->toBeInstanceOf(BaseDarkThemeManager::class);
});

it('resolves the default design', function () {
    config(['backend-design-system.default' => 'base-dual']);

    $design = $this->app->make(DesignResolver::class)->default();

    expect($design->key)->toBe('base-dual')
        ->and($design->darkMode)->toBe(DarkMode::Adaptive);
});

it('lists every configured design', function () {
    $resolver = $this->app->make(DesignResolver::class);

    expect($resolver->keys())->toBe(['base', 'base-dark', 'base-dual'])
        ->and(array_keys($resolver->all()))->toBe(['base', 'base-dark', 'base-dual']);
});

it('resolves a design from a theme path', function () {
    config([
        'backend-design-system.designs.app' => [
            'label' => 'App',
            'path' => 'views/backend-design-system/app',
            'dark' => 'none',
        ],
    ]);

    $design = $this->app->make(DesignResolver::class)->resolve('app');

    expect($design->themeManager)->toBeInstanceOf(GenericThemeManager::class)
        ->and($design->themeManager->getDefaultPath())->toContain('views/backend-design-system/app')
        ->and($design->darkMode)->toBe(DarkMode::None);
});

it('refuses an unknown design', function () {
    expect(fn () => $this->app->make(DesignResolver::class)->resolve('missing'))
        ->toThrow(InvalidArgumentException::class, "Unknown design 'missing'.");
});

it('refuses an empty design key', function () {
    expect(fn () => $this->app->make(DesignResolver::class)->resolve(''))
        ->toThrow(InvalidArgumentException::class);
});

it('refuses a design without a manager or path', function () {
    config(['backend-design-system.designs.broken' => ['label' => 'Broken']]);

    expect(fn () => $this->app->make(DesignResolver::class)->resolve('broken'))
        ->toThrow(InvalidArgumentException::class);
});

it('refuses a manager that is not a theme manager', function () {
    config(['backend-design-system.designs.broken' => ['manager' => Design::class]]);

    expect(fn () => $this->app->make(DesignResolver::class)->resolve('broken'))
        ->toThrow(InvalidArgumentException::class);
});

it('refuses an unknown dark mode', function () {
    config([
        'backend-design-system.designs.broken' => [
            'manager' => BaseDarkThemeManager::class,
            'dark' => 'sometimes',
        ],
    ]);

    expect(fn () => $this->app->make(DesignResolver::class)->resolve('broken'))
        ->toThrow(InvalidArgumentException::class);
});

it('refuses a designs config that is not an array', function () {
    config(['backend-design-system.designs' => 'nope']);

    expect(fn () => $this->app->make(DesignResolver::class)->keys())
        ->toThrow(InvalidArgumentException::class);
});
