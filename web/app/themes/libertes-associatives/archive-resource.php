<?php

use Timber\Timber;

$context = Timber::context();
$context['title'] = 'Toutes les ressources';
$context['description'] = get_post_type_object('resource')->description;
$context['link'] = get_post_type_archive_link('resource');
$context['search_label'] = 'Rechercher une ressource';
$context['search_query'] = trim((string) get_query_var('recherche'));

Timber::render('resources/archive.twig', $context);
