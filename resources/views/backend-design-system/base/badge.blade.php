<?php

use Juaniquillo\BackendDesignSystem\Components\Badge;

// Base design: light only, chips with padded edges.
return [
    Badge::DEFAULT => 'inline-flex items-center px-2.5 py-1 text-xs',
    Badge::SUCCESS => 'inline-flex items-center px-2.5 py-1 text-xs bg-green-100 text-green-900',
    Badge::INFO => 'inline-flex items-center px-2.5 py-1 text-xs bg-blue-100 text-blue-900',
    Badge::WARNING => 'inline-flex items-center px-2.5 py-1 text-xs bg-yellow-100 text-yellow-900',
    Badge::DANGER => 'inline-flex items-center px-2.5 py-1 text-xs bg-red-100 text-red-900',
];
