<?php

/**
 * Thème Libertés associatives.
 *
 * Timber est chargé par l'autoloader Composer de Bedrock (vendor/autoload.php).
 */

use Timber\Timber;

Timber::init();

Timber::$dirname = ['templates'];

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);

    register_nav_menus([
        'primary' => 'Menu principal',
    ]);
});

add_filter('timber/context', function (array $context) {
    $context['primary_menu'] = Timber::get_menu('primary');

    return $context;
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'libertes-associatives',
        get_template_directory_uri() . '/assets/css/theme.css',
        [],
        wp_get_theme()->get('Version'),
    );
});

add_action('wp_head', function () {
    if (has_site_icon()) {
        return;
    }

    printf(
        '<link rel="icon" href="%s" type="image/svg+xml">' . "\n",
        esc_url(get_template_directory_uri() . '/assets/images/logo-mark.svg'),
    );
});
