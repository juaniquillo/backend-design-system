<?php

// Base design: one KPI figure, light only.
return [
    'container' => 'flex flex-col-reverse gap-1',
    'head' => 'flex items-baseline gap-2',
    'value' => 'text-2xl font-bold text-zinc-900',
    'value-sm' => 'text-xl font-bold text-zinc-900',
    'value-lg' => 'text-3xl font-bold text-zinc-900',
    'label' => 'text-sm font-medium text-zinc-600',
    'delta' => 'inline-flex items-center gap-1 text-sm font-semibold',
    'delta-up' => 'text-emerald-700',
    'delta-down' => 'text-red-700',
    'delta-flat' => 'text-zinc-600',
    'screen-reader' => 'sr-only',
];
