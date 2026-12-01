<?php

use Juaniquillo\BackendDesignSystem\Theme\ButtonVariant;
use Juaniquillo\BackendDesignSystem\Theme\State;

// Base design: light only.
return [
    ButtonVariant::Default->value => 'bg-white text-black border border-zinc-400 hover:bg-zinc-100',
    ButtonVariant::Primary->value => 'bg-zinc-900 text-white hover:bg-zinc-700',
    ButtonVariant::Secondary->value => 'bg-zinc-200 text-black hover:bg-zinc-300',
    ButtonVariant::Danger->value => 'bg-red-700 text-white hover:bg-red-800',
    ButtonVariant::Ghost->value => 'text-black hover:bg-zinc-100',
    'size.sm' => 'px-2 py-1 text-xs',
    'size.md' => 'px-3 py-2 text-sm',
    'size.lg' => 'px-4 py-2 text-base',
    State::Disabled->value => 'opacity-50 cursor-not-allowed',
    State::Loading->value => 'opacity-75 cursor-wait',
];
