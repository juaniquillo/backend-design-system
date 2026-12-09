<?php

use Juaniquillo\BackendDesignSystem\Theme\HeadingLevel;

// Base dark: page heading ladder, dark only.
return [
    HeadingLevel::H1->value => 'text-4xl tracking-tight lg:text-5xl text-zinc-100',
    HeadingLevel::H2->value => 'text-2xl tracking-tight lg:text-3xl text-zinc-100',
    HeadingLevel::H3->value => 'text-lg text-zinc-100',
    HeadingLevel::H4->value => 'text-base text-zinc-100',
    HeadingLevel::H5->value => 'text-sm uppercase tracking-wider text-zinc-100',
    HeadingLevel::H6->value => 'text-xs uppercase tracking-wider text-zinc-100',
];
