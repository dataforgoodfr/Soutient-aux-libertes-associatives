<?php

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

add_filter('acf/load_field/key=field_6b1a75b7893cf', function (array $field) {
    $field['choices'] = [];

    foreach (glob(get_template_directory() . '/assets/icons/*.svg') as $file) {
        $name = basename($file, '.svg');
        $field['choices'][$name] = ucfirst(str_replace('-', ' ', $name));
    }

    return $field;
});

add_action('acf/input/admin_enqueue_scripts', function () {
    $path = '/assets/js/acf-icon-field.js';

    wp_enqueue_script(
        'libertes-associatives-acf-icon-field',
        get_template_directory_uri() . $path,
        ['acf-input'],
        filemtime(get_template_directory() . $path),
        true,
    );
    wp_localize_script('libertes-associatives-acf-icon-field', 'iconField', [
        'key'     => 'field_6b1a75b7893cf',
        'baseUrl' => get_template_directory_uri() . '/assets/icons/',
    ]);
});
