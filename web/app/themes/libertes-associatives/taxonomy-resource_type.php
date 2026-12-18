<?php

use Timber\Timber;

$term = Timber::get_term();

$context = Timber::context();
$context['title'] = $term->name;
$context['icon'] = $term->meta('icon');
$context['description'] = $term->description;
$context['link'] = $term->link();
$context['search_label'] = 'Rechercher dans ' . $term->name;
$context['list_title'] = $term->name;
$context['search_query'] = trim((string) get_query_var('recherche'));
$context['filters'] = resource_filters();

Timber::render('resources/archive.twig', $context);
