<?php

declare(strict_types=1);

namespace Juaniquillo\BackendDesignSystem\Console\Commands;

use Illuminate\Console\Command;
use InvalidArgumentException;
use Juaniquillo\BackendDesignSystem\Designs\DesignResolver;
use Juaniquillo\BackendDesignSystem\Theme\LintSeverity;
use Juaniquillo\BackendDesignSystem\Theme\ThemeLinter;
use Symfony\Component\Console\Input\InputOption;

final class LintCommand extends Command
{
    public function __construct(
        private readonly DesignResolver $resolver,
        private readonly ThemeLinter $linter,
    ) {
        parent::__construct();

        $this->setName('design-system:lint');
        $this->setDescription('Lint theme files for missing keys, missing dark pairs and malformed variants');
        $this->addOption('design', null, InputOption::VALUE_REQUIRED | InputOption::VALUE_IS_ARRAY, 'Design key to lint (repeatable; default: all)');
        $this->addOption('reference', null, InputOption::VALUE_REQUIRED, 'Design to compare files and keys against');
        $this->addOption('ignore', null, InputOption::VALUE_REQUIRED | InputOption::VALUE_IS_ARRAY, 'Colour utility to ignore when checking dark pairs');
        $this->addOption('strict', null, InputOption::VALUE_NONE, 'Fail on warnings as well as errors');
    }

    public function handle(): int
    {
        $designs = $this->option('design');
        $reference = $this->option('reference');
        $ignore = $this->option('ignore');
        $strict = (bool) $this->option('strict');

        if (! is_array($designs)) {
            $this->error('The design option must be a list of design keys.');

            return self::FAILURE;
        }

        if (! is_string($reference) && $reference !== null) {
            $this->error('The reference option must be a design key.');

            return self::FAILURE;
        }

        if (! is_array($ignore)) {
            $this->error('The ignore option must be a list of colour utilities.');

            return self::FAILURE;
        }

        /** @var array<int, string> $ignored */
        $ignored = array_values(array_filter($ignore, is_string(...)));

        try {
            $configured = $this->resolver->keys();
        } catch (InvalidArgumentException $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $keys = array_values(array_filter($designs, fn (mixed $key): bool => is_string($key) && $key !== ''));

        if ($keys === []) {
            $keys = $configured;
        }

        $referenceKey = is_string($reference) && $reference !== '' ? $reference : null;

        if ($referenceKey === null && in_array('base-dual', $configured, true)) {
            $referenceKey = 'base-dual';
        }

        $referenceDesign = null;

        if ($referenceKey !== null) {
            try {
                $referenceDesign = $this->resolver->resolve($referenceKey);
            } catch (InvalidArgumentException $exception) {
                $this->error($exception->getMessage());

                return self::FAILURE;
            }
        } else {
            $this->warn('No reference design available; completeness checks were skipped.');
        }

        $issues = [];

        foreach ($keys as $key) {
            try {
                $design = $this->resolver->resolve($key);
            } catch (InvalidArgumentException $exception) {
                $this->error($exception->getMessage());

                return self::FAILURE;
            }

            $issues = [...$issues, ...$this->linter->lint($design, $referenceDesign, $ignored)];
        }

        $errors = 0;
        $warnings = 0;

        foreach ($issues as $issue) {
            if ($issue->severity === LintSeverity::Error) {
                $errors++;
            } else {
                $warnings++;
            }

            $this->line(sprintf(
                '%s %s: %s',
                strtoupper($issue->severity->value),
                $issue->location(),
                $issue->message,
            ));
        }

        if ($issues === []) {
            $this->info('Theme lint passed.');

            return self::SUCCESS;
        }

        $this->line(sprintf('%d error(s), %d warning(s).', $errors, $warnings));

        if ($errors > 0 || ($strict && $warnings > 0)) {
            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
