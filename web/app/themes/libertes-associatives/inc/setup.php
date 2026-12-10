<?php

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);

    register_nav_menus([
        'primary' => 'Menu principal',
        'footer_first' => 'Pied de page – colonne 1',
        'footer_second' => 'Pied de page – colonne 2',
    ]);
});
