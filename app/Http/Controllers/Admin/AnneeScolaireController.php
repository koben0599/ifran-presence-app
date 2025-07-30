<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnneeScolaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AnneeScolaireController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $anneesScolaires = AnneeScolaire::orderBy('date_debut', 'desc')->get();
        return view('admin.annees-scolaires.index', compact('anneesScolaires'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.annees-scolaires.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255|unique:annees_scolaires',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'description' => 'nullable|string',
            'est_actif' => 'boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $anneeScolaire = AnneeScolaire::create($request->all());

        // Si cette année scolaire est marquée comme active, désactiver les autres
        if ($request->boolean('est_actif')) {
            $anneeScolaire->activate();
        }

        return redirect()->route('admin.annees-scolaires.index')
            ->with('success', 'Année scolaire créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(AnneeScolaire $anneeScolaire)
    {
        $classes = $anneeScolaire->classes()->withCount('etudiants')->get();
        return view('admin.annees-scolaires.show', compact('anneeScolaire', 'classes'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AnneeScolaire $anneeScolaire)
    {
        return view('admin.annees-scolaires.edit', compact('anneeScolaire'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AnneeScolaire $anneeScolaire)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255|unique:annees_scolaires,nom,' . $anneeScolaire->id,
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'description' => 'nullable|string',
            'est_actif' => 'boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $anneeScolaire->update($request->all());

        // Si cette année scolaire est marquée comme active, désactiver les autres
        if ($request->boolean('est_actif')) {
            $anneeScolaire->activate();
        }

        return redirect()->route('admin.annees-scolaires.index')
            ->with('success', 'Année scolaire mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AnneeScolaire $anneeScolaire)
    {
        // Vérifier s'il y a des classes associées
        if ($anneeScolaire->classes()->count() > 0) {
            return redirect()->route('admin.annees-scolaires.index')
                ->with('error', 'Impossible de supprimer cette année scolaire car elle contient des classes.');
        }

        $anneeScolaire->delete();

        return redirect()->route('admin.annees-scolaires.index')
            ->with('success', 'Année scolaire supprimée avec succès.');
    }

    /**
     * Activer une année scolaire
     */
    public function activate(AnneeScolaire $anneeScolaire)
    {
        $anneeScolaire->activate();

        return redirect()->route('admin.annees-scolaires.index')
            ->with('success', 'Année scolaire activée avec succès.');
    }

    /**
     * Obtenir l'année scolaire active (API)
     */
    public function getActive()
    {
        $anneeActive = AnneeScolaire::getActive();
        return response()->json($anneeActive);
    }
}
