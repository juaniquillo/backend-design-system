<?php

declare(strict_types=1);

namespace Juaniquillo\BackendDesignSystem;

use Illuminate\Contracts\Config\Repository;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\ServiceProvider;
use Juaniquillo\BackendDesignSystem\Console\Commands\LintCommand;
use Juaniquillo\BackendDesignSystem\Console\Commands\MakeThemeCommand;
use Juaniquillo\BackendDesignSystem\Console\ThemeScaffolder;
use Juaniquillo\BackendDesignSystem\Designs\Design;
use Juaniquillo\BackendDesignSystem\Designs\DesignResolver;

class BackendDesignSystemServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/backend-design-system.php',
            'backend-design-system',
        );

        $this->app->singleton(DesignResolver::class, fn (Application $app): DesignResolver => new DesignResolver(
            $app->make(Repository::class),
            $app->resourcePath(),
        ));

        $this->app->singleton(Design::class, fn (Application $app): Design => $app->make(DesignResolver::class)->default());

        $this->app->singleton(ThemeScaffolder::class, fn (Application $app): ThemeScaffolder => new ThemeScaffolder(
            $app->make(Filesystem::class),
            $app->configPath('backend-design-system.php'),
            $app->resourcePath(),
            __DIR__.'/../config/backend-design-system.php',
            __DIR__.'/../resources/views/backend-design-system',
        ));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/backend-design-system.php' => $this->app->configPath('backend-design-system.php'),
        ], 'backend-design-system-config');

        $this->publishes([
            __DIR__.'/../resources/views/backend-design-system' => $this->app->resourcePath('views/backend-design-system'),
        ], 'backend-design-system-themes');

        foreach (['base', 'base-dark', 'base-dual'] as $design) {
            $this->publishes([
                __DIR__.'/../resources/views/backend-design-system/'.$design => $this->app->resourcePath('views/backend-design-system/'.$design),
            ], 'backend-design-system-theme-'.$design);
        }

        if ($this->app->runningInConsole()) {
            $this->commands([
                MakeThemeCommand::class,
                LintCommand::class,
            ]);
        }
    }
}
