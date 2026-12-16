<?php

use Juaniquillo\BackendDesignSystem\Components\Alert;

// Base dark: dark only.
return [
    Alert::INFO => 'border border-blue-800 bg-blue-950 text-blue-200 px-4 py-3',
    Alert::SUCCESS => 'border border-green-800 bg-green-950 text-green-200 px-4 py-3',
    Alert::WARNING => 'border border-yellow-800 bg-yellow-950 text-yellow-200 px-4 py-3',
    Alert::DANGER => 'border border-red-800 bg-red-950 text-red-200 px-4 py-3',
    'title' => '',
    'body' => 'text-sm',
];
