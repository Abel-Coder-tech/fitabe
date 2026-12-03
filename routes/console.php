<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('sitemap:generate', function () {
    $base = rtrim(config('app.url'), '/');

    $pages = [
        ['loc' => '', 'priority' => '1.0', 'freq' => 'daily'],
        ['loc' => '/vote', 'priority' => '0.9', 'freq' => 'daily'],
        ['loc' => '/medias', 'priority' => '0.8', 'freq' => 'weekly'],
        ['loc' => '/contact', 'priority' => '0.7', 'freq' => 'weekly'],
        ['loc' => '/mentions-legales', 'priority' => '0.3', 'freq' => 'monthly'],
        ['loc' => '/confidentialite', 'priority' => '0.3', 'freq' => 'monthly'],
        ['loc' => '/cgu', 'priority' => '0.3', 'freq' => 'monthly'],
        ['loc' => '/reglement', 'priority' => '0.3', 'freq' => 'monthly'],
    ];

    $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

    foreach ($pages as $page) {
        $xml .= "  <url>\n";
        $xml .= '    <loc>'.$base.$page['loc']."</loc>\n";
        $xml .= '    <lastmod>'.now()->toDateString()."</lastmod>\n";
        $xml .= '    <changefreq>'.$page['freq']."</changefreq>\n";
        $xml .= '    <priority>'.$page['priority']."</priority>\n";
        $xml .= "  </url>\n";
    }

    $xml .= '</urlset>'."\n";

    file_put_contents(public_path('sitemap.xml'), $xml);

    $this->info('Sitemap generated: '.public_path('sitemap.xml'));
})->purpose('Generate sitemap.xml');

Schedule::command('votes:verifier-fedapay --pages=5 --sans-rejet')->everyFiveMinutes()->withoutOverlapping();

// Filet de sécurité : la vérification toutes les 5 minutes ne couvre que les
// 125 dernières transactions. Ce passage nocturne ratisse beaucoup plus large
// pour rattraper un paiement dont le webhook s'est perdu.
Schedule::command('votes:verifier-fedapay --pages=200 --sans-rejet')->dailyAt('03:00')->withoutOverlapping();

// Contrôle quotidien : votes bloqués en attente, dérive des compteurs, erreurs.
Schedule::command('votes:audit --heures=24')->dailyAt('07:00')->withoutOverlapping();

// Pré-génère les variantes WebP des images téléversées (les variantes déjà
// présentes sont simplement ignorées).
Schedule::command('images:optimiser')->dailyAt('04:15')->withoutOverlapping();
