<?php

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
