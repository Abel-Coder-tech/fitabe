<?php

use App\Support\OptimiseurImage;

if (! function_exists('image_optimisee')) {
    /**
     * URL d'une image du dossier public/, avec repli sur l'original.
     */
    function image_optimisee(string $chemin, string $profil): string
    {
        return OptimiseurImage::urlPublique($chemin, $profil);
    }
}
