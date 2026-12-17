<?php

const RESOURCE_READING_LEVEL_FIELD = 'field_6b1b0416b6cf4';

add_filter('query_vars', function (array $vars) {
    array_push($vars, 'recherche', 'thematique', 'niveau');

    return $vars;
});

function resource_filter_values(mixed $value): array
{
    $values = is_array($value) ? $value : [];

    return array_values(array_unique(array_filter(array_map('sanitize_title', array_filter($values, 'is_string')))));
}

function resource_filters(): array
{
    $themes = get_terms(['taxonomy' => 'resource_theme', 'hide_empty' => true]);
    $levels = function_exists('acf_get_field') ? (acf_get_field(RESOURCE_READING_LEVEL_FIELD)['choices'] ?? []) : [];

    return array_values(array_filter([
        [
            'name'     => 'thematique',
            'label'    => 'Filtres',
            'icon'     => 'filter',
            'options'  => is_array($themes) ? array_map(fn (WP_Term $term) => ['value' => $term->slug, 'label' => $term->name], $themes) : [],
            'selected' => resource_filter_values(get_query_var('thematique')),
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

    if (! $query->is_tax('resource_type') && ! $query->is_post_type_archive('resource')) {
        return;
    }

    $themes = resource_filter_values($query->get('thematique'));

    if ($themes !== []) {
        $tax_query = [];

        // The queried object is taken from the first tax_query clause: keep the archive's type before the theme filter.
        if ($query->get('resource_type')) {
            $tax_query[] = ['taxonomy' => 'resource_type', 'field' => 'slug', 'terms' => $query->get('resource_type')];
        }

        $tax_query[] = ['taxonomy' => 'resource_theme', 'field' => 'slug', 'terms' => $themes];
        $query->set('tax_query', $tax_query);
    }

    $levels = resource_filter_values($query->get('niveau'));

    if ($levels !== []) {
        $query->set('meta_query', [['key' => 'reading_level', 'value' => $levels, 'compare' => 'IN']]);
    }
});
