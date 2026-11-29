<?php

declare(strict_types=1);

use Juaniquillo\BackendDesignSystem\Designs\DarkMode;
use Juaniquillo\BackendDesignSystem\Designs\DesignResolver;
use Juaniquillo\BackendDesignSystem\Tests\Support\Issues;
use Juaniquillo\BackendDesignSystem\Tests\Support\Themes;
use Juaniquillo\BackendDesignSystem\Theme\LintSeverity;
use Juaniquillo\BackendDesignSystem\Theme\ThemeLinter;

beforeEach(function () {
    $this->temp = sys_get_temp_dir().'/backend-design-system-lint-'.uniqid();
    $this->linter = $this->app->make(ThemeLinter::class);
});

afterEach(function () {
    Themes::delete($this->temp);
});

it('lints the bundled designs clean', function () {
    $resolver = $this->app->make(DesignResolver::class);
    $reference = $resolver->resolve('base-dual');

    foreach (['base', 'base-dark', 'base-dual'] as $key) {
        expect($this->linter->lint($resolver->resolve($key), $reference))->toBe([]);
    }
});

it('reports a missing theme file', function () {
    $reference = Themes::design('reference', $this->temp.'/reference');
    $design = Themes::design('app', $this->temp.'/app');

    Themes::write($this->temp.'/reference', 'first', "['default' => 'text-zinc-900']");
    Themes::write($this->temp.'/app', 'second', "['default' => 'text-zinc-900']");

    $issues = $this->linter->lint($design, $reference);

    expect(Issues::messages($issues))->toContain('The theme file is missing')
        ->and(Issues::messages($issues))->toContain('not in the reference design')
        ->and(Issues::errors($issues))->toHaveCount(1);
});

it('reports a missing variant', function () {
    $reference = Themes::design('reference', $this->temp.'/reference');
    $design = Themes::design('app', $this->temp.'/app');

    Themes::write($this->temp.'/reference', 'card', "['container' => 'border', 'body' => 'p-4']");
    Themes::write($this->temp.'/app', 'card', "['container' => 'border']");

    $issues = $this->linter->lint($design, $reference);

    expect(Issues::messages($issues))->toContain('The variant is missing')
        ->and(Issues::errors($issues))->toHaveCount(1);
});

it('reports malformed theme files and variants', function () {
    Themes::write($this->temp, 'card', "'not-an-array'");
    Themes::write($this->temp, 'button', "['default' => 42, 'empty' => '  ']");

    $issues = $this->linter->lint(Themes::design('app', $this->temp));

    expect(Issues::messages($issues))->toContain('must return an array')
        ->and(Issues::messages($issues))->toContain('must be a string')
        ->and(Issues::errors($issues))->toHaveCount(2);
});

it('reports a theme path that does not exist', function () {
    $issues = $this->linter->lint(Themes::design('app', $this->temp.'/missing'));

    expect($issues)->toHaveCount(1)
        ->and($issues[0]->severity)->toBe(LintSeverity::Error)
        ->and($issues[0]->file)->toBeNull();
});

it('rejects dark classes in a design without dark mode', function (DarkMode $mode) {
    Themes::write($this->temp, 'button', "['default' => 'bg-white dark:bg-zinc-900']");

    $issues = $this->linter->lint(Themes::design('app', $this->temp, $mode));

    expect(Issues::messages($issues))->toContain('dark: classes')
        ->and(Issues::errors($issues))->toHaveCount(1);
})->with([
    'none' => [DarkMode::None],
    'always' => [DarkMode::Always],
]);

it('warns about light colours without a dark counterpart', function () {
    Themes::write($this->temp, 'card', "['body' => 'bg-white text-zinc-900']");

    $issues = $this->linter->lint(Themes::design('app', $this->temp, DarkMode::Adaptive));

    expect($issues)->toHaveCount(2)
        ->and($issues[0]->severity)->toBe(LintSeverity::Warning)
        ->and(Issues::messages($issues))->toContain("'bg-white' has no dark counterpart")
        ->and(Issues::messages($issues))->toContain("'text-zinc-900' has no dark counterpart");
});

it('pairs colours by role and variant', function () {
    Themes::write($this->temp, 'button', "['default' => 'bg-white text-zinc-900 hover:bg-zinc-100 hover:text-zinc-800 dark:bg-zinc-900 dark:text-zinc-100 dark:hover:bg-zinc-800 dark:hover:text-zinc-200']");

    expect($this->linter->lint(Themes::design('app', $this->temp, DarkMode::Adaptive)))->toBe([]);
});

it('ignores utilities that are not colours', function () {
    Themes::write($this->temp, 'input', "['default' => 'text-sm text-center border-2 border-t ring-offset-2 text-opacity-50 bg-transparent bg-gradient-to-r bg-[url(\"/noise.png\")] p-4']");

    expect($this->linter->lint(Themes::design('app', $this->temp, DarkMode::Adaptive)))->toBe([]);
});

it('accepts an ignore list for unpaired colours', function () {
    Themes::write($this->temp, 'card', "['body' => 'bg-white text-zinc-900']");

    $design = Themes::design('app', $this->temp, DarkMode::Adaptive);

    expect($this->linter->lint($design, null, ['bg-white', 'text-zinc-900']))->toBe([]);
});

it('reports the file and variant of a finding', function () {
    Themes::write($this->temp, 'card', "['body' => 'bg-white']");

    $issues = $this->linter->lint(Themes::design('app', $this->temp, DarkMode::Adaptive));

    expect($issues[0]->location())->toBe('app:card.blade.php:body');
});
