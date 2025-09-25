<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Log;

class EmploiDuTemps extends Model
{
    use HasFactory;

    protected $table = 'emploi_du_temps';

    protected $fillable = [
        'classe_id',
        'module_id',
        'enseignant_id',
        'jour_semaine',
        'heure_debut',
        'heure_fin',
        'type',
        'salle',
        'date_debut_semaine',
        'date_fin_semaine',
        'semaine_annee',
        'est_actif',
        'statut',
        'est_publie',
        'date_publication',
        'commentaires',
        'notes_enseignant',
        'est_jour_ferie',
        'est_malentendu',
    ];

    protected $attributes = [
        'type' => 'presentiel',
        'jour_semaine' => 'lundi',
        'heure_debut' => '09:00',
        'heure_fin' => '12:00',
    ];

    protected $casts = [
        'est_actif' => 'boolean',
        'est_publie' => 'boolean',
        'est_jour_ferie' => 'boolean',
        'est_malentendu' => 'boolean',
        'date_debut_semaine' => 'date',
        'date_fin_semaine' => 'date',
        'date_publication' => 'datetime',
    ];

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    public function enseignant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'enseignant_id');
    }

    public function classe(): BelongsTo
    {
        return $this->belongsTo(Classe::class, 'classe_id');
    }

    public function seances(): HasMany
    {
        return $this->hasMany(Seance::class, 'emploi_id');
    }

    public function getDureeAttribute(): float
    {
        $debut = Carbon::parse($this->attributes['heure_debut'] ?? '09:00');
        $fin = Carbon::parse($this->attributes['heure_fin'] ?? '12:00');
        return $debut->diffInMinutes($fin) / 60;
    }

    public function getJourFrancaisAttribute(): string
    {
        $jours = [
            'lundi' => 'Lundi',
            'mardi' => 'Mardi',
            'mercredi' => 'Mercredi',
            'jeudi' => 'Jeudi',
            'vendredi' => 'Vendredi',
        ];
        return $jours[$this->attributes['jour_semaine'] ?? 'lundi'] ?? 'Lundi';
    }

    public function getTypeFrancaisAttribute(): string
    {
        $types = [
            'presentiel' => 'Présentiel',
            'elearning' => 'E-learning',
            'workshop' => 'Workshop',
        ];
        return $types[$this->attributes['type'] ?? 'presentiel'] ?? 'Présentiel';
    }

    public function getCouleurTypeAttribute(): string
    {
        $couleurs = [
            'presentiel' => 'bg-blue-100 text-blue-800',
            'elearning' => 'bg-green-100 text-green-800',
            'workshop' => 'bg-purple-100 text-purple-800',
        ];
        return $couleurs[$this->attributes['type'] ?? 'presentiel'] ?? 'bg-gray-100 text-gray-800';
    }

    public function isAujourdhui(): bool
    {
        $aujourdhui = Carbon::now()->locale('fr')->isoFormat('dddd');
        return strtolower($aujourdhui) === strtolower($this->attributes['jour_semaine'] ?? 'lundi');
    }

    public function isCetteSemaine(): bool
    {
        $dateDebut = Carbon::parse($this->attributes['date_debut_semaine']);
        $dateFin = Carbon::parse($this->attributes['date_fin_semaine']);
        $maintenant = Carbon::now();
        return $maintenant->between($dateDebut, $dateFin);
    }

    public function isSuspendu(): bool
    {
        return $this->est_jour_ferie || $this->est_malentendu;
    }

    public function getStatutCoursAttribute(): string
    {
        if ($this->est_jour_ferie) {
            return 'Jour férié';
        }
        if ($this->est_malentendu) {
            return 'Malentendu - Cours suspendu';
        }
        return 'Normal';
    }

    public function getCouleurStatutAttribute(): string
    {
        if ($this->est_jour_ferie) {
            return 'bg-red-100 text-red-800';
        }
        if ($this->est_malentendu) {
            return 'bg-orange-100 text-orange-800';
        }
        return 'bg-green-100 text-green-800';
    }

    public function getRaisonSuspensionAttribute(): ?string
    {
        if ($this->est_jour_ferie) {
            return 'Jour férié - Aucun cours programmé';
        }
        if ($this->est_malentendu) {
            $raisonBrute = $this->getRawOriginal('raison_suspension');
            return $raisonBrute ?: 'Malentendu - Cours suspendu';
        }
        return null;
    }

    public static function getSeancesParJourEtCreneau($enseignantId, $lundi)
    {
        $joursSemaine = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'];
        $creneaux = [
            ['09:00:00', '12:00:00'],
            ['14:00:00', '17:00:00'],
        ];

        $debutSemaine = Carbon::parse($lundi)->startOfWeek(Carbon::MONDAY)->startOfDay();
        $finSemaine = $debutSemaine->copy()->addDays(4)->endOfDay();

        // Récupérer les séances pour l'enseignant et la semaine donnée
        $seances = Seance::where('enseignant_id', $enseignantId)
            ->whereBetween('date_debut', [$debutSemaine, $finSemaine])
            ->whereNotNull('date_debut')
            ->whereNotNull('emploi_id')
            ->with(['module', 'classe', 'enseignant', 'emploi'])
            ->get();

        Log::info('Seances récupérées pour enseignant_id: ' . $enseignantId, [
            'debut_semaine' => $debutSemaine->toDateTimeString(),
            'fin_semaine' => $finSemaine->toDateTimeString(),
            'seances_count' => $seances->count(),
            'seances' => $seances->toArray(),
        ]);

        $planningOrganise = collect();
        foreach ($joursSemaine as $index => $jour) {
            $dateJour = $debutSemaine->copy()->addDays($index);
            $seancesJour = $seances->filter(function ($seance) use ($dateJour, $creneaux) {
                if (!$seance || !$seance->date_debut || !$seance->emploi) {
                    return false;
                }
                $heure = $seance->date_debut->format('H:i:s');
                foreach ($creneaux as [$heureDebut, $heureFin]) {
                    if ($heure >= $heureDebut && $heure < $heureFin) {
                        return $seance->date_debut->isSameDay($dateJour);
                    }
                }
                return false;
            })->sortBy('date_debut')->take(2); // Maximum 2 séances par jour
            $planningOrganise[$jour] = $seancesJour;
        }

        Log::info('Planning organisé', ['planningOrganise' => $planningOrganise->toArray()]);

        return $planningOrganise;
    }

    public static function calculerStatistiques($planningOrganise)
    {
        $statistiques = [
            'total' => 0,
            'presentiel' => 0,
            'elearning' => 0,
            'workshop' => 0,
        ];

        foreach ($planningOrganise as $seancesJour) {
            foreach ($seancesJour as $seance) {
                if ($seance && $seance->emploi) {
                    $statistiques['total']++;
                    if ($seance->emploi->type === 'presentiel') {
                        $statistiques['presentiel']++;
                    } elseif ($seance->emploi->type === 'elearning') {
                        $statistiques['elearning']++;
                    } elseif ($seance->emploi->type === 'workshop') {
                        $statistiques['workshop']++;
                    }
                }
            }
        }

        return $statistiques;
    }

    public static function getSemainesDisponibles($enseignantId)
    {
        $semaines = self::where('enseignant_id', $enseignantId)
            ->select('date_debut_semaine', 'date_fin_semaine', 'semaine_annee')
            ->distinct()
            ->orderBy('date_debut_semaine')
            ->get()
            ->map(function ($emploi) {
                $lundi = Carbon::parse($emploi->date_debut_semaine)->startOfWeek(Carbon::MONDAY);
                return [
                    'lundi' => $lundi->format('Y-m-d'),
                    'vendredi' => $lundi->copy()->addDays(4)->format('Y-m-d'),
                    'semaine' => $emploi->semaine_annee,
                    'periode' => $lundi->format('d/m/Y') . ' au ' . $lundi->copy()->addDays(4)->format('d/m/Y'),
                ];
            })
            ->unique('semaine')
            ->values();

        Log::info('Semaines disponibles pour enseignant_id: ' . $enseignantId, [
            'semaines_count' => $semaines->count(),
            'semaines' => $semaines->toArray(),
        ]);

        return $semaines;
    }
}
