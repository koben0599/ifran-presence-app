<?php

namespace App\Http\Controllers;

use App\Models\Presence;
use App\Models\Seance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PresenceController extends Controller
{
    /**
     * Display a listing of the sessions for presence management.
     */
    public function index()
    {
        $user = auth()->user();
        $seances = collect();

        if ($user->isEnseignant()) {
            $seances = $user->seancesEnseignant()
                ->accessibleByEnseignant()
                ->with(['module', 'classe'])
                ->orderBy('date_debut', 'desc')
                ->get();
        } elseif ($user->isCoordinateur()) {
            $seances = Seance::whereIn('type', ['elearning', 'workshop'])
                ->with(['module', 'classe'])
                ->orderBy('date_debut', 'desc')
                ->get();
        }

        return view('presence.index', compact('seances'));
    }

    /**
     * Show the form for editing the presences for a specific session.
     */
    public function saisie($seanceId)
    {
        $seance = Seance::with([
            'module',
            'classe.etudiants' => function ($query) {
                $query->where('role', 'etudiant');
            },
            'enseignant',
            'presences'
        ])->findOrFail($seanceId);

        $this->authorize('view', $seance);

        $user = auth()->user();
        if (!$seance->canSaisir($user)) {
            return redirect()->route('presence.index')->with('error', 'Accès non autorisé ou période de modification dépassée.');
        }

        $etudiants = $seance->classe ? $seance->classe->etudiants : collect();
        $message = $etudiants->isEmpty() ? "Aucun étudiant n'est actuellement associé à la classe " . ($seance->classe?->nom ?? 'N/A') . "." : null;

        $presences = $etudiants->mapWithKeys(function ($etudiant) use ($seance) {
            $presence = $seance->presences->firstWhere('etudiant_id', $etudiant->id);
            return [$etudiant->id => $presence ? $presence->statut : 'present'];
        });

        Log::info('PresenceController::saisie', [
            'seance_id' => $seance->id,
            'classe_id' => $seance->classe?->id,
            'classe_nom' => $seance->classe?->nom,
            'etudiants_count' => $etudiants->count(),
            'etudiants_ids' => $etudiants->pluck('id')->toArray(),
        ]);

        return view('enseignant.saisie-presences', compact('seance', 'etudiants', 'presences', 'message'));
    }

    /**
     * Store or update presences for a session.
     */
    public function store(Request $request, Seance $seance)
    {
        $this->authorize('update', $seance);

        $user = auth()->user();
        if (!$seance->canSaisir($user)) {
            return redirect()->route('presence.index')->with('error', 'Accès non autorisé ou période de modification dépassée.');
        }

        foreach ($request->presences as $etudiant_id => $statut) {
            Presence::updateOrCreate(
                ['etudiant_id' => $etudiant_id, 'seance_id' => $seance->id],
                ['statut' => $statut]
            );
        }

        return redirect()->route('presence.index')->with('success', 'Présences enregistrées avec succès.');
    }
}
