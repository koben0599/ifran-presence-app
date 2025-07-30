<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnneeScolaire extends Model
{
    use HasFactory;

    protected $table = 'annees_scolaires';

    protected $fillable = [
        'nom',
        'date_debut',
        'date_fin',
        'est_actif',
        'description'
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
        'est_actif' => 'boolean',
    ];

    /**
     * Obtenir les classes de cette année scolaire
     */
    public function classes()
    {
        return $this->hasMany(Classe::class);
    }

    /**
     * Obtenir les utilisateurs associés à cette année scolaire via les classes
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'classe_user')
                    ->withPivot('classe_id')
                    ->withTimestamps();
    }

    /**
     * Scope pour obtenir l'année scolaire active
     */
    public function scopeActive($query)
    {
        return $query->where('est_actif', true);
    }

    /**
     * Scope pour obtenir les années scolaires actuelles ou futures
     */
    public function scopeCurrentOrFuture($query)
    {
        return $query->where('date_fin', '>=', now()->startOfYear());
    }

    /**
     * Vérifier si l'année scolaire est en cours
     */
    public function isCurrent()
    {
        $now = now();
        return $now->between($this->date_debut, $this->date_fin);
    }

    /**
     * Activer cette année scolaire et désactiver les autres
     */
    public function activate()
    {
        // Désactiver toutes les autres années scolaires
        static::where('id', '!=', $this->id)->update(['est_actif' => false]);

        // Activer cette année scolaire
        $this->update(['est_actif' => true]);
    }

    /**
     * Obtenir l'année scolaire active
     */
    public static function getActive()
    {
        return static::active()->first();
    }
}
