<?php

use Timber\Timber;

$context = Timber::context();
$context['search_query'] = get_search_query(false);

Timber::render('resources/search.twig', $context);
