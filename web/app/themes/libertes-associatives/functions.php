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
        'footer_first' => 'Pied de page – colonne 1',
        'footer_second' => 'Pied de page – colonne 2',
    ]);
});

add_action('acf/init', function () {
    acf_add_options_page([
        'page_title' => 'Réglages du site',
        'menu_title' => 'Réglages du site',
        'menu_slug'  => 'reglages-du-site',
        'capability' => 'edit_theme_options',
        'icon_url'   => 'dashicons-admin-generic',
        'position'   => 59,
        'redirect'   => false,
    ]);
});

add_filter('timber/context', function (array $context) {
    $context['primary_menu'] = Timber::get_menu('primary');
    $context['footer_menus'] = array_filter([
        Timber::get_menu('footer_first'),
        Timber::get_menu('footer_second'),
    ]);
    $context['options'] = function_exists('get_fields') ? (get_fields('option') ?: []) : [];

    return $context;
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'libertes-associatives',
        get_template_directory_uri() . '/assets/css/theme.css',
        [],
        filemtime(get_template_directory() . '/assets/css/theme.css'),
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
