<?php

use Timber\Timber;

$group_taxonomy = resource_group_taxonomy();
$group = array_search($group_taxonomy, RESOURCE_GROUP_VALUES, true);

$context = Timber::context();
$context['title'] = match ($group) {
    'theme' => 'Ressources par thème',
    'type'  => 'Ressources par type',
    default => 'Toutes les ressources',
};
$context['description'] = get_post_type_object('resource')->description;
$context['link'] = $group ? add_query_arg('par', $group, get_post_type_archive_link('resource')) : get_post_type_archive_link('resource');
$context['hidden_fields'] = $group ? ['par' => $group] : [];
$context['search_label'] = 'Rechercher une ressource';
$context['search_query'] = trim((string) get_query_var('recherche'));
$context['filters'] = resource_filters();

if ($group_taxonomy) {
    $context['groups'] = resource_groups($context['posts'], $group_taxonomy);
    $context['show_theme'] = $group_taxonomy !== 'resource_theme';
}

Timber::render('resources/archive.twig', $context);
