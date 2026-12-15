<?php
require __DIR__ . '/inc/bootstrap.php';

render('home', [
    'title'  => '',
    'active' => 'home',
    'posts'  => array_slice(all_posts(), 0, 3),
]);
