<?php

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'libertes-associatives',
        get_template_directory_uri() . '/assets/css/theme.css',
        [],
        filemtime(get_template_directory() . '/assets/css/theme.css'),
    );

    if (is_tax('resource_type') || is_post_type_archive('resource')) {
        $path = '/assets/js/filter-dropdown.js';

        wp_enqueue_script(
            'libertes-associatives-filter-dropdown',
            get_template_directory_uri() . $path,
            [],
            filemtime(get_template_directory() . $path),
            ['strategy' => 'defer', 'in_footer' => true],
        );
    }
});

add_action('wp_enqueue_scripts', function () {
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('wp-block-library-theme');
    wp_dequeue_style('classic-theme-styles');
}, 100);

remove_action('wp_enqueue_scripts', 'wp_enqueue_global_styles');
remove_action('wp_footer', 'wp_enqueue_global_styles', 1);

add_action('wp_head', function () {
    if (has_site_icon()) {
        return;
    }

    printf(
        '<link rel="icon" href="%s" type="image/svg+xml">' . "\n",
        esc_url(get_template_directory_uri() . '/assets/images/logo-mark.svg'),
    );
});
