<?php

namespace App\Http\Controllers;

use App\Models\Presence;
use Illuminate\Http\Request;
use App\Models\Seance;
use App\Models\User;

class PresenceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();
        if ($user->isEnseignant()) {
            // L'enseignant voit ses séances à venir ou passées
            $seances = $user->seancesEnseignant()
                ->with(['module', 'classe'])
                ->orderBy('date_debut', 'desc')
                ->get();
        } elseif ($user->isCoordinateur()) {
            // Le coordinateur voit les séances e-learning/workshop à superviser
            $seances = Seance::whereIn('type', ['elearning', 'workshop'])
                ->with(['module', 'classe'])
                ->orderBy('date_debut', 'desc')
                ->get();
        } else {
            $seances = collect();
        }
        return view('enseignant.seances', compact('seances'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Seance $seance)
    {
        $this->authorize('update', $seance);

        // Vérifier que l'utilisateur a le droit de saisir les présences
        $user = auth()->user();
        if (!$user->isEnseignant() && !$user->isCoordinateur()) {
            return back()->with('error', 'Accès non autorisé.');
        }

        if ($user->isEnseignant() && $seance->enseignant_id !== $user->id) {
            return back()->with('error', 'Vous ne pouvez saisir que vos propres séances.');
        }

        $now = now();
        $dateDebut = \Carbon\Carbon::parse($seance->date_debut);
        if ($now->diffInDays($dateDebut) > 14) {
            return back()->with('error', 'La saisie n\'est plus modifiable.');
        }

        foreach ($request->presences as $etudiant_id => $statut) {
            Presence::updateOrCreate(
                ['etudiant_id' => $etudiant_id, 'seance_id' => $seance->id],
                ['statut' => $statut]
            );
        }
        return back()->with('success', 'Présences enregistrées avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(Presence $presence)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Presence $presence)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Presence $presence)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Presence $presence)
    {
        //
    }

    public function saisie($seanceId)
    {
        $seance = Seance::with(['module', 'classe.etudiants', 'enseignant', 'presences'])->findOrFail($seanceId);
        $this->authorize('view', $seance);

        // Vérifier que l'utilisateur a le droit de saisir les présences
        $user = auth()->user();
        if (!$user->isEnseignant() && !$user->isCoordinateur()) {
            return redirect()->route('home')->with('error', 'Accès non autorisé.');
        }

        if ($user->isEnseignant() && $seance->enseignant_id !== $user->id) {
            return redirect()->route('enseignant.dashboard')->with('error', 'Vous ne pouvez saisir que vos propres séances.');
        }

        // Utiliser la relation correcte pour récupérer les étudiants
        $etudiants = collect();
        if ($seance->classe) {
            // Utiliser la relation many-to-many pour récupérer tous les étudiants
            $etudiants = $seance->classe->etudiants()->where('role', 'etudiant')->get();

            // Debug pour diagnostiquer le problème
            \Log::info('DEBUG PRESENCE CONTROLLER', [
                'seance_id' => $seance->id,
                'classe_id' => $seance->classe->id,
                'classe_nom' => $seance->classe->nom,
                'etudiants_count' => $etudiants->count(),
                'etudiants_ids' => $etudiants->pluck('id')->toArray(),
            ]);

            // Si aucun étudiant trouvé via la relation, essayer via classe_id
            if ($etudiants->isEmpty()) {
                $etudiants = User::where('role', 'etudiant')
                    ->where('classe_id', $seance->classe->id)
                    ->get();

                \Log::info('DEBUG PRESENCE CONTROLLER - Fallback', [
                    'etudiants_via_classe_id_count' => $etudiants->count(),
                ]);
            }
        }

        $modifiable = true;
        $isEnseignant = $user->isEnseignant() && $seance->enseignant_id === $user->id;
        $message = null;

        // Restriction de période de saisie/modification (2 semaines avant et après aujourd'hui)
        $now = now();
        $debutPeriode = $now->copy()->subWeeks(2);
        $finPeriode = $now->copy()->addWeeks(2);
        if ($seance->date_debut < $debutPeriode || $seance->date_debut > $finPeriode) {
            $modifiable = false;
            $message = "La période de saisie/modification des présences pour cette séance est dépassée.";
        }

        // Préparer les statuts actuels par étudiant pour éviter la logique dans la vue
        $statutsParEtudiant = [];
        if ($seance->relationLoaded('presences')) {
            foreach ($seance->presences as $presence) {
                $statutsParEtudiant[$presence->etudiant_id] = $presence->statut;
            }
        }

        return view('enseignant.saisie-presences', compact('seance', 'etudiants', 'modifiable', 'message', 'isEnseignant', 'statutsParEtudiant'));
    }
}
