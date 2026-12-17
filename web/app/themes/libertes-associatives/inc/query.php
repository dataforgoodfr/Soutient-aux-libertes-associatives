<?php

add_filter('query_vars', function (array $vars) {
    $vars[] = 'recherche';

    return $vars;
});

add_action('pre_get_posts', function (WP_Query $query) {
    if (is_admin() || ! $query->is_main_query()) {
        return;
    }

    if ($query->is_search()) {
        $query->set('post_type', 'resource');
    }

    if ($query->is_tax(['resource_type', 'resource_theme']) || $query->is_post_type_archive('resource')) {
        $search = trim((string) $query->get('recherche'));

        if ($search !== '') {
            $query->set('s', $search);
        }
    }
});
