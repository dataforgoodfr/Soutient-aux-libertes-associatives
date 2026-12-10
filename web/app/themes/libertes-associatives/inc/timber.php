<?php

use Timber\Timber;

Timber::init();

Timber::$dirname = ['templates'];

add_filter('timber/context', function (array $context) {
    $context['primary_menu'] = Timber::get_menu('primary');
    $context['footer_menus'] = array_filter([
        Timber::get_menu('footer_first'),
        Timber::get_menu('footer_second'),
    ]);
    $context['options'] = function_exists('get_fields') ? (get_fields('option') ?: []) : [];

    return $context;
});
