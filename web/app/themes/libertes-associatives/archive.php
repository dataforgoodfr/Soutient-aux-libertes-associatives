<?php

use Timber\Timber;

$context = Timber::context();
$context['title'] = get_the_archive_title();

Timber::render('posts/archive.twig', $context);
