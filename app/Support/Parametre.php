<?php

namespace App\Support;

use App\Models\Parametres;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Once;

class Parametre
{
    public static function get(string $cle, string $defaut = ''): string
    {
        $params = self::all();

        return $params[$cle] ?? $defaut;
    }

    public static function getInt(string $cle, int $defaut = 0): int
    {
        return (int) self::get($cle, (string) $defaut);
    }

    public static function all(): array
    {
        // Une seule vérification de schéma et une seule lecture du cache par
        // requête : les pages publiques appellent get() une dizaine de fois.
        return once(function () {
            // Table absente (installation en cours, tests, premier boot avant migration) :
            // on renvoie [] sans cacher le résultat pour ne pas figer un état vide.
            try {
                if (! Schema::hasTable((new Parametres)->getTable())) {
                    return [];
                }
            } catch (\Throwable) {
                return [];
            }

            return Cache::remember('parametres', 3600, function () {
                return Parametres::pluck('valeur', 'cle')->toArray();
            });
        });
    }

    public static function flush(): void
    {
        Cache::forget('parametres');
        Once::flush();
    }

    // Détermine le mode de vote : clôture manuelle prioritaire, sinon
    // fenêtre effective (début manuel éventuel sinon dates planifiées) avec arrêt auto.
    public static function voteMode(): string
    {
        return once(function () {
            $statut = self::get('statut_vote');
            [$debutReel, $finReelle] = static::fenetreEffective();

            if (! $debutReel || ! $finReelle) {
                return in_array($statut, ['active', 'cloture', 'off'], true) ? $statut : 'off';
            }

            $now = Carbon::now();

            // Clôture manuelle prioritaire (le bouton « Clôturer » gagne jusqu'à relance)
            if ($statut === 'cloture') {
                return 'cloture';
            }
            if ($statut === 'off') {
                return 'off';
            }

            // Démarrage manuel : reste actif, mais s'arrête tout seul à la fin effective
            if ($statut === 'active') {
                return $now->gte(Carbon::parse($finReelle)) ? 'cloture' : 'active';
            }

            // Mode automatique (aucune action manuelle) : ouverture à l'heure prévue, arrêt à la fin
            if ($now->lt(Carbon::parse($debutReel))) {
                return 'off';
            }
            if ($now->gte(Carbon::parse($finReelle))) {
                return 'cloture';
            }

            return 'active';
        });
    }

    // Fenêtre effective : si un démarrage manuel a été enregistré (debut_effectif),
    // il devient le début et la durée planifiée est reportée ; sinon les dates planifiées.
    // Retourne [debutReel|null, finReelle|null].
    public static function fenetreEffective(): array
    {
        $debut = self::get('date_debut_vote');
        $fin = self::get('date_fin_vote');

        if (! $debut || ! $fin) {
            return [null, null];
        }

        $debutPlanne = Carbon::parse($debut);
        $finPlannee = Carbon::parse($fin);
        $debutManuel = self::get('debut_effectif');

        if ($debutManuel) {
            $debutReel = Carbon::parse($debutManuel);
            $duree = max(0, $debutPlanne->diffInSeconds($finPlannee));
            $finReelle = $debutReel->copy()->addSeconds($duree);

            return [$debutReel->toDateTimeString(), $finReelle->toDateTimeString()];
        }

        return [$debutPlanne->toDateTimeString(), $finPlannee->toDateTimeString()];
    }

    // Début effectif des ovations (démarrage manuel sinon début planifié).
    public static function debutEffectif(): ?string
    {
        $manuel = self::get('debut_effectif');

        return $manuel ?: self::get('date_debut_vote') ?: null;
    }

    // Fin effective des ovations (fin planifiée décalée si démarrage manuel).
    public static function finEffective(): ?string
    {
        return static::fenetreEffective()[1];
    }
}
