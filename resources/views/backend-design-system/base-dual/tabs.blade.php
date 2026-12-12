<?php

use Juaniquillo\BackendDesignSystem\Theme\State;

// Base dual: navigation tabs, answering to the theme toggle.
return [
    'container' => 'border-b text-sm',
    'list' => 'flex flex-wrap gap-2',
    'item' => 'flex',
    'link' => 'border-b-2 border-transparent px-3 py-2',
    State::Current->value => 'border-b-2 px-3 py-2 font-medium',
];
