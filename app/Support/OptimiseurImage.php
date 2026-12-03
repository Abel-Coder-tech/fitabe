<?php

namespace App\Support;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use Throwable;

/**
 * Génère des variantes WebP légères des images servies par le site.
 *
 * Les fichiers d'origine ne sont jamais modifiés ni supprimés : les variantes
 * sont écrites dans un sous-dossier « optimises » et servies à leur place.
 */
class OptimiseurImage
{
    /**
     * Profils de redimensionnement.
     *
     * Les dimensions correspondent à la taille d'affichage maximale (avec une
     * marge pour les écrans haute densité), pas à la taille des originaux.
     */
    public const PROFILS = [
        // Logos de partenaires affichés dans des vignettes de 140 x 80 px.
        'logo' => ['largeur' => 400, 'hauteur' => 400, 'qualite' => 82],
        // Bannière d'en-tête pleine largeur.
        'hero' => ['largeur' => 1600, 'hauteur' => 1600, 'qualite' => 78],
        // Carrousel de présentation (480 px de large à l'écran).
        'categorie' => ['largeur' => 900, 'hauteur' => 900, 'qualite' => 78],
        // Portraits des promoteurs (500 px de large).
        'promoteur' => ['largeur' => 700, 'hauteur' => 700, 'qualite' => 82],
        // Logo du site (en-tête, pied de page, favicon source).
        'brand' => ['largeur' => 512, 'hauteur' => 512, 'qualite' => 85],
        // Photos des soutiens (cartes de 320 px de haut).
        'soutien' => ['largeur' => 640, 'hauteur' => 800, 'qualite' => 80],
        // Photos des candidats (cartes de la page de vote).
        'candidat' => ['largeur' => 800, 'hauteur' => 1000, 'qualite' => 80],
        // Photos de la galerie (vignettes et lightbox).
        'media' => ['largeur' => 1200, 'hauteur' => 1200, 'qualite' => 80],
    ];

    /**
     * Sources dont la génération a déjà échoué pendant la requête courante.
     *
     * @var array<string, bool>
     */
    private static array $echecs = [];

    /**
     * Nombre de variantes encore autorisées pour la requête courante.
     *
     * Sur une page qui affiche des dizaines d'images (galerie), générer toutes
     * les variantes pendant le rendu peut dépasser le temps maximal d'un
     * script PHP. On limite donc le travail par requête : les variantes
     * restantes sont créées lors des visites suivantes ou par la commande.
     */
    private static ?int $budget = null;

    public static function profil(string $nom): array
    {
        if (! isset(self::PROFILS[$nom])) {
            throw new InvalidArgumentException("Profil d'image inconnu : {$nom}");
        }

        return self::PROFILS[$nom];
    }

    /**
     * Chemin relatif de la variante, dans le même disque que la source.
     */
    public static function cheminVariante(string $chemin, string $profil): string
    {
        $info = pathinfo($chemin);
        $dossier = in_array($info['dirname'] ?? '.', ['.', ''], true) ? '' : $info['dirname'].'/';
        $suffixe = self::profil($profil)['largeur'];

        return $dossier.'optimises/'.$info['filename'].'-'.$suffixe.'.webp';
    }

    /**
     * URL publique d'une image stockée sur le disque « public ».
     */
    public static function urlStockage(?string $chemin, string $profil): string
    {
        $chemin = (string) $chemin;

        if (preg_match('#^https?://#i', $chemin)) {
            return $chemin;
        }

        $chemin = self::normaliser($chemin);
        if ($chemin === '') {
            return '';
        }

        $disque = Storage::disk('public');
        $variante = self::cheminVariante($chemin, $profil);

        if ($disque->exists($variante)) {
            return $disque->url($variante);
        }

        // Filet de sécurité : la première requête génère la variante, les
        // suivantes sont servies directement depuis le fichier statique.
        if (config('images.generation_a_la_volee', true) && self::autoriserGeneration() && self::genererVarianteStockage($chemin, $profil)) {
            return $disque->url($variante);
        }

        return $disque->url($chemin);
    }

    /**
     * URL publique d'une image livrée avec l'application (dossier public/).
     */
    public static function urlPublique(string $chemin, string $profil): string
    {
        if (preg_match('#^https?://#i', $chemin)) {
            return $chemin;
        }

        $chemin = self::normaliser($chemin);
        if ($chemin === '') {
            return '';
        }

        $variante = self::cheminVariante($chemin, $profil);

        if (is_file(public_path($variante))) {
            return asset($variante);
        }

        if (config('images.generation_publique_a_la_volee', false) && self::autoriserGeneration() && self::generer(public_path($chemin), public_path($variante), $profil)) {
            return asset($variante);
        }

        return asset($chemin);
    }

    /**
     * Réinitialise le budget de génération (tests et processus longs).
     */
    public static function reinitialiserBudget(): void
    {
        self::$budget = null;
    }

    /**
     * Indique s'il reste du budget de génération pour cette requête.
     */
    private static function autoriserGeneration(): bool
    {
        if (self::$budget === null) {
            self::$budget = (int) config('images.budget_generation', 6);
        }

        if (self::$budget <= 0) {
            return false;
        }

        self::$budget--;

        return true;
    }

    /**
     * Enregistre un fichier téléversé puis génère sa variante optimisée.
     */
    public static function enregistrerUpload(UploadedFile $fichier, string $dossier, string $profil): string
    {
        $chemin = $fichier->store($dossier, 'public');

        if ($chemin) {
            self::genererVarianteStockage($chemin, $profil);
        }

        return (string) $chemin;
    }

