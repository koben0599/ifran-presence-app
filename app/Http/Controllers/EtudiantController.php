<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Seance;
use App\Models\EmploiDuTemps;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class EtudiantController extends Controller
{
    public function dashboard()
    {
        \Log::info('Début de EtudiantController::dashboard');
        $etudiant = Auth::user();
        \Log::info('Utilisateur connecté: ' . ($etudiant ? $etudiant->toJson() : 'Aucun utilisateur'));

        // Récupérer l'ID de la classe de l'étudiant
        $classeIds = $etudiant->classes()->pluck('classes.id');
        \Log::info('Classe IDs: ' . $classeIds->toJson());

        if ($classeIds->isEmpty()) {
            \Log::warning('Aucune classe assignée à l\'étudiant ID: ' . $etudiant->id);
            return view('etudiant.dashboard', [
                'seancesThisWeek' => collect(),
                'seancesUpcoming' => collect(),
                'emploisParClasse' => [],
                'joursSemaine' => ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'],
                'error' => 'Aucune classe assignée. Veuillez contacter votre coordinateur.',
                'historiqueEmplois' => [],
            ]);
        }

        // Séances de la semaine en cours
        $startOfWeek = now()->startOfWeek();
        $endOfWeek = now()->startOfWeek()->addDays(4); // Vendredi au lieu de dimanche
        $seancesThisWeek = Seance::with(['module', 'enseignant', 'classe'])
            ->whereIn('classe_id', $classeIds)
            ->whereBetween('date_debut', [$startOfWeek, $endOfWeek])
            ->whereIn('etat', ['planifie', 'normale'])
            ->orderBy('date_debut')
            ->get();
        \Log::info('Séances cette semaine: ' . $seancesThisWeek->toJson());

        // Séances futures (après la semaine en cours)
        $seancesUpcoming = Seance::with(['module', 'enseignant', 'classe'])
            ->whereIn('classe_id', $classeIds)
            ->where('date_debut', '>', $endOfWeek)
            ->whereIn('etat', ['planifie', 'normale'])
            ->orderBy('date_debut')
            ->take(10)
            ->get();
        \Log::info('Séances futures: ' . $seancesUpcoming->toJson());

        // Emplois du temps publiés pour la classe de l'étudiant (historique complet)
        $joursSemaine = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'];
        $emploisParClasse = [];
        $historiqueEmplois = [];

        foreach ($classeIds as $classeId) {
            $classe = \App\Models\Classe::find($classeId);

            // Récupérer tous les emplois du temps publiés pour cette classe (par nom)
            $emplois = EmploiDuTemps::with(['module', 'enseignant'])
                ->whereHas('classe', function($query) use ($classe) {
                    $query->where('nom', $classe->nom);
                })
                ->where('est_publie', true)
                ->orderByDesc('date_debut_semaine')
                ->orderByRaw("FIELD(jour_semaine, 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi')")
                ->orderBy('heure_debut')
                ->get();

            // Grouper par semaine (date_debut_semaine)
            $emploisParSemaine = $emplois->groupBy('date_debut_semaine');

            // Préparer les données formatées pour la vue
            $emploisFormates = [];
            foreach ($emploisParSemaine as $dateSemaine => $emploisSemaine) {
                $dateDebut = \Carbon\Carbon::parse($dateSemaine);
                $dateFin = $emploisSemaine->first()->date_fin_semaine;
                $emploisFormates[$dateSemaine] = [
                    'emplois' => $emploisSemaine,
                    'date_debut_formatee' => $dateDebut->format('d/m/Y'),
                    'date_fin_formatee' => \Carbon\Carbon::parse($dateFin)->format('d/m/Y')
                ];
            }

            $historiqueEmplois[$classeId] = [
                'classe' => $classe,
                'emplois' => $emploisFormates
            ];
        }

        // Ancien code pour la vue actuelle (semaines précédente, actuelle, suivante)
        $semaineActuelle = now()->startOfWeek();
        $semainePrecedente = $semaineActuelle->copy()->subWeek();
        $semaineSuivante = $semaineActuelle->copy()->addWeek();

        foreach ($classeIds as $classeId) {
            $classe = \App\Models\Classe::find($classeId);

            $emplois = EmploiDuTemps::with(['module', 'enseignant'])
                ->whereHas('classe', function($query) use ($classe) {
                    $query->where('nom', $classe->nom);
                })
                ->where('est_publie', true)
                ->where(function($query) use ($semainePrecedente, $semaineSuivante) {
                    $query->whereBetween('date_debut_semaine', [
                        $semainePrecedente->format('Y-m-d'),
                        $semaineSuivante->format('Y-m-d')
                    ]);
                })
                ->orderBy('date_debut_semaine')
                ->orderByRaw("FIELD(jour_semaine, 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi')")
                ->orderBy('heure_debut')
                ->get()
                ->groupBy(function($emploi) {
                    return $emploi->date_debut_semaine . '|' . $emploi->jour_semaine;
                });

            // Calcul des nombres de cours par semaine (précédente, actuelle, suivante)
            $resumeCounts = [
                'precedente' => 0,
                'actuelle' => 0,
                'suivante' => 0,
            ];
            foreach (['precedente', 'actuelle', 'suivante'] as $cleSemaine) {
                $dateCible = ${'semaine' . ucfirst($cleSemaine)}->format('Y-m-d');
                $emploisSemaine = $emplois->filter(function($collectionEmplois, $semaineJour) use ($dateCible) {
                    list($dateSemaine, $jour) = explode('|', $semaineJour);
                    return $dateSemaine === $dateCible;
                });
                $resumeCounts[$cleSemaine] = $emploisSemaine->sum(function($collectionEmplois) {
                    return $collectionEmplois->count();
                });
            }

            $emploisParClasse[$classeId] = [
                'classe' => $classe,
                'emplois' => $emplois,
                'semaines' => [
                    'precedente' => $semainePrecedente,
                    'actuelle' => $semaineActuelle,
                    'suivante' => $semaineSuivante
                ],
                'resume' => $resumeCounts,
            ];
        }
        \Log::info('Emplois du temps: ' . json_encode($emploisParClasse));

        // Configuration de style pour l'affichage du résumé des semaines
        $resumeSemaines = [
            'precedente' => ['couleur' => 'bg-yellow-100', 'texte' => 'text-yellow-800', 'label' => 'Semaine précédente'],
            'actuelle' => ['couleur' => 'bg-green-100', 'texte' => 'text-green-800', 'label' => 'Semaine actuelle'],
            'suivante' => ['couleur' => 'bg-blue-100', 'texte' => 'text-blue-800', 'label' => 'Semaine suivante'],
        ];

        // Organiser les emplois du temps par semaine pour un affichage plus clair
        $emploisOrganises = [];
        foreach ($emploisParClasse as $classeId => $data) {
            $emploisOrganises[$classeId] = [
                'classe' => $data['classe'],
                'semaines' => $data['semaines'],
                'emplois_par_semaine' => []
            ];

            // Organiser les emplois par semaine
            foreach ($data['emplois'] as $key => $emplois) {
                list($dateSemaine, $jour) = explode('|', $key);
                $emploisOrganises[$classeId]['emplois_par_semaine'][$dateSemaine][$jour] = $emplois;
            }
        }

        // Calculer les statistiques pour le dashboard
        $totalPresences = $etudiant->presencesEtudiant()->count();
        $presents = $etudiant->presencesEtudiant()->where('statut', 'present')->count();
        $tauxGlobal = $totalPresences > 0 ? round(($presents / $totalPresences) * 100, 2) : 100;

        // Calculer les absences non justifiées
        $absencesNonJustifiees = $etudiant->presencesEtudiant()
            ->where('statut', 'absent')
            ->where(function($query) {
                $query->whereDoesntHave('justification')
                      ->orWhereHas('justification', function($q) {
                          $q->where('statut', '!=', 'approuvee');
                      });
            })
            ->count();

        return view('etudiant.dashboard', [
            'seancesThisWeek' => $seancesThisWeek,
            'seancesUpcoming' => $seancesUpcoming,
            'emploisParClasse' => $emploisParClasse,
            'emploisOrganises' => $emploisOrganises,
            'joursSemaine' => $joursSemaine,
            'historiqueEmplois' => $historiqueEmplois,
            'tauxGlobal' => $tauxGlobal,
            'absencesNonJustifiees' => $absencesNonJustifiees,
            'resumeSemaines' => $resumeSemaines,
        ]);
    }

    public function emploiDuTemps()
    {
        $etudiant = Auth::user();

        // Récupérer l'ID de la classe de l'étudiant
        $classeIds = $etudiant->classes()->pluck('classes.id');

        if ($classeIds->isEmpty()) {
            return view('etudiant.emploi-du-temps', [
                'seancesThisWeek' => collect(),
                'emploisOrganises' => [],
                'error' => 'Aucune classe assignée. Veuillez contacter votre coordinateur.',
            ]);
        }

        // Récupérer TOUS les emplois du temps publiés (pas seulement la semaine actuelle)
        $emploisPublies = collect();
        foreach ($classeIds as $classeId) {
            $classe = \App\Models\Classe::find($classeId);

            $emplois = EmploiDuTemps::with(['module', 'enseignant'])
                ->whereHas('classe', function($query) use ($classe) {
                    $query->where('nom', $classe->nom);
                })
                ->where('est_publie', true)
                // Retirer le filtre est_actif pour afficher tous les emplois publiés
                ->orderBy('date_debut_semaine', 'desc')
                ->orderByRaw("FIELD(jour_semaine, 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi')")
                ->orderBy('heure_debut')
                ->get();

            $emploisPublies = $emploisPublies->merge($emplois);
        }

        // Organiser les emplois par semaine pour l'affichage
        $emploisOrganises = [];
        foreach ($classeIds as $classeId) {
            $classe = \App\Models\Classe::find($classeId);

            // Récupérer TOUS les emplois du temps publiés
            $emplois = EmploiDuTemps::with(['module', 'enseignant'])
                ->whereHas('classe', function($query) use ($classe) {
                    $query->where('nom', $classe->nom);
                })
                ->where('est_publie', true)
                ->orderBy('date_debut_semaine', 'desc')
                ->orderByRaw("FIELD(jour_semaine, 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi')")
                ->orderBy('heure_debut')
                ->get();

            // Grouper par jour de la semaine (pas par semaine)
            $emploisParJour = [];
            $emploisParCreneau = [];
            foreach (['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'] as $jour) {
                $collectionJour = $emplois->where('jour_semaine', $jour);
                $emploisParJour[$jour] = $collectionJour;
                // Préparer accès direct par créneau pour la vue (évite les @php)
                $emploisParCreneau[$jour] = [
                    '09:00:00' => $collectionJour->where('heure_debut', '09:00:00')->first(),
                    '14:00:00' => $collectionJour->where('heure_debut', '14:00:00')->first(),
                ];
            }

            $emploisOrganises[$classeId] = [
                'classe' => $classe,
                'emplois_par_jour' => $emploisParJour,
                'emplois_par_creneau' => $emploisParCreneau,
            ];
        }

        return view('etudiant.emploi-du-temps', [
            'emploisOrganises' => $emploisOrganises,
            'emploisPublies' => $emploisPublies,
        ]);
    }

    /**
     * Télécharger l'emploi du temps en PDF
     */
    public function telechargerEmploiDuTempsPDF()
    {
        $etudiant = Auth::user();
        $classeIds = $etudiant->classes()->pluck('classes.id');

        if ($classeIds->isEmpty()) {
            return redirect()->back()->with('error', 'Aucune classe assignée.');
        }

        // Récupérer TOUS les emplois du temps publiés
        $semaineActuelle = now()->startOfWeek();
        $emploisDuTemps = [];

        foreach ($classeIds as $classeId) {
            $classe = \App\Models\Classe::find($classeId);

            $emplois = EmploiDuTemps::with(['module', 'enseignant'])
                ->whereHas('classe', function($query) use ($classe) {
                    $query->where('nom', $classe->nom);
                })
                ->where('est_publie', true)
                ->orderByRaw("FIELD(jour_semaine, 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi')")
                ->orderBy('heure_debut')
                ->get();

            // Grouper par jour de la semaine
            $emploisParJour = [];
            foreach (['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'] as $jour) {
                $emploisParJour[$jour] = $emplois->where('jour_semaine', $jour);
            }

            $emploisDuTemps[$classeId] = [
                'classe' => $classe,
                'emplois' => $emploisParJour
            ];
        }

        // Générer le contenu HTML pour le PDF
        $html = $this->genererHTMLPourPDF($emploisDuTemps, $semaineActuelle, $etudiant);

                        // Utiliser DomPDF pour générer un vrai PDF
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html);
        $pdf->setPaper('A4', 'landscape'); // Utiliser le format paysage pour plus d'espace

        return $pdf->download('emploi-du-temps-' . $etudiant->name . '.pdf');
    }

    /**
     * Générer le HTML pour le PDF
     */
    private function genererHTMLPourPDF($emploisDuTemps, $semaineActuelle, $etudiant)
    {
        $joursSemaine = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'];
        $horaires = [
            '09:00' => '09:00 - 12:00',
            '14:00' => '14:00 - 17:00'
        ];

        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Emploi du Temps - ' . $etudiant->name . '</title>
            <style>
                @media print {
                    body { margin: 0; }
                    .no-print { display: none; }
                }
                body {
                    font-family: Arial, sans-serif;
                    margin: 20px;
                    color: #333;
                    line-height: 1.4;
                }
                .header {
                    text-align: center;
                    margin-bottom: 30px;
                    border-bottom: 2px solid #2563eb;
                    padding-bottom: 20px;
                }
                .header h1 {
                    color: #2563eb;
                    margin: 0;
                    font-size: 28px;
                    font-weight: bold;
                }
                .header p {
                    margin: 8px 0;
                    color: #666;
                    font-size: 14px;
                }
                .semaine-info {
                    background-color: #f3f4f6;
                    padding: 15px;
                    border-radius: 8px;
                    margin-bottom: 25px;
                    text-align: center;
                    font-weight: bold;
                    font-size: 16px;
                    border: 2px solid #2563eb;
                }
                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-bottom: 30px;
                    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                    font-size: 10px;
                }
                th, td {
                    border: 1px solid #ddd;
                    padding: 8px;
                    text-align: left;
                    vertical-align: top;
                    font-size: 9px;
                }
                th {
                    background-color: #2563eb;
                    color: white;
                    font-weight: bold;
                    font-size: 14px;
                    text-align: center;
                }
                .horaire {
                    background-color: #f9fafb;
                    font-weight: bold;
                    text-align: center;
                    font-size: 14px;
                    color: #374151;
                }
                .cours {
                    background-color: #dbeafe;
                    border-radius: 4px;
                    padding: 6px;
                    margin: 1px 0;
                    border: 1px solid #93c5fd;
                }
                .cours h4 {
                    margin: 0 0 4px 0;
                    color: #1e40af;
                    font-size: 10px;
                    font-weight: bold;
                }
                .cours p {
                    margin: 2px 0;
                    font-size: 8px;
                    color: #374151;
                }
                .type-badge {
                    display: inline-block;
                    padding: 2px 4px;
                    border-radius: 2px;
                    font-size: 7px;
                    font-weight: bold;
                    margin-top: 4px;
                    text-transform: uppercase;
                }
                .presentiel { background-color: #dbeafe; color: #1e40af; border: 1px solid #93c5fd; }
                .elearning { background-color: #dcfce7; color: #166534; border: 1px solid #86efac; }
                .workshop { background-color: #f3e8ff; color: #7c3aed; border: 1px solid #c4b5fd; }
                .footer {
                    margin-top: 40px;
                    text-align: center;
                    font-size: 12px;
                    color: #666;
                    border-top: 2px solid #ddd;
                    padding-top: 20px;
                }
                .print-instructions {
                    background-color: #fef3c7;
                    border: 1px solid #f59e0b;
                    padding: 15px;
                    border-radius: 8px;
                    margin-bottom: 20px;
                    text-align: center;
                }
                .print-instructions h3 {
                    margin: 0 0 10px 0;
                    color: #92400e;
                    font-size: 16px;
                }
                .print-instructions p {
                    margin: 5px 0;
                    color: #92400e;
                    font-size: 14px;
                }
            </style>
        </head>
        <body>
            <div class="print-instructions no-print">
                <h3>🖨️ Instructions d\'impression</h3>
                <p>Pour imprimer en PDF : Ctrl+P (ou Cmd+P sur Mac) → Choisir "Enregistrer en PDF"</p>
                <p>Pour une meilleure qualité : Sélectionner "A4" et "Portrait" dans les options d\'impression</p>
            </div>

            <div class="header">
                <h1>📅 Emploi du Temps</h1>
                <p><strong>Étudiant :</strong> ' . $etudiant->name . '</p>
                <p><strong>Classe :</strong> ' . ($etudiant->classes->first()->nom ?? 'Non assignée') . '</p>
                <p><strong>Date de génération :</strong> ' . now()->format('d/m/Y à H:i') . '</p>
            </div>

            <div class="semaine-info">
                📅 Sélection de la semaine<br>
                Semaine du ' . $semaineActuelle->format('d/m/Y') . ' au ' . $semaineActuelle->copy()->addDays(4)->format('d/m/Y') . '
            </div>';

        foreach ($emploisDuTemps as $classeId => $data) {
            $classe = $data['classe'];
            $emplois = $data['emplois'];

            $html .= '
            <h2 style="color: #2563eb; margin-bottom: 15px;">' . $classe->nom . '</h2>
            <p style="margin-bottom: 20px; color: #666;">Planning hebdomadaire des cours</p>
            <p style="margin-bottom: 20px; color: #059669; font-weight: bold;">✅ Publié</p>

            <table>
                <thead>
                    <tr>
                        <th>Horaire</th>
                        <th>Lundi</th>
                        <th>Mardi</th>
                        <th>Mercredi</th>
                        <th>Jeudi</th>
                        <th>Vendredi</th>
                    </tr>
                </thead>
                <tbody>';

            foreach ($horaires as $heure => $plage) {
                $html .= '<tr>';
                $html .= '<td class="horaire">' . $plage . '</td>';

                foreach ($joursSemaine as $jour) {
                    $emploi = $emplois[$jour] ?? collect();
                    // Chercher par heure de début (avec ou sans secondes)
                    $emploiDuJour = $emploi->where('heure_debut', $heure . ':00:00')->first();

                    // Si pas trouvé, essayer sans les secondes
                    if (!$emploiDuJour) {
                        $emploiDuJour = $emploi->where('heure_debut', $heure . ':00')->first();
                    }

                    if ($emploiDuJour) {
                        $typeClass = '';
                        $typeText = '';
                        switch ($emploiDuJour->type) {
                            case 'presentiel':
                                $typeClass = 'presentiel';
                                $typeText = 'Présentiel';
                                break;
                            case 'elearning':
                                $typeClass = 'elearning';
                                $typeText = 'E-Learning';
                                break;
                            case 'workshop':
                                $typeClass = 'workshop';
                                $typeText = 'Workshop';
                                break;
                        }

                        $html .= '<td style="border: 1px solid #ddd; padding: 8px; font-size: 9px;">
                            <strong>' . ($emploiDuJour->module->nom ?? 'Module non défini') . '</strong><br>
                            <strong>Enseignant :</strong> ' . ($emploiDuJour->enseignant->nom ?? 'Enseignant non défini') . '<br>
                            <strong>Salle :</strong> ' . ($emploiDuJour->salle ?? 'Salle non définie') . '<br>
                            <span style="background-color: #f0f0f0; padding: 2px 4px; font-size: 7px; border-radius: 2px;">' . $typeText . '</span>
                        </td>';
                    } else {
                        $html .= '<td style="text-align: center; color: #999;">-</td>';
                    }
                }

                $html .= '</tr>';
            }

            $html .= '
                </tbody>
            </table>';
        }

        $html .= '
            <div class="footer">
                <p>Document généré automatiquement par IFRAN Presence</p>
                <p>© ' . date('Y') . ' IFRAN - Tous droits réservés</p>
            </div>
        </body>
        </html>';

        return $html;
    }

    public function mesAbsences()
    {
        $etudiant = Auth::user();

        // Récupérer toutes les absences avec les relations nécessaires
        $absences = $etudiant->presencesEtudiant()
            ->where('statut', 'absent')
            ->with(['seance.module', 'seance.enseignant', 'justification'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Calculer les statistiques globales de présence
        $totalPresences = $etudiant->presencesEtudiant()->count();
        $presents = $etudiant->presencesEtudiant()->where('statut', 'present')->count();
        $tauxGlobal = $totalPresences > 0 ? round(($presents / $totalPresences) * 100, 2) : 100;

        // Organiser les absences par type de cours et statut de justification
        $absencesOrganisees = [
            'non_justifiees' => [
                'presentiel' => collect(),
                'elearning' => collect(),
                'workshop' => collect()
            ],
            'justifiees' => [
                'presentiel' => collect(),
                'elearning' => collect(),
                'workshop' => collect()
            ]
        ];

        foreach ($absences as $absence) {
            // Déterminer le type de cours depuis la séance
            $typeCours = $absence->seance->type ?? 'presentiel';

            // Déterminer si l'absence est justifiée
            $estJustifiee = $absence->justification && $absence->justification->statut === 'approuvee';

            // Organiser dans la structure appropriée
            if ($estJustifiee) {
                $absencesOrganisees['justifiees'][$typeCours]->push($absence);
            } else {
                $absencesOrganisees['non_justifiees'][$typeCours]->push($absence);
            }
        }

        // Calculer les statistiques
        $stats = [
            'total_absences' => $absences->count(),
            'total_presences' => $totalPresences,
            'presents' => $presents,
            'taux_global' => $tauxGlobal,
            'absences_justifiees' => $absences->filter(function($absence) {
                return $absence->justification && $absence->justification->statut === 'approuvee';
            })->count(),
            'absences_non_justifiees' => $absences->filter(function($absence) {
                return !$absence->justification || $absence->justification->statut !== 'approuvee';
            })->count(),
            'par_type' => [
                'presentiel' => $absences->filter(function($absence) {
                    return $absence->seance->type === 'presentiel';
                })->count(),
                'elearning' => $absences->filter(function($absence) {
                    return $absence->seance->type === 'elearning';
                })->count(),
                'workshop' => $absences->filter(function($absence) {
                    return $absence->seance->type === 'workshop';
                })->count()
            ]
        ];

        return view('etudiant.absences', compact('absencesOrganisees', 'stats'));
    }

    public function statistiques()
    {
        $etudiant = Auth::user();

        // Calcul du taux de présence global
        $totalPresences = $etudiant->presencesEtudiant()->count();
        $presents = $etudiant->presencesEtudiant()->where('statut', 'present')->count();
        $tauxGlobal = $totalPresences > 0 ? round(($presents / $totalPresences) * 100, 2) : 100;

        // Calcul par module
        $statsModules = [];
        foreach ($etudiant->presencesEtudiant()->with('seance.module')->get() as $presence) {
            $moduleId = $presence->seance->module->id;
            if (!isset($statsModules[$moduleId])) {
                $statsModules[$moduleId] = [
                    'module' => $presence->seance->module->nom,
                    'total' => 0,
                    'present' => 0
                ];
            }

            $statsModules[$moduleId]['total']++;
            if ($presence->statut === 'present') {
                $statsModules[$moduleId]['present']++;
            }
        }

        // Calcul des notes d'assiduité
        foreach ($statsModules as &$module) {
            $module['taux'] = $module['total'] > 0 ? round(($module['present'] / $module['total']) * 100, 2) : 100;
            $module['note'] = min(20, ($module['present'] / $module['total']) * 20);
        }

        // Récupérer les alertes de présence à risque pour l'étudiant
        $alertes = app(\App\Services\AlerteService::class)->getAlertesEtudiant($etudiant->id);

        return view('etudiant.statistiques', compact('tauxGlobal', 'statsModules', 'alertes'));
    }
}
