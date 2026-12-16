<?php

use Juaniquillo\BackendDesignSystem\Components\Badge;

// Base dark: dark only, chips with padded edges.
return [
    Badge::DEFAULT => 'inline-flex items-center px-2.5 py-1 text-xs',
    Badge::SUCCESS => 'inline-flex items-center px-2.5 py-1 text-xs bg-green-950 text-green-200',
    Badge::INFO => 'inline-flex items-center px-2.5 py-1 text-xs bg-blue-950 text-blue-200',
    Badge::WARNING => 'inline-flex items-center px-2.5 py-1 text-xs bg-yellow-950 text-yellow-200',
    Badge::DANGER => 'inline-flex items-center px-2.5 py-1 text-xs bg-red-950 text-red-200',
];
