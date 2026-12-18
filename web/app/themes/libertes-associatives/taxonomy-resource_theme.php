<?php

use Timber\Timber;

global $wp_query;

$term = Timber::get_term();
$context = Timber::context();

$context['title'] = $term->name;
$context['image'] = Timber::get_image($term->meta('image'));
$context['description'] = $term->description;
$context['link'] = $term->link();
$context['search_label'] = 'Rechercher dans ' . $term->name;
$context['search_query'] = trim((string) get_query_var('recherche'));
$context['filters'] = resource_filters('resource_type');
$context['groups'] = resource_groups($context['posts'], 'resource_type');
$context['show_theme'] = false;
$context['type_links'] = array_map(fn (array $section) => [
    'term' => Timber::get_term($section['term']),
    'link' => $section['link'],
], resource_group_sections($wp_query, 'resource_type'));

Timber::render('resources/archive.twig', $context);
