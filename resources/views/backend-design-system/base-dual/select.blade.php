<?php

use Juaniquillo\BackendDesignSystem\Theme\Look;
use Juaniquillo\BackendDesignSystem\Theme\State;

// Base dual: answering to the theme toggle.
return [
    Look::Default->value => 'w-full',
    State::Disabled->value => 'opacity-50 cursor-not-allowed',
];
