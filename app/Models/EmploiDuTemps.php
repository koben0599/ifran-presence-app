<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class EmploiDuTemps extends Model
{
    use HasFactory;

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
    ];

    protected $attributes = [
        'type' => 'presentiel',
        'jour_semaine' => 'lundi',
        'heure_debut' => '09:00',
        'heure_fin' => '12:00'
    ];

    protected $casts = [
        'est_actif' => 'boolean',
        'est_publie' => 'boolean',
        'notifier_enseignant' => 'boolean',
        'est_jour_ferie' => 'boolean',
        'est_malentendu' => 'boolean',
        'date_debut_semaine' => 'date',
        'date_fin_semaine' => 'date',
        'date_publication' => 'datetime',
        'date_notification' => 'datetime',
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
        return $this->hasMany(Seance::class);
    }

    /**
     * Obtenir la durée du cours en heures
     */
    public function getDureeAttribute(): float
    {
        $debut = Carbon::parse($this->attributes['heure_debut'] ?? '09:00');
        $fin = Carbon::parse($this->attributes['heure_fin'] ?? '12:00');
        return $debut->diffInMinutes($fin) / 60;
    }

    /**
     * Obtenir le nom du jour en français
     */
    public function getJourFrancaisAttribute(): string
    {
        $jours = [
            'lundi' => 'Lundi',
            'mardi' => 'Mardi',
            'mercredi' => 'Mercredi',
            'jeudi' => 'Jeudi',
            'vendredi' => 'Vendredi'
        ];

        return $jours[$this->attributes['jour_semaine'] ?? 'lundi'] ?? $this->attributes['jour_semaine'] ?? 'lundi';
    }

    /**
     * Obtenir le type de cours en français
     */
    public function getTypeFrancaisAttribute(): string
    {
        $types = [
            'presentiel' => 'Présentiel',
            'elearning' => 'E-learning',
            'workshop' => 'Workshop'
        ];

        return $types[$this->attributes['type'] ?? 'presentiel'] ?? 'Présentiel';
    }

    /**
     * Obtenir la couleur selon le type de cours
     */
    public function getCouleurTypeAttribute(): string
    {
        $couleurs = [
            'presentiel' => 'bg-blue-100 text-blue-800',
            'elearning' => 'bg-green-100 text-green-800',
            'workshop' => 'bg-purple-100 text-purple-800'
        ];

        return $couleurs[$this->attributes['type'] ?? 'presentiel'] ?? 'bg-gray-100 text-gray-800';
    }

    /**
     * Vérifier si l'emploi du temps est pour aujourd'hui
     */
    public function isAujourdhui(): bool
    {
        $aujourdhui = Carbon::now()->locale('fr')->isoFormat('dddd');
        return strtolower($aujourdhui) === strtolower($this->attributes['jour_semaine'] ?? 'lundi');
    }

    /**
     * Vérifier si l'emploi du temps est pour cette semaine
     */
    public function isCetteSemaine(): bool
    {
        $dateDebut = Carbon::parse($this->attributes['date_debut_semaine']);
        $dateFin = Carbon::parse($this->attributes['date_fin_semaine']);
        $maintenant = Carbon::now();

        return $maintenant->between($dateDebut, $dateFin);
    }

    /**
     * Vérifier si le cours est suspendu (jour férié ou malentendu)
     */
    public function isSuspendu(): bool
    {
        return $this->est_jour_ferie || $this->est_malentendu;
    }

    /**
     * Obtenir le statut du cours avec les raisons de suspension
     */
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

    /**
     * Obtenir la couleur du statut
     */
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

    /**
     * Obtenir la raison de suspension
     */
    public function getRaisonSuspensionAttribute(): ?string
    {
        if ($this->est_jour_ferie) {
            return 'Jour férié - Aucun cours programmé';
        }

        if ($this->est_malentendu) {
            // Utiliser getRawOriginal() pour éviter la boucle infinie
            $raisonBrute = $this->getRawOriginal('raison_suspension');
            return $raisonBrute ?: 'Malentendu - Cours suspendu';
        }

        return null;
    }
}

