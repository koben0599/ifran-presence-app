<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Presence extends Model
{
    use HasFactory;

    protected $fillable = [
        'etudiant_id',
        'seance_id',
        'statut',
        'justifie'
    ];

    public function etudiant()
    {
        return $this->belongsTo(User::class, 'etudiant_id');
    }

    public function seance()
    {
        return $this->belongsTo(Seance::class);
    }

    public function justification()
    {
        return $this->hasOne(Justification::class, 'presence_id');
    }

    public static function getStatsByClass()
    {
        // Exemple de requête pour récupérer les statistiques par classe
        return self::query()
            ->selectRaw('classe, COUNT(*) as total, SUM(CASE WHEN statut = "present" THEN 1 ELSE 0 END) as present')
            ->groupBy('classe')
            ->get()
            ->mapWithKeys(function ($item) {
                $taux = $item->total > 0 ? round(($item->present / $item->total) * 100) : 0;
                return [$item->classe => ['present' => $item->present, 'total' => $item->total, 'taux' => $taux]];
            })
            ->toArray();
    }
}
