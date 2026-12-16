<?php

use Juaniquillo\BackendDesignSystem\Components\Alert;

// Base design: light only.
return [
    Alert::INFO => 'border border-blue-300 bg-blue-50 text-blue-900 px-4 py-3',
    Alert::SUCCESS => 'border border-green-300 bg-green-50 text-green-900 px-4 py-3',
    Alert::WARNING => 'border border-yellow-300 bg-yellow-50 text-yellow-900 px-4 py-3',
    Alert::DANGER => 'border border-red-300 bg-red-50 text-red-900 px-4 py-3',
    'title' => '',
    'body' => 'text-sm',
];
