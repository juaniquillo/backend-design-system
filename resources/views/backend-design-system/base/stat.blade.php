<?php

// Base design: one KPI figure, light only.
return [
    'container' => 'flex flex-col-reverse gap-1',
    'head' => 'flex items-baseline gap-2',
    'value' => 'text-2xl',
    'value-sm' => 'text-xl',
    'value-lg' => 'text-3xl',
    'label' => 'text-sm',
    'delta' => 'inline-flex items-center gap-1 text-sm',
    'delta-up' => 'text-emerald-700',
    'delta-down' => 'text-red-700',
    'delta-flat' => '',
    'screen-reader' => 'sr-only',
];
