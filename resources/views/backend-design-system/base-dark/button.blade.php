<?php

use Juaniquillo\BackendDesignSystem\Components\Button;
use Juaniquillo\BackendDesignSystem\Theme\State;

// Base dark: dark only.
return [
    Button::DEFAULT => 'border',
    Button::PRIMARY => '',
    Button::SECONDARY => '',
    Button::DANGER => 'bg-red-900 text-white hover:bg-red-800',
    Button::GHOST => '',
    'size.sm' => 'text-xs',
    'size.md' => 'text-sm',
    'size.lg' => 'text-base',
    State::Disabled->value => 'opacity-50 cursor-not-allowed',
    State::Loading->value => 'opacity-75 cursor-wait',
];
