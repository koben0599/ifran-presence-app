<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Presence;

class Classe extends Model
{
    protected $fillable = ['id', 'nom', 'annee_scolaire_id'];

    /**
     * Règles de validation pour la création/mise à jour
     */
    public static function rules($id = null)
    {
        $uniqueRule = 'unique:classes,nom';
        if ($id) {
            $uniqueRule .= ',' . $id;
        }

        return [
            'nom' => 'required|string|max:255|' . $uniqueRule,
            'annee_scolaire_id' => 'nullable|exists:annees_scolaires,id'
        ];
    }

    /**
     * Relation avec les étudiants inscrits dans la classe
     */
   public function etudiants(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'classe_user')
                    ->where('users.role', 'etudiant');
    }


    /**
     * Relation avec les coordinateurs de la classe
     */
    public function coordinateurs(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'classe_user')
                    ->where('role', 'coordinateur');
    }

    /**
     * Relation avec les séances de cours de la classe
     */
    public function seances(): HasMany
    {
        return $this->hasMany(Seance::class);
    }

    /**
     * Relation avec les emplois du temps
     */
    public function emploisDuTemps(): HasMany
    {
        return $this->hasMany(EmploiDuTemps::class);
    }

    /**
     * Relation avec l'année scolaire
     */
    public function anneeScolaire()
    {
        return $this->belongsTo(AnneeScolaire::class);
    }

    /**
     * Relation générique avec tous les utilisateurs de la classe
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'classe_user');
    }

    /**
     * Obtenir le niveau de la classe (B1, B2, B3)
     */
    public function getNiveauAttribute(): string
    {
        return substr($this->attributes['nom'] ?? '', 0, 2) ?: 'N/A';
    }

    /**
     * Obtenir la spécialité de la classe (DEV, CREA)
     */
    public function getSpecialiteAttribute(): string
    {
        return substr($this->attributes['nom'] ?? '', 2) ?: 'N/A';
    }

    /**
     * Obtenir le nombre d'étudiants
     */
    public function getNombreEtudiantsAttribute(): int
    {
        return $this->etudiants()->count();
    }

    /**
     * Obtenir le taux de présence moyen de la classe
     */
    public function getTauxPresenceAttribute(): float
    {
        if (!isset($this->attributes['id'])) {
            return 0;
        }

        $totalPresences = Presence::whereHas('seance', function($query) {
            $query->where('classe_id', $this->attributes['id']);
        })->count();

        $presents = Presence::whereHas('seance', function($query) {
            $query->where('classe_id', $this->attributes['id']);
        })->where('statut', 'present')->count();

        return $totalPresences > 0 ? round(($presents / $totalPresences) * 100, 2) : 0;
    }
}
