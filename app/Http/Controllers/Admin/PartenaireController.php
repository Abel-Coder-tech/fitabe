<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Partenaires;
use App\Support\OptimiseurImage;
use Illuminate\Http\Request;

class PartenaireController extends Controller
{
    // Affiche la liste paginée des partenaires
    public function index()
    {
        $partenaires = Partenaires::latest()->paginate(request()->integer('per_page', 10));

        return view('admin.partenaires.index', compact('partenaires'));
    }

    // Affiche le formulaire de création
    public function create()
    {
        return view('admin.partenaires.create');
    }

    // Enregistre un nouveau partenaire
    public function store(Request $request)
    {
        $messages = [
            'nom.required' => 'Le nom du partenaire est requis.',
            'nom.max' => 'Le nom ne doit pas dépasser :max caractères.',
            'logo.image' => 'Le fichier doit être une image.',
            'logo.max' => 'Le logo ne doit pas dépasser 2 Mo.',
            'site_web.url' => 'Le site web doit être une URL valide.',
        ];

        $validated = $request->validate([
            'nom' => 'required|string|max:200',
            'logo' => 'nullable|image|max:2048',
            'site_web' => 'nullable|url|max:255',
            'description' => 'nullable|string',
            'ordre_affichage' => 'nullable|integer|min:0',
        ], $messages);

        if ($request->hasFile('logo')) {
            $validated['logo'] = OptimiseurImage::enregistrerUpload($request->file('logo'), 'logos', 'logo');
        }

        Partenaires::create($validated);

        return to_route('admin.partenaires.index')->with('success', 'Partenaire créé avec succès.');
    }

    // Redirige vers l'édition (pas de vue show dédiée)
    public function show(Partenaires $partenaire)
    {
        return to_route('admin.partenaires.edit', $partenaire);
    }

    // Affiche le formulaire d'édition
    public function edit(Partenaires $partenaire)
    {
        return view('admin.partenaires.edit', compact('partenaire'));
    }

    // Met à jour un partenaire existant
    public function update(Request $request, Partenaires $partenaire)
    {
        $messages = [
            'nom.required' => 'Le nom du partenaire est requis.',
            'nom.max' => 'Le nom ne doit pas dépasser :max caractères.',
            'logo.image' => 'Le fichier doit être une image.',
            'logo.max' => 'Le logo ne doit pas dépasser 2 Mo.',
            'site_web.url' => 'Le site web doit être une URL valide.',
        ];

        $validated = $request->validate([
            'nom' => 'required|string|max:200',
            'logo' => 'nullable|image|max:2048',
            'site_web' => 'nullable|url|max:255',
            'description' => 'nullable|string',
            'ordre_affichage' => 'nullable|integer|min:0',
        ], $messages);

        if ($request->hasFile('logo')) {
            $validated['logo'] = OptimiseurImage::enregistrerUpload($request->file('logo'), 'logos', 'logo');
        }

        $partenaire->update($validated);

        return to_route('admin.partenaires.index')->with('success', 'Partenaire mis à jour avec succès.');
    }

    // Supprime un partenaire
    public function destroy(Partenaires $partenaire)
    {
        $partenaire->forceDelete();

        return to_route('admin.partenaires.index')->with('success', 'Partenaire supprimé avec succès.');
    }
}
