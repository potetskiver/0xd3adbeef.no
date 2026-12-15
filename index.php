<?php
require __DIR__ . '/inc/bootstrap.php';

render('home', [
    'title'  => '',
    'active' => 'home',
    'writeups' => array_slice(all_posts('writeups'), 0, 3),
    'posts'    => array_slice(all_posts('blog'), 0, 3),
]);
