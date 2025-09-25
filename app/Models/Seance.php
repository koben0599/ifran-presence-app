<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class Seance extends Model
{
    use HasFactory;

    protected $fillable = [
        'module_id',
        'enseignant_id',
        'classe_id',
        'date_debut',
        'date_fin',
        'type',
        'salle',
        'etat',
        'emploi_id',
    ];

    protected $casts = [
        'date_debut' => 'datetime',
        'date_fin' => 'datetime',
        'etat' => 'string',
    ];

    // Relations
    public function emploi(): BelongsTo
    {
        return $this->belongsTo(EmploiDuTemps::class, 'emploi_id');
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    public function enseignant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'enseignant_id');
    }

    public function presences(): HasMany
    {
        return $this->hasMany(Presence::class);
    }

    public function classe(): BelongsTo
    {
        return $this->belongsTo(Classe::class, 'classe_id');
    }

    // Scope pour filtrer les séances accessibles aux enseignants
    public function scopeAccessibleByEnseignant($query)
    {
        return $query->where('type', 'presentiel');
    }

    public function getCreneauAttribute(): string
    {
        $heure = $this->date_debut->format('H:i:s');
        return ($heure >= '09:00:00' && $heure < '12:00:00') ? 'Matin' : 'Après-midi';
    }

    public function canSaisir($user): bool
    {
        if (!$user) {
            Log::warning('canSaisir appelé avec user null', ['seance_id' => $this->id]);
            return false;
        }

        $now = now();
        $today = $now->startOfDay();
        $dateDebut = Carbon::parse($this->date_debut)->startOfDay();
        $twoWeeksAfterStart = Carbon::parse($this->date_debut)->addDays(14)->endOfDay();
        $isWithinTwoWeeks = $now->lessThanOrEqualTo($twoWeeksAfterStart);
        $isTodayOrPast = $dateDebut->lessThanOrEqualTo($today);

        Log::info('canSaisir check', [
            'seance_id' => $this->id,
            'user_id' => $user->id,
            'user_role' => $user->role,
            'type' => $this->type,
            'etat' => $this->etat,
            'enseignant_id' => $this->enseignant_id,
            'date_debut' => $this->date_debut->toDateTimeString(),
            'today' => $today->toDateTimeString(),
            'two_weeks_after_debut' => $twoWeeksAfterStart->toDateTimeString(),
            'is_within_two_weeks' => $isWithinTwoWeeks,
            'is_today_or_past' => $isTodayOrPast,
        ]);

        if ($user->isEnseignant() && $this->type === 'presentiel' && $this->etat === 'normale' && $this->enseignant_id === $user->id && $isWithinTwoWeeks && $isTodayOrPast) {
            return true;
        }
        if ($user->isCoordinateur() && in_array($this->type, ['elearning', 'workshop']) && $this->etat === 'normale' && $isWithinTwoWeeks && $isTodayOrPast) {
            return true;
        }
        if ($user->hasRole('admin') && $this->etat === 'normale' && $isWithinTwoWeeks && $isTodayOrPast) {
            return true;
        }
        return false;
    }

    // Vérifier si des présences ont déjà été saisies
    public function hasPresences(): bool
    {
        $exists = $this->presences()->exists();
        Log::info('hasPresences check', [
            'seance_id' => $this->id,
            'has_presences' => $exists,
        ]);
        return $exists;
    }

    // Calculer le délai restant pour modification (en jours)
    public function daysLeftForModification(): int
    {
        $now = now();
        $twoWeeksAfterStart = Carbon::parse($this->date_debut)->addDays(14)->endOfDay();
        Log::info('daysLeftForModification check', [
            'seance_id' => $this->id,
            'date_debut' => $this->date_debut->toDateTimeString(),
            'two_weeks_after_debut' => $twoWeeksAfterStart->toDateTimeString(),
            'now' => $now->toDateTimeString(),
            'is_after' => $now->greaterThan($twoWeeksAfterStart),
        ]);
        if ($now->greaterThan($twoWeeksAfterStart)) {
            Log::info('daysLeftForModification result', [
                'seance_id' => $this->id,
                'days_left' => 0,
            ]);
            return 0;
        }
        $daysLeft = $twoWeeksAfterStart->diffInDays($now);
        Log::info('daysLeftForModification result', [
            'seance_id' => $this->id,
            'days_left' => $daysLeft,
        ]);
        return $daysLeft;
    }

    public static $typesFrancais = [
        'presentiel' => 'Présentiel',
        'elearning' => 'E-learning',
        'workshop' => 'Workshop',
    ];

    public static $couleursTypes = [
        'presentiel' => 'bg-blue-200 text-blue-900',
        'elearning' => 'bg-green-200 text-green-900',
        'workshop' => 'bg-purple-200 text-purple-900',
    ];

    public function getTypeFrancaisAttribute(): string
    {
        return self::$typesFrancais[$this->type] ?? 'Type non défini';
    }

    public function getCouleurTypeAttribute(): string
    {
        return self::$couleursTypes[$this->type] ?? 'bg-gray-200 text-gray-900';
    }

    public function getStatutAttribute(): string
    {
        $now = now();

        if ($this->etat === 'annulee') return 'Annulée';
        if ($this->etat === 'reportee') return 'Reportée';
        if ($this->date_debut <= $now && $this->date_fin >= $now) return 'En cours';
        if ($this->date_debut > $now) return 'À venir';

        return 'Terminée';
    }

    public function getCouleurStatutAttribute(): string
    {
        return match ($this->statut) {
            'Annulée'   => 'bg-red-100 text-red-800',
            'Reportée'  => 'bg-yellow-100 text-yellow-800',
            'En cours'  => 'bg-green-100 text-green-800',
            'À venir'   => 'bg-blue-100 text-blue-800',
            default     => 'bg-gray-100 text-gray-800',
        };
    }

    public function getDebutFormateAttribute(): string
    {
        return $this->date_debut->format('d/m/Y H:i');
    }

    public function getFinFormateAttribute(): string
    {
        return $this->date_fin->format('H:i');
    }

    
}

