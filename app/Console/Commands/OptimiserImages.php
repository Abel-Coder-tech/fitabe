<?php

namespace App\Console\Commands;

use App\Support\OptimiseurImage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Throwable;

class OptimiserImages extends Command
{
    protected $signature = 'images:optimiser
                            {--dry : Simuler sans écrire de fichier}
                            {--force : Recalculer les variantes déjà présentes}
                            {--profil= : Limiter à un profil (logo, hero, categorie, promoteur, brand, soutien, candidat, media)}';

    protected $description = 'Génère des variantes WebP légères pour les images publiques et les téléversements';

    public function handle(): int
    {
        @ini_set('memory_limit', '512M');

        $profilFiltre = $this->option('profil');

        if ($profilFiltre !== null && ! isset(OptimiseurImage::PROFILS[$profilFiltre])) {
            $this->error("Profil inconnu : {$profilFiltre}");

            return self::FAILURE;
        }

        $dry = (bool) $this->option('dry');
        $force = (bool) $this->option('force');

        $stockage = [
            'logos' => 'logo',
            'soutiens' => 'soutien',
            'photos' => 'candidat',
            'medias' => 'media',
        ];

        $fichiersPublics = [
            'images/hero.jpg' => 'hero',
            'images/logo.png' => 'brand',
        ];

        $dossiersPublics = [
            'images/categories' => 'categorie',
            'images/promoteurs' => 'promoteur',
        ];

        $traites = 0;
        $ignores = 0;
        $erreurs = 0;
        $avant = 0;
        $apres = 0;

        $comptabiliser = function (string $source, string $destination, string $profil) use ($dry, $force, $profilFiltre, &$traites, &$ignores, &$erreurs, &$avant, &$apres) {
            if ($profilFiltre !== null && $profilFiltre !== $profil) {
                return;
            }

            if (! is_file($source) || filesize($source) === 0) {
                return;
            }

            if (! $force && is_file($destination)) {
                $ignores++;

                return;
            }

            $tailleSource = (int) filesize($source);

            if ($dry) {
                $this->line(sprintf(
                    '[dry] %-10s %8.1f Ko  %s',
                    $profil,
                    $tailleSource / 1024,
                    $source
                ));
                $traites++;
                $avant += $tailleSource;

                return;
            }

            try {
                if (OptimiseurImage::generer($source, $destination, $profil)) {
                    $tailleVariante = (int) filesize($destination);
                    $traites++;
                    $avant += $tailleSource;
                    $apres += $tailleVariante;

                    $this->line(sprintf(
                        '%-10s %8.1f Ko -> %7.1f Ko  %s',
                        $profil,
                        $tailleSource / 1024,
                        $tailleVariante / 1024,
                        str_replace(base_path().'/', '', $destination)
                    ));
                } else {
                    $erreurs++;
                    $this->warn("Échec : {$source}");
                }
            } catch (Throwable $e) {
                $erreurs++;
                $this->warn("Erreur sur {$source} : {$e->getMessage()}");
            }
        };

        // Fichiers téléversés (disque public).
        $disque = Storage::disk('public');

        foreach ($stockage as $dossier => $profil) {
            if ($profilFiltre !== null && $profilFiltre !== $profil) {
                continue;
            }

            if (! $disque->exists($dossier)) {
                continue;
            }

            foreach ($disque->files($dossier) as $chemin) {
                if (! $this->estImage($chemin) || str_contains($chemin, '/optimises/')) {
                    continue;
                }

                $comptabiliser(
                    $disque->path($chemin),
                    $disque->path(OptimiseurImage::cheminVariante($chemin, $profil)),
                    $profil
                );
            }
        }

        // Images livrées avec l'application.
        foreach ($fichiersPublics as $chemin => $profil) {
            $comptabiliser(
                public_path($chemin),
                public_path(OptimiseurImage::cheminVariante($chemin, $profil)),
                $profil
            );
        }

        foreach ($dossiersPublics as $dossier => $profil) {
            if ($profilFiltre !== null && $profilFiltre !== $profil) {
                continue;
            }

            $cheminAbsolu = public_path($dossier);

            if (! is_dir($cheminAbsolu)) {
                continue;
            }

            foreach (File::files($cheminAbsolu) as $fichier) {
                if (! $this->estImage($fichier->getFilename())) {
                    continue;
                }

                $relatif = $dossier.'/'.$fichier->getFilename();

                $comptabiliser(
                    $fichier->getPathname(),
                    public_path(OptimiseurImage::cheminVariante($relatif, $profil)),
                    $profil
                );
            }
        }

        $this->newLine();
        $this->info(sprintf(
            '%d variante(s) générée(s), %d déjà présente(s), %d erreur(s).',
            $traites,
            $ignores,
            $erreurs
        ));

        if (! $dry && $avant > 0) {
            $this->line(sprintf(
                'Poids traité : %.1f Mo -> %.1f Mo (économie de %.0f %%).',
                $avant / 1024 / 1024,
                $apres / 1024 / 1024,
                (1 - ($apres / max(1, $avant))) * 100
            ));
        }

        return $erreurs > 0 ? self::FAILURE : self::SUCCESS;
    }

    private function estImage(string $chemin): bool
    {
        return (bool) preg_match('/\.(jpe?g|png|webp|gif)$/i', $chemin);
    }
}
