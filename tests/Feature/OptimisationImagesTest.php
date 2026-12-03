<?php

namespace Tests\Feature;

use App\Models\Partenaires;
use App\Support\OptimiseurImage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OptimisationImagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_televersement_genere_une_variante_webp_plus_legere(): void
    {
        Storage::fake('public');

        $fichier = UploadedFile::fake()->image('logo.png', 1200, 1200);
        $chemin = OptimiseurImage::enregistrerUpload($fichier, 'logos', 'logo');
        $variante = OptimiseurImage::cheminVariante($chemin, 'logo');

        $this->assertTrue(Storage::disk('public')->exists($chemin));
        $this->assertTrue(Storage::disk('public')->exists($variante));
        $this->assertStringEndsWith('.webp', $variante);
        $this->assertLessThan(
            Storage::disk('public')->size($chemin),
            Storage::disk('public')->size($variante)
        );
    }

    public function test_le_budget_limite_les_generations_par_requete(): void
    {
        Storage::fake('public');
        config(['images.budget_generation' => 1]);

        Storage::disk('public')->put('logos/a.jpg', file_get_contents(public_path('images/logo.png')));
        Storage::disk('public')->put('logos/b.jpg', file_get_contents(public_path('images/logo.png')));

        $premiere = OptimiseurImage::urlStockage('logos/a.jpg', 'logo');
        $seconde = OptimiseurImage::urlStockage('logos/b.jpg', 'logo');

        $this->assertStringContainsString('/storage/logos/optimises/a-400.webp', $premiere);
        $this->assertStringContainsString('/storage/logos/b.jpg', $seconde);
        $this->assertTrue(Storage::disk('public')->exists('logos/optimises/a-400.webp'));
        $this->assertFalse(Storage::disk('public')->exists('logos/optimises/b-400.webp'));
    }

    public function test_le_logo_d_un_partenaire_utilise_la_variante_optimisee(): void
    {
        Storage::fake('public');

        Storage::disk('public')->put('logos/partenaire.jpg', file_get_contents(public_path('images/logo.png')));

        $partenaire = Partenaires::create([
            'nom' => 'Partenaire test',
            'logo' => 'logos/partenaire.jpg',
        ]);

        $url = $partenaire->logo_url;

        $this->assertStringContainsString('/storage/logos/optimises/partenaire-400.webp', $url);
        $this->assertTrue(Storage::disk('public')->exists('logos/optimises/partenaire-400.webp'));
    }
}