    /**
     * Génère la variante d'un fichier du disque « public ».
     */
    public static function genererVarianteStockage(string $chemin, string $profil): bool
    {
        $disque = Storage::disk('public');

        if (! $disque->exists($chemin)) {
            return false;
        }

        $source = $disque->path($chemin);
        $variante = self::cheminVariante($chemin, $profil);
        $destination = $disque->path($variante);

        return self::generer($source, $destination, $profil);
    }

    /**
     * Crée une variante WebP à partir d'un fichier source.
     *
     * @param  string  $source  Chemin absolu de la source.
     * @param  string  $destination  Chemin absolu de la variante.
     */
    public static function generer(string $source, string $destination, string $profil): bool
    {
        if (isset(self::$echecs[$source])) {
            return false;
        }

        if (! function_exists('imagewebp') || ! function_exists('imagecreatefromstring')) {
            return false;
        }

        $config = self::profil($profil);
        $temporaire = null;

        try {
            if (! is_file($source) || filesize($source) === 0) {
                return false;
            }

            $infos = @getimagesize($source);
            if ($infos === false) {
                return false;
            }

            // Au-delà de 40 mégapixels, le décodage peut dépasser la mémoire
            // autorisée par l'hébergement : on préfère conserver l'original.
            if (($infos[0] * $infos[1]) > 40_000_000) {
                self::$echecs[$source] = true;
                Log::warning("Image trop grande pour être optimisée : {$source}");

                return false;
            }

            @ini_set('memory_limit', '512M');

            // Évite un dépassement de mémoire fatal sur les hébergements qui
            // n'autorisent pas la hausse de memory_limit.
            $limiteMemoire = self::limiteMemoireOctets();
            $memoireEstimee = $infos[0] * $infos[1] * 4 * 1.5;

            if ($limiteMemoire > 0 && $memoireEstimee > $limiteMemoire * 0.7) {
                self::$echecs[$source] = true;
                Log::warning("Image trop lourde en mémoire pour être optimisée : {$source}");

                return false;
            }

            $donnees = file_get_contents($source);
            if ($donnees === false) {
                return false;
            }

            $image = @imagecreatefromstring($donnees);
            unset($donnees);

            if (! $image instanceof GdImage) {
                self::$echecs[$source] = true;

                return false;
            }

            $image = self::appliquerOrientation($image, $source);
            $largeur = imagesx($image);
            $hauteur = imagesy($image);

            $ratio = min($config['largeur'] / $largeur, $config['hauteur'] / $hauteur, 1);
            $nouvelleLargeur = max(1, (int) round($largeur * $ratio));
            $nouvelleHauteur = max(1, (int) round($hauteur * $ratio));

            if ($ratio < 1) {
                $redimensionnee = imagescale($image, $nouvelleLargeur, $nouvelleHauteur, IMG_BICUBIC_FIXED);
                imagedestroy($image);

                if (! $redimensionnee instanceof GdImage) {
                    self::$echecs[$source] = true;

                    return false;
                }

                $image = $redimensionnee;
            }

            // WebP n'accepte pas les images en palette (certains JPEG/PNG).
            if (! imageistruecolor($image)) {
                imagepalettetotruecolor($image);
            }

            // Conserve la transparence des PNG (logos notamment).
            imagealphablending($image, false);
            imagesavealpha($image, true);

            File::ensureDirectoryExists(dirname($destination));

            $temporaire = $destination.'.tmp-'.getmypid().'-'.bin2hex(random_bytes(4));

            if (! imagewebp($image, $temporaire, $config['qualite'])) {
                imagedestroy($image);
                @unlink($temporaire);
                self::$echecs[$source] = true;

                return false;
            }

            imagedestroy($image);

            if (! @rename($temporaire, $destination)) {
                @unlink($temporaire);
                self::$echecs[$source] = true;

                return false;
            }

            return true;
        } catch (Throwable $e) {
            if ($temporaire !== null) {
                @unlink($temporaire);
            }

            self::$echecs[$source] = true;
            report($e);

            return false;
        }
    }

    /**
     * Retourne la limite mémoire en octets, ou -1 si elle est illimitée.
     */
    private static function limiteMemoireOctets(): int
    {
        $valeur = trim((string) ini_get('memory_limit'));

        if ($valeur === '' || $valeur === '-1') {
            return -1;
        }

        $unite = strtolower(substr($valeur, -1));
        $nombre = (int) $valeur;

        return match ($unite) {
            'g' => $nombre * 1024 * 1024 * 1024,
            'm' => $nombre * 1024 * 1024,
            'k' => $nombre * 1024,
            default => $nombre,
        };
    }

    private static function normaliser(string $chemin): string
    {
        $chemin = str_replace('\\', '/', trim($chemin));
        $chemin = ltrim($chemin, '/');
        $chemin = preg_replace('#^storage/#', '', $chemin) ?? $chemin;

        return $chemin;
    }

    /**
     * Applique l'orientation EXIF des photos prises au téléphone.
     */
    private static function appliquerOrientation(GdImage $image, string $source): GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data($source);
        $orientation = (int) ($exif['Orientation'] ?? 1);

        $angle = match ($orientation) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        if ($angle === 0) {
            return $image;
        }

        $tournee = imagerotate($image, $angle, 0);

        if (! $tournee instanceof GdImage) {
            return $image;
        }

        imagedestroy($image);

        return $tournee;
    }
}
