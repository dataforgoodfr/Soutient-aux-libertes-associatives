<?php

add_filter('gettext_acf', function (string $translation, string $text) {
    static $missing = [
        'Are you sure you want to delete %s?' => 'Voulez-vous vraiment supprimer %s ?',
        'Are you sure you want to delete the layout?' => 'Voulez-vous vraiment supprimer cette disposition ?',
        'Collapse All' => 'Tout replier',
        'Delete %s' => 'Supprimer %s',
        'Disable' => 'Désactiver',
        'Disabled' => 'Désactivé',
        'Enable' => 'Activer',
        'Expand All' => 'Tout déplier',
        'File must be a valid image.' => 'Le fichier doit être une image valide.',
        'Maximum rows reached ({max})' => 'Nombre maximal de lignes atteint ({max})',
        'Maximum {label} {identifier} reached ({max})' => 'Nombre maximal de {identifier} « {label} » atteint ({max})',
        'More layout actions...' => 'Plus d’actions…',
        'New Label' => 'Nouveau libellé',
        'Remove Custom Label' => 'Retirer le libellé personnalisé',
        'Rename' => 'Renommer',
        'Rename Layout' => 'Renommer la disposition',
        'Toggle layout' => 'Replier ou déplier la disposition',
    ];

    return $translation === $text && isset($missing[$text]) ? $missing[$text] : $translation;
}, 10, 2);
