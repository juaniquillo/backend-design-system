<?php

declare(strict_types=1);

it('lints every configured design', function () {
    $this->artisan('design-system:lint')
        ->expectsOutputToContain('Theme lint passed.')
        ->assertSuccessful();
});

it('fails on warnings under strict', function () {
    config(['backend-design-system.designs.base.dark' => 'adaptive']);

    $this->artisan('design-system:lint', [
        '--design' => ['base'],
        '--reference' => 'base',
        '--strict' => true,
    ])
        ->expectsOutputToContain('WARNING')
        ->expectsOutputToContain('warning(s)')
        ->assertFailed();
});

it('passes on warnings without strict', function () {
    config(['backend-design-system.designs.base.dark' => 'adaptive']);

    $this->artisan('design-system:lint', [
        '--design' => ['base'],
        '--reference' => 'base',
    ])->assertSuccessful();
});

it('lints only the selected designs', function () {
    config(['backend-design-system.designs.base.dark' => 'adaptive']);

    $this->artisan('design-system:lint', [
        '--design' => ['base'],
        '--strict' => true,
    ])
        ->expectsOutputToContain('base:')
        ->doesntExpectOutputToContain('base-dual:')
        ->assertFailed();
});

it('fails for an unknown design', function () {
    $this->artisan('design-system:lint', ['--design' => ['missing']])
        ->expectsOutputToContain("Unknown design 'missing'.")
        ->assertFailed();
});
