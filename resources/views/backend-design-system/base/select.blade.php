<?php

use Juaniquillo\BackendDesignSystem\Theme\Look;
use Juaniquillo\BackendDesignSystem\Theme\State;

// Base design: light only.
return [
    Look::Default->value => 'w-full',
    State::Disabled->value => 'opacity-50 cursor-not-allowed',
];
