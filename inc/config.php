<?php
defined('AERO') || exit;

return [
    'site_name'   => '0xd3adbeef',
    'tagline'     => 'Personlig hjemmeside & web-blogg',
    'author'      => 'Alexander',
    'email'       => 'alex@0xd3adbeef.no',

    // Settes hvis siden ikke ligger i webroot, f.eks. '/2007'. Uten trailing slash.
    'base_path'   => '',

    // Brukes i RSS. Tom = utledes fra forespørselen.
    'base_url'    => 'https://0xd3adbeef.no',

    // Juletema: true = alltid på, false = av, 'auto' = 1. des til 6. jan.
    'christmas'      => true,

    'posts_per_page' => 5,
    'timezone'       => 'Europe/Oslo',
];
