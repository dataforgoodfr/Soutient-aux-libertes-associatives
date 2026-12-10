<?php

use Timber\Timber;

$context = Timber::context();
$context['term'] = Timber::get_term();

Timber::render('resources/theme.twig', $context);
