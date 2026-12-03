<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Génération à la volée
    |--------------------------------------------------------------------------
    |
    | Lorsqu'une variante WebP n'existe pas encore, elle peut être générée à
    | la première requête. Cela permet d'optimiser les images déjà en ligne
    | sans attendre l'exécution de la commande `images:optimiser`.
    |
    | Les images livrées avec l'application (dossier public/) sont générées à
    | l'avance et versionnées : leur génération à la volée reste désactivée
    | pour éviter d'écrire dans le dossier public en production.
    |
    */

    'generation_a_la_volee' => env('IMAGES_GENERATION_A_LA_VOLEE', true),

    'generation_publique_a_la_volee' => env('IMAGES_GENERATION_PUBLIQUE_A_LA_VOLEE', false),

    /*
    |--------------------------------------------------------------------------
    | Budget de génération par requête
    |--------------------------------------------------------------------------
    |
    | Les pages qui affichent beaucoup d'images (galerie) ne génèrent que
    | quelques variantes à la fois, afin de ne pas dépasser le temps maximal
    | d'exécution d'un script PHP. Le reste est traité aux visites suivantes
    | ou par la commande `images:optimiser`.
    |
    */

    'budget_generation' => env('IMAGES_BUDGET_GENERATION', 6),

];
