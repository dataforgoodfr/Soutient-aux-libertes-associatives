<?php

add_filter('acf/settings/load_json', function (array $paths) {
    $paths[] = __DIR__ . '/acf-json';

    return $paths;
});

add_filter('acf/json/save_paths', function (array $paths, array $post) {
    $content_types = ['resource', 'resource_type', 'resource_theme'];

    foreach ($post['location'] ?? [] as $group) {
        foreach ($group as $rule) {
            if (in_array($rule['value'] ?? '', $content_types, true)) {
                return [__DIR__ . '/acf-json'];
            }
        }
    }

    return $paths;
}, 10, 2);
