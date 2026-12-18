<?php

const RESOURCE_READING_LEVEL_FIELD = 'field_6b1b0416b6cf4';

const RESOURCE_FILTER_VARS = [
    'resource_theme' => 'thematique',
    'resource_type'  => 'type',
];

const RESOURCE_GROUP_VALUES = [
    'theme' => 'resource_theme',
    'type'  => 'resource_type',
];

add_filter('query_vars', function (array $vars) {
    array_push($vars, 'recherche', 'niveau', 'par', ...array_values(RESOURCE_FILTER_VARS));

    return $vars;
});

function resource_filter_values(mixed $value): array
{
    $values = is_array($value) ? $value : [];

    return array_values(array_unique(array_filter(array_map('sanitize_title', array_filter($values, 'is_string')))));
}

function resource_filter_remove_link(string $name, string $value): string
{
    $args = wp_unslash($_GET);
    $args[$name] = array_values(array_diff((array) ($args[$name] ?? []), [$value]));
    unset($args['paged']);

    if ($args[$name] === []) {
        unset($args[$name]);
    }

    $base = strtok(get_pagenum_link(1, false), '?');

    return $args === [] ? $base : $base . '?' . http_build_query($args);
}

function resource_filters(string $taxonomy = 'resource_theme'): array
{
    $terms = get_terms(['taxonomy' => $taxonomy, 'hide_empty' => true]);
    $levels = function_exists('acf_get_field') ? (acf_get_field(RESOURCE_READING_LEVEL_FIELD)['choices'] ?? []) : [];
    $name = RESOURCE_FILTER_VARS[$taxonomy];

    return array_values(array_filter([
        [
            'name'     => $name,
            'label'    => 'Filtres',
            'icon'     => 'filter',
            'options'  => is_array($terms) ? array_map(fn (WP_Term $term) => [
                'value' => $term->slug,
                'label' => $term->name,
                'icon'  => get_field('icon', $term) ?: null,
            ], $terms) : [],
            'selected' => resource_filter_values(get_query_var($name)),
        ],
        [
            'name'     => 'niveau',
            'label'    => 'Tags',
            'icon'     => 'pin',
            'options'  => array_map(fn ($value, $label) => ['value' => $value, 'label' => $label, 'level' => $value], array_keys($levels), $levels),
            'selected' => resource_filter_values(get_query_var('niveau')),
        ],
    ], fn (array $filter) => $filter['options'] !== []));
}

function resource_active_filters(array $filters): array
{
    $active = [];

    foreach ($filters as $filter) {
        foreach ($filter['options'] as $option) {
            if (in_array($option['value'], $filter['selected'], true)) {
                $active[] = $option + [
                    'filter' => $filter['name'],
                    'remove' => resource_filter_remove_link($filter['name'], $option['value']),
                ];
            }
        }
    }

    return $active;
}

function resource_group_taxonomy(): ?string
{
    if (is_tax('resource_theme')) {
        return 'resource_type';
    }

    return is_post_type_archive('resource') ? (RESOURCE_GROUP_VALUES[get_query_var('par')] ?? null) : null;
}

function resource_groups(iterable $posts, string $taxonomy): array
{
    $groups = [];

    foreach ($posts as $post) {
        $term = $post->terms(['taxonomy' => $taxonomy])[0] ?? null;
        $groups[$term ? $term->id : 0] ??= [
            'title'  => $term ? $term->name : 'Autres ressources',
            'anchor' => $term ? resource_group_anchor(get_term($term->id)) : null,
            'posts'  => [],
        ];
        $groups[$term ? $term->id : 0]['posts'][] = $post;
    }

    return array_values($groups);
}

function resource_group_sections(WP_Query $query, string $taxonomy): array
{
    $ids = (new WP_Query(array_merge($query->query_vars, [
        'fields'        => 'ids',
        'nopaging'      => true,
        'paged'         => 0,
        'no_found_rows' => true,
    ])))->posts;
    $per_page = max(1, (int) $query->get('posts_per_page'));
    $sections = [];

    update_object_term_cache($ids, 'resource');

    foreach ($ids as $index => $id) {
        $term = (get_the_terms($id, $taxonomy) ?: [])[0] ?? null;

        if ($term instanceof WP_Term && ! isset($sections[$term->term_id])) {
            $sections[$term->term_id] = [
                'term' => $term,
                'link' => get_pagenum_link(intdiv($index, $per_page) + 1) . '#' . resource_group_anchor($term),
            ];
        }
    }

    return array_values($sections);
}

function resource_group_anchor(WP_Term $term): string
{
    return array_search($term->taxonomy, RESOURCE_GROUP_VALUES, true) . '-' . $term->slug;
}

add_action('pre_get_posts', function (WP_Query $query) {
    if (is_admin() || ! $query->is_main_query()) {
        return;
    }

    if ($query->is_search()) {
        $query->set('post_type', 'resource');
    }

    $archive_taxonomy = match (true) {
        $query->is_tax('resource_type')  => 'resource_type',
        $query->is_tax('resource_theme') => 'resource_theme',
        default                          => null,
    };

    if (! $archive_taxonomy && ! $query->is_post_type_archive('resource')) {
        return;
    }

    $search = trim((string) $query->get('recherche'));

    if ($search !== '') {
        $query->set('s', $search);
    }

    $filter_taxonomy = $archive_taxonomy === 'resource_theme' ? 'resource_type' : 'resource_theme';
    $selected = resource_filter_values($query->get(RESOURCE_FILTER_VARS[$filter_taxonomy]));

    if ($selected !== []) {
        $tax_query = [];

        // The queried object is taken from the first tax_query clause: keep the archive's term before the filter.
        if ($archive_taxonomy) {
            $tax_query[] = ['taxonomy' => $archive_taxonomy, 'field' => 'slug', 'terms' => $query->get($archive_taxonomy)];
        }

        $tax_query[] = ['taxonomy' => $filter_taxonomy, 'field' => 'slug', 'terms' => $selected];
        $query->set('tax_query', $tax_query);
    }

    $levels = resource_filter_values($query->get('niveau'));

    if ($levels !== []) {
        $query->set('meta_query', [['key' => 'reading_level', 'value' => $levels, 'compare' => 'IN']]);
    }

    $group_taxonomy = $archive_taxonomy === 'resource_theme'
        ? 'resource_type'
        : ($archive_taxonomy ? null : (RESOURCE_GROUP_VALUES[$query->get('par')] ?? null));

    if ($group_taxonomy) {
        $query->set('group_by_taxonomy', $group_taxonomy);
    }
});

add_filter('posts_clauses', function (array $clauses, WP_Query $query) {
    $taxonomy = $query->get('group_by_taxonomy');

    if (! in_array($taxonomy, RESOURCE_GROUP_VALUES, true)) {
        return $clauses;
    }

    global $wpdb;

    $term_name = $wpdb->prepare("(SELECT t.name FROM {$wpdb->term_relationships} tr
        INNER JOIN {$wpdb->term_taxonomy} tt ON tt.term_taxonomy_id = tr.term_taxonomy_id AND tt.taxonomy = %s
        INNER JOIN {$wpdb->terms} t ON t.term_id = tt.term_id
        WHERE tr.object_id = {$wpdb->posts}.ID LIMIT 1)", $taxonomy);

    $clauses['orderby'] = "{$term_name} IS NULL, {$term_name} ASC, {$wpdb->posts}.post_date DESC";

    return $clauses;
}, 10, 2);
