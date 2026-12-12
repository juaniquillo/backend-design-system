<?php

use Juaniquillo\BackendDesignSystem\Theme\Look;
use Juaniquillo\BackendDesignSystem\Theme\State;

// Base dual: answering to the theme toggle.
return [
    Look::Default->value => 'px-3 py-2 w-full dark:text-zinc-100',
    State::Disabled->value => 'opacity-50 cursor-not-allowed',
];
