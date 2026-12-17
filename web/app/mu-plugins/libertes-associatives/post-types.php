<?php

add_action('init', function () {
    remove_post_type_support('post', 'editor');
    remove_post_type_support('page', 'editor');

    register_post_type('resource', [
        'labels' => [
            'name'                  => 'Ressources',
            'singular_name'         => 'Ressource',
            'menu_name'             => 'Ressources',
            'all_items'             => 'Toutes les ressources',
            'add_new'               => 'Ajouter',
            'add_new_item'          => 'Ajouter une ressource',
            'edit_item'             => 'Modifier la ressource',
            'new_item'              => 'Nouvelle ressource',
            'view_item'             => 'Voir la ressource',
            'view_items'            => 'Voir les ressources',
            'search_items'          => 'Rechercher une ressource',
            'not_found'             => 'Aucune ressource trouvée',
            'not_found_in_trash'    => 'Aucune ressource dans la corbeille',
            'archives'              => 'Archives des ressources',
            'featured_image'        => 'Image de la ressource',
            'set_featured_image'    => 'Définir l’image de la ressource',
            'remove_featured_image' => 'Retirer l’image de la ressource',
            'use_featured_image'    => 'Utiliser comme image de la ressource',
            'item_published'        => 'Ressource publiée.',
            'item_updated'          => 'Ressource mise à jour.',
        ],
        'public'        => true,
        'show_in_rest'  => true,
        'has_archive'   => 'ressources',
        'rewrite'       => ['slug' => 'ressources', 'with_front' => false],
        'menu_icon'     => 'dashicons-book-alt',
        'menu_position' => 5,
        'supports'      => ['title', 'excerpt', 'thumbnail', 'revisions'],
    ]);

    $single_term_taxonomy = [
        'public'             => true,
        'hierarchical'       => false,
        'show_admin_column'  => true,
        'show_in_quick_edit' => false,
        'show_in_rest'       => false,
        'meta_box_cb'        => false,
    ];

    register_taxonomy('resource_type', 'resource', $single_term_taxonomy + [
        'rewrite' => ['slug' => 'type', 'with_front' => false],
        'labels' => [
            'name'          => 'Types de ressources',
            'singular_name' => 'Type de ressources',
            'menu_name'     => 'Types de ressources',
            'all_items'     => 'Tous les types',
            'edit_item'     => 'Modifier le type',
            'update_item'   => 'Mettre à jour le type',
            'add_new_item'  => 'Ajouter un type',
            'new_item_name' => 'Nom du nouveau type',
            'search_items'  => 'Rechercher un type',
            'not_found'     => 'Aucun type trouvé',
            'back_to_items' => '← Retour aux types',
        ],
    ]);

    register_taxonomy('resource_theme', 'resource', $single_term_taxonomy + [
        'rewrite' => ['slug' => 'theme', 'with_front' => false],
        'labels' => [
            'name'          => 'Thèmes',
            'singular_name' => 'Thème',
            'menu_name'     => 'Thèmes',
            'all_items'     => 'Tous les thèmes',
            'edit_item'     => 'Modifier le thème',
            'update_item'   => 'Mettre à jour le thème',
            'add_new_item'  => 'Ajouter un thème',
            'new_item_name' => 'Nom du nouveau thème',
            'search_items'  => 'Rechercher un thème',
            'not_found'     => 'Aucun thème trouvé',
            'back_to_items' => '← Retour aux thèmes',
        ],
    ]);
});
